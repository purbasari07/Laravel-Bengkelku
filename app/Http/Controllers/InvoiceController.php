<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceController extends Controller
{
    public function print($id)
    {
        $transaction = Transaction::with([
            'booking.user', 
            'booking.vehicle', 
            'user', 
            'payments', 
            'booking.services', 
            'spareparts'
        ])->findOrFail($id);
        
        // Authorization check
        if (auth()->user()->role === 'customer' && $transaction->booking->user_id !== auth()->id()) {
            abort(403);
        }

        $pdf = Pdf::loadView('transaksi.invoice_pdf', compact('transaction'));
        
        return $pdf->stream('Struk_BengkelKu_' . $transaction->id . '.pdf');
    }
}
