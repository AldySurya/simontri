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
        Schema::table('admins', function (Blueprint $table) {
            $table->boolean('can_manage_records')->default(false)->after('role');
        });

        DB::table('admins')->update(['can_manage_records' => true]);
        DB::table('admins')->whereRaw('LOWER(nama) = ?', ['admin'])->update(['role' => 'super_admin']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('admins')->where('role', 'super_admin')->update(['role' => 'admin']);

        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('can_manage_records');
        });
    }
};
