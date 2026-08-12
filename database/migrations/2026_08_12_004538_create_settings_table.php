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
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('nama_desa')->default('Desa Marindal 2');
            $table->string('email')->nullable();
            $table->string('alamat')->nullable();
            $table->string('deskripsi')->nullable()->default('Desa Marindal 2 — ruang kolaborasi warga, potensi lokal, dan cerita baik.');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('settings');
    }
};
