<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales', function (Blueprint $table) {
            $table->string('id_sales', 20)->primary();
            $table->string('id_user', 10); // Foreign Key ke tabel pickup_orders
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->string('id_pickup', 30); // Foreign Key ke tabel pickup_orders
            $table->foreign('id_pickup')->references('id_pickup')->on('pickup_order')->onDelete('cascade');
            $table->string('id_cart', 13); // Foreign Key ke tabel carts
            $table->foreign('id_cart')->references('id_cart')->on('cart')->onDelete('cascade');
            $table->decimal('price_sales', 10, 2);
            $table->boolean('status_transaksi')->default(0);
            $table->string('id_product', 6);
            $table->foreign('id_product')->references('id_product')->on('product')->onDelete('cascade');
            $table->decimal('discount_sales', 10, 2);
            $table->string('id_payment', 3); // Foreign key ke tabel payment_methods
            $table->foreign('id_payment')->references('id_payment')->on('payment_methods')->onDelete('cascade');
            $table->timestamp('date_sales');
            $table->boolean('status_sales');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};