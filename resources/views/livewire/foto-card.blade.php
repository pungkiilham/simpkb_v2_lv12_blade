<div class="space-y-6">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        <div class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
            <h2 class="text-lg font-bold text-white">1. Foto Kendaraan</h2>
            @if ($isEditable)
                <button type="button" wire:click="save" wire:loading.attr="disabled"
                    class="inline-flex items-center p-1 bg-white text-indigo-600 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all text-sm font-semibold gap-1 disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Simpan</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            @endif
        </div>

        @if ($message)
            <div class="mt-3 rounded-lg px-3 py-2 text-sm border
                {{ $messageType === 'success' ? 'bg-green-50 text-green-700 border-green-300' : 'bg-red-50 text-red-700 border-red-300' }}">
                {{ $message }}
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 mt-4">
            @foreach ([['foto_depan', 'Foto Depan', 'fotoDepan'], ['foto_belakang', 'Foto Belakang', 'fotoBelakang'], ['foto_kanan', 'Foto Kanan', 'fotoKanan'], ['foto_kiri', 'Foto Kiri', 'fotoKiri']] as [$col, $label, $prop])
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">{{ $label }}</label>
                    @if ($isEditable)
                        <input type="file" wire:model="{{ $prop }}" accept="image/*"
                            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                        <div wire:loading wire:target="{{ $prop }}" class="text-xs text-indigo-600 font-medium">Mengunggah…</div>
                    @endif
                    @if (!empty($pg->{$col}))
                        <img src="/{{ $pg->{$col} }}" alt="{{ $label }}"
                            class="w-full h-24 object-cover rounded-lg border border-gray-200"
                            onerror="this.style.display='none';">
                    @else
                        <div class="text-xs text-amber-700 bg-amber-50 border border-amber-300 rounded-lg px-2 py-1">
                            Foto tidak tersedia, silahkan upload ulang.
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        <p class="mt-3 text-xs text-gray-500">
            Foto otomatis dikompres + di-resize (sisi terpanjang maks 300 px) saat disimpan. Format: JPEG / PNG / WebP / HEIC; maks 20 MB per foto.
        </p>
    </div>
</div>
