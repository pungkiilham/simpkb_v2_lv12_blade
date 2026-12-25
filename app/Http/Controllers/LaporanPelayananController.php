<?php

namespace App\Http\Controllers;

use App\Models\Constant;
use App\Models\JenisBahanBakar;
use App\Models\JenisKendaraan;
use App\Models\JenisPemilik;
use App\Models\JenisPengujian;
use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use App\Models\Pengujian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class LaporanPelayananController extends Controller
{
    public function index(Request $request)
    {
        // Default bulan dan tahun (bulan berjalan)
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $search = $request->input('search');
        $perPage = $request->input('per_page', 25);

        // Get filter master data
        $jenisKendaraans = JenisKendaraan::orderBy('name')->get();
        $jenisBahanBakars = JenisBahanBakar::orderBy('name')->get();
        $jenisPemiliks = JenisPemilik::orderBy('name')->get();
        $jenisPengujians = JenisPengujian::orderBy('name')->get();

        // Get summary data
        $summary = $this->getSummary($bulan, $tahun);

        // Get detail data with pagination
        $details = $this->getDetails($request, $bulan, $tahun, $search, $perPage);

        // Nama bulan Indonesia
        $namaBulan = $this->getNamaBulan($bulan);

        return view('pages.laporan.pelayanan', compact(
            'summary',
            'details',
            'bulan',
            'tahun',
            'namaBulan',
            'search',
            'perPage',
            'jenisKendaraans',
            'jenisBahanBakars',
            'jenisPemiliks',
            'jenisPengujians'
        ));
    }

    private function getSummary($bulan, $tahun)
    {
        // PERF 25 Des 2026 (Phase 1): cache 5 menit per (bulan,tahun) — summary ini
        // hydrate full bulan utk hitungan; whereRaw MONTH()/YEAR() = full scan,
        // diganti whereBetween (range, index-friendly) semantik identik.
        return Cache::remember("laporan:summary:{$bulan}:{$tahun}", 300, function () use ($bulan, $tahun) {
            $start = Carbon::create((int) $tahun, max(1, min(12, (int) $bulan)), 1)->startOfDay();
            $end = $start->copy()->endOfMonth();

            // PENDAFTARAN
            $pendaftaran = Pendaftaran::whereBetween('created_at', [$start, $end])->get();

            $pendaftaran_total = $pendaftaran->count();
            $pendaftaran_diterima = $pendaftaran->where('status_pendaftaran', 1)->count();
            $pendaftaran_ditolak = $pendaftaran->where('status_pendaftaran', '!=', 1)->count();

            // Hitung per jenis pengujian
            $baru = 0;
            $berkala = 0;
            $mutasi = 0;
            $numpang_uji = 0;
            $lain = 0;

            $pengujianBaru = JenisPengujian::where('group', Constant::PENGUJIAN)
                ->where('name', 'LIKE', '%BARU%')
                ->pluck('id')
                ->toArray();

            $pengujianBerkala = JenisPengujian::where('group', Constant::PENGUJIAN)
                ->where('name', 'LIKE', '%BERKALA%')
                ->pluck('id')
                ->toArray();

            $pengujianMutasi = JenisPengujian::where('group', Constant::MUTASI)->pluck('id')->toArray();
            $pengujianNumpang = JenisPengujian::where('group', Constant::NUMPANG_KELUAR)->pluck('id')->toArray();

            foreach ($pendaftaran as $p) {
                if (in_array($p->jenis_pengujian_id, $pengujianBaru)) {
                    $baru++;
                } elseif (in_array($p->jenis_pengujian_id, $pengujianBerkala)) {
                    $berkala++;
                } elseif (in_array($p->jenis_pengujian_id, $pengujianMutasi)) {
                    $mutasi++;
                } elseif (in_array($p->jenis_pengujian_id, $pengujianNumpang)) {
                    $numpang_uji++;
                } else {
                    $lain++;
                }
            }

            // PENGUJIAN
            $pengujian = Pengujian::whereBetween('created_at', [$start, $end])->get();

            $lulus = $pengujian->where('hasil_pengujian', 1)->count();
            $tidak_lulus = $pengujian->where('hasil_pengujian', 2)->count();
            $belum_uji = $pengujian->whereNull('hasil_pengujian')->count() + $pengujian->where('hasil_pengujian', 3)->count();

            return [
                'pendaftaran' => [
                    'total' => $pendaftaran_total,
                    'diterima' => $pendaftaran_diterima,
                    'ditolak' => $pendaftaran_ditolak,
                ],
                'jenis_pengujian' => [
                    'baru' => $baru,
                    'berkala' => $berkala,
                    'mutasi' => $mutasi,
                    'numpang_uji' => $numpang_uji,
                    'lain' => $lain,
                ],
                'hasil_uji' => [
                    'lulus' => $lulus,
                    'tidak_lulus' => $tidak_lulus,
                    'belum_uji' => $belum_uji,
                ],
            ];
        });
    }

    private function getDetails(Request $request, $bulan, $tahun, $search, $perPage)
    {
        $query = Pengujian::with([
            'pendaftaran.jenisPengujian',
            'pendaftaran.kendaraan.jenisPemilik',
            'pendaftaran.kendaraan.jenisKendaraan',
            'pendaftaran.kendaraan.spesifikasiKendaraan'
        ])
            ->whereHas('pendaftaran', function ($q) use ($bulan, $tahun) {
                // PERF 25 Des: range instead of function-on-column (index-friendly)
                $start = Carbon::create((int) $tahun, max(1, min(12, (int) $bulan)), 1)->startOfDay();
                $q->whereBetween('created_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->orderBy('created_at', 'desc');

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('pendaftaran.kendaraan', function ($kq) use ($search) {
                    $kq->where('nama_pemilik', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_identitas', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_wa', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_uji', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_kendaraan', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_rangka', 'LIKE', "%{$search}%");
                });
            });
        }

        // ADVANCED FILTERS
        
        // 1. Filter Jenis Layanan (Jenis Pengujian)
        if ($request->filled('jenis_layanan')) {
            $query->whereHas('pendaftaran', function ($q) use ($request) {
                $q->whereIn('jenis_pengujian_id', $request->jenis_layanan);
            });
        }

        // 2. Filter Asal Kendaraan
        if ($request->filled('asal_kendaraan')) {
            $asalKendaraan = $request->asal_kendaraan;
            
            if (in_array('batu', $asalKendaraan)) {
                // Kendaraan dari Batu (asumsi: asal_kendaraan_id = 1 atau NULL untuk lokal)
                $query->whereHas('pendaftaran.kendaraan', function ($q) {
                    $q->where(function ($subQ) {
                        $subQ->whereNull('asal_kendaraan_id')
                             ->orWhere('asal_kendaraan_id', 1);
                    });
                });
            }
            
            if (in_array('numpang_uji', $asalKendaraan)) {
                // Kendaraan numpang uji (asumsi: cek dari jenis_pengujian yang kategori NUMPANG)
                $numpangIds = JenisPengujian::where('group', Constant::NUMPANG_MASUK)
                    ->orWhere('group', Constant::NUMPANG_KELUAR)
                    ->pluck('id')
                    ->toArray();
                    
                $query->whereHas('pendaftaran', function ($q) use ($numpangIds) {
                    $q->whereIn('jenis_pengujian_id', $numpangIds);
                });
            }
        }

        // 3. Filter Jenis Kendaraan
        if ($request->filled('jenis_kendaraan')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_kendaraan_id', $request->jenis_kendaraan);
            });
        }

        // 4. Filter Jenis Bahan Bakar
        if ($request->filled('jenis_bahan_bakar')) {
            $query->whereHas('pendaftaran.kendaraan.spesifikasiKendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_bahan_bakar_id', $request->jenis_bahan_bakar);
            });
        }

        // 5. Filter Status Aktif
        if ($request->filled('status_aktif')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('active', $request->status_aktif);
            });
        }

        // 6. Filter Hasil Uji
        if ($request->filled('hasil_uji')) {
            $query->whereIn('hasil_pengujian', $request->hasil_uji);
        }

        return $query->paginate($perPage)->withQueryString();
    }

    public function export(Request $request)
    {
        $bulan = $request->input('bulan', date('m'));
        $tahun = $request->input('tahun', date('Y'));
        $search = $request->input('search');

        $query = Pengujian::with([
            'pendaftaran.jenisPengujian',
            'pendaftaran.kendaraan.jenisPemilik',
            'pendaftaran.kendaraan.jenisKendaraan',
            'pendaftaran.kendaraan.spesifikasiKendaraan'
        ])
            ->whereHas('pendaftaran', function ($q) use ($bulan, $tahun) {
                // PERF 25 Des: range instead of function-on-column (index-friendly)
                $start = Carbon::create((int) $tahun, max(1, min(12, (int) $bulan)), 1)->startOfDay();
                $q->whereBetween('created_at', [$start, $start->copy()->endOfMonth()]);
            })
            ->orderBy('created_at', 'desc');

        // Search filter
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('pendaftaran.kendaraan', function ($kq) use ($search) {
                    $kq->where('nama_pemilik', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_kendaraan', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_rangka', 'LIKE', "%{$search}%")
                        ->orWhere('nomor_uji', 'LIKE', "%{$search}%");
                });
            });
        }

        // ADVANCED FILTERS - Apply same filters as index
        
        // 1. Filter Jenis Layanan
        if ($request->filled('jenis_layanan')) {
            $query->whereHas('pendaftaran', function ($q) use ($request) {
                $q->whereIn('jenis_pengujian_id', $request->jenis_layanan);
            });
        }

        // 2. Filter Asal Kendaraan
        if ($request->filled('asal_kendaraan')) {
            $asalKendaraan = $request->asal_kendaraan;
            
            if (in_array('batu', $asalKendaraan)) {
                $query->whereHas('pendaftaran.kendaraan', function ($q) {
                    $q->where(function ($subQ) {
                        $subQ->whereNull('asal_kendaraan_id')
                             ->orWhere('asal_kendaraan_id', 1);
                    });
                });
            }
            
            if (in_array('numpang_uji', $asalKendaraan)) {
                $numpangIds = JenisPengujian::where('group', Constant::NUMPANG_MASUK)
                    ->orWhere('group', Constant::NUMPANG_KELUAR)
                    ->pluck('id')
                    ->toArray();
                    
                $query->whereHas('pendaftaran', function ($q) use ($numpangIds) {
                    $q->whereIn('jenis_pengujian_id', $numpangIds);
                });
            }
        }

        // 3. Filter Jenis Kendaraan
        if ($request->filled('jenis_kendaraan')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_kendaraan_id', $request->jenis_kendaraan);
            });
        }

        // 4. Filter Jenis Bahan Bakar
        if ($request->filled('jenis_bahan_bakar')) {
            $query->whereHas('pendaftaran.kendaraan.spesifikasiKendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_bahan_bakar_id', $request->jenis_bahan_bakar);
            });
        }

        // 5. Filter Status Aktif
        if ($request->filled('status_aktif')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('active', $request->status_aktif);
            });
        }

        // 6. Filter Hasil Uji
        if ($request->filled('hasil_uji')) {
            $query->whereIn('hasil_pengujian', $request->hasil_uji);
        }

        $data = $query->get();
        $summary = $this->getSummary($bulan, $tahun);
        $namaBulan = $this->getNamaBulan($bulan);

        return Excel::download(
            new \App\Exports\LaporanPelayananExport($data, $summary, $namaBulan, $tahun),
            "laporan-pelayanan-{$namaBulan}-{$tahun}.xlsx"
        );
    }

    private function getNamaBulan($bulan)
    {
        $bulanIndo = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember'
        ];

        return $bulanIndo[(int) $bulan] ?? 'Unknown';
    }
}
