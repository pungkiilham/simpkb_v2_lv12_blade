<?php

namespace App\Http\Controllers;

use App\Support\TglUji;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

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
     * Ekspor Excel (28 Des 2026) — mengikuti filter yang aktif di halaman
     * (periode/cari/status/sumber). Metadata saja, tanpa blob foto.
     */
    public function export(Request $request)
    {
        $sumber = $request->get('sumber', 'semua');

        $branches = [];
        if ($sumber !== 'arsip') {
            $branches[] = $this->baseQuery('datapengujian', false, $request);
        }
        if ($sumber !== 'aktif') {
            $branches[] = $this->baseQuery('datapengujian_arsip', true, $request);
        }

        $rows = [];
        if ($branches) {
            $union = $branches[0];
            foreach (array_slice($branches, 1) as $b) {
                $union->unionAll($b);
            }
            // Cap 10.000 baris — pengaman memori; total riil saat ini ±2,6 ribu
            $rows = DB::select(
                'SELECT * FROM (' . $union->toSql() . ') x
                 ORDER BY tgluji_parsed DESC, sumber ASC, idx DESC
                 LIMIT 10000',
                $union->getBindings()
            );
        }

        return Excel::download(
            new \App\Exports\HistoryBlueExport($rows, $sumber),
            'history-blue-' . $sumber . '-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    /**
     * Detail satu baris (JSON) untuk popup modal (28 Des 2026).
     * Kolom DINAMIS dari skema, SEMUA kolom foto (blob) di-reject — jangan
     * pernah kirim blob via HTTP (pelajaran insiden BLUE). Hanya nilai non-kosong.
     */
    public function detail(string $sumber, int $idx)
    {
        abort_unless(in_array($sumber, ['aktif', 'arsip'], true), 404);
        $table = $sumber === 'arsip' ? 'datapengujian_arsip' : 'datapengujian';

        $kolom = collect(DB::select('SHOW COLUMNS FROM `' . $table . '`'))
            ->pluck('Field')
            ->reject(fn ($k) => str_starts_with($k, 'foto'))
            ->values();

        $row = DB::table($table)->where('idx', $idx)->get($kolom->all())->first();
        if (!$row) {
            abort(404);
        }

        $labelMap = [
            'idx' => 'Idx Registry', 'nouji' => 'No Uji', 'nama' => 'Nama Pemilik',
            'alamat' => 'Alamat', 'noidentitaspemilik' => 'No Identitas',
            'nosertifikatreg' => 'No Sertifikat Reg', 'tglsertifikatreg' => 'Tgl Sertifikat Reg',
            'nosuratkehilangan' => 'No Surat Kehilangan', 'noregistrasikendaraan' => 'No Registrasi',
            'tgl_registrasikendaraan' => 'Tgl Registrasi', 'norangka' => 'No Rangka',
            'mesin' => 'No Mesin', 'nomesin' => 'No Mesin', 'merek' => 'Merek', 'tipe' => 'Tipe',
            'jenis' => 'Jenis', 'subjenis_kendaraan' => 'Sub Jenis', 'varian_kendaraan' => 'Varian',
            'sub_varian_kendaraan' => 'Sub Varian', 'thpembuatan' => 'Tahun Pembuatan',
            'bahanbakar' => 'Bahan Bakar', 'isisilinder' => 'Isi Silinder',
            'statuspenerbitan' => 'Status Penerbitan', 'kodewilayah' => 'Kode Wilayah',
            'tgluji' => 'Tgl Uji (Mentah)', 'qrcodeurl' => 'QR Code URL',
        ];

        $fields = [];
        foreach ($kolom as $k) {
            $v = $row->$k ?? null;
            if ($v === null || $v === '') {
                continue;
            }
            $v = (string) $v;
            // Format datetime agar mudah dibaca
            if (preg_match('/^\d{4}-\d{2}-\d{2} \d{2}:\d{2}/', $v)) {
                $v = date('d/m/Y H:i', strtotime($v));
            }
            $fields[] = ['label' => $labelMap[$k] ?? ucwords(str_replace('_', ' ', $k)), 'value' => $v];
        }

        if ($sumber === 'arsip' && !empty($row->diarsipkan_pada)) {
            $fields[] = ['label' => 'Diarsipkan Pada', 'value' => date('d/m/Y H:i', strtotime($row->diarsipkan_pada))];
        }

        return response()->json([
            'ok' => true,
            'sumber' => $sumber,
            'idx' => $idx,
            'fields' => $fields,
        ]);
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