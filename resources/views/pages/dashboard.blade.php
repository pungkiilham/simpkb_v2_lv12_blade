@extends('layouts.admin')

@section('content')
    <div class="p-1 md:p-3">
        @if (session('success'))
            <div class="mb-4 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm" role="alert">
                {{ session('success') }}
            </div>
        @endif

        {{-- ===== Header + aksi cepat ===== --}}
        <div class="mb-4 md:mb-6 flex flex-col md:flex-row md:items-center md:justify-between gap-3">
            <div class="flex items-center">
                <div class="p-1.5 md:p-2 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2 md:mr-3">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Dashboard</h1>
                    <p class="text-xs md:text-sm text-gray-500">{{ now()->translatedFormat('l, d F Y') }}</p>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pendaftaran') }}"
                    class="inline-flex items-center px-3 py-2 text-xs md:text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Pendaftaran
                </a>
                <a href="{{ route('listpengujian') }}"
                    class="inline-flex items-center px-3 py-2 text-xs md:text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    Pengujian
                </a>
                <a href="{{ route('dashboardantrian') }}"
                    class="inline-flex items-center px-3 py-2 text-xs md:text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 shadow-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    Antrian
                </a>
            </div>
        </div>

        {{-- ===== Kartu statistik (minimalis: putih + border halus) ===== --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5 mb-4 md:mb-6">
            {{-- Total Kendaraan --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Total Kendaraan</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($totalKendaraan) }}</h3>
                <p class="text-xs text-gray-400 mt-1">kendaraan aktif terdaftar</p>
            </div>

            {{-- Pengujian Hari Ini --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center justify-between mb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                            </svg>
                        </div>
                        <span class="text-xs md:text-sm font-medium text-gray-500">Pengujian Hari Ini</span>
                    </div>
                    @php $deltaUji = $ujiHariIni - $ujiKemarin; @endphp
                    <span class="text-xs font-semibold px-2 py-0.5 rounded-full {{ $deltaUji >= 0 ? 'bg-blue-50 text-blue-700' : 'bg-amber-50 text-amber-700' }}">
                        {{ $deltaUji >= 0 ? '+' : '' }}{{ $deltaUji }}
                    </span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($ujiHariIni) }}</h3>
                <p class="text-xs text-gray-400 mt-1">vs kemarin {{ number_format($ujiKemarin) }}</p>
            </div>

            {{-- Lulus Hari Ini --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Lulus Hari Ini</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($lulusHariIni) }}</h3>
                <p class="text-xs text-gray-400 mt-1">bulan ini {{ number_format($lulusBulanIni) }} ({{ $persenLulus }}%)</p>
            </div>

            {{-- Tidak Lulus Hari Ini --}}
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-rose-50 text-rose-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Tidak Lulus Hari Ini</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($tidakLulusHariIni) }}</h3>
                <p class="text-xs text-gray-400 mt-1">bulan ini {{ number_format($tidakLulusBulanIni) }}</p>
            </div>
        </div>

        {{-- ===== Chart tren (3 mode) + donut ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 md:gap-5 mb-4 md:mb-6">
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-3">
                    <h3 class="text-sm md:text-base font-semibold text-gray-800">Tren Pengujian</h3>
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-2">
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-500">Durasi:
                            <select id="durSelect"
                                class="text-xs font-medium text-gray-700 border border-gray-200 rounded-lg py-1.5 pl-2 pr-6 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="14h">14 Hari</option>
                                <option value="30h">30 Hari</option>
                                <option value="6m">6 Bulan</option>
                                <option value="12m">12 Bulan</option>
                            </select>
                        </label>
                        <label class="flex items-center gap-1.5 text-xs font-semibold text-gray-500">Data:
                            <select id="modeSelect"
                                class="text-xs font-medium text-gray-700 border border-gray-200 rounded-lg py-1.5 pl-2 pr-6 bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                                <option value="total">Total</option>
                                <option value="jenis">Per Jenis Layanan</option>
                                <option value="hasil">Hasil Pengujian</option>
                            </select>
                        </label>
                    </div>
                </div>
                <div id="chartTren"></div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Hasil Hari Ini</h3>
                <div id="chartDonut"></div>
            </div>
        </div>
        {{-- ===== Aktivitas terbaru + sidebar kanan ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-3 md:gap-5">
            <div class="lg:col-span-2 bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center justify-between mb-3">
                    <h3 class="text-sm md:text-base font-semibold text-gray-800">Aktivitas Terbaru</h3>
                    <a href="{{ route('listpengujian') }}"
                        class="text-xs md:text-sm font-medium text-indigo-600 hover:text-indigo-800">Lihat Semua →</a>
                </div>
                <div class="overflow-x-auto -mx-4 md:-mx-5">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full">
                            <thead>
                                <tr class="border-b border-gray-200">
                                    <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">No. Kendaraan</th>
                                    <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Pemilik</th>
                                    <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-4 md:px-5 py-2 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @forelse($recentActivities as $activity)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm font-medium text-gray-900">
                                            {{ $activity->kendaraan?->nomor_kendaraan ?? '-' }}
                                        </td>
                                        <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm text-gray-600">
                                            {{ $activity->kendaraan?->nama_pemilik ?? '-' }}
                                        </td>
                                        <td class="px-4 md:px-5 py-2.5 whitespace-nowrap">
                                            @if($activity->hasil_pengujian == 2)
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-green-100 text-green-800">Lulus</span>
                                            @elseif($activity->hasil_pengujian == 1)
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-red-100 text-red-800">Tidak Lulus</span>
                                            @elseif($activity->hasil_pengujian == 3)
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">Dalam Proses</span>
                                            @else
                                                <span class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gray-100 text-gray-800">Belum Uji</span>
                                            @endif
                                        </td>
                                        <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm text-gray-600">
                                            {{ optional($activity->created_at)->format('d/m/Y H:i') ?? '-' }}
                                        </td>
                                        <td class="px-4 md:px-5 py-2.5 text-center whitespace-nowrap">
                                            <button type="button" onclick="openPreviewHasil('{{ $activity->id }}')"
                                                class="text-blue-600 hover:text-blue-800 inline-flex" title="Lihat">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="px-4 md:px-5 py-6 text-center text-sm text-gray-500">Belum ada aktivitas.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="space-y-3 md:space-y-5">
                {{-- Total pelayanan — donut jenis layanan + filter periode (25 Des 2026) --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                    <div class="flex items-center justify-between gap-2 mb-3">
                        <h3 class="text-sm md:text-base font-semibold text-gray-800">Total Pelayanan</h3>
                        <div class="flex rounded-lg border border-gray-200 overflow-hidden text-[11px] font-medium shrink-0"
                            id="pillPeriode">
                            <button type="button" data-periode="bulan"
                                class="px-2.5 py-1 bg-indigo-600 text-white transition-colors">Bln Ini</button>
                            <button type="button" data-periode="enamBulan"
                                class="px-2.5 py-1 bg-white text-gray-600 hover:bg-gray-50 transition-colors">6 Bln</button>
                            <button type="button" data-periode="tahun"
                                class="px-2.5 py-1 bg-white text-gray-600 hover:bg-gray-50 transition-colors">Tahun Ini</button>
                        </div>
                    </div>
                    <div id="donutPelayanan"></div>
                    <p class="text-center text-xs text-gray-500 mt-1">Total:
                        <span id="totalPelayanan" class="font-bold text-gray-800">0</span> pelayanan
                    </p>
                    <p class="text-[11px] text-gray-400 mt-2">Pelayanan kendaraan wilayah Kota Batu — semua jenis layanan.</p>
                </div>

                {{-- Perawatan aset perlu tindakan --}}
                @if (auth()->user()->canView(39))
                    <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-sm md:text-base font-semibold text-gray-800">Perawatan Aset</h3>
                            <a href="{{ route('aset.perawatan') }}"
                                class="text-xs font-medium text-indigo-600 hover:text-indigo-800">Buka →</a>
                        </div>
                        <div class="grid grid-cols-3 gap-2 text-center">
                            <a href="{{ route('aset.index', ['perawatanFilter' => 'terlambat']) }}"
                                class="rounded-lg bg-red-50 py-2 hover:bg-red-100 transition-colors">
                                <p class="text-lg font-bold text-red-700">{{ $perawatan['terlambat'] }}</p>
                                <p class="text-[11px] text-gray-500">Terlambat</p>
                            </a>
                            <a href="{{ route('aset.index', ['perawatanFilter' => 'jatuh_tempo']) }}"
                                class="rounded-lg bg-amber-50 py-2 hover:bg-amber-100 transition-colors">
                                <p class="text-lg font-bold text-amber-600">{{ $perawatan['jatuh_tempo'] }}</p>
                                <p class="text-[11px] text-gray-500">Jatuh tempo ≤7hr</p>
                            </a>
                            <a href="{{ route('aset.index', ['perawatanFilter' => 'rusak']) }}"
                                class="rounded-lg bg-orange-50 py-2 hover:bg-orange-100 transition-colors">
                                <p class="text-lg font-bold text-orange-700">{{ $perawatan['rusak'] }}</p>
                                <p class="text-[11px] text-gray-500">Rusak/Servis</p>
                            </a>
                        </div>
                    </div>
                @endif

                {{-- Rekap bulan ini --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Rekap Bulan Ini</h3>
                    <div class="flex items-center justify-between text-xs md:text-sm mb-1">
                        <span class="text-gray-600">Tingkat kelulusan</span>
                        <span class="font-bold text-emerald-600">{{ $persenLulus }}%</span>
                    </div>
                    <div class="w-full h-2.5 bg-gray-100 rounded-full overflow-hidden mb-3">
                        <div class="h-full bg-emerald-500 rounded-full" style="width: {{ min(100, $persenLulus) }}%"></div>
                    </div>
                    <div class="grid grid-cols-2 gap-2 text-center">
                        <div class="rounded-lg bg-green-50 py-2">
                            <p class="text-lg font-bold text-green-700">{{ number_format($lulusBulanIni) }}</p>
                            <p class="text-[11px] text-gray-500">Lulus</p>
                        </div>
                        <div class="rounded-lg bg-red-50 py-2">
                            <p class="text-lg font-bold text-red-700">{{ number_format($tidakLulusBulanIni) }}</p>
                            <p class="text-[11px] text-gray-500">Tidak Lulus</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
        {{-- Root popup Preview Hasil Uji (fetch partial per pengujian — 26 Des 2026) --}}
        <div id="previewHasilRoot"></div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const CHARTS = @json($charts);
            const trenEl = document.querySelector('#chartTren');
            const durSel = document.querySelector('#durSelect');
            const modeSel = document.querySelector('#modeSelect');
            let trenChart = null;
            let durAktif = durSel ? durSel.value : '14h';
            let modeAktif = modeSel ? modeSel.value : 'total';

            function gambarTren() {
                const semua = CHARTS[durAktif];
                if (!trenEl || !semua || !semua[modeAktif]) return;
                const cfg = semua[modeAktif];
                const opts = {
                    chart: { type: modeAktif === 'total' ? 'area' : 'line', height: 280, toolbar: { show: false } },
                    series: cfg.series,
                    colors: cfg.colors,
                    xaxis: { categories: semua.labels, labels: { style: { fontSize: '11px' } } },
                    dataLabels: { enabled: false },
                    stroke: { curve: 'smooth', width: modeAktif === 'total' ? 3 : 2 },
                    fill: modeAktif === 'total'
                        ? { type: 'gradient', gradient: { shadeIntensity: 1, opacityFrom: 0.25, opacityTo: 0.03 } }
                        : undefined,
                    grid: { strokeDashArray: 4 },
                    legend: modeAktif === 'total' ? { show: false } : { position: 'bottom', fontSize: '12px' },
                };
                if (trenChart) { trenChart.destroy(); trenEl.innerHTML = ''; }
                trenChart = new ApexCharts(trenEl, opts);
                trenChart.render();
            }

            if (durSel) durSel.addEventListener('change', () => { durAktif = durSel.value; gambarTren(); });
            if (modeSel) modeSel.addEventListener('change', () => { modeAktif = modeSel.value; gambarTren(); });
            gambarTren();

            // Donut distribusi hasil hari ini
            const donutEl = document.querySelector('#chartDonut');
            if (donutEl) {
                new ApexCharts(donutEl, {
                    chart: { type: 'donut', height: 280 },
                    series: [
                        @json($distribusi['menunggu']),
                        @json($distribusi['dalamProses']),
                        @json($distribusi['lulus']),
                        @json($distribusi['tidakLulus']),
                    ],
                    labels: ['Menunggu', 'Dalam Proses', 'Lulus', 'Tidak Lulus'],
                    colors: ['#9CA3AF', '#F59E0B', '#10B981', '#EF4444'],
                    legend: { position: 'bottom', fontSize: '12px' },
                    stroke: { width: 2 },
                    plotOptions: { pie: { donut: { size: '68%' } } },
                    dataLabels: { enabled: false },
                }).render();
            }

            // Donut pelayanan per jenis layanan × periode (25 Des 2026) —
            // data 3 periode sudah dibundel; pill tinggal ganti series (tanpa reload).
            (function () {
                var dataPeriode = @json($pelayananJenis);
                var el = document.getElementById('donutPelayanan');
                var totalEl = document.getElementById('totalPelayanan');
                if (!el || !totalEl) return;
                var warna = ['#6366F1', '#10B981', '#F59E0B', '#EF4444', '#06B6D4', '#8B5CF6', '#EC4899', '#84CC16', '#F97316', '#14B8A6'];
                var chart = null;

                function render(periode) {
                    var rows = dataPeriode[periode] || [];
                    var labels = rows.map(function (r) { return r.name; });
                    var series = rows.map(function (r) { return r.total; });
                    var total = series.reduce(function (a, b) { return a + b; }, 0);
                    totalEl.textContent = total.toLocaleString('id-ID');

                    var opts = {
                        chart: { type: 'donut', height: 210 },
                        series: series,
                        labels: labels,
                        colors: warna,
                        legend: { position: 'bottom', fontSize: '11px' },
                        stroke: { width: 2 },
                        plotOptions: { pie: { donut: { size: '68%' } } },
                        dataLabels: { enabled: false },
                        tooltip: { y: { formatter: function (v) { return v.toLocaleString('id-ID') + ' pelayanan'; } } },
                    };
                    if (chart) {
                        chart.updateSeries(series);
                        chart.updateOptions({ labels: labels }, false, false);
                    } else {
                        chart = new ApexCharts(el, opts);
                        chart.render();
                    }
                }

                document.querySelectorAll('#pillPeriode button').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        document.querySelectorAll('#pillPeriode button').forEach(function (b) {
                            b.className = 'px-2.5 py-1 bg-white text-gray-600 hover:bg-gray-50 transition-colors';
                        });
                        btn.className = 'px-2.5 py-1 bg-indigo-600 text-white transition-colors';
                        render(btn.dataset.periode);
                    });
                });

                render('bulan');
            })();
        });

        // ===== Popup Preview Hasil Uji — sama seperti Riwayat Uji kendaraan (26 Des 2026):
        // tombol "Lihat" di card Aktivitas Terbaru tidak re-route ke halaman pengujian =====
        function openPreviewHasil(id) {
            var root = document.getElementById('previewHasilRoot');
            root.innerHTML = '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-gray-600 shadow-xl">Memuat hasil uji…</div></div>';
            document.body.style.overflow = 'hidden';
            fetch('{{ url("pengujian") }}/' + encodeURIComponent(id) + '/preview-hasil', {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }, credentials: 'same-origin'
            })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) { root.innerHTML = html; })
                .catch(function () {
                    root.innerHTML = '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-red-600 shadow-xl">Gagal memuat hasil uji.</div></div>';
                });
        }
        function closePreviewHasil() {
            document.getElementById('previewHasilRoot').innerHTML = '';
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closePreviewHasil(); });
    </script>
@endpush
