<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kendaraan extends Model
{
    use HasFactory;

    protected $keyType = 'string';
    public $incrementing = false;
    protected $table = 'kendaraans';

    // Kolom yang dapat diisi secara massal. Tambahkan sesuai kebutuhan aplikasi Anda.
    protected $fillable = [
        'id',
        'nomor_uji',
        'nomor_kendaraan',
        'jenis_pemilik_id',
        'nama_pemilik',
        'jenis_identitas',
        'nomor_identitas',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat_pemilik',
        'rt',
        'rw',
        'kelurahan',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'awal_pakai',
        'tahun',
        'nomor_mesin',
        'nomor_rangka',
        'nomor_wa',
        'jenis_kendaraan_id',
        'keterangan_jenis_kendaraan',
        'status',
        'merk',
        'tipe',
        'varian_kendaraan',
        'nama_importir',
        'tanggal_uji',
        'tanggal_mati_uji',
        'tanggal_stnk',
        'active',
        // 9 foreign key fields yang baru
        'kelasjalan_id',
        'fuel_id',
        'vehicle_brand_id',
        'vehicle_type_id',
        'vehicle_varian_type_id',
        'vehicle_varian_id',
        'vehicle_sub_id',
        'user_id',
        'area_id'
    ];

    // Jika Anda memiliki relasi, Anda bisa menentukannya di sini. Contoh:
    public function jenisPemilik()
    {
        return $this->belongsTo(JenisPemilik::class, 'jenis_pemilik_id');
    }

    public function jenisKendaraan()
    {
        return $this->belongsTo(JenisKendaraan::class, 'jenis_kendaraan_id');
    }

    /**
     * Relasi ke DataKelasJalan
     */
    public function kelasJalan()
    {
        return $this->belongsTo(DataKelasJalan::class, 'kelasjalan_id', 'kelasjalan_id');
    }

    /**
     * Relasi ke DataFuel
     */
    public function fuel()
    {
        return $this->belongsTo(DataFuel::class, 'fuel_id', 'fuel_id');
    }

    /**
     * Relasi ke DataBrand
     */
    public function vehicleBrand()
    {
        return $this->belongsTo(DataBrand::class, 'vehicle_brand_id', 'vehicle_brand_id');
    }

    /**
     * Relasi ke DataVehicleType
     */
    public function vehicleType()
    {
        return $this->belongsTo(DataVehicleType::class, 'vehicle_type_id', 'vehicle_type_id');
    }

    /**
     * Relasi ke DataVarianType
     */
    public function vehicleVarianType()
    {
        return $this->belongsTo(DataVarianType::class, 'vehicle_varian_type_id', 'vehicle_varian_type_id');
    }

    /**
     * Relasi ke VarianData
     */
    public function vehicleVarian()
    {
        return $this->belongsTo(VarianData::class, 'vehicle_varian_id', 'vehicle_varian_id');
    }

    /**
     * Relasi ke DataSubVehicle
     */
    public function vehicleSub()
    {
        return $this->belongsTo(DataSubVehicle::class, 'vehicle_sub_id', 'vehicle_sub_id');
    }

    /**
     * Relasi ke DataUser (Pegawai)
     */
    public function user()
    {
        return $this->belongsTo(DataUser::class, 'user_id', 'user_id');
    }

    /**
     * Relasi ke DataArea
     */
    public function area()
    {
        return $this->belongsTo(DataArea::class, 'area_id', 'area_id');
    }

    /**
     * Relasi ke SertifikasiKendaraan
     */
    public function sertifikasiKendaraan()
    {
        return $this->hasOne(SertifikasiKendaraan::class, 'kendaraan_id', 'id');
    }

    /**
     * Relasi ke SpesifikasiKendaraan
     */
    public function spesifikasiKendaraan()
    {
        return $this->hasOne(SpesifikasiKendaraan::class, 'kendaraan_id', 'id');
    }

    /**
     * Relasi ke UraianSumbuKendaraan
     */
    public function uraianSumbuKendaraan()
    {
        return $this->hasOne(UraianSumbuKendaraan::class, 'kendaraan_id', 'id');
    }

    /**
     * Static method to get one kendaraan record by ID
     * Used by DataPengujian model
     */
    public static function get_one($kendaraan_id)
    {
        return self::find($kendaraan_id);
    }

    /**
     * Scope a query to include all necessary joins and select specific columns for detailed vehicle data.
     * This scope mirrors the complex query used in show, edit, and export methods.
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @return \Illuminate\Database\Eloquent\Builder
     */
    // public function scopeWithAllDetails($query)
    // {
    //     return $query->select(
    //         'kendaraans.*', // Mengambil semua kolom dari tabel 'kendaraans'
    //         'kendaraans.id as kendaraan_id', // Alias ID kendaraan utama untuk konsistensi dengan contoh Anda
    //         // Sertifikasi Kendaraan
    //         'sertifikasi_kendaraans.sertifikat_registrasi_nomor',
    //         'sertifikasi_kendaraans.sertifikat_registrasi_penerbit',
    //         'sertifikasi_kendaraans.sertifikat_registrasi_tanggal',
    //         'sertifikasi_kendaraans.sertifikat_uji_nomor',
    //         'sertifikasi_kendaraans.sertifikat_uji_penerbit',
    //         'sertifikasi_kendaraans.sertifikat_uji_tanggal',
    //         'sertifikasi_kendaraans.sertifikat_rancang_nomor',
    //         'sertifikasi_kendaraans.sertifikat_rancang_penerbit',
    //         'sertifikasi_kendaraans.sertifikat_rancang_tanggal',
    //         // Spesifikasi Kendaraan
    //         'spesifikasi_kendaraans.kubikasi_mesin',
    //         'spesifikasi_kendaraans.daya_mesin',
    //         'spesifikasi_kendaraans.jenis_bahan_bakar_id',
    //         'spesifikasi_kendaraans.dimensi_panjang',
    //         'spesifikasi_kendaraans.dimensi_lebar',
    //         'spesifikasi_kendaraans.dimensi_tinggi',
    //         'spesifikasi_kendaraans.bak_panjang',
    //         'spesifikasi_kendaraans.bak_lebar',
    //         'spesifikasi_kendaraans.bak_tinggi',
    //         'spesifikasi_kendaraans.nama_karoseri',
    //         'spesifikasi_kendaraans.warna_kabin',
    //         'spesifikasi_kendaraans.warna_bak',
    //         'spesifikasi_kendaraans.roh',
    //         'spesifikasi_kendaraans.foh',
    //         'spesifikasi_kendaraans.jarak_terendah',
    //         'spesifikasi_kendaraans.jenis_karoseri',
    //         'spesifikasi_kendaraans.bahan_utama',
    //         'spesifikasi_kendaraans.tempat_duduk',
    //         'spesifikasi_kendaraans.kapasitas_berdiri',
    //         'spesifikasi_kendaraans.berat_kosong',
    //         'spesifikasi_kendaraans.jumlah_berat_diizinkan',
    //         'spesifikasi_kendaraans.muatan_sumbu_terberat',
    //         'spesifikasi_kendaraans.jumlah_berat_kombinasi_diizinkan',
    //         'spesifikasi_kendaraans.daya_angkut_barang',
    //         'spesifikasi_kendaraans.kelas_jalan',
    //         'spesifikasi_kendaraans.mst',
    //         'spesifikasi_kendaraans.ukuran_qr',
    //         'spesifikasi_kendaraans.ukuran_p1',
    //         'spesifikasi_kendaraans.ukuran_p2',
    //         // Uraian Sumbu
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu',
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu_1',
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu_2',
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu_3',
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu_4',
    //         'uraian_sumbu_kendaraans.konfigurasi_sumbu_5',
    //         'uraian_sumbu_kendaraans.berat_sumbu_1',
    //         'uraian_sumbu_kendaraans.berat_sumbu_2',
    //         'uraian_sumbu_kendaraans.berat_sumbu_3',
    //         'uraian_sumbu_kendaraans.berat_sumbu_4',
    //         'uraian_sumbu_kendaraans.berat_sumbu_5',
    //         'uraian_sumbu_kendaraans.berat_sumbu_6',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_1',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_2',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_3',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_4',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_5',
    //         'uraian_sumbu_kendaraans.pemakaian_sumbu_6',
    //         'uraian_sumbu_kendaraans.daya_sumbu_1',
    //         'uraian_sumbu_kendaraans.daya_sumbu_2',
    //         'uraian_sumbu_kendaraans.daya_sumbu_3',
    //         'uraian_sumbu_kendaraans.daya_sumbu_4',
    //         'uraian_sumbu_kendaraans.daya_sumbu_5',
    //         'uraian_sumbu_kendaraans.daya_sumbu_6'
    //     )
    //     ->leftJoin('sertifikasi_kendaraans', 'kendaraans.id', '=', 'sertifikasi_kendaraans.kendaraan_id')
    //     ->leftJoin('spesifikasi_kendaraans', 'kendaraans.id', '=', 'spesifikasi_kendaraans.kendaraan_id')
    //     ->leftJoin('uraian_sumbu_kendaraans', 'kendaraans.id', '=', 'uraian_sumbu_kendaraans.kendaraan_id');
    // }

    /**
     * Validasi kelengkapan data kendaraan untuk pendaftaran
     * Returns array dengan 'valid' (boolean) dan 'missing_fields' (array of field names)
     */
    public function validateCompletenessForRegistration()
    {
        $missingFields = [];

        // Data Kendaraan
        if (empty($this->nomor_uji)) $missingFields[] = 'Nomor Uji';
        if (empty($this->nomor_kendaraan)) $missingFields[] = 'Nomor Kendaraan';
        if (empty($this->nomor_mesin)) $missingFields[] = 'Nomor Mesin';
        if (empty($this->nomor_rangka)) $missingFields[] = 'Nomor Rangka';
        if (empty($this->vehicle_type_id)) $missingFields[] = 'Jenis Kendaraan';
        if (empty($this->vehicle_sub_id)) $missingFields[] = 'Sub Jenis Kendaraan';
        if (empty($this->vehicle_brand_id)) $missingFields[] = 'Merek (DataBrand)';
        if (empty($this->vehicle_varian_type_id)) $missingFields[] = 'Tipe (DataVarianType)';
        if (empty($this->vehicle_varian_id)) $missingFields[] = 'Varian Data (VarianData)';
        if (empty($this->kabupaten)) $missingFields[] = 'Asal Kendaraan';
        if (empty($this->tanggal_mati_uji)) $missingFields[] = 'Tanggal Mati Uji';

        // Kemampuan Kendaraan - check via relation
        $spesifikasi = $this->spesifikasiKendaraan;
        if ($spesifikasi) {
            if (is_null($spesifikasi->jbb) || $spesifikasi->jbb === '') $missingFields[] = 'JBB / Berat Kosong (Kg)';
            if (is_null($spesifikasi->muatan_sumbu_terberat) || $spesifikasi->muatan_sumbu_terberat === '') $missingFields[] = 'JBI (Kg)';
            if (is_null($spesifikasi->tempat_duduk) || $spesifikasi->tempat_duduk === '') $missingFields[] = 'Daya Angkut Orang';
            if (is_null($spesifikasi->daya_angkut_barang) || $spesifikasi->daya_angkut_barang === '') $missingFields[] = 'Daya Angkut Barang (Kg)';
            if (is_null($spesifikasi->mst) || $spesifikasi->mst === '') $missingFields[] = 'MST';

            // Spesifikasi Kendaraan
            if (is_null($spesifikasi->daya_mesin) || $spesifikasi->daya_mesin === '') $missingFields[] = 'Daya Mesin (PS/KW)';
            if (is_null($spesifikasi->dimensi_panjang) || $spesifikasi->dimensi_panjang === '') $missingFields[] = 'Dimensi Panjang (mm)';
            if (is_null($spesifikasi->dimensi_lebar) || $spesifikasi->dimensi_lebar === '') $missingFields[] = 'Dimensi Lebar (mm)';
            if (is_null($spesifikasi->dimensi_tinggi) || $spesifikasi->dimensi_tinggi === '') $missingFields[] = 'Dimensi Tinggi (mm)';
            if (is_null($spesifikasi->bak_panjang) || $spesifikasi->bak_panjang === '') $missingFields[] = 'Bak Panjang (mm)';
            if (is_null($spesifikasi->bak_lebar) || $spesifikasi->bak_lebar === '') $missingFields[] = 'Bak Lebar (mm)';
            if (is_null($spesifikasi->bak_tinggi) || $spesifikasi->bak_tinggi === '') $missingFields[] = 'Bak Tinggi (mm)';
            if (is_null($spesifikasi->roh) || $spesifikasi->roh === '') $missingFields[] = 'ROH / Belakang (mm)';
            if (is_null($spesifikasi->foh) || $spesifikasi->foh === '') $missingFields[] = 'FOH / Depan (mm)';
            if (is_null($spesifikasi->jarak_terendah) || $spesifikasi->jarak_terendah === '') $missingFields[] = 'Jarak Terendah (mm)';
        } else {
            $missingFields[] = 'Data Spesifikasi Kendaraan belum diisi';
        }

        if (empty($this->kelasjalan_id)) $missingFields[] = 'Kelas Jalan';
        if (empty($this->fuel_id)) $missingFields[] = 'Jenis Bahan Bakar';

        // Uraian Sumbu - check via relation
        $uraianSumbu = $this->uraianSumbuKendaraan;
        if ($uraianSumbu) {
            if (is_null($uraianSumbu->jumlah_sumbu) || $uraianSumbu->jumlah_sumbu === '') $missingFields[] = 'Jumlah Sumbu';
            if (is_null($uraianSumbu->konfigurasi_sumbu_1) || $uraianSumbu->konfigurasi_sumbu_1 === '') $missingFields[] = 'Konfigurasi Jarak Sumbu I-II (mm)';
            if (is_null($uraianSumbu->berat_sumbu_1) || $uraianSumbu->berat_sumbu_1 === '') $missingFields[] = 'Berat Kendaraan Sumbu I (Kg)';
            if (empty($uraianSumbu->pemakaian_sumbu_1)) $missingFields[] = 'Pemakaian Sumbu Ban I';
            if (is_null($uraianSumbu->daya_sumbu_1) || $uraianSumbu->daya_sumbu_1 === '') $missingFields[] = 'Daya Dukung Sesuai Pabrik Sumbu I (Kg)';
        } else {
            $missingFields[] = 'Data Uraian Sumbu belum diisi';
        }

        return [
            'valid' => empty($missingFields),
            'missing_fields' => $missingFields
        ];
    }
}
