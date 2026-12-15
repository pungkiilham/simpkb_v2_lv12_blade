@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
                <div class="flex items-center justify-start">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3.75 3v11.25A2.25 2.25 0 0 0 6 16.5h2.25M3.75 3h-1.5m1.5 0h16.5m0 0h1.5m-1.5 0v11.25A2.25 2.25 0 0 1 18 16.5h-2.25m-7.5 0h7.5m-7.5 0-1 3m8.5-3 1 3m0 0 .5 1.5m-.5-1.5h-9.5m0 0-.5 1.5m.75-9 3-3 2.148 2.148A12.061 12.061 0 0 1 16.5 7.605" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-2">Riwayat Pelayanan</h1>
                        <p class="text-gray-600">Riwayat Kendaraaan Menggunakan Layanan</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    @if($showData && isset($pendaftarans) && $pendaftarans->count() > 0)
                        <a href="{{ route('riwayat.export', request()->query()) }}"
                           class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                            </svg>
                            Export CSV
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <form method="GET" action="{{ route('riwayat') }}" class="md:col-span-2 space-y-4">
                <div class="grid md:grid-cols-4 grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Mulai</label>
                        <input type="date" name="start_date" value="{{ request('start_date') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Selesai</label>
                        <input type="date" name="end_date" value="{{ request('end_date') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                            required>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan</label>
                        <select name="jenis_layanan"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                            <option value="">Semua</option>
                            @foreach($jenisPengujian as $jenis)
                                <option value="{{ $jenis->id }}" {{ request('jenis_layanan') == $jenis->id ? 'selected' : '' }}>
                                    {{ $jenis->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Tampilkan Data
                    </button>
                </div>
            </form>
        </div>

        <!-- Response Table -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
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
                                Pengujian</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Status</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @if($showData && isset($pendaftarans) && $pendaftarans->count() > 0)
                            @foreach($pendaftarans as $index => $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ ($pendaftarans->currentPage() - 1) * $pendaftarans->perPage() + $index + 1 }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col">
                                            <span class="font-medium">{{ $item->kendaraan->nama_pemilik ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="px-2 py-2 text-sm text-gray-900">
                                        <div class="flex flex-col space-y-1 text-center">
                                            <span>{{ $item->kendaraan->nomor_kendaraan ?? '-' }}</span>
                                            <span>{{ $item->kendaraan->nomor_uji ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="hidden md:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ $item->kendaraan->jenisKendaraan->name ?? '-' }}
                                    </td>
                                    <td class="hidden lg:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                        {{ $item->jenisPengujian->name ?? '-' }}
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        @php
                                            $status = $item->status ?? 'pending';
                                        @endphp
                                        @if($status == 'lulus')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Lulus
                                            </span>
                                        @elseif($status == 'tidak_lulus')
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Tidak Lulus
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                                Belum / Berlangsung
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                        <div class="flex justify-center items-center space-x-2">
                                            <a href="{{ route('pendaftaran.show', $item) }}" class="text-blue-600 hover:text-blue-800" title="Lihat">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        @else
                            <tr>
                                <td colspan="7" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-gray-500 text-lg mb-2">
                                            @if(!$showData)
                                                Silakan pilih tanggal untuk menampilkan data
                                            @else
                                                Tidak ada data untuk periode yang dipilih
                                            @endif
                                        </p>
                                        <p class="text-gray-400 text-sm">
                                            @if(!$showData)
                                                Gunakan filter tanggal untuk melihat riwayat pelayanan
                                            @else
                                                Coba ubah filter atau periode tanggal
                                            @endif
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        @if($showData && isset($pendaftarans) && $pendaftarans instanceof \Illuminate\Pagination\LengthAwarePaginator)
        <div class="flex items-center justify-between mt-4">
            <div class="flex items-center">
                <label class="text-sm text-gray-600 mr-2">Baris per halaman:</label>
                <select onchange="changePerPage(this.value)"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="25" {{ request('per_page', 25) == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                </select>
            </div>
            <div class="flex items-center space-x-2">
                @if($pendaftarans->onFirstPage())
                    <button class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg disabled:opacity-50" disabled>
                        Previous
                    </button>
                @else
                    <a href="{{ $pendaftarans->previousPageUrl() }}" 
                       class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Previous
                    </a>
                @endif
                
                <div class="text-sm text-gray-500">
                    Page {{ $pendaftarans->currentPage() }} of {{ $pendaftarans->lastPage() }}
                    <span class="text-xs text-gray-400 ml-1">
                        ({{ $pendaftarans->firstItem() ?? 0 }}-{{ $pendaftarans->lastItem() ?? 0 }} of {{ $pendaftarans->total() }})
                    </span>
                </div>
                
                @if($pendaftarans->hasMorePages())
                    <a href="{{ $pendaftarans->nextPageUrl() }}" 
                       class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                        Next
                    </a>
                @else
                    <button class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg disabled:opacity-50" disabled>
                        Next
                    </button>
                @endif
            </div>
        </div>
        @endif
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add any necessary JavaScript functionality here
        });

        function changePerPage(value) {
            const url = new URL(window.location.href);
            url.searchParams.set('per_page', value);
            url.searchParams.delete('page'); // Reset to page 1 when changing per page
            window.location.href = url.toString();
        }
    </script>
@endpush
