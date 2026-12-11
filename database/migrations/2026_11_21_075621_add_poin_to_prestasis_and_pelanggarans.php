<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('prestasis', function (Blueprint $table) {
            $table->unsignedInteger('poin')->default(0);
        });

        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->unsignedInteger('poin')->default(0);
        });

        DB::table('pelanggarans')->where('tingkat', 'ringan')->update(['poin' => 1]);
        DB::table('pelanggarans')->where('tingkat', 'sedang')->update(['poin' => 2]);
        DB::table('pelanggarans')->where('tingkat', 'berat')->update(['poin' => 3]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prestasis', function (Blueprint $table) {
            $table->dropColumn('poin');
        });

        Schema::table('pelanggarans', function (Blueprint $table) {
            $table->dropColumn('poin');
        });
    }
};
