<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\JenisPengujian;
use App\Models\Constant;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Pengujian;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;

class PengujianController extends Controller
{
    //
    public function indexLivewire(Request $request)
    {
        // M3 (v2.1): list pengujian dirender sebagai shell Blade + island Livewire
        // (query/filter/paginate ditangani component PengujianList).
        return view('pages.jenisLayanan.pengujian.listLivewire');
    }

    public function index(Request $request)
    {
        $group = Constant::PENGUJIAN;
        $pageTitle = 'List Pengujian (Baru, Berkala, Numpang Masuk, Mutasi Masuk)';

        // Prepare date filter (default: today) and request filters
        $todayString = Carbon::today()->toDateString();
        $tanggalFilter = $request->query('tanggal', $todayString);
        $layanan = $request->query('layanan', 'all');
        $status = $request->query('status', 'all');
        $perPage = (int) $request->query('per_page', 25);
        if (!in_array($perPage, [25, 50, 100])) {
            $perPage = 25;
        }

        // Base query: pengujians for pendaftarans with tanggal_uji == filtered date and jenis_pengujian.group == $group
        $baseQuery = \App\Models\Pengujian::with(['pendaftaran', 'kendaraan', 'dataPengujian'])
            ->whereHas('pendaftaran', function ($q) use ($tanggalFilter, $layanan, $group) {
                $q->where('tanggal_uji', $tanggalFilter)
                    ->whereHas('jenisPengujian', function ($q2) use ($group) {
                        $q2->where('group', $group);
                    });

                // apply layanan filter (jenis_pengujian id) on pendaftaran if provided
                if ($layanan !== 'all' && !empty($layanan)) {
                    // assume pendaftarans table has jenis_pengujian_id
                    $q->where('jenis_pengujian_id', $layanan);
                }
            });

        // Apply search filter (nama pemilik, nomor kendaraan, nomor uji)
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

        // Counts (for header) based on the base query (before applying status filter)
        $total = (clone $baseQuery)->count();
        $lulus = (clone $baseQuery)->where('hasil_pengujian', 2)->count();
        $tidakLulus = (clone $baseQuery)->where('hasil_pengujian', 1)->count();

        // Apply status filter to the query used for pagination/result list
        if ($status !== 'all') {
            if ($status === 'belum') {
                // Belum Uji: hasil_pengujian null AND no PIC assigned yet
                $baseQuery->whereNull('hasil_pengujian')
                    ->whereNull('pic_pra_uji')
                    ->whereNull('pic_uji_emisi')
                    ->whereNull('pic_uji_pit_lift')
                    ->whereNull('pic_uji_lampu')
                    ->whereNull('pic_uji_rem')
                    ->whereNull('pic_uji_kuncup')
                    ->whereNull('pic_uji_speedo');
            } elseif ((string) $status === '3') {
                // Berlangsung: hasil_pengujian null AND at least one PIC assigned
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
                // Menunggu Persetujuan: has hasil_pengujian but pic_verifikator is null (not yet verified)
                $baseQuery->whereNotNull('hasil_pengujian')
                    ->whereNull('pic_verifikator');
            } else {
                $baseQuery->where('hasil_pengujian', (int) $status);
            }
        }

        // Order and paginate
        $pengujians = $baseQuery->orderBy('created_at', 'asc')->paginate($perPage);

        // load jenis pengujian options limited to the selected group
        $jenisPengujians = JenisPengujian::where('group', $group)->get();

        return view('pages.jenisLayanan.pengujian.listPengujian', compact('pengujians', 'total', 'lulus', 'tidakLulus', 'jenisPengujians', 'group', 'pageTitle', 'tanggalFilter'));
    }

    /**
     * Show the form for editing the specified Pengujian.
     * Vehicle data must be readonly.
     */
    public function edit(\App\Models\Pengujian $pengujian)
    {
        // load related kendaraan and pendaftaran (and nested relations)
        $pengujian->load(['kendaraan', 'pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan']);

        // Prepare variables expected by the pengujian form view
        $kendaraan = $pengujian->kendaraan;

        // determine if current user can edit (roles: superadmin, verifikator, penguji)
        $user = auth()->user();
        $user->load('role'); // Eager load role relation
        $is_editable = false;
        if ($user && isset($user->role)) {
            $allowed = ['vendor', 'verifikator', 'penguji'];
            $is_editable = in_array(strtolower($user->role->name), $allowed, true);
        }

        // Jika sudah diverifikasi, tidak boleh edit
        if (!empty($pengujian->pic_verifikator)) {
            $is_editable = false;
        }

        // Get distinct penguji for approval cards (from PIC fields + persetujuan_penguji array)
        $pengujiIds = $pengujian->distinct_penguji;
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

            // Initialize approval if not yet initialized
            if (empty($pengujian->persetujuan_penguji)) {
                $pengujian->initializeApprovalStatus();
                $pengujian->refresh();
            } else {
                // Sync approval status to add any new penguji
                $changed = $pengujian->syncApprovalStatus();
                if ($changed) {
                    $pengujian->refresh();
                }
            }
        }

        $allPengujiApproved = $pengujian->allPengujiApproved();

        // Debug logging
        Log::info('Pengujian Edit Debug', [
            'pengujian_id' => $pengujian->id,
            'penguji_ids' => $pengujiIds,
            'penguji_users_count' => $pengujiUsers->count(),
            'persetujuan_penguji' => $pengujian->persetujuan_penguji,
            'all_approved' => $allPengujiApproved
        ]);

        // determine if verification can be enabled
        // Now requires all penguji to approve first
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

        $backUrl = $this->resolveBackUrl($pengujian);

        return view('pages.jenisLayanan.pengujian.pengujian', compact('pengujian', 'kendaraan', 'is_editable', 'is_enable_verification', 'ms_results', 'pengujiUsers', 'allPengujiApproved', 'backUrl'));
    }

    /**
     * Resolve the "Kembali" link from the pengujian's jenis pengujian group, so
     * CETAK_ULANG/REKOM records opened via /pengujian/{id} go back to their own list.
     */
    private function resolveBackUrl(\App\Models\Pengujian $pengujian, ?Request $request = null): string
    {
        $group = optional(optional($pengujian->pendaftaran)->jenisPengujian)->group;

        return match ($group) {
            Constant::CETAK_ULANG => route('listcetakulang'),
            Constant::REKOM => route('listrekom'),
            default => route('listpengujian', $request ? [
                'group' => $request->query('group', Constant::PENGUJIAN),
                'layanan' => $request->query('layanan', 'all'),
                'status' => $request->query('status', 'all'),
            ] : []),
        };
    }

    /**
     * Preview Hasil Uji — partial modal (25 Des 2026): hasil akhir + hasil
     * sub-uji + angka penting + alasan tidak lulus. Dipanggil AJAX dari
     * halaman Riwayat Uji per kendaraan; TIDAK merute ke halaman pengujian.
     */
    public function previewHasil($pengujian)
    {
        $p = DB::table('pengujians')
            ->leftJoin('pendaftarans', 'pengujians.pendaftaran_id', '=', 'pendaftarans.id')
            ->leftJoin('jenis_pengujians', 'pendaftarans.jenis_pengujian_id', '=', 'jenis_pengujians.id')
            ->leftJoin('users as verifikator', 'pengujians.pic_verifikator', '=', 'verifikator.id')
            ->leftJoin('kendaraans', 'pengujians.kendaraan_id', '=', 'kendaraans.id')
            ->where('pengujians.id', $pengujian)
            ->select(
                'pengujians.*',
                'pendaftarans.tanggal_uji',
                'jenis_pengujians.name as jenis_layanan',
                'verifikator.nama_lengkap as nama_verifikator',
                'kendaraans.nomor_uji',
                'kendaraans.nomor_kendaraan'
            )
            ->first();

        abort_if(!$p, 404, 'Pengujian tidak ditemukan.');

        // Foto kendaraan pada record ini (hanya file yang benar-benar ada)
        $labels = ['foto_depan' => 'Depan', 'foto_belakang' => 'Belakang', 'foto_kanan' => 'Kanan', 'foto_kiri' => 'Kiri'];
        $fotoUrls = [];
        foreach ($labels as $field => $label) {
            $stored = $p->$field ?? null;
            if (empty($stored) || !file_exists(public_path($stored))) {
                continue;
            }
            $rel = ltrim(str_replace(public_path(), '', public_path($stored)), '/\\');
            $fotoUrls[] = ['label' => $label, 'url' => asset($rel)];
        }

        return view('pages.pengujian.previewHasil', ['p' => $p, 'fotoUrls' => $fotoUrls]);
    }

    /**
     * Show the specified Pengujian in read-only mode.
     */
    public function show(\App\Models\Pengujian $pengujian)
    {
        // load related kendaraan and pendaftaran (and nested relations)
        $pengujian->load(['kendaraan', 'pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan']);

        $kendaraan = $pengujian->kendaraan;

        // Force read-only: no one can edit from this view.
        $is_editable = false;
        $is_enable_verification = false;

        // Get distinct penguji for approval cards (from PIC fields + persetujuan_penguji array)
        $pengujiIds = $pengujian->distinct_penguji;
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

            // Initialize approval if not yet initialized
            if (empty($pengujian->persetujuan_penguji)) {
                $pengujian->initializeApprovalStatus();
                $pengujian->refresh();
            } else {
                // Sync approval status to add any new penguji
                $changed = $pengujian->syncApprovalStatus();
                if ($changed) {
                    $pengujian->refresh();
                }
            }
        }

        $allPengujiApproved = $pengujian->allPengujiApproved();

        $ms_results = Constant::result();

        $backUrl = $this->resolveBackUrl($pengujian);

        return view('pages.jenisLayanan.pengujian.pengujian', compact('pengujian', 'kendaraan', 'is_editable', 'is_enable_verification', 'ms_results', 'pengujiUsers', 'allPengujiApproved', 'backUrl'));
    }

    public function store_foto_kendaraan(Request $request, $id)
    {
        // Validate incoming files (allow jpeg, png, webp)
        $rules = [
            'foto_depan' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'foto_belakang' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'foto_kiri' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
            'foto_kanan' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ];

        $validated = $request->validate($rules);

        // Guard against silent PHP-level rejection (post_max_size / upload_max_filesize):
        // when PHP drops an oversized POST, hasFile() is false everywhere and the old code
        // returned a FALSE "success" with zero photos stored. UAT fix 2026-12-15.
        $contentLength = (int)($request->server('CONTENT_LENGTH') ?: 0);
        $anyFile = $request->hasFile('foto_depan') || $request->hasFile('foto_belakang')
            || $request->hasFile('foto_kiri') || $request->hasFile('foto_kanan');
        if (!$anyFile && $contentLength > 2048) {
            \Log::warning('Foto upload: POST content diterima tanpa file (kemungkinan ditolak PHP)', [
                'content_length' => $contentLength,
                'pengujian_id' => $id,
            ]);
            return response()->json([
                'message' => 'File tidak diterima server (ukuran melebihi batas PHP: post_max_size/upload_max_filesize). Hubungi admin atau coba foto lebih kecil.',
            ], 413);
        }

        $uploadPath = "pengujian_photos/{$id}";
        $stored = [];

        // Kebijakan owner 18 Des 2026: foto upload WAJIB dikompres + resize (sisi terpanjang
        // <= 300px, ImageCompressor) sebelum disimpan. HEIC/HEIF tidak bisa di-encode ulang
        // oleh GD di server -> simpan file asli + catat di log.
        foreach (['foto_depan', 'foto_belakang', 'foto_kiri', 'foto_kanan'] as $field) {
            if ($request->hasFile($field)) {
                $file = $request->file($field);
                $origSize = $file->getSize();
                $tmp = $file->getRealPath();
                $norm = \App\Support\ImageCompressor::normalizeForUpload($tmp, $file->getMimeType());

                if ($norm !== null) {
                    $ext = $norm['ext'];
                    $contents = $norm['contents'];
                } else {
                    $ext = strtolower($file->getClientOriginalExtension()) ?: 'bin';
                    $contents = (string) file_get_contents($tmp);
                    \Log::info('Foto upload: format tidak bisa dikompres GD, simpan apa adanya', [
                        'field' => $field,
                        'mime' => $file->getMimeType(),
                        'pengujian_id' => $id,
                    ]);
                }

                $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '-' . time() . '.' . $ext;
                \Storage::disk('public')->put($uploadPath . '/' . $filename, $contents);
                $stored[$field] = 'storage/' . $uploadPath . '/' . $filename;

                \Log::info('Foto upload tersimpan', [
                    'field' => $field,
                    'pengujian_id' => $id,
                    'orig_bytes' => $origSize,
                    'saved_bytes' => strlen($contents),
                    'resized' => $norm['resized'] ?? false,
                ]);
            }
        }

        // Persist stored paths into the pengujians table inside a DB transaction
        try {
            \DB::beginTransaction();

            $pengujian = \App\Models\Pengujian::find($id);
            if (!$pengujian) {
                // rollback and return error if not found
                \DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            // Map and set paths only for fields present in $stored
            $foto_depan = $stored['foto_depan'] ?? $pengujian->foto_depan;
            $foto_belakang = $stored['foto_belakang'] ?? $pengujian->foto_belakang;
            $foto_kiri = $stored['foto_kiri'] ?? $pengujian->foto_kiri;
            $foto_kanan = $stored['foto_kanan'] ?? $pengujian->foto_kanan;

            $pengujian->foto_depan = $foto_depan;
            $pengujian->foto_belakang = $foto_belakang;
            $pengujian->foto_kanan = $foto_kanan;
            $pengujian->foto_kiri = $foto_kiri;
            $pengujian->save();

            \DB::commit();

            return response()->json(['message' => 'Foto berhasil diupload dan disimpan', 'files' => $stored], 200);
        } catch (\Throwable $e) {
            // log the exception detail and rollback
            \DB::rollBack();
            \Log::error('Gagal menyimpan foto pengujian: ' . $e->getMessage(), [
                'exception' => $e,
                'pengujian_id' => $id,
                'stored_files' => $stored,
            ]);

            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan foto'], 500);
        }
    }

    public function store_pra_uji(Request $request, $id)
    {
        // Validate incoming pra uji data
        $rules = [
            'hasil_pra_uji' => 'required|string',
            'keterangan_tidak_lulus_pra_uji' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            // Update fields as requested
            $data->hasil_pra_uji = $request->input('hasil_pra_uji');
            $data->keterangan_tidak_lulus_pra_uji = $request->input('keterangan_tidak_lulus_pra_uji');
            $data->pic_pra_uji = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data pra uji berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan pra uji: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan pra uji'], 500);
        }
    }

    public function store_uji_emisi(Request $request, $id)
    {
        $rules = [
            'emisi_bensin_co' => 'nullable|string',
            'emisi_bensin_hc' => 'nullable|string',
            'emisi_diesel' => 'nullable|string',
            'hasil_uji_emisi' => 'required|string',
            'keterangan_tidak_lulus_uji_emisi' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            // Update fields
            $data->emisi_bensin_co = $request->input('emisi_bensin_co');
            $data->emisi_bensin_hc = $request->input('emisi_bensin_hc');
            $data->emisi_diesel = $request->input('emisi_diesel');
            $data->hasil_uji_emisi = $request->input('hasil_uji_emisi');
            $data->keterangan_tidak_lulus_uji_emisi = $request->input('keterangan_tidak_lulus_uji_emisi');
            $data->pic_uji_emisi = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji emisi berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji emisi: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji emisi'], 500);
        }
    }

    public function store_uji_pit_lift(Request $request, $id)
    {
        $rules = [
            'hasil_uji_pit_lift' => 'required|string',
            'keterangan_tidak_lulus_uji_pit_lift' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            // Update fields
            $data->hasil_uji_pit_lift = $request->input('hasil_uji_pit_lift');
            $data->keterangan_tidak_lulus_uji_pit_lift = $request->input('keterangan_tidak_lulus_uji_pit_lift');
            $data->pic_uji_pit_lift = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji pit lift berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji pit lift: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji pit lift'], 500);
        }
    }

    public function store_uji_lampu_utama(Request $request, $id)
    {

        $rules = [
            'kuat_pancar_kiri' => 'nullable|string',
            'kuat_pancar_kanan' => 'nullable|string',
            'simpang_kiri' => 'nullable|string',
            'simpang_kanan' => 'nullable|string',
            'hasil_uji_lampu' => 'required|string',
            'keterangan_tidak_lulus_uji_lampu' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            // Update fields
            $data->kuat_pancar_kiri = $request->input('kuat_pancar_kiri');
            $data->kuat_pancar_kanan = $request->input('kuat_pancar_kanan');
            $data->simpang_kiri = $request->input('simpang_kiri');
            $data->simpang_kanan = $request->input('simpang_kanan');
            $data->hasil_uji_lampu = $request->input('hasil_uji_lampu');
            $data->keterangan_tidak_lulus_uji_lampu = $request->input('keterangan_tidak_lulus_uji_lampu');
            $data->pic_uji_lampu = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji lampu utama berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji lampu utama: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji lampu utama'], 500);
        }
    }

    public function store_uji_rem(Request $request, $id)
    {
        $rules = [
            'daya_rem_sumbu_1' => 'nullable|string',
            'daya_rem_sumbu_2' => 'nullable|string',
            'daya_rem_sumbu_3' => 'nullable|string',
            'daya_rem_sumbu_4' => 'nullable|string',
            'daya_rem_sumbu_5' => 'nullable|string',
            'daya_rem_sumbu_parkir' => 'nullable|string',
            // Kolom baru: Daya rem Left & Right
            'daya_rem_s1_l' => 'nullable|string',
            'daya_rem_s1_r' => 'nullable|string',
            'daya_rem_s2_l' => 'nullable|string',
            'daya_rem_s2_r' => 'nullable|string',
            'daya_rem_s3_l' => 'nullable|string',
            'daya_rem_s3_r' => 'nullable|string',
            'daya_rem_s4_l' => 'nullable|string',
            'daya_rem_s4_r' => 'nullable|string',
            'daya_rem_parkir_l' => 'nullable|string',
            'daya_rem_parkir_r' => 'nullable|string',
            'selisih_daya_rem_sumbu_1' => 'nullable|string',
            'selisih_daya_rem_sumbu_2' => 'nullable|string',
            'selisih_daya_rem_sumbu_3' => 'nullable|string',
            'selisih_daya_rem_sumbu_4' => 'nullable|string',
            'selisih_daya_rem_sumbu_5' => 'nullable|string',
            'selisih_daya_rem_sumbu_parkir' => 'nullable|string',
            'hasil_uji_rem' => 'required|string',
            'keterangan_tidak_lulus_uji_rem' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            // Update fields - kolom lama
            $data->daya_rem_sumbu_1 = $request->input('daya_rem_sumbu_1');
            $data->daya_rem_sumbu_2 = $request->input('daya_rem_sumbu_2');
            $data->daya_rem_sumbu_3 = $request->input('daya_rem_sumbu_3');
            $data->daya_rem_sumbu_4 = $request->input('daya_rem_sumbu_4');
            $data->daya_rem_sumbu_5 = $request->input('daya_rem_sumbu_5');
            $data->daya_rem_sumbu_parkir = $request->input('daya_rem_sumbu_parkir');

            // Update fields - kolom baru: Daya rem Left & Right
            $data->daya_rem_s1_l = $request->input('daya_rem_s1_l');
            $data->daya_rem_s1_r = $request->input('daya_rem_s1_r');
            $data->daya_rem_s2_l = $request->input('daya_rem_s2_l');
            $data->daya_rem_s2_r = $request->input('daya_rem_s2_r');
            $data->daya_rem_s3_l = $request->input('daya_rem_s3_l');
            $data->daya_rem_s3_r = $request->input('daya_rem_s3_r');
            $data->daya_rem_s4_l = $request->input('daya_rem_s4_l');
            $data->daya_rem_s4_r = $request->input('daya_rem_s4_r');
            $data->daya_rem_parkir_l = $request->input('daya_rem_parkir_l');
            $data->daya_rem_parkir_r = $request->input('daya_rem_parkir_r');

            $data->selisih_daya_rem_sumbu_1 = $request->input('selisih_daya_rem_sumbu_1');
            $data->selisih_daya_rem_sumbu_2 = $request->input('selisih_daya_rem_sumbu_2');
            $data->selisih_daya_rem_sumbu_3 = $request->input('selisih_daya_rem_sumbu_3');
            $data->selisih_daya_rem_sumbu_4 = $request->input('selisih_daya_rem_sumbu_4');
            $data->selisih_daya_rem_sumbu_5 = $request->input('selisih_daya_rem_sumbu_5');
            $data->selisih_daya_rem_sumbu_parkir = $request->input('selisih_daya_rem_sumbu_parkir');

            $data->hasil_uji_rem = $request->input('hasil_uji_rem');
            $data->keterangan_tidak_lulus_uji_rem = $request->input('keterangan_tidak_lulus_uji_rem');
            $data->pic_uji_rem = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji rem berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji rem: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji rem'], 500);
        }
    }

    public function store_uji_kincup_roda(Request $request, $id)
    {
        $rules = [
            'lebar_kuncup' => 'nullable|string',
            'hasil_uji_kuncup' => 'required|string',
            'keterangan_tidak_lulus_uji_kuncup' => 'nullable|string',
        ];

        $validated = $request->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            $data->lebar_kuncup = $request->input('lebar_kuncup');
            $data->hasil_uji_kuncup = $request->input('hasil_uji_kuncup');
            $data->keterangan_tidak_lulus_uji_kuncup = $request->input('keterangan_tidak_lulus_uji_kuncup');
            $data->pic_uji_kuncup = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji kincup berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji kincup: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji kincup'], 500);
        }
    }

    public function store_uji_speedo(Request $readonly, $id)
    {

        // Validate incoming speedo data
        $rules = [
            'kecepatan' => 'nullable|string',
            'hasil_uji_speedo' => 'required|string',
            'keterangan_tidak_lulus_uji_speedo' => 'nullable|string',
        ];

        $validated = $readonly->validate($rules);

        try {
            DB::beginTransaction();

            $data = \App\Models\Pengujian::find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            $user_id = auth()->id();

            $data->kecepatan = $readonly->input('kecepatan');
            $data->hasil_uji_speedo = $readonly->input('hasil_uji_speedo');
            $data->keterangan_tidak_lulus_uji_speedo = $readonly->input('keterangan_tidak_lulus_uji_speedo');
            $data->pic_uji_speedo = $user_id;

            $data->save();

            DB::commit();

            return response()->json(['message' => 'Data uji speedo berhasil disimpan', 'data' => $data], 200);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal menyimpan uji speedo: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            return response()->json(['message' => 'Terjadi kesalahan saat menyimpan uji speedo'], 500);
        }
    }

    public function verifikasi(Request $request, $id)
    {
        try {
            DB::beginTransaction();

            // Load with exact same eager loading as sync method
            $data = \App\Models\Pengujian::with(['kendaraan', 'pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan'])->find($id);
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian tidak ditemukan'], 404);
            }

            // Validasi: Cek apakah semua penguji sudah approve
            if (!$data->allPengujiApproved()) {
                DB::rollBack();
                return response()->json([
                    'message' => 'Verifikasi tidak dapat dilakukan. Semua penguji harus menyetujui terlebih dahulu.'
                ], 400);
            }

            $user_id = auth()->id();
            $data->pic_verifikator = $user_id;

            // Check if all test results are LULUS (value = 2)
            if (
                $data->hasil_uji_speedo == 2
                && $data->hasil_uji_kuncup == 2
                && $data->hasil_uji_rem == 2
                && $data->hasil_uji_lampu == 2
                && $data->hasil_uji_emisi == 2
                && $data->hasil_pra_uji == 2
                && $data->hasil_uji_pit_lift == 2
            ) {
                $data->hasil_pengujian = 2; // LULUS

                // Update tanggal_mati_uji for pendaftaran and kendaraan (6 months from test date)
                $pendaftaran = \App\Models\Pendaftaran::find($data->pendaftaran_id);
                $kendaraan = \App\Models\Kendaraan::find($data->kendaraan_id);

                if (!$pendaftaran) {
                    \Log::error('Pendaftaran not found', ['pendaftaran_id' => $data->pendaftaran_id]);
                    throw new \Exception('Data pendaftaran tidak ditemukan');
                }

                if (!$kendaraan) {
                    \Log::error('Kendaraan not found', ['kendaraan_id' => $data->kendaraan_id]);
                    throw new \Exception('Data kendaraan tidak ditemukan');
                }

                $tanggal_mati_uji = date("Y-m-d", strtotime("+6 months", strtotime($data->tanggal_uji ?? date('Y-m-d'))));
                $pendaftaran->tanggal_mati_uji = $tanggal_mati_uji;
                $kendaraan->tanggal_mati_uji = $tanggal_mati_uji;
                $pendaftaran->save();
                $kendaraan->save();

                // Handle external data submission if needed
                $user = \App\Models\User::find($user_id);

                if (!$user) {
                    \Log::error('User not found for verification', ['user_id' => $user_id]);
                    throw new \Exception('User tidak ditemukan');
                }

                // Log untuk debugging
                \Log::info('Verifikasi LULUS - Starting external data sync', [
                    'pengujian_id' => $data->id,
                    'user_id' => $user_id,
                    'user_penguji_id' => $user->penguji_id ?? 'null',
                    'data_pengujian_idx' => $data->data_pengujian_idx ?? 'null',
                    'DataPengujian_exists' => class_exists('DataPengujian'),
                    'FotoMentah_exists' => class_exists('FotoMentah'),
                    'App_Models_DataPengujian_exists' => class_exists('\App\Models\DataPengujian'),
                    'App_Models_FotoMentah_exists' => class_exists('\App\Models\FotoMentah')
                ]);

                if (isset($data->data_pengujian_idx) && !empty($data->data_pengujian_idx)) {
                    \Log::info('Updating existing DataPengujian record', [
                        'data_pengujian_idx' => $data->data_pengujian_idx
                    ]);

                    if (class_exists('\App\Models\DataPengujian')) {
                        try {
                            // Prepare data dengan relasi yang diperlukan
                            $data->kendaraans = $data->kendaraan;
                            $data->pendaftarans = $data->pendaftaran;

                            \Log::info('Calling DataPengujian::put', [
                                'data_id' => $data->id,
                                'idx' => $data->data_pengujian_idx,
                                'penguji_id' => $user->penguji_id ?? null,
                                'has_kendaraans' => isset($data->kendaraans),
                                'has_pendaftarans' => isset($data->pendaftarans)
                            ]);

                            \App\Models\DataPengujian::put($data, $data->data_pengujian_idx, $user->penguji_id ?? null);
                            \Log::info('DataPengujian::put completed successfully');
                        } catch (\Exception $e) {
                            \Log::error('Error in DataPengujian::put', [
                                'error' => $e->getMessage(),
                                'trace' => $e->getTraceAsString()
                            ]);
                            // Re-throw agar transaksi rollback
                            throw new \Exception('Gagal update data ke DataPengujian: ' . $e->getMessage());
                        }
                    } else {
                        \Log::warning('DataPengujian class not found for put operation');
                    }

                    // fotomentah (BLOB utk BLUE) diisi oleh SyncFotoMentahJob setelah commit —
                    // Opsi A (18 Des 2026). Panggilan inline dihapus karena SELECT nouji tanpa
                    // index memakan 45-82 detik di dalam request verifikasi.
                } else {
                    \Log::info('Creating new DataPengujian record (data_pengujian_idx is empty)');

                    // Order fix (UAT migration 2026-12-15): set legacy aliases BEFORE
                    // FotoMentah::store, which reads $data->kendaraans->nomor_uji.
                    $data->kendaraans = $data->kendaraan;
                    $data->pendaftarans = $data->pendaftaran;

                    // Create new external data entries
                    // fotomentah diisi background oleh SyncFotoMentahJob setelah commit —
                    // Opsi A (18 Des 2026), lihat catatan di cabang put() di atas.

                    // Prepare data untuk DataPengujian model (it expects kendaraans and pendaftarans properties)
                    $data->kendaraans = $data->kendaraan;
                    $data->pendaftarans = $data->pendaftaran;

                    if (class_exists('\App\Models\DataPengujian')) {
                        try {
                            \Log::info('Calling DataPengujian::store', [
                                'data_id' => $data->id,
                                'penguji_id' => $user->penguji_id ?? null,
                                'has_kendaraans' => isset($data->kendaraans),
                                'has_pendaftarans' => isset($data->pendaftarans),
                                'kendaraan_id' => $data->kendaraan_id,
                                'kendaraans_data' => $data->kendaraans ? [
                                    'id' => $data->kendaraans->id ?? 'null',
                                    'nomor_uji' => $data->kendaraans->nomor_uji ?? 'null',
                                    'nama_pemilik' => $data->kendaraans->nama_pemilik ?? 'null'
                                ] : 'null',
                                'pendaftarans_data' => $data->pendaftarans ? [
                                    'id' => $data->pendaftarans->id ?? 'null',
                                    'jenis_pengujian_id' => $data->pendaftarans->jenis_pengujian_id ?? 'null',
                                    'tanggal_uji' => $data->pendaftarans->tanggal_uji ?? 'null'
                                ] : 'null',
                                'kendaraan_get_one_method_exists' => method_exists(\App\Models\Kendaraan::class, 'get_one')
                            ]);

                            $response = \App\Models\DataPengujian::store($data, $user->penguji_id ?? null);

                            // Update pengujian with the new data_pengujian_idx using a fresh model instance
                            $pengujian_update = \App\Models\Pengujian::find($data->id);
                            $pengujian_update->data_pengujian_idx = $response;
                            $pengujian_update->save();

                            \Log::info('DataPengujian::store completed successfully', [
                                'new_data_pengujian_idx' => $response
                            ]);
                        } catch (\Exception $e) {
                            \Log::error('Error in DataPengujian::store', [
                                'error_message' => $e->getMessage(),
                                'error_file' => $e->getFile(),
                                'error_line' => $e->getLine()
                                // Removed 'trace' to avoid logging binary data
                            ]);
                            // Re-throw dengan message yang clean tanpa binary data
                            throw new \Exception('Gagal menyimpan data ke DataPengujian. Periksa log untuk detail.');
                        }
                    } else {
                        \Log::warning('DataPengujian class not found for store operation');
                    }
                }
            } else {
                // Set as TIDAK LULUS and generate BAP number
                $data->hasil_pengujian = 1; // TIDAK LULUS

                // Generate BAP number using model helper
                if (method_exists(\App\Models\Pengujian::class, 'generate_no_bap_tidak_lulus')) {
                    $data->nomor_bap_tidak_lulus = \App\Models\Pengujian::generate_no_bap_tidak_lulus();
                } else {
                    // fallback to previous simplified format
                    $data->nomor_bap_tidak_lulus = 'BAP-' . date('Y') . '-' . str_pad($id, 6, '0', STR_PAD_LEFT);
                }

                // Collect all keterangan fields and flatten arrays
                $keterangans = [];

                // Helper function to add keterangan (handle both string and array)
                $addKeterangan = function ($value) use (&$keterangans) {
                    if (empty($value)) {
                        return;
                    }

                    // If it's already a JSON string, decode it
                    if (is_string($value) && substr($value, 0, 1) === '[') {
                        $decoded = json_decode($value, true);
                        if (is_array($decoded)) {
                            foreach ($decoded as $item) {
                                if (!empty(trim($item))) {
                                    $keterangans[] = trim($item);
                                }
                            }
                            return;
                        }
                    }

                    // If it's an array, flatten it
                    if (is_array($value)) {
                        foreach ($value as $item) {
                            if (!empty(trim($item))) {
                                $keterangans[] = trim($item);
                            }
                        }
                    } else {
                        // Plain string
                        $keterangans[] = trim($value);
                    }
                };

                $addKeterangan($data->keterangan_tidak_lulus_pra_uji);
                $addKeterangan($data->keterangan_tidak_lulus_uji_emisi);
                $addKeterangan($data->keterangan_tidak_lulus_uji_pit_lift);
                $addKeterangan($data->keterangan_tidak_lulus_uji_lampu);
                $addKeterangan($data->keterangan_tidak_lulus_uji_rem);
                $addKeterangan($data->keterangan_tidak_lulus_uji_kuncup);
                $addKeterangan($data->keterangan_tidak_lulus_uji_speedo);

                $data->keterangan_tidak_lulus = implode(", ", $keterangans);
            }

            // Save final pengujian data without relations using fresh model instance
            $final_pengujian = \App\Models\Pengujian::find($data->id);

            if (!$final_pengujian) {
                throw new \Exception('Pengujian data tidak ditemukan untuk update final');
            }

            $final_pengujian->pic_verifikator = $user_id;
            $final_pengujian->hasil_pengujian = $data->hasil_pengujian;
            $final_pengujian->nomor_bap_tidak_lulus = $data->nomor_bap_tidak_lulus ?? null;
            $final_pengujian->keterangan_tidak_lulus = $data->keterangan_tidak_lulus ?? null;
            $final_pengujian->save();

            DB::commit();

            // Opsi A (18 Des 2026): pengisian fotomentah (BLOB utk BLUE) lewat background,
            // bukan di dalam request. Hanya utk hasil LULUS (sama seperti perilaku lama).
            if ($data->hasil_pengujian == 2) {
                try {
                    \App\Jobs\SyncFotoMentahJob::dispatch($data->id)->onQueue('syncfoto');
                } catch (\Throwable $e) {
                    \Log::warning('Gagal dispatch SyncFotoMentahJob: ' . $e->getMessage());
                }
            }

            $message = $data->hasil_pengujian == 2
                ? 'Verifikasi berhasil - Pengujian LULUS'
                : 'Verifikasi berhasil - Pengujian TIDAK LULUS';

            // Return hanya data primitif tanpa relasi atau blob
            return response()->json([
                'message' => $message,
                'data' => [
                    'id' => (string) $data->id,
                    'hasil_pengujian' => (int) $data->hasil_pengujian,
                    'pic_verifikator' => (string) $user_id,
                    'nomor_bap_tidak_lulus' => $data->nomor_bap_tidak_lulus ? (string) $data->nomor_bap_tidak_lulus : null,
                    'keterangan_tidak_lulus' => $data->keterangan_tidak_lulus ? (string) $data->keterangan_tidak_lulus : null,
                    'data_pengujian_idx' => $final_pengujian->data_pengujian_idx ? (string) $final_pengujian->data_pengujian_idx : null
                ]
            ], 200, [], JSON_UNESCAPED_UNICODE);
        } catch (\Throwable $e) {
            DB::rollBack();
            \Log::error('Gagal melakukan verifikasi: ' . $e->getMessage(), [
                'exception' => $e,
                'pengujian_id' => $id,
                'file' => $e->getFile(),
                'line' => $e->getLine(),
                'trace' => $e->getTraceAsString()
            ]);

            // Return more detailed error in development mode
            if (config('app.debug')) {
                return response()->json([
                    'message' => 'Terjadi kesalahan saat melakukan verifikasi',
                    'error' => $e->getMessage(),
                    'file' => $e->getFile(),
                    'line' => $e->getLine()
                ], 500);
            }

            return response()->json(['message' => 'Terjadi kesalahan saat melakukan verifikasi'], 500);
        }
    }

    public function export_bap(Request $request, $id)
    {
        // Find pengujian
        $data = Pengujian::where(['id' => $id])->first();
        if (!$data) {
            abort(404, 'Pengujian tidak ditemukan');
        }

        // Eager load kendaraan relation and provide aliases expected by the view
        $data->load('kendaraan');
        // The blade expects $data->kendaraans (legacy naming) — set it from the relation
        $data->kendaraans = $data->kendaraan ?? null;

        // Try to fetch spesifikasi_kendaraan from table if model not present
        $spesifikasi_kendaraan = DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $data->kendaraan_id)->first();

        // Build pic_verifikators object expected by view (legacy naming)
        $data->pic_verifikators = null;
        if (!empty($data->pic_verifikator)) {
            $verifUser = \App\Models\User::find($data->pic_verifikator);
            $penguji_id = $verifUser->penguji_id ?? null;
            $obj = new \stdClass();
            $obj->penguji_id = $penguji_id;
            $data->pic_verifikators = $obj;
        }

        // Helper maps used in older code; gracefully handle missing helper models
        $ms_jenis_kendaraan = [];
        if (class_exists('App\\Models\\JenisKendaraan') && method_exists('App\\Models\\JenisKendaraan', 'get_key_value')) {
            $ms_jenis_kendaraan = \App\Models\JenisKendaraan::get_key_value();
        }

        $ms_penguji = [];
        if (class_exists('App\\Models\\Penguji') && method_exists('App\\Models\\Penguji', 'get_key_value')) {
            $ms_penguji = \App\Models\Penguji::get_key_value();
        }

        $ms_jenis_bahan_bakar = [];
        if (class_exists('App\\Models\\JenisBahanBakar') && method_exists('App\\Models\\JenisBahanBakar', 'get_key_value')) {
            $ms_jenis_bahan_bakar = \App\Models\JenisBahanBakar::get_key_value();
        }

        $ms_user = User::where(['id' => $data->pic_verifikator])->first();
        // NULL-safe fix (UAT migration 2026-12-15): unverified pengujian has no
        // pic_verifikator; previously crashed export_bap with a 500.
        $ms_penguji = DB::select('SELECT * FROM penguji WHERE idx = ' . (int)($ms_user->penguji_id ?? 0) . ' limit 1');

        try {
            $date = Carbon::parse($data->created_at)->locale('id');
        } catch (\Throwable $e) {
            $date = Carbon::now()->locale('id');
        }

        $date->settings(['formatFunction' => 'translatedFormat']);
        $hari = $date->format('l');
        $tanggal = $date->format('j');
        $bulan = $date->format('F');
        $tahun = $date->format('Y');

        // Process keterangan dari setiap jenis uji yang disimpan sebagai JSON array
        $keterangans = [];

        // Array kolom keterangan untuk setiap jenis uji
        $keteranganColumns = [
            'keterangan_tidak_lulus_pra_uji',
            'keterangan_tidak_lulus_uji_emisi',
            'keterangan_tidak_lulus_uji_pit_lift',
            'keterangan_tidak_lulus_uji_lampu',
            'keterangan_tidak_lulus_uji_rem',
            'keterangan_tidak_lulus_uji_kuncup',
            'keterangan_tidak_lulus_uji_speedo'
        ];

        foreach ($keteranganColumns as $column) {
            $value = $data->$column ?? null;

            if (empty($value)) {
                continue;
            }

            // Cek apakah value adalah JSON string
            if (is_string($value)) {
                $decoded = json_decode($value, true);

                // Jika berhasil decode sebagai array
                if (is_array($decoded)) {
                    // Gabungkan semua item dalam 1 kolom menjadi 1 line dengan koma
                    $items = array_filter(array_map('trim', $decoded));
                    if (!empty($items)) {
                        $keterangans[] = implode(', ', $items);
                    }
                } else {
                    // Bukan JSON, simpan sebagai string biasa
                    $value = trim($value);
                    if (!empty($value)) {
                        $keterangans[] = $value;
                    }
                }
            } elseif (is_array($value)) {
                // Sudah berbentuk array - gabungkan dengan koma dalam 1 line
                $items = array_filter(array_map('trim', $value));
                if (!empty($items)) {
                    $keterangans[] = implode(', ', $items);
                }
            }
        }

        $filename = "surat_keterangan_tidak_lulus_" . ($data->id ?? date('YmdHis'));

        // Determine view path: attachments show bap/kop.blade.php and bap/main.blade.php
        $viewPath = 'pages.jenisLayanan.pengujian.bap.main';

        try {
            $pdf = Pdf::loadView($viewPath, compact(
                'data',
                'hari',
                'tanggal',
                'bulan',
                'tahun',
                'ms_jenis_kendaraan',
                'ms_jenis_bahan_bakar',
                'spesifikasi_kendaraan',
                'ms_penguji',
                'keterangans',
                'ms_penguji'
            ))->setPaper('a4', 'portrait');

            return $pdf->stream($filename . ".pdf");
        } catch (\Throwable $e) {
            Log::error('Gagal generate BAP PDF: ' . $e->getMessage(), ['exception' => $e, 'pengujian_id' => $id]);
            // As a fallback, try returning the blade view in browser for debugging
            return view('pages.jenisLayanan.pengujian.bap.main', compact(
                'data',
                'hari',
                'tanggal',
                'bulan',
                'tahun',
                'ms_jenis_kendaraan',
                'ms_jenis_bahan_bakar',
                'spesifikasi_kendaraan',
                'ms_penguji',
                'keterangans'
            ));
        }
    }

    public function sync(Request $request)
    {
        // Increase execution time limit for photo processing
        set_time_limit(300); // 5 minutes

        try {
            if (!isset($request->id)) {
                return redirect()->back()->with('error', 'Id tidak ditemukan.');
            }

            DB::beginTransaction();

            // Find the pengujian record with relations
            $data = Pengujian::with(['kendaraan', 'pendaftaran.jenisPengujian', 'pendaftaran.jenisKendaraan'])
                ->where(['id' => $request->id])
                ->first();

            if (!$data) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Data pengujian tidak ditemukan.');
            }

            // Check if pengujian is completed (hasil_pengujian == 2 means lulus)
            if ($data->hasil_pengujian != 2) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Hanya pengujian dengan status LULUS yang dapat disinkronkan.');
            }

            // Get current user
            $user = auth()->user();

            // Determine penguji_id: use pic_verifikator if available, otherwise use authenticated user
            $penguji_id = $data->pic_verifikator ?? $user->id;

            // Prepare data for DataPengujian model (it expects kendaraans and pendaftarans properties)
            $data->kendaraans = $data->kendaraan;
            $data->pendaftarans = $data->pendaftaran;

            // Log untuk debugging sync function
            \Log::info('Sync function - Starting external data sync', [
                'pengujian_id' => $data->id,
                'user_id' => $user->id,
                'penguji_id' => $penguji_id,
                'data_pengujian_idx' => $data->data_pengujian_idx ?? 'null',
                'DataPengujian_exists' => class_exists('\App\Models\DataPengujian'),
                'FotoMentah_exists' => class_exists('\App\Models\FotoMentah'),
                'has_kendaraans' => isset($data->kendaraans),
                'has_pendaftarans' => isset($data->pendaftarans),
                'kendaraan_id' => $data->kendaraan_id,
                'pendaftaran_id' => $data->pendaftaran_id
            ]);

            // Check if data_pengujian_idx already exists (re-sync scenario)
            if (!empty($data->data_pengujian_idx)) {
                \Log::info('Re-sync: Updating existing DataPengujian record', [
                    'data_pengujian_idx' => $data->data_pengujian_idx
                ]);

                try {
                    // Update existing DataPengujian record
                    \App\Models\DataPengujian::put($data, $data->data_pengujian_idx, $penguji_id);
                    \Log::info('DataPengujian::put completed successfully in sync');
                    $message = 'Data berhasil disinkronkan ulang ke sistem eksternal.';
                } catch (\Exception $e) {
                    \Log::error('Error in DataPengujian::put during sync', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e; // Re-throw to trigger rollback
                }
            } else {
                \Log::info('New sync: Creating new DataPengujian record');

                try {
                    // Create new DataPengujian record
                    $data_pengujian_idx = \App\Models\DataPengujian::store($data, $penguji_id);

                    // Update pengujian with the new data_pengujian_idx (but don't save the relation objects)
                    $pengujian_update = \App\Models\Pengujian::find($data->id);
                    $pengujian_update->data_pengujian_idx = $data_pengujian_idx;
                    $pengujian_update->save();

                    \Log::info('DataPengujian::store completed successfully in sync', [
                        'new_data_pengujian_idx' => $data_pengujian_idx
                    ]);

                    $message = 'Data berhasil disinkronkan ke sistem eksternal.';
                } catch (\Exception $e) {
                    \Log::error('Error in DataPengujian::store during sync', [
                        'error' => $e->getMessage(),
                        'trace' => $e->getTraceAsString()
                    ]);
                    throw $e; // Re-throw to trigger rollback
                }
            }

            // fotomentah diisi background oleh SyncFotoMentahJob setelah commit —
            // Opsi A (18 Des 2026); tidak lagi di-inline di dalam request sync.

            DB::commit();

            try {
                \App\Jobs\SyncFotoMentahJob::dispatch($data->id)->onQueue('syncfoto');
            } catch (\Throwable $e) {
                \Log::warning('Gagal dispatch SyncFotoMentahJob dari sync: ' . $e->getMessage());
            }

            $message = 'Sinkronisasi data pengujian berhasil diselesaikan. Data telah tersimpan ke sistem eksternal.';
            \Log::info('Sync completed successfully', [
                'pengujian_id' => $request->input('id'),
                'message' => $message
            ]);

            return redirect($this->resolveBackUrl($data, $request))->with('success', $message);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal sinkronisasi data pengujian: ' . $e->getMessage(), [
                'exception' => $e,
                'pengujian_id' => $request->input('id'),
            ]);

            return redirect()->back()->with('error', 'Terjadi kesalahan saat sinkronisasi data: ' . $e->getMessage());
        }
    }

    public function cancel_sync(Request $request)
    {
        try {
            if (!isset($request->id)) {
                return response()->json(['message' => 'Id tidak ditemukan.'], 400);
            }

            DB::beginTransaction();

            $data = Pengujian::where(['id' => $request->id])->first();
            if (!$data) {
                DB::rollBack();
                return response()->json(['message' => 'Data pengujian tidak ditemukan.'], 404);
            }

            // Check if already verified
            if (empty($data->pic_verifikator)) {
                DB::rollBack();
                return response()->json(['message' => 'Pengujian belum diverifikasi.'], 400);
            }

            // Delete synced data from external tables if exists
            if (!empty($data->data_pengujian_idx)) {
                \Log::info('Deleting synced external data', [
                    'pengujian_id' => $data->id,
                    'data_pengujian_idx' => $data->data_pengujian_idx
                ]);

                // Delete from DataPengujian table
                if (class_exists('\App\Models\DataPengujian')) {
                    try {
                        $deleted = \App\Models\DataPengujian::where('idx', $data->data_pengujian_idx)->delete();
                        \Log::info('DataPengujian record deleted', [
                            'idx' => $data->data_pengujian_idx,
                            'deleted_count' => $deleted
                        ]);
                    } catch (\Exception $e) {
                        \Log::warning('Failed to delete DataPengujian: ' . $e->getMessage());
                    }
                }

                // Delete from FotoMentah table
                if (class_exists('\App\Models\FotoMentah')) {
                    try {
                        $deleted = \App\Models\FotoMentah::where('pengujian_id', $data->id)->delete();
                        \Log::info('FotoMentah records deleted', [
                            'pengujian_id' => $data->id,
                            'deleted_count' => $deleted
                        ]);
                    } catch (\Exception $e) {
                        \Log::warning('Failed to delete FotoMentah: ' . $e->getMessage());
                    }
                }
            }

            // Reset to "Belum/Berlangsung" status
            $data->hasil_pengujian = 3;
            $data->pic_verifikator = null;
            $data->nomor_bap_tidak_lulus = null;
            $data->keterangan_tidak_lulus = null;
            $data->data_pengujian_idx = null; // Reset sync reference
            $data->save();

            DB::commit();

            \Log::info('Verifikasi dibatalkan', [
                'pengujian_id' => $data->id,
                'canceled_by' => auth()->id()
            ]);

            return response()->json(['message' => 'Verifikasi berhasil dibatalkan. Data di sistem eksternal telah dihapus. Status kembali ke "Belum/Berlangsung".'], 200);
        } catch (\Illuminate\Database\QueryException $e) {
            DB::rollBack();
            \Log::error('Gagal membatalkan verifikasi: ' . $e->getMessage(), [
                'exception' => $e,
                'pengujian_id' => $request->id
            ]);
            return response()->json(['message' => 'Terjadi kesalahan: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Gagal membatalkan verifikasi: ' . $e->getMessage(), [
                'exception' => $e,
                'pengujian_id' => $request->id
            ]);
            return response()->json(['message' => 'Terjadi kesalahan saat membatalkan verifikasi.'], 500);
        }
    }

    /**
     * Initialize approval system for pengujian
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function initializeApproval(Request $request)
    {
        try {
            $pengujian = Pengujian::findOrFail($request->pengujian_id);

            // Check if already initialized
            if (!empty($pengujian->persetujuan_penguji)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Approval sudah diinisialisasi sebelumnya.'
                ], 400);
            }

            $pengujian->initializeApprovalStatus();

            return response()->json([
                'success' => true,
                'message' => 'Sistem approval berhasil diinisialisasi.',
                'data' => $pengujian->persetujuan_penguji
            ]);
        } catch (\Exception $e) {
            Log::error('Initialize approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Handle penguji approval/rejection
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePengujiApproval(Request $request)
    {
        $validated = $request->validate([
            'pengujian_id' => 'required|string',
            'status' => 'required|in:approved,rejected',
        ]);

        try {
            DB::beginTransaction();

            $pengujian = Pengujian::findOrFail($validated['pengujian_id']);
            $userId = Auth::id();

            // Check if user is one of the penguji
            $distinctPenguji = $pengujian->distinct_penguji;
            if (!in_array($userId, $distinctPenguji)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Anda tidak memiliki akses untuk approval pengujian ini.'
                ], 403);
            }

            // Initialize if not yet initialized
            if (empty($pengujian->persetujuan_penguji)) {
                $pengujian->initializeApprovalStatus();
                $pengujian->refresh();
            }

            // Update approval status
            $pengujian->updateApprovalStatus($userId, $validated['status']);

            DB::commit();

            $allApproved = $pengujian->allPengujiApproved();

            return response()->json([
                'success' => true,
                'message' => $validated['status'] === 'approved'
                    ? 'Persetujuan berhasil disimpan.'
                    : 'Penolakan berhasil disimpan.',
                'all_approved' => $allApproved,
                'data' => $pengujian->persetujuan_penguji
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Update penguji approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Refresh penguji approval - reset all approvals to pending based on current PIC assignments
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function refreshPengujiApproval(Request $request)
    {
        $validated = $request->validate([
            'pengujian_id' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $pengujian = Pengujian::findOrFail($validated['pengujian_id']);

            // Get current distinct penguji based on PIC assignments
            $currentPengujiIds = $pengujian->distinct_penguji;

            if (empty($currentPengujiIds)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak ada PIC penguji yang ditugaskan pada pengujian ini.'
                ], 400);
            }

            // Reset persetujuan_penguji with current PIC assignments, auto-approved
            $approvalStatus = [];
            foreach ($currentPengujiIds as $index => $userId) {
                $key = 'penguji_' . ($index + 1);
                $approvalStatus[$key] = [
                    'user_id' => $userId,
                    'status' => 'approved',
                    'approved_at' => now()->toDateTimeString(),
                ];
            }

            $pengujian->persetujuan_penguji = $approvalStatus;
            $pengujian->save();

            DB::commit();

            // Get penguji names for response message
            $pengujiNames = User::whereIn('id', $currentPengujiIds)->pluck('nama_lengkap')->toArray();

            return response()->json([
                'success' => true,
                'message' => 'PIC penguji berhasil di-refresh. Semua persetujuan otomatis disetujui.',
                'data' => [
                    'penguji_count' => count($currentPengujiIds),
                    'penguji_names' => $pengujiNames,
                    'approval_status' => $pengujian->persetujuan_penguji
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Refresh penguji approval error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get approval status for current pengujian
     * 
     * @param string $id
     * @return \Illuminate\Http\JsonResponse
     */
    public function getApprovalStatus($id)
    {
        try {
            $pengujian = Pengujian::with([
                'user_pra_uji',
                'user_uji_emisi',
                'user_uji_pit_lift',
                'user_uji_lampu',
                'user_uji_rem',
                'user_uji_kuncup',
                'user_uji_speedo'
            ])->findOrFail($id);

            // Get distinct penguji
            $pengujiIds = $pengujian->distinct_penguji;
            $pengujiUsers = User::whereIn('id', $pengujiIds)->get();

            // Build approval status with user details
            $approvalStatus = $pengujian->persetujuan_penguji ?? [];
            $pengujiList = [];

            foreach ($approvalStatus as $key => $data) {
                $user = $pengujiUsers->firstWhere('id', $data['user_id']);
                if ($user) {
                    $pengujiList[] = [
                        'key' => $key,
                        'user_id' => $data['user_id'],
                        'name' => $user->name,
                        'status' => $data['status'],
                        'approved_at' => $data['approved_at'] ?? null
                    ];
                }
            }

            return response()->json([
                'success' => true,
                'penguji_list' => $pengujiList,
                'all_approved' => $pengujian->allPengujiApproved(),
                'current_user_id' => Auth::id()
            ]);
        } catch (\Exception $e) {
            Log::error('Get approval status error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
