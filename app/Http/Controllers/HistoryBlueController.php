<?php

namespace App\Http\Controllers;

use App\Support\TglUji;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

/**
 * History BLUE (28 Des 2026) — daftar READ-ONLY gabungan:
 * - datapengujian        : baris AKTIF (yang dibaca app BLUE via port 3306)
 * - datapengujian_arsip  : baris LAMA yang diarsipkan saat fix payload BLUE
 *
 * Aturan desain (pelajaran dari insiden BLUE 28 Des 2026):
 * - JANGAN pernah SELECT * — kolom blob foto (fotodepansmall dkk.) ~100 KB/baris;
 *   hanya kolom metadata yang dipilih.
 * - Tidak ada operasi tulis dari halaman ini. Rollback arsip = SQL/artisan admin.
 */
class HistoryBlueController extends Controller
{
    /** Kolom metadata saja — TANPA kolom blob foto. */
    private const KOLOM = [
        'idx', 'nouji', 'nama', 'noregistrasikendaraan',
        'merek', 'tipe', 'jenis', 'tgluji', 'statuspenerbitan', 'kodewilayah',
    ];

    public function index(Request $request)
    {
        $sumber = $request->get('sumber', 'semua'); // semua | aktif | arsip

        // Kartu ringkasan (count saja — murah, tanpa blob)
        $jumlahAktif       = DB::table('datapengujian')->count();
        $jumlahArsip       = DB::table('datapengujian_arsip')->count();
        $terakhirDiarsip   = DB::table('datapengujian_arsip')->max('diarsipkan_pada');

        // Kandidat isi dropdown status (kode statuspenerbitan)
        $statuses = collect()
            ->merge(DB::table('datapengujian')->distinct()->pluck('statuspenerbitan'))
            ->merge(DB::table('datapengujian_arsip')->distinct()->pluck('statuspenerbitan'))
            ->filter(fn ($s) => $s !== null && $s !== '')
            ->sort()->values();

        $perPage = 25;
        $page    = max(1, (int) $request->input('page', 1));
        $rows    = [];
        $total   = 0;

        $branches = [];
        if ($sumber !== 'arsip') {
            $branches[] = $this->baseQuery('datapengujian', false, $request);
        }
        if ($sumber !== 'aktif') {
            $branches[] = $this->baseQuery('datapengujian_arsip', true, $request);
        }

        if ($branches) {
            $union = $branches[0];
            foreach (array_slice($branches, 1) as $b) {
                $union->unionAll($b);
            }
            $sql      = $union->toSql();
            $bindings = $union->getBindings();

            $countRow = DB::selectOne("SELECT COUNT(*) AS n FROM ($sql) x", $bindings);
            $total    = (int) ($countRow->n ?? 0);

            $offset = ($page - 1) * $perPage;
            // LIMIT/OFFSET di-interpolasi (sudah cast int) — binding hanya utk filter
            $rows = DB::select(
                "SELECT * FROM ($sql) x
                 ORDER BY tgluji_parsed DESC, sumber ASC, idx DESC
                 LIMIT $perPage OFFSET $offset",
                $bindings
            );
        }

        $pager = new LengthAwarePaginator($rows, $total, $perPage, $page, [
            'path'  => $request->url(),
            'query' => $request->query(),
        ]);

        return view('pages.laporan.historyblue', compact(
            'pager', 'jumlahAktif', 'jumlahArsip', 'terakhirDiarsip', 'statuses', 'sumber'
        ));
    }

    /**
     * Query dasar satu tabel (aktif/arsip) dengan filter yang sama.
     * Urutan SELECT HARUS identik antar cabang (UNION ALL mencocokkan posisi).
     */
    private function baseQuery(string $table, bool $isArsip, Request $request)
    {
        $q = DB::table($table)
            ->select(self::KOLOM)
            ->selectRaw($isArsip ? 'diarsipkan_pada' : 'NULL AS diarsipkan_pada')
            ->selectRaw($isArsip ? "'arsip' AS sumber" : "'aktif' AS sumber")
            ->selectRaw(TglUji::PARSE_SQL . ' AS tgluji_parsed');

        if ($request->filled('cari')) {
            $cari = (string) $request->input('cari');
            $q->where(function ($w) use ($cari) {
                $w->where('nouji', 'like', '%' . $cari . '%')
                  ->orWhere('nama', 'like', '%' . $cari . '%')
                  ->orWhere('noregistrasikendaraan', 'like', '%' . $cari . '%');
            });
        }

        if ($request->filled('status')) {
            $q->where('statuspenerbitan', $request->input('status'));
        }

        if ($request->filled('tgl_mulai')) {
            $q->whereRaw(TglUji::PARSE_SQL . ' >= ?', [$request->input('tgl_mulai') . ' 00:00:00']);
        }

        if ($request->filled('tgl_sampai')) {
            $q->whereRaw(TglUji::PARSE_SQL . ' <= ?', [$request->input('tgl_sampai') . ' 23:59:59']);
        }

        return $q;
    }
}