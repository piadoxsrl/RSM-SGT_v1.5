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
        Schema::table('empleado_empresas', function(Blueprint $table){
            $table->date('fecha_dparentesco')->nullable()->default(null);
            $table->date('fecha_cmanipulacion')->nullable()->default(null);
            $table->date('fecha_fingreso')->nullable()->default(null);
            $table->date('fecha_bajabps')->nullable()->default(null);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
};