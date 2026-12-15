<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     * Menambahkan opsi 'REKOM' pada kolom enum 'group' di tabel jenis_pengujians.
     */
    public function up(): void
    {
        if (!Schema::hasTable('jenis_pengujians') || !Schema::hasColumn('jenis_pengujians', 'group')) {
            return;
        }

        DB::statement(
            "ALTER TABLE `jenis_pengujians`
             MODIFY COLUMN `group`
             ENUM('PENGUJIAN','NUMPANG_KELUAR','MUTASI','PERUBAHAN','CETAK_ULANG','REKOM')
             NULL"
        );
    }

    /**
     * Reverse the migrations.
     * Mengembalikan enum ke nilai semula (tanpa 'REKOM').
     * Baris yang sudah bernilai 'REKOM' akan diset NULL sebelum rollback
     * agar tidak ada data yang error saat opsi dihapus.
     */
    public function down(): void
    {
        if (!Schema::hasTable('jenis_pengujians') || !Schema::hasColumn('jenis_pengujians', 'group')) {
            return;
        }

        // Nullify rows that use the value being removed to avoid constraint error
        DB::table('jenis_pengujians')
            ->where('group', 'REKOM')
            ->update(['group' => null]);

        DB::statement(
            "ALTER TABLE `jenis_pengujians`
             MODIFY COLUMN `group`
             ENUM('PENGUJIAN','NUMPANG_KELUAR','MUTASI','PERUBAHAN','CETAK_ULANG')
             NULL"
        );
    }
};
