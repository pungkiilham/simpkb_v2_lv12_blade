<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Constant extends Model
{
    // Hasil uji constants used across controllers and models
    public const HASIL_UJI_TIDAK_LULUS = 1;
    public const HASIL_UJI_LULUS = 2;

    public const PENGUJIAN = 'PENGUJIAN';
    public const NUMPANG_KELUAR = 'NUMPANG_KELUAR';
    public const MUTASI = 'MUTASI';
    public const PERUBAHAN = 'PERUBAHAN';
    public const CETAK_ULANG = 'CETAK_ULANG';
    public const REKOM = 'REKOM';

    public static function result()
    {
        return [
            1 => "Tidak Lulus",
            2 => "Lulus"
        ];
    }
}
