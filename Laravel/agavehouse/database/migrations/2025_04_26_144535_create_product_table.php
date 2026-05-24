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
        Schema::create('product', function (Blueprint $table) {
            $table->string('id_product', 6)->primary();
            $table->string('name_product', 100);
            $table->decimal('price_product', 10, 2);
            $table->string('description_product_cart', 100);
            $table->string('description_product_detail', 1000);
            $table->integer('stock_product')->default(1);
            $table->date('manufacture_date_product');
            $table->string('image_product')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
