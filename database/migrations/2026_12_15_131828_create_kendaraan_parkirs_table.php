<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kendaraan_parkir', function (Blueprint $table) {
            $table->bigIncrements('id_parkir');
            $table->string('gambar')->nullable();
            $table->string('nomor_plat');
            $table->string('jenis_kendaraan');
            $table->string('nama_pemilik');
            $table->dateTime('jam_masuk');
            $table->dateTime('jam_keluar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kendaraan_parkir');
    }
};
