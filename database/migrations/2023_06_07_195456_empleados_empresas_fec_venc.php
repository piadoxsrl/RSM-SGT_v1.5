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
            $table->date('fecha_csalud')->nullable()->default(null);
            $table->date('fecha_didentidad')->nullable()->default(null);
            $table->date('fecha_altabps')->nullable()->default(null);
            $table->date('fecha_lconducir')->nullable()->default(null);
            $table->date('fecha_cbconducta')->nullable()->default(null);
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
