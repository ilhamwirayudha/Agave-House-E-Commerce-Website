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
        Schema::create('cart', function (Blueprint $table) {
            $table->string('id_cart', 13)->primary();
            $table->string('id_user', 10); // Foreign Key ke tabel users
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->string('id_payment', 3)->default("CSH"); // Foreign Key ke tabel payment_methods
            $table->foreign('id_payment')->references('id_payment')->on('payment_methods')->onDelete('cascade');
            $table->string('id_product_cart', 6); // Foreign Key ke tabel products
            $table->foreign('id_product_cart')->references('id_product')->on('product')->onDelete('cascade');
            $table->string('description_product_cart', 100);
            $table->decimal('price_cart', 10, 2);
            $table->decimal('total_price_cart', 10, 2);
            $table->integer('quantity_cart');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
