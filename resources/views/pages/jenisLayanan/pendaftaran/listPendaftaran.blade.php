@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">List Pendaftaran Layanan</h1>
                        <p class="text-sm text-gray-600 mt-1">Total: <span
                                class="font-medium">{{ $pendaftarans->total() ?? 0 }} Pendaftaran</span></p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @menuPrivilege(11, 'add')
                    <a href="{{ route('pendaftaran.create') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-amber-500 to-amber-600 rounded-lg hover:from-amber-600 hover:to-amber-700 transition-all shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Baru
                    </a>
                    @endmenuPrivilege
                    @menuPrivilege(11, 'export')
                    <a href="{{ route('pendaftaran.exportAllCsv') }}"
                       class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                        </svg>
                        Export CSV
                    </a>
                    @endmenuPrivilege
                </div>
            </div>
        </div>

        @if(session('queue_number'))
            {{-- Banner cetak antrian setelah pendaftaran berhasil disimpan --}}
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 rounded-xl p-3 md:p-4 mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div class="flex items-center gap-3">
                    <svg class="w-7 h-7 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div>
                        <p class="text-sm font-semibold">
                            Pendaftaran tersimpan — nomor antrian
                            <span class="text-lg font-bold text-emerald-700">{{ session('queue_number') }}</span>
                        </p>
                        <p class="text-xs text-emerald-700/80">{{ session('queue_service', '-') }} · {{ session('queue_loket', '-') }}</p>
                    </div>
                </div>
                <button type="button"
                    onclick='printTicket({{ json_encode(["no" => session("queue_number"), "svc" => session("queue_service", "-"), "lk" => session("queue_loket", "-")]) }})'
                    class="inline-flex items-center px-4 py-2 text-sm font-bold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm">
                    🖨 Cetak Nomor Antrian
                </button>
            </div>
        @endif

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <!-- Tools Section -->
            <form method="GET" class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-4">
                <div class="flex flex-wrap items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Layanan:</label>
                        <select name="layanan" id="filter-layanan"
                            class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <option value="all">Semua</option>
                            @foreach($jenisPengujians as $jp)
                                <option value="{{ $jp->id }}" {{ (string) request('layanan', 'all') === (string) $jp->id ? 'selected' : '' }}>
                                    {{ $jp->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Status:</label>
                        <select name="status"
                            class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                            <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua</option>
                            <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Diterima</option>
                            <option value="0" {{ request('status') === '0' ? 'selected' : '' }}>Ditolak</option>
                        </select>
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600">Tanggal:</label>
                        <input type="date" name="date_from" value="{{ request('date_from', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                            class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <span class="text-sm text-gray-500">s/d</span>
                        <input type="date" name="date_to" value="{{ request('date_to', \Carbon\Carbon::now()->format('Y-m-d')) }}"
                            class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>

                    <div class="flex items-center gap-2">
                        <label class="text-sm text-gray-600 whitespace-nowrap">Nopol / No. Uji:</label>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Cari nopol atau no uji..."
                            class="text-sm border border-gray-200 rounded-lg py-2 px-3 w-44 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <button type="submit"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        <!-- Filter Icon -->
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 14.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-6.586L3.293 6.707A1 1 0 013 6V4z" />
                        </svg>
                        Filter
                    </button>

                    <a href="{{ route('pendaftaran.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                        Reset
                    </a>
                </div>
            </form>

            <!-- Table -->
            <div class="overflow-x-auto -mx-3 md:-mx-4">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead>
                            <tr class="bg-gray-50">
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    No</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">
                                    Nama Pemilik</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    No. Pol / Uji</th>
                                <th
                                    class="hidden md:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Jenis Kendaraan</th>
                                <th
                                    class="hidden lg:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Jenis Layanan</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Tgl Daftar</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Status</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pendaftarans as $pendaftaran)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <!-- Kolom No. -->
                                    <td class="px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ $loop->iteration }}
                                    </td>

                                    <!-- Kolom Nama Pemilik -->
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col">
                                            <span
                                                class="font-medium">{{ $pendaftaran->nama_pemilik ?? optional($pendaftaran->kendaraan)->nama_pemilik ?? 'N/A' }}</span>
                                        </div>
                                    </td>

                                    <!-- Kolom No. Pol / Uji -->
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col space-y-1 text-center">
                                            <span>{{ optional($pendaftaran->kendaraan)->nomor_kendaraan ?? 'N/A' }}</span>
                                            <span>{{ optional($pendaftaran->kendaraan)->nomor_uji ?? 'N/A' }}</span>
                                        </div>
                                    </td>

                                    <!-- Kolom Jenis Kendaraan -->
                                    <td
                                        class="hidden md:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ optional($pendaftaran->jenisKendaraan)->name ?? 'N/A' }}
                                    </td>

                                    <!-- Kolom Jenis Layanan -->
                                    <td
                                        class="hidden lg:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ optional($pendaftaran->jenisPengujian)->name ?? 'N/A' }}
                                    </td>

                                    <!-- Kolom Tgl Daftar -->
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        @php
    if (is_array($pendaftaran)) {
        $created = $pendaftaran['created_at'] ?? $pendaftaran['created'] ?? null;
    } else {
        $created = $pendaftaran->created_at ?? null;
    }
                                        @endphp
                                        <span>{{ $created ? \Carbon\Carbon::parse($created)->format('d-m-Y') : '-' }}</span>
                                    </td>

                                    <!-- Kolom Status -->
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        @php
    $statusMap = [
        0 => [
            'label' => 'Menunggu',
            'color' => 'bg-yellow-100 text-yellow-800',
        ],
        1 => [
            'label' => 'Diterima',
            'color' => 'bg-emerald-100 text-emerald-800',
        ],
        2 => ['label' => 'Ditolak', 'color' => 'bg-red-100 text-red-800'],
    ];

    // Support both array-based items (controller mapped arrays)
    // and object/model items. This avoids "Attempt to read property on array" errors.
    if (is_array($pendaftaran)) {
        $statusVal = $pendaftaran['status_pendaftaran'] ?? $pendaftaran['status'] ?? null;
    } else {
        $statusVal = $pendaftaran->status_pendaftaran ?? $pendaftaran->status ?? null;
    }

    $statusInfo = $statusMap[$statusVal] ?? [
        'label' => 'Tidak Diketahui',
        'color' => 'bg-gray-100 text-gray-800',
    ];
                                        @endphp
                                        <span
                                            class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusInfo['color'] }}">
                                            {{ $statusInfo['label'] }}
                                        </span>
                                    </td>

                                    <!-- Kolom Aksi -->
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center space-x-2">
                                            <a href="{{ route('pendaftaran.show', $pendaftaran->id) }}" class="text-blue-600 hover:text-blue-800" title="Lihat">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>

                                            @if ($pendaftaran->queue)
                                                <button type="button" class="text-indigo-600 hover:text-indigo-800" title="Cetak Nomor Antrian"
                                                    onclick="printTicketRow('{{ $pendaftaran->id }}')">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                                    </svg>
                                                </button>
                                                <button type="button" class="text-blue-600 hover:text-blue-800" title="Panggil Antrian"
                                                    onclick="callRow('{{ $pendaftaran->id }}', this)">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                                                    </svg>
                                                </button>
                                            @endif

                                            @php
    // Determine the created_at value for both array and model items
    if (is_array($pendaftaran)) {
        $createdVal = $pendaftaran['created_at'] ?? $pendaftaran['created'] ?? null;
    } else {
        $createdVal = $pendaftaran->created_at ?? null;
    }
    $isToday = $createdVal ? \Carbon\Carbon::parse($createdVal)->isToday() : false;
                                            @endphp

                                            @if($isToday)
                                                @menuPrivilege(11, 'edit')
                                                <a href="{{ route('pendaftaran.edit', $pendaftaran->id) }}" class="text-emerald-600 hover:text-emerald-800" title="Ubah">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                </a>
                                                @endmenuPrivilege
                                                @menuPrivilege(11, 'delete')
                                                <button type="button" class="text-red-600 hover:text-red-800" title="Hapus"
                                                    onclick="confirmDelete('{{ $pendaftaran->id }}')">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                                {{-- Hidden delete form for this row --}}
                                                <form id="delete-form-{{ $pendaftaran->id }}" action="{{ route('pendaftaran.destroy', $pendaftaran->id) }}" method="POST" class="hidden">
                                                    @csrf
                                                    @method('DELETE')
                                                </form>
                                                @endmenuPrivilege
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-4 text-center text-gray-500">
                                        Tidak ada data pendaftaran yang tersedia.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div class=" mt-4">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-gray-600">Menampilkan {{ $pendaftarans->count() }} dari
                        {{ $pendaftarans->total() }} hasil
                    </div>
                    <div>
                        {{ $pendaftarans->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection


{{-- <div class="flex items-center justify-between mt-4">
    <div class="flex items-center">
        <label class="text-sm text-gray-600 mr-2">Baris per halaman:</label>
        <select
            class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            <option>25</option>
            <option>50</option>
            <option>100</option>
        </select>
    </div>
    <div class="flex items-center space-x-2">
        <button
            class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50"
            disabled>
            Previous
        </button>
        <div class="text-sm text-gray-500">Page 1 of 1</div>
        <button
            class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50"
            disabled>
            Next
        </button>
    </div>
</div> --}}

{{-- Template tiket thermal pendek (hanya tercetak saat print) --}}
<div id="ticketPrint">
    <div style="text-align:center;">
        <p style="font-size:10px;font-weight:bold;margin:0;">UPT PENGUJIAN KENDARAAN BERMOTOR</p>
        <p style="font-size:9px;margin:0 0 3px;">DISHUB KOTA BATU</p>
        <p style="border-top:1px dashed #000;margin:0;"></p>
        <p id="tkNumber" style="font-size:34px;font-weight:bold;margin:2px 0;letter-spacing:2px;">A001</p>
        <p id="tkService" style="font-size:11px;margin:0;">Uji Berkala</p>
        <p id="tkLoket" style="font-size:10px;margin:0;">Loket 1</p>
        <p id="tkTime" style="font-size:9px;margin:2px 0 0;">&nbsp;</p>
        <p style="border-top:1px dashed #000;margin:3px 0 0;"></p>
        <p style="font-size:9px;margin:2px 0 0;">Menunggu dipanggil — terima kasih.</p>
    </div>
</div>

{{-- Modal panggilan antrian (popup besar + suara) --}}
<div id="callModal" class="hidden fixed inset-0 z-[100] bg-black/60 flex items-center justify-center p-4">
    <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-center">
        <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Nomor Antrian Dipanggil</p>
        <div id="callModalNumber" class="text-7xl font-extrabold my-3">A001</div>
        <p id="callModalService" class="text-lg text-gray-700 font-medium">&nbsp;</p>
        <p id="callModalLoket" class="text-base text-gray-600 mt-1">&nbsp;</p>
        <p class="text-sm text-gray-500 mt-3">Silahkan menuju loket pelayanan</p>
        <button type="button" onclick="document.getElementById('callModal').classList.add('hidden')"
            class="mt-5 px-6 py-2 text-sm font-bold text-white bg-gray-800 rounded-lg hover:bg-gray-900">Tutup</button>
    </div>
</div>
<style>
    #ticketPrint { display: none; }
    @media print {
        body * { visibility: hidden; }
        #ticketPrint, #ticketPrint * { visibility: visible; }
        #ticketPrint {
            display: block; position: absolute; left: 0; top: 0;
            width: 72mm; font-family: Arial, Helvetica, sans-serif; color: #000;
        }
        @page { margin: 3mm; size: 80mm auto; }
    }
</style>

@push('scripts')
    <script>
        // Map tiket per baris pendaftaran (untuk tombol Cetak Nomor Antrian)
        @php
            $rowTickets = $pendaftarans->mapWithKeys(function ($p) {
                return [$p->id => [
                    'no'  => $p->queue?->queue_number,
                    'svc' => $p->jenisPengujian?->name ?? '-',
                    'lk'  => $p->jenisPengujian?->loket?->name ?? '-',
                ]];
            })->filter(function ($t) {
                return !empty($t['no']);
            });
        @endphp
        const ROW_TICKETS = @json($rowTickets);

        function printTicket(t) {
            if (!t || !t.no) return;
            document.getElementById('tkNumber').textContent = t.no;
            document.getElementById('tkService').textContent = t.svc ?? '-';
            document.getElementById('tkLoket').textContent = t.lk ?? '-';
            document.getElementById('tkTime').textContent =
                new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID', { hour12: false });
            window.print();
        }
        function printTicketRow(id) {
            if (ROW_TICKETS[id]) printTicket(ROW_TICKETS[id]);
        }

        // ===== Panggil antrian per pendaftaran (kolom aksi) =====
        const CSRF = '{{ csrf_token() }}';

        function showCallPopup(d) {
            document.getElementById('callModalNumber').textContent = d.queue_number;
            document.getElementById('callModalNumber').className =
                'text-7xl font-extrabold my-3 ' + (d.type === 'A' ? 'text-blue-600' : 'text-emerald-600');
            document.getElementById('callModalService').textContent = d.service ?? '';
            document.getElementById('callModalLoket').textContent = d.loket ? '→ ' + d.loket : '';
            document.getElementById('callModal').classList.remove('hidden');
        }

        function announceQueue(queueNumber, service) {
            if (!('speechSynthesis' in window)) return;
            try {
                const u = new SpeechSynthesisUtterance(
                    `Nomor antrian ${queueNumber}. ${service ?? ''}. Silahkan menuju loket pelayanan.`);
                u.lang = 'id-ID'; u.rate = 0.85;
                speechSynthesis.cancel();
                speechSynthesis.speak(u);
            } catch (e) { /* diamkan */ }
        }

        async function callRow(id, btn) {
            btn.disabled = true;
            btn.classList.add('opacity-50');
            try {
                const res = await fetch(`/api/queue/panggil/${id}`, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                });
                const data = await res.json().catch(() => ({}));
                if (res.ok && data.success) {
                    showCallPopup(data);
                    announceQueue(data.queue_number, data.service);
                    const badge = document.createElement('span');
                    badge.className = 'inline-flex px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800';
                    badge.title = 'Sudah dipanggil pukul ' + (data.calledAt ?? '');
                    badge.textContent = 'Dipanggil';
                    btn.replaceWith(badge);
                } else {
                    alert(data.message || 'Gagal memanggil antrian.');
                    btn.disabled = false;
                    btn.classList.remove('opacity-50');
                }
            } catch (e) {
                alert('Terjadi kesalahan koneksi.');
                btn.disabled = false;
                btn.classList.remove('opacity-50');
            }
        }
    </script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Show flash messages (success / error) using SweetAlert2 when present in session
            @if(session('success'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: @json(session('success')),
                        timer: 2500,
                        showConfirmButton: false,
                    });
                } else {
                    alert(@json(session('success')));
                }
            @endif

            @if(session('warning'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan',
                        text: @json(session('warning')),
                    });
                } else {
                    alert(@json(session('warning')));
                }
            @endif

            @if(session('error'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: @json(session('error')),
                    });
                } else {
                    alert(@json(session('error')));
                }
            @endif
        });
    </script>
@endpush

@push('scripts')
    <script>
        function confirmDelete(id) {
            const submitDelete = () => {
                const form = document.getElementById('delete-form-' + id);
                if (form) form.submit();
            };

            // Use SweetAlert2 if available
            if (window.Swal) {
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: 'Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Hapus',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        submitDelete();
                    }
                });
            } else {
                if (confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                    submitDelete();
                }
            }
        }
    </script>
@endpush