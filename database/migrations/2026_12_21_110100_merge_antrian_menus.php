<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Merger menu antrian (keputusan owner 21 Des 2026):
 * - Display Antrian (4), Cetak Antrian (5), Panggil Antrian (6) dinonaktifkan
 *   dari sidebar — fungsinya lebur ke satu halaman "Dashboard Antrian" (3)
 *   dengan tab: Status | Panggil & Cetak | Layar TV.
 * - URL lama /cetakantrian & /panggilantrian di-redirect ke /dashboardantrian.
 * - Route publik /antrian (layar TV) tetap ada di luar menu.
 * Baris hanya di-set active=0 (jejak audit + privileges role tidak diutak-atik).
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('ms_menu')->whereIn('id', [4, 5, 6])->update([
            'active' => 0,
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('ms_menu')->whereIn('id', [4, 5, 6])->update([
            'active' => 1,
            'updated_at' => now(),
        ]);
    }
};
