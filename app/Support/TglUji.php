<?php

namespace App\Support;

/**
 * Helper parsing tanggal legacy tabel datapengujian (28 Des 2026).
 *
 * Kolom `tgluji` VARCHAR dengan format campuran (8 karakter: ddmmyyyy /
 * mmddyyyy / yyyymmdd). Query aplikasi BLUE mengurutkan/menyaring pakai
 * ekspresi CASE + STR_TO_DATE yang sama — diletakkan di satu tempat supaya
 * History BLUE (menu) dan command arsip konsisten dengan semantics BLUE.
 */
class TglUji
{
    public const PARSE_SQL = "CASE WHEN LENGTH(tgluji) = 8 THEN CASE "
        . "WHEN STR_TO_DATE(tgluji, '%d%m%Y') IS NOT NULL THEN STR_TO_DATE(tgluji, '%d%m%Y') "
        . "WHEN STR_TO_DATE(tgluji, '%m%d%Y') IS NOT NULL THEN STR_TO_DATE(tgluji, '%m%d%Y') "
        . "WHEN STR_TO_DATE(tgluji, '%Y%m%d') IS NOT NULL THEN STR_TO_DATE(tgluji, '%Y%m%d') "
        . "ELSE NULL END ELSE NULL END";
}