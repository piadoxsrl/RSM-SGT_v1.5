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
        Schema::create('documentos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_documento');
            $table->foreignId('id_cli')->constrained('empresas');
            $table->foreignId('id_ter')->constrained('empresats');
            /*
            $table->unsignedBigInteger('id_cli')->index();
            $table->foreign("id_cli")->references("id")->on("empresas");            
            $table->unsignedBigInteger('id_ter')->index();
            $table->foreign("id_ter")->references("id")->on("empresats");
            */
            $table->string('subseccion', 30)->nullable()->default('');
            $table->integer('mes');
            $table->integer('anio');
            $table->foreignId('id_tipo_doc')->constrained('tipo_documentos');
            /*
            $table->unsignedBigInteger('id_tipo_doc')->index();
            $table->foreign("id_tipo_doc")->references("id")->on("tipo_documentos");
            */
            $table->string('valor', 30)->nullable()->default('');
           // $table->primary(['id_documento', 'id_cli', 'id_ter', 'subseccion', 'mes', 'anio', 'id_tipo_doc']);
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
        Schema::dropIfExists('documentos');
    }
};
