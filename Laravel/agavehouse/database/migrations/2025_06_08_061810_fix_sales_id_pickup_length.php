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
        Schema::table('sales', function (Blueprint $table) {
            // 1. Drop foreign key constraint dulu
            $table->dropForeign(['id_pickup']);

            // 2. Ubah panjang kolom
            $table->string('id_pickup', 30)->change();

            // 3. Tambahkan kembali foreign key-nya
            $table->foreign('id_pickup')->references('id_pickup')->on('pickup_order')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropForeign(['id_pickup']);
            $table->string('id_pickup', 11)->change(); // asumsi awal 11
            $table->foreign('id_pickup')->references('id_pickup')->on('pickup_order')->onDelete('cascade');
        });
    }
};
