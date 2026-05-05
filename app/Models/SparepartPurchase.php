<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SparepartPurchase extends Model
{
    use HasFactory;

    protected $fillable = [
        'sparepart_id',
        'purchase_date',
        'purchase_price',
        'quantity',
        'supplier',
        'notes',
    ];

    public function sparepart()
    {
        return $this->belongsTo(Sparepart::class);
    }
}
