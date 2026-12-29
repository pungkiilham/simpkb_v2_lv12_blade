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
 * Alur: cari kendaraan -> form terisi otomatis (jenis layanan + area tujuan)
 * -> "Cek Status" (API kementrian prefix lastexam, read-only) -> "Proses
 * Rekom" (prefix insertexam; butuh cek sukses maks 30 menit terakhir).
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
    private const AKSI_PROSES = 'proses';
    private const JENDELA_CEK_MENIT = 30;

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
     * Cek status rekomendasi ke sistem kementrian (prefix lastexam) — READ-ONLY.
     */
    public function cekStatus(Request $request)
    {
        $this->guardVendor();

        [$k, $jenis, $areaCode, $err] = $this->resolveInput($request);
        if ($err !== null) {
            return response()->json(['success' => false, 'message' => $err], 422);
        }

        if (empty($k->nomor_uji)) {
            $this->catatLog($request, $k, $jenis, $areaCode, self::AKSI_CEK, false, 'Nomor uji kendaraan tidak tersedia.');
            return response()->json(['success' => false, 'message' => 'Nomor uji kendaraan tidak tersedia.'], 422);
        }

        $call = $this->callKemenhub('lastexam', [
            'nouji'              => $k->nomor_uji,
            'status_penerbitan'  => (int) $jenis->id,
            'area_code_tujuan'   => $areaCode,
        ]);

        $ok = $call['http_ok'] && (bool) ($call['result']['status'] ?? false);
        $message = $ok
            ? ($call['result']['message'] ?? 'Data kendaraan ditemukan di sistem kementrian.')
            : $call['message'];

        $this->catatLog($request, $k, $jenis, $areaCode, self::AKSI_CEK, $ok, $message, $call['result']);
        ActivityLog::catat(
            'Rekom Langsung — Cek Status',
            "Cek status rekomendasi {$k->nomor_kendaraan} (nouji {$k->nomor_uji}) — {$jenis->name}, area tujuan {$areaCode} → "
                . ($ok ? 'BERHASIL' : 'GAGAL') . ': ' . mb_substr((string) $message, 0, 300)
        );

        if ($ok) {
            return response()->json([
                'success' => true,
                'message' => 'Cek status berhasil — data kendaraan terdaftar di sistem kementrian.',
                'kemenhub_result' => $call['result'],
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'kemenhub_result' => $call['result'],
        ], $call['http_ok'] ? 422 : 500);
    }

    /**
     * Proses rekomendasi ke sistem kementrian (prefix insertexam).
     * Guard: harus ada "Cek Status" SUKSES utk kombinasi yang sama
     * maks 30 menit terakhir (meniru semantik lookup-then-proses alur lama).
     */
    public function proses(Request $request)
    {
        $this->guardVendor();

        [$k, $jenis, $areaCode, $err] = $this->resolveInput($request);
        if ($err !== null) {
            return response()->json(['success' => false, 'message' => $err], 422);
        }

        $cekOk = RekomLangsung::where('kendaraan_id', $k->id)
            ->where('jenis_pengujian_id', $jenis->id)
            ->where('area_code_tujuan', $areaCode)
            ->where('aksi', self::AKSI_CEK)
            ->where('success', true)
            ->where('created_at', '>=', now()->subMinutes(self::JENDELA_CEK_MENIT))
            ->exists();

        if (!$cekOk) {
            return response()->json([
                'success' => false,
                'message' => 'Lakukan "Cek Status" terlebih dahulu dan berhasil (maks ' . self::JENDELA_CEK_MENIT . ' menit terakhir) sebelum memproses.',
            ], 422);
        }

        if (empty($k->nomor_uji)) {
            $this->catatLog($request, $k, $jenis, $areaCode, self::AKSI_PROSES, false, 'Nomor uji kendaraan tidak tersedia.');
            return response()->json(['success' => false, 'message' => 'Nomor uji kendaraan tidak tersedia.'], 422);
        }

        $call = $this->callKemenhub('insertexam', [
            'nouji'              => $k->nomor_uji,
            'status_penerbitan'  => (int) $jenis->id,
            'area_code_tujuan'   => $areaCode,
        ]);

        $ok = $call['http_ok'] && (bool) ($call['result']['status'] ?? false);
        $message = $ok
            ? ($call['result']['message'] ?? 'Rekom berhasil diproses dan diterima.')
            : $call['message'];

        $this->catatLog($request, $k, $jenis, $areaCode, self::AKSI_PROSES, $ok, $message, $call['result']);
        ActivityLog::catat(
            'Rekom Langsung — Proses',
            "Proses rekomendasi {$k->nomor_kendaraan} (nouji {$k->nomor_uji}) — {$jenis->name}, area tujuan {$areaCode} → "
                . ($ok ? 'BERHASIL (diterima)' : 'GAGAL') . ': ' . mb_substr((string) $message, 0, 300)
        );

        if ($ok) {
            return response()->json([
                'success' => true,
                'message' => 'Rekom berhasil diproses dan diterima.',
                'kemenhub_result' => $call['result'],
                'processed_at' => now()->locale('id')->translatedFormat('d M Y') . ' • ' . now()->format('H.i'),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => $message,
            'kemenhub_result' => $call['result'],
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
     * Validasi + resolve input form. Return [kendaraan, jenis, areaCode, error].
     */
    private function resolveInput(Request $request): array
    {
        $data = $request->validate([
            'kendaraan_id'        => 'required|string',
            'jenis_pengujian_id'  => 'required|integer',
            'area_code_tujuan'    => 'required|string',
        ]);

        $k = Kendaraan::find($data['kendaraan_id']);
        if (!$k) {
            return [null, null, null, 'Data kendaraan tidak ditemukan.'];
        }

        $jenis = JenisPengujian::where('group', Constant::REKOM)
            ->where('active', 1)
            ->where('id', $data['jenis_pengujian_id'])
            ->first();
        if (!$jenis) {
            return [$k, null, null, 'Jenis layanan tidak valid untuk Rekom (harus Mutasi Keluar / Numpang Keluar).'];
        }

        $area = DataArea::where('area_code', $data['area_code_tujuan'])->first();
        if (!$area) {
            return [$k, $jenis, null, 'Area tujuan tidak dikenal.'];
        }

        return [$k, $jenis, $area->area_code, null];
    }

    /**
     * Catat aksi ke tabel riwayat (rekom_langsungs).
     */
    private function catatLog(Request $request, Kendaraan $k, JenisPengujian $jenis, string $areaCode, string $aksi, bool $success, ?string $message, ?array $response = null): void
    {
        try {
            $user = $request->user();
            RekomLangsung::create([
                'user_id'            => $user?->id,
                'user_name'          => $user?->nama_lengkap ?? $user?->username ?? 'vendor',
                'kendaraan_id'       => $k->id,
                'nopol'              => $k->nomor_kendaraan,
                'nouji'              => $k->nomor_uji,
                'nama_pemilik'       => $k->nama_pemilik,
                'jenis_pengujian_id' => $jenis->id,
                'jenis_label'        => $jenis->name,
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