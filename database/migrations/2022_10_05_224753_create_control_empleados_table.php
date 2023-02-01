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
        Schema::create('control_empleados', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_empl')->constrained('empleados');
            /*$table->unsignedBigInteger('id_empl')->index();
            $table->foreign("id_empl")->references("id")->on("empleados");
            $table->unsignedBigInteger('id_tipo_control')->index();
            $table->foreign("id_tipo_control")->references("id_tipo_control")->on("tipo_controls");*/
            $table->unsignedInteger('estado')->default(0);
            $table->string('dir_img', 100)->nullable()->default('')->index()->unique();
            $table->string('valor', 30)->nullable()->default('')->index();
            $table->integer('mes');
            $table->integer('anio');
            $table->integer('id_cli');
            $table->integer('id_ter');
            $table->string('subseccion', 30)->nullable()->default('');
            //$table->primary(['id_empl', 'id_tipo_control', 'mes', 'anio', 'id_cli', 'id_ter', 'subseccion']);
            $table->foreignId('id_tipo_control')->constrained('tipo_controls');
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
        Schema::dropIfExists('control_empleados');
    }
};
