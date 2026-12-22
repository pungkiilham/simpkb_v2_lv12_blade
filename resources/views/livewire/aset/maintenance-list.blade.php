<div class="p-3 md:p-4 max-w-full"
    x-data="{ showForm: @entangle('showForm'), showSelesai: @entangle('showSelesai') }">

    @if ($message)
        <div class="px-4 py-3 rounded-lg relative mb-4 border text-sm
            {{ $messageType === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700' }}"
            role="alert">
            {{ $message }}
        </div>
    @endif

    {{-- ===== Header ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div>
                <h1 class="text-xl md:text-2xl font-bold text-gray-800">Perawatan Aset</h1>
                <p class="text-sm text-gray-600 mt-1">
                    Jadwal perawatan berbasis waktu — tandai selesai untuk membuat laporan; record dengan
                    interval otomatis menjadwalkan perawatan berikutnya.
                </p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('aset.perawatan.export', array_filter([
                        'search' => $search,
                        'status' => $statusFilter,
                        'jenis' => $jenisFilter,
                        'bulan' => $bulanFilter,
                        'asset' => $assetFilter,
                    ])) }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                    </svg>
                    Export CSV
                </a>
                @if ($this->canWrite(39))
                    <button type="button" wire:click="openAdd"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg hover:from-indigo-600 hover:to-indigo-700 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Jadwal
                    </button>
                @endif
            </div>
        </div>
    </div>

    {{-- ===== Ringkasan ===== --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-4 mb-4">
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500">Terjadwal</p>
            <p class="text-2xl font-bold text-blue-600 mt-1">{{ $ringkasan['terjadwal'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500">Terlambat</p>
            <p class="text-2xl font-bold text-red-600 mt-1">{{ $ringkasan['terlambat'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500">Jatuh Tempo ≤7 Hari</p>
            <p class="text-2xl font-bold text-amber-500 mt-1">{{ $ringkasan['jatuh_tempo'] }}</p>
        </div>
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4">
            <p class="text-xs font-medium text-gray-500">Selesai Bulan Ini</p>
            <p class="text-2xl font-bold text-emerald-600 mt-1">{{ $ringkasan['selesai_bulan'] }}</p>
        </div>
    </div>

    {{-- ===== Filter ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-wrap items-end gap-3">
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Cari</label>
                <input type="text" wire:model.live.debounce.400ms="search" placeholder="Judul / aset / pelaksana"
                    class="w-56 text-sm border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <select wire:model.live="statusFilter"
                    class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="terjadwal">Terjadwal</option>
                    <option value="selesai">Selesai</option>
                    <option value="batal">Batal</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Jenis</label>
                <select wire:model.live="jenisFilter"
                    class="text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="rutin">Rutin</option>
                    <option value="perbaikan">Perbaikan</option>
                    <option value="inspeksi">Inspeksi</option>
                </select>
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Bulan Jadwal</label>
                <input type="month" wire:model.live="bulanFilter"
                    class="text-sm border border-gray-300 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="space-y-1">
                <label class="block text-sm font-medium text-gray-700">Aset</label>
                <select wire:model.live="assetFilter"
                    class="max-w-[16rem] text-sm border border-gray-300 rounded-lg py-2 px-3 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua aset</option>
                    @foreach ($assets as $a)
                        <option value="{{ $a->id }}">{{ $a->kode_inventaris }} — {{ $a->nama }}</option>
                    @endforeach
                </select>
            </div>
            @if ($search || $statusFilter || $jenisFilter || $bulanFilter || $assetFilter)
                <button type="button"
                    wire:click="$set('search',''); $set('statusFilter',''); $set('jenisFilter',''); $set('bulanFilter',''); $set('assetFilter','')"
                    class="text-sm font-medium text-indigo-600 hover:text-indigo-800 pb-2">Reset filter</button>
            @endif
        </div>
    </div>

    {{-- ===== Tabel ===== --}}
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50">
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Aset</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Jenis</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Judul Pekerjaan</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Jadwal</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Status</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-left">Pelaksana</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Interval</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Foto</th>
                        <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($records as $r)
                        <tr class="hover:bg-gray-50">
                            <td class="px-2 py-2 text-sm">
                                <div class="font-mono text-xs text-gray-500">{{ $r->asset?->kode_inventaris ?? '-' }}</div>
                                <div class="font-medium">{{ $r->asset?->nama ?? '-' }}</div>
                            </td>
                            <td class="px-2 py-2 text-sm">
                                @php
                                    $jc = ['rutin' => 'bg-indigo-100 text-indigo-800', 'perbaikan' => 'bg-red-100 text-red-800', 'inspeksi' => 'bg-amber-100 text-amber-800'][$r->jenis] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $jc }}">{{ $r->jenis_label }}</span>
                            </td>
                            <td class="px-2 py-2 text-sm text-gray-900 max-w-xs">
                                {{ $r->judul }}
                                @if ($r->catatan_rencana)
                                    <div class="text-xs text-gray-400 truncate" title="{{ $r->catatan_rencana }}">📝 {{ $r->catatan_rencana }}</div>
                                @endif
                            </td>
                            <td class="px-2 py-2 text-sm whitespace-nowrap">
                                <div>{{ $r->tanggal_jadwal?->translatedFormat('d M Y') ?? '-' }}</div>
                                @if ($r->isOverdue())
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-red-100 text-red-800">Terlambat</span>
                                @elseif ($r->isDueSoon(7))
                                    <span class="inline-flex px-2 py-0.5 rounded-full text-[11px] font-semibold bg-yellow-100 text-yellow-800">Jatuh tempo</span>
                                @endif
                                @if ($r->tanggal_selesai)
                                    <div class="text-xs text-gray-400">selesai {{ $r->tanggal_selesai->translatedFormat('d M Y') }}</div>
                                @endif
                            </td>
                            <td class="px-2 py-2 text-sm text-center">
                                @php
                                    $sc = ['terjadwal' => 'bg-blue-100 text-blue-800', 'selesai' => 'bg-green-100 text-green-800', 'batal' => 'bg-gray-200 text-gray-700'][$r->status] ?? 'bg-gray-100 text-gray-700';
                                @endphp
                                <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-medium {{ $sc }}">{{ $r->status_label }}</span>
                            </td>
                            <td class="px-2 py-2 text-sm text-gray-600">{{ $r->pelaksana ?? '-' }}</td>
                            <td class="px-2 py-2 text-sm text-center text-gray-600">
                                {{ $r->interval_bulan > 0 ? $r->interval_bulan . ' bln' : 'sekali' }}
                            </td>
                            <td class="px-2 py-2 text-sm text-center">
                                @if ($r->photos->count())
                                    <a href="{{ Storage::url($r->photos->first()->path) }}" target="_blank" class="inline-block" title="Lihat dokumentasi">
                                        <img src="{{ Storage::url($r->photos->first()->path) }}" class="w-8 h-8 object-cover rounded border inline-block" alt="">
                                        @if ($r->photos->count() > 1)
                                            <span class="text-xs text-gray-500 align-top">+{{ $r->photos->count() - 1 }}</span>
                                        @endif
                                    </a>
                                @else
                                    <span class="text-xs text-gray-300">—</span>
                                @endif
                            </td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                <div class="flex justify-center items-center space-x-1.5">
                                    @if ($r->status === 'terjadwal' && $this->canWrite(39))
                                        <button type="button" wire:click="openSelesai('{{ $r->id }}')"
                                            class="text-emerald-600 hover:text-emerald-800" title="Tandai selesai + laporan">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if ($this->canWrite(39))
                                        <button type="button" wire:click="openEdit('{{ $r->id }}')"
                                            class="text-blue-600 hover:text-blue-800" title="Edit / tambah dokumentasi foto">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if ($r->status !== 'selesai' && $this->canWrite(39))
                                        <button type="button" wire:click="batal('{{ $r->id }}')"
                                            wire:confirm="Tandai record ini BATAL? (jejak tetap tersimpan)"
                                            class="text-gray-500 hover:text-gray-700" title="Tandai batal">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                    @endif
                                    @if ($r->status !== 'selesai' && $this->canDelete(39))
                                        <button type="button" wire:click="hapus('{{ $r->id }}')"
                                            wire:confirm="Hapus record perawatan ini? (hanya boleh untuk yang belum selesai)"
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
                        <tr>
                            <td colspan="9" class="px-4 py-6 text-center text-sm text-gray-500">
                                Belum ada record perawatan{{ $search || $statusFilter || $jenisFilter || $bulanFilter || $assetFilter ? ' yang cocok filter.' : '.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4 text-sm text-gray-500">{{ $records->links() }}</div>
    </div>
    {{-- ===== Modal Form Tambah/Edit ===== --}}
    <div x-show="showForm" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showForm = false"></div>
        <div class="flex items-center justify-center min-h-full p-4">
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-2xl" @click.stop>
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">{{ $editId ? 'Edit Record Perawatan' : 'Tambah Jadwal Perawatan' }}</h3>
                    <button type="button" @click="showForm = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Aset <span class="text-red-500">*</span></label>
                            <select wire:model="fAsset"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="">— Pilih aset —</option>
                                @foreach ($assets as $a)
                                    <option value="{{ $a->id }}">{{ $a->kode_inventaris }} — {{ $a->nama }}</option>
                                @endforeach
                            </select>
                            @error('fAsset')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis <span class="text-red-500">*</span></label>
                            <select wire:model="fJenis"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                <option value="rutin">Rutin</option>
                                <option value="perbaikan">Perbaikan</option>
                                <option value="inspeksi">Inspeksi</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Jadwal <span class="text-red-500">*</span></label>
                            <input type="date" wire:model="fTanggal"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('fTanggal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Judul Pekerjaan <span class="text-red-500">*</span></label>
                            <input type="text" wire:model="fJudul" maxlength="150" placeholder="mis. Servis berkala mesin / Ganti ban / Kalibrasi alat"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @error('fJudul')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Rencana</label>
                            <textarea wire:model="fCatatan" rows="2" maxlength="2000"
                                placeholder="Apa yang harus dikerjakan pada perawatan ini — catatan ini terbawa ke jadwal berikutnya bila interval diisi"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Pelaksana</label>
                            <input type="text" wire:model="fPelaksana" maxlength="120" placeholder="Teknisi / vendor (opsional)"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Interval Pengulangan (bulan)</label>
                            <input type="number" wire:model="fInterval" min="0" max="120"
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <p class="text-xs text-gray-400 mt-1">0 = sekali saja. N = saat ditandai selesai, jadwal berikutnya otomatis dibuat (tanggal selesai + N bulan).</p>
                            @error('fInterval')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        </div>
                        <div class="md:col-span-2 space-y-2">
                            <label class="block text-sm font-medium text-gray-700">
                                Dokumentasi Foto (maks {{ \App\Livewire\Aset\MaintenanceList::MAX_FOTOS }}, auto-resize ≤600px)
                            </label>
                            <input type="file" wire:model="fFotos" accept="image/*" multiple
                                class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 focus:outline-none">
                            <div wire:loading wire:target="fFotos" class="text-xs text-indigo-600">Mengunggah…</div>
                            @error('fFotos')<p class="text-xs text-red-600">{{ $message }}</p>@enderror
                            @error('fFotos.*')<p class="text-xs text-red-600">{{ $message }}</p>@enderror

                            @if ($existingFotos)
                                <p class="text-xs text-gray-500">Foto tersimpan — centang untuk menghapus:</p>
                                <div class="grid grid-cols-3 md:grid-cols-5 gap-2">
                                    @foreach ($existingFotos as $p)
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
                    </div>
                </div>
                <div class="flex justify-end gap-2 px-5 py-4 bg-gray-50 rounded-b-xl border-t border-gray-200">
                    <button type="button" @click="showForm = false"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="button" wire:click="save" wire:loading.attr="disabled"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg hover:from-indigo-600 hover:to-indigo-700 shadow-sm">
                        <span wire:loading.remove wire:target="save">Simpan</span>
                        <span wire:loading wire:target="save">Menyimpan…</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Modal Tandai Selesai ===== --}}
    <div x-show="showSelesai" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-gray-500 bg-opacity-75" @click="showSelesai = false"></div>
        <div class="flex items-center justify-center min-h-full p-4">
            <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg" @click.stop>
                <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                    <h3 class="text-lg font-semibold text-gray-900">Tandai Selesai</h3>
                    <button type="button" @click="showSelesai = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <div class="rounded-lg bg-gray-50 border border-gray-200 px-3 py-2 text-sm text-gray-700">
                        {{ $selesaiJudul ?? '-' }}
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Selesai <span class="text-red-500">*</span></label>
                        <input type="date" wire:model="selesaiTanggal"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                        @error('selesaiTanggal')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan Pelaksanaan <span class="text-red-500">*</span></label>
                        <textarea wire:model="selesaiCatatan" rows="4" maxlength="2000"
                            placeholder="Jelaskan pekerjaan yang dilakukan / temuan / sparepart yang diganti…"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                        @error('selesaiCatatan')<p class="text-xs text-red-600 mt-1">{{ $message }}</p>@enderror
                        <p class="text-xs text-gray-400 mt-1">Foto hasil pengerjaan bisa ditambahkan setelah ini lewat tombol edit (ikon pensil).</p>
                    </div>
                    @if ($message)
                        <div class="rounded-lg px-3 py-2 text-sm {{ $messageType === 'success' ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' }}">
                            {{ $message }}
                        </div>
                    @endif
                </div>
                <div class="flex justify-end gap-2 px-5 py-4 bg-gray-50 rounded-b-xl border-t border-gray-200">
                    <button type="button" @click="showSelesai = false"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">Batal</button>
                    <button type="button" wire:click="simpanSelesai" wire:loading.attr="disabled"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-emerald-500 to-emerald-600 rounded-lg hover:from-emerald-600 hover:to-emerald-700 shadow-sm">
                        <span wire:loading.remove wire:target="simpanSelesai">Simpan Selesai</span>
                        <span wire:loading wire:target="simpanSelesai">Menyimpan…</span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
