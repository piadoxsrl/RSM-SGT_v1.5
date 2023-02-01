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
        Schema::create('empresa_referencia_informes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cli')->constrained('empresas');
            $table->string('estado_1', 600)->nullable()->default('');
            $table->string('estado_2', 600)->nullable()->default('');
            $table->string('estado_3', 600)->nullable()->default('');
            $table->string('estado_4', 600)->nullable()->default('');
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
        Schema::dropIfExists('empresa_referencia_informes');
    }
};
