<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\ConsumableItem;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class AsetController extends Controller
{
    // Shell Blade + island Livewire (pola terbukti di codebase ini: full-page
    // component tanpa layout jatuh ke default View [app] yang tidak ada).

    public function assetList()
    {
        return view('livewire.aset.shells.asset-list');
    }

    public function assetCreate()
    {
        return view('livewire.aset.shells.asset-form');
    }

    public function assetEdit(Asset $asset)
    {
        return view('livewire.aset.shells.asset-form', ['assetId' => $asset->id]);
    }

    public function consumableList()
    {
        return view('livewire.aset.shells.consumable-list');
    }

    public function consumableCreate()
    {
        return view('livewire.aset.shells.consumable-form');
    }

    public function consumableEdit(ConsumableItem $consumable)
    {
        return view('livewire.aset.shells.consumable-form', ['itemId' => $consumable->id]);
    }

    public function mutasi()
    {
        return view('livewire.aset.shells.mutasi-list');
    }

    public function archive()
    {
        return view('livewire.aset.shells.archive-list');
    }

    public function assetShow(Asset $asset)
    {
        return view('aset.detail', [
            'asset' => $asset->load(['custodian', 'photos', 'histories.user']),
        ]);
    }

    /**
     * Halaman cetak stiker QR untuk satu aset (print-friendly). Isi QR = teks
     * "kode|nama|lokasi" agar bisa discan aplikasi apa pun tanpa butuh login.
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
