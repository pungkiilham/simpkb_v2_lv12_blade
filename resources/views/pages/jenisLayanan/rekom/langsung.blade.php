@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        <input type="hidden" id="rlCsrfToken" value="{{ csrf_token() }}">

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex items-center">
                <div class="p-1.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg mr-2 flex-shrink-0">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Rekom Langsung</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Dua form layanan kementrian langsung dari data kendaraan — tanpa pendaftaran. <span class="font-semibold text-amber-600">Khusus role vendor.</span></p>
                </div>
            </div>
        </div>

        <!-- Info: dua form -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 md:p-4 mb-4">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div class="text-xs md:text-sm text-amber-800 leading-relaxed space-y-1">
                    <p><b>1. Cek Status</b> — lihat data penerbitan terakhir kendaraan di sistem kementrian (API <i>CEK DATA PENERBITAN TERAKHIR</i>). <b>Read-only</b>, tidak mengubah apa pun.</p>
                    <p><b>2. Kirim Rekom</b> — kirim rekomendasi Numpang Uji Keluar / Mutasi Keluar ke kementrian (API <i>SEND DATA NUMPANG UJI KELUAR / MUTASI KELUAR</i>). <b>Menulis ke sistem kementrian</b> — selalu dengan konfirmasi dulu.</p>
                    <p>Setiap aksi tercatat di <b>Log Aktivitas</b> + tabel <b>Riwayat Rekom Langsung</b> dan dapat <b>diekspor Excel</b>.</p>
                </div>
            </div>
        </div>

        <!-- Cari Kendaraan -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-3">
                <h2 class="font-bold text-gray-800">Cari Kendaraan</h2>
                <div class="flex flex-wrap gap-2">
                    <button type="button" onclick="bukaManual('cek')"
                        class="px-3 py-1.5 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors">
                        Cek Status — Input Manual
                    </button>
                    <button type="button" onclick="bukaManual('kirim')"
                        class="px-3 py-1.5 text-xs font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors shadow-sm">
                        Kirim Rekom — Input Manual
                    </button>
                </div>
            </div>
            <form method="GET" action="{{ route('rekom.langsung') }}" class="flex flex-col md:flex-row gap-2 mb-3">
                <input type="text" name="q" value="{{ $q }}" placeholder="Nopol / nomor uji / nama pemilik…"
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        Cari
                    </button>
                    @if ($q !== '')
                        <a href="{{ route('rekom.langsung') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($q === '')
                <p class="text-sm text-gray-400 py-4 text-center">Ketik nopol / nomor uji / nama pemilik, lalu tekan Cari.</p>
            @elseif ($kendaraans->isEmpty())
                <p class="text-sm text-gray-400 py-4 text-center">Kendaraan tidak ditemukan.</p>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nopol</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouji</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemilik</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Rangka</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-56">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($kendaraans as $k)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $k->nomor_kendaraan ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm font-mono text-gray-700">{{ $k->nomor_uji ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ $k->nama_pemilik ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm font-mono text-gray-700">{{ $k->nomor_rangka ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ $k->area->area_name ?? '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            <div class="flex gap-1.5"
                                                data-id="{{ $k->id }}"
                                                data-nopol="{{ $k->nomor_kendaraan }}"
                                                data-nouji="{{ $k->nomor_uji }}"
                                                data-nama="{{ $k->nama_pemilik }}"
                                                data-norangka="{{ $k->nomor_rangka }}"
                                                data-areacode="{{ $k->area->area_code ?? '' }}"
                                                data-areaname="{{ $k->area->area_name ?? '' }}">
                                                <button type="button" onclick="bukaCek(this)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-blue-700 bg-blue-50 border border-blue-200 rounded-lg hover:bg-blue-100 transition-colors
                                                        {{ empty($k->nomor_uji) ? 'opacity-40 cursor-not-allowed' : '' }}"
                                                    {{ empty($k->nomor_uji) ? 'disabled' : '' }} data-aksi="cek">
                                                    Cek Status
                                                </button>
                                                <button type="button" onclick="bukaKirim(this)"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors shadow-sm
                                                        {{ empty($k->nomor_uji) ? 'opacity-40 cursor-not-allowed' : '' }}"
                                                    {{ empty($k->nomor_uji) ? 'disabled' : '' }} data-aksi="kirim">
                                                    Kirim Rekom
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Ditampilkan maks. 25 kendaraan — persempit pencarian bila lebih. Baris tanpa nomor uji tidak dapat diproses.</p>
            @endif
        </div>
        <!-- Riwayat -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-3">
                <h2 class="font-bold text-gray-800">Riwayat Rekom Langsung <span class="text-xs font-normal text-gray-400">(15 terbaru)</span></h2>
                <a href="{{ route('rekom.langsung.export') }}"
                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Ekspor Excel
                </a>
            </div>

            @if ($logs->isEmpty())
                <p class="text-sm text-gray-400 py-6 text-center">Belum ada aksi Rekom Langsung.</p>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Waktu</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kendaraan</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Area</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Aksi</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Hasil</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $r)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->user_name ?: '-' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            {{ $r->nopol ?: '—' }}<br><span class="text-xs text-gray-400 font-mono">{{ $r->nouji ?: '-' }}</span>
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->jenis_label ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->area_code_tujuan ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->aksi === 'kirim')
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-purple-100 text-purple-700">KIRIM</span>
                                            @elseif ($r->aksi === 'cek')
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-blue-100 text-blue-700">CEK</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-gray-200 text-gray-600">PROSES</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->success)
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-green-100 text-green-700">BERHASIL</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-red-100 text-red-700">GAGAL</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-600 max-w-xs">
                                            <span class="block truncate" title="{{ $r->message }}">{{ $r->message ?: '—' }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Riwayat lengkap (hingga 10.000 baris) tersedia lewat <b>Ekspor Excel</b>. Baris mode manual: kolom Kendaraan/Jenis/Area bertanda "—".</p>
            @endif
        </div>
    <!-- Modal CEK STATUS -->
    <div id="rlCekModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="tutupModal('rlCekModal')"></div>
        <div class="relative min-h-screen flex items-start justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-xl mt-10 mb-10">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800">Cek Status Penerbitan Terakhir</h3>
                        <p class="text-xs text-gray-500 mt-0.5">API kementrian: <i>CEK DATA PENERBITAN TERAKHIR</i> — read-only, tidak mengubah data.</p>
                    </div>
                    <button type="button" onclick="tutupModal('rlCekModal')" class="text-gray-400 hover:text-gray-600 p-1" title="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <div id="rlCekCtx" class="hidden grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase text-gray-400">Nopol</p>
                            <p id="rlCekNopol" class="text-sm font-semibold text-gray-800"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase text-gray-400">Nama Pemilik</p>
                            <p id="rlCekNama" class="text-sm text-gray-800"></p>
                        </div>
                    </div>
                    <div>
                        <label for="rlCekNouji" class="block text-xs font-bold text-gray-600 mb-1">Nomor Uji (No Uji) <span class="text-red-500">*</span></label>
                        <input type="text" id="rlCekNouji" placeholder="Ketik nomor uji…" autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <button type="button" id="rlCekBtn" onclick="rlCek()"
                        class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        Cek Status
                    </button>
                    <p id="rlCekStatus" class="text-xs p-3 rounded-lg border hidden"></p>
                    <div id="rlCekData" class="hidden border border-green-200 bg-green-50 rounded-lg p-3">
                        <p class="text-[10px] font-bold uppercase text-green-700 mb-2">Data Penerbitan Terakhir</p>
                        <dl id="rlCekDataGrid" class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs"></dl>
                    </div>
                    <details id="rlCekRaw" class="hidden">
                        <summary class="text-xs font-semibold text-gray-500 cursor-pointer hover:text-gray-700">Response API mentah</summary>
                        <pre id="rlCekRawPre" class="mt-2 p-3 bg-gray-900 text-green-300 text-[10px] leading-relaxed rounded-lg overflow-auto max-h-64"></pre>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal KIRIM REKOM -->
    <div id="rlKirimModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="tutupModal('rlKirimModal')"></div>
        <div class="relative min-h-screen flex items-start justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-xl mt-10 mb-10">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800">Kirim Rekom</h3>
                        <p class="text-xs text-gray-500 mt-0.5">API kementrian: <i>SEND DATA NUMPANG UJI KELUAR / MUTASI KELUAR</i> — menulis ke sistem kementrian.</p>
                    </div>
                    <button type="button" onclick="tutupModal('rlKirimModal')" class="text-gray-400 hover:text-gray-600 p-1" title="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="px-5 py-4 space-y-4">
                    <div id="rlKirimCtx" class="hidden grid grid-cols-2 gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase text-gray-400">Nopol</p>
                            <p id="rlKirimNopol" class="text-sm font-semibold text-gray-800"></p>
                        </div>
                        <div>
                            <p class="text-[10px] font-bold uppercase text-gray-400">Nama Pemilik</p>
                            <p id="rlKirimNama" class="text-sm text-gray-800"></p>
                        </div>
                    </div>
                    <div>
                        <label for="rlKirimNouji" class="block text-xs font-bold text-gray-600 mb-1">Nomor Uji (No Uji) <span class="text-red-500">*</span></label>
                        <input type="text" id="rlKirimNouji" placeholder="Ketik nomor uji…" autocomplete="off"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    </div>
                    <div>
                        <label for="rlJenis" class="block text-xs font-bold text-gray-600 mb-1">Status Penerbitan <span class="text-red-500">*</span></label>
                        <select id="rlJenis"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            @foreach ($jenisList as $j)
                                <option value="{{ $j->id }}">{{ $j->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="rlArea" class="block text-xs font-bold text-gray-600 mb-1">Area Tujuan <span class="text-red-500">*</span></label>
                        <select id="rlArea" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                            @foreach ($areas as $a)
                                <option value="{{ $a->area_code }}">{{ $a->area_code }} — {{ $a->area_name }}</option>
                            @endforeach
                        </select>
                        <p class="text-[10px] text-gray-400 mt-1">Dropdown dengan pencarian — mulai mengetik nama/kode area untuk memfilter.</p>
                    </div>
                    <button type="button" id="rlKirimBtn" onclick="rlKonfirmasi()"
                        class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                        Kirim Rekom
                    </button>
                    <p id="rlKirimStatus" class="text-xs p-3 rounded-lg border hidden"></p>
                    <details id="rlKirimRaw" class="hidden">
                        <summary class="text-xs font-semibold text-gray-500 cursor-pointer hover:text-gray-700">Response API mentah</summary>
                        <pre id="rlKirimRawPre" class="mt-2 p-3 bg-gray-900 text-green-300 text-[10px] leading-relaxed rounded-lg overflow-auto max-h-64"></pre>
                    </details>
                </div>
            </div>
        </div>
    </div>

    <!-- Konfirmasi Kirim -->
    <div id="rlConfirm" class="hidden fixed inset-0 z-[60] overflow-y-auto">
        <div class="fixed inset-0 bg-black bg-opacity-60"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-md p-5">
                <h3 class="font-bold text-gray-800 mb-2">Kirim ke sistem kementrian?</h3>
                <p id="rlConfirmText" class="text-sm text-gray-600 mb-4 leading-relaxed"></p>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="tutupConfirm()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="button" id="rlConfirmYes" onclick="rlKirimEksekusi()"
                        class="px-4 py-2 text-sm font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                        Ya, Kirim
                    </button>
                </div>
            </div>
        </div>
    </div>
    <script>
        (function () {
            let rlKendaraan = null; // null = mode manual (no uji diketik langsung)
            let rlBusy = false;
            let rlSelect2Ok = false;

            const cekUrl = '{{ route('rekom.langsung.cek') }}';
            const kirimUrl = '{{ route('rekom.langsung.kirim') }}';

            const el = (id) => document.getElementById(id);

            window.tutupModal = function (id) { el(id).classList.add('hidden'); };
            window.tutupConfirm = function () { el('rlConfirm').classList.add('hidden'); };

            // Select2 (bawaan layout admin) utk dropdown area BERPENCARIAN —
            // di-guard: bila CDN tak ter-load, <select> native tetap terpakai.
            function rlSelect2Area() {
                if (rlSelect2Ok) return;
                if (window.jQuery && jQuery.fn.select2) {
                    try {
                        jQuery('#rlArea').select2({ width: '100%', placeholder: 'Cari / pilih area tujuan…' });
                        rlSelect2Ok = true;
                    } catch (e) { /* fallback native select */ }
                }
            }

            function rlCtx(prefix, k) {
                if (k) {
                    el(prefix + 'Ctx').classList.remove('hidden');
                    el(prefix + 'Nopol').textContent = k.nopol || '—';
                    el(prefix + 'Nama').textContent = k.nama || '—';
                } else {
                    el(prefix + 'Ctx').classList.add('hidden');
                }
            }

            function rlResetUI(prefix) {
                const st = el(prefix + 'Status');
                st.className = 'text-xs p-3 rounded-lg border hidden';
                st.textContent = '';
                el(prefix + 'Raw').classList.add('hidden');
                if (prefix === 'rlCek') el('rlCekData').classList.add('hidden');
                el(prefix === 'rlCek' ? 'rlCekBtn' : 'rlKirimBtn').disabled = false;
            }

            function rlSetStatus(id, kind, msg) {
                const st = el(id);
                st.className = 'text-xs p-3 rounded-lg border ' + (
                    kind === 'success' ? 'bg-green-50 text-green-700 border-green-200'
                        : kind === 'error' ? 'bg-red-50 text-red-700 border-red-200'
                            : 'bg-blue-50 text-blue-700 border-blue-200');
                st.textContent = msg;
                st.classList.remove('hidden');
            }

            function rlEsc(s) {
                return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }

            function rlShowRaw(preId, detId, obj) {
                el(preId).textContent = JSON.stringify(obj ?? {}, null, 2);
                el(detId).classList.remove('hidden');
            }

            window.bukaCek = function (btn) {
                const w = btn.closest('[data-id]');
                rlKendaraan = { id: w.dataset.id, nopol: w.dataset.nopol, nouji: w.dataset.nouji, nama: w.dataset.nama };
                rlCtx('rlCek', rlKendaraan);
                el('rlCekNouji').value = rlKendaraan.nouji || '';
                rlResetUI('rlCek');
                el('rlCekModal').classList.remove('hidden');
                el('rlCekNouji').focus();
            };

            window.bukaKirim = function (btn) {
                const w = btn.closest('[data-id]');
                rlKendaraan = { id: w.dataset.id, nopol: w.dataset.nopol, nouji: w.dataset.nouji, nama: w.dataset.nama, areacode: w.dataset.areacode };
                rlCtx('rlKirim', rlKendaraan);
                el('rlKirimNouji').value = rlKendaraan.nouji || '';
                if (rlKendaraan.areacode) {
                    el('rlArea').value = rlKendaraan.areacode;
                    if (rlSelect2Ok) jQuery('#rlArea').trigger('change');
                }
                rlResetUI('rlKirim');
                el('rlKirimModal').classList.remove('hidden');
                rlSelect2Area();
                el('rlKirimNouji').focus();
            };

            window.bukaManual = function (mode) {
                rlKendaraan = null;
                if (mode === 'cek') {
                    rlCtx('rlCek', null);
                    el('rlCekNouji').value = '';
                    rlResetUI('rlCek');
                    el('rlCekModal').classList.remove('hidden');
                    el('rlCekNouji').focus();
                } else {
                    rlCtx('rlKirim', null);
                    el('rlKirimNouji').value = '';
                    rlResetUI('rlKirim');
                    el('rlKirimModal').classList.remove('hidden');
                    rlSelect2Area();
                    el('rlKirimNouji').focus();
                }
            };

            async function rlPost(url, body) {
                if (rlBusy) return null;
                rlBusy = true;
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('rlCsrfToken').value,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(body),
                }).catch(() => null);
                rlBusy = false;
                if (!res) return { success: false, message: 'Tidak dapat terhubung ke server.' };
                return await res.json().catch(() => ({}));
            }

            window.rlCek = async function () {
                const nouji = el('rlCekNouji').value.trim();
                if (!nouji) { rlSetStatus('rlCekStatus', 'error', 'Nomor uji wajib diisi.'); return; }
                el('rlCekBtn').disabled = true;
                rlSetStatus('rlCekStatus', 'info', 'Menghubungi sistem kementrian…');
                el('rlCekData').classList.add('hidden');
                const d = await rlPost(cekUrl, { kendaraan_id: rlKendaraan ? rlKendaraan.id : null, nouji: nouji });
                el('rlCekBtn').disabled = false;
                if (d && d.success) {
                    rlSetStatus('rlCekStatus', 'success', d.message || 'Cek status berhasil.');
                    const dp = d.data_penerbitan || {};
                    const baris = [
                        ['Kode Uji', dp.exam_code], ['Penerbitan', dp.penerbitan],
                        ['Pemilik', dp.owner_name], ['No Rangka', dp.norangka],
                        ['No Mesin', dp.nomesin], ['Sertifikat', dp.sertifikat],
                        ['Tgl Uji', dp.tgluji], ['Dibuat', dp.dibuat],
                    ];
                    el('rlCekDataGrid').innerHTML = baris.map(([k, v]) =>
                        '<div><dt class="text-[10px] font-bold uppercase text-green-700">' + k + '</dt><dd class="text-gray-800 break-words">' + rlEsc(v || '—') + '</dd></div>'
                    ).join('');
                    el('rlCekData').classList.remove('hidden');
                } else {
                    rlSetStatus('rlCekStatus', 'error', (d && d.message) ? d.message : 'Cek status gagal.');
                }
                rlShowRaw('rlCekRawPre', 'rlCekRaw', d ? (d.raw || d) : null);
            };

            window.rlKonfirmasi = function () {
                const nouji = el('rlKirimNouji').value.trim();
                if (!nouji) { rlSetStatus('rlKirimStatus', 'error', 'Nomor uji wajib diisi.'); return; }
                const jenisSel = el('rlJenis');
                const jenisTxt = jenisSel.options[jenisSel.selectedIndex] ? jenisSel.options[jenisSel.selectedIndex].text : '-';
                const areaSel = el('rlArea');
                const areaTxt = areaSel.options[areaSel.selectedIndex] ? areaSel.options[areaSel.selectedIndex].text : '-';
                el('rlConfirmText').textContent = 'Nomor uji: ' + nouji + ' — ' + jenisTxt + ', area tujuan: ' + areaTxt + '. Data akan terkirim ke sistem kementrian dan tidak bisa dibatalkan dari aplikasi.';
                el('rlConfirm').classList.remove('hidden');
            };

            window.rlKirimEksekusi = async function () {
                window.tutupConfirm();
                const nouji = el('rlKirimNouji').value.trim();
                el('rlKirimBtn').disabled = true;
                rlSetStatus('rlKirimStatus', 'info', 'Mengirim ke sistem kementrian…');
                const d = await rlPost(kirimUrl, {
                    kendaraan_id: rlKendaraan ? rlKendaraan.id : null,
                    nouji: nouji,
                    jenis_pengujian_id: el('rlJenis').value,
                    area_code_tujuan: el('rlArea').value,
                });
                el('rlKirimBtn').disabled = false;
                if (d && d.success) {
                    rlSetStatus('rlKirimStatus', 'success', (d.message || 'Rekom terkirim.') + (d.processed_at ? ' (' + d.processed_at + ')' : ''));
                } else {
                    rlSetStatus('rlKirimStatus', 'error', (d && d.message) ? d.message : 'Kirim rekomendasi gagal.');
                }
                rlShowRaw('rlKirimRawPre', 'rlKirimRaw', d ? (d.raw || d) : null);
            };

            document.addEventListener('keydown', function (e) {
                if (e.key !== 'Escape') return;
                if (!el('rlConfirm').classList.contains('hidden')) { window.tutupConfirm(); return; }
                if (!el('rlKirimModal').classList.contains('hidden')) window.tutupModal('rlKirimModal');
                else if (!el('rlCekModal').classList.contains('hidden')) window.tutupModal('rlCekModal');
            });
        })();
    </script>

    </div>
@endsection