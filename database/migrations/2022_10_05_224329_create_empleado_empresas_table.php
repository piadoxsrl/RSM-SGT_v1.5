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
        Schema::create('empleado_empresas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('id_cli')->constrained('empresas');
            $table->foreignId('id_ter')->constrained('empresats');
            /*$table->unsignedBigInteger('id_cli')->index();
            $table->foreign("id_cli")->references("id")->on("empresas");
            $table->unsignedBigInteger('id_ter')->index();
            $table->foreign("id_ter")->references("id")->on("empresats");*/
            $table->string('subseccion', 30)->nullable()->default('');
            $table->unsignedBigInteger('id_empl')->index();
            $table->foreign("id_empl")->references("id")->on("empleados");
            $table->date('ingreso')->default(null);
            $table->date('egreso')->nullable()->default(null);
            $table->string('cargo', 30)->nullable()->default(null);
            $table->tinyInteger('standby')->default(0);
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
        Schema::dropIfExists('empleado_empresas');
    }
};
