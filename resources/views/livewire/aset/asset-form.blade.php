<div class="p-3 md:p-4 max-w-3xl mx-auto">
    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
        <h1 class="text-xl font-bold text-gray-800 mb-4">
            {{ $assetId ? 'Ubah Aset' : 'Tambah Aset' }}
        </h1>

        @if ($message)
            <div class="px-3 py-2 rounded mb-3 text-sm border {{ $messageType === 'success' ? 'bg-green-50 text-green-700 border-green-300' : 'bg-red-50 text-red-700 border-red-300' }}">{{ $message }}</div>
        @endif

        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <x-field.text label="Kode Inventaris" name="kode_inventaris" wire:model="kode_inventaris"
                :placeholder="$assetId ? null : 'Kosong = otomatis (AST-YYYY-NNNN)'"
                help="Unik. Otomatis bila dikosongkan saat tambah." />
            <x-field.text label="Nama Aset" name="nama" wire:model="nama" required
                placeholder="mis. Brake Tester Type B3" />
            <x-field.text label="Kategori" name="kategori" wire:model="kategori" placeholder="mis. Equipment Uji" />
            <x-field.text label="Merek" name="merek" wire:model="merek" />
            <x-field.text label="Tipe" name="tipe" wire:model="tipe" />
            <x-field.text label="No. Seri" name="no_seri" wire:model="no_seri" />
            <x-field.text label="Lokasi" name="lokasi" wire:model="lokasi" placeholder="mis. Ruang Uji LINE 1" />
            <x-field.date label="Tanggal Perolehan" name="tanggal_perolehan" wire:model="tanggal_perolehan" />
            <x-field.text label="Harga Perolehan (Rp)" name="harga_perolehan" type="number" wire:model="harga_perolehan" />
            <x-field.select label="Kondisi" name="kondisi" wire:model="kondisi" required
                :options="\App\Models\Asset::KONDISI" :selected="$kondisi" />
            <x-field.select label="Status" name="status" wire:model="status" required
                :options="\App\Models\Asset::STATUS" :selected="$status" />
            <x-field.select label="PIC (Custodian)" name="custodian_id" wire:model="custodian_id"
                placeholder="- tidak ada -" :options="$custodians->pluck('nama_lengkap', 'id')" :selected="$custodian_id" />

            <div class="md:col-span-2 space-y-2">
                <label class="block text-sm font-medium text-gray-700">
                    Foto Barang (maks 10, tiap foto auto-resize ≤600px)
                </label>
                <input type="file" wire:model="fotos" accept="image/*" multiple
                    class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                <div wire:loading wire:target="fotos" class="text-xs text-indigo-600">Mengunggah…</div>
                @error('fotos')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                @error('fotos.*')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                @if ($existingPhotos)
                    <p class="text-xs text-gray-500">Foto tersimpan — centang untuk menghapus:</p>
                    <div class="grid grid-cols-3 md:grid-cols-5 gap-2">
                        @foreach ($existingPhotos as $p)
                            <label class="relative block cursor-pointer">
                                <img src="{{ Storage::url($p['path']) }}" class="w-full h-20 object-cover rounded border" alt="">
                                <span class="absolute top-1 left-1 bg-white/90 rounded px-1 py-0.5 text-xs">
                                    <input type="checkbox" wire:model="deletePhotoIds" value="{{ $p['id'] }}" class="w-3 h-3 align-middle"> hapus
                                </span>
                            </label>
                        @endforeach
                    </div>
                @endif
            </div>

            <div class="md:col-span-2">
                <x-field.textarea label="Catatan" name="catatan" wire:model="catatan" :rows="3" />
            </div>

            <div class="md:col-span-2 flex gap-2 justify-end">
                <a href="{{ route('aset.index') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">Batal</a>
                <button type="submit" wire:loading.attr="disabled"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Simpan Aset</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </div>
        </form>
    </div>
</div>
