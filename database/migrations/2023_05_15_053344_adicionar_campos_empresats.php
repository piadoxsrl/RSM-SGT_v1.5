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
        Schema::table('empresats', function(Blueprint $table){
            $table->string('nro_licit', 50)->nullable()->default('')->after('nro_poliza');
            $table->string('nro_pedido', 50)->nullable()->default('')->after('nro_licit');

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