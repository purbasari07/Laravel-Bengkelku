<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Service;
use App\Models\Sparepart;
use App\Models\SparepartPurchase;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $start_date = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $end_date = $request->get('end_date', Carbon::now()->toDateString());
        $brand = $request->get('brand');
        $service_id = $request->get('service_id');
        $sparepart_id = $request->get('sparepart_id');

        // 1. Filtered Transactions
        $query = Transaction::with(['booking.vehicle', 'booking.user', 'booking.services', 'spareparts'])
            ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);

        if ($brand) {
            $query->whereHas('booking.vehicle', function($q) use ($brand) { $q->where('brand', 'like', "%$brand%"); });
        }
        if ($service_id) {
            $query->whereHas('booking.services', function($q) use ($service_id) { $q->where('services.id', $service_id); });
        }
        if ($sparepart_id) {
            $query->whereHas('spareparts', function($q) use ($sparepart_id) { $q->where('spareparts.id', $sparepart_id); });
        }

        $transactions = $query->latest()->get();

        // 2. Metrics
        $totalIncome = $transactions->sum('grand_total');
        $totalTrx = $transactions->count();
        $avgTrx = $totalTrx > 0 ? $totalIncome / $totalTrx : 0;

        // 3. Chart Data (Daily)
        $chartData = $transactions->groupBy(function($date) {
            return Carbon::parse($date->created_at)->format('Y-m-d');
        })->map(function($row) {
            return $row->sum('grand_total');
        });

        // 4. Best Selling
        $bestServices = DB::table('booking_services')
            ->join('services', 'booking_services.service_id', '=', 'services.id')
            ->select('services.name', DB::raw('count(*) as total'))
            ->groupBy('services.name')
            ->orderBy('total', 'desc')->limit(5)->get();

        $bestSpareparts = DB::table('transaction_spareparts')
            ->join('spareparts', 'transaction_spareparts.sparepart_id', '=', 'spareparts.id')
            ->select('spareparts.name', DB::raw('sum(qty) as total'))
            ->groupBy('spareparts.name')
            ->orderBy('total', 'desc')->limit(5)->get();

        // 5. Purchases
        $purchases = SparepartPurchase::with('sparepart')
            ->whereBetween('purchase_date', [$start_date, $end_date])
            ->latest()->get();

        // Master Data for Filters
        $services = Service::all();
        $spareparts = Sparepart::all();

        return view('owner.reports', compact(
            'transactions', 'totalIncome', 'totalTrx', 'avgTrx', 
            'chartData', 'bestServices', 'bestSpareparts', 'purchases',
            'services', 'spareparts', 'start_date', 'end_date', 'brand', 'service_id', 'sparepart_id'
        ));
    }

    public function exportPdf(Request $request)
    {
        $type = $request->get('type', 'financial');
        $start_date = $request->get('start_date', Carbon::now()->startOfMonth()->toDateString());
        $end_date = $request->get('end_date', Carbon::now()->toDateString());
        $brand = $request->get('brand');
        $service_id = $request->get('service_id');
        $sparepart_id = $request->get('sparepart_id');

        if ($type === 'sales') {
            $query = Transaction::with(['booking.vehicle', 'booking.user', 'booking.services', 'spareparts'])
                ->whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59']);
            if ($brand) $query->whereHas('booking.vehicle', function($q) use ($brand) { $q->where('brand', 'like', "%$brand%"); });
            if ($service_id) $query->whereHas('booking.services', function($q) use ($service_id) { $q->where('services.id', $service_id); });
            if ($sparepart_id) $query->whereHas('spareparts', function($q) use ($sparepart_id) { $q->where('spareparts.id', $sparepart_id); });
            
            $data = ['sales' => $query->latest()->get(), 'start_date' => $start_date, 'end_date' => $end_date];
            $view = 'owner.reports.pdf_sales';
        } elseif ($type === 'purchases') {
            $data = [
                'purchases' => SparepartPurchase::with('sparepart')->whereBetween('purchase_date', [$start_date, $end_date])->latest()->get(),
                'start_date' => $start_date, 'end_date' => $end_date
            ];
            $view = 'owner.reports.pdf_purchases';
        } else { // financial / all
            $transactions = Transaction::whereBetween('created_at', [$start_date . ' 00:00:00', $end_date . ' 23:59:59'])->get();
            $income = $transactions->sum('grand_total');
            $expense = SparepartPurchase::whereBetween('purchase_date', [$start_date, $end_date])->sum(DB::raw('purchase_price * quantity'));
            $data = [
                'income' => $income, 
                'expense' => $expense, 
                'profit' => $income - $expense, 
                'start_date' => $start_date, 
                'end_date' => $end_date
            ];
            $view = 'owner.reports.pdf_financial';
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView($view, $data);
        return $pdf->stream('Laporan_' . ucfirst($type) . '_' . date('Ymd') . '.pdf');
    }
}
