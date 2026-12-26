@extends('layouts.admin')

@php
    $ratingLabel = fn($v) => match((int)$v) {
        1 => ['label' => 'Kurang',      'emoji' => '😞', 'class' => 'bg-red-100 text-red-800'],
        2 => ['label' => 'Cukup',       'emoji' => '😐', 'class' => 'bg-yellow-100 text-yellow-800'],
        3 => ['label' => 'Baik',        'emoji' => '😊', 'class' => 'bg-green-100 text-green-800'],
        4 => ['label' => 'Sangat Baik', 'emoji' => '😄', 'class' => 'bg-blue-100 text-blue-800'],
        default => ['label' => '-', 'emoji' => '', 'class' => 'bg-gray-100 text-gray-500'],
    };
    // Periode filter untuk header kartu tabel (26 Des 2026 — gaya Laporan Pelayanan)
    $periodeLabel = 'Seluruh periode';
    if (request('start_date') || request('end_date')) {
        $fmt = fn($v) => $v ? \Carbon\Carbon::parse($v)->translatedFormat('d M Y') : '…';
        $periodeLabel = $fmt(request('start_date')) . ' – ' . $fmt(request('end_date'));
    }
@endphp

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section (style disamakan dgn Laporan Pelayanan — 26 Des 2026) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Laporan IKM</h1>
                        <p class="text-sm text-gray-600 mt-0.5">Rekap historis formulir IKM lama — rekap formulir dinamis ada di menu Hasil IKM</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards (pola dashboard — 26 Des 2026) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 md:gap-5 mb-4">
            <!-- Total Responden -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Total Responden</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($stats->total ?? 0) }}</h3>
                <p class="text-xs text-gray-400 mt-1">respon tercatat</p>
            </div>

            <!-- Rata-rata Nilai -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Rata-rata Nilai</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ $rataRata > 0 ? number_format($rataRata, 2) : '-' }}<span class="text-base font-medium text-gray-400"> / 4</span></h3>
                <p class="text-xs text-gray-400 mt-1">skala penilaian lama (1–4)</p>
            </div>

            <!-- Kepuasan Tertinggi -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-emerald-50 text-emerald-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Kepuasan Tertinggi</span>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-800">{{ $tertinggi }}</h3>
                <p class="text-xs text-gray-400 mt-1">@if($tertinggi !== '-'){{ number_format($avgMap[$tertinggi] ?? 0, 2) }} / 4 rata-rata @else - @endif</p>
            </div>

            <!-- Perlu Perbaikan -->
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Perlu Perbaikan</span>
                </div>
                <h3 class="text-lg md:text-xl font-bold text-gray-800">{{ $terendah }}</h3>
                <p class="text-xs text-gray-400 mt-1">@if($terendah !== '-'){{ number_format($avgMap[$terendah] ?? 0, 2) }} / 4 rata-rata @else - @endif</p>
            </div>
        </div>

        <!-- Filter Section (inline — gaya Laporan Pelayanan/Master Data, 26 Des 2026) -->
        <form method="GET" action="{{ route('laporanikm') }}"
            class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-wrap items-center gap-x-4 gap-y-2">
            <div class="flex items-center gap-2">
                <label for="start_date" class="text-sm text-gray-600 whitespace-nowrap">Dari:</label>
                <input type="date" name="start_date" id="start_date" value="{{ request('start_date') }}"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="flex items-center gap-2">
                <label for="end_date" class="text-sm text-gray-600 whitespace-nowrap">Sampai:</label>
                <input type="date" name="end_date" id="end_date" value="{{ request('end_date') }}"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="flex items-center gap-2">
                <label for="per_page" class="text-sm text-gray-600 whitespace-nowrap">Per Halaman:</label>
                <select name="per_page" id="per_page"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    @foreach([25, 50, 100] as $n)
                        <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Tampilkan Data
                </button>
                @if(request('start_date') || request('end_date'))
                    <a href="{{ route('laporanikm') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Detail Table Section (kartu + header gaya Master/Riwayat — 26 Des 2026) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-base md:text-lg font-bold text-gray-800">Detail Respon IKM</h2>
                <span class="text-sm text-gray-500">{{ $periodeLabel }} · {{ number_format($responses->total()) }} record</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">Tanggal</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Nama</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">No. Telepon</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Kecepatan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Keramahan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Kebersihan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Saran / Masukan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($responses as $i => $row)
                            @php
                                $rk = $ratingLabel($row->kecepatan_pelayanan);
                                $rp = $ratingLabel($row->keramahan_petugas);
                                $rb = $ratingLabel($row->kebersihan_fasilitas);
                            @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-2 py-2 text-sm text-gray-500 text-center whitespace-nowrap">
                                    {{ $responses->firstItem() + $i }}
                                </td>
                                <td class="px-2 py-2 text-sm text-gray-700 whitespace-nowrap">
                                    {{ $row->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-2 py-2 text-sm font-medium text-gray-900">{{ $row->nama_lengkap }}</td>
                                <td class="px-2 py-2 text-sm text-gray-600 whitespace-nowrap">{{ $row->no_telepon ?: '-' }}</td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $rk['class'] }}">
                                        {{ $rk['emoji'] }} {{ $rk['label'] }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $rp['class'] }}">
                                        {{ $rp['emoji'] }} {{ $rp['label'] }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-xs font-medium {{ $rb['class'] }}">
                                        {{ $rb['emoji'] }} {{ $rb['label'] }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-sm text-gray-600 max-w-xs">{{ $row->saran_masukan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Belum ada data survey.</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($responses->hasPages())
            <div class="mt-4">
                {{ $responses->links() }}
            </div>
        @else
            <div class="flex items-center justify-between mt-4 text-sm text-gray-500">
                <span>Menampilkan {{ $responses->count() }} dari {{ $responses->total() }} data</span>
            </div>
        @endif
    </div>
@endsection
