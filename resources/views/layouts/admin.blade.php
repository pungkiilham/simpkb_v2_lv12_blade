@include('layouts.head')

<body class="bg-[#FAFAFA]">
    <!-- SweetAlert2 (global) -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')

    <div class="min-h-screen flex">
        <!-- Sidebar -->
        <aside id="sidebar"
            class="fixed inset-y-0 left-0 bg-[#181947] w-[280px] md:w-64 transform transition-transform duration-300 ease-in-out z-50 -translate-x-full lg:translate-x-0">
            <div class="flex flex-col h-full">
                <!-- Logo/Brand -->
                <div class="flex items-center justify-between px-4 py-4">
                    <div class="p-2 flex justify-start items-center">
                        <div class="flex justify-center items-center mb-2 mr-3">
                            <img src="{{ asset('assets/logodishub.png') }}" class="h-10 w-auto" alt="Logo Dishub">
                        </div>
                        <div>
                            <h1 class="text-white text-base font-bold">SIM PKB</h1>
                            <h1 class="text-white text-sm font-bold">Kota Batu</h1>
                            <p class="text-xs text-white opacity-70">Versi 2.1.1</p>
                        </div>
                    </div>
                    <!-- Close button for mobile -->
                    <button class="text-white hover:text-gray-200 lg:hidden p-2" onclick="toggleSidebar()">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 px-4 py-4 overflow-y-auto">
                    @include('layouts.sidebar')
                </nav>

                <!-- Version Info -->
                {{-- <div class="justify-center items-center px-4 py-4">
                    <p class="text-xs text-center text-white opacity-70">Versi 2.1.1</p>
                </div> --}}
            </div>
        </aside>

        <!-- Overlay for mobile -->
        <div id="sidebarOverlay" class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden"
            onclick="toggleSidebar()"></div>

        <!-- Main Content -->
        <div class="flex-1 transition-all duration-300 ease-in-out" id="mainContent">
            <!-- Header -->
            <header class="bg-white sticky top-0 z-30 border-b">
                <div class="flex items-center justify-between px-4 py-3 md:px-6 md:py-4">
                    <div class="flex items-center gap-3 md:gap-4">
                        <!-- Hamburger menu for mobile -->
                        <button class="text-gray-600 hover:text-gray-900 p-1 lg:hidden" onclick="toggleSidebar()">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <!-- Toggle button for large screens -->
                        <button class="hidden lg:block text-gray-600 hover:text-gray-900 p-1"
                            onclick="toggleSidebarLarge()">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 6h16M4 12h16M4 18h16" />
                            </svg>
                        </button>
                        <!-- Search filter -->
                        {{-- <div class="relative w-48 md:w-64">
                            <input type="text" placeholder="Search..."
                                class="w-full pl-10 pr-4 py-1.5 md:py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <svg class="absolute left-3 top-2 h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </div> --}}

                        <!-- Search filter for global use -->
                        <form method="GET" action="{{ url()->current() }}" class="relative w-48 md:w-64 hidden">
                            {{-- Input tersembunyi untuk mempertahankan semua query parameter yang sudah ada --}}
                            @foreach (request()->except('search', 'page') as $key => $value)
                            @if(is_array($value))
                            @foreach($value as $subValue)
                            <input type="hidden" name="{{ $key }}[]" value="{{ $subValue }}">
                            @endforeach
                            @else
                            <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                            @endif
                            @endforeach

                            <input type="text" name="search" placeholder="Cari Nama, Nopol, Nouji" value="{{ request('search') }}"
                                {{-- Menampilkan kembali nilai pencarian yang aktif --}} onchange="this.form.submit()" {{-- Otomatis submit saat nilai berubah --}}
                                class="w-full pl-10 pr-4 py-1.5 md:py-2 text-sm rounded-lg border border-gray-200 focus:outline-none focus:ring-2 focus:ring-indigo-500/20">
                            <svg class="absolute left-3 top-2 h-4 w-4 md:h-5 md:w-5 text-gray-400" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                        </form>
                    </div>
                    <div class="flex items-center">
                        {{-- Modal "Panduan Alur per Modul" — dipicu dari dropdown profil (item "Bantuan & Panduan") --}}
                        <div x-data="{ help: false }" x-on:open-help.window="help = true">
                            <div x-show="help" @click.self="help = false" x-cloak
                                class="fixed inset-0 z-[100] bg-black/50 flex items-center justify-center p-4">
                                <div @click.stop
                                    class="bg-white rounded-xl shadow-2xl w-full max-w-lg max-h-[80vh] overflow-y-auto p-5 text-left">
                                    <div class="flex items-center justify-between mb-3">
                                        <h3 class="text-sm font-bold text-gray-800">Panduan Alur per Modul</h3>
                                        <button type="button" @click="help = false" class="text-gray-400 hover:text-gray-600" title="Tutup">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                        </button>
                                    </div>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">1. Antrian Kendaraan</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Alur: kendaraan <b>didaftarkan</b> → <b>cetak nomor antrian</b> → <b>panggil</b> saat giliran.</li>
                                        <li>Cetak: tombol 🖨 di list Pendaftaran (per baris) atau banner "Cetak Nomor Antrian" setelah simpan; tiket thermal pendek &amp; hemat kertas.</li>
                                        <li><b>Panggil &amp; Cetak Antrian</b> (menu Pendaftaran, perlu login): panggil nomor berikutnya FIFO + daftar tiket hari ini.</li>
                                        <li><b>Dashboard Antrian</b> (tanpa login, untuk TV ruang tunggu): tab Status pengujian + preview Layar TV.</li>
                                        <li>Layar TV ruang tunggu: buka <code>/antrian</code> — nomor + suara ikut ter-update saat dipanggil petugas.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">2. Master Data (Kendaraan)</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Tambah/ubah kendaraan; nomor rangka unik (duplikat ditolak).</li>
                                        <li>Cetak Kartu Induk dari halaman detail kendaraan.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">3. Pendaftaran (Jenis Layanan)</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Pilih jenis layanan → field khusus muncul (Cetak Hilang: no. surat kehilangan; Mutasi/Numpang Keluar: daerah tujuan).</li>
                                        <li>Simpan → kendaraan masuk antrean + record pengujian dibuat.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">4. Pengujian (inti)</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Buka pengujian → upload foto (auto-resize ≤300px) → isi 7 sub-uji (Lulus/Tidak + keterangan).</li>
                                        <li>Setiap penguji menyetujui kartunya (approval).</li>
                                        <li>Verifikator klik Verifikasi → LULUS: mati uji +6 bulan, data pengujian + arsip foto masuk sistem BLUE; TIDAK LULUS: nomor BAP terbit + cetak BAP.</li>
                                        <li>Setelah verifikasi record terkunci; pembatalan hanya lewat tombol Batalkan.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">5. Rekom / Numpang / Mutasi</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Lookup data center Kemenhub → Proses → surat rekomendasi; status mengikuti center.</li>
                                        <li>Gagal lookup = data kendaraan/registrasi belum cocok; perbaiki dulu.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">6. Laporan</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Filter tanggal/jenis/status → rekap → ekspor Excel.</li>
                                        <li>Riwayat Layanan = log aktivitas per pengujian.</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">7. Pengaturan</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Manajemen User: role, penguji PIC, reset password.</li>
                                        <li>Pengaturan Role: hak per menu (view/add/edit/delete/export).</li>
                                        <li>Halaman Vendor: sinkron master referensi (merek/tipe/varian/area/dll).</li>
                                    </ul>
                                </details>

                                <details class="mb-2 border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">8. Manajemen Aset (v2.1)</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Aset tidak habis pakai: CRUD + maks 10 foto (auto ≤600px) + stiker QR + Lihat detail.</li>
                                        <li>Hapus = soft delete → menu Archive & Riwayat (restore + audit trail).</li>
                                        <li>Barang habis pakai: CRUD + Mutasi Stok (masuk/keluar/koreksi, saldo auditabel).</li>
                                        <li>Hak akses: admin/superadmin/vendor penuh; role lain view-only (via Pengaturan Role).</li>
                                    </ul>
                                </details>

                                <details class="border border-gray-200 rounded-lg">
                                    <summary class="cursor-pointer px-3 py-2 text-sm font-semibold text-gray-700 bg-gray-50 rounded-lg">9. Login & Permissions</summary>
                                    <ul class="px-4 py-2 text-xs text-gray-600 space-y-1 list-disc list-inside">
                                        <li>Menu muncul sesuai hak role Anda; tombol aksi tampil sesuai privilege.</li>
                                        <li>Menu tidak terlihat = minta admin cek Pengaturan Role.</li>
                                    </ul>
                                </details>
                                </div>
                            </div>
                        </div>

                        <!-- Profile Dropdown -->
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" title="Menu akun & pengaturan" class="flex items-center gap-3 px-3 py-2 rounded-lg hover:bg-gray-50 transition-colors duration-200">
                                <!-- User Info (Hidden on mobile, shown on tablet+) -->
                                <div class="hidden md:flex flex-col items-end">
                                    <p class="text-sm font-semibold text-gray-800 leading-tight">
                                        {{ optional(auth()->user())->nama_lengkap ?? optional(auth()->user())->name ?? 'User Name' }}
                                    </p>
                                    <p class="text-xs text-gray-500 font-medium">
                                        {{ optional(optional(auth()->user())->role)->name ?? 'User Role' }}
                                    </p>
                                </div>

                                <!-- Avatar -->
                                <div class="flex-shrink-0">
                                    <div class="h-9 w-9 md:h-10 md:w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center ring-2 ring-indigo-100 shadow-sm">
                                        <svg class="h-5 w-5 md:h-6 md:w-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                                            <path fill-rule="evenodd"
                                                d="M18.685 19.097A9.723 9.723 0 0 0 21.75 12c0-5.385-4.365-9.75-9.75-9.75S2.25 6.615 2.25 12a9.723 9.723 0 0 0 3.065 7.097A9.716 9.716 0 0 0 12 21.75a9.716 9.716 0 0 0 6.685-2.653Zm-12.54-1.285A7.486 7.486 0 0 1 12 15a7.486 7.486 0 0 1 5.855 2.812A8.224 8.224 0 0 1 12 20.25a8.224 8.224 0 0 1-5.855-2.438ZM15.75 9a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0Z"
                                                clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                </div>

                                <!-- Dropdown Icon -->
                                <svg class="h-4 w-4 text-gray-400 transition-transform duration-200" :class="{ 'rotate-180': open }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false"
                                class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-1 ring-1 ring-black ring-opacity-5 z-50">
                                <div class="px-4 py-2">
                                    <p class="text-md font-medium">{{ optional(auth()->user())->nama_lengkap ?? optional(auth()->user())->name ?? 'User Name' }}</p>
                                    <p class="text-sm opacity-70">{{ optional(optional(auth()->user())->role)->name ?? 'User Role' }}</p>
                                </div>

                                {{-- Bantuan & Panduan (di atas Settings) — buka modal panduan --}}
                                <button type="button" @click="open = false; $dispatch('open-help')"
                                    class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Bantuan & Panduan
                                    </div>
                                </button>

                                {{-- Ubah password sendiri --}}
                                <a href="{{ route('ubahpassword') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                                        </svg>
                                        Ubah Password
                                    </div>
                                </a>

                                <a href="#" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <div class="flex items-center">
                                        <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        </svg>
                                        Settings
                                    </div>
                                </a>

                                <div class="border-t border-gray-100"></div>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="block w-full text-left px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <div class="flex items-center text-red-600">
                                            <svg class="mr-3 h-5 w-5" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                            </svg>
                                            Logout
                                        </div>
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="p-1 md:p-2">
                <div class="max-w-full mx-auto">
                    <div class="bg-white rounded-xl shadow-sm">
                        @yield('content')
                    </div>
                </div>
            </main>
        </div>
    </div>

    <script>
        let sidebarCollapsed = false;

        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            if (window.innerWidth < 1024) { // mobile view
                if (sidebar.classList.contains('-translate-x-full')) {
                    // Open sidebar
                    sidebar.classList.remove('-translate-x-full');
                    overlay.classList.remove('hidden');
                    document.body.style.overflow = 'hidden';
                } else {
                    // Close sidebar
                    sidebar.classList.add('-translate-x-full');
                    overlay.classList.add('hidden');
                    document.body.style.overflow = '';
                }
            }
        }

        function toggleSidebarLarge() {
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');

            sidebarCollapsed = !sidebarCollapsed;

            if (sidebarCollapsed) {
                // Collapse sidebar
                sidebar.style.transform = 'translateX(-256px)';
                mainContent.style.marginLeft = '0';
            } else {
                // Expand sidebar
                sidebar.style.transform = 'translateX(0)';
                mainContent.style.marginLeft = '16rem';
            }
        }

        function initializeSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');

            if (window.innerWidth < 1024) {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
                mainContent.style.marginLeft = '0';
            } else {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.add('hidden');
                document.body.style.overflow = '';
                if (!sidebarCollapsed) {
                    mainContent.style.marginLeft = '16rem';
                }
            }
        }

        // Run on page load
        initializeSidebar();

        // Run on window resize
        window.addEventListener('resize', initializeSidebar);
    </script>

    <script>
        /**
         * Toggle red/blue border on hasil uji SELECT and its Tagify keterangan wrapper.
         * Called via onchange="toggleTidakLulusBorder(this, 'keterangan_tidak_lulus_uji_xxx')"
         */
        function toggleTidakLulusBorder(selectEl, keteranganId) {
            const isTidakLulus = selectEl.value === '1';

            // Toggle select border
            if (isTidakLulus) {
                selectEl.classList.remove('border-gray-300', 'border-blue-300');
                selectEl.classList.add('border-red-500');
            } else {
                selectEl.classList.remove('border-red-500');
                selectEl.classList.add('border-gray-300');
            }

            // Toggle Tagify wrapper border (nextElementSibling of the hidden input)
            const keteranganEl = document.getElementById(keteranganId);
            if (keteranganEl) {
                const tagifyEl = keteranganEl.nextElementSibling;
                if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                    tagifyEl.style.borderColor = isTidakLulus ? '#ef4444' : '#d1d5db';
                    tagifyEl.style.borderWidth = '2px';
                }
            }
        }
    </script>
    {{-- Popup "login di luar jam kerja" (sekali tampil, di-pull dari session) --}}
    @php $__notifJK = session()->pull('notif_luar_jam_kerja'); @endphp
    @if ($__notifJK)
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (window.Swal) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Login di Luar Jam Kerja',
                        html: `
                            <div class="text-left text-sm">
                                <p class="mb-2">Anda masuk di luar jam kerja (<b>{{ $__notifJK['mulai'] }}–{{ $__notifJK['selesai'] }} WIB</b>).</p>
                                <p class="mb-2">Demi keamanan akun, sesi ini <b>ditutup otomatis setelah {{ $__notifJK['masa'] }} menit</b> — sistem juga menjalankan logout berkala tiap jam di luar jam kerja.</p>
                                <p>Sistem kembali normal pukul <b>{{ $__notifJK['selesai'] }} WIB</b>.</p>
                            </div>
                        `,
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#4F46E5',
                    });
                }
            });
        </script>
    @endif
    @livewireScripts
</body>

</html>