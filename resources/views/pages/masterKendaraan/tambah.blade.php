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
                                d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Tambah Data Kendaraan</h1>
                        <p class="text-sm text-gray-600 mt-1">Menambahkan data kendaraan baru</p>
                    </div>
                </div>
                {{-- Menggunakan route() helper untuk link kembali ke daftar semua kendaraan --}}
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

        <!-- Form Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-6">
            {{-- Menggunakan route() helper untuk action form yang mengarah ke metode store di controller --}}
            <form action="{{ route('kendaraan.store') }}" method="POST">
                @csrf
                <!-- Data Kendaraan -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        {{-- Data kendaraan, pastikan ini adalah komponen tambah1.blade.php --}}
                        @include('pages.masterKendaraan.components.tambah1')
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        {{-- Pastikan ini adalah komponen tambah2.blade.php --}}
                        @include('pages.masterKendaraan.components.tambah2')
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 mb-10">
                    <!-- Left Column -->
                    <div class="space-y-6">
                        {{-- Pastikan ini adalah komponen tambah3.blade.php --}}
                        @include('pages.masterKendaraan.components.tambah3')
                    </div>

                    <!-- Right Column -->
                    <div class="space-y-6">
                        {{-- Pastikan ini adalah komponen tambah4.blade.php --}}
                        @include('pages.masterKendaraan.components.tambah4')
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-6 border-t mt-4">
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-600 to-blue-700 rounded-lg hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 shadow-sm">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // Initialize Select2 untuk semua dropdown dengan class select2
            $('.select2').select2({
                placeholder: 'Pilih opsi...',
                allowClear: true,
                width: '100%',
                theme: 'default'
            });

            // SweetAlert untuk success message
            @if(session('success'))
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: '{{ session('success') }}',
                    showConfirmButton: false,
                    timer: 2000
                });
            @endif

            // SweetAlert untuk error message
            @if(session('error'))
                Swal.fire({
                    icon: 'error',
                    title: 'Oops...',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'OK'
                });
            @endif

            // SweetAlert untuk validation errors
            @if($errors->any())
                let errorList = '<ul class="text-left">';
                @foreach($errors->all() as $error)
                    errorList += '<li>{{ $error }}</li>';
                @endforeach
                errorList += '</ul>';
                
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    html: errorList,
                    confirmButtonText: 'OK'
                });
            @endif
        });
    </script>
    @endpush
@endsection
