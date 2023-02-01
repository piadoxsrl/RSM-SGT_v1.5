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
        Schema::create('documento_archivos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_documento')->constrained('documentos');
            /*
            $table->unsignedBigInteger('id_documento')->index();
            $table->foreign("id_documento")->references("id_documento")->on("documentos");
            */
            $table->foreignId('id_archivo')->constrained('archivos');  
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
        Schema::dropIfExists('documento_archivos');
    }
};
