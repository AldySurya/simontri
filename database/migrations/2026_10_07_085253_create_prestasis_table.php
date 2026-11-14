<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prestasis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('kategori')->default('tahfidz'); // tahfidz|akademik|ekstrakurikuler|lomba
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->string('tingkat')->nullable(); // internal|kecamatan|kabupaten|provinsi|nasional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prestasis');
    }
};
