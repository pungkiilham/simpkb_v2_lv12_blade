<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pengujian;
use App\Models\Queue;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Dashboard utama — statistik hari ini + tren 14 hari + distribusi hasil
     * + kondisi antrian + aktivitas terbaru (redesign 21 Des 2026).
     *
     * Semantik "hari ini" sama dengan Dashboard Antrian:
     * pengujians yang pendaftarannya punya tanggal_uji = hari ini.
     * hasil_pengujian: 1 = tidak lulus, 2 = lulus, 3 = dalam proses, null = belum.
     */
    public function index(Request $request)
    {
        $today     = now()->startOfDay();
        $yesterday = $today->copy()->subDay();
        $monthStart = $today->copy()->startOfMonth();

        // Query pengujian per tanggal_uji (helper closure)
        $ujiOn = function ($date) {
            return Pengujian::whereHas('pendaftaran', function ($q) use ($date) {
                $q->whereDate('tanggal_uji', $date);
            });
        };

        // === Kartu hari ini (+ delta vs kemarin) ===
        $totalKendaraan = Kendaraan::where('active', 1)->count();

        $ujiHariIni   = $ujiOn($today)->count();
        $ujiKemarin   = $ujiOn($yesterday)->count();
        $lulusHariIni = $ujiOn($today)->where('hasil_pengujian', 2)->count();
        $tidakLulusHariIni = $ujiOn($today)->where('hasil_pengujian', 1)->count();

        // === Rekap bulan ini ===
        $lulusBulanIni = Pengujian::where('hasil_pengujian', 2)
            ->where('created_at', '>=', $monthStart)->count();
        $tidakLulusBulanIni = Pengujian::where('hasil_pengujian', 1)
            ->where('created_at', '>=', $monthStart)->count();
        $selesaiBulanIni = $lulusBulanIni + $tidakLulusBulanIni;
        $persenLulus = $selesaiBulanIni > 0
            ? round($lulusBulanIni / $selesaiBulanIni * 100)
            : 0;

        // === Tren 14 hari terakhir (jumlah pengujian per hari) ===
        $start = $today->copy()->subDays(13);
        $perHari = Pengujian::join('pendaftarans', 'pendaftarans.id', '=', 'pengujians.pendaftaran_id')
            ->whereDate('pendaftarans.tanggal_uji', '>=', $start->toDateString())
            ->groupBy(DB::raw('DATE(pendaftarans.tanggal_uji)'))
            ->select(DB::raw('DATE(pendaftarans.tanggal_uji) as d'), DB::raw('COUNT(*) as total'))
            ->pluck('total', 'd');

        $trendLabels = [];
        $trendData   = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = $today->copy()->subDays($i);
            $key = $d->toDateString();
            $trendLabels[] = $d->translatedFormat('d M');
            $trendData[]   = (int) ($perHari[$key] ?? 0);
        }

        // === Distribusi hasil hari ini (donut) ===
        $picCols = [
            'pic_pra_uji', 'pic_uji_emisi', 'pic_uji_pit_lift', 'pic_uji_lampu',
            'pic_uji_rem', 'pic_uji_kuncup', 'pic_uji_speedo',
        ];
        $hariIni = $ujiOn($today);
        $distribusi = [
            'lulus'       => (clone $hariIni)->where('hasil_pengujian', 2)->count(),
            'tidakLulus'  => (clone $hariIni)->where('hasil_pengujian', 1)->count(),
            'dalamProses' => (clone $hariIni)
                ->where(function ($w) use ($picCols) {
                    $w->where('hasil_pengujian', 3)
                        ->orWhere(function ($w2) use ($picCols) {
                            $w2->whereNull('hasil_pengujian');
                            foreach ($picCols as $c) {
                                $w2->orWhereNotNull($c);
                            }
                        });
                })->count(),
        ];
        $distribusi['menunggu'] = max(0, $ujiHariIni - $distribusi['lulus']
            - $distribusi['tidakLulus'] - $distribusi['dalamProses']);

        // === Antrian hari ini ===
        $queueStat = function (string $type) use ($today) {
            $base = Queue::where('type', $type)->whereDate('created_at', $today);
            $called = (clone $base)->whereNotNull('called_at')->latest('called_at')->first();
            return [
                'last'    => $called?->queue_number,
                'lastAt'  => $called?->called_at?->format('H:i'),
                'waiting' => (clone $base)->where('is_active', 1)->whereNull('called_at')->count(),
            ];
        };
        $antrian = [
            'A' => $queueStat('A'),
            'B' => $queueStat('B'),
            'total' => Queue::whereDate('created_at', $today)->count(),
        ];

        // === Aktivitas terbaru ===
        $recentActivities = Pengujian::with('kendaraan')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        return view('pages.dashboard', compact(
            'totalKendaraan',
            'ujiHariIni', 'ujiKemarin', 'lulusHariIni', 'tidakLulusHariIni',
            'lulusBulanIni', 'tidakLulusBulanIni', 'selesaiBulanIni', 'persenLulus',
            'trendLabels', 'trendData',
            'distribusi',
            'antrian',
            'recentActivities'
        ));
    }
}
