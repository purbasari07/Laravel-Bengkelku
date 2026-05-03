<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Sparepart;
use App\Models\Service;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        if ($role === 'admin') {
            return $this->adminDashboard();
        } elseif ($role === 'owner') {
            return $this->ownerDashboard();
        } elseif ($role === 'mekanik') {
            return $this->mekanikDashboard();
        } elseif ($role === 'kasir') {
            return $this->kasirDashboard();
        } elseif ($role === 'customer') {
            return $this->customerDashboard();
        }

        return redirect()->route('login');
    }

    private function adminDashboard()
    {
        $transaksi = Transaction::with(['booking.user', 'booking.vehicle'])->latest()->limit(5)->get();
        $booking = Booking::with(['user', 'vehicle'])->latest()->limit(5)->get();
        $payment = Payment::with('transaction.booking.user')->latest()->limit(5)->get();

        return view('admin', [
            'totalCustomer' => User::where('role', 'customer')->count(),
            'totalTransaksi' => Transaction::count(),
            'totalPendapatan' => Payment::sum('amount_paid'),
            'totalKendaraan' => Vehicle::count(),
            'totalBooking' => Booking::count(),
            'totalSparepart' => Sparepart::count(),
            'totalService'   => Service::count(),

            'transaksi' => $transaksi,
            'booking' => $booking,
            'payment' => $payment,
            'stats' => [
                'transaksi' => Transaction::count(),
                'customer' => User::where('role', 'customer')->count(),
                'booking' => Booking::count(),
                'sparepart' => Sparepart::count(),
                'service' => Service::count(),
                'kendaraan' => Vehicle::count(),
            ]
        ]);
    }

    private function ownerDashboard()
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Revenue Chart Data (last 7 days)
        $days = [];
        $incomeData = [];
        for ($i = 6; $i >= 0; $i--) {
            $day = Carbon::now()->subDays($i);
            $days[] = $day->format('d M');
            $incomeData[] = Payment::whereDate('payment_date', $day->toDateString())->sum('amount_paid');
        }

        return view('owner.index', [
            'incomeToday' => Payment::whereDate('payment_date', $today)->sum('amount_paid'),
            'incomeMonth' => Payment::whereDate('payment_date', '>=', $thisMonth)->sum('amount_paid'),
            'bookingsToday' => Booking::whereDate('booking_date', $today)->count(),
            'bookingsMonth' => Booking::whereDate('booking_date', '>=', $thisMonth)->count(),
            'recentTransactions' => Transaction::with(['booking.user', 'payments'])->latest()->limit(5)->get(),
            'chartLabels' => $days,
            'chartData' => $incomeData,
        ]);
    }

    private function mekanikDashboard()
    {
        $ongoingBookings = Booking::with(['user', 'vehicle'])
            ->where('mechanic_id', auth()->id())
            ->where('status', 'dikerjakan')
            ->latest()
            ->get();

        return view('mekanik.index', [
            'ongoingCount' => $ongoingBookings->count(),
            'completedCount' => Booking::where('mechanic_id', auth()->id())->where('status', 'selesai')->count(),
            'ongoingBookings' => $ongoingBookings,
        ]);
    }

    private function kasirDashboard()
    {
        return view('kasir.index', [
            'waitingCount' => Booking::where('status', 'pending')->count(),
            'ongoingCount' => Booking::where('status', 'dikerjakan')->count(),
            'waitingPaymentCount' => Transaction::doesntHave('payments')->count(),
            'pendingTransactions' => Transaction::with(['booking.user', 'booking.vehicle'])->doesntHave('payments')->latest()->limit(5)->get(),
            'completedBookings' => Booking::where('status', 'selesai')->latest()->limit(5)->get(),
        ]);
    }

    private function customerDashboard()
    {
        $user = auth()->user();
        $customer = $user->customer;

        if (!$customer) {
            return redirect()->route('booking.index');
        }

        $vehiclesCount = Vehicle::where('customer_id', $customer->id)->count();
        $bookingHistory = Booking::with('vehicle')->where('user_id', $user->id)->latest()->limit(5)->get();
        $totalSpending = Payment::whereHas('transaction.booking', function($q) use ($user) {
            $q->where('user_id', $user->id);
        })->sum('amount_paid');

        return view('customer.dashboard', compact('vehiclesCount', 'bookingHistory', 'totalSpending'));
    }
}