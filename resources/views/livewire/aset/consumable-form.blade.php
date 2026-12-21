<div class="p-3 md:p-4 max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
        <h1 class="text-xl font-bold text-gray-800 mb-4">{{ $itemId ? 'Ubah Barang Habis Pakai' : 'Tambah Barang Habis Pakai' }}</h1>

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field.text label="Kode" name="kode" wire:model="kode"
                :placeholder="$itemId ? null : 'Kosong = otomatis (BHP-YYYY-NNNN)'" />
            <x-field.text label="Nama Barang" name="nama" wire:model="nama" required />
            <x-field.text label="Kategori" name="kategori" wire:model="kategori" />
            <x-field.text label="Satuan" name="satuan" wire:model="satuan" required help="pcs / liter / box / roll" />
            @if (!$itemId)
                <x-field.text label="Stok Awal" name="stok_awal" type="number" wire:model="stok_awal" required />
            @else
                <x-field.readonly label="Stok Berjalan" :value="$stok_awal" help="Ubah stok lewat menu Mutasi Stok." />
            @endif
            <x-field.text label="Stok Minimum" name="stok_min" type="number" wire:model="stok_min" required />
            <x-field.text label="Harga Satuan (Rp)" name="harga_satuan" type="number" wire:model="harga_satuan" />
            <x-field.text label="Lokasi Simpan" name="lokasi" wire:model="lokasi" />
            <x-field.date label="Kadaluarsa" name="kadaluarsa" wire:model="kadaluarsa" />
            <div class="md:col-span-2">
                <x-field.textarea label="Catatan" name="catatan" wire:model="catatan" :rows="3" />
            </div>
            <div class="md:col-span-2 flex gap-2 justify-end">
                <a href="{{ route('aset.consumable.index') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </form>
    </div>
</div>
