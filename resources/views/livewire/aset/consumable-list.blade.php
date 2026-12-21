<div class="p-3 md:p-4 max-w-full">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">Barang Habis Pakai</h1>
            <p class="text-sm text-gray-600 mt-1">Stock consumable: oli, fluid, filter, ATK, seragam. Stok dikelola lewat menu Mutasi Stok.</p>
        </div>
        @if ($this->canWrite(34))
            <a href="{{ route('aset.consumable.create') }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Barang
            </a>
        @endif
    </div>

    @if (session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        <div class="flex flex-wrap items-end gap-3 mb-4">
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Cari</label>
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Nama / kode / lokasi"
                    class="w-64 text-sm border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <label class="inline-flex items-center gap-2 text-sm text-gray-700 pb-2 cursor-pointer">
                <input type="checkbox" wire:model.live="onlyLow" value="1" class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                Hanya stok minimum
            </label>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kode</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Nama</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kategori</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Stok</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Min</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Lokasi</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kadaluarsa</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($items as $i)
                        <tr class="hover:bg-gray-50">
                            <td class="px-2 py-2 text-sm font-mono">{{ $i->kode }}</td>
                            <td class="px-2 py-2 text-sm font-medium">{{ $i->nama }}</td>
                            <td class="px-2 py-2 text-sm">{{ $i->kategori ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center">
                                @if ($i->isLow())
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">{{ $i->stok }} {{ $i->satuan }}</span>
                                @else
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">{{ $i->stok }} {{ $i->satuan }}</span>
                                @endif
                            </td>
                            <td class="px-2 py-2 text-sm text-center">{{ $i->stok_min }}</td>
                            <td class="px-2 py-2 text-sm">{{ $i->lokasi ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm">{{ $i->kadaluarsa ? $i->kadaluarsa->format('d/m/Y') : '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                <div class="flex justify-center items-center space-x-2">
                                    <a href="{{ route('aset.consumable.edit', $i->id) }}" class="text-emerald-600 hover:text-emerald-800" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('aset.mutasi') }}?item={{ $i->id }}" class="text-blue-600 hover:text-blue-800" title="Mutasi Stok">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M7.5 21L3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" />
                                        </svg>
                                    </a>
                                    @if ($this->canDelete(34))
                                        <button type="button" wire:click="hapus('{{ $i->id }}')"
                                            wire:confirm="Hapus {{ $i->nama }}? (soft delete)"
                                            class="text-red-600 hover:text-red-800" title="Hapus">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada barang habis pakai.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-sm text-gray-500">{{ $items->links() }}</div>
    </div>
</div>
