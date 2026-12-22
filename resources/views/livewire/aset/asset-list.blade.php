<div class="p-3 md:p-4 max-w-full">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">Aset Tidak Habis Pakai</h1>
            <p class="text-sm text-gray-600 mt-1">Inventaris barang modal: equipment, kendaraan operasional, mebel, IT.</p>
        </div>
        @if ($this->canWrite(33))
            <a href="{{ route('aset.create') }}"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Aset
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
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Perawatan</label>
                <select wire:model.live="perawatanFilter" class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="perlu">Perlu tindakan</option>
                    <option value="terlambat">Jadwal terlambat</option>
                    <option value="jatuh_tempo">Jatuh tempo ≤7 hari</option>
                    <option value="rusak">Rusak / servis</option>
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
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Perawatan</th>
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
                            <td class="px-2 py-2 text-sm text-center">
                                @php $pb = $a->perawatan_badge; @endphp
                                <a href="{{ route('aset.perawatan', ['asset' => $a->id]) }}" title="Lihat riwayat perawatan aset ini">
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $pb['class'] }}">{{ $pb['label'] }}</span>
                                </a>
                            </td>
                            <td class="px-2 py-2 text-sm">{{ $a->custodian->nama_lengkap ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                <div class="flex justify-center items-center space-x-2">
                                    <a href="{{ route('aset.show', $a->id) }}" class="text-blue-600 hover:text-blue-800" title="Lihat">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('aset.edit', $a->id) }}" class="text-emerald-600 hover:text-emerald-800" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    <a href="{{ route('aset.stiker', $a->id) }}" class="text-emerald-600 hover:text-emerald-800" title="Cetak Stiker QR" target="_blank" rel="noopener">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                        </svg>
                                    </a>
                                    @if ($this->canDelete(33))
                                        <button type="button" wire:click="hapus('{{ $a->id }}')"
                                            wire:confirm="Pindahkan aset {{ $a->kode_inventaris }} ke archive? (soft delete, bisa di-restore)"
                                            class="text-red-600 hover:text-red-800" title="Hapus (archive)">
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
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada aset yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-sm text-gray-500">{{ $assets->links() }}</div>
    </div>
</div>
