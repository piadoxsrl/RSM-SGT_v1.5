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
        //
        Schema::table('empleado_empresas', function(Blueprint $table){
            $table->dateTime('fecha_csalud')->nullable()->default(null);
            $table->dateTime('fecha_didentidad')->nullable()->default(null);
            $table->dateTime('fecha_altabps')->nullable()->default(null);
            $table->dateTime('fecha_lconducir')->nullable()->default(null);
            $table->dateTime('fecha_cbconducta')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};