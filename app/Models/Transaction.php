<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    // Menetapkan nama tabel secara eksplisit
    protected $table = 'transactions';

    // Gabungan semua field yang bisa diisi dari kedua file
    protected $fillable = [
        'customer_id',
        'booking_id',
        'user_id',
        'total',
        'total_service',
        'total_sparepart',
        'grand_total',
        'status',
    ];

    /**
     * RELASI DARI FILE 'transaksi'
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * RELASI DARI FILE 'transaction'
     */
    public function booking()
    {
        return $this->belongsTo(Booking::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function spareparts()
    {
        return $this->belongsToMany(Sparepart::class, 'transaction_spareparts')
                    ->withPivot('qty', 'price', 'subtotal');
    }
}