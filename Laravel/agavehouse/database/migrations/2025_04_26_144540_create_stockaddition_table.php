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
        Schema::create('stock_addition', function (Blueprint $table) {
            $table->string('id_stock', 11)->primary();
            $table->string('id_product', 6); // Foreign Key ke tabel products
            $table->foreign('id_product')->references('id_product')->on('product')->onDelete('cascade');
            $table->date('addition_date_stock');
            $table->integer('added_quantity');
            $table->date('birth_date_product');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_addition');
    }
};
