<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    /**
     * Primary key is a non-incrementing string (UUID).
     */
    public $incrementing = false;
    protected $keyType = 'string';
    /**
     * Nama tabel yang terkait dengan model ini.
     *
     * @var string
     */
    protected $table = 'pendaftarans';

    /**
     * Fields that are mass assignable.
     * These should match the keys validated in the controller's store() method.
     *
     * @var array<string>
     */
    protected $fillable = [
        'kendaraan_id',
        'tanggal_uji',
        'tanggal_mati_uji',
        'jenis_pengujian_id',
        'jenis_kendaraan_id',
        'ganti_kartu',
        'dikuasakan',
        'status_pendaftaran',
        'keterangan_ditolak',
        'nosuratkehilangan',
        'area_id',
        'active',
    ];

    /**
     * Cast date fields to Carbon instances so Blade can call ->format()
     *
     * @var array<string,string>
     */
    protected $casts = [
        'tanggal_uji' => 'date',
        'tanggal_mati_uji' => 'date',
    ];

    /**
     * Mendefinisikan relasi 'belongsTo' ke model Kendaraan.
     * Ini menghubungkan pendaftaran ke satu kendaraan.
     */
    public function kendaraan()
    {
        return $this->belongsTo(Kendaraan::class, 'kendaraan_id');
    }

    /**
     * Mendefinisikan relasi 'belongsTo' ke model JenisKendaraan.
     * Ini menghubungkan pendaftaran ke satu jenis kendaraan.
     */
    public function jenisKendaraan()
    {
        return $this->belongsTo(JenisKendaraan::class, 'jenis_kendaraan_id');
    }

    /**
     * Mendefinisikan relasi 'belongsTo' ke model JenisPengujian.
     * Ini menghubungkan pendaftaran ke satu jenis layanan pengujian.
     */
    public function jenisPengujian()
    {
        return $this->belongsTo(JenisPengujian::class, 'jenis_pengujian_id');
    }

    /**
     * Mendefinisikan relasi 'hasOne' ke model Queue.
     * Ini menghubungkan pendaftaran ke satu nomor antrian.
     */
    public function queue()
    {
        return $this->hasOne(Queue::class, 'pendaftaran_id');
    }

    /**
     * Relasi ke hasil pengujian untuk menentukan status lulus/tidak lulus.
     */
    public function pengujian()
    {
        return $this->hasOne(Pengujian::class, 'pendaftaran_id', 'id');
    }

    public function dataArea()
    {
        return $this->belongsTo(DataArea::class, 'area_id', 'area_id');
    }
}
