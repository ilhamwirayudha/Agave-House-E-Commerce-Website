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
        Schema::create('wishlists', function (Blueprint $table) {
            $table->string('id_wishlist')->primary(); // <-- DIUBAH: dari $table->id() menjadi $table->string('id')->primary()
            $table->string('id_user', 10); // Foreign Key ke tabel pickup_orders
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->string('id_product', 6);
            $table->foreign('id_product')->references('id_product')->on('product')->onDelete('cascade');
            $table->timestamps();
            $table->unique(['id_user', 'id_product']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wishlists');
    }
};
