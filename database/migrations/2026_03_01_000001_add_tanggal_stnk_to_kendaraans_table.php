<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Menambahkan kolom tanggal_stnk (Tanggal STNK kendaraan) ke tabel kendaraans.
     * Kolom ini digunakan untuk mengisi tgl_registrasi di datapengujian.
     */
    public function up(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            if (!Schema::hasColumn('kendaraans', 'tanggal_stnk')) {
                $table->dateTime('tanggal_stnk')->nullable()->after('tanggal_mati_uji')
                    ->comment('Tanggal STNK kendaraan, digunakan untuk tgl_registrasi di datapengujian');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            if (Schema::hasColumn('kendaraans', 'tanggal_stnk')) {
                $table->dropColumn('tanggal_stnk');
            }
        });
    }
};
