<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom area_id (daerah tujuan) ke tabel pendaftarans
     * untuk kebutuhan layanan mutasi/numpang keluar.
     * 
     * Juga menambahkan issuance_id ke jenis_pengujians untuk mapping statuspenerbitan
     * ke tabel DataIssuance.
     */
    public function up(): void
    {
        // Tambah area_id ke pendaftarans (daerah tujuan untuk mutasi/numpang keluar)
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (!Schema::hasColumn('pendaftarans', 'area_id')) {
                $table->unsignedInteger('area_id')->nullable()->after('nosuratkehilangan')
                    ->comment('Daerah tujuan untuk layanan mutasi/numpang keluar');
            }
        });

        // Tambah issuance_id ke jenis_pengujians untuk mapping ke DataIssuance
        Schema::table('jenis_pengujians', function (Blueprint $table) {
            if (!Schema::hasColumn('jenis_pengujians', 'issuance_id')) {
                $table->unsignedInteger('issuance_id')->nullable()->after('group')
                    ->comment('FK ke DataIssuance untuk menentukan statuspenerbitan');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pendaftarans', function (Blueprint $table) {
            if (Schema::hasColumn('pendaftarans', 'area_id')) {
                $table->dropColumn('area_id');
            }
        });

        Schema::table('jenis_pengujians', function (Blueprint $table) {
            if (Schema::hasColumn('jenis_pengujians', 'issuance_id')) {
                $table->dropColumn('issuance_id');
            }
        });
    }
};
