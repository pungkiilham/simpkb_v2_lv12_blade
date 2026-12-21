<?php

namespace App\Http\Controllers;

use App\Models\IkmPertanyaan;
use App\Models\JenisPengujian;
use App\Models\Pengujian;
use App\Models\SurveyJawaban;
use App\Models\SurveyResponse;

/**
 * Landing page publik (route '/') — diperbarui 22 Des 2026:
 * konten layanan dinamis dari master + STATISTIK NYATA (bukan angka hiasan):
 * total pengujian, persen kelulusan, pelayanan bulan ini, skor IKM masyarakat.
 */
class HomeController extends Controller
{
    public function index()
    {
        // Daftar layanan — mengikuti master data UPT (dinamis)
        $layanan = JenisPengujian::orderBy('name')->pluck('name')->all();

        // Statistik riil pengujian
        $totalUji = Pengujian::count();
        $lulus = Pengujian::where('hasil_pengujian', 2)->count();
        $tidakLulus = Pengujian::where('hasil_pengujian', 1)->count();
        $selesai = $lulus + $tidakLulus;
        $persenLulus = $selesai > 0 ? round($lulus / $selesai * 100) : 0;
        $pelayananBulanIni = Pengujian::whereYear('created_at', now()->year)
            ->whereMonth('created_at', now()->month)
            ->count();

        // Skor IKM — rata-rata tertimbang % per pertanyaan rating (logika sama
        // dengan halaman Hasil IKM), supaya angka di landing page konsisten.
        $sumPct = 0;
        $sumN = 0;
        foreach (IkmPertanyaan::where('status', 'aktif')->get() as $p) {
            if (!$p->isRating()) {
                continue;
            }
            $agg = SurveyJawaban::where('ikm_pertanyaan_id', $p->id)
                ->selectRaw('COUNT(*) n, AVG(jawaban_nilai) avg_nilai')
                ->first();
            if ($agg->n > 0) {
                $pct = round((float) $agg->avg_nilai / $p->getMaxNilai() * 100, 1);
                $sumPct += $pct * (int) $agg->n;
                $sumN += (int) $agg->n;
            }
        }
        $skorIkm = $sumN > 0 ? round($sumPct / $sumN, 1) : 0;
        $totalRespondenIkm = SurveyResponse::count();

        return view('home', compact(
            'layanan', 'totalUji', 'persenLulus',
            'pelayananBulanIni', 'skorIkm', 'totalRespondenIkm'
        ));
    }
}
