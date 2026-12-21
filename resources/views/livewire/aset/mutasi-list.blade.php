<div class="p-3 md:p-4 max-w-full">
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Mutasi Stok Barang Habis Pakai</h1>
        <p class="text-sm text-gray-600 mt-1">Setiap mutasi tercatat (siapa, kapan, saldo sesudah) agar stok auditabel.</p>
    </div>

    @if ($message)
        <div class="px-4 py-3 rounded mb-4 text-sm border {{ $messageType === 'success' ? 'bg-green-50 text-green-700 border-green-300' : 'bg-red-50 text-red-700 border-red-300' }}">{{ $message }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
        <!-- Form mutasi -->
        <div class="bg-white rounded-xl shadow-lg p-4">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">Input Mutasi</h2>
            <form wire:submit="save" class="space-y-3">
                <x-field.select label="Barang" name="item_id" wire:model.live="item_id" required
                    placeholder="- pilih barang -"
                    :options="$items->pluck('nama', 'id')" :selected="$item_id"
                    help="Saldo tampil di label baris (dihitung saat render)." />
                <x-field.select label="Tipe" name="tipe" wire:model.live="tipe" required
                    :options="\App\Models\ConsumableMutation::TIPE" :selected="$tipe" />
                <x-field.text label="Jumlah" name="qty" type="number" wire:model.live="qty" required min="0" />
                <x-field.date label="Tanggal" name="tanggal" wire:model="tanggal" required />
                <x-field.textarea label="Catatan" name="catatan" wire:model="catatan" :rows="2" />
                <button type="submit" wire:loading.attr="disabled"
                    class="w-full inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm disabled:opacity-50">
                    <span wire:loading.remove wire:target="save">Simpan Mutasi</span>
                    <span wire:loading wire:target="save">Menyimpan…</span>
                </button>
            </form>
        </div>

        <!-- Riwayat mutasi -->
        <div class="lg:col-span-2 bg-white rounded-xl shadow-lg p-4">
            <h2 class="text-sm font-semibold text-gray-700 uppercase tracking-wider mb-3">100 Mutasi Terbaru</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Tanggal</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Barang</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Tipe</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Qty</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Saldo</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Oleh</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Catatan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($mutasions as $m)
                            <tr>
                                <td class="px-2 py-2 text-sm">{{ $m->tanggal->format('d/m/Y') }}</td>
                                <td class="px-2 py-2 text-sm">{{ $m->item->nama ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm text-center">
                                    @php $tc = ['masuk' => 'bg-green-100 text-green-800', 'keluar' => 'bg-red-100 text-red-800', 'koreksi' => 'bg-yellow-100 text-yellow-800'][$m->tipe] ?? 'bg-gray-100'; @endphp
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $tc }}">{{ \App\Models\ConsumableMutation::TIPE[$m->tipe] ?? $m->tipe }}</span>
                                </td>
                                <td class="px-2 py-2 text-sm text-center">{{ $m->qty }}</td>
                                <td class="px-2 py-2 text-sm text-center font-medium">{{ $m->stok_sesudah }}</td>
                                <td class="px-2 py-2 text-sm">{{ $m->user->nama_lengkap ?? '-' }}</td>
                                <td class="px-2 py-2 text-sm text-gray-500">{{ $m->catatan ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">Belum ada mutasi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
