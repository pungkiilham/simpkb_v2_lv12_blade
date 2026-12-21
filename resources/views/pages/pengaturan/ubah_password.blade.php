@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-2xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
            {{-- Header --}}
            <div class="flex items-center mb-1">
                <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg mr-3">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Ubah Password</h1>
                    <p class="text-xs md:text-sm text-gray-500">Ganti password akun Anda sendiri. Hubungi admin bila lupa password.</p>
                </div>
            </div>

            @if (session('success'))
                <div class="mt-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg text-sm" role="alert">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm" role="alert">
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('ubahpassword.submit') }}" class="mt-5 space-y-4">
                @csrf
                <x-field.text label="Password Saat Ini" name="password_current" type="password" required
                    placeholder="Password yang sedang dipakai" autocomplete="current-password" />

                <x-field.text label="Password Baru" name="password" type="password" required
                    placeholder="Minimal 8 karakter" autocomplete="new-password"
                    help="Gunakan kombinasi huruf, angka, dan simbol agar akun tidak disalahgunakan." />

                <x-field.text label="Ulangi Password Baru" name="password_confirmation" type="password" required
                    placeholder="Ketik ulang password baru" autocomplete="new-password" />

                <div class="flex items-center justify-end gap-2 pt-2">
                    <a href="{{ route('dashboard') }}"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50">
                        Batal
                    </a>
                    <button type="submit"
                        class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-lg hover:from-indigo-600 hover:to-indigo-700 shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Simpan Password Baru
                    </button>
                </div>
            </form>

            <div class="mt-5 rounded-lg bg-gray-50 border border-gray-200 px-4 py-3 text-xs text-gray-500">
                <p class="font-semibold text-gray-600 mb-1">Catatan keamanan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    <li>Password minimal 8 karakter; jangan dipakai ulang dari akun lain.</li>
                    <li>Di luar jam kerja (17:00–06:00 WIB) sesi dibatasi 1 jam — login ulang bila password berganti di perangkat lain.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
