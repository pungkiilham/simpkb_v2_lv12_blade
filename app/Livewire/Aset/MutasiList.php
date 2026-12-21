<?php

namespace App\Livewire\Aset;

use App\Models\ConsumableItem;
use App\Models\ConsumableMutation;
use Illuminate\Support\Str;
use Livewire\Component;

/**
 * Mutasi stok barang habis pakai: form masuk/keluar/koreksi + riwayat terbaru.
 * Stok item dijaga lewat kolom stok + log mutasi (stok_sesudah) agar auditabel.
 */
class MutasiList extends Component
{
    use HasAsetPermission;
    public ?string $item_id = null;
    public string $tipe = 'masuk';
    public int $qty = 1;
    public string $tanggal = '';
    public string $catatan = '';

    public $message = null;
    public $messageType = 'success';

    public function mount(?string $item = null)
    {
        $this->tanggal = now()->toDateString();
        $q = request()->query('item');
        if ($q) {
            $this->item_id = $q;
        }
    }

    public function updatedItemId()
    {
        $this->message = null;
    }

    public function save()
    {
        if (!$this->canWrite(35)) {
            $this->message = 'Anda tidak punya hak input mutasi stok.';
            $this->messageType = 'error';
            return;
        }
        $this->validate([
            'item_id' => 'required|exists:consumable_items,id',
            'tipe' => 'required|in:masuk,keluar,koreksi',
            'qty' => 'required|integer|min:0',
            'tanggal' => 'required|date',
        ], [
            'item_id.required' => 'Pilih barang terlebih dahulu.',
        ]);

        $item = ConsumableItem::findOrFail($this->item_id);

        if ($this->tipe === 'keluar' && $this->qty > $item->stok) {
            $this->message = 'Stok tidak cukup (saldo ' . $item->stok . ' ' . $item->satuan . ').';
            $this->messageType = 'error';
            return;
        }

        $stokSesudah = match ($this->tipe) {
            'masuk' => $item->stok + $this->qty,
            'keluar' => $item->stok - $this->qty,
            'koreksi' => $this->qty, // koreksi = set saldo langsung
        };

        $item->stok = $stokSesudah;
        $item->save();

        $m = new ConsumableMutation([
            'consumable_item_id' => $item->id,
            'tipe' => $this->tipe,
            'qty' => $this->qty,
            'stok_sesudah' => $stokSesudah,
            'user_id' => auth()->id(),
            'tanggal' => $this->tanggal,
            'catatan' => $this->catatan ?: null,
        ]);
        $m->id = (string) Str::uuid();
        $m->save();

        $this->message = 'Mutasi tersimpan. Saldo ' . $item->nama . ': ' . $stokSesudah . ' ' . $item->satuan . '.';
        $this->messageType = 'success';
        $this->reset('qty', 'catatan');
    }

    public function render()
    {
        return view('livewire.aset.mutasi-list', [
            'items' => ConsumableItem::orderBy('nama')->get(['id', 'nama', 'satuan', 'stok']),
            'mutasions' => ConsumableMutation::with(['item', 'user'])->latest('created_at')->limit(100)->get(),
        ]);
    }
}
