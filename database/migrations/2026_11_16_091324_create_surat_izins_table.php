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
        Schema::create('surat_izins', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewed_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('nama_pemohon', 100);
            $table->string('no_hp_pemohon', 20);
            $table->dateTime('waktu_keluar');
            $table->dateTime('waktu_kembali');
            $table->string('tujuan', 150);
            $table->text('alasan');
            $table->string('nama_penjemput', 100)->nullable();
            $table->string('no_hp_penjemput', 20)->nullable();
            $table->string('status', 20)->default('menunggu');
            $table->text('catatan_admin')->nullable();
            $table->dateTime('ditinjau_pada')->nullable();
            $table->dateTime('selesai_pada')->nullable();
            $table->index(['status', 'created_at']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surat_izins');
    }
};
