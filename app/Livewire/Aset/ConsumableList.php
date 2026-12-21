<?php

namespace App\Livewire\Aset;

use App\Models\ConsumableItem;
use Livewire\Component;
use Livewire\WithPagination;

class ConsumableList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $onlyLow = '';

    protected $queryString = ['search', 'onlyLow'];

    public function updated($p)
    {
        $this->resetPage();
    }

    public function canWrite(): bool
    {
        $role = auth()->user()->role->name ?? '';
        return in_array($role, ['admin', 'superadmin'], true);
    }

    public function hapus(string $id)
    {
        if (!$this->canWrite()) return;
        $item = ConsumableItem::find($id);
        if ($item) $item->delete(); // soft delete
    }

    public function render()
    {
        $q = ConsumableItem::query();
        if ($this->search !== '') {
            $s = $this->search;
            $q->where(function ($w) use ($s) {
                $w->where('nama', 'like', "%{$s}%")->orWhere('kode', 'like', "%{$s}%")->orWhere('lokasi', 'like', "%{$s}%");
            });
        }
        if ($this->onlyLow === '1') {
            $q->whereColumn('stok', '<=', 'stok_min');
        }
        return view('livewire.aset.consumable-list', [
            'items' => $q->orderBy('kode')->paginate(25),
        ]);
    }
}
