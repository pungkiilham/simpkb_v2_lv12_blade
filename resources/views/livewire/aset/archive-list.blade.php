<div class="p-3 md:p-4 max-w-full">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
        <div>
            <h1 class="text-xl md:text-2xl font-bold text-gray-800">Archive & Riwayat Aset</h1>
            <p class="text-sm text-gray-600 mt-1">Jejak audit: aset yang dihapus (bisa di-restore) + riwayat setiap perubahan.</p>
        </div>
        <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden">
            <button type="button" wire:click="$set('tab', 'archive')"
                class="px-3 py-2 text-sm font-medium {{ $tab === 'archive' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">Archive</button>
            <button type="button" wire:click="$set('tab', 'riwayat')"
                class="px-3 py-2 text-sm font-medium {{ $tab === 'riwayat' ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50' }}">Riwayat</button>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        @if ($tab === 'archive')
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Kode</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Nama</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Lokasi</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Dihapus</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($archived as $a)
                            <tr>
                                <td class="px-2 py-2 text-sm font-mono">{{ $a->kode_inventaris }}</td>
                                <td class="px-2 py-2 text-sm">{{ $a->nama }}</td>
                                <td class="px-2 py-2 text-sm">{{ $a->lokasi ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm">{{ $a->deleted_at?->format('d/m/Y H:i') }}</td>
                                <td class="px-2 py-2 text-sm text-center">
                                    @if ($this->canWrite(36))
                                        <button type="button" wire:click="restore('{{ $a->id }}')"
                                            wire:confirm="Restore {{ $a->kode_inventaris }} ke daftar aktif?"
                                            class="inline-flex items-center px-3 py-1 text-xs font-medium text-white bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-lg hover:from-emerald-700 hover:to-emerald-800">
                                            <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99" />
                                            </svg>
                                            Restore
                                        </button>
                                    @else
                                        <span class="text-xs text-gray-400">view-only</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Archive kosong.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Waktu</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Aset</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Oleh</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Snapshot</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($histories as $h)
                            <tr>
                                <td class="px-2 py-2 text-sm whitespace-nowrap">{{ $h->created_at->format('d/m/Y H:i') }}</td>
                                <td class="px-2 py-2 text-sm font-mono">{{ $h->asset->kode_inventaris ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm text-center">
                                    @php $ac = ['created' => 'bg-green-100 text-green-800', 'updated' => 'bg-blue-100 text-blue-800', 'deleted' => 'bg-red-100 text-red-800', 'restored' => 'bg-emerald-100 text-emerald-800'][$h->aksi] ?? 'bg-gray-100'; @endphp
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $ac }}">{{ $h->aksi }}</span>
                                </td>
                                <td class="px-2 py-2 text-sm">{{ $h->user->nama_lengkap ?? '-' }}</td>
                                <td class="px-2 py-2 text-xs text-gray-500 max-w-md truncate">{{ json_encode($h->snapshot) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada riwayat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @endif
        <div class="mt-4 text-sm text-gray-500">
            @if ($tab === 'archive'){{ $archived->links() }}@else{{ $histories->links() }}@endif
        </div>
    </div>
</div>
