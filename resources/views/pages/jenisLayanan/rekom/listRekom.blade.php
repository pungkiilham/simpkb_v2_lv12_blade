@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Header Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $pageTitle }}</h1>
                        <p class="text-sm text-gray-600 mt-1">Total: <span class="font-medium">{{ $total }}
                                Kendaraan</span></p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">

            <!-- Filter Bar -->
            <form method="GET" action="{{ route('listrekom') }}"
                class="flex flex-col md:flex-row flex-wrap gap-2 mb-4 items-end">

                {{-- Tanggal --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $tanggalFilter }}"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                </div>

                {{-- Jenis Layanan --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Jenis Layanan</label>
                    <select name="layanan"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">Semua Layanan</option>
                        @foreach ($jenisPengujians as $jenis)
                            <option value="{{ $jenis->id }}"
                                {{ request('layanan') == $jenis->id ? 'selected' : '' }}>
                                {{ $jenis->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- Status --}}
                <div class="flex flex-col gap-1">
                    <label class="text-xs text-gray-500 font-medium">Status</label>
                    <select name="status"
                        class="text-sm border border-gray-200 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">Semua Status</option>
                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Diproses
                        </option>
                        <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>Diterima</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>

                {{-- Search --}}
                <div class="flex flex-col gap-1 flex-1 min-w-[180px]">
                    <label class="text-xs text-gray-500 font-medium">Cari</label>
                    <div class="relative">
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Nama, No. Pol, No. Uji..."
                            class="w-full pl-10 pr-4 py-2 text-sm border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500/20" />
                        <svg class="absolute left-3 top-2.5 h-5 w-5 text-gray-400" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </div>
                </div>

                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                    Filter
                </button>
                <a href="{{ route('listrekom') }}"
                    class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                    Reset
                </a>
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
                                    Status</th>
                                <th
                                    class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($pengujians as $i => $p)
                                @php
                                    $kendaraan = optional($p->kendaraan);
                                    $pendaftaran = optional($p->pendaftaran);
                                    $jenisLayanan = optional($pendaftaran->jenisPengujian);
                                    $jenisKendaraan = optional($pendaftaran->jenisKendaraan);
                                    $hasil = $p->hasil_pengujian;
                                @endphp
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ $pengujians->firstItem() + $i }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900 font-medium">
                                        {{ $kendaraan->nama_pemilik ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col space-y-1 text-center">
                                            <span>{{ $kendaraan->nomor_kendaraan ?? '-' }}</span>
                                            <span class="text-gray-500">{{ $kendaraan->nomor_uji ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-2 py-2 text-sm text-gray-900 text-center">
                                        {{ $jenisKendaraan->name ?? '-' }}
                                    </td>
                                    <td class="hidden lg:table-cell px-2 py-2 text-sm text-gray-900 text-center">
                                        {{ $jenisLayanan->name ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        @if ($hasil === 2)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-emerald-100 text-emerald-800">Diterima</span>
                                        @elseif ($hasil === 1)
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Ditolak</span>
                                        @else
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum</span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center space-x-2">
                                            @php
                                                $areaTujuan = $pendaftaran->area_id && $pendaftaran->dataArea
                                                    ? ($pendaftaran->dataArea->area_code . ' - ' . $pendaftaran->dataArea->area_name)
                                                    : '';
                                            @endphp
                                            @if (!$hasil || $hasil === 3)
                                                {{-- Belum diproses (null, 0, atau 3=dalam proses): tombol proses --}}
                                                @menuPrivilege(15, 'edit')
                                                    <button
                                                    data-owner="{{ $kendaraan->nama_pemilik ?? '-' }}"
                                                    data-plate="{{ $kendaraan->nomor_kendaraan ?? '-' }}"
                                                    data-uji="{{ $kendaraan->nomor_uji ?? '-' }}"
                                                    data-rangka="{{ $kendaraan->nomor_rangka ?? '-' }}"
                                                    data-service="{{ $jenisLayanan->name ?? '-' }}"
                                                    data-area="{{ $areaTujuan }}"
                                                    data-state="confirm"
                                                    data-id="{{ $p->id }}"
                                                    onclick="openRekomModalFromEl(this)"
                                                    class="text-emerald-600 hover:text-emerald-800"
                                                    title="Proses Rekom">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    </button>
                                                @endmenuPrivilege
                                            @else
                                                {{-- Sudah diproses: tombol lihat --}}
                                                @menuPrivilege(15, 'view')
                                                <button
                                                    data-owner="{{ $kendaraan->nama_pemilik ?? '-' }}"
                                                    data-plate="{{ $kendaraan->nomor_kendaraan ?? '-' }}"
                                                    data-uji="{{ $kendaraan->nomor_uji ?? '-' }}"
                                                    data-rangka="{{ $kendaraan->nomor_rangka ?? '-' }}"
                                                    data-service="{{ $jenisLayanan->name ?? '-' }}"
                                                    data-area="{{ $areaTujuan }}"
                                                    data-state="{{ $hasil === 2 ? 'success' : 'error' }}"
                                                    data-id="{{ $p->id }}"
                                                    data-processed-at="{{ $p->updated_at ? \Carbon\Carbon::parse($p->updated_at)->locale('id')->translatedFormat('d M Y') . ' • ' . \Carbon\Carbon::parse($p->updated_at)->format('H.i') : '' }}"
                                                    onclick="openRekomModalFromEl(this)"
                                                    class="text-blue-600 hover:text-blue-800" title="Lihat Detail">
                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                    </svg>
                                                </button>
                                                @endmenuPrivilege
                                                @menuPrivilege(15, 'export')
                                                @if ($hasil === 2)
                                                    <a href="{{ route('listrekom.preview', $p) }}" target="_blank"
                                                        rel="noopener" class="text-emerald-600 hover:text-emerald-800"
                                                        title="Preview & Cetak PDF">
                                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                            stroke-width="2" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                                        </svg>
                                                    </a>
                                                @endif
                                                @endmenuPrivilege
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-4 py-8 text-center text-gray-400 text-sm">
                                        Tidak ada data rekom untuk tanggal ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Pagination --}}
            @if ($pengujians->hasPages())
                <div class="mt-4 px-2">
                    {{ $pengujians->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- MODAL -->
    <div id="rekomModal" class="fixed inset-0 z-[60] flex items-center justify-center hidden p-4">
        <div class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm" onclick="closeRekomModal()"></div>
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md transform transition-all duration-300 scale-95 opacity-0 overflow-y-auto max-h-[90vh]"
            id="modalContent">

            <div class="bg-gray-50 border-b border-gray-100 px-6 py-4 flex justify-between items-center">
                <h3 id="modalTitle" class="font-bold text-gray-800 uppercase text-xs tracking-widest">Informasi Kendaraan
                </h3>
                <button onclick="closeRekomModal()" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6">
                <!-- Vehicle Data Card -->
                <div id="vehicleRecap" class="bg-slate-50 border border-slate-200 rounded-xl p-4 mb-6 space-y-2 text-sm">
                    <div class="flex justify-between">
                        <span class="text-gray-500">Pemilik</span>
                        <span id="dataOwner" class="font-bold text-gray-900 text-right">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No Polisi</span>
                        <span id="dataPlate" class="font-bold text-gray-900">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No Uji</span>
                        <span id="dataUji" class="font-bold text-gray-900">-</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-gray-500">No Rangka</span>
                        <span id="dataRangka" class="font-mono font-bold text-gray-900">-</span>
                    </div>
                    <div class="pt-2 mt-2 border-t border-slate-200 flex justify-between">
                        <span class="text-gray-500">Layanan</span>
                        <span id="dataService" class="font-bold text-indigo-600">-</span>
                    </div>
                    <div id="dataAreaRow" class="flex justify-between hidden">
                        <span class="text-gray-500">Daerah Tujuan</span>
                        <span id="dataArea" class="font-bold text-gray-900 text-right">-</span>
                    </div>
                </div>

                <!-- STATE: CONFIRM -->
                <div id="viewConfirm" class="hidden text-center">
                    <p class="text-gray-500 text-sm mb-4">Lakukan lookup data kementrian terlebih dahulu. Tombol proses akan aktif setelah lookup berhasil.</p>
                    <p id="lookupStatus" class="text-xs mb-4 p-2 rounded-lg hidden"></p>
                    <div class="flex gap-3">
                        <button type="button" onclick="closeRekomModal()"
                            class="flex-1 py-3 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Batal</button>
                        <button type="button" id="lookupBtn" onclick="lookupRekom()"
                            class="flex-1 py-3 text-sm font-bold text-black bg-yellow-400 border border-yellow-500 rounded-lg shadow-md hover:bg-yellow-500 transition-colors">Lookup Data</button>
                        <button type="button" id="processBtn" onclick="processRekom()"
                            class="flex-1 py-3 text-sm font-bold text-white bg-blue-600 rounded-lg shadow-md hover:bg-blue-700 transition-colors opacity-60 cursor-not-allowed" disabled>Proses</button>
                    </div>
                </div>

                <!-- STATE: SUCCESS -->
                <div id="viewSuccess" class="hidden">
                    <div class="flex flex-col items-center text-center mb-6">
                        <div
                            class="w-12 h-12 bg-emerald-100 text-emerald-600 rounded-full flex items-center justify-center mb-3">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <h4 class="text-lg font-bold text-gray-900">Proses Berhasil</h4>
                        <div class="mt-2 px-3 py-1 bg-emerald-50 rounded-full inline-flex items-center gap-2">
                            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <span id="successDateTime" class="text-xs font-semibold text-emerald-700"></span>
                        </div>
                    </div>
                    <button onclick="closeRekomModal()"
                        class="w-full py-3 text-sm font-bold text-white bg-gray-800 rounded-lg hover:bg-gray-900 transition-colors">Selesai</button>
                </div>

                <!-- STATE: ERROR -->
                <div id="viewError" class="hidden text-center py-2">
                    <div
                        class="w-12 h-12 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <h4 class="text-lg font-bold text-gray-900 mb-1">Data Gagal Diproses</h4>
                    <p id="errorMessage" class="text-gray-500 text-sm mb-6">Data tidak ditemukan atau sudah kadaluarsa.</p>
                    <button onclick="closeRekomModal()"
                        class="w-full py-3 text-sm font-bold text-white bg-red-600 rounded-lg hover:bg-red-700 transition-colors">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        const prosesBaseUrl = "{{ url('/listrekom') }}";
        const csrfToken = '{{ csrf_token() }}';
        let currentPengujianId = null;
        let needsReload = false;
        let lookupDone = false;
        let lookupInProgress = false;
        let processInProgress = false;

        function openRekomModalFromEl(el) {
            const d = el.dataset;
            openRekomModal(d.owner, d.plate, d.uji, d.rangka, d.service, d.state, d.id, d.area || '', d.processedAt || '');
        }

        function getCurrentDateTime() {
            const now = new Date();
            const d = now.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
            const t = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
            return `${d} • ${t}`;
        }

        function openRekomModal(owner, plate, uji, rangka, service, state, pengujianId, area = '', processedAt = '') {
            const modal = document.getElementById('rekomModal');
            const content = document.getElementById('modalContent');

            currentPengujianId = pengujianId;

            document.getElementById('dataOwner').innerText = owner;
            document.getElementById('dataPlate').innerText = plate;
            document.getElementById('dataUji').innerText = uji;
            document.getElementById('dataRangka').innerText = rangka;
            document.getElementById('dataService').innerText = service;

            const areaRow = document.getElementById('dataAreaRow');
            const areaEl = document.getElementById('dataArea');
            if (area) {
                areaEl.innerText = area;
                areaRow.classList.remove('hidden');
            } else {
                areaEl.innerText = '-';
                areaRow.classList.add('hidden');
            }

            ['viewConfirm', 'viewSuccess', 'viewError'].forEach(id =>
                document.getElementById(id).classList.add('hidden')
            );

            lookupDone = false;
            lookupInProgress = false;
            processInProgress = false;
            const lookupBtn = document.getElementById('lookupBtn');
            const processBtn = document.getElementById('processBtn');
            const lookupStatus = document.getElementById('lookupStatus');
            if (lookupBtn) {
                lookupBtn.disabled = false;
                lookupBtn.innerText = 'Lookup Data';
            }
            if (processBtn) {
                processBtn.disabled = true;
                processBtn.classList.add('opacity-60', 'cursor-not-allowed');
                processBtn.innerText = 'Proses';
            }
            if (lookupStatus) {
                lookupStatus.className = 'text-xs mb-4 p-2 rounded-lg hidden';
                lookupStatus.innerText = '';
            }

            if (state === 'confirm') {
                document.getElementById('viewConfirm').classList.remove('hidden');
                document.getElementById('modalTitle').innerText = "Konfirmasi Proses";
            } else if (state === 'success') {
                document.getElementById('viewSuccess').classList.remove('hidden');
                document.getElementById('successDateTime').innerText = processedAt || getCurrentDateTime();
                document.getElementById('modalTitle').innerText = "Detail Rekom Selesai";
            } else if (state === 'error') {
                document.getElementById('viewError').classList.remove('hidden');
                document.getElementById('errorMessage').innerText = 'Data tidak ditemukan di system kementrian';
                document.getElementById('modalTitle').innerText = "Status Gagal";
            }

            modal.classList.remove('hidden');
            setTimeout(() => {
                content.classList.remove('scale-95', 'opacity-0');
                content.classList.add('scale-100', 'opacity-100');
            }, 50);
        }

        function setLookupStatus(message, kind = 'info') {
            const lookupStatus = document.getElementById('lookupStatus');
            if (!lookupStatus) return;

            lookupStatus.classList.remove('hidden', 'bg-blue-50', 'text-blue-700', 'border', 'border-blue-200', 'bg-green-50', 'text-green-700', 'border-green-200', 'bg-red-50', 'text-red-700', 'border-red-200');

            if (kind === 'success') {
                lookupStatus.classList.add('bg-green-50', 'text-green-700', 'border', 'border-green-200');
            } else if (kind === 'error') {
                lookupStatus.classList.add('bg-red-50', 'text-red-700', 'border', 'border-red-200');
            } else {
                lookupStatus.classList.add('bg-blue-50', 'text-blue-700', 'border', 'border-blue-200');
            }

            lookupStatus.innerText = message;
            lookupStatus.classList.remove('hidden');
        }

        function setProcessButtonEnabled(enabled) {
            const processBtn = document.getElementById('processBtn');
            if (!processBtn) return;

            processBtn.disabled = !enabled;
            if (enabled) {
                processBtn.classList.remove('opacity-60', 'cursor-not-allowed');
            } else {
                processBtn.classList.add('opacity-60', 'cursor-not-allowed');
            }
        }

        function lookupRekom() {
            if (lookupInProgress || processInProgress) return;

            lookupInProgress = true;
            const lookupBtn = document.getElementById('lookupBtn');
            if (lookupBtn) {
                lookupBtn.disabled = true;
                lookupBtn.innerText = 'Lookup...';
            }
            setProcessButtonEnabled(false);
            setLookupStatus('Sedang mengambil data lastexam dari sistem kementrian...', 'info');

            fetch(`${prosesBaseUrl}/${currentPengujianId}/lookup`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                },
                body: '_method=PATCH',
            })
            .then(response => response.json().then(data => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                if (ok && data.success) {
                    lookupDone = true;
                    setLookupStatus(data.message || 'Lookup data kementrian berhasil.', 'success');
                    setProcessButtonEnabled(true);
                } else {
                    lookupDone = false;
                    setLookupStatus(data.message || 'Data tidak ditemukan di system kementrian', 'error');
                    setProcessButtonEnabled(false);
                }
            })
            .catch(() => {
                lookupDone = false;
                setLookupStatus('Gagal menghubungi sistem kementrian.', 'error');
                setProcessButtonEnabled(false);
            })
            .finally(() => {
                lookupInProgress = false;
                if (lookupBtn) {
                    lookupBtn.disabled = false;
                    lookupBtn.innerText = 'Lookup Ulang';
                }
            });
        }

        function processRekom() {
            if (processInProgress || lookupInProgress) return;
            if (!lookupDone) {
                setLookupStatus('Silakan lookup data kementrian terlebih dahulu.', 'error');
                return;
            }

            processInProgress = true;
            const processBtn = document.getElementById('processBtn');
            const lookupBtn = document.getElementById('lookupBtn');
            if (processBtn) {
                processBtn.disabled = true;
                processBtn.innerText = 'Memproses...';
            }
            if (lookupBtn) lookupBtn.disabled = true;

            fetch(`${prosesBaseUrl}/${currentPengujianId}/proses`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'Accept': 'application/json',
                },
                body: '_method=PATCH',
            })
            .then(response => response.json().then(data => ({ ok: response.ok, data })))
            .then(({ ok, data }) => {
                document.getElementById('viewConfirm').classList.add('hidden');
                if (ok && data.success) {
                    document.getElementById('viewSuccess').classList.remove('hidden');
                    document.getElementById('successDateTime').innerText = data.processed_at || getCurrentDateTime();
                    document.getElementById('modalTitle').innerText = "Proses Selesai";
                    needsReload = true;
                } else {
                    document.getElementById('viewError').classList.remove('hidden');
                    document.getElementById('errorMessage').innerText = data.message || 'Data tidak ditemukan di system kementrian';
                    document.getElementById('modalTitle').innerText = "Status Gagal";
                }
            })
            .catch(() => {
                document.getElementById('viewConfirm').classList.add('hidden');
                document.getElementById('viewError').classList.remove('hidden');
                document.getElementById('errorMessage').innerText = 'Data tidak ditemukan di system kementrian';
                document.getElementById('modalTitle').innerText = "Status Gagal";
            })
            .finally(() => {
                processInProgress = false;
                if (processBtn) {
                    processBtn.innerText = 'Proses';
                }
                if (!needsReload) {
                    if (lookupBtn) lookupBtn.disabled = false;
                    setProcessButtonEnabled(lookupDone);
                }
            });
        }

        function closeRekomModal() {
            const modal = document.getElementById('rekomModal');
            const content = document.getElementById('modalContent');
            content.classList.replace('scale-100', 'scale-95');
            content.classList.replace('opacity-100', 'opacity-0');
            setTimeout(() => {
                modal.classList.add('hidden');
                if (needsReload) {
                    needsReload = false;
                    window.location.reload();
                }
            }, 200);
        }
    </script>
@endsection
