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
        Schema::table('pickup_order', function (Blueprint $table) {
            $table->string('id_pickup', 30)->change(); // naikin jadi 30 char
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pickup_order', function (Blueprint $table) {
            $table->string('id_pickup', 20)->change(); // kembalikan jika perlu
        });
    }
};
