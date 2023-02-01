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
        Schema::create('empresa_informes', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_informe');
            $table->foreignId('id_cli')->constrained('empresas');
            $table->datetime('fecha')->nullable()->default(null);
            $table->datetime('creacion')->nullable()->default(null);
            $table->string('nombre_archivo', 200)->nullable()->default('');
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
        Schema::dropIfExists('empresa_informes');
    }
};
