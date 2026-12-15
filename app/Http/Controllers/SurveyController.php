<?php

namespace App\Http\Controllers;

use App\Models\IkmPertanyaan;
use App\Models\SurveyResponse;
use Illuminate\Http\Request;

class SurveyController extends Controller
{
    public function index()
    {
        return view('pages.ikm.ikm');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:20',
            'kecepatan_pelayanan' => 'required|integer|between:1,4',
            'keramahan_petugas' => 'required|integer|between:1,4',
            'kebersihan_fasilitas' => 'required|integer|between:1,4',
            'saran_masukan' => 'nullable|string',
        ]);

        SurveyResponse::create($validated);

        return redirect('/')->with('success', 'Terima kasih atas penilaian Anda!');
    }

    public function pengaturan()
    {
        $pertanyaans = IkmPertanyaan::orderBy('urutan')->orderBy('id')->get();

        return view('pages.ikm.pengaturan', compact('pertanyaans'));
    }

    public function storePertanyaan(Request $request)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:500',
            'tipe'       => 'required|in:emoji_rating,text',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $validated['urutan'] = IkmPertanyaan::max('urutan') + 1;

        IkmPertanyaan::create($validated);

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil ditambahkan.');
    }

    public function updatePertanyaan(Request $request, IkmPertanyaan $pertanyaan)
    {
        $validated = $request->validate([
            'pertanyaan' => 'required|string|max:500',
            'tipe'       => 'required|in:emoji_rating,text',
            'status'     => 'required|in:aktif,nonaktif',
        ]);

        $pertanyaan->update($validated);

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil diperbarui.');
    }

    public function destroyPertanyaan(IkmPertanyaan $pertanyaan)
    {
        $pertanyaan->delete();

        return redirect()->route('pengaturanikm')->with('success', 'Pertanyaan berhasil dihapus.');
    }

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
}
