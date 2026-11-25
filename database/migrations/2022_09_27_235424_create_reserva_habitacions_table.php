<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reserva_habitacions', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('habitacion');
            $table->foreign('habitacion')->references('id')->on('habitacions');
            $table->date('fecha_checkin');
            $table->date('fecha_checkout');
            $table->integer('cantidad_huespedes');
            $table->integer('total_reserva');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reserva_habitacions');
    }
};
