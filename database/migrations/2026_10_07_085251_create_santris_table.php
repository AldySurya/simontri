<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('santris', function (Blueprint $table) {
            $table->id();
            $table->string('nis')->unique(); // angka saja, validasi di app
            $table->string('nama');
            $table->enum('jenis_kelamin', ['L', 'P'])->default('L');
            $table->date('tanggal_lahir')->nullable();
            $table->text('alamat')->nullable();
            $table->string('nama_orangtua')->nullable();
            $table->string('no_hp_orangtua')->nullable();
            $table->string('kelas')->nullable();
            $table->string('kamar')->nullable();
            $table->string('angkatan')->nullable();
            $table->string('foto')->nullable();
            $table->string('status')->default('aktif'); // aktif|alumni|keluar
            $table->integer('total_juz')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('santris');
    }
};
