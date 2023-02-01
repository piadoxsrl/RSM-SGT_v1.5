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
        Schema::create('tipo_controls', function (Blueprint $table) {
            $table->id();            
            $table->string('tipo_control', 200)->nullable()->default('')->index();
            $table->unsignedInteger('orden')->nullable()->default(99);
            $table->string('visual', 45)->nullable()->default('empleados');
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
        Schema::dropIfExists('tipo_controls');
    }
};
