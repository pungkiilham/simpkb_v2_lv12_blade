<?php

namespace App\Http\Middleware;

use App\Support\JamKerja;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Auto-logout semua user di luar jam kerja — 26 Des 2026: aturan + hari +
 * jam dibaca dari DB (Vendor Settings) via App\Support\JamKerja (cache 60 dtk),
 * config/jamkerja.php hanya fallback + kecuali_role. Ringkas:
 * - Di dalam jam kerja (default 06:00–16:59, hari sesuai setting) → lolos.
 * - Di luar jam kerja + sesi login jam kerja → langsung logout.
 * - Di luar jam kerja + sesi login malam → logout setelah `masa_sesi` menit.
 * - Sesi lama tanpa login_at → logout (tidak bisa diverifikasi umurnya).
 * Role pada `kecuali_role` (default: superadmin) tidak terkena.
 */
class CekJamKerja
{
    public function handle(Request $request, Closure $next): Response
    {
        $cfg = JamKerja::cfg();
        if (empty($cfg['aktif'])) {
            return $next($request);
        }

        // Di dalam jam kerja (hari + window dari DB) → normal.
        if (JamKerja::isDalamJamKerja()) {
            return $next($request);
        }

        $user = $request->user();
        if ($user && in_array($user->role?->name, $cfg['kecuali_role'], true)) {
            return $next($request);
        }

        $loginAt = $request->session()->get('login_at');
        $loginTs = $loginAt ? \Illuminate\Support\Carbon::parse($loginAt) : null;

        // Tanpa login_at (sesi sebelum fitur ini) → anggap kedaluwarsa.
        $logout = $loginTs === null;

        if (!$logout) {
            if (JamKerja::isDalamJamKerja($loginTs)) {
                // Login pada jam kerja → langsung logout di luar jam kerja.
                $logout = true;
            } elseif ($loginTs->lte(now()->copy()->subMinutes($cfg['masa_sesi']))) {
                // Sesi malam melewati masa batas ("tiap 1 jam" default).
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
            'Di luar jam kerja (' . JamKerja::windowLabel() . ' WIB) — sesi ditutup otomatis. '
                . 'Sistem normal kembali pukul ' . $cfg['mulai'] . '.'
        );
    }
}
