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
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2 mb-3">
                    <h3 class="text-sm md:text-base font-semibold text-gray-800">Tren Pengujian</h3>
                    <div class="flex flex-wrap gap-2">
                        <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden" id="durModes">
                            <button data-dur="14h" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors">14 Hari</button>
                            <button data-dur="30h" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors border-l border-gray-200">30 Hari</button>
                            <button data-dur="6m" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors border-l border-gray-200">6 Bulan</button>
                            <button data-dur="12m" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors border-l border-gray-200">12 Bulan</button>
                        </div>
                        <div class="inline-flex rounded-lg border border-gray-200 overflow-hidden" id="chartModes">
                            <button data-mode="total" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors">Total</button>
                            <button data-mode="jenis" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors border-l border-gray-200">Per Jenis Layanan</button>
                            <button data-mode="hasil" type="button"
                                class="px-3 py-1.5 text-xs font-semibold transition-colors border-l border-gray-200">Hasil Pengujian</button>
                        </div>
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
                                            <a href="{{ route('pengujian.show', $activity->id) }}"
                                                class="text-blue-600 hover:text-blue-800 inline-flex" title="Lihat">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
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
                {{-- Antrian hari ini --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm md:text-base font-semibold text-gray-800">Antrian Hari Ini</h3>
                        <span class="text-xs text-gray-400">{{ $antrian['total'] }} tiket</span>
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        @foreach (['A' => 'blue', 'B' => 'emerald'] as $t => $warna)
                            <div class="rounded-lg border border-{{ $warna }}-100 bg-{{ $warna }}-50 p-3 text-center">
                                <p class="text-xs font-semibold text-{{ $warna }}-700 uppercase tracking-wider">Antrian {{ $t }}</p>
                                <p class="text-3xl font-bold text-{{ $warna }}-600 my-1">{{ $antrian[$t]['last'] ?? '—' }}</p>
                                <p class="text-[11px] text-gray-500">
                                    @if ($antrian[$t]['lastAt'])
                                        dipanggil {{ $antrian[$t]['lastAt'] }}
                                    @else
                                        belum ada panggilan
                                    @endif
                                </p>
                                <p class="text-[11px] font-medium text-{{ $warna }}-700 mt-1">{{ $antrian[$t]['waiting'] }} menunggu</p>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Total pelayanan --}}
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                    <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Total Pelayanan</h3>
                    <div class="grid grid-cols-2 gap-3 text-center">
                        <div class="rounded-lg bg-gray-50 py-3">
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($pelayananBulanIni) }}</p>
                            <p class="text-[11px] text-gray-500 mt-0.5">Bulan Ini</p>
                        </div>
                        <div class="rounded-lg bg-gray-50 py-3">
                            <p class="text-2xl font-bold text-gray-800">{{ number_format($pelayananTahunIni) }}</p>
                            <p class="text-[11px] text-gray-500 mt-0.5">Tahun Ini</p>
                        </div>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-2">Pelayanan kendaraan wilayah Kota Batu — semua jenis layanan.</p>
                </div>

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
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const CHARTS = @json($charts);
            const trenEl = document.querySelector('#chartTren');
            let trenChart = null;
            let durAktif = '14h';
            let modeAktif = 'total';

            function stylingTombol() {
                document.querySelectorAll('#durModes [data-dur], #chartModes [data-mode]').forEach(b => {
                    const on = (b.dataset.dur && b.dataset.dur === durAktif)
                        || (b.dataset.mode && b.dataset.mode === modeAktif);
                    b.className = 'px-3 py-1.5 text-xs font-semibold transition-colors'
                        + (b.previousElementSibling ? ' border-l border-gray-200' : '')
                        + (on ? ' bg-indigo-600 text-white' : ' bg-white text-gray-600 hover:bg-gray-50');
                });
            }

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
                stylingTombol();
            }

            document.querySelectorAll('#durModes [data-dur]').forEach(b =>
                b.addEventListener('click', () => { durAktif = b.dataset.dur; gambarTren(); }));
            document.querySelectorAll('#chartModes [data-mode]').forEach(b =>
                b.addEventListener('click', () => { modeAktif = b.dataset.mode; gambarTren(); }));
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
        });
    </script>
@endpush
