<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Perawatan Aset tetap (keputusan owner 22 Des 2026): jadwal berbasis waktu,
 * auto-berulang dengan interval bulan pilihan, riwayat + dokumentasi foto,
 * penanda aset perlu tindakan/rusak. Menu 39 "Perawatan Aset".
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_maintenances', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('asset_id');
            $t->enum('jenis', ['rutin', 'perbaikan', 'inspeksi'])->default('rutin');
            $t->string('judul', 150);
            $t->date('tanggal_jadwal');
            $t->enum('status', ['terjadwal', 'selesai', 'batal'])->default('terjadwal');
            $t->text('catatan_rencana')->nullable();      // catatan utk maintenance berikutnya
            $t->date('tanggal_selesai')->nullable();
            $t->text('catatan_pelaksanaan')->nullable();  // laporan pengerjaan
            $t->string('pelaksana', 120)->nullable();
            $t->unsignedTinyInteger('interval_bulan')->default(0); // 0=sekali; N=berulang tiap N bulan
            $t->unsignedInteger('user_id')->nullable();
            $t->timestamps();

            $t->index('asset_id');
            $t->index(['status', 'tanggal_jadwal']);
            $t->foreign('asset_id')->references('id')->on('assets')->cascadeOnDelete();
            $t->foreign('user_id')->references('id')->on('users');
        });

        Schema::create('asset_maintenance_photos', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('maintenance_id');
            $t->string('path');
            $t->integer('position')->default(0);
            $t->timestamps();

            $t->index('maintenance_id');
            $t->foreign('maintenance_id')->references('id')->on('asset_maintenances')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_maintenance_photos');
        Schema::dropIfExists('asset_maintenances');
    }
};
