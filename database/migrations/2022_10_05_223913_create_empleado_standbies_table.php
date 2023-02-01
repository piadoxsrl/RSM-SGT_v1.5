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
        Schema::create('empleado_standbies', function (Blueprint $table) {
            $table->id();
           // $table->unsignedInteger('id_cli');
            $table->foreignId('id_cli')->constrained('empresas');
            $table->foreignId('id_ter')->constrained('empresats');
            $table->foreignId('id_empl')->constrained('empleados');
            //$table->unsignedBigInteger('id_cli')->index();
            //$table->foreign("id_cli")->references("id")->on("empresas");
            //$table->unsignedBigInteger('id_ter')->index();
            //$table->foreign("id_ter")->references("id")->on("empresats");
            //$table->unsignedInteger('id_ter');
            $table->string('subseccion', 30)->nullable()->default('');
            // $table->unsignedInteger('id_empl');
            $table->date('fecha');
            $table->tinyInteger('accion');
            $table->date('ingreso');
            //$table->primary(['id_cli', 'id_ter', 'subseccion', 'id_empl', 'fecha', 'ingreso']);            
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
        Schema::dropIfExists('empleado_standbies');
    }
};
