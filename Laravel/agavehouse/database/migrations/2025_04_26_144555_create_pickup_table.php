<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePickupTable extends Migration
{
    public function up()
    {
        Schema::create('pickup_order', function (Blueprint $table) {
            $table->string('id_pickup', 15)->primary();
            $table->string('id_user', 10);
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('cascade');
            $table->date('date_pickup');
            $table->time('time_pickup');
            $table->boolean('status_sales');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('pickup_orders');
    }
}
