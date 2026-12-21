@include('layouts.head')


<body class="bg-gradient-to-br from-[#1a237e] to-[#283593]">
    <div class="min-h-screen flex items-center justify-center relative">

        <div class="max-w-md w-full bg-white rounded-lg shadow-2xl p-8 m-4">
            <div class="text-center mb-8">
                <img src="{{ asset('assets/logodishub.png') }}" alt="Logo" class="mx-auto h-16 w-auto mb-4">
                <h2 class="text-3xl font-bold text-[#1a237e]">SIM PKB</h2>
                <p class="mt-2 text-gray-600">Sistem Informasi Manajemen PKB</p>
            </div>

            {{-- Banner di luar jam kerja + pesan sesi ditutup otomatis (promo 22 Des 2026) --}}
            @php
                $__jk = config('jamkerja');
                $__menit = now()->hour * 60 + now()->minute;
                $__toMin = fn ($s) => ((int) substr($s, 0, 2)) * 60 + ((int) substr($s, 3, 2));
                $__luarJam = !empty($__jk['aktif'])
                    && ($__menit >= $__toMin($__jk['logout_mulai']) || $__menit < $__toMin($__jk['logout_selesai']));
            @endphp
            @if (session('warning'))
                <div class="mb-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs px-3 py-2 text-center">
                    {{ session('warning') }}
                </div>
            @endif
            @if ($__luarJam)
                <div class="mb-4 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-xs px-3 py-2 text-center">
                    Saat ini di luar jam kerja ({{ $__jk['logout_mulai'] }}–{{ $__jk['logout_selesai'] }} WIB) —
                    sesi login dibatasi {{ $__jk['masa_sesi'] }} menit dan logout otomatis tiap jam.
                    Sistem normal kembali pukul {{ $__jk['logout_selesai'] }} WIB.
                </div>
            @endif

            <form id="loginForm" class="space-y-6" onsubmit="return false;">
                @csrf
                <div>
                    <label for="username" class="block text-sm font-medium text-gray-700">Username</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan Username"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#1a237e] focus:border-[#1a237e]">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan Password"
                        class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-[#1a237e] focus:border-[#1a237e]">
                </div>

                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input type="checkbox" id="remember" name="remember"
                            class="h-4 w-4 text-[#1a237e] border-gray-300 rounded focus:ring-[#1a237e]">
                        <label for="remember" class="ml-2 block text-sm text-gray-900">
                            Ingat saya
                        </label>
                    </div>
                </div>

                <div>
                    <button type="submit" id="loginBtn"
                        class="w-full flex justify-center py-2 px-4 mb-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-[#1a237e] hover:bg-[#283593] focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1a237e]">
                        Masuk
                    </button>
                    <a href="/"
                        class="w-full flex justify-center py-2 px-4 border border-[#1a237e] rounded-md shadow-sm text-sm font-medium text-[#1a237e] bg-white hover:bg-gray-50 hover:text-[#283593] transition-colors duration-200 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#1a237e]">
                        <svg class="h-5 w-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Kembali ke Beranda
                    </a>
                </div>
            </form>

            <div class="mt-6 text-center">
                <p class="text-sm text-gray-600">
                    Copyright ©{{ date('Y') }} EstroHutama
                </p>
            </div>
        </div>
    </div>
    <script>
        // Add any JavaScript functionality if needed
    </script>
</body>

</html>

<!-- SweetAlert2 CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    (function () {
        const form = document.getElementById('loginForm');
        const btn = document.getElementById('loginBtn');

        function serializeForm() {
            const data = new FormData(form);
            const obj = {};
            data.forEach((value, key) => (obj[key] = value));
            return obj;
        }

        async function handleLogin() {
            const payload = serializeForm();

            // Basic client-side validation
            if (!payload.username || !payload.password) {
                Swal.fire({
                    icon: 'error',
                    title: 'Input tidak lengkap',
                    text: 'Username dan password harus diisi.'
                });
                return;
            }

            btn.disabled = true;
            const originalText = btn.innerHTML;
            btn.innerHTML = 'Memproses...';

            try {
                // Read CSRF token from the hidden input generated by @csrf
                const tokenInput = form.querySelector('input[name="_token"]');
                const csrfToken = '{{  csrf_token()  }}'

                const response = await fetch("{{ route('login') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify(payload)
                });

                const data = await response.json();

                if (!response.ok || data.error) {
                    const message = data.message || 'Terjadi kesalahan saat login.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Login Gagal',
                        text: message
                    });
                    return;
                }

                // Success: redirect to dashboard
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: data.message || 'Login berhasil',
                    showConfirmButton: false,
                    timer: 900
                });

                setTimeout(() => {
                    window.location.href = "{{ route('dashboard') }}";
                }, 900);

            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error',
                    text: err.message || 'Tidak dapat terhubung ke server.'
                });
            } finally {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }

        // Bind submit
        form.addEventListener('submit', handleLogin);
        // Also bind button click for accessibility
        btn.addEventListener('click', handleLogin);
    })();
</script>