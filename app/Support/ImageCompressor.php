<?php

namespace App\Support;

/**
 * Normalisasi foto upload pengujian (kebijakan owner 18 Des 2026):
 * setiap foto yang diupload WAJIB dikompres + di-resize agar sisi terpanjang <= 300 px
 * (bounding box 300x300, rasio aspek dipertahankan supaya tidak distorsi),
 * lalu disimpan sebagai JPEG quality 80.
 *
 * Catatan batas (diteruskan ke log controller):
 * - HEIC/HEIF tidak bisa didecode GD di server (tanpa imagick) -> file asli disimpan,
 *   diberi catatan agar admin tahu. Konsumer (BLUE) tetap menerima BLOB apa adanya saat sync.
 * - EXIF orientation (foto iPhone) diperbaiki sebelum resize.
 * - PNG/GIF transparan di-flatten ke putih (hasil JPEG).
 */
class ImageCompressor
{
    public const MAX_DIM = 300;
    public const QUALITY = 80;

    /** Mime yang bisa diproses GD di server ini. */
    private const RESIZABLE = [
        'image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'image/gif',
    ];

    /**
     * @return array{contents:string, ext:string, resized:bool, reason:?string}|null
     *         null = tidak bisa diproses; pemanggil fallback ke file asli.
     */
    public static function normalizeForUpload(string $tmpPath, ?string $mime, int $maxDim = self::MAX_DIM): ?array
    {
        $mime = $mime ?: '';
        if (!in_array($mime, self::RESIZABLE, true)) {
            return null;
        }

        $info = @getimagesize($tmpPath);
        if ($info === false) {
            return null;
        }

        $src = self::open($info['mime'], $tmpPath);
        if ($src === false) {
            return null;
        }

        // Perbaiki orientasi EXIF (khusus JPEG) supaya hasil tidak miring/terbalik.
        if ($info['mime'] === 'image/jpeg' || $info['mime'] === 'image/jpg') {
            $src = self::applyOrientation($src, $tmpPath) ?: $src;
        }

        $w = imagesx($src);
        $h = imagesy($src);
        $longest = max($w, $h);

        if ($longest > $maxDim) {
            $ratio = $maxDim / $longest;
            $nw = max(1, (int) round($w * $ratio));
            $nh = max(1, (int) round($h * $ratio));
        } else {
            $nw = $w;
            $nh = $h;
        }

        $dst = imagecreatetruecolor($nw, $nh);
        // Flatten transparansi ke putih (JPEG tidak punya alpha).
        $white = imagecolorallocate($dst, 255, 255, 255);
        imagefilledrectangle($dst, 0, 0, $nw, $nh, $white);
        imagecopyresampled($dst, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);

        ob_start();
        imagejpeg($dst, null, self::QUALITY);
        $contents = (string) ob_get_clean();
        imagedestroy($dst);
        imagedestroy($src);

        if ($contents === '') {
            return null;
        }

        return [
            'contents' => $contents,
            'ext' => 'jpg',
            'resized' => $longest > $maxDim,
            'reason' => null,
        ];
    }

    private static function open(string $mime, string $path)
    {
        switch ($mime) {
            case 'image/jpeg':
            case 'image/jpg':
                return @imagecreatefromjpeg($path);
            case 'image/png':
                return @imagecreatefrompng($path);
            case 'image/webp':
                return function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($path) : false;
            case 'image/gif':
                return @imagecreatefromgif($path);
            default:
                return false;
        }
    }

    private static function applyOrientation($img, string $path)
    {
        $exif = @exif_read_data($path);
        if (!$exif || empty($exif['Orientation'])) {
            return $img;
        }
        switch ((int) $exif['Orientation']) {
            case 3:
                return @imagerotate($img, 180, 0) ?: $img;
            case 6:
                return @imagerotate($img, -90, 0) ?: $img;
            case 8:
                return @imagerotate($img, 90, 0) ?: $img;
            default:
                return $img;
        }
    }
}
