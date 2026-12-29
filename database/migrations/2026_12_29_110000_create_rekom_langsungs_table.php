<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * tabel rekom_langsungs (29 Des 2026) — log aksi fitur "Rekom Langsung"
 * (proses rekomendasi Mutasi/Numpang Keluar langsung dari kendaraan, TANPA
 * pendaftaran; khusus role vendor). Tiap aksi (cek status / proses) ke API
 * kementrian dicatat di baris sini + entri activity_logs (Log Aktivitas).
 * Tabel yang sama = sumber ekspor Excel riwayat.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('rekom_langsungs')) {
            return;
        }

        Schema::create('rekom_langsungs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable()->index();
            $table->string('user_name', 100)->nullable();
            $table->string('kendaraan_id', 36);            // uuid kendaraans.id
            $table->string('nopol', 50)->nullable();       // nomor_kendaraan
            $table->string('nouji', 50)->nullable();       // nomor_uji (kunci API kementrian)
            $table->string('nama_pemilik', 150)->nullable();
            $table->unsignedInteger('jenis_pengujian_id')->nullable(); // 5 = Numpang Keluar, 6 = Mutasi Keluar (null utk aksi cek — dok 2.13 hanya nouji)
            $table->string('jenis_label', 50)->nullable();
            $table->string('area_code_tujuan', 20)->nullable();        // DataArea.area_code (null utk aksi cek)
            $table->string('aksi', 10);                    // 'cek' | 'kirim'
            $table->boolean('success')->default(false);
            $table->string('message', 500)->nullable();    // pesan API kementrian / error
            $table->text('response_json')->nullable();     // response mentah kementrian
            $table->timestamps();

            $table->index(['kendaraan_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekom_langsungs');
    }
};