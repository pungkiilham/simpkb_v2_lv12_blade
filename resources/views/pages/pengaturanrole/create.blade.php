@extends('layouts.admin')

@section('content')
    <div class="w-full max-w-none px-4 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="mb-4 md:mb-0">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Tambah Role Baru</h1>
                <p class="text-sm text-gray-600 mt-1">Buat role baru untuk sistem</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                <a href="{{ route('pengaturanrole.index') }}"
                    class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Informasi Role</h3>
                <p class="text-sm text-gray-600">Isi form di bawah untuk menambah role baru</p>
            </div>

            <form action="{{ route('pengaturanrole.store') }}" method="POST" class="p-6 space-y-6">
                @csrf

                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Role Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Role <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                            placeholder="Contoh: admin, penguji, verifikator"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('name') border-red-500 @enderror">
                        @error('name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status -->
                    <div>
                        <label for="active" class="block text-sm font-medium text-gray-700 mb-2">
                            Status <span class="text-red-500">*</span>
                        </label>
                        <select name="active" id="active"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('active') border-red-500 @enderror">
                            <option value="1" {{ old('active', '1') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ old('active') == '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                        @error('active')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Visibility -->
                <div>
                    <label for="visible" class="block text-sm font-medium text-gray-700 mb-2">
                        Visibility <span class="text-red-500">*</span>
                    </label>
                    <select name="visible" id="visible"
                        class="w-full md:w-1/2 px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('visible') border-red-500 @enderror">
                        <option value="1" {{ old('visible', '1') == '1' ? 'selected' : '' }}>Visible (Tampil di pilihan)
                        </option>
                        <option value="0" {{ old('visible') == '0' ? 'selected' : '' }}>Hidden (Tersembunyi)</option>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">Role yang visible akan tampil dalam pilihan saat menambah user</p>
                    @error('visible')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Privileges -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Hak Akses (Privileges)
                    </label>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <p class="text-sm text-gray-600 mb-4">Pilih hak akses yang diberikan untuk role ini pada setiap
                            menu:</p>

                        @if($menus->count() > 0)
                            <div class="space-y-4">
                                @foreach($menus as $menu)
                                    <div class="bg-white rounded-lg border border-gray-200 p-4">
                                        <div class="flex items-center mb-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <span class="text-blue-600 font-semibold text-sm">{{ $menu->seq_no }}</span>
                                            </div>
                                            <h4 class="font-medium text-gray-900">{{ $menu->name }}</h4>
                                        </div>

                                        <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                                            @foreach($privilegeTypes as $key => $label)
                                                <label class="flex items-center">
                                                    <input type="checkbox" name="privileges[{{ $menu->id }}][{{ $key }}]" value="true"
                                                        {{ old("privileges.{$menu->id}.{$key}") ? 'checked' : '' }}
                                                        class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                                    <span class="ml-2 text-sm text-gray-700">{{ $label }}</span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                                <p class="text-gray-500">Tidak ada menu yang tersedia</p>
                            </div>
                        @endif
                    </div>
                    @error('privileges')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                    <button type="submit"
                        class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Simpan Role
                    </button>

                    <button type="reset"
                        class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        Reset Form
                    </button>

                    <a href="{{ route('pengaturanrole.index') }}"
                        class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Form Validation Messages -->
    @if($errors->any())
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Validasi Gagal!',
                html: '<ul class="text-left">' +
                    @foreach($errors->all() as $error)
                        '<li>• {{ $error }}</li>' +
                    @endforeach
                    '</ul>',
                confirmButtonColor: '#d33'
            });
        </script>
    @endif
@endsection