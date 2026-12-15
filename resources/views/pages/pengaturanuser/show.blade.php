@extends('layouts.admin')

@section('content')
    <div class="w-full max-w-none px-4 py-6">
        <!-- Header -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Detail User</h1>
                <p class="text-sm text-gray-600 mt-1">Informasi lengkap user {{ $user->username }}</p>
            </div>
            <div class="flex space-x-2">
                @menuPrivilege(29, 'edit')
                <a href="{{ route('pengaturanuser.edit', $user) }}"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit User
                </a>
                @endmenuPrivilege
                <a href="{{ route('pengaturanuser.index') }}"
                    class="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 text-sm font-medium rounded-lg hover:bg-gray-50 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- User Info Card -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-medium text-gray-900">Informasi User</h3>
                    <div class="flex items-center space-x-2">
                        @if($user->active)
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Aktif
                            </span>
                        @else
                            <span
                                class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Non-Aktif
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Basic Info -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Informasi Dasar</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Username</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">{{ $user->username }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Nama Lengkap</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">{{ $user->nama_lengkap }}</p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">ID User</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">#{{ $user->id }}</p>
                            </div>
                        </div>
                    </div>

                    <!-- Role & Jabatan -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Role & Jabatan</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Role</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $user->role_name }}
                                    </span>
                                </p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Jabatan</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">{{ $user->jabatan_name }}</p>
                            </div>
                            @if($user->penguji_id)
                                <div>
                                    <label class="text-xs text-gray-500 uppercase tracking-wide">ID Penguji</label>
                                    <p class="text-sm font-medium text-gray-900 mt-1">{{ $user->penguji_id }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Timestamps -->
                    <div>
                        <h4 class="text-sm font-medium text-gray-900 mb-3">Riwayat Akun</h4>
                        <div class="space-y-3">
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Dibuat</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">
                                    {{ $user->created_at->format('d/m/Y H:i:s') }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $user->created_at->diffForHumans() }}
                                </p>
                            </div>
                            <div>
                                <label class="text-xs text-gray-500 uppercase tracking-wide">Terakhir Diperbarui</label>
                                <p class="text-sm font-medium text-gray-900 mt-1">
                                    {{ $user->updated_at->format('d/m/Y H:i:s') }}
                                </p>
                                <p class="text-xs text-gray-500">
                                    {{ $user->updated_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Card -->
        <div class="bg-white rounded-lg shadow">
            <div class="px-6 py-4 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Aksi</h3>
            </div>

            <div class="p-6">
                <div class="flex flex-wrap gap-3">
                    <!-- Edit Button -->
                    @menuPrivilege(29, 'edit')
                    <a href="{{ route('pengaturanuser.edit', $user) }}"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Edit User
                    </a>
                    @endmenuPrivilege

                    <!-- Toggle Status Button -->
                    @if($user->id !== auth()->id())
                        <form method="POST" action="{{ route('pengaturanuser.toggle-status', $user) }}" class="inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-{{ $user->active ? 'orange' : 'green' }}-600 text-{{ $user->active ? 'orange' : 'green' }}-600 hover:bg-{{ $user->active ? 'orange' : 'green' }}-50 text-sm font-medium rounded-lg transition-colors"
                                onclick="return confirm('Yakin ingin {{ $user->active ? 'menonaktifkan' : 'mengaktifkan' }} user ini?')">
                                @if($user->active)
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636" />
                                    </svg>
                                    Non-aktifkan User
                                @else
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Aktifkan User
                                @endif
                            </button>
                        </form>

                        <!-- Delete Button -->
                        @menuPrivilege(29, 'delete')
                        <form method="POST" action="{{ route('pengaturanuser.destroy', $user) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                class="inline-flex items-center px-4 py-2 border border-red-600 text-red-600 hover:bg-red-50 text-sm font-medium rounded-lg transition-colors"
                                onclick="return confirm('Yakin ingin menghapus user ini? Data yang sudah dihapus tidak dapat dikembalikan.')">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Hapus User
                            </button>
                        </form>
                        @endmenuPrivilege
                    @else
                        <div
                            class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-500 text-sm font-medium rounded-lg">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Tidak dapat mengubah akun sendiri
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection