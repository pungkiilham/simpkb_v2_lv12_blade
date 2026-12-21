<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-logout semua user di luar jam kerja (window 17:00–06:00 WIB).
 * Lihat config/jamkerja.php untuk aturan lengkap. Ringkas:
 * - 06:00–16:59 (jam kerja) → lolos.
 * - Window auto-logout + sesi login jam kerja → langsung logout ("jam 5 sore").
 * - Window auto-logout + sesi login malam → logout setelah `masa_sesi` menit
 *   ("tiap 1 jam di luar jam kerja, biar akun tidak disalahgunakan").
 * - Sesi lama tanpa login_at → logout (tidak bisa diverifikasi umurnya).
 * Role pada `kecuali_role` (default: superadmin) tidak terkena.
 */
class CekJamKerja
{
    public function handle(Request $request, Closure $next): Response
    {
        $cfg = config('jamkerja');
        if (empty($cfg['aktif'])) {
            return $next($request);
        }

        $now = now();
        $menit = $now->hour * 60 + $now->minute;
        $mulai = $this->toMinutes($cfg['logout_mulai']);       // 17:00
        $selesai = $this->toMinutes($cfg['logout_selesai']);   // 06:00

        // Dalam jam kerja (06:00–16:59) → normal.
        $dalamJamKerja = $menit >= $selesai && $menit < $mulai;
        if ($dalamJamKerja) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && in_array($user->role?->name, $cfg['kecuali_role'], true)) {
            return $next($request);
        }

        $loginAt = $request->session()->get('login_at');
        $loginTs = $loginAt ? Carbon::parse($loginAt) : null;

        // Tanpa login_at (sesi sebelum fitur ini) → anggap kedaluwarsa.
        $logout = $loginTs === null;

        if (!$logout) {
            $lm = $loginTs->hour * 60 + $loginTs->minute;
            $loginJamKerja = $lm >= $selesai && $lm < $mulai;

            if ($loginJamKerja) {
                // Login pada jam kerja → langsung logout di window auto-logout.
                $logout = true;
            } elseif ($loginTs->lte($now->copy()->subMinutes((int) $cfg['masa_sesi']))) {
                // Sesi malam melewati masa batas (tiap 1 jam).
                $logout = true;
            }
        }

        if (!$logout) {
            return $next($request);
        }

        if ($user) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return redirect()->route('login')->with(
            'warning',
            'Di luar jam kerja (' . $cfg['logout_mulai'] . '–' . $cfg['logout_selesai'] . ' WIB) — sesi ditutup otomatis. '
                . 'Sistem normal kembali pukul ' . $cfg['logout_selesai'] . '.'
        );
    }

    private function toMinutes(string $hhmm): int
    {
        return ((int) substr($hhmm, 0, 2)) * 60 + ((int) substr($hhmm, 3, 2));
    }
}
