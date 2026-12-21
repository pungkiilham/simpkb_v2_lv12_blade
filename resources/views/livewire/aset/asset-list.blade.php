<div class="p-3 md:p-4 max-w-full">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">Aset Tidak Habis Pakai</h1>
            <p class="text-sm text-gray-600 mt-1">Inventaris barang modal: equipment, kendaraan operasional, mebel, IT.</p>
        </div>
        @if ($this->canWrite(33))
            <a href="{{ route('aset.create') }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm">
                + Tambah Aset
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
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Nama / kode / no. seri / lokasi"
                    class="w-64 text-sm border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Kategori</label>
                <select wire:model.live="kategori" class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($kategoris as $k)
                        <option value="{{ $k }}">{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Kondisi</label>
                <select wire:model.live="kondisi" class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Asset::KONDISI as $v => $l)
                        <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select wire:model.live="status" class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach (\App\Models\Asset::STATUS as $v => $l)
                        <option value="{{ $v }}">{{ $l }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kode</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Nama</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kategori</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Lokasi</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Kondisi</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Status</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">PIC</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($assets as $a)
                        <tr class="hover:bg-gray-50">
                            <td class="px-2 py-2 text-sm font-mono">{{ $a->kode_inventaris }}</td>
                            <td class="px-2 py-2 text-sm">
                                <div class="flex items-center gap-2">
                                    @if ($a->photos->first())
                                        <img src="{{ Storage::url($a->photos->first()->path) }}" class="w-8 h-8 object-cover rounded border" alt="">
                                    @endif
                                    <span class="font-medium">{{ $a->nama }}</span>
                                </div>
                            </td>
                            <td class="px-2 py-2 text-sm">{{ $a->kategori ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm">{{ $a->lokasi ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center">
                                @php $kc = ['baek' => 'bg-green-100 text-green-800', 'kurang' => 'bg-yellow-100 text-yellow-800', 'rusak' => 'bg-red-100 text-red-800', 'hilang' => 'bg-gray-200 text-gray-700'][$a->kondisi] ?? 'bg-gray-100 text-gray-800'; @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $kc }}">{{ \App\Models\Asset::KONDISI[$a->kondisi] ?? $a->kondisi }}</span>
                            </td>
                            <td class="px-2 py-2 text-sm text-center">
                                @php $sc = ['aktif' => 'bg-blue-100 text-blue-800', 'servis' => 'bg-orange-100 text-orange-800', 'pensiun' => 'bg-gray-200 text-gray-700'][$a->status] ?? 'bg-gray-100 text-gray-800'; @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $sc }}">{{ \App\Models\Asset::STATUS[$a->status] ?? $a->status }}</span>
                            </td>
                            <td class="px-2 py-2 text-sm">{{ $a->custodian->nama_lengkap ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                <a href="{{ route('aset.show', $a->id) }}" class="text-blue-600 hover:text-blue-800 mr-2" title="Lihat">👁</a>
                                <a href="{{ route('aset.edit', $a->id) }}" class="text-emerald-600 hover:text-emerald-800 mr-2" title="Ubah">✏️</a>
                                <a href="{{ route('aset.stiker', $a->id) }}" class="text-indigo-600 hover:text-indigo-800 mr-2" title="Cetak stiker QR" target="_blank">▦</a>
                                @if ($this->canDelete(33))
                                    <button type="button" wire:click="hapus('{{ $a->id }}')"
                                        wire:confirm="Pindahkan aset {{ $a->kode_inventaris }} ke archive? (soft delete, bisa di-restore)"
                                        class="text-red-600 hover:text-red-800" title="Hapus (archive)">🗑</button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada aset yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-sm text-gray-500">{{ $assets->links() }}</div>
    </div>
</div>
