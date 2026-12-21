<?php

namespace App\Http\Controllers;

use App\Models\Queue;
use App\Models\Pengujian;
use Illuminate\Http\Request;
use Carbon\Carbon;

class QueueController extends Controller
{
    /**
     * Layar TV (publik, tanpa login) — nomor terakhir dipanggil per tipe.
     */
    public function display()
    {
        return view('pages.antrian.display');
    }

    /**
     * API polling layar TV / dashboard: nomor TERAKHIR DIPANGGIL hari ini
     * (called_at desc) + jumlah yang masih menunggu.
     */
    public function getCurrentQueue()
    {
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

        return response()->json([
            'queueA'   => $stat('A'),
            'queueB'   => $stat('B'),
            'serverTime' => now()->format('H:i:s'),
        ]);
    }

    /**
     * Panggil antrian berikutnya (FIFO) — endpoint auth (dipakai halaman
     * Dashboard Antrian tab "Panggil & Cetak"). Menandai is_active=0 +
     * called_at=now, lalu kembalikan nomor untuk popup + pengumuman suara.
     */
    public function callQueue(Request $request, string $type)
    {
        $type = strtoupper($type);
        if (!in_array($type, ['A', 'B'], true)) {
            return response()->json(['success' => false, 'message' => 'Tipe antrian tidak valid.'], 422);
        }

        $today = Carbon::today()->toDateString();

        // FIFO: nomor terkecil yang masih menunggu hari ini
        $queue = Queue::where('type', $type)
            ->whereDate('created_at', $today)
            ->where('is_active', 1)
            ->whereNull('called_at')
            ->orderBy('queue_number')
            ->first();

        if (!$queue) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak ada antrian menunggu untuk tipe ' . $type . ' hari ini.',
            ], 404);
        }

        $queue->is_active = false;
        $queue->called_at = now();
        $queue->save();

        return response()->json([
            'success'      => true,
            'queue_number' => $queue->queue_number,
            'service'      => $this->getServiceName($queue, $type),
            'loket'        => $queue->jenisPengujian?->loket?->name,
            'type'         => $type,
            'calledAt'     => $queue->called_at->format('H:i:s'),
        ]);
    }

    /**
     * Daftar tiket antrian hari ini (tab "Panggil & Cetak"):
     * nomor, tipe, pemilik, no polisi, layanan, loket, status, waktu.
     */
    public function todayList()
    {
        $today = Carbon::today()->toDateString();

        $rows = Queue::with(['jenisPengujian.loket', 'pendaftaran.kendaraan'])
            ->whereDate('created_at', $today)
            ->orderByDesc('id')
            ->get()
            ->map(function ($q) {
                return [
                    'id'               => $q->id,
                    'queue_number'     => $q->queue_number,
                    'type'             => $q->type,
                    'service'          => $this->getServiceName($q, $q->type),
                    'loket'            => $q->jenisPengujian?->loket?->name ?? '-',
                    'nama_pemilik'     => $q->pendaftaran?->kendaraan?->nama_pemilik ?? '-',
                    'nomor_kendaraan'  => $q->pendaftaran?->kendaraan?->nomor_kendaraan ?? '-',
                    'created_at'       => $q->created_at->format('H:i'),
                    'called'           => !is_null($q->called_at),
                    'called_at'        => $q->called_at?->format('H:i'),
                ];
            });

        return response()->json($rows);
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
     * Panggil & Cetak = halaman staff terpisah (menu Pendaftaran).
     */
    public function dashboardAntrian()
    {
        return view('pages.antrian.dashboard');
    }

    /**
     * Panel Panggil & Cetak Antrian — STAFF (wajib login), diakses dari
     * menu "Panggil & Cetak Antrian" di grup Pendaftaran. Alur: kendaraan
     * didaftarkan dulu → cetak nomor antrian → panggil saat giliran.
     */
    public function staffPanel()
    {
        return view('pages.antrian.staff');
    }

    /**
     * API: daftar pengujian hari ini (tab Status) — JSON untuk AJAX refresh.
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
