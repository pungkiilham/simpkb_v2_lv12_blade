<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Normalisasi kabupaten → "Kota Batu" (25 Des 2026, permintaan owner).
 * Filter Asal master kendaraan diganti: Semua / Kota Batu / Luar Kota.
 * Semua nilai kabupaten yang mengandung keyword "batu" (mis. 'BATU')
 * diseragamkan jadi 'Kota Batu'; sisanya (Numpang Uji, Mutasi Keluar,
 * nama kota lain, NULL) = Luar Kota (difilter di controller).
 * down(): tidak bisa di-rollback dengan aman (nilai asli tidak dibackup).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('kendaraans')
            ->where('kabupaten', 'like', '%batu%')
            ->where('kabupaten', '!=', 'Kota Batu')
            ->update(['kabupaten' => 'Kota Batu']);
    }

    public function down(): void
    {
        // Normalisasi data satu arah — tidak ada nilai asli yang bisa dikembalikan.
    }
};
