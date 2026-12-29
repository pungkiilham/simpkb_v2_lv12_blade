<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Constant;
use App\Models\DataArea;
use App\Models\JenisPengujian;
use App\Models\Kendaraan;
use App\Models\RekomLangsung;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Rekom Langsung (29 Des 2026) — proses rekomendasi Mutasi Keluar / Numpang
 * Keluar LANGSUNG dari data kendaraan, TANPA pendaftaran (permintaan owner:
 * "vendor do rekom and check the rekom status from kendaraan").
 *
 * Alur (rev-2 — sesuai "Dokumentasi API BLUe Middle"): cari kendaraan -> DUA
 * form independen:
 * - CEK STATUS (dok 2.13 "CEK DATA PENERBITAN TERAKHIR", prefix lastexam,
 *   param nouji SAJA, read-only)
 * - KIRIM REKOM (dok 2.14 "SEND DATA NUMPANG UJI KELUAR / MUTASI KELUAR",
 *   prefix insertexam, param nouji + status_penerbitan (5=Numpang Uji Keluar /
 *   6=Mutasi Keluar) + area_code_tujuan — MENULIS ke sistem kementrian).
 *
 * PENGAMAN AKSES (vendor only, dua lapis):
 * 1. Route: middleware auth + menuPrivilege:43 (menu 43 hanya di role_menu
 *    role 4; admin/superadmin DI-BYPASS middleware → tidak cukup sendiri).
 * 2. guardVendor(): hard abort 403 kecuali role_id === 4 (vendor).
 *
 * AUDIT: tiap panggilan API (termasuk gagal/token kosong) dicatat ke tabel
 * rekom_langsungs (= sumber riwayat + ekspor Excel) DAN ke activity_logs
 * (menu Log Aktivitas) via ActivityLog::catat.
 *
 * Panggilan API meniru pola RekomController (payload token/prefix/param ke
 * config services.kemenhub) — sengaja tidak mengubah RekomController yang
 * sedang berjalan.
 */
class RekomLangsungController extends Controller
{
    private const AKSI_CEK = 'cek';
    private const AKSI_KIRIM = 'kirim';

    // ====== ACCESS ======

    private function guardVendor(): void
    {
        $user = auth()->user();
        abort_unless(
            $user && (int) $user->role_id === 4,
            403,
            'Fitur Rekom Langsung khusus untuk role vendor.'
        );
    }

    // ====== HALAMAN ======

    public function index(Request $request)
    {
        $this->guardVendor();

        $q = trim((string) $request->query('q', ''));
        $kendaraans = collect();

        if ($q !== '') {
            $kendaraans = Kendaraan::with('area')
                ->where(function ($w) use ($q) {
                    $w->where('nomor_kendaraan', 'like', "%{$q}%")
                        ->orWhere('nomor_uji', 'like', "%{$q}%")
                        ->orWhere('nama_pemilik', 'like', "%{$q}%");
                })
                ->orderBy('nomor_kendaraan')
                ->limit(25)
                ->get();
        }

        $areas = DataArea::where('area_active', 1)
            ->orderBy('area_name')
            ->get(['area_code', 'area_name']);

        $jenisList = JenisPengujian::where('group', Constant::REKOM)
            ->where('active', 1)
            ->orderBy('id')
            ->get(['id', 'name']);

        $logs = RekomLangsung::orderByDesc('created_at')->limit(15)->get();

        return view('pages.jenisLayanan.rekom.langsung', compact('kendaraans', 'q', 'areas', 'jenisList', 'logs'));
    }

    // ====== AKSI ======

    /**
     * Form CEK STATUS (dok 2.13 "CEK DATA PENERBITAN TERAKHIR") — prefix
     * lastexam, param HANYA nouji. READ-ONLY (tidak menulis apa pun ke
     * kementrian). Response sukses berisi data penerbitan terakhir Kendaraan.
     */
    public function cekStatus(Request $request)
    {
        $this->guardVendor();

        // Rev-2: no uji bisa diketik langsung (mode manual) — kendaraan hanya konteks opsional
        $data = $request->validate([
            'kendaraan_id' => 'nullable|string',
            'nouji'        => 'required|string|max:50',
        ]);

        $k = null;
        if ($request->filled('kendaraan_id')) {
            $k = Kendaraan::find($request->input('kendaraan_id'));
            if (!$k) {
                return response()->json(['success' => false, 'message' => 'Data kendaraan tidak ditemukan.'], 422);
            }
        }

        $nouji = trim((string) $data['nouji']);

        // Dok 2.13: param = { nouji } saja
        $call = $this->callKemenhub('lastexam', ['nouji' => $nouji]);

        $ok = $call['http_ok'] && (bool) ($call['result']['status'] ?? false);
        $exam = (is_array($call['result']['data'] ?? null)) ? $call['result']['data'] : null;
        $ringkas = $this->ringkasHasilCek($exam);

        if ($ok) {
            $message = 'Penerbitan terakhir ditemukan (kode: ' . ($ringkas['exam_code'] ?? $nouji) . ').';
        } else {
            $message = $call['result']['message'] ?? $call['message'] ?? 'Data tidak ditemukan di sistem kementrian.';
        }

        $this->catatLog($request, $k, $nouji, null, null, self::AKSI_CEK, $ok, $message, $call['result']);
        $nopolTxt = $k?->nomor_kendaraan ? $k->nomor_kendaraan . ' ' : '';
        ActivityLog::catat(
            'Rekom Langsung — Cek Status',
            "Cek penerbitan terakhir {$nopolTxt}(nouji {$nouji}) → "
                . ($ok ? 'BERHASIL: ' . $message : 'GAGAL: ' . mb_substr((string) $message, 0, 300))
        );

        return response()->json([
            'success' => $ok,
            'message' => $ok
                ? 'Cek status berhasil — data penerbitan terakhir ditemukan.'
                : $message,
            'data_penerbitan' => $ringkas,
            'raw' => $call['result'],
        ], $ok ? 200 : ($call['http_ok'] ? 422 : 500));
    }

    /**
     * Ringkas response lastexam utk log + tampilan (JANGAN simpan blob/100+
     * field alatuji_* — ambil field identitas & status saja).
     */
    private function ringkasHasilCek(?array $exam): ?array
    {
        if (!$exam) {
            return null;
        }

        // Map issuance_id (dok 2.12/2.14)
        $penerbitan = [
            1 => 'Daftar Baru', 2 => 'Perpanjangan', 3 => 'Rusak', 4 => 'Hilang',
            5 => 'Numpang Uji Keluar', 6 => 'Mutasi Keluar', 7 => 'Numpang Uji Masuk',
            8 => 'Mutasi Masuk', 9 => 'Ubah Bentuk',
        ];
        $iss = (int) ($exam['issuance_id'] ?? 0);

        return [
            'exam_code'   => $exam['exam_code'] ?? null,
            'owner_name'  => $exam['owner_name'] ?? null,
            'norangka'    => $exam['norangka'] ?? null,
            'nomesin'     => $exam['nomesin'] ?? null,
            'penerbitan'  => $penerbitan[$iss] ?? ($iss ?: null),
            'sertifikat'  => $exam['certificate_number'] ?? null,
            'tgluji'      => $exam['tgluji'] ?? null,
            'dibuat'      => isset($exam['created_at']) ? date('d/m/Y H:i', strtotime((string) $exam['created_at'])) : null,
        ];
    }

    /**
     * Form KIRIM REKOM (dok 2.14 "SEND DATA NUMPANG UJI KELUAR / MUTASI
     * KELUAR") — prefix insertexam; MENULIS data ke sistem kementrian.
     * Param: nouji + status_penerbitan (5/6) + area_code_tujuan.
     * Form independen dari Cek Status (tanpa guard urutan).
     */
    public function kirim(Request $request)
    {
        $this->guardVendor();

        // Rev-2: no uji bisa diketik langsung (mode manual) — kendaraan hanya konteks opsional
        $data = $request->validate([
            'kendaraan_id'       => 'nullable|string',
            'nouji'              => 'required|string|max:50',
            'jenis_pengujian_id' => 'required|integer',
            'area_code_tujuan'   => 'required|string',
        ]);

        $k = null;
        if ($request->filled('kendaraan_id')) {
            $k = Kendaraan::find($request->input('kendaraan_id'));
            if (!$k) {
                return response()->json(['success' => false, 'message' => 'Data kendaraan tidak ditemukan.'], 422);
            }
        }

        $jenis = JenisPengujian::where('group', Constant::REKOM)
            ->where('active', 1)
            ->where('id', $data['jenis_pengujian_id'])
            ->first();
        if (!$jenis) {
            return response()->json(['success' => false, 'message' => 'Jenis layanan tidak valid untuk Rekom (harus Mutasi Keluar / Numpang Keluar).'], 422);
        }

        $area = DataArea::where('area_code', $data['area_code_tujuan'])->first();
        if (!$area) {
            return response()->json(['success' => false, 'message' => 'Area tujuan tidak dikenal.'], 422);
        }

        $nouji = trim((string) $data['nouji']);

        // Dok 2.14: param = nouji + status_penerbitan + area_code_tujuan
        $call = $this->callKemenhub('insertexam', [
            'nouji'             => $nouji,
            'status_penerbitan' => (int) $jenis->id,
            'area_code_tujuan'  => $area->area_code,
        ]);

        $ok = $call['http_ok'] && (bool) ($call['result']['status'] ?? false);
        $message = $ok
            ? ($call['result']['message'] ?? 'Rekom berhasil dikirim ke kementrian.')
            : $call['message'];

        $this->catatLog($request, $k, $nouji, $jenis, $area->area_code, self::AKSI_KIRIM, $ok, $message, $call['result']);
        $nopolTxt = $k?->nomor_kendaraan ? $k->nomor_kendaraan . ' ' : '';
        ActivityLog::catat(
            'Rekom Langsung — Kirim',
            "Kirim rekomendasi {$nopolTxt}(nouji {$nouji}) — {$jenis->name}, area tujuan {$area->area_code} → "
                . ($ok ? 'TERKIRIM' : 'GAGAL') . ': ' . mb_substr((string) $message, 0, 300)
        );

        if ($ok) {
            return response()->json([
                'success' => true,
                'message' => 'Rekom berhasil dikirim dan diterima sistem kementrian.',
                'raw' => $call['result'],
                'processed_at' => now()->locale('id')->translatedFormat('d M Y') . ' • ' . now()->format('H.i'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'raw' => $call['result'],
        ], $call['http_ok'] ? 422 : 500);
    }

    // ====== EKSPOR ======

    /**
     * Ekspor riwayat Rekom Langsung (Excel) — "jaga-jaga kalau diminta".
     */
    public function export(Request $request)
    {
        $this->guardVendor();

        $logs = RekomLangsung::orderByDesc('created_at')->limit(10000)->get();

        return Excel::download(
            new \App\Exports\RekomLangsungExport($logs),
            'rekom-langsung-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    // ====== HELPERS ======

    /**
     * Catat aksi ke tabel riwayat (rekom_langsungs).
     * Kendaraan boleh null (mode manual — no uji diketik langsung);
     * jenis/area null untuk aksi 'cek' (dok 2.13 hanya butuh nouji).
     */
    private function catatLog(Request $request, ?Kendaraan $k, string $nouji, ?JenisPengujian $jenis, ?string $areaCode, string $aksi, bool $success, ?string $message, ?array $response = null): void
    {
        try {
            $user = $request->user();
            RekomLangsung::create([
                'user_id'            => $user?->id,
                'user_name'          => $user?->nama_lengkap ?? $user?->username ?? 'vendor',
                'kendaraan_id'       => $k?->id,
                'nopol'              => $k?->nomor_kendaraan,
                'nouji'              => $nouji,
                'nama_pemilik'       => $k?->nama_pemilik,
                'jenis_pengujian_id' => $jenis?->id,
                'jenis_label'        => $jenis?->name,
                'area_code_tujuan'   => $areaCode,
                'aksi'               => $aksi,
                'success'            => $success,
                'message'            => $message !== null ? mb_substr($message, 0, 500) : null,
                'response_json'      => $response !== null ? json_encode($response, JSON_UNESCAPED_UNICODE) : null,
            ]);
        } catch (\Throwable $e) {
            // Log riwayat gagal — jangan gagalkan aksi utama; jejak tetap ada di Log Aktivitas.
            Log::warning('RekomLangsung catatLog gagal: ' . $e->getMessage());
        }
    }

    /**
     * Panggil API kementrian (pola sama dgn RekomController::callKemenhubGlobalApi).
     */
    private function callKemenhub(string $prefix, array $param): array
    {
        $token = (string) config('services.kemenhub.token');
        if ($token === '') {
            return [
                'http_ok' => false,
                'message' => 'Token Kemenhub belum dikonfigur di server (.env KEMENHUB_API_TOKEN).',
                'result'  => null,
            ];
        }
        $url = (string) config('services.kemenhub.url');
        $payload = ['token' => $token, 'prefix' => $prefix, 'param' => $param];

        Log::info('Kemenhub Global API request (Rekom Langsung)', [
            'endpoint' => $url,
            'prefix'   => $prefix,
            'param'    => $param,
        ]);

        try {
            $response = Http::timeout((int) config('services.kemenhub.timeout', 30))
                ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
                ->post($url, $payload);
        } catch (\Throwable $e) {
            Log::error('Kemenhub Global API exception (Rekom Langsung)', [
                'prefix' => $prefix,
                'error'  => $e->getMessage(),
            ]);
            return [
                'http_ok' => false,
                'message' => 'Gagal menghubungi sistem kementrian: ' . $e->getMessage(),
                'result'  => null,
            ];
        }

        $result = $response->json();
        if (!is_array($result)) {
            $result = [
                'status'  => false,
                'message' => 'Response sistem kementrian tidak valid.',
                'raw'     => mb_substr((string) $response->body(), 0, 1000),
            ];
        }

        Log::info('Kemenhub Global API response (Rekom Langsung)', [
            'prefix'      => $prefix,
            'http_status' => $response->status(),
            'response'    => $result,
        ]);

        return [
            'http_ok' => $response->successful(),
            'message' => $response->successful()
                ? 'OK'
                : ($result['message'] ?? ('Sistem kementrian mengembalikan status HTTP ' . $response->status())),
            'result'  => $result,
        ];
    }
}