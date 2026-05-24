<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Tentukan nama tabel jika berbeda dari default (products)
    protected $table = 'product';

    // Tentukan primary key yang digunakan
    protected $primaryKey = 'id_product';

    // Tentukan apakah primary key adalah tipe string
    protected $keyType = 'string';

    // Tentukan kolom yang dapat diisi
    protected $fillable = [
        'id_product',
        'name_product',
        'price_product',
        'description_product_cart',
        'description_product_detail',
        'stock_product',
        'manufacture_date_product',
        'image_product'
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class, 'id_product', 'id_product');
    }
}
