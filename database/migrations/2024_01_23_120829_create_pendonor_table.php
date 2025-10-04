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
        Schema::create('pendonor', function (Blueprint $table) {
            $table->id();
            $table->string('lokasi_donor');
            $table->string('tanggal_donor');
            $table->string('nama_pendonor');
            $table->string('kelamin');
            $table->string('telepon');
            $table->string('email');
            $table->string('tanggal_lahir');
            $table->string('tempat_lahir');
            $table->string('alamat');
            $table->string('kelurahan');
            $table->string('kecamatan');
            $table->integer('RT');
            $table->integer('RW');
            $table->string('pekerjaan');
            $table->integer('donor_keberapa');
            $table->string('tanggal_terakhir_donor');
            $table->string('dimana');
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
        Schema::dropIfExists('pendonor');
    }
};
