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
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-800 mb-1">Laporan Pelayanan</h1>
                        <p class="text-sm text-gray-600">Statistik dan Riwayat Pelayanan UPT PKB | Per Bulan</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <button type="button" onclick="confirmExportLaporanExcel()"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-green-600 rounded-lg hover:bg-green-700 transition-all shadow-md hover:shadow-lg">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Excel
                    </button>
                </div>

                <script>
                    function confirmExportLaporanExcel() {
                        @php
                            // Export membawa filter periode + filter aktif yang sama
                            // (26 Des 2026: tgl_awal/tgl_akhir + asal menggantikan bulan/tahun + asal_kendaraan)
                            $exportParams = array_merge(
                                ['tgl_awal' => $tglAwal->toDateString(), 'tgl_akhir' => $tglAkhir->toDateString(), 'search' => $search],
                                request()->only(['jenis_layanan', 'asal', 'jenis_kendaraan', 'jenis_bahan_bakar', 'status_aktif', 'hasil_uji'])
                            );
                        @endphp
                        const exportUrl = @json(route('laporanpelayanan.export', $exportParams));
                        Swal.fire({
                            icon: 'question',
                            title: 'Unduh Laporan Excel?',
                            text: 'Anda akan mengunduh laporan pelayanan sesuai filter yang aktif sebagai file Excel. Lanjutkan?',
                            showCancelButton: true,
                            confirmButtonText: 'Ya, Unduh',
                            cancelButtonText: 'Batal',
                            confirmButtonColor: '#16a34a'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                window.location.href = exportUrl;
                            }
                        });
                    }
                </script>
            </div>
        </div>

        <!-- Filter Section -->
        @php
            $alpineData = [
                'isOpen' => false,
                'filters' => [
                    'jenisLayanan' => request('jenis_layanan', []),
                    'asal' => request('asal', []),
                    'jenisKendaraan' => request('jenis_kendaraan', []),
                    'jenisBahanBakar' => request('jenis_bahan_bakar', []),
                    'statusAktif' => request('status_aktif', []),
                    'hasilUji' => request('hasil_uji', [])
                ]
            ];
        @endphp
        <div x-data='@json($alpineData)' class="bg-white rounded-lg shadow-sm p-6 mb-6">
            <form action="{{ route('laporanpelayanan') }}" method="GET" id="filterForm">
                <!-- Hidden inputs for advanced filters -->
                <template x-for="(value, index) in filters.jenisLayanan" :key="'jl-'+index">
                    <input type="hidden" name="jenis_layanan[]" :value="value">
                </template>
                <template x-for="(value, index) in filters.asal" :key="'ak-'+index">
                    <input type="hidden" name="asal[]" :value="value">
                </template>
                <template x-for="(value, index) in filters.jenisKendaraan" :key="'jk-'+index">
                    <input type="hidden" name="jenis_kendaraan[]" :value="value">
                </template>
                <template x-for="(value, index) in filters.jenisBahanBakar" :key="'jb-'+index">
                    <input type="hidden" name="jenis_bahan_bakar[]" :value="value">
                </template>
                <template x-for="(value, index) in filters.statusAktif" :key="'sa-'+index">
                    <input type="hidden" name="status_aktif[]" :value="value">
                </template>
                <template x-for="(value, index) in filters.hasilUji" :key="'hu-'+index">
                    <input type="hidden" name="hasil_uji[]" :value="value">
                </template>
                
                <div class="grid md:grid-cols-6 grid-cols-2 gap-4 items-end">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label>
                        <input type="date" name="tgl_awal" value="{{ $tglAwal->toDateString() }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label>
                        <input type="date" name="tgl_akhir" value="{{ $tglAkhir->toDateString() }}"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Cari</label>
                        <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Nama, No Polisi, No Rangka..."
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Per Halaman</label>
                        <select name="per_page"
                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
                            <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                            <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                            <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                        </select>
                    </div>
                    <button @click.prevent="isOpen = true" type="button"
                        class="flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z" />
                        </svg>
                        Filter
                    </button>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                        Tampilkan Data
                    </button>
                </div>
            </form>

            <!-- Modal Filter (26 Des 2026: shell disamakan dgn modal lain — posisi
                 tengah layar, backdrop klik-tutup, tombol X, Esc) -->
            <div x-show="isOpen" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200"
                x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                class="fixed inset-0 z-50 overflow-y-auto" style="background-color: rgba(0,0,0,0.5); display: none;"
                @click="if (event.target === $el || event.target.classList.contains('pv-wrap')) isOpen = false"
                @keydown.escape.window="isOpen = false">
                <div class="pv-wrap flex min-h-full items-center justify-center p-3 md:p-6">
                    <div class="relative w-full max-w-4xl bg-white rounded-xl shadow-2xl">
                        <div class="flex items-start justify-between gap-3 px-4 md:px-5 py-3 border-b border-gray-200">
                            <div>
                                <h3 class="text-base font-bold text-gray-800">Filter Lanjutan Laporan Pelayanan</h3>
                                <p class="text-xs text-gray-500 mt-0.5">Pilih filter tambahan, lalu klik Terapkan Filter.</p>
                            </div>
                            <button type="button" @click="isOpen = false"
                                class="text-gray-400 hover:text-gray-600 shrink-0" title="Tutup">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>

                        <!-- Modal Content -->
                        <div class="px-4 md:px-5 py-4 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            <!-- 1. Jenis Layanan Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                        </svg>
                                        1. Jenis Layanan
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1 max-h-60 overflow-y-auto">
                                    @foreach($jenisPengujians as $jp)
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.jenisLayanan.length === 0"
                                            @change="if ($event.target.checked) filters.jenisLayanan = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.jenisLayanan" 
                                            value="{{ $jp->id }}"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">{{ $jp->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 2. Asal Wilayah Card (26 Des 2026: klasifikasi nyata
                                 kabupaten — sama dgn filter Asal di master kendaraan) -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        2. Asal Wilayah
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1">
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.asal.length === 0"
                                            @change="if ($event.target.checked) filters.asal = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.asal" 
                                            value="kota_batu"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Kota Batu</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.asal" 
                                            value="luar_kota"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Luar Kota</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 3. Jenis Kendaraan Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7v8a2 2 0 002 2h6M8 7V5a2 2 0 012-2h4.586a1 1 0 01.707.293l4.414 4.414a1 1 0 01.293.707V15a2 2 0 01-2 2h-2M8 7H6a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2v-2" />
                                        </svg>
                                        3. Jenis Kendaraan
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1 max-h-60 overflow-y-auto">
                                    @foreach($jenisKendaraans as $jk)
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.jenisKendaraan.length === 0"
                                            @change="if ($event.target.checked) filters.jenisKendaraan = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.jenisKendaraan" 
                                            value="{{ $jk->id }}"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">{{ $jk->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 4. Jenis Bahan Bakar Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                        4. Jenis Bahan Bakar
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1">
                                    @foreach($jenisBahanBakars as $jb)
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.jenisBahanBakar.length === 0"
                                            @change="if ($event.target.checked) filters.jenisBahanBakar = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.jenisBahanBakar" 
                                            value="{{ $jb->id }}"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">{{ $jb->name }}</span>
                                    </label>
                                    @endforeach
                                </div>
                            </div>

                            <!-- 5. Status Aktif Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        5. Status Aktif
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1">
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.statusAktif.length === 0"
                                            @change="if ($event.target.checked) filters.statusAktif = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.statusAktif" 
                                            value="1"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Aktif</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.statusAktif" 
                                            value="0"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Tidak Aktif</span>
                                    </label>
                                </div>
                            </div>

                            <!-- 6. Hasil Uji Card -->
                            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
                                <div class="bg-gray-50 px-3 py-2 border-b border-gray-100">
                                    <h4 class="font-semibold text-gray-900 flex items-center">
                                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                                        </svg>
                                        6. Hasil Uji
                                    </h4>
                                </div>
                                <div class="p-2 space-y-1">
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer border-b border-gray-100 mb-1">
                                        <input type="checkbox"
                                            :checked="filters.hasilUji.length === 0"
                                            @change="if ($event.target.checked) filters.hasilUji = []"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm font-medium text-gray-800">Semua</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.hasilUji" 
                                            value="2"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Lulus</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.hasilUji" 
                                            value="1"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Tidak Lulus</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.hasilUji" 
                                            value="3"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Dalam Proses</span>
                                    </label>
                                    <label class="flex items-center px-3 py-1.5 rounded-lg hover:bg-gray-50 transition-all duration-150 cursor-pointer">
                                        <input type="checkbox" 
                                            x-model="filters.hasilUji" 
                                            value="0"
                                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                        <span class="ml-3 text-sm text-gray-700">Belum Diisi</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="mt-2 flex justify-end space-x-3 px-4 md:px-5 pb-4">
                            <button type="button"
                                @click="Object.keys(filters).forEach(key => filters[key] = [])"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50">
                                Reset Filter
                            </button>
                            <button type="button"
                                @click="isOpen = false; document.getElementById('filterForm').submit();"
                                class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700">
                                Terapkan Filter
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ringkasan periode (26 Des 2026: filter tanggal awal–akhir) -->
        <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
            <h2 class="text-lg font-bold text-gray-800">Ringkasan Periode</h2>
            <span class="text-sm text-gray-500">{{ $tglAwal->translatedFormat('d M Y') }} – {{ $tglAkhir->translatedFormat('d M Y') }}</span>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-3 gap-3 lg:gap-6 mb-6">
            <!-- Pendaftaran Card -->
            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-blue-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Pendaftaran</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $summary['pendaftaran']['total'] }}</p>
                        <div class="flex gap-2 text-xs text-gray-500 mt-1">
                            <span class="text-green-600">✓ {{ $summary['pendaftaran']['diterima'] }}</span>
                            <span class="text-red-600">✗ {{ $summary['pendaftaran']['ditolak'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Jenis Pengujian Card -->
            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-green-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Jenis Pengujian</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">
                            {{ $summary['jenis_pengujian']['baru'] + $summary['jenis_pengujian']['berkala'] + $summary['jenis_pengujian']['mutasi'] + $summary['jenis_pengujian']['numpang_uji'] + $summary['jenis_pengujian']['lain'] }}
                        </p>
                        <div class="grid grid-cols-2 gap-x-2 text-xs text-gray-500 mt-1">
                            <span>Baru: {{ $summary['jenis_pengujian']['baru'] }}</span>
                            <span>Berkala: {{ $summary['jenis_pengujian']['berkala'] }}</span>
                            <span>Mutasi: {{ $summary['jenis_pengujian']['mutasi'] }}</span>
                            <span>N.Uji: {{ $summary['jenis_pengujian']['numpang_uji'] }}</span>
                            <span class="col-span-2">Lain-lain: {{ $summary['jenis_pengujian']['lain'] }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Hasil Uji Card -->
            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-purple-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Hasil Uji</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $summary['hasil_uji']['lulus'] }}</p>
                        <div class="flex gap-2 text-xs text-gray-500 mt-1">
                            <span class="text-green-600">Lulus</span>
                            <span class="text-red-600">TL: {{ $summary['hasil_uji']['tidak_lulus'] }}</span>
                            <span class="text-yellow-600">Belum: {{ $summary['hasil_uji']['belum_uji'] }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Table Section -->
        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="p-4 lg:p-6 bg-gray-50 border-b">
                <h2 class="text-lg font-bold text-gray-800">
                    Detail Data Pelayanan — {{ $tglAwal->translatedFormat('d M Y') }} – {{ $tglAkhir->translatedFormat('d M Y') }}
                </h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">Tgl Catat</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">Nopol</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">No. Uji</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Nama Pemilik</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Jenis Layanan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Status Daftar</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Hasil</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($details as $index => $pengujian)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-2 py-2 text-sm text-gray-500 text-center whitespace-nowrap">
                                    {{ $details->firstItem() + $index }}
                                </td>
                                <td class="px-2 py-2 text-sm whitespace-nowrap">
                                    {{ $pengujian->created_at ? \Carbon\Carbon::parse($pengujian->created_at)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="px-2 py-2 text-sm font-medium text-gray-900 whitespace-nowrap">
                                    {{ $pengujian->pendaftaran->kendaraan->nomor_kendaraan ?? '-' }}
                                </td>
                                <td class="px-2 py-2 text-sm whitespace-nowrap">
                                    {{ $pengujian->pendaftaran->kendaraan->nomor_uji ?? '-' }}
                                </td>
                                <td class="px-2 py-2 text-sm text-gray-900">
                                    {{ $pengujian->pendaftaran->kendaraan->nama_pemilik ?? '-' }}
                                </td>
                                <td class="px-2 py-2 text-sm text-gray-900">
                                    {{ $pengujian->pendaftaran->jenisPengujian->name ?? '-' }}
                                </td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                    @if ($pengujian->pendaftaran->status_pendaftaran == 1)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Diterima
                                        </span>
                                    @elseif ($pengujian->pendaftaran->status_pendaftaran == 0)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Ditolak
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            -
                                        </span>
                                    @endif
                                </td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                    @if ($pengujian->hasil_pengujian == 2)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Lulus
                                        </span>
                                    @elseif ($pengujian->hasil_pengujian == 1)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Tidak Lulus
                                        </span>
                                    @elseif ($pengujian->hasil_pengujian == 3)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            Dalam Proses
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Belum
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center">
                                    <div class="flex flex-col items-center">
                                        <svg class="w-16 h-16 text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                        </svg>
                                        <p class="text-gray-500 text-lg mb-2">
                                            Tidak ada data untuk periode yang dipilih
                                        </p>
                                        <p class="text-gray-400 text-sm">
                                            Data pelayanan periode {{ $tglAwal->translatedFormat('d M Y') }} – {{ $tglAkhir->translatedFormat('d M Y') }} tidak ditemukan
                                        </p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($details->hasPages())
            <div class="mt-6 pb-4 flex flex-col sm:flex-row items-center justify-between gap-4 border-t pt-4">
                <div class="text-sm text-gray-700">
                    Menampilkan <span class="font-medium">{{ $details->firstItem() ?? 0 }}</span> hingga 
                    <span class="font-medium">{{ $details->lastItem() ?? 0 }}</span> dari 
                    <span class="font-medium">{{ $details->total() }}</span> hasil
                </div>
                <div class="flex items-center gap-1">
                    {{-- Previous Button --}}
                    @if ($details->onFirstPage())
                        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </span>
                    @else
                        <a href="{{ $details->previousPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers with Ellipsis --}}
                    @php
                        $currentPage = $details->currentPage();
                        $lastPage = $details->lastPage();
                        $showPages = [];
                        
                        if ($lastPage <= 7) {
                            $showPages = range(1, $lastPage);
                        } else {
                            if ($currentPage <= 3) {
                                $showPages = [1, 2, 3, 4, '...', $lastPage];
                            } elseif ($currentPage >= $lastPage - 2) {
                                $showPages = [1, '...', $lastPage - 3, $lastPage - 2, $lastPage - 1, $lastPage];
                            } else {
                                $showPages = [1, '...', $currentPage - 1, $currentPage, $currentPage + 1, '...', $lastPage];
                            }
                        }
                    @endphp

                    @foreach ($showPages as $page)
                        @if ($page === '...')
                            <span class="px-3 py-2 text-sm text-gray-500">...</span>
                        @elseif ($page == $currentPage)
                            <span class="px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg">
                                {{ $page }}
                            </span>
                        @else
                            <a href="{{ $details->url($page) }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                {{ $page }}
                            </a>
                        @endif
                    @endforeach

                    {{-- Next Button --}}
                    @if ($details->hasMorePages())
                        <a href="{{ $details->nextPageUrl() }}" class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @else
                        <span class="px-3 py-2 text-sm text-gray-400 bg-gray-100 rounded-lg cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </span>
                    @endif
                </div>
            </div>
            @endif
        </div>
    </div>
@endsection
