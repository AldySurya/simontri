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
            $table->string('pekerjaan_orangtua')->nullable()->after('no_hp_orangtua');
            $table->string('pekerjaan_orangtua_kedua')->nullable()->after('no_hp_orangtua_kedua');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('santris', function (Blueprint $table) {
            $table->dropColumn(['pekerjaan_orangtua', 'pekerjaan_orangtua_kedua']);
        });
    }
};
