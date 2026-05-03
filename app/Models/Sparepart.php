<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sparepart extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'brand',
        'stock',
        'price',
    ];

    public function purchases()
    {
        return $this->hasMany(SparepartPurchase::class);
    }
}