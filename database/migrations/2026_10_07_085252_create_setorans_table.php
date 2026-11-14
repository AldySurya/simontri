<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('setorans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('santri_id')->constrained('santris')->cascadeOnDelete();
            $table->date('tanggal');
            $table->integer('juz'); // 1-30
            $table->string('surat');
            $table->string('ayat_mulai')->nullable();
            $table->string('ayat_selesai')->nullable();
            $table->string('jenis')->default('ziyadah'); // ziyadah|murojaah|tasmi
            $table->string('status')->default('lancar'); // lancar|mengulang|tidak_lancar
            $table->string('penyimak')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('setorans');
    }
};
