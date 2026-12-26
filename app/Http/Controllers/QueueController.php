<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use App\Models\Queue;
use App\Models\Pengujian;
use App\Models\VideoAntrian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class QueueController extends Controller
{
    /**
     * Layar TV (publik, tanpa login) — nomor terakhir dipanggil per tipe.
     */
    public function display()
    {
        // Playlist video layar antrian (26 Des 2026) — yang aktif, urut manual
        $videos = VideoAntrian::where('aktif', 1)->orderBy('urutan')->orderBy('id')->get();

        // Seed awal kartu antrian — varian display PROD memakai $queueA/$queueB
        // server-side (Queue terakhir DIPANGGIL hari ini per type; null = "Tidak Ada
        // Antrian"). Data live tetap dari polling /api/queue/current (JS display).
        // Staging tidak memakai seed ini (JS-nya seeding sendiri) — dikirim agar
        // controller identik prod/staging.
        $today = Carbon::today()->toDateString();
        $queueA = Queue::where('type', 'A')->whereDate('created_at', $today)
            ->whereNotNull('called_at')->orderByDesc('called_at')->first();
        $queueB = Queue::where('type', 'B')->whereDate('created_at', $today)
            ->whereNotNull('called_at')->orderByDesc('called_at')->first();

        return view('pages.antrian.display', compact('videos', 'queueA', 'queueB'));
    }

    /**
     * API polling layar TV / dashboard: nomor TERAKHIR DIPANGGIL hari ini
     * (called_at desc) + jumlah yang masih menunggu.
     */
    public function getCurrentQueue()
    {
        // PERF 25 Des 2026 (Phase 1): micro-cache 2 dtk — layar TV polling terus-menerus;
        // popup "dipanggil" max telat 2 dtk (accept). Panggil nomor = tulis DB langsung.
        return response()->json(Cache::remember('queue:current', 2, function () {
            $today = Carbon::today()->toDateString();

            $stat = function (string $type) use ($today) {
                $called = Queue::where('type', $type)
                    ->whereDate('created_at', $today)
                    ->whereNotNull('called_at')
                    ->orderByDesc('called_at')
                    ->first();

                $waiting = Queue::where('type', $type)
                    ->whereDate('created_at', $today)
                    ->where('is_active', 1)
                    ->whereNull('called_at')
                    ->count();

                return [
                    'number'   => $called?->queue_number,
                    'calledAt' => $called?->called_at?->format('H:i:s'),
                    'waiting'  => $waiting,
                ];
            };

            return [
                'queueA'   => $stat('A'),
                'queueB'   => $stat('B'),
                'serverTime' => now()->format('H:i:s'),
            ];
        }));
    }

    /**
     * Panggil nomor antrian MILIK SATU pendaftaran (tombol "Panggil" di kolom
     * aksi List Pendaftaran — keputusan owner 22 Des 2026: fitur panggil &
     * cetak hidup di aksi pendaftaran, nomor mengikuti urutan/id pendaftaran).
     * Menandai is_active=0 + called_at=now, kembalikan nomor untuk popup+suara.
     */
    public function panggil(Request $request, Pendaftaran $pendaftaran)
    {
        $queue = Queue::with(['jenisPengujian.loket'])
            ->where('pendaftaran_id', $pendaftaran->id)
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Pendaftaran ini tidak punya nomor antrian.',
            ], 404);
        }

        if ($queue->called_at) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor ' . $queue->queue_number . ' sudah dipanggil pukul '
                    . $queue->called_at->format('H:i') . '.',
                'queue_number' => $queue->queue_number,
            ], 409);
        }

        $queue->is_active = false;
        $queue->called_at = now();
        $queue->save();

        return response()->json([
            'success'      => true,
            'queue_number' => $queue->queue_number,
            'type'         => $queue->type,
            'service'      => $this->getServiceName($queue, $queue->type),
            'loket'        => $queue->jenisPengujian?->loket?->name,
            'calledAt'     => $queue->called_at->format('H:i:s'),
        ]);
    }

    /**
     * Route api/queue/test/{type} — HELPER TEST LAMA PROD (dipertahankan agar
     * route prod tidak orphan saat controller di-sync dari branch; 25 Des 2026).
     * Menandai antrian aktif terakhir per tipe sebagai terpanggil (untuk uji display).
     */
    public function testQueue($type)
    {
        $today = Carbon::now()->format('Y-m-d');
        $type = strtoupper($type);

        // Ambil queue aktif terakhir untuk type ini hari ini
        $queue = Queue::where('type', $type)
            ->where('is_active', 1)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrian aktif untuk tipe ' . $type
            ], 404);
        }

        // Update is_active menjadi 0 (sudah dipanggil)
        $queue->is_active = 0;
        $queue->save();

        // Get service name based on jenis_pengujian
        $serviceName = $this->getServiceName($queue, $type);

        return response()->json([
            'success' => true,
            'queue_number' => $queue->queue_number,
            'service' => $serviceName,
            'type' => $type,
        ]);
    }

    /**
     * Get service name for display
     */
    private function getServiceName($queue, string $type): string
    {
        if ($queue && $queue->jenisPengujian) {
            return $queue->jenisPengujian->name;
        }

        return $type === 'A' ? 'Uji Berkala' : 'Layanan Lainnya';
    }

    /**
     * Dashboard antrian — halaman PUBLIK untuk TV ruang tunggu:
     * tab Status (progres pengujian hari ini) + Layar TV (preview display).
     * Operasi Cetak & Panggil antrian hidup di kolom aksi List Pendaftaran.
     */
    public function dashboardAntrian()
    {
        return view('pages.antrian.dashboard');
    }

    /**
     * API: daftar pengujian hari ini (tab Status) — JSON untuk AJAX refresh.
     */
    public function antrianToday()
    {
        // PERF 25 Des 2026 (Phase 1): micro-cache 3 dtk — tab Status di-/dashboardantrian
        // di-refresh AJAX; progres pengujian terlihat max telat 3 dtk (accept).
        return response()->json(Cache::remember('queue:today', 3, function () {
            $today = Carbon::today()->toDateString();

            $rows = Pengujian::with([
                    'kendaraan.jenisKendaraan',
                    'pendaftaran',
                ])
                ->whereHas('pendaftaran', function ($q) use ($today) {
                    $q->where('tanggal_uji', $today);
                })
                ->orderBy('updated_at', 'desc')
                ->get()
                ->map(function ($p, $i) {
                    $k = $p->kendaraan;
                    $jk = $k?->jenisKendaraan?->name ?? ($p->pendaftaran?->jenisKendaraan?->name ?? '-');

                    // Determine status
                    $hasilPengujian  = $p->hasil_pengujian;
                    $picVerifikator  = $p->pic_verifikator;
                    $hasPic = !is_null($p->pic_pra_uji)
                        || !is_null($p->pic_uji_emisi)
                        || !is_null($p->pic_uji_pit_lift)
                        || !is_null($p->pic_uji_lampu)
                        || !is_null($p->pic_uji_rem)
                        || !is_null($p->pic_uji_kuncup)
                        || !is_null($p->pic_uji_speedo);

                    if (!is_null($hasilPengujian) && !is_null($picVerifikator)) {
                        $status = 'Cetak Kartu';
                    } elseif (is_null($hasilPengujian) && $hasPic) {
                        $status = 'Dalam Proses';
                    } elseif (!is_null($hasilPengujian) && is_null($picVerifikator)) {
                        // Sudah ada hasil tapi belum diverifikasi → masih dalam proses
                        $status = 'Dalam Proses';
                    } else {
                        $status = 'Tunggu';
                    }

                    return [
                        'no'              => $i + 1,
                        'status'          => $status,
                        'nama_pemilik'    => $k?->nama_pemilik ?? '-',
                        'nomor_kendaraan' => $k?->nomor_kendaraan ?? '-',
                        'nomor_uji'       => $k?->nomor_uji ?? '-',
                        'jenis_kendaraan' => $jk,
                    ];
                })
                ->values()
                ->toArray();

            return $rows;
        }));
    }
}
