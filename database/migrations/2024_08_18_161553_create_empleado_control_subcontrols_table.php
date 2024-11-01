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
        Schema::create('empleado_control_subcontrols', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('id_empl');
            $table->unsignedInteger('id_tipo_control');
            $table->unsignedInteger('id_tipo_subcontrol');
            $table->string('nota', 50)->nullable()->default('');
            $table->unsignedInteger('mes');
            $table->unsignedInteger('anio');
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
        Schema::dropIfExists('empleado_control_subcontrols');
    }
};
