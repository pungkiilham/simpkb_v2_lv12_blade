<?php

namespace App\Livewire\Aset;

use App\Models\Asset;
use App\Models\AssetHistory;
use App\Models\AssetPhoto;
use App\Support\ImageCompressor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

/**
 * Form tambah/edit aset + galeri foto (maks 10 foto, masing-masing
 * dikompres+resize <=600px — keputusan owner 21 Des 2026).
 * Hak tulis berbasis privilege menu 33.
 */
class AssetForm extends Component
{
    use WithFileUploads;
    use HasAsetPermission;

    public const MAX_PHOTOS = 10;
    public const PHOTO_MAX_DIM = 600;

    public ?string $assetId = null;

    public string $kode_inventaris = '';
    public string $nama = '';
    public string $kategori = '';
    public string $merek = '';
    public string $tipe = '';
    public string $no_seri = '';
    public string $lokasi = '';
    public string $tanggal_perolehan = '';
    public string $harga_perolehan = '';
    public string $kondisi = 'baek';
    public string $status = 'aktif';
    public ?int $custodian_id = null;
    public $fotos = [];            // array TemporaryUploadedFile (input multiple)
    public $deletePhotoIds = [];   // id asset_photos yang dicentang hapus
    public array $existingPhotos = []; // ['id' =>, 'path' =>]
    public string $catatan = '';

    public $message = null;
    public $messageType = 'success';

    public function mount()
    {
        $routeAsset = request()->route('asset');
        $id = $this->assetId ?: ($routeAsset ? $routeAsset->id : null);
        $this->assetId = $id;
        if ($id) {
            $a = Asset::with('photos')->findOrFail($id);
            $this->kode_inventaris = $a->kode_inventaris;
            $this->nama = $a->nama;
            $this->kategori = (string) $a->kategori;
            $this->merek = (string) $a->merek;
            $this->tipe = (string) $a->tipe;
            $this->no_seri = (string) $a->no_seri;
            $this->lokasi = (string) $a->lokasi;
            $this->tanggal_perolehan = (string) $a->tanggal_perolehan;
            $this->harga_perolehan = (string) $a->harga_perolehan;
            $this->kondisi = $a->kondisi;
            $this->status = $a->status;
            $this->custodian_id = $a->custodian_id;
            $this->catatan = (string) $a->catatan;
            $this->existingPhotos = $a->photos->map(fn ($p) => ['id' => $p->id, 'path' => $p->path])->all();
        }
    }

    public function updatedFotos($value)
    {
        $this->validate([
            'fotos' => 'nullable|array|max:' . self::MAX_PHOTOS,
            'fotos.*' => 'image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ], [
            'fotos.max' => 'Maksimal ' . self::MAX_PHOTOS . ' foto per aset.',
        ]);
    }

    public function save()
    {
        if (!$this->canWrite(33)) {
            $this->message = 'Anda tidak punya hak tambah/ubah aset.';
            $this->messageType = 'error';
            return;
        }

        $this->validate([
            'kode_inventaris' => 'nullable|string|max:50',
            'nama' => 'required|string|max:150',
            'kategori' => 'nullable|string|max:80',
            'lokasi' => 'nullable|string|max:120',
            'tanggal_perolehan' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric|min:0',
            'kondisi' => 'required|in:baek,kurang,rusak,hilang',
            'status' => 'required|in:aktif,servis,pensiun',
            'fotos' => 'nullable|array|max:' . self::MAX_PHOTOS,
            'fotos.*' => 'image|mimes:jpeg,png,webp,heic,heif|max:20480',
        ], [
            'nama.required' => 'Nama aset wajib diisi.',
            'kondisi.required' => 'Kondisi wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
            'fotos.max' => 'Maksimal ' . self::MAX_PHOTOS . ' foto per aset.',
        ]);

        // batas total foto = existing (yang tidak dihapus) + baru
        $keepExisting = count($this->existingPhotos) - count($this->deletePhotoIds);
        if ($keepExisting + count($this->fotos) > self::MAX_PHOTOS) {
            $this->message = 'Total foto melebihi ' . self::MAX_PHOTOS . ' (existing ' . $keepExisting . ' + baru ' . count($this->fotos) . ').';
            $this->messageType = 'error';
            return;
        }

        $data = [
            'nama' => $this->nama,
            'kategori' => $this->kategori ?: null,
            'merek' => $this->merek ?: null,
            'tipe' => $this->tipe ?: null,
            'no_seri' => $this->no_seri ?: null,
            'lokasi' => $this->lokasi ?: null,
            'tanggal_perolehan' => $this->tanggal_perolehan ?: null,
            'harga_perolehan' => $this->harga_perolehan !== '' ? $this->harga_perolehan : null,
            'kondisi' => $this->kondisi,
            'status' => $this->status,
            'custodian_id' => $this->custodian_id,
            'catatan' => $this->catatan ?: null,
        ];

        if ($this->assetId) {
            $asset = Asset::findOrFail($this->assetId);
            $data['kode_inventaris'] = $this->kode_inventaris ?: $asset->kode_inventaris;
        } else {
            $data['kode_inventaris'] = $this->kode_inventaris ?: $this->generateKode();
            $asset = new Asset($data);
            $asset->id = (string) Str::uuid();
        }
        $asset->fill(array_diff_key($data, ['kode_inventaris' => 1]));
        if (!$this->assetId) {
            $asset->kode_inventaris = $data['kode_inventaris'];
        }
        $asset->save();

        // hapus foto yang dicentang
        foreach ($this->deletePhotoIds as $pid) {
            $p = AssetPhoto::where('id', $pid)->where('asset_id', $asset->id)->first();
            if ($p) {
                Storage::disk('public')->delete($p->path);
                $p->delete();
            }
        }

        // tambah foto baru: compress resize <=600px
        $pos = AssetPhoto::where('asset_id', $asset->id)->max('position') ?? 0;
        foreach ((array) $this->fotos as $foto) {
            if (!$foto) continue;
            $tmp = $foto->getRealPath();
            $norm = ImageCompressor::normalizeForUpload($tmp, $foto->getMimeType(), self::PHOTO_MAX_DIM);
            $contents = $norm ? $norm['contents'] : (string) file_get_contents($tmp);
            $ext = $norm['ext'] ?? 'jpg';
            $path = 'assets_photos/' . Str::uuid() . '-' . time() . '.' . $ext;
            Storage::disk('public')->put($path, $contents);
            $pos++;
            $ph = new AssetPhoto(['asset_id' => $asset->id, 'path' => $path, 'position' => $pos]);
            $ph->id = (string) Str::uuid();
            $ph->save();
        }
        $this->reset('fotos', 'deletePhotoIds');

        AssetHistory::create([
            'asset_id' => $asset->id,
            'aksi' => $this->assetId ? 'updated' : 'created',
            'snapshot' => $asset->only(['kode_inventaris', 'nama', 'kategori', 'lokasi', 'kondisi', 'status']),
            'user_id' => auth()->id(),
        ]);

        $this->message = $this->assetId ? 'Aset diperbarui.' : 'Aset ' . $asset->kode_inventaris . ' ditambahkan.';
        $this->messageType = 'success';

        session()->flash('success', $this->message);
        return $this->redirect(route('aset.index'));
    }

    private function generateKode(): string
    {
        $year = now()->format('Y');
        $last = Asset::withTrashed()->where('kode_inventaris', 'like', "AST-{$year}-%")
            ->orderByDesc('kode_inventaris')->value('kode_inventaris');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;
        return sprintf('AST-%s-%04d', $year, $n);
    }

    public function render()
    {
        return view('livewire.aset.asset-form', [
            'custodians' => \App\Models\User::orderBy('nama_lengkap')->get(['id', 'nama_lengkap']),
        ]);
    }
}
