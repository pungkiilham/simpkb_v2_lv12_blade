<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\ConsumableItem;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Request;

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

    /** Halaman Perawatan Aset (jadwal time-based + riwayat + dokumentasi). */
    public function maintenance()
    {
        return view('livewire.aset.shells.maintenance-list');
    }

    /**
     * Export CSV laporan perawatan (filter sama dengan halaman: search,
     * status, jenis, bulan, asset). Privilege: view menu 39.
     */
    public function maintenanceExport(Request $request)
    {
        abort_unless(auth()->user()->canView(39), 403, 'Tidak punya hak akses laporan perawatan.');

        $q = \App\Models\AssetMaintenance::query()->with('asset');
        $this->applyMaintenanceFilters($q, $request);

        $filename = 'laporan-perawatan-aset-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($q) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // BOM UTF-8 agar Excel rapi
            fputcsv($out, [
                'Kode Aset', 'Nama Aset', 'Jenis', 'Judul Pekerjaan', 'Status',
                'Tanggal Jadwal', 'Tanggal Selesai', 'Pelaksana', 'Interval (bulan)',
                'Catatan Rencana', 'Catatan Pelaksanaan', 'Dibuat Oleh',
            ]);
            foreach ($q->orderByRaw("CASE status WHEN 'terjadwal' THEN 0 WHEN 'selesai' THEN 1 ELSE 2 END")
                    ->orderBy('tanggal_jadwal')->cursor() as $m) {
                fputcsv($out, [
                    $m->asset?->kode_inventaris ?? '-',
                    $m->asset?->nama ?? '-',
                    $m->jenis_label,
                    $m->judul,
                    $m->status_label,
                    $m->tanggal_jadwal?->format('d/m/Y') ?? '-',
                    $m->tanggal_selesai?->format('d/m/Y') ?? '-',
                    $m->pelaksana ?? '-',
                    $m->interval_bulan > 0 ? $m->interval_bulan : 'sekali',
                    $m->catatan_rencana ?? '-',
                    $m->catatan_pelaksanaan ?? '-',
                    $m->user?->nama_lengkap ?? '-',
                ]);
            }
            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Filter bersama halaman & export. */
    private function applyMaintenanceFilters($q, Request $request)
    {
        if ($request->filled('search')) {
            $s = $request->string('search')->toString();
            $q->where(function ($w) use ($s) {
                $w->where('judul', 'like', "%{$s}%")
                    ->orWhere('pelaksana', 'like', "%{$s}%")
                    ->orWhereHas('asset', function ($a) use ($s) {
                        $a->where('nama', 'like', "%{$s}%")
                            ->orWhere('kode_inventaris', 'like', "%{$s}%");
                    });
            });
        }
        if ($request->filled('status') && in_array($request->input('status'), ['terjadwal', 'selesai', 'batal'], true)) {
            $q->where('status', $request->input('status'));
        }
        if ($request->filled('jenis') && in_array($request->input('jenis'), ['rutin', 'perbaikan', 'inspeksi'], true)) {
            $q->where('jenis', $request->input('jenis'));
        }
        if ($request->filled('bulan') && preg_match('/^\d{4}-\d{2}$/', (string) $request->input('bulan'))) {
            $q->whereDate('tanggal_jadwal', 'like', $request->input('bulan') . '%');
        }
        if ($request->filled('asset') && \App\Models\Asset::find($request->input('asset'))) {
            $q->where('asset_id', $request->input('asset'));
        }
    }

    public function assetShow(Asset $asset)
    {
        return view('aset.detail', [
            'asset' => $asset->load([
                'custodian',
                'photos',
                'histories.user',
                'maintenances.photos',
                'maintenances.user',
            ]),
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
