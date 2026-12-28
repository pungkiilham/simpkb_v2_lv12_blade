<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * UpdateLog (28 Des 2026) — kartu "Log Perubahan Sistem" di Halaman Vendor.
 * Riwayat perubahan/update SIM PKB supaya dapat ditraceback dari dalam app
 * (prod & staging). Diisi lewat migration seed tiap rilis/promosi.
 */
class UpdateLog extends Model
{
    protected $table = 'update_logs';

    protected $fillable = ['tanggal', 'kategori', 'judul', 'deskripsi', 'oleh'];

    protected $casts = ['tanggal' => 'date'];
}