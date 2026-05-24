<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class pickup_order extends Model
{
    use HasFactory;

    protected $table = 'pickup_order'; // Nama tabel pickup_order

    // Relasi ke tabel sales
    public function sales()
    {
        return $this->hasMany(Sale::class, 'id_pickup', 'id_pickup');
    }
}
