<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cart extends Model
{
    protected $table = 'cart';
    protected $fillable = ['id_cart', 'id_user', 'id_payment', 'id_product_cart', 'description_product_cart', 'price_cart', 'total_price_cart', 'quantity_cart'];
    protected $primaryKey = 'id_cart';
    public $incrementing = false; // karena id_cart kamu bukan auto-increment
    protected $keyType = 'string'; // karena id_cart kamu pakai format seperti C01, C02...
}
