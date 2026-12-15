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
        Schema::table('sertifikasi_kendaraans', function (Blueprint $table) {
            $table->index('kendaraan_id', 'idx_sertifikasi_kendaraan_id');
        });

        Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
            $table->index('kendaraan_id', 'idx_spesifikasi_kendaraan_id');
        });

        Schema::table('uraian_sumbu_kendaraans', function (Blueprint $table) {
            $table->index('kendaraan_id', 'idx_uraian_sumbu_kendaraan_id');
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->index('kabupaten', 'idx_kendaraans_kabupaten');
            $table->index('nomor_uji', 'idx_kendaraans_nomor_uji');
            $table->index('nomor_kendaraan', 'idx_kendaraans_nomor_kendaraan');
            $table->index('tanggal_mati_uji', 'idx_kendaraans_tanggal_mati_uji');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sertifikasi_kendaraans', function (Blueprint $table) {
            $table->dropIndex('idx_sertifikasi_kendaraan_id');
        });

        Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
            $table->dropIndex('idx_spesifikasi_kendaraan_id');
        });

        Schema::table('uraian_sumbu_kendaraans', function (Blueprint $table) {
            $table->dropIndex('idx_uraian_sumbu_kendaraan_id');
        });

        Schema::table('kendaraans', function (Blueprint $table) {
            $table->dropIndex('idx_kendaraans_kabupaten');
            $table->dropIndex('idx_kendaraans_nomor_uji');
            $table->dropIndex('idx_kendaraans_nomor_kendaraan');
            $table->dropIndex('idx_kendaraans_tanggal_mati_uji');
        });
    }
};
