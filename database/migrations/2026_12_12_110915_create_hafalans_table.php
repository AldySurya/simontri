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
        Schema::create('hafalans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->date('tanggal');
            $table->string('nama_kitab');
            $table->integer('jumlah_hafalan_baru');
            $table->text('keterangan_hafalan_baru')->nullable();
            $table->string('penerima_setoran');
            $table->string('satuan')->default('per_baris'); // per_bab, per_baris
            $table->string('kategori')->default('tahfidz_quran'); // hifzil_kutub, tahfidz_quran
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hafalans');
    }
};
