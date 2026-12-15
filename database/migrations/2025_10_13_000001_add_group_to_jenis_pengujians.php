<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('jenis_pengujians') && !Schema::hasColumn('jenis_pengujians', 'group')) {
            Schema::table('jenis_pengujians', function (Blueprint $table) {
                // Using enum - some DB drivers may not support enum; adjust as necessary
                $table->enum('group', ['PENGUJIAN', 'NUMPANG_KELUAR', 'MUTASI', 'PERUBAHAN', 'CETAK_ULANG'])
                    ->nullable()
                    ->after('name');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('jenis_pengujians') && Schema::hasColumn('jenis_pengujians', 'group')) {
            Schema::table('jenis_pengujians', function (Blueprint $table) {
                $table->dropColumn('group');
            });
        }
    }
};
