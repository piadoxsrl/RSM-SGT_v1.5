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
        Schema::create('tercerizas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_tercerizacion');
            $table->foreignId('id_cli')->constrained('empresas');
            $table->foreignId('id_ter')->constrained('empresats');
            $table->unsignedInteger('mes');
            $table->unsignedInteger('anio');
            $table->Integer('estado')->nullable();
            $table->string('subseccion', 100)->nullable()->default('');
            $table->text('coment_emp');
            $table->text('coment_trab');
            //$table->primary(['id_tercerizacion', 'id_cli', 'id_ter', 'mes', 'anio', 'subseccion']);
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
        Schema::dropIfExists('tercerizas');
    }
};
