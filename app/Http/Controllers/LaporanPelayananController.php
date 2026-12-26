<?php

namespace App\Http\Controllers;

use App\Models\Constant;
use App\Models\JenisBahanBakar;
use App\Models\JenisKendaraan;
use App\Models\JenisPemilik;
use App\Models\JenisPengujian;
use App\Models\Pendaftaran;
use App\Models\Pengujian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Maatwebsite\Excel\Facades\Excel;

/**
 * Laporan Pelayanan — redesign 26 Des 2026 (permintaan owner):
 * - Filter periode = tanggal awal s/d akhir (menggantikan select Bulan/Tahun;
 *   bookmark lama bulan/tahun tetap dihormati). Default = bulan berjalan.
 * - Tabel detail = info penting saja, gaya ringkas seperti Riwayat Uji.
 * - Filter "asal" lama (asal_kendaraan_id — asumsi/kolom tidak exist) diganti
 *   klasifikasi nyata: Kota Batu vs Luar Kota (kabupaten, sama dgn master).
 * - BUG FIX semantik hasil: DB = 2 Lulus, 1 Tidak Lulus, 3 Dalam Proses,
 *   NULL belum (dikonfirmasi data + dashboard/riwayat). Laporan lama terbalik
 *   (1=Lulus, 2=Tidak Lulus) — summary & badge lama salah baca.
 * - Query filter dipakai bersama list & export (buildDetailQuery) agar tidak
 *   melenceng.
 */
class LaporanPelayananController extends Controller
{
    public function index(Request $request)
    {
        [$tglAwal, $tglAkhir] = $this->resolveRange($request);

        $search = $request->input('search');
        $perPage = (int) $request->input('per_page', 25);
        if (!in_array($perPage, [25, 50, 100], true)) {
            $perPage = 25;
        }

        // Filter master data utk modal filter
        $jenisKendaraans = JenisKendaraan::orderBy('name')->get();
        $jenisBahanBakars = JenisBahanBakar::orderBy('name')->get();
        $jenisPemiliks = JenisPemilik::orderBy('name')->get();
        $jenisPengujians = JenisPengujian::orderBy('name')->get();

        $summary = $this->getSummary($tglAwal, $tglAkhir);

        $details = $this->buildDetailQuery($request, $tglAwal, $tglAkhir, $search)
            ->orderBy('created_at', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('pages.laporan.pelayanan', compact(
            'summary',
            'details',
            'tglAwal',
            'tglAkhir',
            'search',
            'perPage',
            'jenisKendaraans',
            'jenisBahanBakars',
            'jenisPemiliks',
            'jenisPengujians'
        ));
    }

    /**
     * Range periode dari request: tgl_awal/tgl_akhir (YYYY-MM-DD).
     * Fallback bookmark lama: bulan/tahun. Default: bulan berjalan.
     * Balik (awal > akhir) ditukar; maksimum 24 bulan (perf).
     */
    private function resolveRange(Request $request): array
    {
        $start = $end = null;

        foreach ([['tgl_awal', 'start'], ['tgl_akhir', 'end']] as [$param, $which]) {
            $val = $request->input($param);
            if ($val) {
                try {
                    $c = Carbon::parse($val)->startOfDay();
                    if ($which === 'start') {
                        $start = $c;
                    } else {
                        $end = $c;
                    }
                } catch (\Throwable $e) {
                    // format salah → abaikan
                }
            }
        }

        if (!$start && !$end && $request->filled('bulan') && $request->filled('tahun')) {
            $start = Carbon::create((int) $request->input('tahun'), max(1, min(12, (int) $request->input('bulan'))), 1)->startOfDay();
            $end = $start->copy()->endOfMonth();
        }

        if (!$start && !$end) {
            $start = now()->startOfMonth();
            $end = $start->copy()->endOfMonth();
        }
        if ($start && !$end) {
            $end = $start->copy()->endOfMonth();
        }
        if (!$start && $end) {
            $start = $end->copy()->startOfMonth();
        }
        if ($end->lt($start)) {
            [$start, $end] = [$end, $start];
        }
        if ($start->copy()->addMonthsNoOverflow(24)->lt($end)) {
            $end = $start->copy()->addMonthsNoOverflow(24);
        }

        return [$start, $end];
    }

    /**
     * Summary periode (cache 5 mnt per range — pola Phase 1).
     */
    private function getSummary(Carbon $start, Carbon $end)
    {
        $key = 'laporan:summary2:' . $start->toDateString() . ':' . $end->toDateString();

        return Cache::remember($key, 300, function () use ($start, $end) {
            $endOfDay = $end->copy()->endOfDay();

            // PENDAFTARAN
            $pendaftaran = Pendaftaran::whereBetween('created_at', [$start, $endOfDay])->get();

            $pendaftaran_total = $pendaftaran->count();
            $pendaftaran_diterima = $pendaftaran->where('status_pendaftaran', 1)->count();
            $pendaftaran_ditolak = $pendaftaran->where('status_pendaftaran', '!=', 1)->count();

            // Hitung per jenis pengujian
            $pengujianBaru = JenisPengujian::where('group', Constant::PENGUJIAN)
                ->where('name', 'LIKE', '%BARU%')->pluck('id')->toArray();
            $pengujianBerkala = JenisPengujian::where('group', Constant::PENGUJIAN)
                ->where('name', 'LIKE', '%BERKALA%')->pluck('id')->toArray();
            $pengujianMutasi = JenisPengujian::where('group', Constant::MUTASI)->pluck('id')->toArray();
            $pengujianNumpang = JenisPengujian::where('group', Constant::NUMPANG_KELUAR)->pluck('id')->toArray();

            $baru = $berkala = $mutasi = $numpang_uji = $lain = 0;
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

            // PENGUJIAN — semantik hasil yang benar (26 Des 2026):
            // 2 = Lulus, 1 = Tidak Lulus, 3 = Dalam Proses, NULL = belum.
            $pengujian = Pengujian::whereBetween('created_at', [$start, $endOfDay])->get();

            $lulus = $pengujian->where('hasil_pengujian', 2)->count();
            $tidak_lulus = $pengujian->where('hasil_pengujian', 1)->count();
            $belum_uji = $pengujian->whereNull('hasil_pengujian')->count()
                + $pengujian->where('hasil_pengujian', 3)->count();

            return [
                'periode' => [
                    'mulai' => $start->toDateString(),
                    'selesai' => $end->toDateString(),
                ],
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

    /**
     * Query detail dengan SEMUA filter — dipakai bersama list & export.
     * Periode = tanggal pendaftaran (created_at pendaftarans), sama dgn lama.
     */
    private function buildDetailQuery(Request $request, Carbon $start, Carbon $end, ?string $search)
    {
        $query = Pengujian::with([
            'pendaftaran.jenisPengujian',
            'pendaftaran.kendaraan.jenisPemilik',
            'pendaftaran.kendaraan.jenisKendaraan',
            'pendaftaran.kendaraan.spesifikasiKendaraan',
        ])
            ->whereHas('pendaftaran', function ($q) use ($start, $end) {
                // PERF: range (index-friendly), bukan fungsi di kolom
                $q->whereBetween('created_at', [$start, $end->copy()->endOfDay()]);
            });

        // Pencarian: nama/nopol/no uji/no rangka/identitas/WA
        if ($search) {
            $query->whereHas('pendaftaran.kendaraan', function ($kq) use ($search) {
                $kq->where('nama_pemilik', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_identitas', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_wa', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_uji', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_kendaraan', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_rangka', 'LIKE', "%{$search}%");
            });
        }

        // 1. Jenis Layanan (jenis pengujian)
        if ($request->filled('jenis_layanan')) {
            $query->whereHas('pendaftaran', function ($q) use ($request) {
                $q->whereIn('jenis_pengujian_id', (array) $request->input('jenis_layanan'));
            });
        }

        // 2. Asal Wilayah (26 Des 2026 — ganti asal_kendaraan_id yang asumsi;
        //    klasifikasi sama dgn filter Asal master: kabupaten)
        if ($request->filled('asal')) {
            $asal = (array) $request->input('asal');
            $onlyBatu = in_array('kota_batu', $asal) && !in_array('luar_kota', $asal);
            $onlyLuar = in_array('luar_kota', $asal) && !in_array('kota_batu', $asal);

            if ($onlyBatu) {
                $query->whereHas('pendaftaran.kendaraan', function ($q) {
                    $q->where('kabupaten', 'Kota Batu');
                });
            } elseif ($onlyLuar) {
                $query->whereHas('pendaftaran.kendaraan', function ($q) {
                    $q->where(function ($sq) {
                        $sq->where('kabupaten', '!=', 'Kota Batu')
                            ->orWhereNull('kabupaten');
                    });
                });
            }
        }

        // 3. Jenis Kendaraan
        if ($request->filled('jenis_kendaraan')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_kendaraan_id', (array) $request->input('jenis_kendaraan'));
            });
        }

        // 4. Jenis Bahan Bakar
        if ($request->filled('jenis_bahan_bakar')) {
            $query->whereHas('pendaftaran.kendaraan.spesifikasiKendaraan', function ($q) use ($request) {
                $q->whereIn('jenis_bahan_bakar_id', (array) $request->input('jenis_bahan_bakar'));
            });
        }

        // 5. Status Aktif kendaraan
        if ($request->filled('status_aktif')) {
            $query->whereHas('pendaftaran.kendaraan', function ($q) use ($request) {
                $q->whereIn('active', (array) $request->input('status_aktif'));
            });
        }

        // 6. Hasil Uji (value 0 = hasil NULL/belum diisi)
        if ($request->filled('hasil_uji')) {
            $values = (array) $request->input('hasil_uji');
            $query->where(function ($q) use ($values) {
                $ints = array_values(array_filter(array_map('intval', $values), fn($v) => $v > 0));
                if (in_array(0, array_map('intval', $values), true)) {
                    $q->orWhereNull('hasil_pengujian');
                }
                if ($ints) {
                    $q->orWhereIn('hasil_pengujian', $ints);
                }
            });
        }

        return $query;
    }

    public function export(Request $request)
    {
        [$tglAwal, $tglAkhir] = $this->resolveRange($request);
        $search = $request->input('search');

        $data = $this->buildDetailQuery($request, $tglAwal, $tglAkhir, $search)
            ->orderBy('created_at', 'desc')
            ->get();

        $summary = $this->getSummary($tglAwal, $tglAkhir);

        return Excel::download(
            new \App\Exports\LaporanPelayananExport($data, $summary, $tglAwal, $tglAkhir),
            'laporan-pelayanan-' . $tglAwal->format('Y-m-d') . '_s-d_' . $tglAkhir->format('Y-m-d') . '.xlsx'
        );
    }
}
