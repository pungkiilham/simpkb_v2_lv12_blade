<?php

namespace App\Http\Controllers;

use App\Models\UraianSumbuKendaraan;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use App\Models\Kendaraan;
use App\Models\DataKelasJalan;
use App\Models\DataFuel;
use App\Models\DataBrand;
use App\Models\DataVehicleType;
use App\Models\DataVarianType;
use App\Models\VarianData;
use App\Models\DataSubVehicle;
use App\Models\DataUser;
use App\Models\DataArea;
use App\Models\JenisKendaraan;
use Symfony\Component\HttpFoundation\StreamedResponse; // Digunakan untuk mengekspor data ke CSV
use Barryvdh\DomPDF\Facade\Pdf; // Tambahkan ini untuk Dompdf
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;


class KendaraanController extends Controller
{
    /**
     * Ambil nama role user yang sedang login (lowercase), atau null jika tidak ada.
     */
    private function currentUserRoleName(): ?string
    {
        $user = auth()->user();
        if (!$user) {
            return null;
        }
        $roleName = optional($user->role)->name;
        return $roleName ? strtolower($roleName) : null;
    }

    private function isVerifikator(): bool
    {
        return $this->currentUserRoleName() === 'verifikator';
    }

    /**
     * Batasi akses export (PDF/Excel/CSV) sesuai privilege "export" pada menu
     * Semua Kendaraan (id 8), bukan lagi hardcode role verifikator.
     */
    private function authorizeExport(): void
    {
        $user = auth()->user();
        if (!$user || !$user->hasMenuPrivilege(8, 'export')) {
            abort(403, 'Anda tidak memiliki hak akses export untuk menu ini.');
        }
    }

    /**
     * Get Varian Types berdasarkan Brand ID (AJAX)
     */
    public function getVarianTypesByBrand($brandId)
    {
        $varianTypes = DataVarianType::where('vehicle_brand_id', $brandId)
            ->orderBy('vehicle_varian_type_code')
            ->get(['vehicle_varian_type_id', 'vehicle_varian_type_code', 'vehicle_varian_type_name']);

        return response()->json($varianTypes);
    }

    /**
     * Get Varians berdasarkan Varian Type ID (AJAX)
     */
    public function getVariansByType($typeId)
    {
        $varians = VarianData::where('vehicle_varian_type_id', $typeId)
            ->orderBy('vehicle_varian_code')
            ->get(['vehicle_varian_id', 'vehicle_varian_code', 'vehicle_varian_name']);

        return response()->json($varians);
    }

    /**
     * Get Sub Vehicles berdasarkan Vehicle Type ID (AJAX)
     */
    public function getSubVehiclesByType($typeId)
    {
        $subVehicles = DataSubVehicle::where('vehicle_type_id', $typeId)
            ->orderBy('vehicle_sub_code')
            ->get(['vehicle_sub_id', 'vehicle_sub_code', 'vehicle_sub_name']);

        return response()->json($subVehicles);
    }

    public function showCombinedKendaraanData(Request $request)
    {
        $perPage = $request->input('per_page', 10);
        $asalFilter = $request->input('asal_filter');
        // Filter Asal (25 Des 2026): all | Kota Batu | Luar Kota.
        // 'Batu' (opsi lama) dipetakan ke 'Kota Batu' utk kompatibilitas URL.
        if ($asalFilter === 'Batu') {
            $asalFilter = 'Kota Batu';
        }
        $statusFilter = $request->input('status_filter');
        $searchTerm = $request->input('search'); // Ambil nilai pencarian
        // Tanggal acuan "Habis Uji" (25 Des 2026) — logika filter ditangani
        // applyListFilters(); di sini hanya untuk re-tampil di view.
        $tanggalHabisUji = $request->input('tanggal_habis_uji');
        if ($tanggalHabisUji) {
            try {
                Carbon::parse($tanggalHabisUji);
            } catch (\Throwable $e) {
                $tanggalHabisUji = null;
            }
        }
        $filterNama = $request->input('filter_nama');
        $filterNoUji = $request->input('filter_no_uji');
        $filterNopol = $request->input('filter_nopol');
        $filterJenis = $request->input('filter_jenis');

        $query = DB::table('kendaraans')
            ->leftJoin('sertifikasi_kendaraans', 'kendaraans.id', '=', 'sertifikasi_kendaraans.kendaraan_id')
            ->leftJoin('spesifikasi_kendaraans', 'kendaraans.id', '=', 'spesifikasi_kendaraans.kendaraan_id')
            ->leftJoin('uraian_sumbu_kendaraans', 'kendaraans.id', '=', 'uraian_sumbu_kendaraans.kendaraan_id')
            ->select(
                'kendaraans.id as kendaraan_id',
                'kendaraans.nomor_uji',
                'kendaraans.nomor_kendaraan',
                'kendaraans.nama_pemilik',
                'kendaraans.merk',
                'kendaraans.tipe',
                'kendaraans.keterangan_jenis_kendaraan',
                'kendaraans.tanggal_mati_uji',
                'kendaraans.kabupaten',
                'kendaraans.status'
            );

        // Terapkan filter 'Asal' (kabupaten)
        // Filter terpadu (Asal / Status+tanggal / pencarian) — helper yang sama
        // dipakai export CSV agar hasil unduhan = hasil filter di layar (25 Des 2026)
        $this->applyListFilters($query, $request);

        // Terapkan filter tambahan per kolom
        if ($filterNama) {
            $query->where('kendaraans.nama_pemilik', 'like', '%' . $filterNama . '%');
        }
        if ($filterNoUji) {
            $query->where('kendaraans.nomor_uji', 'like', '%' . $filterNoUji . '%');
        }
        if ($filterNopol) {
            $query->where('kendaraans.nomor_kendaraan', 'like', '%' . $filterNopol . '%');
        }
        if ($filterJenis) {
            $query->where('kendaraans.keterangan_jenis_kendaraan', 'like', '%' . $filterJenis . '%');
        }


        // Build an optimized total count using the base 'kendaraans' table (no joins).
        // This avoids running COUNT(*) on the large joined query which can be slow.
        $countQuery = DB::table('kendaraans');

        // Filter terpadu yang sama dengan query utama (helper bersama, 25 Des 2026)
        $this->applyListFilters($countQuery, $request, '');

        if ($filterNama) {
            $countQuery->where('nama_pemilik', 'like', '%' . $filterNama . '%');
        }
        if ($filterNoUji) {
            $countQuery->where('nomor_uji', 'like', '%' . $filterNoUji . '%');
        }
        if ($filterNopol) {
            $countQuery->where('nomor_kendaraan', 'like', '%' . $filterNopol . '%');
        }
        if ($filterJenis) {
            $countQuery->where('keterangan_jenis_kendaraan', 'like', '%' . $filterJenis . '%');
        }

        $total = $countQuery->count();

        // Determine current page and get the items for that page from the joined query
        $page = Paginator::resolveCurrentPage() ?: 1;
        $offset = ($page - 1) * $perPage;

        $items = $query->offset($offset)->limit($perPage)->get();

        // Jumlah pengujian per kendaraan di halaman ini — untuk tombol "Riwayat Uji" (25 Des 2026)
        $idsPage = collect($items)->pluck('kendaraan_id')->filter()->unique()->values();
        $riwayatCounts = [];
        if ($idsPage->isNotEmpty()) {
            foreach (DB::table('pengujians')->selectRaw('kendaraan_id, COUNT(*) as c')
                ->whereIn('kendaraan_id', $idsPage)->groupBy('kendaraan_id')->get() as $r) {
                $riwayatCounts[$r->kendaraan_id] = (int) $r->c;
            }
        }
        foreach ($items as $it) {
            $it->riwayat_count = $riwayatCounts[$it->kendaraan_id] ?? 0;
        }

        // Create a LengthAwarePaginator so view can use ->total() and numbered links
        $dataKendaraan = new LengthAwarePaginator(
            $items,
            $total,
            $perPage,
            $page,
            [
                'path' => Paginator::resolveCurrentPath(),
                'query' => request()->query(),
            ]
        );

        // Ringkasan asal SELURUH kendaraan (di luar filter) — tampil di bawah judul
        // "Master Data Kendaraan" (25 Des 2026). Cache 60 dtk (pola Phase 1).
        $asalSummary = Cache::remember('master:asal-summary', 60, function () {
            return [
                'total' => Kendaraan::count(),
                'kotaBatu' => Kendaraan::where('kabupaten', 'Kota Batu')->count(),
                'luarKota' => Kendaraan::where(function ($q) {
                    $q->where('kabupaten', '!=', 'Kota Batu')->orWhereNull('kabupaten');
                })->count(),
            ];
        });

        return view('pages.masterKendaraan.semua', [
            'kendaraanData' => $dataKendaraan,
            'asalSummary' => $asalSummary,
            'asalFilter' => $asalFilter,
            'statusFilter' => $statusFilter,
            'tanggalHabisUji' => $tanggalHabisUji,
            'searchTerm' => $searchTerm,
            'filterNama' => $filterNama,
            'filterNoUji' => $filterNoUji,
            'filterNopol' => $filterNopol,
            'filterJenis' => $filterJenis,
            'isVerifikator' => $this->isVerifikator(),
        ]);
    }

    /**
     * Menampilkan data kendaraan spesifik beserta detail dari tabel terkait.
     * Data diambil berdasarkan 'kendaraanId' yang diberikan.
     *
     * @param  string  $kendaraanId ID dari kendaraan yang ingin dicari.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function showSpecificKendaraanData(string $kendaraanId)
    {
        // Menggunakan Eloquent untuk memuat kendaraan beserta relasinya
        $kendaraan = Kendaraan::with([
            'sertifikasiKendaraan',
            'spesifikasiKendaraan',
            'uraianSumbuKendaraan',
            'vehicleType',
            'vehicleSub',
            'vehicleBrand',
            'vehicleVarian',
            'vehicleVarianType',
            'area'
        ])->find($kendaraanId);

        // Jika kendaraan tidak ditemukan, kembalikan respons 404
        if (!$kendaraan) {
            abort(404, 'Data kendaraan tidak ditemukan.');
        }

        // Mengembalikan data kendaraan spesifik ke view 'pages.masterKendaraan.lihat'
        return view('pages.masterKendaraan.lihat', [
            'kendaraan' => $kendaraan,
            'isVerifikator' => $this->isVerifikator(),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        // Load data untuk dropdown
        $kelasJalans = DataKelasJalan::orderBy('kelasjalan_code')->get();
        $fuels = DataFuel::orderBy('fuel_name')->get();
        $brands = DataBrand::orderBy('vehicle_brand_code')->get();
        $vehicleTypes = DataVehicleType::orderBy('vehicle_type_code')->get();
        $varianTypes = DataVarianType::orderBy('vehicle_varian_type_code')->get();
        $varianDatas = VarianData::orderBy('vehicle_varian_code')->get();
        $subVehicles = DataSubVehicle::orderBy('vehicle_sub_code')->get();
        $users = DataUser::orderBy('full_name')->get();
        $areas = DataArea::where('area_active', true)->orderBy('area_code')->get();
        $jenisKendaraans = JenisKendaraan::all();

        return view('pages.masterKendaraan.tambah', compact(
            'kelasJalans',
            'fuels',
            'brands',
            'vehicleTypes',
            'varianTypes',
            'varianDatas',
            'subVehicles',
            'users',
            'areas',
            'jenisKendaraans'
        ));
    }

    /**
     * Menambahkan data kendaraan baru beserta detail terkaitnya ke database.
     * Melakukan validasi input dan menggunakan transaksi database.
     *
     * @param  \Illuminate\Http\Request  $request Data input dari form/API.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validasi input dari request. Tambahkan semua aturan validasi yang diperlukan.
        $request->validate([
            'nomor_uji' => 'required|string|max:50',
            'nomor_kendaraan' => 'required|string|max:50',
            'nama_pemilik' => 'required|string|max:50',
            // nomor_identitas disimpan sebagai optional/nullable (hindari duplikat key)
            'nomor_rangka' => 'required|string|unique:kendaraans,nomor_rangka|max:50',
            'nomor_mesin' => 'required|string|max:50',
            // 'jenis_kendaraan_id' => 'integer',
            'tanggal_mati_uji' => 'required|date',
            'tanggal_stnk' => 'required|date',

            // Validasi untuk foreign keys baru - REQUIRED
            'kelasjalan_id' => 'required|integer|exists:DataKlsJln,kelasjalan_id',
            'fuel_id' => 'required|integer|exists:DataFuel,fuel_id',
            'vehicle_brand_id' => 'required|integer|exists:DataBrand,vehicle_brand_id',
            'vehicle_type_id' => 'required|integer|exists:DataVehicleType,vehicle_type_id',
            'vehicle_varian_type_id' => 'required|integer|exists:DataVarianType,vehicle_varian_type_id',
            'vehicle_varian_id' => 'required|integer|exists:VarianData,vehicle_varian_id',
            'vehicle_sub_id' => 'required|integer|exists:DataSubVehicle,vehicle_sub_id',
            'user_id' => 'nullable|integer|exists:DataUser,user_id',
            'area_id' => 'nullable|integer|exists:DataArea,area_id',
            'kabupaten' => 'required|string|max:50',

            // --- Aturan validasi tambahan untuk field nullable ---
            'jenis_pemilik_id' => 'nullable|integer',
            'jenis_identitas' => 'nullable|string|max:50',
            'nomor_identitas' => 'nullable|string|max:50',
            'tempat_lahir' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:50',
            'alamat_pemilik' => 'nullable|string|max:500',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'kelurahan' => 'nullable|string|max:50',
            'kecamatan' => 'nullable|string|max:50',
            'provinsi' => 'nullable|string|max:50',
            'awal_pakai' => 'nullable|string|max:50',
            'tahun' => 'nullable|string|max:5',
            'nomor_wa' => 'nullable|string|max:50',
            'keterangan_jenis_kendaraan' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'merk' => 'nullable|string|max:50',
            'tipe' => 'nullable|string|max:50',
            'nama_importir' => 'nullable|string|max:50',
            'tanggal_uji' => 'nullable|date',

            // Validasi untuk sertifikasi (dari tambah2)
            'sertifikat_registrasi_nomor' => 'nullable|string|max:50',
            'sertifikat_registrasi_penerbit' => 'nullable|string|max:50',
            'sertifikat_registrasi_tanggal' => 'nullable|date',
            'sertifikat_uji_nomor' => 'nullable|string|max:50',
            'sertifikat_uji_penerbit' => 'nullable|string|max:50',
            'sertifikat_uji_tanggal' => 'nullable|date',
            'sertifikat_rancang_nomor' => 'nullable|string|max:50',
            'sertifikat_rancang_penerbit' => 'nullable|string|max:50',
            'sertifikat_rancang_tanggal' => 'nullable|date',
            // Validasi untuk kemampuan kendaraan (dari tambah2) - REQUIRED
            'jbb' => 'required|integer|min:0',
            'berat_kosong' => 'nullable|numeric',
            'jumlah_berat_diizinkan' => 'nullable|numeric',
            'muatan_sumbu_terberat' => 'required|integer|min:0',
            'jumlah_berat_kombinasi_diizinkan' => 'nullable|numeric',
            'daya_angkut_orang_spesifikasi' => 'nullable|integer',
            'tempat_duduk' => 'required|integer|min:0',
            'daya_angkut_barang' => 'required|integer|min:0',
            'kelas_jalan' => 'nullable|string|max:50',
            'mst' => 'required|integer|min:0',
            'ukuran_qr' => 'nullable|string|max:50',
            'ukuran_p1' => 'nullable|string|max:50',
            'ukuran_p2' => 'nullable|string|max:50',

            // Validasi untuk spesifikasi (dari tambah3) - REQUIRED
            'kubikasi_mesin' => 'nullable|string|max:50',
            'daya_mesin' => 'required|integer|min:0',
            'jenis_bahan_bakar_id' => 'nullable|integer',
            'dimensi_panjang' => 'required|integer|min:0',
            'dimensi_lebar' => 'required|integer|min:0',
            'dimensi_tinggi' => 'required|integer|min:0',
            'bak_panjang' => 'required|integer|min:0',
            'bak_lebar' => 'required|integer|min:0',
            'bak_tinggi' => 'required|integer|min:0',
            'nama_karoseri' => 'nullable|string|max:50',
            'warna_kabin' => 'nullable|string|max:50',
            'warna_bak' => 'nullable|string|max:50',
            'roh' => 'required|integer|min:0',
            'foh' => 'required|integer|min:0',
            'jarak_terendah' => 'required|integer|min:0',
            'jenis_karoseri' => 'nullable|string|max:50',
            'bahan_utama' => 'nullable|string|max:50',
            'kapasitas_berdiri' => 'nullable|string|max:50',

            // Validasi untuk uraian sumbu (dari tambah4) - REQUIRED
            'jumlah_sumbu' => 'required|integer|between:2,12',
            'konfigurasi_sumbu' => 'nullable|string|max:50',
            'konfigurasi_sumbu_1' => 'required|integer|min:0',
            'konfigurasi_sumbu_2' => 'nullable|integer|min:0',
            'konfigurasi_sumbu_3' => 'nullable|integer|min:0',
            'konfigurasi_sumbu_4' => 'nullable|integer|min:0',
            'konfigurasi_sumbu_5' => 'nullable|integer|min:0',
            'berat_sumbu_1' => 'required|integer|min:0',
            'berat_sumbu_2' => 'nullable|integer|min:0',
            'berat_sumbu_3' => 'nullable|integer|min:0',
            'berat_sumbu_4' => 'nullable|integer|min:0',
            'berat_sumbu_5' => 'nullable|integer|min:0',
            'berat_sumbu_6' => 'nullable|integer|min:0',
            'pemakaian_sumbu_1' => 'required|string|max:50',
            'pemakaian_sumbu_2' => 'nullable|string|max:50',
            'pemakaian_sumbu_3' => 'nullable|string|max:50',
            'pemakaian_sumbu_4' => 'nullable|string|max:50',
            'pemakaian_sumbu_5' => 'nullable|string|max:50',
            'pemakaian_sumbu_6' => 'nullable|string|max:50',
            'daya_sumbu_1' => 'required|integer|min:0',
            'daya_sumbu_2' => 'nullable|integer|min:0',
            'daya_sumbu_3' => 'nullable|integer|min:0',
            'daya_sumbu_4' => 'nullable|integer|min:0',
            'daya_sumbu_5' => 'nullable|integer|min:0',
            'daya_sumbu_6' => 'nullable|integer|min:0',
        ]);

        $kendaraanId = Str::uuid()->toString();

        // Query vehicle_brand_name dari DataBrand
        $vehicleBrandName = null;
        if ($request->input('vehicle_brand_id')) {
            $brand = DB::table('DataBrand')->where('vehicle_brand_id', $request->input('vehicle_brand_id'))->first();
            $vehicleBrandName = $brand ? $brand->vehicle_brand_name : null;
        }

        // Query vehicle_varian_type_name dari DataVarianType untuk field tipe dan varian_kendaraan
        $varianTypeName = null;
        if ($request->input('vehicle_varian_type_id')) {
            $varianType = DB::table('DataVarianType')
                ->where('vehicle_varian_type_id', $request->input('vehicle_varian_type_id'))
                ->first();
            $varianTypeName = $varianType ? $varianType->vehicle_varian_type_name : null;
        }

        // Auto-fill jenis_kendaraan_id berdasarkan vehicle_type_id
        $jenisKendaraanId = $this->resolveJenisKendaraanIdFromVehicleType(
            $request->input('vehicle_type_id'),
            $request->input('jenis_kendaraan_id')
        );

        try {
            DB::beginTransaction();

            DB::table('kendaraans')->insert([
                'id' => $kendaraanId,
                'nomor_uji' => $request->nomor_uji,
                'nomor_kendaraan' => $request->nomor_kendaraan,
                'jenis_pemilik_id' => $request->jenis_pemilik_id ?? null,
                'nama_pemilik' => $request->nama_pemilik,
                'jenis_identitas' => $request->jenis_identitas ?? '',
                'nomor_identitas' => $request->nomor_identitas ?? '',
                'tempat_lahir' => $request->tempat_lahir ?? '',
                'tanggal_lahir' => $request->tanggal_lahir ?? null,
                'jenis_kelamin' => $request->jenis_kelamin ?? '',
                'alamat_pemilik' => $request->alamat_pemilik ?? '',
                'rt' => $request->rt ?? '',
                'rw' => $request->rw ?? '',
                'kelurahan' => $request->kelurahan ?? '',
                'kecamatan' => $request->kecamatan ?? '',
                'kabupaten' => $request->kabupaten ?? '',
                'provinsi' => $request->provinsi ?? '',
                'awal_pakai' => $request->awal_pakai ?? '',
                'tahun' => $request->tahun ?? '',
                'nomor_mesin' => $request->nomor_mesin ?? '',
                'nomor_rangka' => $request->nomor_rangka,
                'nomor_wa' => $request->nomor_wa ?? '',
                'jenis_kendaraan_id' => $jenisKendaraanId,
                'keterangan_jenis_kendaraan' => $request->keterangan_jenis_kendaraan ?? '',
                'status' => $request->status ?? '',
                'merk' => $vehicleBrandName,
                'tipe' => $varianTypeName ?? ($request->tipe ?? ''),
                'varian_kendaraan' => $varianTypeName ?? null,
                'nama_importir' => $request->nama_importir ?? '',
                'tanggal_uji' => $request->tanggal_uji ?? null,
                'tanggal_mati_uji' => $request->tanggal_mati_uji,
                'tanggal_stnk' => $request->tanggal_stnk ?? null,

                // Foreign keys baru
                'kelasjalan_id' => $request->kelasjalan_id ?? null,
                'fuel_id' => $request->fuel_id ?? null,
                'vehicle_brand_id' => $request->vehicle_brand_id ?? null,
                'vehicle_type_id' => $request->vehicle_type_id ?? null,
                'vehicle_varian_type_id' => $request->vehicle_varian_type_id ?? null,
                'vehicle_varian_id' => $request->vehicle_varian_id ?? null,
                'vehicle_sub_id' => $request->vehicle_sub_id ?? null,
                'user_id' => $request->user_id ?? null,
                'area_id' => $request->area_id ?? null,

                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('sertifikasi_kendaraans')->insert([
                'id' => Str::uuid()->toString(),
                'kendaraan_id' => $kendaraanId,
                'sertifikat_registrasi_nomor' => $request->sertifikat_registrasi_nomor ?? '',
                'sertifikat_registrasi_penerbit' => $request->sertifikat_registrasi_penerbit ?? '',
                'sertifikat_registrasi_tanggal' => $request->sertifikat_registrasi_tanggal ?? null,
                'sertifikat_uji_nomor' => $request->sertifikat_uji_nomor ?? '',
                'sertifikat_uji_penerbit' => $request->sertifikat_uji_penerbit ?? '',
                'sertifikat_uji_tanggal' => $request->sertifikat_uji_tanggal ?? null,
                'sertifikat_rancang_nomor' => $request->sertifikat_rancang_nomor ?? '',
                'sertifikat_rancang_penerbit' => $request->sertifikat_rancang_penerbit ?? '',
                'sertifikat_rancang_tanggal' => $request->sertifikat_rancang_tanggal ?? null,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('spesifikasi_kendaraans')->insert([
                'id' => Str::uuid()->toString(),
                'kendaraan_id' => $kendaraanId,
                'kubikasi_mesin' => $request->kubikasi_mesin ?? null,
                'daya_mesin' => $request->daya_mesin ? (int) str_replace(',', '', $request->daya_mesin) : null,
                'jenis_bahan_bakar_id' => $request->jenis_bahan_bakar_id ?? null,
                'dimensi_panjang' => $request->dimensi_panjang ?? null,
                'dimensi_lebar' => $request->dimensi_lebar ?? null,
                'dimensi_tinggi' => $request->dimensi_tinggi ?? null,
                'bak_panjang' => $request->bak_panjang ?? null,
                'bak_lebar' => $request->bak_lebar ?? null,
                'bak_tinggi' => $request->bak_tinggi ?? null,
                'nama_karoseri' => $request->nama_karoseri ?? '',
                'warna_kabin' => $request->warna_kabin ?? '',
                'warna_bak' => $request->warna_bak ?? '',
                'roh' => $request->roh ?? null,
                'foh' => $request->foh ?? null,
                'jarak_terendah' => $request->jarak_terendah ?? null,
                'jenis_karoseri' => $request->jenis_karoseri ?? '',
                'bahan_utama' => $request->bahan_utama ?? '',
                'tempat_duduk' => $request->tempat_duduk ?? null,
                'kapasitas_berdiri' => $request->kapasitas_berdiri ?? null,
                'jbb' => $request->jbb ?? null,
                'berat_kosong' => $request->berat_kosong ?? null,
                'jumlah_berat_diizinkan' => $request->jumlah_berat_diizinkan ?? null,
                'muatan_sumbu_terberat' => $request->muatan_sumbu_terberat ?? null,
                'jumlah_berat_kombinasi_diizinkan' => $request->jumlah_berat_kombinasi_diizinkan ?? null,
                'daya_angkut_barang' => $request->daya_angkut_barang ?? null,
                'kelas_jalan' => $request->kelas_jalan ?? '',
                'mst' => $request->mst ?? '',
                'ukuran_qr' => $request->ukuran_qr ?? '',
                'ukuran_p1' => $request->ukuran_p1 ?? '',
                'ukuran_p2' => $request->ukuran_p2 ?? '',
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('uraian_sumbu_kendaraans')->insert([
                'id' => Str::uuid()->toString(),
                'kendaraan_id' => $kendaraanId,
                'jumlah_sumbu' => $request->jumlah_sumbu ?? '',
                'konfigurasi_sumbu' => $request->konfigurasi_sumbu ?? '',
                'konfigurasi_sumbu_1' => $request->konfigurasi_sumbu_1 ?? null,
                'konfigurasi_sumbu_2' => $request->konfigurasi_sumbu_2 ?? null,
                'konfigurasi_sumbu_3' => $request->konfigurasi_sumbu_3 ?? null,
                'konfigurasi_sumbu_4' => $request->konfigurasi_sumbu_4 ?? null,
                'konfigurasi_sumbu_5' => $request->konfigurasi_sumbu_5 ?? null,
                'berat_sumbu_1' => $request->berat_sumbu_1 ?? null,
                'berat_sumbu_2' => $request->berat_sumbu_2 ?? null,
                'berat_sumbu_3' => $request->berat_sumbu_3 ?? null,
                'berat_sumbu_4' => $request->berat_sumbu_4 ?? null,
                'berat_sumbu_5' => $request->berat_sumbu_5 ?? null,
                'berat_sumbu_6' => $request->berat_sumbu_6 ?? null,
                // 'jbb' => $request->jbb ?? null,
                'berat_kosong' => $request->berat_kosong ?? null,
                'pemakaian_sumbu_1' => $request->pemakaian_sumbu_1 ?? '',
                'pemakaian_sumbu_2' => $request->pemakaian_sumbu_2 ?? '',
                'pemakaian_sumbu_3' => $request->pemakaian_sumbu_3 ?? '',
                'pemakaian_sumbu_4' => $request->pemakaian_sumbu_4 ?? '',
                'pemakaian_sumbu_5' => $request->pemakaian_sumbu_5 ?? '',
                'pemakaian_sumbu_6' => $request->pemakaian_sumbu_6 ?? '',
                'daya_sumbu_1' => $request->daya_sumbu_1 ?? null,
                'daya_sumbu_2' => $request->daya_sumbu_2 ?? null,
                'daya_sumbu_3' => $request->daya_sumbu_3 ?? null,
                'daya_sumbu_4' => $request->daya_sumbu_4 ?? null,
                'daya_sumbu_5' => $request->daya_sumbu_5 ?? null,
                'daya_sumbu_6' => $request->daya_sumbu_6 ?? null,
                'active' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();
            return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil ditambahkan!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('kendaraan.index')->withInput()->with('error', 'Gagal menambahkan kendaraan: ' . $e->getMessage());
        }
    }

    /**
     * Menampilkan formulir untuk mengedit data kendaraan spesifik.
     * Mengambil data kendaraan berdasarkan ID dan memuat view 'pages.masterKendaraan.ubah'.
     *
     * @param  string  $kendaraanId ID dari kendaraan yang ingin diedit.
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function edit(string $kendaraanId)
    {
        // Mirip dengan showSpecificKendaraanData, kita perlu mengambil semua data terkait
        $kendaraan = DB::table('kendaraans')
            ->leftJoin('sertifikasi_kendaraans', 'kendaraans.id', '=', 'sertifikasi_kendaraans.kendaraan_id')
            ->leftJoin('spesifikasi_kendaraans', 'kendaraans.id', '=', 'spesifikasi_kendaraans.kendaraan_id')
            ->leftJoin('uraian_sumbu_kendaraans', 'kendaraans.id', '=', 'uraian_sumbu_kendaraans.kendaraan_id')
            ->select(
                'kendaraans.*', // Mengambil semua kolom dari tabel 'kendaraans'
                'kendaraans.id as kendaraan_id', // Alias ID kendaraan utama
                // Sertifikasi Kendaraan
                'sertifikasi_kendaraans.sertifikat_registrasi_nomor',
                'sertifikasi_kendaraans.sertifikat_registrasi_penerbit',
                'sertifikasi_kendaraans.sertifikat_registrasi_tanggal',
                'sertifikasi_kendaraans.sertifikat_uji_nomor',
                'sertifikasi_kendaraans.sertifikat_uji_penerbit',
                'sertifikasi_kendaraans.sertifikat_uji_tanggal',
                'sertifikasi_kendaraans.sertifikat_rancang_nomor',
                'sertifikasi_kendaraans.sertifikat_rancang_penerbit',
                'sertifikasi_kendaraans.sertifikat_rancang_tanggal',
                // Spesifikasi Kendaraan - KOLOM YANG DIBUTUHKAN UNTUK UBAH2
                'spesifikasi_kendaraans.kubikasi_mesin',
                'spesifikasi_kendaraans.daya_mesin',
                'spesifikasi_kendaraans.jenis_bahan_bakar_id',
                'spesifikasi_kendaraans.dimensi_panjang',
                'spesifikasi_kendaraans.dimensi_lebar',
                'spesifikasi_kendaraans.dimensi_tinggi',
                'spesifikasi_kendaraans.bak_panjang',
                'spesifikasi_kendaraans.bak_lebar',
                'spesifikasi_kendaraans.bak_tinggi',
                'spesifikasi_kendaraans.nama_karoseri',
                'spesifikasi_kendaraans.warna_kabin',
                'spesifikasi_kendaraans.warna_bak',
                'spesifikasi_kendaraans.roh',
                'spesifikasi_kendaraans.foh',
                'spesifikasi_kendaraans.jarak_terendah',
                'spesifikasi_kendaraans.jenis_karoseri',
                'spesifikasi_kendaraans.bahan_utama',
                'spesifikasi_kendaraans.tempat_duduk',
                'spesifikasi_kendaraans.kapasitas_berdiri',
                'spesifikasi_kendaraans.berat_kosong',
                'spesifikasi_kendaraans.jumlah_berat_diizinkan',
                'spesifikasi_kendaraans.jbb',
                'spesifikasi_kendaraans.muatan_sumbu_terberat',
                'spesifikasi_kendaraans.jumlah_berat_kombinasi_diizinkan',
                'spesifikasi_kendaraans.daya_angkut_barang',
                'spesifikasi_kendaraans.kelas_jalan',
                'spesifikasi_kendaraans.mst',
                'spesifikasi_kendaraans.ukuran_qr',
                'spesifikasi_kendaraans.ukuran_p1',
                'spesifikasi_kendaraans.ukuran_p2',
                // Uraian Sumbu
                'uraian_sumbu_kendaraans.jumlah_sumbu',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu_1',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu_2',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu_3',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu_4',
                'uraian_sumbu_kendaraans.konfigurasi_sumbu_5',
                'uraian_sumbu_kendaraans.berat_sumbu_1',
                'uraian_sumbu_kendaraans.berat_sumbu_2',
                'uraian_sumbu_kendaraans.berat_sumbu_3',
                'uraian_sumbu_kendaraans.berat_sumbu_4',
                'uraian_sumbu_kendaraans.berat_sumbu_5',
                'uraian_sumbu_kendaraans.berat_sumbu_6',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_1',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_2',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_3',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_4',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_5',
                'uraian_sumbu_kendaraans.pemakaian_sumbu_6',
                'uraian_sumbu_kendaraans.daya_sumbu_1',
                'uraian_sumbu_kendaraans.daya_sumbu_2',
                'uraian_sumbu_kendaraans.daya_sumbu_3',
                'uraian_sumbu_kendaraans.daya_sumbu_4',
                'uraian_sumbu_kendaraans.daya_sumbu_5',
                'uraian_sumbu_kendaraans.daya_sumbu_6'
            )
            ->where('kendaraans.id', $kendaraanId)
            ->first();

        // dd($kendaraan);
        // Jika kendaraan tidak ditemukan, kembalikan respons 404
        if (!$kendaraan) {
            abort(404, 'Data kendaraan tidak ditemukan.');
        }

        // Load data untuk dropdown
        $kelasJalans = DataKelasJalan::orderBy('kelasjalan_code')->get();
        $fuels = DataFuel::orderBy('fuel_name')->get();
        $brands = DataBrand::orderBy('vehicle_brand_code')->get();
        $vehicleTypes = DataVehicleType::orderBy('vehicle_type_code')->get();
        $varianTypes = DataVarianType::orderBy('vehicle_varian_type_code')->get();
        $varianDatas = VarianData::orderBy('vehicle_varian_code')->get();
        $subVehicles = DataSubVehicle::orderBy('vehicle_sub_code')->get();
        $users = DataUser::orderBy('full_name')->get();
        $areas = DataArea::where('area_active', true)->orderBy('area_code')->get();

        // Muat view 'pages.masterKendaraan.ubah' dan kirim data kendaraan
        return view('pages.masterKendaraan.ubah', compact(
            'kendaraan',
            'kelasJalans',
            'fuels',
            'brands',
            'vehicleTypes',
            'varianTypes',
            'varianDatas',
            'subVehicles',
            'users',
            'areas'
        ));
    }

    /**
     * Mengupdate data kendaraan dan detail terkaitnya di database.
     * Melakukan validasi input dan menggunakan transaksi database.
     *
     * @param  \Illuminate\Http\Request  $request Data input dari form/API untuk update.
     * @param  string  $kendaraanId ID dari kendaraan yang ingin diupdate.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function update(Request $request, string $kendaraanId)
    {
        // Validasi input dari request. 'sometimes|required' digunakan agar jika field di-submit, harus terisi
        $request->validate([
            'nomor_uji' => 'sometimes|required|string|max:50',
            'nomor_kendaraan' => 'sometimes|required|string|max:50',
            'nama_pemilik' => 'sometimes|required|string|max:50',
            'nomor_rangka' => 'sometimes|required|string|unique:kendaraans,nomor_rangka,' . $kendaraanId . ',id|max:50',
            'nomor_mesin' => 'sometimes|required|string|max:50',
            'jenis_kendaraan_id' => 'nullable|integer',
            'tanggal_mati_uji' => 'sometimes|required|date',
            'tanggal_stnk' => 'nullable|date',

            // Validasi untuk foreign keys baru - REQUIRED jika di-submit
            'kelasjalan_id' => 'sometimes|required|integer|exists:DataKlsJln,kelasjalan_id',
            'fuel_id' => 'sometimes|required|integer|exists:DataFuel,fuel_id',
            'vehicle_brand_id' => 'sometimes|required|integer|exists:DataBrand,vehicle_brand_id',
            'vehicle_type_id' => 'sometimes|required|integer|exists:DataVehicleType,vehicle_type_id',
            'vehicle_varian_type_id' => 'sometimes|required|integer|exists:DataVarianType,vehicle_varian_type_id',
            'vehicle_varian_id' => 'sometimes|required|integer|exists:VarianData,vehicle_varian_id',
            'vehicle_sub_id' => 'sometimes|required|integer|exists:DataSubVehicle,vehicle_sub_id',
            'user_id' => 'nullable|integer|exists:DataUser,user_id',
            'area_id' => 'nullable|integer|exists:DataArea,area_id',
            'kabupaten' => 'sometimes|required|string|max:50',

            // --- Aturan validasi tambahan untuk field nullable ---
            'jenis_pemilik_id' => 'nullable|integer',
            'jenis_identitas' => 'nullable|string|max:50',
            'nomor_identitas' => 'nullable|string|max:50',
            'tempat_lahir' => 'nullable|string|max:50',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|string|max:50',
            'alamat_pemilik' => 'nullable|string|max:500',
            'rt' => 'nullable|string|max:5',
            'rw' => 'nullable|string|max:5',
            'kelurahan' => 'nullable|string|max:50',
            'kecamatan' => 'nullable|string|max:50',
            'kabupaten' => 'nullable|string|max:50',
            'provinsi' => 'nullable|string|max:50',
            'awal_pakai' => 'nullable|string|max:50',
            'tahun' => 'nullable|string|max:5',
            'nomor_wa' => 'nullable|string|max:50',
            'keterangan_jenis_kendaraan' => 'nullable|string|max:50',
            'status' => 'nullable|string|max:50',
            'merk' => 'nullable|string|max:50',
            'tipe' => 'nullable|string|max:50',
            'nama_importir' => 'nullable|string|max:50',
            'tanggal_uji' => 'nullable|date',

            // Validasi untuk sertifikasi (dari tambah2)
            'sertifikat_registrasi_nomor' => 'nullable|string|max:50',
            'sertifikat_registrasi_penerbit' => 'nullable|string|max:50',
            'sertifikat_registrasi_tanggal' => 'nullable|date',
            'sertifikat_uji_nomor' => 'nullable|string|max:50',
            'sertifikat_uji_penerbit' => 'nullable|string|max:50',
            'sertifikat_uji_tanggal' => 'nullable|date',
            'sertifikat_rancang_nomor' => 'nullable|string|max:50',
            'sertifikat_rancang_penerbit' => 'nullable|string|max:50',
            'sertifikat_rancang_tanggal' => 'nullable|date',
            // Validasi untuk kemampuan kendaraan (dari tambah2)
            'jbb' => 'sometimes|required|integer|min:0',
            'berat_kosong' => 'nullable|numeric',
            'jumlah_berat_diizinkan' => 'nullable|integer|min:0',
            'muatan_sumbu_terberat' => 'sometimes|required|integer|min:0',
            'jumlah_berat_kombinasi_diizinkan' => 'nullable|integer|min:0',
            'daya_angkut_orang_spesifikasi' => 'nullable|integer|min:0',
            'tempat_duduk' => 'nullable|integer|min:0',
            'daya_angkut_barang' => 'nullable|integer|min:0',
            'kelas_jalan' => 'nullable|string|max:50',
            'mst' => 'sometimes|required|integer|min:0',
            'ukuran_qr' => 'nullable|string|max:50',
            'ukuran_p1' => 'nullable|string|max:50',
            'ukuran_p2' => 'nullable|string|max:50',

            // Validasi untuk spesifikasi (dari tambah3) - REQUIRED jika di-submit
            'kubikasi_mesin' => 'nullable|string|max:50',
            'daya_mesin' => 'sometimes|required|integer|min:0',
            'jenis_bahan_bakar_id' => 'nullable|integer',
            'dimensi_panjang' => 'sometimes|required|integer|min:0',
            'dimensi_lebar' => 'sometimes|required|integer|min:0',
            'dimensi_tinggi' => 'sometimes|required|integer|min:0',
            'bak_panjang' => 'sometimes|required|integer|min:0',
            'bak_lebar' => 'sometimes|required|integer|min:0',
            'bak_tinggi' => 'sometimes|required|integer|min:0',
            'nama_karoseri' => 'nullable|string|max:50',
            'warna_kabin' => 'nullable|string|max:50',
            'warna_bak' => 'nullable|string|max:50',
            'roh' => 'sometimes|required|integer|min:0',
            'foh' => 'sometimes|required|integer|min:0',
            'jarak_terendah' => 'sometimes|required|integer|min:0',
            'jenis_karoseri' => 'nullable|string|max:50',
            'bahan_utama' => 'nullable|string|max:50',
            'kapasitas_berdiri' => 'nullable|string|max:50',

            // Validasi untuk uraian sumbu (dari tambah4) - REQUIRED jika di-submit
            'jumlah_sumbu' => 'sometimes|required|integer|between:2,12',
            'konfigurasi_sumbu' => 'nullable|string|max:50',
            'konfigurasi_sumbu_1' => 'sometimes|required|integer|min:0',
            'konfigurasi_sumbu_2' => 'nullable|integer',
            'konfigurasi_sumbu_3' => 'nullable|integer',
            'konfigurasi_sumbu_4' => 'nullable|integer',
            'konfigurasi_sumbu_5' => 'nullable|integer',
            'berat_sumbu_1' => 'sometimes|required|integer|min:0',
            'berat_sumbu_2' => 'nullable|integer',
            'berat_sumbu_3' => 'nullable|integer',
            'berat_sumbu_4' => 'nullable|integer',
            'berat_sumbu_5' => 'nullable|integer',
            'berat_sumbu_6' => 'nullable|integer',
            'pemakaian_sumbu_1' => 'sometimes|required|string|max:50',
            'pemakaian_sumbu_2' => 'nullable|string|max:50',
            'pemakaian_sumbu_3' => 'nullable|string|max:50',
            'pemakaian_sumbu_4' => 'nullable|string|max:50',
            'pemakaian_sumbu_5' => 'nullable|string|max:50',
            'pemakaian_sumbu_6' => 'nullable|string|max:50',
            'daya_sumbu_1' => 'sometimes|required|integer|min:0',
            'daya_sumbu_2' => 'nullable|integer',
            'daya_sumbu_3' => 'nullable|integer',
            'daya_sumbu_4' => 'nullable|integer',
            'daya_sumbu_5' => 'nullable|integer',
            'daya_sumbu_6' => 'nullable|integer',
        ]);

        // Query vehicle_brand_name dari DataBrand
        $vehicleBrandName = null;
        if ($request->input('vehicle_brand_id')) {
            $brand = DB::table('DataBrand')->where('vehicle_brand_id', $request->input('vehicle_brand_id'))->first();
            $vehicleBrandName = $brand ? $brand->vehicle_brand_name : null;
        }

        // Query vehicle_varian_type_name dari DataVarianType untuk field tipe dan varian_kendaraan
        $varianTypeName = null;
        if ($request->input('vehicle_varian_type_id')) {
            $varianType = DB::table('DataVarianType')
                ->where('vehicle_varian_type_id', $request->input('vehicle_varian_type_id'))
                ->first();
            $varianTypeName = $varianType ? $varianType->vehicle_varian_type_name : null;
        }

        // Nilai awal; akan dipastikan ulang setelah data kendaraan ditemukan.
        $jenisKendaraanId = $request->input('jenis_kendaraan_id');

        try {
            DB::beginTransaction();

            // Cari kendaraan menggunakan Eloquent
            $kendaraan = Kendaraan::find($kendaraanId);
            if (!$kendaraan) {
                DB::rollBack();
                return redirect()->back()->withInput()->with('error', 'Kendaraan tidak ditemukan.');
            }

            // Pastikan jenis_kendaraan_id tidak jadi null jika field tidak terkirim,
            // dan tetap bisa auto-map dari vehicle_type_id yang aktif.
            $resolvedJenisKendaraanId = $this->resolveJenisKendaraanIdFromVehicleType(
                $request->input('vehicle_type_id', $kendaraan->vehicle_type_id),
                $jenisKendaraanId ?? $kendaraan->jenis_kendaraan_id
            );

            // Update data kendaraan
            $kendaraan->update([
                'nomor_uji' => $request->input('nomor_uji', $kendaraan->nomor_uji),
                'nomor_kendaraan' => $request->input('nomor_kendaraan', $kendaraan->nomor_kendaraan),
                'jenis_pemilik_id' => $request->input('jenis_pemilik_id'),
                'nama_pemilik' => $request->input('nama_pemilik', $kendaraan->nama_pemilik),
                'jenis_identitas' => $request->input('jenis_identitas'),
                'nomor_identitas' => $request->input('nomor_identitas'),
                'tempat_lahir' => $request->input('tempat_lahir'),
                'tanggal_lahir' => $request->input('tanggal_lahir'),
                'jenis_kelamin' => $request->input('jenis_kelamin'),
                'alamat_pemilik' => $request->input('alamat_pemilik'),
                'rt' => $request->input('rt'),
                'rw' => $request->input('rw'),
                'kelurahan' => $request->input('kelurahan'),
                'kecamatan' => $request->input('kecamatan'),
                'kabupaten' => $request->input('kabupaten'),
                'provinsi' => $request->input('provinsi'),
                'awal_pakai' => $request->input('awal_pakai'),
                'tahun' => $request->input('tahun'),
                'nomor_mesin' => $request->input('nomor_mesin', $kendaraan->nomor_mesin),
                'nomor_rangka' => $request->input('nomor_rangka', $kendaraan->nomor_rangka),
                'nomor_wa' => $request->input('nomor_wa'),
                'jenis_kendaraan_id' => $resolvedJenisKendaraanId,
                'keterangan_jenis_kendaraan' => $request->input('keterangan_jenis_kendaraan'),
                'status' => $request->input('status'),
                'merk' => $vehicleBrandName ?? $kendaraan->merk,
                'tipe' => $varianTypeName ?? $request->input('tipe', $kendaraan->tipe),
                'varian_kendaraan' => $varianTypeName ?? $kendaraan->varian_kendaraan,
                'nama_importir' => $request->input('nama_importir'),
                'tanggal_uji' => $request->input('tanggal_uji'),
                'tanggal_mati_uji' => $request->input('tanggal_mati_uji', $kendaraan->tanggal_mati_uji),
                'tanggal_stnk' => $request->input('tanggal_stnk'),
                // Foreign keys
                'kelasjalan_id' => $request->input('kelasjalan_id', $kendaraan->kelasjalan_id),
                'fuel_id' => $request->input('fuel_id', $kendaraan->fuel_id),
                'vehicle_brand_id' => $request->input('vehicle_brand_id', $kendaraan->vehicle_brand_id),
                'vehicle_type_id' => $request->input('vehicle_type_id', $kendaraan->vehicle_type_id),
                'vehicle_varian_type_id' => $request->input('vehicle_varian_type_id', $kendaraan->vehicle_varian_type_id),
                'vehicle_varian_id' => $request->input('vehicle_varian_id', $kendaraan->vehicle_varian_id),
                'vehicle_sub_id' => $request->input('vehicle_sub_id', $kendaraan->vehicle_sub_id),
                'user_id' => $request->input('user_id'),
                'area_id' => $request->input('area_id'),
            ]);

            // Update data di tabel 'sertifikasi_kendaraans'
            DB::table('sertifikasi_kendaraans')
                ->where('kendaraan_id', $kendaraanId)
                ->update([
                    'sertifikat_registrasi_nomor' => $request->input('sertifikat_registrasi_nomor', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_registrasi_nomor')),
                    'sertifikat_registrasi_penerbit' => $request->input('sertifikat_registrasi_penerbit', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_registrasi_penerbit')),
                    'sertifikat_registrasi_tanggal' => $request->input('sertifikat_registrasi_tanggal', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_registrasi_tanggal')),
                    'sertifikat_uji_nomor' => $request->input('sertifikat_uji_nomor', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_uji_nomor')),
                    'sertifikat_uji_penerbit' => $request->input('sertifikat_uji_penerbit', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_uji_penerbit')),
                    'sertifikat_uji_tanggal' => $request->input('sertifikat_uji_tanggal', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_uji_tanggal')),
                    'sertifikat_rancang_nomor' => $request->input('sertifikat_rancang_nomor', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_rancang_nomor')),
                    'sertifikat_rancang_penerbit' => $request->input('sertifikat_rancang_penerbit', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_rancang_penerbit')),
                    'sertifikat_rancang_tanggal' => $request->input('sertifikat_rancang_tanggal', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('sertifikat_rancang_tanggal')),
                    'active' => $request->input('active', DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('active')),
                    'updated_at' => now(),
                ]);

            // Update data di tabel 'spesifikasi_kendaraans'
            DB::table('spesifikasi_kendaraans')
                ->where('kendaraan_id', $kendaraanId)
                ->update([
                    'kubikasi_mesin' => $request->input('kubikasi_mesin', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('kubikasi_mesin')),
                    'daya_mesin' => $request->input('daya_mesin') ? (int) str_replace(',', '', $request->input('daya_mesin')) : DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_mesin'),
                    'jenis_bahan_bakar_id' => $request->input('jenis_bahan_bakar_id', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jenis_bahan_bakar_id')),
                    'dimensi_panjang' => $request->input('dimensi_panjang', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('dimensi_panjang')),
                    'dimensi_lebar' => $request->input('dimensi_lebar', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('dimensi_lebar')),
                    'dimensi_tinggi' => $request->input('dimensi_tinggi', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('dimensi_tinggi')),
                    'bak_panjang' => $request->input('bak_panjang', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('bak_panjang')),
                    'bak_lebar' => $request->input('bak_lebar', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('bak_lebar')),
                    'bak_tinggi' => $request->input('bak_tinggi', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('bak_tinggi')),
                    'nama_karoseri' => $request->input('nama_karoseri', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('nama_karoseri')),
                    'warna_kabin' => $request->input('warna_kabin', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('warna_kabin')),
                    'warna_bak' => $request->input('warna_bak', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('warna_bak')),
                    'roh' => $request->input('roh', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('roh')),
                    'foh' => $request->input('foh', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('foh')),
                    'jarak_terendah' => $request->input('jarak_terendah', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jarak_terendah')),
                    'jenis_karoseri' => $request->input('jenis_karoseri', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jenis_karoseri')),
                    'bahan_utama' => $request->input('bahan_utama', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('bahan_utama')),
                    'tempat_duduk' => $request->has('tempat_duduk') ? (int) $request->input('tempat_duduk') : DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('tempat_duduk'),
                    'kapasitas_berdiri' => $request->input('kapasitas_berdiri', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('kapasitas_berdiri')),
                    'jbb' => $request->jbb ?? null,
                    'berat_kosong' => $request->berat_kosong ?? null,
                    'jumlah_berat_diizinkan' => $request->input('jumlah_berat_diizinkan', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jumlah_berat_diizinkan')),
                    'muatan_sumbu_terberat' => $request->input('muatan_sumbu_terberat', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('muatan_sumbu_terberat')),
                    'jumlah_berat_kombinasi_diizinkan' => $request->input('jumlah_berat_kombinasi_diizinkan', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jumlah_berat_kombinasi_diizinkan')),
                    'daya_angkut_barang' => $request->input('daya_angkut_barang', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_angkut_barang')),
                    'kelas_jalan' => $request->input('kelas_jalan', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('kelas_jalan')),
                    'mst' => $request->input('mst', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('mst')),
                    'ukuran_qr' => $request->input('ukuran_qr', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('ukuran_qr')),
                    'ukuran_p1' => $request->input('ukuran_p1', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('ukuran_p1')),
                    'ukuran_p2' => $request->input('ukuran_p2', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('ukuran_p2')),
                    'active' => $request->input('active', DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->value('active')),
                    'updated_at' => now(),
                ]);

            // Update data di tabel 'uraian_sumbu_kendaraans'
            DB::table('uraian_sumbu_kendaraans')
                ->where('kendaraan_id', $kendaraanId)
                ->update([
                    'jumlah_sumbu' => $request->input('jumlah_sumbu', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('jumlah_sumbu')),
                    'konfigurasi_sumbu' => $request->input('konfigurasi_sumbu', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu')),
                    'konfigurasi_sumbu_1' => $request->input('konfigurasi_sumbu_1', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu_1')),
                    'konfigurasi_sumbu_2' => $request->input('konfigurasi_sumbu_2', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu_2')),
                    'konfigurasi_sumbu_3' => $request->input('konfigurasi_sumbu_3', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu_3')),
                    'konfigurasi_sumbu_4' => $request->input('konfigurasi_sumbu_4', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu_4')),
                    'konfigurasi_sumbu_5' => $request->input('konfigurasi_sumbu_5', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('konfigurasi_sumbu_5')),
                    'berat_sumbu_1' => $request->input('berat_sumbu_1', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_1')),
                    'berat_sumbu_2' => $request->input('berat_sumbu_2', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_2')),
                    'berat_sumbu_3' => $request->input('berat_sumbu_3', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_3')),
                    'berat_sumbu_4' => $request->input('berat_sumbu_4', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_4')),
                    'berat_sumbu_5' => $request->input('berat_sumbu_5', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_5')),
                    'berat_sumbu_6' => $request->input('berat_sumbu_6', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('berat_sumbu_6')),
                    // 'jbb' => $request->jbb ?? null,
                    'berat_kosong' => $request->berat_kosong ?? null,
                    'pemakaian_sumbu_1' => $request->input('pemakaian_sumbu_1', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_1')),
                    'pemakaian_sumbu_2' => $request->input('pemakaian_sumbu_2', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_2')),
                    'pemakaian_sumbu_3' => $request->input('pemakaian_sumbu_3', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_3')),
                    'pemakaian_sumbu_4' => $request->input('pemakaian_sumbu_4', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_4')),
                    'pemakaian_sumbu_5' => $request->input('pemakaian_sumbu_5', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_5')),
                    'pemakaian_sumbu_6' => $request->input('pemakaian_sumbu_6', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('pemakaian_sumbu_6')),
                    'daya_sumbu_1' => $request->input('daya_sumbu_1', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_1')),
                    'daya_sumbu_2' => $request->input('daya_sumbu_2', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_2')),
                    'daya_sumbu_3' => $request->input('daya_sumbu_3', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_3')),
                    'daya_sumbu_4' => $request->input('daya_sumbu_4', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_4')),
                    'daya_sumbu_5' => $request->input('daya_sumbu_5', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_5')),
                    'daya_sumbu_6' => $request->input('daya_sumbu_6', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('daya_sumbu_6')),
                    'active' => $request->input('active', DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->value('active')),
                    'updated_at' => now(),
                ]);

            DB::commit(); // Commit transaksi jika semua update berhasil.
            return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil diupdate!');
        } catch (\Exception $e) {
            DB::rollBack(); // Rollback transaksi jika terjadi error.
            return redirect()->back()->withInput()->with('error', 'Gagal mengupdate kendaraan: ' . $e->getMessage());
        }
    }


    /**
     * Menghapus data kendaraan dan detail terkaitnya.
     *
     * @param  string  $kendaraanId ID dari kendaraan yang ingin dihapus.
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function destroy(string $kendaraanId)
    {
        try {
            DB::beginTransaction();

            // Hapus data terkait terlebih dahulu dari tabel anak
            DB::table('sertifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->delete();
            DB::table('spesifikasi_kendaraans')->where('kendaraan_id', $kendaraanId)->delete();
            DB::table('uraian_sumbu_kendaraans')->where('kendaraan_id', $kendaraanId)->delete();

            // Kemudian hapus data kendaraan utama
            $deleted = DB::table('kendaraans')->where('id', $kendaraanId)->delete();

            if ($deleted === 0) {
                DB::rollBack();
                return redirect()->back()->with('error', 'Kendaraan tidak ditemukan atau gagal dihapus.');
            }

            DB::commit();
            return redirect()->route('kendaraan.index')->with('success', 'Data kendaraan berhasil dihapus!');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menghapus kendaraan: ' . $e->getMessage());
        }
    }

    /**
     * Mengekspor semua data kendaraan beserta detail terkaitnya ke file CSV.
     * Menggunakan StreamedResponse untuk efisiensi memori.
     *
     * @return \Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportAllKendaraanData(Request $request)
    {
        $this->authorizeExport();

        // Keterangan filter yang dipakai + waktu penarikan (25 Des 2026) —
        // dicetak sebagai baris meta di atas header CSV.
        $ketParts = [];
        $asalIn = $request->input('asal_filter');
        if ($asalIn === 'Batu') {
            $asalIn = 'Kota Batu';
        }
        if ($asalIn && $asalIn !== 'all') {
            $ketParts[] = 'Asal: ' . $asalIn;
        }
        $statusIn = $request->input('status_filter');
        if ($statusIn && $statusIn !== 'all') {
            if ($statusIn === 'Habis Uji') {
                $tglIn = $request->input('tanggal_habis_uji');
                if ($tglIn) {
                    try {
                        $ketParts[] = 'Status: Habis Uji per ' . Carbon::parse($tglIn)->locale('id')->translatedFormat('d F Y');
                    } catch (\Throwable $e) {
                        $ketParts[] = 'Status: Habis Uji per ' . $tglIn;
                    }
                } else {
                    $ketParts[] = 'Status: Habis Uji (per hari ini)';
                }
            } else {
                $ketParts[] = 'Status: ' . $statusIn;
            }
        }
        $searchIn = $request->input('search');
        if ($searchIn) {
            $ketParts[] = 'Pencarian: "' . $searchIn . '"';
        }
        $keteranganFilter = $ketParts ? implode(' | ', $ketParts) : 'Tanpa filter (seluruh data kendaraan)';
        $ditarik = now()->timezone('Asia/Jakarta')->format('d/m/Y H:i') . ' WIB';

        $fileName = 'data_kendaraan_' . now()->format('Ymd_His') . '.csv';

        $headers = [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma" => "no-cache",
            "Cache-Control" => "must-revalidate, post-check=0, pre-check=0",
            "Expires" => "0"
        ];

        // Definisi header untuk file CSV.
        $csvHeaders = [
            'No. Uji',
            'No. Kendaraan (Plat Nomor)',
            'Jenis Pemilik ID',
            'Nama Pemilik',
            'Jenis Identitas',
            'Nomor Identitas (KTP/NPWP)',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Alamat Pemilik',
            'RT',
            'RW',
            'Kelurahan',
            'Kecamatan',
            'Kabupaten',
            'Provinsi',
            'Awal Pakai',
            'Tahun Pembuatan',
            'Nomor Mesin',
            'Nomor Rangka',
            'Nomor WhatsApp',
            'Jenis Kendaraan ID',
            'Keterangan Jenis Kendaraan',
            'Status',
            'Merk',
            'Tipe',
            'Nama Importir',
            'Tanggal Uji',
            'Tanggal Mati Uji',
            'Aktif',
            'Sertifikat Registrasi Nomor',
            'Sertifikat Registrasi Penerbit',
            'Sertifikat Registrasi Tanggal',
            'Sertifikat Uji Nomor',
            'Sertifikat Uji Penerbit',
            'Sertifikat Uji Tanggal',
            'Sertifikat Rancang Nomor',
            'Sertifikat Rancang Penerbit',
            'Sertifikat Rancang Tanggal',
            'Kubikasi Mesin',
            'Daya Mesin',
            'Jenis Bahan Bakar ID',
            'Dimensi Panjang',
            'Dimensi Lebar',
            'Dimensi Tinggi',
            'Bak Panjang',
            'Bak Lebar',
            'Bak Tinggi',
            'Nama Karoseri',
            'Warna Kabin',
            'Warna Bak',
            'ROH (Spesifikasi)',
            'FOH (Spesifikasi)',
            'Jarak Terendah',
            'Jenis Karoseri',
            'Bahan Utama',
            'Tempat Duduk',
            'Kapasitas Berdiri',
            'Berat Kosong',
            'Jumlah Berat Diizinkan',
            'Muatan Sumbu Terberat',
            'Jumlah Berat Kombinasi Diizinkan',
            'Daya Angkut Barang',
            'Kelas Jalan',
            'MST',
            'Ukuran QR',
            'Ukuran P1',
            'Ukuran P2',
            'Konfigurasi Sumbu',
            'Konfigurasi Sumbu 1',
            'Konfigurasi Sumbu 2',
            'Konfigurasi Sumbu 3',
            'Konfigurasi Sumbu 4',
            'Konfigurasi Sumbu 5',
            'Berat Sumbu 1',
            'Berat Sumbu 2',
            'Berat Sumbu 3',
            'Berat Sumbu 4',
            'Berat Sumbu 5',
            'Berat Sumbu 6',
            'Pemakaian Sumbu 1',
            'Pemakaian Sumbu 2',
            'Pemakaian Sumbu 3',
            'Pemakaian Sumbu 4',
            'Pemakaian Sumbu 5',
            'Pemakaian Sumbu 6',
            'Daya Sumbu 1',
            'Daya Sumbu 2',
            'Daya Sumbu 3',
            'Daya Sumbu 4',
            'Daya Sumbu 5',
            'Daya Sumbu 6'
        ];

        // Definisikan daftar kolom yang akan di-SELECT dari database.
        $selectColumns = [
            'kendaraans.nomor_uji',
            'kendaraans.nomor_kendaraan',
            'kendaraans.jenis_pemilik_id',
            'kendaraans.nama_pemilik',
            'kendaraans.jenis_identitas',
            'kendaraans.nomor_identitas',
            'kendaraans.tempat_lahir',
            'kendaraans.tanggal_lahir',
            'kendaraans.jenis_kelamin',
            'kendaraans.alamat_pemilik',
            'kendaraans.rt',
            'kendaraans.rw',
            'kendaraans.kelurahan',
            'kendaraans.kecamatan',
            'kendaraans.kabupaten',
            'kendaraans.provinsi',
            'kendaraans.awal_pakai',
            'kendaraans.tahun',
            'kendaraans.nomor_mesin',
            'kendaraans.nomor_rangka',
            'kendaraans.nomor_wa',
            'kendaraans.jenis_kendaraan_id',
            'kendaraans.keterangan_jenis_kendaraan',
            'kendaraans.status',
            'kendaraans.merk',
            'kendaraans.tipe',
            'kendaraans.nama_importir',
            'kendaraans.tanggal_uji',
            'kendaraans.tanggal_mati_uji',
            'kendaraans.active',
            'sertifikasi_kendaraans.sertifikat_registrasi_nomor',
            'sertifikasi_kendaraans.sertifikat_registrasi_penerbit',
            'sertifikasi_kendaraans.sertifikat_registrasi_tanggal',
            'sertifikasi_kendaraans.sertifikat_uji_nomor',
            'sertifikasi_kendaraans.sertifikat_uji_penerbit',
            'sertifikasi_kendaraans.sertifikat_uji_tanggal',
            'sertifikasi_kendaraans.sertifikat_rancang_nomor',
            'sertifikasi_kendaraans.sertifikat_rancang_penerbit',
            'sertifikasi_kendaraans.sertifikat_rancang_tanggal',
            'spesifikasi_kendaraans.kubikasi_mesin',
            'spesifikasi_kendaraans.daya_mesin',
            'spesifikasi_kendaraans.jenis_bahan_bakar_id',
            'spesifikasi_kendaraans.dimensi_panjang',
            'spesifikasi_kendaraans.dimensi_lebar',
            'spesifikasi_kendaraans.dimensi_tinggi',
            'spesifikasi_kendaraans.bak_panjang',
            'spesifikasi_kendaraans.bak_lebar',
            'spesifikasi_kendaraans.bak_tinggi',
            'spesifikasi_kendaraans.nama_karoseri',
            'spesifikasi_kendaraans.warna_kabin',
            'spesifikasi_kendaraans.warna_bak',
            'spesifikasi_kendaraans.roh',
            'spesifikasi_kendaraans.foh',
            'spesifikasi_kendaraans.jarak_terendah',
            'spesifikasi_kendaraans.jenis_karoseri',
            'spesifikasi_kendaraans.bahan_utama',
            'spesifikasi_kendaraans.tempat_duduk',
            'spesifikasi_kendaraans.kapasitas_berdiri',
            'spesifikasi_kendaraans.berat_kosong',
            'spesifikasi_kendaraans.jumlah_berat_diizinkan',
            'spesifikasi_kendaraans.muatan_sumbu_terberat',
            'spesifikasi_kendaraans.jumlah_berat_kombinasi_diizinkan',
            'spesifikasi_kendaraans.daya_angkut_barang',
            'spesifikasi_kendaraans.kelas_jalan',
            'spesifikasi_kendaraans.mst',
            'spesifikasi_kendaraans.ukuran_qr',
            'spesifikasi_kendaraans.ukuran_p1',
            'spesifikasi_kendaraans.ukuran_p2',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu_1',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu_2',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu_3',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu_4',
            'uraian_sumbu_kendaraans.konfigurasi_sumbu_5',
            'uraian_sumbu_kendaraans.berat_sumbu_1',
            'uraian_sumbu_kendaraans.berat_sumbu_2',
            'uraian_sumbu_kendaraans.berat_sumbu_3',
            'uraian_sumbu_kendaraans.berat_sumbu_4',
            'uraian_sumbu_kendaraans.berat_sumbu_5',
            'uraian_sumbu_kendaraans.berat_sumbu_6',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_1',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_2',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_3',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_4',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_5',
            'uraian_sumbu_kendaraans.pemakaian_sumbu_6',
            'uraian_sumbu_kendaraans.daya_sumbu_1',
            'uraian_sumbu_kendaraans.daya_sumbu_2',
            'uraian_sumbu_kendaraans.daya_sumbu_3',
            'uraian_sumbu_kendaraans.daya_sumbu_4',
            'uraian_sumbu_kendaraans.daya_sumbu_5',
            'uraian_sumbu_kendaraans.daya_sumbu_6'
        ];

        $callback = function () use ($csvHeaders, $selectColumns, $request, $keteranganFilter, $ditarik) {
            $file = fopen('php://output', 'w');

            // Baris meta: filter yang dipakai + kapan data ditarik (25 Des 2026)
            fputcsv($file, ['Keterangan filter: ' . $keteranganFilter]);
            fputcsv($file, ['Ditarik: ' . $ditarik]);
            fputcsv($file, []);
            fputcsv($file, $csvHeaders);

            try {
                // Gunakan method 'chunk' untuk memproses data dalam batch.
                // Ini mencegah memori habis saat memproses data dalam jumlah besar.
                $exportQuery = DB::table('kendaraans')
                    ->leftJoin('sertifikasi_kendaraans', 'kendaraans.id', '=', 'sertifikasi_kendaraans.kendaraan_id')
                    ->leftJoin('spesifikasi_kendaraans', 'kendaraans.id', '=', 'spesifikasi_kendaraans.kendaraan_id')
                    ->leftJoin('uraian_sumbu_kendaraans', 'kendaraans.id', '=', 'uraian_sumbu_kendaraans.kendaraan_id')
                    ->select($selectColumns);

                // Export mengikuti filter yang aktif di layar (helper bersama)
                $this->applyListFilters($exportQuery, $request);

                $exportQuery
                    ->orderBy('kendaraans.id') // Urutkan data untuk memastikan konsistensi
                    ->chunk(2000, function ($kendaraanData) use ($file, $selectColumns) {
                        foreach ($kendaraanData as $data) {
                            $row = [];
                            foreach ($selectColumns as $column) {
                                // Ambil nama kolom setelah titik (misalnya, 'nama_pemilik' dari 'kendaraans.nama_pemilik')
                                $columnName = last(explode('.', $column));

                                // Lakukan format data sesuai kebutuhan
                                if (
                                    in_array($columnName, [
                                        'tanggal_lahir',
                                        'awal_pakai',
                                        'tanggal_uji',
                                        'tanggal_mati_uji',
                                        'sertifikat_registrasi_tanggal',
                                        'sertifikat_uji_tanggal',
                                        'sertifikat_rancang_tanggal'
                                    ])
                                ) {
                                    $rawValue = optional($data)->$columnName;

                                    // Cek apakah value bisa diparsing jadi tanggal
                                    if (!empty($rawValue) && strtotime($rawValue) !== false) {
                                        try {
                                            $value = \Carbon\Carbon::parse($rawValue)->format('Y-m-d');
                                        } catch (\Exception $e) {
                                            // Kalau gagal parse (misal 19990, 9999, dst), fallback ke nilai asli
                                            $value = $rawValue;
                                        }
                                    } else {
                                        // Jika kosong, 0000-00-00, atau tidak bisa diparse, jadikan kosong di CSV
                                        $value = '';
                                    }
                                } elseif ($columnName === 'active') {
                                    $value = optional($data)->$columnName == 1 ? 'Aktif' : 'Tidak Aktif';
                                } else {
                                    $value = optional($data)->$columnName;
                                }

                                $row[] = $value;
                            }
                            fputcsv($file, $row);
                        }
                    });
            } catch (\Exception $e) {
                // Tulis pesan error ke CSV jika terjadi kesalahan
                fputcsv($file, ['Error generating CSV: ' . $e->getMessage()]);
            } finally {
                fclose($file);
            }
        };

        return response()->stream($callback, 200, $headers);
    }



    /**
     * Mengekspor data kendaraan spesifik ke file PDF yang diformat
     * menyerupai template yang diberikan.
     *
     * @param  string  $kendaraanId ID dari kendaraan yang ingin diekspor.
     * @return \Illuminate\Http\Response|\Symfony\Component\HttpFoundation\StreamedResponse
     */
    public function exportSpecificKendaraanToPdf(Request $request, string $kendaraanId)
    {
        $this->authorizeExport();

        // Gunakan Eloquent dengan relations persis seperti showSpecificKendaraanData
        $kendaraan = \App\Models\Kendaraan::with([
            'sertifikasiKendaraan',
            'spesifikasiKendaraan',
            'uraianSumbuKendaraan',
        ])->find($kendaraanId);

        if (!$kendaraan) {
            abort(404, 'Kendaraan tidak ditemukan.');
        }

        // Ambil foto kendaraan (base64) dari pengujian terakhir
        $fotoBase64 = $this->getKendaraanPhotosBase64($kendaraanId);

        // F4 landscape: 330mm x 210mm
        $pdf = Pdf::loadView('kartu_induk_pdf', [
            'kendaraan'  => $kendaraan,
            'fotoBase64' => $fotoBase64,
        ]);

        $pdf->setPaper([0, 0, 935.43, 595.28], 'landscape');

        $fileName = 'kartu_induk_' . ($kendaraan->nomor_uji ?? $kendaraanId) . '_' . date('Ymd_His') . '.pdf';

        // Secara default PDF ditampilkan inline (preview) di browser. Hanya diunduh
        // sebagai file jika secara eksplisit diminta lewat query string ?download=1
        // (dipicu oleh tombol "Unduh PDF" pada modal preview).
        if ($request->boolean('download')) {
            return $pdf->download($fileName);
        }

        return $pdf->stream($fileName);
    }
    /**
     * Ambil paths foto kendaraan dari pengujian terakhir yang memiliki foto.
     * Mengembalikan real file paths.
     */
    private function getKendaraanPhotoPaths(string $kendaraanId): array
    {
        $pengujian = DB::table('pengujians')
            ->where('kendaraan_id', $kendaraanId)
            ->where(function ($q) {
                $q->whereNotNull('foto_depan')
                  ->orWhereNotNull('foto_belakang')
                  ->orWhereNotNull('foto_kanan')
                  ->orWhereNotNull('foto_kiri');
            })
            ->orderByDesc('created_at')
            ->first(['foto_depan', 'foto_belakang', 'foto_kanan', 'foto_kiri']);

        $result = ['foto_depan' => null, 'foto_belakang' => null, 'foto_kanan' => null, 'foto_kiri' => null];

        if (!$pengujian) {
            return $result;
        }

        foreach (array_keys($result) as $field) {
            $storedPath = $pengujian->$field ?? null;
            if (empty($storedPath)) {
                continue;
            }
            // Stored as 'storage/xxx/file.jpg' → public_path('storage/xxx/file.jpg')
            $realPath = public_path($storedPath);
            if (file_exists($realPath)) {
                $result[$field] = $realPath;
            }
        }

        return $result;
    }

    /**
     * Konversi foto ke base64 untuk digunakan di PDF blade.
     */
    private function getKendaraanPhotosBase64(string $kendaraanId): array
    {
        $paths = $this->getKendaraanPhotoPaths($kendaraanId);
        $result = ['foto_depan' => null, 'foto_belakang' => null, 'foto_kanan' => null, 'foto_kiri' => null];

        foreach ($paths as $field => $realPath) {
            if (!$realPath) {
                continue;
            }
            $ext = strtolower(pathinfo($realPath, PATHINFO_EXTENSION));
            $mime = in_array($ext, ['jpg', 'jpeg']) ? 'jpeg' : ($ext === 'png' ? 'png' : 'jpeg');
            $data = file_get_contents($realPath);
            if ($data !== false) {
                $result[$field] = 'data:image/' . $mime . ';base64,' . base64_encode($data);
            }
        }

        return $result;
    }

    /**
     * Export Kartu Induk Uji Berkala ke format Excel (.xlsx)
     * mengikuti template kartu induk resmi.
     * Menggunakan query Eloquent yang sama dengan view preview agar data selalu cocok.
     */
    public function exportKartuIndukExcel(string $kendaraanId)
    {
        $this->authorizeExport();

        // Gunakan Eloquent dengan relations persis seperti showSpecificKendaraanData
        // sehingga data yang di-export 100% sama dengan yang ditampilkan di view preview.
        $kendaraan = \App\Models\Kendaraan::with([
            'sertifikasiKendaraan',
            'spesifikasiKendaraan',
            'uraianSumbuKendaraan',
            'vehicleBrand',
            'vehicleVarianType',
        ])->find($kendaraanId);

        if (!$kendaraan) {
            abort(404, 'Kendaraan tidak ditemukan.');
        }

        // Shorthand untuk relasi agar kode lebih ringkas
        $spesifikasi  = $kendaraan->spesifikasiKendaraan;
        $sertifikasi  = $kendaraan->sertifikasiKendaraan;
        $sumbu        = $kendaraan->uraianSumbuKendaraan;

        // Helper: format tanggal
        $fmtDate = function ($val) {
            if (empty($val) || $val === '0000-00-00') return '';
            try { return \Carbon\Carbon::parse($val)->format('d-m-Y'); } catch (\Exception $e) { return ''; }
        };

        // Hitung berat kosong dari sumbu
        $beratKosong = ($sumbu->berat_sumbu_1 ?? 0)
            + ($sumbu->berat_sumbu_2 ?? 0)
            + ($sumbu->berat_sumbu_3 ?? 0)
            + ($sumbu->berat_sumbu_4 ?? 0)
            + ($sumbu->berat_sumbu_5 ?? 0);

        // Load template XLS
        $templateFile = base_path('export-template/kartu induk template BF79B251376 GDH321R HIACE PREMIUM 2025.xls');
        $reader = \PhpOffice\PhpSpreadsheet\IOFactory::createReaderForFile($templateFile);
        $spreadsheet = $reader->load($templateFile);
        $sheet = $spreadsheet->getActiveSheet();

        // ================================================================
        // URAIAN TENTANG KENDARAAN (dari tabel kendaraans)
        // ================================================================
        // Row 2: Judul (merged C2:R2)
        $sheet->setCellValue('C2', 'KARTU INDUK UJI BERKALA ' . strtoupper($kendaraan->keterangan_jenis_kendaraan ?? 'KENDARAAN BERMOTOR'));
        // Row 3: No. Uji (W3)
        $sheet->setCellValue('W3', $kendaraan->nomor_uji ?? '');
        // Row 5: Merek Pabrik
        $sheet->setCellValue('E5', $kendaraan->merk ?? '');
        // Row 6: Tipe
        $sheet->setCellValue('E6', $kendaraan->tipe ?? '');
        // Row 7: Jenis
        $sheet->setCellValue('E7', $kendaraan->keterangan_jenis_kendaraan ?? '');
        // Row 8: Tahun Pembuatan (merged E8:F8)
        $sheet->setCellValue('E8', $kendaraan->tahun ?? '');
        // Row 9: Tempat/Tgl Uji Pendaftaran (merged E9:G9)
        $sheet->setCellValue('E9', $fmtDate($kendaraan->tanggal_uji));
        // Row 10: Tempat/Tgl Uji Pertama (merged E10:G10)
        $sheet->setCellValue('E10', $fmtDate($kendaraan->tanggal_uji));
        // Row 11: Nomor Landasan / Rangka
        $sheet->setCellValue('E11', $kendaraan->nomor_rangka ?? '');
        // Row 12: Nomor Mesin
        $sheet->setCellValue('E12', $kendaraan->nomor_mesin ?? '');

        // ================================================================
        // URAIAN TENTANG KENDARAAN (dari spesifikasi_kendaraans)
        // ================================================================
        // Row 13: Jarak Sumbu Roda (dari uraian_sumbu_kendaraans)
        $sheet->setCellValue('F13', $sumbu->konfigurasi_sumbu_1 ?? '');
        $sheet->setCellValue('I13', $sumbu->konfigurasi_sumbu_2 ?? '');
        $sheet->setCellValue('L13', $sumbu->konfigurasi_sumbu_3 ?? '');
        // Row 14: Panjang Total
        $sheet->setCellValue('F14', $spesifikasi->dimensi_panjang ?? '');
        // Row 14: Bak Panjang (p) - kolom L14
        $sheet->setCellValue('L14', $spesifikasi->bak_panjang ?? '');
        // Row 14: Bak Tinggi (r) - kolom Q14
        $sheet->setCellValue('Q14', $spesifikasi->bak_tinggi ?? '');
        // Row 15: Lebar Total
        $sheet->setCellValue('F15', $spesifikasi->dimensi_lebar ?? '');
        // Row 15: Bak Lebar (q) - kolom L15
        $sheet->setCellValue('L15', $spesifikasi->bak_lebar ?? '');
        // Row 16: Tinggi Total
        $sheet->setCellValue('F16', $spesifikasi->dimensi_tinggi ?? '');

        // ================================================================
        // KEISTIMEWAAN (dari spesifikasi_kendaraans)
        // ================================================================
        // Row 6: Jenis karoseri (merged Q6:R6)
        $sheet->setCellValue('Q6', $spesifikasi->jenis_karoseri ?? '');
        // Row 7: Bahan utama (merged Q7:R7)
        $sheet->setCellValue('Q7', $spesifikasi->bahan_utama ?? '');
        // Row 8: Banyak tempat duduk
        $sheet->setCellValue('Q8', $spesifikasi->tempat_duduk ?? '');

        // ================================================================
        // SERTIFIKAT REGISTRASI UJI TIPE (dari sertifikasi_kendaraans)
        // ================================================================
        // Row 17: Nama APM (Q17)
        $sheet->setCellValue('Q17', $kendaraan->nama_importir ?? '');
        // Row 18: No. SRUT (merged Q18:R18)
        $sheet->setCellValue('Q18', $sertifikasi->sertifikat_registrasi_nomor ?? '');
        // Row 19: Tanggal SRUT (merged Q19:R19)
        $sheet->setCellValue('Q19', $fmtDate($sertifikasi->sertifikat_registrasi_tanggal ?? null));
        // Row 20: No. SUT / SK Rancang Bangun
        $sheet->setCellValue('Q20', $sertifikasi->sertifikat_rancang_nomor ?? '');
        // Row 21: Tanggal SUT (merged Q21:R21)
        $sheet->setCellValue('Q21', $fmtDate($sertifikasi->sertifikat_rancang_tanggal ?? null));
        // Row 22: Diterbitkan Oleh
        $sheet->setCellValue('Q22', $sertifikasi->sertifikat_registrasi_penerbit ?? '');
        // Row 23: APM atau Karoseri
        $sheet->setCellValue('Q23', $spesifikasi->nama_karoseri ?? '');
        // Row 24: R.O.H
        $sheet->setCellValue('Q24', $spesifikasi->roh ?? '');
        // Row 25: F.O.H
        $sheet->setCellValue('Q25', $spesifikasi->foh ?? '');
        // Row 27: Jarak Terendah
        $sheet->setCellValue('Q27', $spesifikasi->jarak_terendah ?? '');
        // Row 28: Isi Silinder (CC)
        $sheet->setCellValue('Q28', $spesifikasi->kubikasi_mesin ?? '');
        // Row 29: Daya motor penggerak (KW)
        $sheet->setCellValue('Q29', $spesifikasi->daya_mesin ?? '');
        // Row 30: Warna
        $sheet->setCellValue('Q30', $spesifikasi->warna_kabin ?? '');
        // Row 32-36: Kekuatan Sumbu 1-5 (dari uraian_sumbu_kendaraans)
        $sheet->setCellValue('Q32', $sumbu->daya_sumbu_1 ?? '');
        $sheet->setCellValue('Q33', $sumbu->daya_sumbu_2 ?? '');
        $sheet->setCellValue('Q34', $sumbu->daya_sumbu_3 ?? '');
        $sheet->setCellValue('Q35', $sumbu->daya_sumbu_4 ?? '');
        $sheet->setCellValue('Q36', $sumbu->daya_sumbu_5 ?? '');
        // Row 37: Tanggal Pembuatan Kartu Induk
        $sheet->setCellValue('R37', now()->format('d-m-Y'));

        // ================================================================
        // BERAT, DAYA ANGKUT, KELAS JALAN (dari spesifikasi_kendaraans)
        // ================================================================
        // Row 19: a. Jumlah berat yang diperbolehkan (JBB)
        $sheet->setCellValue('F19', $spesifikasi->jbb ?? '');
        // Row 20: b. Jumlah berat kombinasi yang diperbolehkan
        $sheet->setCellValue('F20', $spesifikasi->jumlah_berat_kombinasi_diizinkan ?? '');
        // Rows 21-25: c-g. Berat kendaraan sumbu 1-5 (dari uraian_sumbu_kendaraans)
        $sheet->setCellValue('F21', $sumbu->berat_sumbu_1 ?? '');
        $sheet->setCellValue('F22', $sumbu->berat_sumbu_2 ?? '');
        $sheet->setCellValue('F23', $sumbu->berat_sumbu_3 ?? '');
        $sheet->setCellValue('F24', $sumbu->berat_sumbu_4 ?? '');
        $sheet->setCellValue('F25', $sumbu->berat_sumbu_5 ?? '');
        // Row 26: h. Jumlah (Berat kosong) = SUM sumbu 1-5
        $sheet->setCellValue('F26', $beratKosong ?: '');
        // Row 27: i. Daya angkut orang
        $tempDuduk = (int)($spesifikasi->tempat_duduk ?? 0);
        $sheet->setCellValue('E27', $tempDuduk ?: '');
        $sheet->setCellValue('F27', $tempDuduk ? $tempDuduk * 60 : '');
        // Row 28: j. Daya angkut barang
        $sheet->setCellValue('F28', $spesifikasi->daya_angkut_barang ?? '');
        // Row 29: k. Jumlah berat yang diizinkan
        $sheet->setCellValue('F29', $spesifikasi->jumlah_berat_diizinkan ?? '');
        // Row 30: l. Jumlah berat kombinasi yang diizinkan
        $sheet->setCellValue('F30', $spesifikasi->jumlah_berat_kombinasi_diizinkan ?? '');
        // Row 31: m. Muatan sumbu yang paling berat (MST)
        $sheet->setCellValue('F31', $spesifikasi->muatan_sumbu_terberat ?? '');
        // Row 32: n. Kelas jalan yang terendah
        $sheet->setCellValue('F32', $spesifikasi->kelas_jalan ?? '');
        // Rows 33-37: o-s. Pemakaian ban sumbu 1-5 (dari uraian_sumbu_kendaraans)
        $sheet->setCellValue('E33', $sumbu->pemakaian_sumbu_1 ?? '');
        $sheet->setCellValue('E34', $sumbu->pemakaian_sumbu_2 ?? '');
        $sheet->setCellValue('E35', $sumbu->pemakaian_sumbu_3 ?? '');
        $sheet->setCellValue('E36', $sumbu->pemakaian_sumbu_4 ?? '');
        $sheet->setCellValue('E37', $sumbu->pemakaian_sumbu_5 ?? '');
        // Row 38: t. Konfigurasi sumbu roda
        $sheet->setCellValue('F38', $sumbu->konfigurasi_sumbu ?? '');

        // ================================================================
        // FOTO KENDARAAN (dari tabel pengujians)
        // ================================================================
        $photoPaths = $this->getKendaraanPhotoPaths($kendaraanId);
        $photoMap = [
            'foto_depan'    => 'T20',
            'foto_belakang' => 'W20',
            'foto_kanan'    => 'T27',
            'foto_kiri'     => 'W27',
        ];

        // Hapus semua drawing placeholder (kecuali logo B1) lalu insert foto asli
        $drawingCollection = $sheet->getDrawingCollection();
        $existingDrawings = iterator_to_array($drawingCollection);
        $drawingCollection->exchangeArray([]);
        foreach ($existingDrawings as $drawing) {
            if ($drawing->getCoordinates() === 'B1') {
                $drawingCollection->append($drawing);
            }
        }

        foreach ($photoMap as $field => $cell) {
            $realPath = $photoPaths[$field] ?? null;
            if (!$realPath || !file_exists($realPath)) {
                continue;
            }
            $drawing = new \PhpOffice\PhpSpreadsheet\Worksheet\Drawing();
            $drawing->setPath($realPath);
            $drawing->setCoordinates($cell);
            $drawing->setOffsetX(2);
            $drawing->setOffsetY(2);
            $drawing->setWidth(155);
            $drawing->setHeight(85);
            $drawing->setWorksheet($sheet);
        }

        // ================================================================
        // SHEET 2: BELAKANG1 (Buku Uji Berkala / Inspection History)
        // Sheet ini berisi riwayat pengujian dan harus diisi dengan data
        // kendaraan yang sedang di-export (bukan data template HIACE)
        // ================================================================
        $sheet2 = $spreadsheet->getSheetByName('BELAKANG1');
        if ($sheet2) {
            // --- C7: Jenis kendaraan ---
            $sheet2->setCellValue('C7', $kendaraan->keterangan_jenis_kendaraan ?? '');

            // --- AF7: No. Uji Berkala (merged AF7:AJ8) ---
            $sheet2->setCellValue('AF7', $kendaraan->nomor_uji ?? '');

            // --- Fuel type checkmark (B=Bensin, C=Solar, D=CNG/LPG, E=Listrik, F=Lain) ---
            // Kolom sesuai jenis_bahan_bakar_id dari spesifikasi_kendaraans
            // Tanda centang ditempatkan di row 8 pada kolom yang sesuai
            $fuelColMap = [1 => 'B', 2 => 'C', 3 => 'D', 4 => 'E', 5 => 'F'];
            $fuelId = (int)($spesifikasi->jenis_bahan_bakar_id ?? 0);
            if ($fuelId && isset($fuelColMap[$fuelId])) {
                $sheet2->setCellValue($fuelColMap[$fuelId] . '8', 'v');
            }

            // --- Row 10: Rekaman pengujian pertama/terbaru ---

            // B10: Tanggal Uji Kendaraan (gunakan tanggal_uji dari kendaraans)
            if (!empty($kendaraan->tanggal_uji) && $kendaraan->tanggal_uji !== '0000-00-00') {
                $tglUji = \Carbon\Carbon::parse($kendaraan->tanggal_uji)->timestamp;
                $excelDateUji = \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($tglUji);
                $sheet2->setCellValue('B10', $excelDateUji);
                $sheet2->getStyle('B10')->getNumberFormat()
                    ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);
            }

            // E10: Tanggal Tidak Berlaku Tanda Uji (gunakan tanggal_mati_uji)
            // Clear formula dari template terlebih dahulu, isi dengan data aktual
            if (!empty($kendaraan->tanggal_mati_uji) && $kendaraan->tanggal_mati_uji !== '0000-00-00') {
                $tglMati = \Carbon\Carbon::parse($kendaraan->tanggal_mati_uji)->timestamp;
                $excelDateMati = \PhpOffice\PhpSpreadsheet\Shared\Date::PHPToExcel($tglMati);
                $sheet2->setCellValue('E10', $excelDateMati);
                $sheet2->getStyle('E10')->getNumberFormat()
                    ->setFormatCode(\PhpOffice\PhpSpreadsheet\Style\NumberFormat::FORMAT_DATE_DDMMYYYY);
            }

            // J10: Catatan (nama kota/kabupaten sebagai tempat uji)
            $sheet2->setCellValue('J10', strtoupper($kendaraan->kabupaten ?? ''));

            // W10: Nomor Kendaraan (plat nomor)
            $sheet2->setCellValue('W10', $kendaraan->nomor_kendaraan ?? '');

            // AA10: Nama dan Alamat Pemilik Kendaraan
            $namaAlamat = implode("\n", array_filter([
                $kendaraan->nama_pemilik ?? '',
                trim(implode(' ', array_filter([
                    $kendaraan->alamat_pemilik ?? '',
                    $kendaraan->rt  ? 'RT' . ltrim($kendaraan->rt, '0')  : '',
                    $kendaraan->rw  ? 'RW' . ltrim($kendaraan->rw, '0')  : '',
                ]))),
                trim(implode(' ', array_filter([
                    strtoupper($kendaraan->kelurahan  ?? ''),
                    $kendaraan->kecamatan ? 'KEC.' . strtoupper($kendaraan->kecamatan) : '',
                    strtoupper($kendaraan->kabupaten  ?? ''),
                ]))),
            ]));
            $sheet2->setCellValue('AA10', $namaAlamat);
            $sheet2->getStyle('AA10')->getAlignment()->setWrapText(true);

            // Hapus sisa data dari baris 11 ke atas (jika ada data template yang tersisa)
            // (baris 11-21 adalah histori pengujian berikutnya, kosongkan)
            foreach (range(11, 21) as $row) {
                foreach (['B', 'E', 'J', 'R', 'W', 'AA'] as $col) {
                    if ($sheet2->getCell($col . $row)->getValue() !== null) {
                        $sheet2->setCellValue($col . $row, '');
                    }
                }
            }
        }

        // Simpan sebagai xlsx
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $fileName = 'kartu_induk_' . ($kendaraan->nomor_uji ?? $kendaraanId) . '_' . date('Ymd_His') . '.xlsx';
        $tempFile = tempnam(sys_get_temp_dir(), 'kartu_induk_');
        $writer->save($tempFile);

        return response()->download($tempFile, $fileName, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
    private function normalizeJenisName(string $value): string
    {
        $normalized = strtolower(trim($value));
        $normalized = str_replace('muatan', '', $normalized);
        $normalized = preg_replace('/\s+/', ' ', $normalized);

        return trim($normalized);
    }

    private function resolveJenisKendaraanIdFromVehicleType($vehicleTypeId, $fallbackId = null)
    {
        if (empty($vehicleTypeId)) {
            return $fallbackId;
        }

        $vehicleType = DB::table('DataVehicleType')
            ->where('vehicle_type_id', $vehicleTypeId)
            ->first(['vehicle_type_name']);

        if (!$vehicleType || empty($vehicleType->vehicle_type_name)) {
            return $fallbackId;
        }

        $target = $this->normalizeJenisName($vehicleType->vehicle_type_name);

        // 1) Exact normalized match
        $jenisList = DB::table('jenis_kendaraans')->get(['id', 'name']);
        foreach ($jenisList as $jenis) {
            if ($this->normalizeJenisName($jenis->name) === $target) {
                return $jenis->id;
            }
        }

        // 2) Fallback contains match
        foreach ($jenisList as $jenis) {
            $candidate = $this->normalizeJenisName($jenis->name);
            if (str_contains($target, $candidate) || str_contains($candidate, $target)) {
                return $jenis->id;
            }
        }

        return $fallbackId;
    }

    /**
     * Terapkan filter terpadu daftar "Semua Kendaraan" (asal, status + tanggal
     * acuan "Habis Uji", pencarian) ke query tabel kendaraans. Dipakai bersama
     * oleh showCombinedKendaraanData (list & count) dan export CSV kendaraan
     * (25 Des 2026) agar data unduhan = filter di layar.
     * $prefix: 'kendaraans.' untuk query bergabung (join), '' untuk single-table.
     */
    private function applyListFilters($query, Request $request, string $prefix = 'kendaraans.')
    {
        $asal = $request->input('asal_filter');
        if ($asal === 'Batu') {
            $asal = 'Kota Batu'; // opsi lama → ternormalisasi
        }
        $status = $request->input('status_filter');
        $search = $request->input('search');

        $tglRef = null;
        $tglHabis = $request->input('tanggal_habis_uji');
        if ($tglHabis) {
            try {
                $tglRef = Carbon::parse($tglHabis);
            } catch (\Throwable $e) {
                $tglRef = null;
            }
        }

        if ($asal && $asal !== 'all') {
            if ($asal === 'Luar Kota') {
                $query->where(function ($q) use ($prefix) {
                    $q->where($prefix . 'kabupaten', '!=', 'Kota Batu')
                        ->orWhereNull($prefix . 'kabupaten');
                });
            } else {
                $query->where($prefix . 'kabupaten', $asal);
            }
        }

        if ($status && $status !== 'all') {
            if ($status === 'Habis Uji') {
                if ($tglRef) {
                    $query->whereDate($prefix . 'tanggal_mati_uji', '<=', $tglRef);
                } else {
                    $query->where($prefix . 'tanggal_mati_uji', '<', Carbon::now());
                }
            } else if ($status === 'Aktif') {
                $query->where($prefix . 'tanggal_mati_uji', '>=', Carbon::now());
            } else if ($status === 'Non-aktif') {
                $query->where($prefix . 'status', 'Non-aktif');
            }
        }

        if ($search) {
            $query->where(function ($q) use ($search, $prefix) {
                $q->where($prefix . 'nomor_uji', 'like', '%' . $search . '%')
                    ->orWhere($prefix . 'nomor_kendaraan', 'like', '%' . $search . '%')
                    ->orWhere($prefix . 'nama_pemilik', 'like', '%' . $search . '%');
            });
        }
    }

    /**
     * Riwayat Uji per kendaraan — HALAMAN PENUH dari "Semua Kendaraan"
     * (halaman "Riwayat Layanan" lama dihapus 25 Des 2026). Riwayat
     * pengujian + hasil + foto kendaraan; preview hasil per baris lewat
     * modal (PengujianController@previewHasil) tanpa pindah halaman.
     */
    public function riwayatUji($kendaraanId)
    {
        $kendaraan = DB::table('kendaraans')->where('id', $kendaraanId)->first();
        abort_if(!$kendaraan, 404, 'Kendaraan tidak ditemukan.');

        $pengujians = DB::table('pengujians')
            ->leftJoin('pendaftarans', 'pengujians.pendaftaran_id', '=', 'pendaftarans.id')
            ->leftJoin('jenis_pengujians', 'pendaftarans.jenis_pengujian_id', '=', 'jenis_pengujians.id')
            ->leftJoin('users as verifikator', 'pengujians.pic_verifikator', '=', 'verifikator.id')
            ->where('pengujians.kendaraan_id', $kendaraanId)
            ->orderByDesc('pengujians.created_at')
            ->select(
                'pengujians.id',
                'pengujians.hasil_pengujian',
                'pengujians.created_at',
                'pendaftarans.tanggal_uji',
                'jenis_pengujians.name as jenis_layanan',
                'verifikator.nama_lengkap as nama_verifikator'
            )
            ->paginate(25);

        $agg = DB::table('pengujians')
            ->selectRaw('COUNT(*) as total, SUM(hasil_pengujian = 2) as lulus, SUM(hasil_pengujian = 1) as tidak_lulus, SUM(hasil_pengujian IS NULL OR hasil_pengujian = 3) as proses')
            ->where('kendaraan_id', $kendaraanId)
            ->first();

        // Foto pengujian TERAKHIR (maks 4 sudut: depan/belakang/kanan/kiri) — tampil di
        // kartu kiri (grid 2 kolom) halaman riwayat; foto per record lama via modal preview.
        $labels = ['foto_depan' => 'Depan', 'foto_belakang' => 'Belakang', 'foto_kanan' => 'Kanan', 'foto_kiri' => 'Kiri'];
        $fotoUrls = [];
        foreach ($this->getKendaraanPhotoPaths($kendaraanId) as $field => $realPath) {
            if (!$realPath) {
                continue;
            }
            $rel = ltrim(str_replace(public_path(), '', $realPath), '/\\');
            $fotoUrls[] = ['label' => $labels[$field], 'url' => asset($rel)];
        }

        return view('pages.masterKendaraan.riwayatUji', [
            'kendaraan' => $kendaraan,
            'pengujians' => $pengujians,
            'ringkasan' => $agg,
            'fotoUrls' => $fotoUrls,
        ]);
    }
}
