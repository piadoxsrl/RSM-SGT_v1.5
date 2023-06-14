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
        Schema::create('mensajes', function (Blueprint $table) {
            $table->id();
            $table->integer('id_userE');
            $table->integer('id_userR');
            $table->date('fecha_env')->nullable();
            $table->date('fecha_rec')->nullable();
            $table->string('subject', 100)->nullable();
            $table->longText('body')->nullable();
            $table->string('estado');
            $table->boolean('destacado')->default(1);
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
        Schema::dropIfExists('mensajes');
    }
};