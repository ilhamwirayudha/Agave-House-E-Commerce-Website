<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'sales'; // Pastikan nama tabel sesuai

    // Kolom yang bisa diisi (fillable)
    protected $fillable = [
        'id_sales',
        'id_user',
        'id_pickup',
        'id_cart',
        'id_product',
        'price_sales',
        'discount_sales',
        'id_payment',
        'date_sales',
        'status_sales',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class, 'id_product', 'id_product');
    }

    public function pickupOrder()
    {
        return $this->belongsTo(pickup_order::class, 'id_pickup', 'id_pickup');
    }
}
