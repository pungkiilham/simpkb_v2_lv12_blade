<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\JenisPengujian;
use App\Models\Constant;
use App\Models\Pengujian;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class CetakUlangController extends Controller
{
    public function index(Request $request)
    {
        $group = Constant::CETAK_ULANG;
        $pageTitle = 'List Ubah / Cetak Ulang';

        $todayString = Carbon::today()->toDateString();
        $tanggalFilter = $request->query('tanggal', $todayString);
        $layanan = $request->query('layanan', 'all');
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 25);
        if (!in_array($perPage, [25, 50, 100])) {
            $perPage = 25;
        }

        $baseQuery = Pengujian::with(['pendaftaran', 'kendaraan'])
            ->whereHas('pendaftaran', function ($q) use ($tanggalFilter, $layanan, $group) {
                $q->where('tanggal_uji', $tanggalFilter)
                    ->whereHas('jenisPengujian', function ($q2) use ($group) {
                        $q2->where('group', $group);
                    });

                if ($layanan !== 'all' && !empty($layanan)) {
                    $q->where('jenis_pengujian_id', $layanan);
                }
            });

        $search = $request->query('search');
        if (!empty($search)) {
            $baseQuery->where(function ($q) use ($search) {
                $q->whereHas('kendaraan', function ($kq) use ($search) {
                    $kq->where('nama_pemilik', 'like', "%{$search}%")
                       ->orWhere('nomor_kendaraan', 'like', "%{$search}%")
                       ->orWhere('nomor_uji', 'like', "%{$search}%");
                });
            });
        }

        $total = (clone $baseQuery)->count();
        $lulus = (clone $baseQuery)->where('hasil_pengujian', 2)->count();
        $tidakLulus = (clone $baseQuery)->where('hasil_pengujian', 1)->count();

        if ($status !== 'all') {
            if ($status === 'belum') {
                $baseQuery->whereNull('hasil_pengujian')
                    ->whereNull('pic_pra_uji')
                    ->whereNull('pic_uji_emisi')
                    ->whereNull('pic_uji_pit_lift')
                    ->whereNull('pic_uji_lampu')
                    ->whereNull('pic_uji_rem')
                    ->whereNull('pic_uji_kuncup')
                    ->whereNull('pic_uji_speedo');
            } elseif ((string) $status === '3') {
                $baseQuery->whereNull('hasil_pengujian')
                    ->where(function ($q) {
                        $q->whereNotNull('pic_pra_uji')
                           ->orWhereNotNull('pic_uji_emisi')
                           ->orWhereNotNull('pic_uji_pit_lift')
                           ->orWhereNotNull('pic_uji_lampu')
                           ->orWhereNotNull('pic_uji_rem')
                           ->orWhereNotNull('pic_uji_kuncup')
                           ->orWhereNotNull('pic_uji_speedo');
                    });
            } elseif ($status === 'menunggu') {
                $baseQuery->whereNotNull('hasil_pengujian')
                    ->whereNull('pic_verifikator');
            } else {
                $baseQuery->where('hasil_pengujian', (int) $status);
            }
        }

        $pengujians = $baseQuery->orderBy('created_at', 'asc')->paginate($perPage);

        $jenisPengujians = JenisPengujian::where('group', $group)->get();

        return view('pages.jenisLayanan.cetakUlang.listCetakUlang', compact(
            'pengujians', 'total', 'lulus', 'tidakLulus',
            'jenisPengujians', 'group', 'pageTitle', 'tanggalFilter'
        ));
    }

    public function edit(Pengujian $pengujian)
    {
        // Verify this pengujian belongs to CETAK_ULANG group
        $pengujian->load(['kendaraan', 'pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan']);

        $group = optional(optional($pengujian->pendaftaran)->jenisPengujian)->group;
        if ($group !== Constant::CETAK_ULANG) {
            abort(403, 'Pengujian ini bukan dari grup Cetak Ulang.');
        }

        $kendaraan = $pengujian->kendaraan;

        // Resolve kendaraan_id — may not be set directly on CETAK_ULANG pengujian,
        // so fall back to pendaftaran->kendaraan_id
        $kendaraanId = $pengujian->kendaraan_id
            ?? optional($pengujian->pendaftaran)->kendaraan_id;

        // Find last lulus pengujian for the same kendaraan (excluding this record).
        // Prefer records with data_pengujian_idx not null (already synced to external),
        // fall back to any lulus record ordered by created_at desc.
        $lastLulus = null;
        if ($kendaraanId) {
            $baseQuery = Pengujian::where('kendaraan_id', $kendaraanId)
                ->where('hasil_pengujian', 2)
                ->where('id', '!=', $pengujian->id)
                ->orderByDesc('created_at');

            $lastLulus = (clone $baseQuery)->whereNotNull('data_pengujian_idx')->first()
                ?? $baseQuery->first();
        }

        // Pre-fill fields from last lulus pengujian.
        // On first initialization (no pic_pra_uji in DB yet), save to DB so that the
        // verifikasi endpoint (which reads from DB) sees the correct persetujuan_penguji
        // and can call allPengujiApproved() correctly.
        if ($lastLulus) {
            // Capture DB state before any in-memory changes
            $isUninitialized = is_null($pengujian->getOriginal('pic_pra_uji'));

            $fieldsToCopy = [
                // Foto kendaraan
                'foto_depan', 'foto_belakang', 'foto_kiri', 'foto_kanan',
                // PIC penguji (diperlukan agar distinct_penguji & approval cards tampil)
                'pic_pra_uji', 'pic_uji_emisi', 'pic_uji_pit_lift',
                'pic_uji_lampu', 'pic_uji_rem', 'pic_uji_kuncup', 'pic_uji_speedo',
                // Persetujuan penguji (copy status approved dari pengujian terakhir)
                'persetujuan_penguji',
                // Hasil pengujian
                'hasil_pra_uji', 'keterangan_tidak_lulus_pra_uji',
                'emisi_bensin_co', 'emisi_bensin_hc', 'emisi_diesel',
                'hasil_uji_emisi', 'keterangan_tidak_lulus_uji_emisi',
                'hasil_uji_pit_lift', 'keterangan_tidak_lulus_uji_pit_lift',
                'kuat_pancar_kiri', 'kuat_pancar_kanan', 'simpang_kiri', 'simpang_kanan',
                'hasil_uji_lampu', 'keterangan_tidak_lulus_uji_lampu',
                'daya_rem_sumbu_1', 'daya_rem_sumbu_2', 'daya_rem_sumbu_3',
                'daya_rem_sumbu_4', 'daya_rem_sumbu_5', 'daya_rem_sumbu_6',
                'daya_rem_sumbu_parkir',
                'daya_rem_s1_l', 'daya_rem_s1_r', 'daya_rem_s2_l', 'daya_rem_s2_r',
                'daya_rem_s3_l', 'daya_rem_s3_r', 'daya_rem_s4_l', 'daya_rem_s4_r',
                'daya_rem_parkir_l', 'daya_rem_parkir_r',
                'selisih_daya_rem_sumbu_1', 'selisih_daya_rem_sumbu_2',
                'selisih_daya_rem_sumbu_3', 'selisih_daya_rem_sumbu_4',
                'selisih_daya_rem_sumbu_5', 'selisih_daya_rem_sumbu_6',
                'hasil_uji_rem', 'keterangan_tidak_lulus_uji_rem',
                'lebar_kuncup', 'hasil_uji_kuncup', 'keterangan_tidak_lulus_uji_kuncup',
                'kecepatan', 'hasil_uji_speedo', 'keterangan_tidak_lulus_uji_speedo',
            ];
            foreach ($fieldsToCopy as $field) {
                if (!is_null($lastLulus->$field)) {
                    $pengujian->$field = $lastLulus->$field;
                }
            }

            // Persist to DB on first initialization so verifikasi endpoint reads correct data.
            // Also covers the case where initializeApprovalStatus() was previously called
            // (saving pending status) — we overwrite with the approved status from lastLulus.
            if ($isUninitialized || (
                is_null($pengujian->getOriginal('persetujuan_penguji')) &&
                !is_null($lastLulus->persetujuan_penguji)
            )) {
                $pengujian->save();
                $pengujian->refresh();
            }
        }

        // Determine edit permissions (same logic as PengujianController)
        $user = auth()->user();
        $user->load('role');
        $is_editable = false;
        if ($user && isset($user->role)) {
            $allowed = ['vendor', 'verifikator', 'penguji'];
            $is_editable = in_array(strtolower($user->role->name), $allowed, true);
        }

        if (!empty($pengujian->pic_verifikator)) {
            $is_editable = false;
        }

        // Penguji approval cards
        $pengujiIds = $pengujian->distinct_penguji ?? [];
        if (is_array($pengujian->persetujuan_penguji)) {
            foreach ($pengujian->persetujuan_penguji as $data) {
                if (isset($data['user_id']) && !in_array($data['user_id'], $pengujiIds)) {
                    $pengujiIds[] = $data['user_id'];
                }
            }
        }

        $pengujiUsers = collect();
        if (count($pengujiIds) > 0) {
            $pengujiUsers = User::whereIn('id', $pengujiIds)->get();
            if (empty($pengujian->persetujuan_penguji)) {
                $pengujian->initializeApprovalStatus();
                $pengujian->refresh();
            } else {
                $changed = $pengujian->syncApprovalStatus();
                if ($changed) {
                    $pengujian->refresh();
                }
            }
        }

        $allPengujiApproved = $pengujian->allPengujiApproved();

        $is_enable_verification = false;
        if (
            is_null($pengujian->pic_verifikator) &&
            !is_null($pengujian->hasil_pra_uji) &&
            !is_null($pengujian->hasil_uji_emisi) &&
            !is_null($pengujian->hasil_uji_pit_lift) &&
            !is_null($pengujian->hasil_uji_lampu) &&
            !is_null($pengujian->hasil_uji_kuncup) &&
            !is_null($pengujian->hasil_uji_speedo) &&
            !is_null($pengujian->hasil_uji_rem) &&
            $allPengujiApproved
        ) {
            $is_enable_verification = true;
        }

        $ms_results = Constant::result();

        $isCetakUlang = true;
        $backUrl = route('listcetakulang');

        Log::info('CetakUlang Edit', [
            'pengujian_id'  => $pengujian->id,
            'kendaraan_id'  => $pengujian->kendaraan_id,
            'resolved_kendaraan_id' => $kendaraanId,
            'last_lulus_id' => $lastLulus?->id,
        ]);

        return view('pages.jenisLayanan.pengujian.pengujian', compact(
            'pengujian', 'kendaraan', 'is_editable', 'is_enable_verification',
            'ms_results', 'pengujiUsers', 'allPengujiApproved',
            'lastLulus', 'isCetakUlang', 'backUrl'
        ));
    }
}
