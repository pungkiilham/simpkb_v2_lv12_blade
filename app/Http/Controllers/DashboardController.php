<?php

namespace App\Http\Controllers;

use App\Models\Kendaraan;
use App\Models\Pengujian;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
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
     *
     * PERF 25 Des 2026 (Phase 1): agregasi chart 13-bulan di-cache 5 menit dan
     * blok counter di-cache 60 detik (dashboard manajerial; staleness wajar).
     * Query berat = join+group 13 bulan (tanpa cache ~0,4-0,5 dtk per visit).
     */
    public function index(Request $request)
    {
        $today      = now()->startOfDay();
        $yesterday  = $today->copy()->subDay();
        $monthStart = $today->copy()->startOfMonth();
        $yearStart  = $today->copy()->startOfYear();
        $todayStr   = $today->toDateString();

        $ujiOn = function ($date) {
            return Pengujian::whereHas('pendaftaran', function ($q) use ($date) {
                $q->whereDate('tanggal_uji', $date);
            });
        };

        // === Counter hari ini/rekap bulan/pelayanan + distribusi donut (cache 60 dtk) ===
        $picCols = [
            'pic_pra_uji', 'pic_uji_emisi', 'pic_uji_pit_lift', 'pic_uji_lampu',
            'pic_uji_rem', 'pic_uji_kuncup', 'pic_uji_speedo',
        ];
        $counters = Cache::remember('dash:counters:' . $todayStr, 60, function () use ($today, $yesterday, $monthStart, $yearStart, $ujiOn, $picCols) {
            $ujiHariIni        = $ujiOn($today)->count();
            $ujiKemarin        = $ujiOn($yesterday)->count();
            $lulusHariIni      = $ujiOn($today)->where('hasil_pengujian', 2)->count();
            $tidakLulusHariIni = $ujiOn($today)->where('hasil_pengujian', 1)->count();

            $lulusBulanIni     = Pengujian::where('hasil_pengujian', 2)->where('created_at', '>=', $monthStart)->count();
            $tidakLulusBulanIni = Pengujian::where('hasil_pengujian', 1)->where('created_at', '>=', $monthStart)->count();
            $selesaiBulanIni   = $lulusBulanIni + $tidakLulusBulanIni;
            $persenLulus       = $selesaiBulanIni > 0 ? round($lulusBulanIni / $selesaiBulanIni * 100) : 0;

            $pelayananBulanIni = Pengujian::where('created_at', '>=', $monthStart)->count();
            $pelayananTahunIni = Pengujian::where('created_at', '>=', $yearStart)->count();

            // === Distribusi hasil hari ini (donut) ===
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

            return [
                'totalKendaraan'    => Kendaraan::where('active', 1)->count(),
                'ujiHariIni'        => $ujiHariIni,
                'ujiKemarin'        => $ujiKemarin,
                'lulusHariIni'      => $lulusHariIni,
                'tidakLulusHariIni' => $tidakLulusHariIni,
                'lulusBulanIni'     => $lulusBulanIni,
                'tidakLulusBulanIni' => $tidakLulusBulanIni,
                'selesaiBulanIni'   => $selesaiBulanIni,
                'persenLulus'       => $persenLulus,
                'pelayananBulanIni' => $pelayananBulanIni,
                'pelayananTahunIni' => $pelayananTahunIni,
                'distribusi'        => $distribusi,
            ];
        });

        extract($counters);

        // === Chart tren: durasi 14 hr / 30 hr / 6 bln / 12 bln × mode ===
        // Satu query (tanggal × jenis × hasil) 13 bulan terakhir, agregasi di PHP.
        // HASIL query (nested) di-cache 5 menit — bagian terberat dashboard.
        $chartStart = $today->copy()->subMonths(13)->startOfMonth();

        $nested = Cache::remember('dash:nested:' . $todayStr, 300, function () use ($chartStart) {
            $rows = Pengujian::join('pendaftarans', 'pendaftarans.id', '=', 'pengujians.pendaftaran_id')
                ->join('jenis_pengujians', 'jenis_pengujians.id', '=', 'pendaftarans.jenis_pengujian_id')
                ->whereDate('pendaftarans.tanggal_uji', '>=', $chartStart->toDateString())
                ->groupBy(
                    DB::raw('DATE(pendaftarans.tanggal_uji)'),
                    'jenis_pengujians.name',
                    'hasil_pengujian'
                )
                ->select(
                    DB::raw('DATE(pendaftarans.tanggal_uji) as d'),
                    'jenis_pengujians.name as jenis',
                    'hasil_pengujian as h',
                    DB::raw('COUNT(*) as total')
                )->get();

            // nested[date][jenis][lulus|tidak|proses] = count
            $nested = [];
            foreach ($rows as $r) {
                $hk = ((int) $r->h === 2) ? 'lulus' : (((int) $r->h === 1) ? 'tidak' : 'proses');
                $nested[$r->d][$r->jenis][$hk] = (int) $r->total;
            }
            return $nested;
        });

        $paletJenis = ['#4F46E5', '#0EA5E9', '#10B981', '#F59E0B', '#EF4444', '#8B5CF6', '#14B8A6', '#F97316'];

        $buildDurasi = function (string $unit, int $n) use ($today, $nested, $paletJenis) {
            $labels = [];
            $buckets = []; // key => [jenis => [hk => cnt]]

            if ($unit === 'day') {
                for ($i = $n - 1; $i >= 0; $i--) {
                    $d = $today->copy()->subDays($i);
                    $key = $d->toDateString();
                    $labels[] = $d->translatedFormat('d M');
                    $buckets[$key] = $nested[$key] ?? [];
                }
            } else {
                for ($i = $n - 1; $i >= 0; $i--) {
                    $m = $today->copy()->subMonths($i);
                    $labels[] = $m->translatedFormat('M Y');
                    $buckets[$m->format('Y-m')] = [];
                }
                // Re-bucket data harian → bulanan
                foreach ($nested as $d => $jenisMap) {
                    $mKey = substr($d, 0, 7);
                    if (!isset($buckets[$mKey])) continue;
                    foreach ($jenisMap as $jenis => $hks) {
                        foreach ($hks as $hk => $c) {
                            $buckets[$mKey][$jenis][$hk] = ($buckets[$mKey][$jenis][$hk] ?? 0) + $c;
                        }
                    }
                }
            }

            // total per bucket + peringkat jenis (maks 8 seri)
            $totalPer = [];
            $jenisPer = [];
            foreach ($buckets as $key => $jenisMap) {
                $t = 0;
                foreach ($jenisMap as $jenis => $hks) {
                    $jt = array_sum($hks);
                    $jenisPer[$jenis] = ($jenisPer[$jenis] ?? 0) + $jt;
                    $t += $jt;
                }
                $totalPer[$key] = $t;
            }
            arsort($jenisPer);
            $topJenis = array_slice(array_keys($jenisPer), 0, 8);

            $totalData = [];
            $jenisData = array_fill_keys($topJenis, []);
            $hasilData = ['lulus' => [], 'tidak' => [], 'proses' => []];
            foreach ($buckets as $key => $jenisMap) {
                $totalData[] = $totalPer[$key];
                foreach ($topJenis as $jenis) {
                    $jenisData[$jenis][] = isset($jenisMap[$jenis]) ? array_sum($jenisMap[$jenis]) : 0;
                }
                $l = $t2 = $p = 0;
                foreach ($jenisMap as $hks) {
                    $l += $hks['lulus'] ?? 0;
                    $t2 += $hks['tidak'] ?? 0;
                    $p += $hks['proses'] ?? 0;
                }
                $hasilData['lulus'][] = $l;
                $hasilData['tidak'][] = $t2;
                $hasilData['proses'][] = $p;
            }

            return [
                'labels' => $labels,
                'total' => [
                    'series' => [['name' => 'Total Pengujian', 'data' => $totalData]],
                    'colors' => ['#4F46E5'],
                ],
                'jenis' => [
                    'series' => array_map(fn ($j) => ['name' => $j, 'data' => $jenisData[$j]], $topJenis),
                    'colors' => $paletJenis,
                ],
                'hasil' => [
                    'series' => [
                        ['name' => 'Lulus', 'data' => $hasilData['lulus']],
                        ['name' => 'Tidak Lulus', 'data' => $hasilData['tidak']],
                        ['name' => 'Proses/Belum', 'data' => $hasilData['proses']],
                    ],
                    'colors' => ['#10B981', '#EF4444', '#9CA3AF'],
                ],
            ];
        };

        $charts = [
            '14h' => $buildDurasi('day', 14),
            '30h' => $buildDurasi('day', 30),
            '6m' => $buildDurasi('month', 6),
            '12m' => $buildDurasi('month', 12),
        ];

        // === Perawatan aset perlu tindakan (widget; privilege menu 39) ===
        // Guard: model aset = modul staging-only (belum dipromosikan ke prod) —
        // di prod kelas tidak ada → null (view prod lama tidak memakai widget ini).
        $perawatan = null;
        if (class_exists(\App\Models\AssetMaintenance::class) && class_exists(\App\Models\Asset::class)) {
            $perawatan = [
                'terlambat' => \App\Models\AssetMaintenance::where('status', 'terjadwal')
                    ->whereDate('tanggal_jadwal', '<', $today->toDateString())->count(),
                'jatuh_tempo' => \App\Models\AssetMaintenance::where('status', 'terjadwal')
                    ->whereDate('tanggal_jadwal', '>=', $today->toDateString())
                    ->whereDate('tanggal_jadwal', '<=', $today->copy()->addDays(7)->toDateString())->count(),
                'rusak' => \App\Models\Asset::where(fn ($w) => $w->where('kondisi', 'rusak')->orWhere('status', 'servis'))->count(),
            ];
        }

        // === Aktivitas terbaru ===
        $recentActivities = Pengujian::with('kendaraan')
            ->orderBy('created_at', 'desc')
            ->limit(6)
            ->get();

        // === Pelayanan per jenis layanan × periode (card Total Pelayanan) ===
        // 1 query group-by sejak awal tahun, 3 kolom CASE (bulan/6 bulan/tahun).
        // Total per periode dijumlah di JS. Cache 5 menit (pola Phase 1).
        $pelayananJenis = Cache::remember('dash:pelayanan-jenis:' . $todayStr, 300, function () use ($today, $monthStart, $yearStart) {
            $enamBulanAgo = $today->copy()->subMonths(6);
            $rows = DB::table('pengujians')
                ->join('pendaftarans', 'pengujians.pendaftaran_id', '=', 'pendaftarans.id')
                ->join('jenis_pengujians', 'pendaftarans.jenis_pengujian_id', '=', 'jenis_pengujians.id')
                ->where('pengujians.created_at', '>=', $yearStart)
                ->selectRaw(
                    'jenis_pengujians.name as name,
                     SUM(CASE WHEN pengujians.created_at >= ? THEN 1 ELSE 0 END) as bulan,
                     SUM(CASE WHEN pengujians.created_at >= ? THEN 1 ELSE 0 END) as enam_bulan,
                     COUNT(*) as tahun',
                    [$monthStart, $enamBulanAgo]
                )
                ->groupBy('jenis_pengujians.id', 'jenis_pengujians.name')
                ->get();

            $out = ['bulan' => [], 'enamBulan' => [], 'tahun' => []];
            foreach ($rows as $r) {
                if ((int) $r->bulan > 0) {
                    $out['bulan'][] = ['name' => $r->name, 'total' => (int) $r->bulan];
                }
                if ((int) $r->enam_bulan > 0) {
                    $out['enamBulan'][] = ['name' => $r->name, 'total' => (int) $r->enam_bulan];
                }
                if ((int) $r->tahun > 0) {
                    $out['tahun'][] = ['name' => $r->name, 'total' => (int) $r->tahun];
                }
            }
            foreach (array_keys($out) as $k) {
                usort($out[$k], fn($a, $b) => $b['total'] <=> $a['total']);
            }
            return $out;
        });

        return view('pages.dashboard', compact(
            'totalKendaraan',
            'ujiHariIni', 'ujiKemarin', 'lulusHariIni', 'tidakLulusHariIni',
            'lulusBulanIni', 'tidakLulusBulanIni', 'selesaiBulanIni', 'persenLulus',
            'pelayananBulanIni', 'pelayananTahunIni',
            'charts', 'distribusi', 'perawatan', 'recentActivities', 'pelayananJenis'
        ));
    }
}
