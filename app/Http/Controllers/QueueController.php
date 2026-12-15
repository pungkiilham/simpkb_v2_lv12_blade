<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Pengujian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QueueController extends Controller
{
    /**
     * Display the queue screen
     */
    public function display()
    {
        $today = Carbon::now()->format('Y-m-d');

        // Ambil antrian aktif hari ini untuk masing-masing type
        $queueA = Queue::where('type', 'A')
            ->where('is_active', 1)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->first();

        $queueB = Queue::where('type', 'B')
            ->where('is_active', 1)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->first();

        return view('pages.antrian.display', [
            'queueA' => $queueA,
            'queueB' => $queueB,
        ]);
    }

    /**
     * Get current queue data (for AJAX)
     */
    public function getCurrentQueue()
    {
        $today = Carbon::now()->format('Y-m-d');

        $queueA = Queue::where('type', 'A')
            ->where('is_active', 1)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->first();

        $queueB = Queue::where('type', 'B')
            ->where('is_active', 1)
            ->whereDate('created_at', $today)
            ->orderBy('created_at', 'desc')
            ->first();

        return response()->json([
            'queueA' => $queueA ? $queueA->queue_number : null,
            'queueB' => $queueB ? $queueB->queue_number : null,
        ]);
    }

    /**
     * Test queue - call and deactivate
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
    private function getServiceName($queue, $type)
    {
        if ($queue && $queue->jenisPengujian) {
            return $queue->jenisPengujian->name;
        }

        // Fallback berdasarkan type
        if ($type === 'A') {
            return 'Uji Berkala';
        } else {
            return 'Layanan Lainnya';
        }
    }

    /**
     * Dashboard antrian — halaman display status pengujian hari ini
     */
    public function dashboardAntrian()
    {
        return view('pages.antrian.dashboard');
    }

    /**
     * API: return today's pengujian list as JSON for AJAX refresh
     */
    public function antrianToday()
    {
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
            });

        return response()->json($rows);
    }
}
