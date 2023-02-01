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
        Schema::create('empresa_tipo_documentos', function (Blueprint $table) {
            $table->id()->index();
            $table->unsignedBigInteger('id_tipo_doc')->index();
            $table->foreign("id_tipo_doc")->references("id")->on("tipo_documentos");
           // $table->foreignId('id_tipo_doc')->constrained('tipo_documentos')->index(); 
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
        Schema::dropIfExists('empresa_tipo_documentos');
    }
};
