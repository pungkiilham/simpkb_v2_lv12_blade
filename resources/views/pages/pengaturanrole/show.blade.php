@extends('layouts.admin')

@section('content')
    <div class="w-full max-w-none px-4 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="mb-4 md:mb-0">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Detail Role: {{ $pengaturanrole->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">Informasi lengkap role sistem</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                @menuPrivilege(30, 'edit')
                <a href="{{ route('pengaturanrole.edit', $pengaturanrole) }}"
                   class="inline-flex items-center px-4 py-2 bg-yellow-600 hover:bg-yellow-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    Edit Role
                </a>
                @endmenuPrivilege
                <a href="{{ route('pengaturanrole.index') }}" 
                   class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        <!-- Role Information Cards -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Dasar</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500">ID Role</label>
                        <p class="text-sm text-gray-900">{{ $pengaturanrole->id }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Nama Role</label>
                        <p class="text-lg font-semibold text-gray-900">{{ $pengaturanrole->name }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Dibuat</label>
                        <p class="text-sm text-gray-900">{{ $pengaturanrole->created_at->format('d M Y, H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500">Terakhir Update</label>
                        <p class="text-sm text-gray-900">{{ $pengaturanrole->updated_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
            </div>

            <!-- Status -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Status & Visibility</h3>
                <div class="space-y-3">
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Status</label>
                        @if($pengaturanrole->active)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-green-100 text-green-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Aktif
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-red-100 text-red-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                Non-Aktif
                            </span>
                        @endif
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-500 mb-1">Visibility</label>
                        @if($pengaturanrole->visible)
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-blue-100 text-blue-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Visible
                            </span>
                        @else
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-gray-100 text-gray-800">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L12 12m-3.122-3.122L9 9m6 6l6 6"/>
                                </svg>
                                Hidden
                            </span>
                        @endif
                        <p class="text-xs text-gray-500 mt-1">
                            {{ $pengaturanrole->visible ? 'Role akan tampil di pilihan saat menambah user' : 'Role tersembunyi dari pilihan user' }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- User Count -->
            <div class="bg-white rounded-lg shadow p-6">
                <h3 class="text-lg font-medium text-gray-900 mb-4">Penggunaan</h3>
                <div class="text-center">
                    <div class="text-3xl font-bold text-blue-600 mb-2">{{ $pengaturanrole->users->count() }}</div>
                    <p class="text-sm text-gray-500">User menggunakan role ini</p>
                </div>
                @if($pengaturanrole->users->count() > 0)
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs text-gray-500 text-center">
                            Role ini tidak dapat dihapus karena masih digunakan
                        </p>
                    </div>
                @else
                    <div class="mt-4 pt-4 border-t border-gray-200">
                        <p class="text-xs text-green-600 text-center">
                            Role ini dapat dihapus
                        </p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Users List -->
        @if($pengaturanrole->users->count() > 0)
            <div class="bg-white rounded-lg shadow mb-6">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">User dengan Role Ini ({{ $pengaturanrole->users->count() }})</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Username</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Lengkap</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($pengaturanrole->users as $index => $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $index + 1 }}</td>
                                    <td class="px-4 py-3 text-sm font-medium text-gray-900">{{ $user->username }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">{{ $user->nama_lengkap ?? $user->name }}</td>
                                    <td class="px-4 py-3 text-sm text-gray-900">
                                        @if($user->active)
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                                Aktif
                                            </span>
                                        @else
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                Non-Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-sm font-medium">
                                        <a href="{{ route('pengaturanuser.show', $user) }}" 
                                           class="text-blue-600 hover:text-blue-900" 
                                           title="Lihat Detail User">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Privileges -->
        @if($pengaturanrole->privileges)
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Hak Akses (Privileges)</h3>
                    <p class="text-sm text-gray-600">Daftar hak akses yang dimiliki role ini</p>
                </div>
                <div class="p-4">
                    <div class="space-y-4">
                        @foreach($menus as $menu)
                            @if(isset($pengaturanrole->privileges[$menu->id]))
                                @php
                                    $menuPrivileges = $pengaturanrole->privileges[$menu->id];
                                    $hasAnyPrivilege = array_filter($menuPrivileges, function($value) { return $value; });
                                @endphp
                                
                                @if($hasAnyPrivilege)
                                    <div class="bg-gray-50 rounded-lg border border-gray-200 p-4">
                                        <div class="flex items-center mb-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center mr-3">
                                                <span class="text-blue-600 font-semibold text-sm">{{ $menu->seq_no }}</span>
                                            </div>
                                            <h4 class="font-medium text-gray-900">{{ $menu->name }}</h4>
                                        </div>
                                        
                                        <div class="grid grid-cols-2 md:grid-cols-5 gap-2">
                                            @foreach($privilegeTypes as $key => $label)
                                                @if(isset($menuPrivileges[$key]) && $menuPrivileges[$key])
                                                    <div class="flex items-center">
                                                        <svg class="w-4 h-4 text-green-600 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        <span class="text-sm text-gray-700">{{ $label }}</span>
                                                    </div>
                                                @else
                                                    <div class="flex items-center opacity-50">
                                                        <svg class="w-4 h-4 text-gray-400 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        </svg>
                                                        <span class="text-sm text-gray-500">{{ $label }}</span>
                                                    </div>
                                                @endif
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            @endif
                        @endforeach
                    </div>
                    
                    <!-- Raw JSON for reference (collapsible) -->
                    <div class="mt-6 border-t border-gray-200 pt-4">
                        <button type="button" onclick="toggleRawJson()" class="text-sm text-gray-500 hover:text-gray-700 focus:outline-none">
                            <span id="toggle-text">Tampilkan Raw JSON</span>
                            <svg id="toggle-icon" class="w-4 h-4 inline ml-1 transform transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div id="raw-json" class="hidden mt-2 bg-gray-50 rounded-lg p-4">
                            <pre class="text-sm text-gray-700 whitespace-pre-wrap">{{ json_encode($pengaturanrole->privileges, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-white rounded-lg shadow">
                <div class="px-4 py-3 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Hak Akses (Privileges)</h3>
                    <p class="text-sm text-gray-600">Daftar hak akses yang dimiliki role ini</p>
                </div>
                <div class="p-8 text-center">
                    <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    <p class="text-gray-500 text-sm">Belum ada privileges yang dikonfigurasi untuk role ini</p>
                    @menuPrivilege(30, 'edit')
                    <a href="{{ route('pengaturanrole.edit', $pengaturanrole) }}"
                       class="inline-flex items-center mt-2 text-blue-600 hover:text-blue-700 text-sm">
                        Tambah Privileges
                        <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                    </a>
                    @endmenuPrivilege
                </div>
            </div>
        @endif
    </div>

    <!-- JavaScript for toggle -->
    <script>
        function toggleRawJson() {
            const element = document.getElementById('raw-json');
            const icon = document.getElementById('toggle-icon');
            const text = document.getElementById('toggle-text');
            
            if (element.classList.contains('hidden')) {
                element.classList.remove('hidden');
                icon.style.transform = 'rotate(180deg)';
                text.textContent = 'Sembunyikan Raw JSON';
            } else {
                element.classList.add('hidden');
                icon.style.transform = 'rotate(0deg)';
                text.textContent = 'Tampilkan Raw JSON';
            }
        }
    </script>
@endsection