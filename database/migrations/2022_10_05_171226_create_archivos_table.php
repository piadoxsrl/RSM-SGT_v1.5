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
        Schema::create('archivos', function (Blueprint $table) {
            $table->id();
            $table->string('id_transaccion', 200)->index();
            //$table->foreign('id_transaccion')->references('id_transaccion')->on('transacciones');
            $table->string('extension', 45);
            $table->string('tamano', 45)->nullable()->default('0 B');
            $table->string('nombre_original', 100)->nullable()->default('');
            $table->tinyInteger('revisado')->default(0);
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
        Schema::dropIfExists('archivos');
    }
};
