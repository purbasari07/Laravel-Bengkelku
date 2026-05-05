<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Booking;
use App\Models\Sparepart;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\MidtransService;

class TransactionController extends Controller
{
    public function index()
    {
        $query = Transaction::with(['booking.user', 'booking.vehicle', 'user', 'payments']);

        if (Auth::user()->role === 'customer') {
            $query->whereHas('booking', function ($q) {
                $q->where('user_id', Auth::id());
            });
        }

        $data = $query->latest()->get();

        return view('transaksi.index', compact('data'));
    }

    public function create()
    {
        $bookings = Booking::with(['user', 'vehicle', 'services']) // 🔥 WAJIB
            ->where('status', 'selesai')
            ->whereDoesntHave('transaction')
            ->get();

        $spareparts = Sparepart::all();

        return view('transaksi.create', compact('bookings', 'spareparts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_id' => 'nullable|exists:bookings,id',
        ]);

        // total service
        $totalService = $request->total_service ?? 0;

        // 🔥 total sparepart
        $totalSpare = collect($request->subtotal)->sum();

        // 🔥 simpan transaksi
        $transaction = Transaction::create([
            'booking_id'      => $request->booking_id,
            'user_id'         => Auth::id(),
            'total_service'   => $totalService,
            'total_sparepart' => $totalSpare,
            'grand_total'     => $totalService + $totalSpare,
        ]);

        // 🔥 simpan pivot sparepart
        if ($request->sparepart_id) {
            foreach ($request->sparepart_id as $i => $id) {

                if (!$id) continue;

                $transaction->spareparts()->attach($id, [
                    'qty'      => $request->qty[$i] ?? 0,
                    'price'    => $request->price[$i] ?? 0,
                    'subtotal' => $request->subtotal[$i] ?? 0,
                ]);
            }
        }

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dibuat');
    }

    public function directSparepartCreate()
    {
        $spareparts = Sparepart::where('stock', '>', 0)->get();
        $customers = User::where('role', 'customer')->get();
        return view('transaksi.direct_sparepart', compact('spareparts', 'customers'));
    }

    public function directSparepartStore(Request $request)
    {
        $request->validate([
            'customer_name' => 'required',
            'no_hp' => 'required',
            'sparepart_id' => 'required|array',
            'qty' => 'required|array',
        ]);

        // 1. Handle User
        $user = User::where('email', $request->no_hp . '@bengkelku.id')->first();
        if (!$user) {
            $user = User::create([
                'name' => $request->customer_name,
                'email' => $request->no_hp . '@bengkelku.id',
                'password' => bcrypt('bengkelku123'),
                'role' => 'customer'
            ]);
        }

        // 2. Create Transaction
        $totalSpare = 0;
        foreach ($request->sparepart_id as $i => $id) {
            if (!$id) continue;
            $sp = Sparepart::find($id);
            $totalSpare += $sp->price * $request->qty[$i];
        }

        $transaction = Transaction::create([
            'booking_id'      => null, // Direct sale, no booking
            'user_id'         => Auth::id(), // Cashier
            'total_service'   => 0,
            'total_sparepart' => $totalSpare,
            'grand_total'     => $totalSpare,
        ]);

        // 3. Attach Spareparts & Update Stock
        foreach ($request->sparepart_id as $i => $id) {
            if (!$id) continue;
            $sp = Sparepart::find($id);
            $qty = $request->qty[$i];
            
            $transaction->spareparts()->attach($id, [
                'qty'      => $qty,
                'price'    => $sp->price,
                'subtotal' => $sp->price * $qty,
            ]);

            $sp->decrement('stock', $qty);
        }

        return redirect()->route('transaksi.show', $transaction->id)->with('success', 'Penjualan sparepart berhasil');
    }

    public function show(int $id)
    {
        $transaction = Transaction::with([
            'booking.user',
            'booking.vehicle',
            'user',
            'payments',
            'spareparts'
        ])->findOrFail($id);

        return view('transaksi.show', compact('transaction'));
    }

    public function pay(int $id, MidtransService $midtransService)
    {
        $transaction = Transaction::with('booking')->findOrFail($id);

        if ($transaction->booking && Auth::user()->role === 'customer') {
            if ($transaction->booking->user_id !== Auth::id()) {
                abort(403);
            }
        }

        $snapToken = $midtransService->getSnapToken($transaction);

        return view('transaksi.pay', compact('transaction', 'snapToken'));
    }

    public function finishPayment(int $id)
    {
        $transaction = Transaction::findOrFail($id);
        
        // Safety check
        if (Auth::user()->role === 'customer' && $transaction->booking->user_id !== Auth::id()) {
            abort(403);
        }

        // Create payment record if not exists
        if ($transaction->payments->where('payment_status', 'paid')->count() == 0) {
            \App\Models\Payment::create([
                'transaction_id' => $transaction->id,
                'amount_paid' => $transaction->grand_total,
                'payment_method' => 'online',
                'payment_date' => now(),
                'payment_status' => 'paid',
            ]);
        }

        return redirect()->route('transaksi.show', $transaction->id)
            ->with('success', 'Pembayaran berhasil diproses!');
    }

    public function destroy(int $id)
    {
        Transaction::findOrFail($id)->delete();

        return redirect()->route('transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}