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
        Schema::create('profildesa', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('sejarah');
            $table->string('total_penduduk');
            $table->string('total_kepala_keluarga');
            $table->integer('luas');
            $table->integer('layanan_publik');
            $table->integer('dusun');
            $table->integer('kelompok_tani');
            $table->integer('destinasi_alam');
            $table->integer('jumlah_umkm');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profildesa');
    }
};
