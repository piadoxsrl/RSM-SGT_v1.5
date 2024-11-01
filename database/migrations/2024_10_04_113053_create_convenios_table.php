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
        Schema::create('convenios', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_grupo')->nullable();
            $table->string('sector', 500)->nullable();
            $table->string('categoria', 500)->nullable();
            $table->string('cargo', 500)->nullable();
            $table->string('lau_min_men', 500)->nullable();
            $table->string('lau_min_h', 500)->nullable();
            $table->string('jornada_d', 500)->nullable();
            $table->string('jornada_h', 500)->nullable();
            $table->string('partida', 500)->nullable();
            /* $table->decimal('lau_min_men', 10, 2)->nullable();
            $table->decimal('lau_min_h', 10, 2)->nullable();
            $table->decimal('jornada_d', 10, 2)->nullable();
            $table->decimal('jornada_h', 10, 2)->nullable();
            $table->decimal('partida', 10, 2)->nullable(); */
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
        Schema::dropIfExists('convenios');
    }
};
