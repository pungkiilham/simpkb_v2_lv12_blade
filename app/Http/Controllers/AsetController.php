<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class AsetController extends Controller
{
    /**
     * Halaman cetak stiker QR untuk satu aset (print-friendly, tanpa auth tambahan
     * di luar middleware group route). Isi QR = teks "kode|nama|lokasi" agar
     * bisa discan aplikasi apa pun tanpa butuh login.
     */
    public function stiker(Asset $asset)
    {
        $content = implode('|', array_filter([
            $asset->kode_inventaris,
            $asset->nama,
            $asset->lokasi,
        ]));

        $renderer = new ImageRenderer(new RendererStyle(240), new SvgImageBackEnd());
        $qrSvg = (new Writer($renderer))->writeString($content);

        return view('aset.stiker', [
            'asset' => $asset,
            'qrSvg' => $qrSvg,
        ]);
    }
}
