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
        Schema::create('darah', function (Blueprint $table) {
            $table->id();
            $table->string('gol_darah');
            $table->string('wb');
            $table->string('prc');
            $table->string('tc');
            $table->string('ffp');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('darah');
    }
};
