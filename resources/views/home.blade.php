@include('layouts.head')

<body class="antialiased bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-[#1a237e] shadow-lg fixed w-full z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <img src="{{ asset('assets/logodishub.png') }}" alt="Dishub Logo" class="h-10 w-auto">
                    </div>
                    <span class="ml-3 text-white font-semibold text-lg hidden sm:inline">DISHUB KOTA BATU</span>
                </div>
                <div class="flex items-center gap-2">
                    <a href="#layanan"
                        class="hidden md:inline-flex px-3 py-2 text-sm font-medium text-white hover:bg-white hover:text-[#1a237e] rounded-md transition duration-150">Layanan</a>
                    <a href="#alur"
                        class="hidden md:inline-flex px-3 py-2 text-sm font-medium text-white hover:bg-white hover:text-[#1a237e] rounded-md transition duration-150">Alur</a>
                    <a href="{{ route('ikm') }}"
                        class="hidden sm:inline-flex px-3 py-2 text-sm font-medium text-white hover:bg-white hover:text-[#1a237e] rounded-md transition duration-150">Formulir IKM</a>
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center px-4 py-2 border border-white text-sm font-medium rounded-md text-white hover:bg-white hover:text-[#1a237e] transition duration-150 ease-in-out">
                        Masuk
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div class="pt-24 pb-16 bg-gradient-to-br from-[#1a237e] to-[#283593] text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <p class="text-sm md:text-base font-semibold text-blue-200 uppercase tracking-wider">UPT Pengujian Kendaraan Bermotor</p>
                <h1 class="mt-3 text-4xl tracking-tight font-extrabold sm:text-5xl md:text-6xl">
                    <span class="block">Selamat Datang di</span>
                    <span class="block text-blue-200 mt-2 md:mt-4">SIM PKB DISHUB KOTA BATU</span>
                </h1>
                <p class="mt-4 max-w-2xl mx-auto text-base text-gray-200 sm:text-lg md:mt-5 md:text-xl">
                    Sistem Informasi Manajemen Pengujian Kendaraan Bermotor — media pendaftaran, antrean,
                    pengujian, dan penerbitan hasil uji yang terstruktur serta akuntabel.
                </p>
                <div class="mt-8 flex flex-wrap justify-center gap-3">
                    <a href="{{ route('ikm') }}"
                        class="inline-flex items-center px-8 py-3 border border-transparent text-base font-medium rounded-md text-[#1a237e] bg-white hover:bg-gray-100 md:py-4 md:text-lg shadow">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.196-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118L2.047 10.1c-.783-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.518-4.674z" />
                        </svg>
                        Isi Formulir IKM
                    </a>
                    <a href="{{ route('antrian') }}"
                        class="inline-flex items-center px-8 py-3 border border-white text-base font-medium rounded-md text-white hover:bg-white hover:text-[#1a237e] md:py-4 md:text-lg transition duration-150">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                        Display Antrian
                    </a>
                </div>
                <p class="mt-6 text-sm text-blue-200">
                    Jam kerja pelayanan: Senin–Jumat 08.00–17.00 WIB · Sabtu 09.00–14.00 WIB
                </p>
            </div>
        </div>
    </div>

    <!-- Akses Cepat -->
    <div class="py-12 bg-white border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <a href="{{ route('ikm') }}"
                    class="group rounded-xl border border-gray-200 bg-gray-50 p-5 text-center hover:shadow-lg hover:border-indigo-200 transition duration-200">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100 text-[#1a237e] group-hover:bg-[#1a237e] group-hover:text-white transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">Formulir IKM</p>
                    <p class="text-xs text-gray-500 mt-1">Survei kepuasan (tanpa login)</p>
                </a>
                <a href="{{ route('antrian') }}"
                    class="group rounded-xl border border-gray-200 bg-gray-50 p-5 text-center hover:shadow-lg hover:border-indigo-200 transition duration-200">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100 text-[#1a237e] group-hover:bg-[#1a237e] group-hover:text-white transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                        </svg>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">Display Antrian</p>
                    <p class="text-xs text-gray-500 mt-1">Layar nomor antrean</p>
                </a>
                <a href="{{ route('dashboardantrian') }}"
                    class="group rounded-xl border border-gray-200 bg-gray-50 p-5 text-center hover:shadow-lg hover:border-indigo-200 transition duration-200">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100 text-[#1a237e] group-hover:bg-[#1a237e] group-hover:text-white transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">Status Pengujian</p>
                    <p class="text-xs text-gray-500 mt-1">Proses uji hari ini</p>
                </a>
                <a href="{{ route('login') }}"
                    class="group rounded-xl border border-gray-200 bg-gray-50 p-5 text-center hover:shadow-lg hover:border-indigo-200 transition duration-200">
                    <div class="mx-auto mb-3 flex h-12 w-12 items-center justify-center rounded-lg bg-indigo-100 text-[#1a237e] group-hover:bg-[#1a237e] group-hover:text-white transition">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                    </div>
                    <p class="font-semibold text-gray-800 text-sm">Login Petugas</p>
                    <p class="text-xs text-gray-500 mt-1">Akses internal UPT</p>
                </a>
            </div>
        </div>
    </div>

    <!-- Layanan Section (dinamis dari master data) -->
    <div id="layanan" class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-[#1a237e]">Layanan Pengujian & Administrasi</h2>
                <p class="mt-4 text-lg text-gray-600">Jenis layanan yang tersedia di UPT Pengujian Kendaraan Bermotor</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                @foreach ($layanan as $l)
                    <div class="bg-white rounded-xl border border-gray-200 p-5 flex items-center gap-3 hover:shadow-md transition">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-50 text-[#1a237e]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h2.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0" />
                            </svg>
                        </div>
                        <span class="font-medium text-gray-800 text-sm md:text-base">{{ $l }}</span>
                    </div>
                @endforeach
            </div>
            <p class="mt-6 text-center text-sm text-gray-500">
                Pendaftaran dilakukan langsung di loket UPT — daftar layanan mengikuti master data yang berlaku.
            </p>
        </div>
    </div>

    <!-- Alur Pelayanan Section -->
    <div id="alur" class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-[#1a237e]">Alur Pelayanan</h2>
                <p class="mt-4 text-lg text-gray-600">Empat langkah sederhana dari kedatangan sampai hasil uji</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="relative bg-gray-50 rounded-xl border border-gray-200 p-6 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#1a237e] text-white text-xl font-bold">1</div>
                    <h3 class="font-bold text-gray-800">Pendaftaran</h3>
                    <p class="mt-2 text-sm text-gray-600">Kendaraan didaftarkan di loket dan mendapat nomor antrean sesuai jenis layanan.</p>
                </div>
                <div class="relative bg-gray-50 rounded-xl border border-gray-200 p-6 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#1a237e] text-white text-xl font-bold">2</div>
                    <h3 class="font-bold text-gray-800">Menunggu Dipanggil</h3>
                    <p class="mt-2 text-sm text-gray-600">Pantau nomor antrean di display ruang tunggu; nomor dipanggil beserta loketnya.</p>
                </div>
                <div class="relative bg-gray-50 rounded-xl border border-gray-200 p-6 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#1a237e] text-white text-xl font-bold">3</div>
                    <h3 class="font-bold text-gray-800">Pengujian Kendaraan</h3>
                    <p class="mt-2 text-sm text-gray-600">Tujuh sub-uji: pra-uji, emisi, pit lift, lampu, rem, kincup roda, dan speedo.</p>
                </div>
                <div class="relative bg-gray-50 rounded-xl border border-gray-200 p-6 text-center">
                    <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full bg-[#1a237e] text-white text-xl font-bold">4</div>
                    <h3 class="font-bold text-gray-800">Hasil & Penerbitan</h3>
                    <p class="mt-2 text-sm text-gray-600">Lulus: hasil uji tervalidasi 6 bulan. Tidak lulus: berita acara (BAP) dan perbaikan.</p>
                </div>
            </div>
        </div>
    </div>
        <!-- Stats Section — angka NYATA dari database (bukan hardcode) -->
    <div class="bg-[#1a237e] py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h2 class="text-3xl font-extrabold text-white">Kinerja Pelayanan</h2>
                <p class="mt-2 text-blue-200">Data real-time dari sistem (per hari ini)</p>
            </div>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-8 text-center">
                <div class="p-4">
                    <p class="text-4xl font-bold text-white">{{ number_format($totalUji) }}</p>
                    <p class="mt-2 text-blue-200">Pengujian Tercatat</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl font-bold text-white">{{ $persenLulus }}%</p>
                    <p class="mt-2 text-blue-200">Tingkat Kelulusan</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl font-bold text-white">{{ number_format($pelayananBulanIni) }}</p>
                    <p class="mt-2 text-blue-200">Pelayanan Bulan Ini</p>
                </div>
                <div class="p-4">
                    <p class="text-4xl font-bold text-white">{{ $skorIkm > 0 ? $skorIkm : '—' }}</p>
                    <p class="mt-2 text-blue-200">Skor Kepuasan (IKM)</p>
                    <p class="text-xs text-blue-300 mt-1">{{ $totalRespondenIkm }} responden</p>
                </div>
            </div>
            <div class="mt-10 text-center">
                <a href="{{ route('ikm') }}"
                    class="inline-flex items-center px-6 py-3 border border-white text-sm font-medium rounded-md text-white hover:bg-white hover:text-[#1a237e] transition duration-150">
                    Sudah terlayani? Beri penilaian Anda via Formulir IKM →
                </a>
            </div>
        </div>
    </div>

    <!-- Keunggulan Section -->
    <div class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-[#1a237e]">Keunggulan</h2>
                <p class="mt-4 text-lg text-gray-600">Sistem yang handal dan terpercaya</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="bg-gray-50 rounded-xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="text-[#1a237e] mb-4">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#1a237e]">Terintegrasi</h3>
                    <p class="mt-4 text-gray-600">Sistem terintegrasi yang memudahkan pengelolaan dan pemantauan data
                        secara real-time.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="text-[#1a237e] mb-4">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#1a237e]">Keamanan Tinggi</h3>
                    <p class="mt-4 text-gray-600">Dilengkapi dengan sistem keamanan berlapis untuk melindungi data dan
                        informasi penting.</p>
                </div>
                <div class="bg-gray-50 rounded-xl p-8 hover:shadow-xl transition duration-300 border border-gray-200">
                    <div class="text-[#1a237e] mb-4">
                        <svg class="h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold text-[#1a237e]">Performa Optimal</h3>
                    <p class="mt-4 text-gray-600">Kinerja sistem yang cepat dan efisien untuk mendukung pelayanan yang
                        maksimal.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- About Developer Section -->
    <div class="py-16 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-[#1a237e]">Dikembangkan Oleh</h2>
                <p class="mt-4 text-lg text-gray-600">Professional Software Development Company</p>
            </div>
            <div class="bg-white rounded-2xl p-8 shadow-lg border border-gray-100">
                <div class="flex flex-col md:flex-row items-center justify-between">
                    <div class="md:w-1/2 mb-8 md:mb-0">
                        <h3 class="text-2xl font-bold text-[#1a237e] mb-4">CV. ESTRO HUTAMA</h3>
                        <p class="text-gray-600 mb-4">Spesialisasi dalam pengembangan solusi perangkat lunak yang
                            inovatif dan berkualitas tinggi untuk sektor pemerintahan dan bisnis.</p>
                        <div class="space-y-2 text-gray-600">
                            <p class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-[#1a237e]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                10+ Tahun Pengalaman
                            </p>
                            <p class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-[#1a237e]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                                Terpercaya & Profesional
                            </p>
                            <p class="flex items-center">
                                <svg class="h-5 w-5 mr-2 text-[#1a237e]" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                                Berbasis di Malang, Jawa Timur
                            </p>
                        </div>
                    </div>
                    <div class="md:w-1/2 md:pl-8">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-gray-50 p-4 rounded-lg shadow text-center">
                                <p class="text-3xl font-bold text-[#1a237e]">100+</p>
                                <p class="text-gray-600">Proyek Selesai</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg shadow text-center">
                                <p class="text-3xl font-bold text-[#1a237e]">50+</p>
                                <p class="text-gray-600">Klien Puas</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg shadow text-center">
                                <p class="text-3xl font-bold text-[#1a237e]">15+</p>
                                <p class="text-gray-600">Tim Ahli</p>
                            </div>
                            <div class="bg-gray-50 p-4 rounded-lg shadow text-center">
                                <p class="text-3xl font-bold text-[#1a237e]">24/7</p>
                                <p class="text-gray-600">Dukungan</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Contact Section -->
    <div class="py-16 bg-[#1a237e]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-extrabold text-white">Hubungi Kami</h2>
                <p class="mt-4 text-lg text-blue-200">Mari diskusikan solusi terbaik untuk kebutuhan Anda</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-[#1a237e] mb-4">CV. ESTRO HUTAMA</h3>
                    <div class="space-y-4">
                        <p class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-3 text-[#1a237e]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            Jl. Raya Tlogomas No.246, Malang, Jawa Timur
                        </p>
                        <p class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-3 text-[#1a237e]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            estrohutama@gmail.com
                        </p>
                        <p class="flex items-center text-gray-600">
                            <svg class="h-5 w-5 mr-3 text-[#1a237e]" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                            </svg>
                            0819 9953 5316
                        </p>
                    </div>
                </div>
                <div class="bg-white p-8 rounded-xl shadow-lg">
                    <h3 class="text-xl font-bold text-[#1a237e] mb-4">Jam Kerja</h3>
                    <div class="space-y-2">
                        <p class="flex justify-between text-gray-600">
                            <span>Senin - Jumat:</span>
                            <span>08:00 - 17:00</span>
                        </p>
                        <p class="flex justify-between text-gray-600">
                            <span>Sabtu:</span>
                            <span>09:00 - 14:00</span>
                        </p>
                        <p class="flex justify-between text-gray-600">
                            <span>Minggu:</span>
                            <span>Tutup</span>
                        </p>
                    </div>
                    <div class="mt-6 pt-4 border-t border-gray-100 text-sm text-gray-500">
                        <p class="font-semibold text-gray-700 mb-1">Akses publik (tanpa login):</p>
                        <p>Formulir IKM · Display Antrian · Status Pengujian — Formulir IKM hanya aktif pada jam kerja 06.00–17.00 WIB.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-white">
        <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-center">
                <div class="flex items-center mb-4">
                    <img src="{{ asset('assets/logoestro.png') }}" alt="Logo" class="h-8 w-auto mr-3">
                    <span class="text-xl font-bold text-[#1a237e]">CV. ESTRO HUTAMA</span>
                </div>
                <div class="flex flex-wrap justify-center gap-4 text-sm text-gray-500 mb-4">
                    <a href="{{ route('ikm') }}" class="hover:text-[#1a237e]">Formulir IKM</a>
                    <a href="{{ route('antrian') }}" class="hover:text-[#1a237e]">Display Antrian</a>
                    <a href="{{ route('dashboardantrian') }}" class="hover:text-[#1a237e]">Status Pengujian</a>
                    <a href="{{ route('login') }}" class="hover:text-[#1a237e]">Login Petugas</a>
                </div>
                <p class="text-gray-500 text-center">Powered by CV. ESTRO HUTAMA<br>&copy; {{ date('Y') }} All
                    rights reserved.</p>
            </div>
        </div>
    </footer>
</body>

</html>
