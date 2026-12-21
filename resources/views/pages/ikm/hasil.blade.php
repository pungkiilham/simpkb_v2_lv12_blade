@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        {{-- ===== Header + filter ===== --}}
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Hasil IKM</h1>
                        <p class="text-xs md:text-sm text-gray-500">Indeks Kepuasan Masyarakat — skor kepuasan layanan UPT Pengujian Kendaraan Bermotor</p>
                    </div>
                </div>
                <form method="GET" class="flex flex-wrap items-end gap-2">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Dari</label>
                        <input type="date" name="start_date" value="{{ $startDate }}"
                            class="text-sm border border-gray-200 rounded-lg py-1.5 px-2 focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Sampai</label>
                        <input type="date" name="end_date" value="{{ $endDate }}"
                            class="text-sm border border-gray-200 rounded-lg py-1.5 px-2 focus:ring-2 focus:ring-indigo-500/20">
                    </div>
                    <button type="submit"
                        class="px-3 py-1.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700">Filter</button>
                    @if ($startDate || $endDate)
                        <a href="{{ route('ikm.hasil') }}"
                            class="px-3 py-1.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">Reset</a>
                    @endif
                </form>
            </div>
        </div>

        {{-- ===== Kartu ringkasan ===== --}}
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 md:gap-5 mb-4 md:mb-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <p class="text-xs md:text-sm font-medium text-gray-500 mb-2">Total Responden</p>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($totalResponden) }}</h3>
                <p class="text-xs text-gray-400 mt-1">penilaian masuk</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <p class="text-xs md:text-sm font-medium text-gray-500 mb-2">Skor Kepuasan</p>
                <div class="flex items-end gap-2">
                    <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ $skorKepuasan }}</h3>
                    <span class="text-sm text-gray-400 mb-1">/ 100</span>
                </div>
                <p class="text-xs mt-1">
                    <span class="inline-flex px-2 py-0.5 rounded-full font-semibold bg-{{ $kategori['warna'] }}-100 text-{{ $kategori['warna'] }}-800">
                        {{ $kategori['huruf'] }} — {{ $kategori['label'] }}
                    </span>
                </p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <p class="text-xs md:text-sm font-medium text-gray-500 mb-2">Pertanyaan Rating</p>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">
                    {{ collect($perPertanyaan)->filter(fn ($r) => $r['avg'] !== null)->count() }}
                </h3>
                <p class="text-xs text-gray-400 mt-1">dari {{ count($perPertanyaan) }} pertanyaan aktif/riwayat</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <p class="text-xs md:text-sm font-medium text-gray-500 mb-2">Saran & Masukan</p>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ $saran->count() }}<span class="text-base font-medium text-gray-400"> terbaru</span></h3>
                <p class="text-xs text-gray-400 mt-1">jawaban teks masyarakat</p>
            </div>
        </div>

        {{-- ===== Rekap per pertanyaan ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5 mb-4 md:mb-6">
            <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Rekap per Pertanyaan</h3>
            <div class="overflow-x-auto -mx-4 md:-mx-5">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">#</th>
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Pertanyaan</th>
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Tipe</th>
                                <th class="px-4 md:px-5 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Jawaban</th>
                                <th class="px-4 md:px-5 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Rata-rata</th>
                                <th class="px-4 md:px-5 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Skor</th>
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase w-64">Distribusi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @foreach ($perPertanyaan as $i => $row)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 md:px-5 py-3 text-sm text-gray-500">{{ $i + 1 }}</td>
                                    <td class="px-4 md:px-5 py-3 text-sm text-gray-900 max-w-xs">{{ $row['p']->pertanyaan }}</td>
                                    <td class="px-4 md:px-5 py-3 text-xs text-gray-500 whitespace-nowrap">{{ $row['p']->tipe_label }}</td>
                                    <td class="px-4 md:px-5 py-3 text-sm text-center text-gray-700">{{ $row['n'] }}</td>
                                    <td class="px-4 md:px-5 py-3 text-sm text-center text-gray-700">{{ $row['avg'] !== null ? number_format($row['avg'], 2) . ' / ' . $row['max'] : '—' }}</td>
                                    <td class="px-4 md:px-5 py-3 text-sm text-center">
                                        @if ($row['pct'] !== null)
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                                {{ $row['pct'] >= 85 ? 'bg-green-100 text-green-800' : ($row['pct'] >= 70 ? 'bg-blue-100 text-blue-800' : ($row['pct'] >= 55 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800')) }}">
                                                {{ $row['pct'] }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400">—</span>
                                        @endif
                                    </td>
                                    <td class="px-4 md:px-5 py-3">
                                        @if ($row['max'] > 0 && $row['n'] > 0)
                                            <div class="space-y-1">
                                                @for ($v = 1; $v <= $row['max']; $v++)
                                                    @php $c = (int) ($row['dist'][$v] ?? 0); @endphp
                                                    <div class="flex items-center gap-2">
                                                        <span class="text-[11px] text-gray-400 w-3 text-right">{{ $v }}</span>
                                                        <div class="flex-1 h-2 bg-gray-100 rounded-full overflow-hidden">
                                                            <div class="h-full bg-indigo-500 rounded-full" style="width: {{ $row['n'] > 0 ? round($c / $row['n'] * 100) : 0 }}%"></div>
                                                        </div>
                                                        <span class="text-[11px] text-gray-500 w-6">{{ $c }}</span>
                                                    </div>
                                                @endfor
                                            </div>
                                        @else
                                            <span class="text-xs text-gray-400">jawaban teks — lihat daftar saran</span>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ===== Tren + saran ===== --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-3 md:gap-5 mb-4 md:mb-6">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Tren Skor Kepuasan — 6 Bulan</h3>
                <div id="chartTrenIkm"></div>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Saran & Masukan Terbaru</h3>
                <div class="space-y-3 max-h-72 overflow-y-auto">
                    @forelse ($saran as $s)
                        <div class="rounded-lg bg-gray-50 border border-gray-100 p-3">
                            <p class="text-sm text-gray-700 whitespace-pre-line">{{ $s->jawaban_teks }}</p>
                            <p class="text-[11px] text-gray-400 mt-1">
                                — {{ $s->response?->nama_lengkap ?? 'Anonim' }} · {{ $s->response?->created_at?->format('d/m/Y H:i') ?? '-' }}
                                @if ($s->pertanyaan) · {{ Str::limit($s->pertanyaan->pertanyaan, 40) }} @endif
                            </p>
                        </div>
                    @empty
                        <p class="text-sm text-gray-400">Belum ada saran/masukan.</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- ===== Tabel responden ===== --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
            <h3 class="text-sm md:text-base font-semibold text-gray-800 mb-3">Daftar Responden</h3>
            <div class="overflow-x-auto -mx-4 md:-mx-5">
                <div class="inline-block min-w-full align-middle">
                    <table class="min-w-full">
                        <thead>
                            <tr class="border-b border-gray-200">
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Tanggal</th>
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">Nama</th>
                                <th class="px-4 md:px-5 py-2 text-left text-xs font-semibold text-gray-500 uppercase">No. Telepon</th>
                                <th class="px-4 md:px-5 py-2 text-center text-xs font-semibold text-gray-500 uppercase">Skor</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            @forelse ($responses as $resp)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm text-gray-600">{{ $resp->created_at?->format('d/m/Y H:i') }}</td>
                                    <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm font-medium text-gray-900">{{ $resp->nama_lengkap }}</td>
                                    <td class="px-4 md:px-5 py-2.5 whitespace-nowrap text-xs md:text-sm text-gray-600">{{ $resp->no_telepon ?? '-' }}</td>
                                    <td class="px-4 md:px-5 py-2.5 text-center">
                                        @if (isset($skorPerResponse[$resp->id]) && $skorPerResponse[$resp->id] !== null)
                                            <span class="inline-flex px-2 py-0.5 rounded-full text-xs font-semibold
                                                {{ $skorPerResponse[$resp->id] >= 85 ? 'bg-green-100 text-green-800' : ($skorPerResponse[$resp->id] >= 70 ? 'bg-blue-100 text-blue-800' : ($skorPerResponse[$resp->id] >= 55 ? 'bg-amber-100 text-amber-800' : 'bg-red-100 text-red-800')) }}">
                                                {{ $skorPerResponse[$resp->id] }}%
                                            </span>
                                        @else
                                            <span class="text-gray-400 text-xs">—</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="px-4 md:px-5 py-6 text-center text-sm text-gray-500">Belum ada responden.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="mt-3 text-sm text-gray-500">{{ $responses->links() }}</div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const el = document.querySelector('#chartTrenIkm');
            if (!el) return;
            const trend = @json($trend);
            new ApexCharts(el, {
                chart: { type: 'line', height: 260, toolbar: { show: false } },
                series: [{
                    name: 'Skor Kepuasan',
                    data: trend.map(t => t.skor),
                }],
                xaxis: { categories: trend.map(t => t.label), labels: { style: { fontSize: '11px' } } },
                yaxis: { min: 0, max: 100, labels: { formatter: (v) => v } },
                colors: ['#4F46E5'],
                stroke: { curve: 'smooth', width: 3 },
                dataLabels: { enabled: false },
                grid: { strokeDashArray: 4 },
            }).render();
        });
    </script>
@endpush
