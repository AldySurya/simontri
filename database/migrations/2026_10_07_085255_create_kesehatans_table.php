<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kesehatans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->date('tanggal_lapor');
            $table->string('keluhan');
            $table->string('diagnosa')->nullable();
            $table->text('tindakan')->nullable();
            $table->string('lokasi')->nullable(); // uks|klinik|rs_rujukan|kamar
            $table->string('status')->default('sakit'); // sakit|rawat_jalan|dirawat|sembuh
            $table->string('penanggung_jawab')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kesehatans');
    }
};
