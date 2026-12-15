@extends('layouts.admin')

@php
    $ratingLabel = fn($v) => match((int)$v) {
        1 => ['label' => 'Kurang',      'emoji' => '😞', 'class' => 'bg-red-100 text-red-800'],
        2 => ['label' => 'Cukup',       'emoji' => '😐', 'class' => 'bg-yellow-100 text-yellow-800'],
        3 => ['label' => 'Baik',        'emoji' => '😊', 'class' => 'bg-green-100 text-green-800'],
        4 => ['label' => 'Sangat Baik', 'emoji' => '😄', 'class' => 'bg-blue-100 text-blue-800'],
        default => ['label' => '-', 'emoji' => '', 'class' => 'bg-gray-100 text-gray-500'],
    };
@endphp

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex items-center justify-start">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Laporan IKM</h1>
                        <p class="text-gray-600">Indeks Kepuasan Masyarakat UPT PKB</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Total Responden</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats->total ?? 0) }}</h3>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-full">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Rata-rata Nilai</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $rataRata > 0 ? number_format($rataRata, 2) . ' / 4' : '-' }}</h3>
                    </div>
                    <div class="p-3 bg-green-100 rounded-full">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Kepuasan Tertinggi</p>
                        <h3 class="text-lg font-bold text-gray-800">{{ $tertinggi }}</h3>
                        @if($tertinggi !== '-')
                            <p class="text-xs text-gray-500">{{ number_format($avgMap[$tertinggi] ?? 0, 2) }} / 4</p>
                        @endif
                    </div>
                    <div class="p-3 bg-yellow-100 rounded-full">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10h4.764a2 2 0 011.789 2.894l-3.5 7A2 2 0 0115.263 21h-4.017c-.163 0-.326-.02-.485-.06L7 20m7-10V5a2 2 0 00-2-2h-.095c-.5 0-.905.405-.905.905 0 .714-.211 1.412-.608 2.006L7 11v9m7-10h-2M7 20H5a2 2 0 01-2-2v-6a2 2 0 012-2h2.5" />
                        </svg>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-gray-600">Perlu Perbaikan</p>
                        <h3 class="text-lg font-bold text-gray-800">{{ $terendah }}</h3>
                        @if($terendah !== '-')
                            <p class="text-xs text-gray-500">{{ number_format($avgMap[$terendah] ?? 0, 2) }} / 4</p>
                        @endif
                    </div>
                    <div class="p-3 bg-red-100 rounded-full">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <form method="GET" action="{{ route('laporanikm') }}">
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="grid md:grid-cols-4 grid-cols-2 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label>
                    <input type="date" name="start_date" value="{{ request('start_date') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Selesai</label>
                    <input type="date" name="end_date" value="{{ request('end_date') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Baris per halaman</label>
                    <select name="per_page" class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                        @foreach([25, 50, 100] as $n)
                            <option value="{{ $n }}" {{ $perPage == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit"
                        class="flex-1 px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Tampilkan
                    </button>
                    @if(request('start_date') || request('end_date'))
                        <a href="{{ route('laporanikm') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </div>
        </form>

        <!-- Response Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase w-8">No</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Tanggal</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Nama</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">No. Telepon</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kecepatan Pelayanan</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Keramahan Petugas</th>
                            <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">Kebersihan Fasilitas</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Saran / Masukan</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($responses as $i => $row)
                            @php
                                $rk = $ratingLabel($row->kecepatan_pelayanan);
                                $rp = $ratingLabel($row->keramahan_petugas);
                                $rb = $ratingLabel($row->kebersihan_fasilitas);
                            @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-center text-sm text-gray-500">
                                    {{ $responses->firstItem() + $i }}
                                </td>
                                <td class="px-4 py-3 whitespace-nowrap text-center text-sm text-gray-700">
                                    {{ $row->created_at->format('d/m/Y H:i') }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900 font-medium">{{ $row->nama_lengkap }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">{{ $row->no_telepon ?: '-' }}</td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full {{ $rk['class'] }}">
                                        {{ $rk['emoji'] }} {{ $rk['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full {{ $rp['class'] }}">
                                        {{ $rp['emoji'] }} {{ $rp['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-center text-sm">
                                    <span class="inline-flex items-center gap-1 px-2 py-1 text-xs font-semibold rounded-full {{ $rb['class'] }}">
                                        {{ $rb['emoji'] }} {{ $rb['label'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600 max-w-xs">{{ $row->saran_masukan ?: '-' }}</td>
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
