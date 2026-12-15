@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full" x-data="{ showPdfPreview: false }">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <!-- Title and Back Button -->
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Detail Data Kendaraan</h1>
                        <p class="text-sm text-gray-600 mt-1">Informasi lengkap kendaraan uji</p>
                    </div>
                </div>
                <a href="{{ route('kendaraan.index') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Detail Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-6">
            {{-- Data kendaraan akan ditampilkan di sini --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                <!-- Left Column -->
                <div class="space-y-6">
                    @include('pages.masterKendaraan.components.lihat1', ['kendaraan' => $kendaraan])
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    @include('pages.masterKendaraan.components.lihat2', ['kendaraan' => $kendaraan])
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                <!-- Left Column -->
                <div class="space-y-6">
                    @include('pages.masterKendaraan.components.lihat3', ['kendaraan' => $kendaraan])
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    @include('pages.masterKendaraan.components.lihat4', ['kendaraan' => $kendaraan])
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex justify-end pt-6 border-t mt-4 gap-2">
                @menuPrivilege(8, 'edit')
                <a href="{{ route('kendaraan.edit', $kendaraan->id) }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-emerald-600 to-emerald-700 rounded-lg hover:from-emerald-700 hover:to-emerald-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 shadow-sm">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Data
                </a>
                @endmenuPrivilege
                @menuPrivilege(8, 'export')
                    <button type="button" onclick="confirmExportExcel()"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-green-600 to-green-700 rounded-lg hover:from-green-700 hover:to-green-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Export Excel
                    </button>
                    <button type="button" @click="showPdfPreview = true"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-red-600 to-red-700 rounded-lg hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Export PDF
                    </button>
                @endmenuPrivilege
            </div>
        </div>

        @menuPrivilege(8, 'export')
            <!-- PDF Preview Modal -->
            <div x-show="showPdfPreview" x-cloak class="fixed inset-0 z-50 overflow-y-auto"
                style="background-color: rgba(0,0,0,0.5);" x-transition:enter="ease-out duration-300"
                x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
                x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0" x-on:click.self="showPdfPreview = false">
                <div class="flex items-center justify-center min-h-screen p-4">
                    <div class="bg-white rounded-lg shadow-xl w-full max-w-5xl" @click.stop>
                        <div class="flex items-center justify-between px-4 py-3 border-b">
                            <h3 class="text-base font-semibold text-gray-800">Preview PDF - Kartu Induk Uji Berkala</h3>
                            <button type="button" @click="showPdfPreview = false" class="text-gray-400 hover:text-gray-600">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                        <div class="p-2">
                            <iframe :src="showPdfPreview ? '{{ route('kendaraan.exportPdf', $kendaraan->id) }}' : ''"
                                class="w-full border rounded" style="height: 70vh;"></iframe>
                        </div>
                        <div class="flex justify-end gap-2 px-4 py-3 border-t">
                            <button type="button" @click="showPdfPreview = false"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 transition-colors">
                                Tutup
                            </button>
                            <a href="{{ route('kendaraan.exportPdf', ['kendaraanId' => $kendaraan->id, 'download' => 1]) }}"
                                class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 transition-colors">
                                Unduh PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <script>
                function confirmExportExcel() {
                    Swal.fire({
                        icon: 'question',
                        title: 'Unduh Excel?',
                        text: 'Anda akan mengunduh Kartu Induk kendaraan ini sebagai file Excel. Lanjutkan?',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Unduh',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#16a34a'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route('kendaraan.exportExcel', $kendaraan->id) }}';
                        }
                    });
                }
            </script>
        @endmenuPrivilege
    </div>
@endsection
