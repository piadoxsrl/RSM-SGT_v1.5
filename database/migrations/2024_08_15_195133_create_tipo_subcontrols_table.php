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
        Schema::create('tipo_subcontrols', function (Blueprint $table) {
            $table->id();
            $table->string('tipo_subcontrol', 100)->nullable()->default('')->index();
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
        Schema::dropIfExists('tipo_subcontrols');
    }
};
