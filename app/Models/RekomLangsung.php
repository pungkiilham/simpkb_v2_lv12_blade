<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * RekomLangsung (29 Des 2026) — log aksi fitur Rekom Langsung (vendor-only).
 * Sumber tabel riwayat di halaman + ekspor Excel.
 */
class RekomLangsung extends Model
{
    protected $table = 'rekom_langsungs';

    protected $fillable = [
        'user_id', 'user_name', 'kendaraan_id', 'nopol', 'nouji', 'nama_pemilik',
        'jenis_pengujian_id', 'jenis_label', 'area_code_tujuan',
        'aksi', 'success', 'message', 'response_json',
    ];

    protected $casts = [
        'success' => 'boolean',
    ];
}