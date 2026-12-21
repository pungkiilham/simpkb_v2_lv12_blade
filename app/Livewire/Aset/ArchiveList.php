<?php

namespace App\Livewire\Aset;

use App\Models\Asset;
use App\Models\AssetHistory;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Archive aset (soft-deleted) + riwayat perubahan/penghapusan (audit trail).
 */
class ArchiveList extends Component
{
    use WithPagination;
    use HasAsetPermission;

    public string $tab = 'archive'; // archive | riwayat

    public function updatedTab()
    {
        $this->resetPage();
    }

    public function canWrite(): bool
    {
        $role = auth()->user()->role->name ?? '';
        return in_array($role, ['admin', 'superadmin'], true);
    }

    public function restore(string $id)
    {
        if (!$this->canWrite(36)) return;
        $asset = Asset::withTrashed()->find($id);
        if (!$asset) return;
        $asset->restore();
        AssetHistory::create([
            'asset_id' => $asset->id,
            'aksi' => 'restored',
            'snapshot' => $asset->only(['kode_inventaris', 'nama']),
            'user_id' => auth()->id(),
        ]);
    }

    public function render()
    {
        return view('livewire.aset.archive-list', [
            'archived' => $this->tab === 'archive'
                ? Asset::onlyTrashed()->orderByDesc('deleted_at')->paginate(25)
                : collect(),
            'histories' => $this->tab === 'riwayat'
                ? AssetHistory::with(['asset', 'user'])->latest('created_at')->paginate(25)
                : collect(),
        ]);
    }
}
