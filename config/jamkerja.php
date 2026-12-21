<?php

/**
 * Auto-logout di luar jam kerja — keputusan owner 21 Des 2026:
 * "semua user ke logout otomatis di luar jam kerja yaitu jam 5 sore;
 *  logout tiap 1 jam di luar jam kerja biar akun tidak disalahgunakan;
 *  jd jam auto logout itu 5 sore sampai 6 pagi; normal lagi di jam 6".
 *
 * Window auto-logout: 17:00–06:00 WIB (wrap tengah malam).
 * - Sesi yang login pada jam kerja (06:00–16:59) → langsung logout begitu
 *   window terbuka (middleware CekJamKerja).
 * - Sesi malam → masa sesi dibatasi `masa_sesi` menit (default 60 = "tiap 1 jam")
 *   + purge semua sesi per jam via command jamkerja:purge-sesi (cron/scheduler).
 * - 06:00–17:00 → normal (SESSION_LIFETIME standar aplikasi).
 *
 * Toggle: JAM_KERJA_AKTIF di .env (default false — aman sampai diaktifkan
 * eksplisit, termasuk saat promote ke prod).
 */
return [
    'aktif' => filter_var(env('JAM_KERJA_AKTIF', 'false'), FILTER_VALIDATE_BOOLEAN),

    // Window auto-logout (format HH:mm, boleh wrap tengah malam)
    'logout_mulai' => env('JAM_KERJA_MULAI', '17:00'),
    'logout_selesai' => env('JAM_KERJA_SELESAI', '06:00'),

    // Masa maksimum sesi yang login DI LUAR jam kerja (menit) — "tiap 1 jam"
    'masa_sesi' => (int) env('JAM_KERJA_MASA_SESI', 60),

    // Role yang dikecualikan (maintenance malam) — comma-separated di .env
    'kecuali_role' => array_values(array_filter(array_map(
        'trim',
        explode(',', (string) env('JAM_KERJA_KECUALI_ROLE', 'superadmin'))
    ))),
];
