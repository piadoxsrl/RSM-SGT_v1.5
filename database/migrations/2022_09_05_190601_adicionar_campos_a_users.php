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
        Schema::table('users', function (Blueprint $table) {
            //$table->unsignedInteger('id_usuario')->autoIncrement();
            $table->foreignId('role_id')->constrained('roles')->default(0);    
            $table->boolean('estado')->default(1);
            //$table->unsignedInteger('id_empresa');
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
