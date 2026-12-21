<?php

namespace App\Livewire\Aset;

use App\Models\Asset;
use App\Models\AssetHistory;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * List aset tidak habis pakai (filter + tabel + aksi lihat/edit/stiker/hapus).
 * Hak berbasis privilege menu 33 (roles.privileges), bukan hardcoded role.
 */
class AssetList extends Component
{
    use WithPagination;
    use HasAsetPermission;

    public string $search = '';
    public string $kategori = '';
    public string $kondisi = '';
    public string $status = '';

    protected $queryString = ['search', 'kategori', 'kondisi', 'status'];

    public function updated($p)
    {
        $this->resetPage();
    }

    public function hapus(string $id)
    {
        if (!$this->canDelete(33)) {
            $this->message = 'Anda tidak punya hak hapus aset.';
            $this->messageType = 'error';
            return;
        }
        $asset = Asset::find($id);
        if (!$asset) return;

        $asset->delete(); // soft delete -> archive
        AssetHistory::create([
            'asset_id' => $asset->id,
            'aksi' => 'deleted',
            'snapshot' => $asset->only(['kode_inventaris', 'nama', 'lokasi', 'kondisi', 'status']),
            'user_id' => auth()->id(),
        ]);
        $this->message = 'Aset ' . $asset->kode_inventaris . ' dipindahkan ke archive.';
        $this->messageType = 'success';
    }

    public $message = null;
    public $messageType = 'success';

    public function render()
    {
        $q = Asset::query()->with(['custodian', 'photos']);

        if ($this->search !== '') {
            $s = $this->search;
            $q->where(function ($w) use ($s) {
                $w->where('nama', 'like', "%{$s}%")
                    ->orWhere('kode_inventaris', 'like', "%{$s}%")
                    ->orWhere('no_seri', 'like', "%{$s}%")
                    ->orWhere('lokasi', 'like', "%{$s}%");
            });
        }
        if ($this->kategori !== '') $q->where('kategori', $this->kategori);
        if ($this->kondisi !== '') $q->where('kondisi', $this->kondisi);
        if ($this->status !== '') $q->where('status', $this->status);

        return view('livewire.aset.asset-list', [
            'assets' => $q->orderBy('kode_inventaris')->paginate(25),
            'kategoris' => Asset::query()->whereNotNull('kategori')->distinct()->pluck('kategori'),
        ]);
    }
}
