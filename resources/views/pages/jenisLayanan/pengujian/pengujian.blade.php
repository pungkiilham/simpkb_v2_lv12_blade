@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <!-- Title and Back Button -->
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Form Pengujian Kendaraan</h1>
                        <p class="text-sm text-gray-600 mt-1">Formulir pengujian kendaraan bermotor</p>
                    </div>
                </div>
                <a href="{{ $backUrl ?? '/listpengujian' }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form verifikasi -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-8">

            @if (isset($isCetakUlang) && $isCetakUlang)
                @if (!($lastLulus ?? null))
                    {{-- Warning: no last lulus data found --}}
                    <div class="flex items-start gap-3 bg-amber-50 border border-amber-300 rounded-xl p-4 mb-4">
                        <svg class="w-5 h-5 text-amber-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-amber-800">Data Pengujian Sebelumnya Tidak Ditemukan</p>
                            <p class="text-xs text-amber-700 mt-0.5">Data pengujian terakhir dengan status <strong>Lulus</strong> untuk kendaraan ini tidak ditemukan. Silakan isi semua data pengujian secara manual.</p>
                        </div>
                    </div>
                @else
                    {{-- Info: pre-filled from last lulus --}}
                    <div class="flex items-start gap-3 bg-blue-50 border border-blue-300 rounded-xl p-4 mb-4">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <div>
                            <p class="text-sm font-semibold text-blue-800">Data Diisi Otomatis dari Pengujian Terakhir</p>
                            <p class="text-xs text-blue-700 mt-0.5">Formulir di bawah telah diisi berdasarkan data pengujian yang lulus terakhir (ID: {{ $lastLulus->id }}). Periksa dan sesuaikan data yang diperlukan sebelum menyimpan.</p>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Vehicle Information -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
                <!-- Left Column -->
                <div class="space-y-6">
                    {{-- Data kendaraan --}}
                    @include('pages.jenisLayanan.pengujian.components.datakendaraan')
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    {{-- Informasi hasil uji --}}
                    @include('pages.jenisLayanan.pengujian.components.rekapuji')
                </div>
            </div>
        </div>

        <!-- Form foto dan pra uji -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
            <!-- Left Column -->
            <div class="space-y-6">
                {{-- Data kendaraan --}}
                <livewire:foto-card :pengujian="$pengujian" :is-editable="$is_editable" />
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                {{-- Informasi hasil uji --}}
                @include('pages.jenisLayanan.pengujian.components.prauji')
            </div>
        </div>

        <!-- Form emisi dan pitlift -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
            <!-- Left Column -->
            <div class="space-y-6">
                {{-- Data kendaraan --}}
                @include('pages.jenisLayanan.pengujian.components.emisi')
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                {{-- Informasi hasil uji --}}
                @include('pages.jenisLayanan.pengujian.components.pitlift')
            </div>
        </div>

        <!-- Form lampu dan rem -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
            <!-- Left Column -->
            <div class="space-y-6">
                {{-- Data kendaraan --}}
                @include('pages.jenisLayanan.pengujian.components.lampu')
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                {{-- Informasi hasil uji --}}
                @include('pages.jenisLayanan.pengujian.components.rem')
            </div>
        </div>

        <!-- Form kincup dan speedp -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
            <!-- Left Column -->
            <div class="space-y-6">
                {{-- Data kendaraan --}}
                @include('pages.jenisLayanan.pengujian.components.kincup')
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                {{-- Informasi hasil uji --}}
                @include('pages.jenisLayanan.pengujian.components.speedo')
            </div>
        </div>

    </div>
    </div>
@endsection