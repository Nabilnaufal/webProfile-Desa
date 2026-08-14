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
        Schema::create('pemerintahans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->enum('jabatan', [
                'kepala desa',
                'sekretaris desa',
                'kaur keuangan',
                'kaur umum dan perencanaan',
                'kasi pemerintahan',
                'kasi kesejahteraan dan pelayanan',
                'kepala dusun',
            ]);
            $table->string('foto')->nullable();
            $table->string('deskripsi_tugas')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pemerintahans');
    }
};
