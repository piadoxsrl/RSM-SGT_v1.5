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
        Schema::create('usuario_subseccions', function (Blueprint $table) {
            $table->id();
            //$table->unsignedBigInteger('id_usuario')->index();
           // $table->foreign("id_usuario")->references("id_usuario")->on("users");
            $table->foreignId('id_usuario')->constrained('users');   
            $table->string('subsecciones', 100)->nullable();
            //$table->primary(['id_usuario', 'subsecciones']);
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
        Schema::dropIfExists('usuario_subseccions');
    }
};
