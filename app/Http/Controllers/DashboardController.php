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
     * Dashboard utama — redesign 21 Des 2026 (batch 2):
     * kartu minimalist + chart tren dengan 3 mode (Total / Per Jenis Layanan /
     * Hasil Pengujian) + card Total Pelayanan (bulan & tahun).
     *
     * Semantik "hari ini" sama dengan Dashboard Antrian:
     * pengujians yang pendaftarannya punya tanggal_uji = hari ini.
     * hasil_pengujian: 1 = tidak lulus, 2 = lulus, 3 = dalam proses, null = belum.
     */
    public function index(Request $request)
    {
        $today      = now()->startOfDay();
        $yesterday  = $today->copy()->subDay();
        $monthStart = $today->copy()->startOfMonth();
        $yearStart  = $today->copy()->startOfYear();

        $ujiOn = function ($date) {
            return Pengujian::whereHas('pendaftaran', function ($q) use ($date) {
                $q->whereDate('tanggal_uji', $date);
            });
        };

        // === Kartu hari ini (+ delta vs kemarin) ===
        $totalKendaraan   = Kendaraan::where('active', 1)->count();
        $ujiHariIni       = $ujiOn($today)->count();
        $ujiKemarin       = $ujiOn($yesterday)->count();
        $lulusHariIni     = $ujiOn($today)->where('hasil_pengujian', 2)->count();
        $tidakLulusHariIni = $ujiOn($today)->where('hasil_pengujian', 1)->count();

        // === Rekap bulan ini ===
        $lulusBulanIni     = Pengujian::where('hasil_pengujian', 2)->where('created_at', '>=', $monthStart)->count();
        $tidakLulusBulanIni = Pengujian::where('hasil_pengujian', 1)->where('created_at', '>=', $monthStart)->count();
        $selesaiBulanIni   = $lulusBulanIni + $tidakLulusBulanIni;
        $persenLulus       = $selesaiBulanIni > 0 ? round($lulusBulanIni / $selesaiBulanIni * 100) : 0;

        // === Total pelayanan (bulan & tahun) — kendaraan wilayah Batu ===
        $pelayananBulanIni = Pengujian::where('created_at', '>=', $monthStart)->count();
        $pelayananTahunIni = Pengujian::where('created_at', '>=', $yearStart)->count();

        // === Chart tren 14 hari: 3 mode ===
        $start = $today->copy()->subDays(13);
        $labels = [];
        for ($i = 13; $i >= 0; $i--) {
            $labels[] = $today->copy()->subDays($i)->translatedFormat('d M');
        }
        $dates = [];
        for ($i = 13; $i >= 0; $i--) {
            $dates[] = $today->copy()->subDays($i)->toDateString();
        }

        $base = function () use ($start) {
            return Pengujian::join('pendaftarans', 'pendaftarans.id', '=', 'pengujians.pendaftaran_id')
                ->whereDate('pendaftarans.tanggal_uji', '>=', $start->toDateString());
        };

        // mode 1: total
        $perHari = $base()->groupBy(DB::raw('DATE(pendaftarans.tanggal_uji)'))
            ->select(DB::raw('DATE(pendaftarans.tanggal_uji) as d'), DB::raw('COUNT(*) as total'))
            ->pluck('total', 'd');
        $trendTotal = array_map(fn ($d) => (int) ($perHari[$d] ?? 0), $dates);

        // mode 2: per jenis layanan
        $perJenis = $base()
            ->join('jenis_pengujians', 'jenis_pengujians.id', '=', 'pendaftarans.jenis_pengujian_id')
            ->groupBy(DB::raw('DATE(pendaftarans.tanggal_uji)'), 'jenis_pengujians.name')
            ->select(
                DB::raw('DATE(pendaftarans.tanggal_uji) as d'),
                'jenis_pengujians.name as jenis',
                DB::raw('COUNT(*) as total')
            )->get();
        $jenisMap = [];   // nama => [tanggal => total]
        foreach ($perJenis as $r) {
            $jenisMap[$r->jenis][$r->d] = (int) $r->total;
        }
        // urut jenis berdasarkan total terbanyak, maksimal 8 seri agar chart tidak sesak
        // (hasil array_map WAJIB disimpan dulu — arsort butuh reference, bukan temp)
        $jumlahPerJenis = array_map(fn ($m) => array_sum($m), $jenisMap);
        arsort($jumlahPerJenis);
        $topJenis = array_slice(array_keys($jumlahPerJenis), 0, 8);
        $trendJenis = [
            'series' => array_map(fn ($nama) => [
                'name' => $nama,
                'data' => array_map(fn ($d) => (int) ($jenisMap[$nama][$d] ?? 0), $dates),
            ], $topJenis),
            'colors' => ['#4F46E5', '#0EA5E9', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#14B8A6', '#F97316'],
        ];

        // mode 3: hasil pengujian (Lulus / Tidak Lulus / Proses-Belum)
        $perHasil = $base()
            ->groupBy(DB::raw('DATE(pendaftarans.tanggal_uji)'), 'hasil_pengujian')
            ->select(
                DB::raw('DATE(pendaftarans.tanggal_uji) as d'),
                'hasil_pengujian as h',
                DB::raw('COUNT(*) as total')
            )->get();
        $hasilMap = ['lulus' => [], 'tidak' => [], 'proses' => []];
        foreach ($perHasil as $r) {
            $key = ((int) $r->h === 2) ? 'lulus' : (((int) $r->h === 1) ? 'tidak' : 'proses');
            $hasilMap[$key][$r->d] = (int) $r->total;
        }
        $fill = fn (array $m) => array_map(fn ($d) => (int) ($m[$d] ?? 0), $dates);
        $trendHasil = [
            'series' => [
                ['name' => 'Lulus',        'data' => $fill($hasilMap['lulus'])],
                ['name' => 'Tidak Lulus',  'data' => $fill($hasilMap['tidak'])],
                ['name' => 'Proses/Belum', 'data' => $fill($hasilMap['proses'])],
            ],
            'colors' => ['#10B981', '#EF4444', '#9CA3AF'],
        ];

        $charts = [
            'labels' => $labels,
            'total'  => [
                'series' => [['name' => 'Total Pengujian', 'data' => $trendTotal]],
                'colors' => ['#4F46E5'],
            ],
            'jenis'  => $trendJenis,
            'hasil'  => $trendHasil,
        ];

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
            'A'     => $queueStat('A'),
            'B'     => $queueStat('B'),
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
            'pelayananBulanIni', 'pelayananTahunIni',
            'charts', 'distribusi', 'antrian', 'recentActivities'
        ));
    }
}
