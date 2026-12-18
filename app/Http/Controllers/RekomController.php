<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\JenisPengujian;
use App\Models\Constant;
use App\Models\Pengujian;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class RekomController extends Controller
{
    /**
     * Endpoint & token kementrian di-hardcode sesuai permintaan.
     * Hanya nouji & area_code_tujuan yang dinamis dari data kendaraan.
     */
    /**
     * P0 fix 15-12-2026: endpoint & token moved from hardcoded consts to
     * config/services.php (.env KEMENHUB_MIDDLE_URL / KEMENHUB_API_TOKEN).
     */
    private function kemenhubEndpoint(): string
    {
        return (string) config('services.kemenhub.url');
    }

    private function kemenhubToken(): ?string
    {
        $token = (string) config('services.kemenhub.token');
        return $token !== '' ? $token : null;
    }

    public function index(Request $request)
    {
        $group = Constant::REKOM;
        $pageTitle = 'List Rekom Kendaraan Mutasi / Numpang Uji Keluar';

        $todayString = Carbon::today()->toDateString();
        $tanggalFilter = $request->query('tanggal', $todayString);
        $layanan = $request->query('layanan', 'all');
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 25);
        if (!in_array($perPage, [25, 50, 100])) {
            $perPage = 25;
        }

        $baseQuery = Pengujian::with(['pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan', 'kendaraan'])
            ->whereHas('pendaftaran', function ($q) use ($tanggalFilter, $layanan, $group) {
                $q->where('tanggal_uji', $tanggalFilter)
                    ->whereHas('jenisPengujian', function ($q2) use ($group) {
                        $q2->where('group', $group);
                    });

                if ($layanan !== 'all' && !empty($layanan)) {
                    $q->where('jenis_pengujian_id', $layanan);
                }
            });

        $search = $request->query('search');
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->whereHas('kendaraan', function ($kq) use ($search) {
                    $kq->where('nama_pemilik', 'like', "%{$search}%")
                       ->orWhere('nomor_kendaraan', 'like', "%{$search}%")
                       ->orWhere('nomor_uji', 'like', "%{$search}%");
                });
            });
        }

        $total = (clone $baseQuery)->count();

        // Status filter: belum = null, 2 = diterima, 1 = ditolak
        if ($status === 'belum') {
            $baseQuery->whereNull('hasil_pengujian');
        } elseif (in_array($status, ['1', '2'])) {
            $baseQuery->where('hasil_pengujian', (int) $status);
        }

        $pengujians = $baseQuery->orderBy('created_at', 'asc')->paginate($perPage);

        $jenisPengujians = JenisPengujian::where('group', $group)->get();

        return view('pages.jenisLayanan.rekom.listRekom', compact(
            'pengujians', 'total', 'jenisPengujians', 'group', 'pageTitle', 'tanggalFilter'
        ));
    }

    public function lookup(Pengujian $pengujian)
    {
        $guard = $this->guardRekomProcess($pengujian);
        if ($guard !== null) {
            return $guard;
        }

        $pengujian->load(['kendaraan.area', 'pendaftaran.dataArea']);
        $kendaraan = $pengujian->kendaraan;
        $pendaftaran = $pengujian->pendaftaran;

        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Data kendaraan tidak ditemukan.'], 422);
        }

        if (empty($kendaraan->nomor_uji)) {
            return response()->json(['success' => false, 'message' => 'Nomor uji kendaraan tidak tersedia.'], 422);
        }

        $areaCodeTujuan = $this->resolveAreaCodeTujuan($pengujian);
        if (empty($areaCodeTujuan)) {
            return response()->json(['success' => false, 'message' => 'Area tujuan kendaraan tidak tersedia.'], 422);
        }

        $token = $this->kemenhubToken();
        if ($token === null) {
            return response()->json([
                'success' => false,
                'message' => 'Token Kemenhub belum dikonfigur di server (.env KEMENHUB_API_TOKEN).',
            ], 500);
        }
        $globalEndpoint = $this->kemenhubEndpoint();
        $payload = [
            'token' => $token,
            'prefix' => 'lastexam',
            'param' => [
                'nouji' => $kendaraan->nomor_uji,
                'status_penerbitan' => $this->resolveStatusPenerbitan($pengujian),
                'area_code_tujuan' => $areaCodeTujuan,
            ],
        ];

        $callResult = $this->callKemenhubGlobalApi($globalEndpoint, $payload);
        if (!$callResult['http_ok']) {
            return response()->json([
                'success' => false,
                'message' => $callResult['message'],
            ], 500);
        }

        $storedResult = $this->normalizeKemenhubResultContainer($pengujian->kemenhub_lastexam_result);
        $storedResult['lastexam'] = $callResult['result'];
        $pengujian->kemenhub_lastexam_result = $storedResult;
        $pengujian->save();

        $statusOk = (bool) ($callResult['result']['status'] ?? false);
        if (!$statusOk) {
            return response()->json([
                'success' => false,
                'message' => $callResult['result']['message'] ?? 'Data tidak ditemukan di system kementrian',
                'kemenhub_result' => $callResult['result'],
            ], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Lookup data kementrian berhasil.',
            'kemenhub_result' => $callResult['result'],
        ]);
    }

    /**
     * Menampilkan surat rekomendasi dalam format cetak A4.
     * Pengguna dapat memeriksa isi surat terlebih dahulu sebelum memilih
     * printer atau "Save as PDF" dari dialog cetak browser.
     */
    public function preview(Pengujian $pengujian)
    {
        $pengujian->load([
            'kendaraan.area',
            'kendaraan.fuel',
            'kendaraan.jenisKendaraan',
            'pendaftaran.jenisPengujian',
            'pendaftaran.jenisKendaraan',
            'pendaftaran.dataArea',
        ]);

        abort_unless(
            optional(optional($pengujian->pendaftaran)->jenisPengujian)->group === Constant::REKOM,
            404
        );

        abort_unless($pengujian->hasil_pengujian === 2, 403, 'Surat rekomendasi hanya tersedia setelah proses berhasil.');

        return view('pages.jenisLayanan.rekom.preview', compact('pengujian'));
    }

    public function proses(Pengujian $pengujian)
    {
        $guard = $this->guardRekomProcess($pengujian);
        if ($guard !== null) {
            return $guard;
        }

        $storedResult = $this->normalizeKemenhubResultContainer($pengujian->kemenhub_lastexam_result);
        $lookupResult = $storedResult['lastexam'] ?? null;

        // Backward compatibility: if previously saved directly as single payload.
        if (!$lookupResult && isset($storedResult['status'])) {
            $lookupResult = $storedResult;
            $storedResult = ['lastexam' => $lookupResult];
        }

        if (!is_array($lookupResult) || !($lookupResult['status'] ?? false)) {
            return response()->json([
                'success' => false,
                'message' => 'Silakan lakukan lookup data kementrian terlebih dahulu sebelum proses.',
            ], 422);
        }

        $pengujian->load(['kendaraan.area', 'pendaftaran.dataArea', 'pendaftaran.jenisPengujian']);
        $kendaraan = $pengujian->kendaraan;

        if (!$kendaraan) {
            return response()->json(['success' => false, 'message' => 'Data kendaraan tidak ditemukan.'], 422);
        }

        $token = $this->kemenhubToken();
        if ($token === null) {
            return response()->json([
                'success' => false,
                'message' => 'Token Kemenhub belum dikonfigur di server (.env KEMENHUB_API_TOKEN).',
            ], 500);
        }
        $globalEndpoint = $this->kemenhubEndpoint();
        $payload = [
            'token' => $token,
            'prefix' => 'insertexam',
            'param' => [
                'nouji' => $kendaraan->nomor_uji,
                'status_penerbitan' => $this->resolveStatusPenerbitan($pengujian),
                'area_code_tujuan' => $this->resolveAreaCodeTujuan($pengujian),
            ],
        ];

        $callResult = $this->callKemenhubGlobalApi($globalEndpoint, $payload);
        if (!$callResult['http_ok']) {
            return response()->json([
                'success' => false,
                'message' => $callResult['message'],
            ], 500);
        }

        $storedResult['insertexam'] = $callResult['result'];
        $pengujian->kemenhub_lastexam_result = $storedResult;

        $insertOk = (bool) ($callResult['result']['status'] ?? false);
        if (!$insertOk) {
            $pengujian->save();

            return response()->json([
                'success' => false,
                'message' => $callResult['result']['message'] ?? 'Data tidak ditemukan di system kementrian',
                'kemenhub_result' => $callResult['result'],
            ], 422);
        }

        $pengujian->hasil_pengujian = 2; // 2 = Diterima
        $pengujian->save();

        return response()->json([
            'success' => true,
            'message' => 'Rekom berhasil diproses dan diterima.',
            'kemenhub_result' => $callResult['result'],
            'processed_at' => $this->formatProcessedAt($pengujian->updated_at),
        ]);
    }

    /**
     * Format timestamp proses (real, dari kolom updated_at) sesuai tampilan modal,
     * mis. "11 Jul 2026 • 15.53". Jangan pakai waktu klien (new Date()) karena itu
     * bergantung pada kapan modal dibuka, bukan kapan proses ke API benar-benar berhasil.
     */
    private function formatProcessedAt($timestamp): ?string
    {
        if (!$timestamp) {
            return null;
        }

        $carbon = Carbon::parse($timestamp)->locale('id');

        return $carbon->translatedFormat('d M Y') . ' • ' . $carbon->format('H.i');
    }

    private function guardRekomProcess(Pengujian $pengujian)
    {
        $isRekom = optional(optional($pengujian->pendaftaran)->jenisPengujian)->group === Constant::REKOM;
        if (!$isRekom) {
            return response()->json(['success' => false, 'message' => 'Data tidak valid untuk proses rekom.'], 422);
        }

        if (in_array($pengujian->hasil_pengujian, [1, 2])) {
            return response()->json(['success' => false, 'message' => 'Data sudah pernah diproses sebelumnya.'], 422);
        }

        return null;
    }

    private function normalizeKemenhubResultContainer($raw): array
    {
        if (is_array($raw)) {
            return $raw;
        }

        return [];
    }

    // id mutasi keluar : 6, id numpang keluar : 5
    private function resolveStatusPenerbitan($pengujian): int
    {
        $jenisPengujianId = optional(optional($pengujian->pendaftaran)->jenisPengujian)->id;
        return (int) $jenisPengujianId ?: 5;
    }

    private function resolveAreaCodeTujuan($pengujian): ?string
    {
        return optional(optional($pengujian->pendaftaran)->dataArea)->area_code
            ?: optional(optional($pengujian->kendaraan)->area)->area_code;
    }

    private function callKemenhubGlobalApi(string $url, array $payload): array
    {
        // Logging request: endpoint + payload yang dikirim ke kementrian.
        Log::info('Kemenhub Global API request', [
            'endpoint' => $url,
            'prefix' => $payload['prefix'] ?? null,
            'param' => $payload['param'] ?? null,
        ]);

        try {
            // P0 fix 15-12-2026: timeout from config; log redacted (no token/payload in logs)
            $response = Http::timeout((int) config('services.kemenhub.timeout', 30))
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'Accept' => 'application/json',
                ])
                ->post($url, $payload);
        } catch (\Throwable $e) {
            Log::error('Kemenhub Global API exception', [
                'endpoint' => $url,
                'prefix' => $payload['prefix'] ?? null,
                'error' => $e->getMessage(),
            ]);

            return [
                'http_ok' => false,
                'message' => 'Gagal menghubungi sistem kementrian: ' . $e->getMessage(),
                'result' => null,
            ];
        }

        $result = $response->json();
        if (!is_array($result)) {
            $result = [
                'status' => false,
                'message' => 'Response sistem kementrian tidak valid.',
                'raw' => $response->body(),
            ];
        }

        // Logging response: status HTTP + body response dari kementrian.
        Log::info('Kemenhub Global API response', [
            'endpoint' => $url,
            'prefix' => $payload['prefix'] ?? null,
            'http_status' => $response->status(),
            'successful' => $response->successful(),
            'response' => $result,
        ]);

        return [
            'http_ok' => $response->successful(),
            'message' => $response->successful()
                ? 'OK'
                : ($result['message'] ?? ('Sistem kementrian mengembalikan status HTTP ' . $response->status())),
            'result' => $result,
        ];
    }
}
