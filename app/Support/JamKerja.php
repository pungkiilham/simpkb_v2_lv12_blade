<?php

namespace App\Support;

use App\Models\VendorSetting;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Sumber tunggal setting Jam Kerja & Auto-logout (26 Des 2026).
 *
 * Sebelumnya seluruh aturan di config/jamkerja.php via .env (window
 * auto-logout 17:00–06:00 = kebalikan jam kerja 06:00–17:00). Sekarang
 * nilai bisa diubah vendor dari halaman Vendor Settings (DB vendor_settings)
 * + konsep HARI kerja; config/jamkerja.php tetap jadi fallback dan sumber
 * 'kecuali_role'.
 *
 * Semantik:
 * - 'aktif' false → sistem selalu normal (tidak ada auto-logout).
 * - Jam kerja = [mulai, selesai) pada hari-hari di 'hari' (0=Minggu..6=Sabtu).
 *   Window boleh wrap tengah malam (mis. 18:00–02:00).
 * - Di luar jam kerja → middleware CekJamKerja auto-logout (sesi login jam
 *   kerja langsung ditutup; sesi malam dibatasi 'masa_sesi' menit).
 */
class JamKerja
{
    public const CACHE_KEY = 'jamkerja:cfg';

    /**
     * Konfigurasi aktif (DB menimpa config; cache 60 dtk — middleware dipanggil
     * tiap request, Phase 1 discipline).
     */
    public static function cfg(): array
    {
        return Cache::remember(self::CACHE_KEY, 60, function () {
            $cfg = config('jamkerja');
            $vs = VendorSetting::getSettings();

            $hari = $vs->hari_kerja; // cast array|null
            if (!is_array($hari) || count($hari) === 0) {
                $hari = [0, 1, 2, 3, 4, 5, 6]; // default: setiap hari (perilaku lama)
            }

            return [
                'aktif' => (bool) ($vs->jam_kerja_aktif ?? !empty($cfg['aktif'])),
                'hari' => array_values(array_map('intval', $hari)),
                'mulai' => (string) ($vs->jam_kerja_mulai ?: ($cfg['logout_selesai'] ?? '06:00')),
                'selesai' => (string) ($vs->jam_kerja_selesai ?: ($cfg['logout_mulai'] ?? '17:00')),
                'masa_sesi' => (int) ($vs->masa_sesi ?: ($cfg['masa_sesi'] ?? 60)),
                'kecuali_role' => $cfg['kecuali_role'] ?? ['superadmin'],
            ];
        });
    }

    /** Buang cache setelah setting diubah dari UI. */
    public static function flushCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Apakah $at (default: sekarang) berada DI DALAM jam kerja?
     * aktif=false → selalu true (sistem normal).
     */
    public static function isDalamJamKerja(?Carbon $at = null): bool
    {
        $cfg = self::cfg();

        if (empty($cfg['aktif'])) {
            return true;
        }

        $at = $at ? Carbon::parse($at) : now();
        $dow = (int) $at->dayOfWeek; // 0=Minggu..6=Sabtu
        $inDay = in_array($dow, $cfg['hari'], true);

        [$m, $s] = [self::toMin($cfg['mulai']), self::toMin($cfg['selesai'])];
        $menit = $at->hour * 60 + $at->minute;

        if ($s > $m) {
            // Window hari sama (06:00–17:00)
            return $inDay && $menit >= $m && $menit < $s;
        }

        if ($s < $m) {
            // Wrap tengah malam (mis. 18:00–02:00): mulai hari ini ATAU
            // lanjut dari hari kerja kemarin yang masih belum selesai.
            $dowKemarin = (int) $at->copy()->subDay()->dayOfWeek;

            return ($inDay && $menit >= $m)
                || (in_array($dowKemarin, $cfg['hari'], true) && $menit < $s);
        }

        // mulai == selesai → treated sebagai sepanjang hari pada hari kerja
        return $inDay;
    }

    /** Label window jam kerja utk pesan UI, mis. "06:00–17:00". */
    public static function windowLabel(): string
    {
        $cfg = self::cfg();

        return $cfg['mulai'] . '–' . $cfg['selesai'];
    }

    public static function toMin(string $hhmm): int
    {
        return ((int) substr($hhmm, 0, 2)) * 60 + ((int) substr($hhmm, 3, 2));
    }

    /** Nama hari Indonesia untuk label UI/log. */
    public static function namaHari(int $dow): string
    {
        return ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'][$dow] ?? (string) $dow;
    }
}
