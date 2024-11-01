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
        Schema::create('relacion_cliente_categorias', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_cliente');
            $table->unsignedInteger('id_estado');
            $table->unsignedInteger('mes');
            $table->unsignedInteger('anio');
            $table->boolean('activo')->default(0);
            $table->softDeletes();//crea el campo softDeletes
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
        Schema::dropIfExists('relacion_cliente_categorias');
    }
};
