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
        Schema::create('empresats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cli')->constrained('empresas');
            $table->unsignedInteger('rut')->nullable();
            $table->string('razon', 50);
            $table->string('nombre', 50);
            $table->string('seccion', 30)->nullable();
            $table->string('usuario', 30)->nullable()->unique();
            $table->string('clave', 30)->nullable();
            $table->integer('tipo')->nullable()->default(0);
            $table->string('nro_poliza', 30)->nullable();
            $table->index(['rut', 'seccion'])->unique();
            $table->boolean('estado')->default(1);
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
        Schema::dropIfExists('empresats');
    }
};
