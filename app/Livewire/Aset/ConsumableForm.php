<?php

namespace App\Livewire\Aset;

use App\Models\ConsumableItem;
use Illuminate\Support\Str;
use Livewire\Component;

class ConsumableForm extends Component
{
    use HasAsetPermission;
    public ?string $itemId = null;

    public string $kode = '';
    public string $nama = '';
    public string $kategori = '';
    public string $satuan = 'pcs';
    public int $stok_awal = 0;
    public int $stok_min = 0;
    public string $harga_satuan = '';
    public string $lokasi = '';
    public string $kadaluarsa = '';
    public string $catatan = '';

    public function mount()
    {
        $routeItem = request()->route('consumable');
        $id = $this->itemId ?: ($routeItem ? $routeItem->id : null);
        $this->itemId = $id;
        if ($id) {
            $i = ConsumableItem::findOrFail($id);
            $this->kode = $i->kode;
            $this->nama = $i->nama;
            $this->kategori = (string) $i->kategori;
            $this->satuan = $i->satuan;
            $this->stok_awal = $i->stok; // saldo berjalan sebagai awal bila edit
            $this->stok_min = $i->stok_min;
            $this->harga_satuan = (string) $i->harga_satuan;
            $this->lokasi = (string) $i->lokasi;
            $this->kadaluarsa = (string) $i->kadaluarsa;
            $this->catatan = (string) $i->catatan;
        }
    }

    public function save()
    {
        if (!$this->canWrite(34)) {
            $this->message = 'Anda tidak punya hak tambah/ubah barang habis pakai.';
            $this->messageType = 'error';
            return;
        }
        $this->validate([
            'kode' => 'nullable|string|max:50',
            'nama' => 'required|string|max:150',
            'satuan' => 'required|string|max:20',
            'stok_awal' => 'required|integer|min:0',
            'stok_min' => 'required|integer|min:0',
            'harga_satuan' => 'nullable|numeric|min:0',
            'kadaluarsa' => 'nullable|date',
        ], ['nama.required' => 'Nama barang wajib diisi.']);

        $data = [
            'nama' => $this->nama,
            'kategori' => $this->kategori ?: null,
            'satuan' => $this->satuan,
            'stok_min' => $this->stok_min,
            'harga_satuan' => $this->harga_satuan !== '' ? $this->harga_satuan : null,
            'lokasi' => $this->lokasi ?: null,
            'kadaluarsa' => $this->kadaluarsa ?: null,
            'catatan' => $this->catatan ?: null,
        ];

        if ($this->itemId) {
            $item = ConsumableItem::findOrFail($this->itemId);
            $data['kode'] = $this->kode ?: $item->kode;
            // edit tidak mengubah stok langsung (pakai mutasi); stok_awal hanya display
            $item->fill(array_diff_key($data, ['stok_awal' => 1]));
            $item->save();
        } else {
            $data['kode'] = $this->kode ?: $this->generateKode();
            $data['stok'] = $this->stok_awal;
            $data['stok_awal'] = $this->stok_awal;
            $item = new ConsumableItem($data);
            $item->id = (string) Str::uuid();
            $item->save();
        }

        session()->flash('success', 'Barang habis pakai tersimpan.');
        return $this->redirect(route('aset.consumable.index'));
    }

    private function generateKode(): string
    {
        $year = now()->format('Y');
        $last = ConsumableItem::withTrashed()->where('kode', 'like', "BHP-{$year}-%")
            ->orderByDesc('kode')->value('kode');
        $n = $last ? ((int) substr($last, -4)) + 1 : 1;
        return sprintf('BHP-%s-%04d', $year, $n);
    }

    public function render()
    {
        return view('livewire.aset.consumable-form');
    }
}
