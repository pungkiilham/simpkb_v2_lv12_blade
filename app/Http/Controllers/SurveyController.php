<?php

namespace App\Http\Controllers;

use App\Models\IkmPertanyaan;
use App\Models\SurveyJawaban;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class SurveyController extends Controller
{
    /**
     * Formulir IKM (publik, tanpa login). Pertanyaan dirender dinamis dari
     * ikm_pertanyaans (aktif). Pengisian HANYA pada jam kerja 06:00-17:00
     * (mengikuti config jamkerja; jika JAM_KERJA_AKTIF=false → selalu buka).
     */
    public function index()
    {
        $pertanyaans = IkmPertanyaan::where('status', 'aktif')
            ->orderBy('urutan')->orderBy('id')->get();

        return view('pages.ikm.ikm', [
            'pertanyaans' => $pertanyaans,
            'buka' => $this->jamKerjaBuka(),
        ]);
    }

    /**
     * Simpan jawaban: gate jam kerja + validasi dinamis per pertanyaan aktif.
     * Route diproteksi throttle:3,1 (anti brute traffic).
     */
    public function store(Request $request)
    {
        // 1) Gate jam kerja (06:00-17:00 WIB)
        if (!$this->jamKerjaBuka()) {
            $msg = 'Formulir hanya dapat diisi pada jam kerja (06.00-17.00 WIB). Silakan kembali pada jam kerja.';
            if ($request->expectsJson()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->route('ikm')->with('error', $msg);
        }

        // 2) Validasi dinamis per pertanyaan aktif
        $pertanyaans = IkmPertanyaan::where('status', 'aktif')
            ->orderBy('urutan')->orderBy('id')->get();

        $rules = [
            'nama_lengkap' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
        ];
        $messages = [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
        ];
        foreach ($pertanyaans as $p) {
            $field = 'jawaban.' . $p->id;
            if ($p->isRating()) {
                $max = $p->getMaxNilai();
                $rules[$field] = ($p->wajib ? 'required' : 'nullable') . '|integer|between:1,' . $max;
                $messages[$field . '.required'] = 'Pertanyaan #' . ($p->urutan ?: '-') . ' wajib dijawab.';
            } else {
                $rules[$field] = ($p->wajib ? 'required' : 'nullable') . '|string|max:' . ($p->tipe === 'paragraf' ? 2000 : 255);
            }
        }

        $v = Validator::make($request->all(), $rules, $messages);
        if ($v->fails()) {
            if ($request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Periksa kembali jawaban Anda.',
                    'errors' => $v->errors(),
                ], 422);
            }
            return redirect()->route('ikm')->withErrors($v)->withInput();
        }

        // 3) Simpan header + jawaban per pertanyaan
        DB::transaction(function () use ($request, $pertanyaans) {
            $resp = SurveyResponse::create([
                'nama_lengkap' => $request->input('nama_lengkap'),
                'no_telepon' => $request->input('no_telepon'),
            ]);
            foreach ($pertanyaans as $p) {
                $val = $request->input('jawaban.' . $p->id);
                if ($val === null || $val === '') {
                    continue;
                }
                SurveyJawaban::create([
                    'survey_response_id' => $resp->id,
                    'ikm_pertanyaan_id' => $p->id,
                    'jawaban_nilai' => $p->isRating() ? (int) $val : null,
                    'jawaban_teks' => $p->isRating() ? null : (string) $val,
                ]);
            }
        });

        $ok = 'Jawaban Anda telah disimpan. Terima kasih atas partisipasi Anda!';
        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => $ok]);
        }
        return redirect()->route('ikm')->with('success', $ok);
    }

    /**
     * Form IKM sedang buka? Jam kerja = [06:00, 17:00) mengikuti window
     * kebalikan dari config jamkerja (logout_mulai 17:00 / logout_selesai 06:00).
     * Jika fitur jam kerja nonaktif → formulir selalu buka.
     */
    private function jamKerjaBuka(): bool
    {
        $jk = config('jamkerja');
        if (empty($jk['aktif'])) {
            return true;
        }
        $menit = now()->hour * 60 + now()->minute;
        $toMin = fn ($s) => ((int) substr($s, 0, 2)) * 60 + ((int) substr($s, 3, 2));
        $luarJam = $menit >= $toMin($jk['logout_mulai']) || $menit < $toMin($jk['logout_selesai']);
        return !$luarJam;
    }

    public function pengaturan()
    {
        $pertanyaans = IkmPertanyaan::orderBy('urutan')->orderBy('id')->get();

        return view('pages.ikm.pengaturan', compact('pertanyaans'));
    }

    /** Validasi bersama tambah/edit pertanyaan (opsi multi-baris → JSON). */
    private function dataPertanyaanValidated(Request $request): array
    {
        $v = Validator::make($request->all(), [
            'pertanyaan' => 'required|string|max:500',
            'tipe' => 'required|in:emoji_rating,skala,pilihan_ganda,text,paragraf',
            'status' => 'required|in:aktif,nonaktif',
            'opsi' => 'nullable|string|max:2000',
        ]);

        $opsiList = [];
        if ($request->input('tipe') === 'pilihan_ganda') {
            $opsiList = collect(preg_split('/\r\n|\r|\n/', (string) $request->input('opsi')))
                ->map(fn ($s) => trim($s))->filter()->values()->take(20)->all();
            if (count($opsiList) < 2) {
                $v->errors()->add('opsi', 'Pilihan ganda minimal 2 opsi — tulis satu opsi per baris.');
            }
        }

        if ($v->fails()) {
            throw ValidationException::withMessages($v->errors()->toArray());
        }

        return [
            'pertanyaan' => $request->input('pertanyaan'),
            'tipe' => $request->input('tipe'),
            'status' => $request->input('status'),
            'wajib' => $request->boolean('wajib') ? 1 : 0,
            'opsi' => $opsiList ?: null,
        ];
    }

    public function storePertanyaan(Request $request)
    {
        $data = $this->dataPertanyaanValidated($request);
        $data['urutan'] = IkmPertanyaan::max('urutan') + 1;

        IkmPertanyaan::create($data);

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function updatePertanyaan(Request $request, IkmPertanyaan $pertanyaan)
    {
        $data = $this->dataPertanyaanValidated($request);

        $pertanyaan->update($data);

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroyPertanyaan(IkmPertanyaan $pertanyaan)
    {
        if ($pertanyaan->jawaban()->exists()) {
            return redirect()->route('pengaturanikm')->with('error',
                'Pertanyaan sudah memiliki jawaban sehingga tidak bisa dihapus (demi keutuhan riwayat). ' .
                'Ubah status menjadi Nonaktif agar hilang dari formulir.');
        }
        $pertanyaan->delete();

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil dihapus.');
    }

    /** Tukar urutan dengan pertanyaan sebelah (arah: up/down). */
    public function urutPertanyaan(Request $request, IkmPertanyaan $pertanyaan)
    {
        $semua = IkmPertanyaan::orderBy('urutan')->orderBy('id')->get();
        $idx = $semua->search(fn ($p) => $p->id === $pertanyaan->id);
        $target = $request->input('arah') === 'up' ? $idx - 1 : $idx + 1;

        if ($idx === false || $target < 0 || $target >= $semua->count()) {
            return back();
        }

        $item = $semua->splice($idx, 1)->first();
        $semua->splice($target, 0, [$item]);
        foreach ($semua->values() as $i => $p) {
            if ($p->urutan !== $i + 1) {
                $p->urutan = $i + 1;
                $p->save();
            }
        }

        return back();
    }
    /** Laporan IKM lama (kolom skor hardcoded) — dipertahankan untuk data historis. */
    public function laporanIkm(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $perPage   = in_array($request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 25;

        $baseQuery = SurveyResponse::query()
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate,   fn ($q) => $q->whereDate('created_at', '<=', $endDate));

        $stats = (clone $baseQuery)
            ->selectRaw('
                COUNT(*) as total,
                AVG(kecepatan_pelayanan)  as avg_kecepatan,
                AVG(keramahan_petugas)    as avg_keramahan,
                AVG(kebersihan_fasilitas) as avg_kebersihan
            ')
            ->first();

        $avgMap = [
            'Kecepatan Pelayanan'  => round($stats->avg_kecepatan  ?? 0, 2),
            'Keramahan Petugas'    => round($stats->avg_keramahan   ?? 0, 2),
            'Kebersihan Fasilitas' => round($stats->avg_kebersihan  ?? 0, 2),
        ];

        $tertinggi = $stats->total > 0 ? array_search(max($avgMap), $avgMap) : '-';
        $terendah  = $stats->total > 0 ? array_search(min($avgMap), $avgMap) : '-';
        $rataRata  = $stats->total > 0
            ? round(array_sum($avgMap) / 3, 2)
            : 0;

        $responses = (clone $baseQuery)
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        return view('pages.laporan.ikm', compact(
            'responses', 'stats', 'rataRata', 'tertinggi', 'terendah', 'avgMap', 'perPage'
        ));
    }

    /**
     * Hasil IKM — dashboard hasil survei kepuasan masyarakat (22 Des 2026):
     * skor kepuasan keseluruhan (persen + kategori), rekap per pertanyaan
     * (rata-rata, distribusi, % skor), tren 6 bulan, saran terbaru, dan
     * tabel responden. Filter tanggal opsional.
     */
    public function hasil(Request $request)
    {
        $startDate = $request->input('start_date');
        $endDate   = $request->input('end_date');
        $perPage   = in_array($request->input('per_page'), [25, 50, 100]) ? (int) $request->input('per_page') : 25;

        $totalResponden = SurveyResponse::query()
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate,   fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->count();

        // === Rekap per pertanyaan ===
        $pertanyaans = IkmPertanyaan::orderBy('urutan')->orderBy('id')->get();
        $perPertanyaan = [];
        foreach ($pertanyaans as $p) {
            $jaw = fn () => SurveyJawaban::join(
                    'survey_responses', 'survey_responses.id', '=', 'survey_jawabans.survey_response_id')
                ->where('survey_jawabans.ikm_pertanyaan_id', $p->id)
                ->when($startDate, fn ($q) => $q->whereDate('survey_responses.created_at', '>=', $startDate))
                ->when($endDate,   fn ($q) => $q->whereDate('survey_responses.created_at', '<=', $endDate));

            if ($p->isRating()) {
                $agg = $jaw()->selectRaw('COUNT(*) n, AVG(jawaban_nilai) avg_nilai')->first();
                $dist = $jaw()->selectRaw('jawaban_nilai nilai, COUNT(*) n')
                    ->groupBy('jawaban_nilai')->orderBy('jawaban_nilai')
                    ->pluck('n', 'nilai');
                $max = $p->getMaxNilai();
                $avg = round((float) ($agg->avg_nilai ?? 0), 2);
                $pct = ($max > 0 && $agg->n > 0) ? round($avg / $max * 100, 1) : null;
                $perPertanyaan[] = ['p' => $p, 'n' => (int) $agg->n, 'avg' => $avg, 'pct' => $pct, 'dist' => $dist, 'max' => $max];
            } else {
                $n = $jaw()->whereNotNull('jawaban_teks')->count();
                $perPertanyaan[] = ['p' => $p, 'n' => (int) $n, 'avg' => null, 'pct' => null, 'dist' => collect(), 'max' => 0];
            }
        }

        // === Skor kepuasan keseluruhan = rata-rata tertimbang % per pertanyaan ===
        $ratingRows = array_filter($perPertanyaan, fn ($r) => $r['pct'] !== null && $r['n'] > 0);
        $sumPct = array_sum(array_map(fn ($r) => $r['pct'] * $r['n'], $ratingRows));
        $sumN   = array_sum(array_map(fn ($r) => $r['n'], $ratingRows));
        $skorKepuasan = $sumN > 0 ? round($sumPct / $sumN, 1) : 0;
        $kategori = $this->kategoriSkor($skorKepuasan);

        // === Tren skor 6 bulan terakhir ===
        $trend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonths($i);
            $rows = [];
            foreach ($pertanyaans as $p) {
                if (!$p->isRating()) continue;
                $agg = SurveyJawaban::join(
                        'survey_responses', 'survey_responses.id', '=', 'survey_jawabans.survey_response_id')
                    ->where('survey_jawabans.ikm_pertanyaan_id', $p->id)
                    ->whereYear('survey_responses.created_at', $m->year)
                    ->whereMonth('survey_responses.created_at', $m->month)
                    ->selectRaw('COUNT(*) n, AVG(jawaban_nilai) avg_nilai')->first();
                if ($agg->n > 0) {
                    $rows[] = ['pct' => round((float) $agg->avg_nilai / $p->getMaxNilai() * 100, 1), 'n' => (int) $agg->n];
                }
            }
            $sn = array_sum(array_map(fn ($r) => $r['n'], $rows));
            $trend[] = [
                'label' => $m->translatedFormat('M Y'),
                'skor' => $sn > 0 ? round(array_sum(array_map(fn ($r) => $r['pct'] * $r['n'], $rows)) / $sn, 1) : null,
            ];
        }

        // === Saran/masukan terbaru (jawaban teks) ===
        $saran = SurveyJawaban::with(['pertanyaan', 'response'])
            ->whereNotNull('jawaban_teks')
            ->when($startDate, fn ($q) => $q->whereHas('response', fn ($r) => $r->whereDate('created_at', '>=', $startDate)))
            ->when($endDate,   fn ($q) => $q->whereHas('response', fn ($r) => $r->whereDate('created_at', '<=', $endDate)))
            ->orderByDesc('survey_jawabans.id')
            ->limit(10)
            ->get();

        // === Tabel responden (paginated) + skor per responden ===
        $responses = SurveyResponse::with('jawaban.pertanyaan')
            ->when($startDate, fn ($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate,   fn ($q) => $q->whereDate('created_at', '<=', $endDate))
            ->orderByDesc('created_at')
            ->paginate($perPage)
            ->withQueryString();

        $skorPerResponse = [];
        foreach ($responses as $resp) {
            $vals = [];
            foreach ($resp->jawaban as $j) {
                $max = $j->pertanyaan?->getMaxNilai() ?? 0;
                if ($max > 0 && !is_null($j->jawaban_nilai)) {
                    $vals[] = $j->jawaban_nilai / $max * 100;
                }
            }
            $skorPerResponse[$resp->id] = $vals ? round(array_sum($vals) / count($vals), 1) : null;
        }

        return view('pages.ikm.hasil', compact(
            'totalResponden', 'perPertanyaan', 'skorKepuasan', 'kategori',
            'trend', 'saran', 'responses', 'skorPerResponse', 'startDate', 'endDate', 'perPage'
        ));
    }

    /** Kategori skor kepuasan (persen) — tingkatan umum MKP. */
    private function kategoriSkor(float $skor): array
    {
        if ($skor >= 85) return ['huruf' => 'A', 'label' => 'Sangat Puas', 'warna' => 'emerald'];
        if ($skor >= 70) return ['huruf' => 'B', 'label' => 'Puas', 'warna' => 'blue'];
        if ($skor >= 55) return ['huruf' => 'C', 'label' => 'Cukup Puas', 'warna' => 'amber'];
        return ['huruf' => 'D', 'label' => 'Kurang Puas', 'warna' => 'red'];
    }
}
