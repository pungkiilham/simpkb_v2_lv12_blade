<?php

namespace App\Livewire\Aset;

use App\Models\Asset;
use App\Models\AssetHistory;
use App\Support\ImageCompressor;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\WithFileUploads;

/**
 * Form tambah/edit aset (slide-over page). Foto di-compress resize <=800px.
 * Kode inventaris otomatis AST-YYYY-NNNN bila kosong (mode create).
 */
class AssetForm extends Component
{
    use WithFileUploads;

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
    public $foto = null;          // upload temp (create/edit)
    public string $fotoLama = ''; // path tersimpan
    public string $catatan = '';

    public $message = null;
    public $messageType = 'success';

    public function mount()
    {
        // Parameter route (shell embed tidak meneruskan argumen mount): ambil dari
        // route param sebagai fallback bila property belum ter-hydrasi.
        $routeAsset = request()->route('asset');
        $id = $this->assetId ?: ($routeAsset ? $routeAsset->id : null);
        $this->assetId = $id;
        if ($id) {
            $a = Asset::findOrFail($id);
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
            $this->fotoLama = (string) $a->foto;
            $this->catatan = (string) $a->catatan;
        }
    }

    public function updatedFoto()
    {
        $this->validate(['foto' => 'nullable|image|mimes:jpeg,png,webp,heic,heif|max:20480']);
    }

    public function save()
    {
        $this->validate([
            'kode_inventaris' => 'nullable|string|max:50',
            'nama' => 'required|string|max:150',
            'kategori' => 'nullable|string|max:80',
            'lokasi' => 'nullable|string|max:120',
            'tanggal_perolehan' => 'nullable|date',
            'harga_perolehan' => 'nullable|numeric|min:0',
            'kondisi' => 'required|in:baek,kurang,rusak,hilang',
            'status' => 'required|in:aktif,servis,pensiun',
        ], [
            'nama.required' => 'Nama aset wajib diisi.',
            'kondisi.required' => 'Kondisi wajib dipilih.',
            'status.required' => 'Status wajib dipilih.',
        ]);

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

        // foto upload: compress resize <=800px
        if ($this->foto) {
            $tmp = $this->foto->getRealPath();
            $norm = ImageCompressor::normalizeForUpload($tmp, $this->foto->getMimeType(), 800);
            $contents = $norm ? $norm['contents'] : (string) file_get_contents($tmp);
            $ext = $norm['ext'] ?? 'jpg';
            $path = 'assets/' . $asset->id . '-' . time() . '.' . $ext;
            Storage::disk('public')->put($path, $contents);
            $data['foto'] = $path;
            unset($data['kode_inventaris']);
        }
        $asset->fill($data);
        $asset->save();

        AssetHistory::create([
            'asset_id' => $asset->id,
            'aksi' => $this->assetId ? 'updated' : 'created',
            'snapshot' => $asset->only(['kode_inventaris', 'nama', 'kategori', 'lokasi', 'kondisi', 'status', 'foto']),
            'user_id' => auth()->id(),
        ]);

        $this->message = $this->assetId ? 'Aset diperbarui.' : 'Aset ' . $asset->kode_inventaris . ' ditambahkan.';
        $this->messageType = 'success';
        $this->reset('foto');

        // Redirect resmi Livewire (bukan return RedirectResponse dari action, yang
        // di Livewire 4 memicu render page-component dengan layout default 'app').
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
