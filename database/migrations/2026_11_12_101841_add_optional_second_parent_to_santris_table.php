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
        Schema::table('santris', function (Blueprint $table) {
            $table->string('nama_orangtua_kedua')->nullable()->after('no_hp_orangtua');
            $table->string('no_hp_orangtua_kedua', 20)->nullable()->after('nama_orangtua_kedua');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['nama_orangtua_kedua', 'no_hp_orangtua_kedua']);
        });
    }
};
