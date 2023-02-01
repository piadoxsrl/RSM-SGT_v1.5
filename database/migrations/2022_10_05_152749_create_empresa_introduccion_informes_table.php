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
        Schema::create('empresa_introduccion_informes', function (Blueprint $table) {
            //$table->id();
            //$table->timestamps();
            $table->id();
            $table->foreignId('idEmpresa')->constrained('empresas');
            $table->string('seccion', 45)->nullable()->default('');
            $table->text('referencia');
            $table->datetime('fechaInicio');
            $table->datetime('fechaFinal');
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
        Schema::dropIfExists('empresa_introduccion_informes');
    }
};
