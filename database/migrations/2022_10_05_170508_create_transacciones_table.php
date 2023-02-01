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
        Schema::create('transacciones', function (Blueprint $table) {
            $table->id();
            //$table->unsignedBigInteger('id_usuario');
            //$table->foreign('id_usuario')->references('id_usuario')->on('users');
            $table->foreignId('id_usuario')->constrained('users');
            $table->string('id_transaccion', 200);
            $table->dateTime('fecha')->nullable()->default(null);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('transacciones');
    }
};
