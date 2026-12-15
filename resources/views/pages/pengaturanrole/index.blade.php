@extends('layouts.admin')

@section('content')
    <div class="w-full max-w-none px-4 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="mb-4 md:mb-0">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Manajemen Role</h1>
                <p class="text-sm text-gray-600 mt-1">Kelola data role sistem</p>
            </div>
            <div class="flex flex-col sm:flex-row gap-2">
                @menuPrivilege(30, 'add')
                <a href="{{ route('pengaturanrole.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                    </svg>
                    Tambah Role
                </a>
                @endmenuPrivilege
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 lg:gap-6 mb-6">
            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-blue-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Total Role</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $totalRoles }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-green-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Role Aktif</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $activeRoles }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-purple-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Role Visible</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $visibleRoles }}</p>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-lg shadow p-3 lg:p-6">
                <div class="flex items-center">
                    <div class="p-2 rounded-full bg-gray-100 flex-shrink-0">
                        <svg class="w-5 h-5 lg:w-8 lg:h-8 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.878 9.878L3 3m6.878 6.878L12 12m-3.122-3.122L9 9m6 6l6 6"/>
                        </svg>
                    </div>
                    <div class="ml-2 lg:ml-4 min-w-0">
                        <p class="text-xs lg:text-sm text-gray-600 truncate">Role Hidden</p>
                        <p class="text-lg lg:text-2xl font-semibold text-gray-900">{{ $totalRoles - $visibleRoles }}</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-lg shadow mb-6">
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Filter Data</h3>
            </div>
            <div class="p-4">
                <form method="GET" action="{{ route('pengaturanrole.index') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Pencarian</label>
                        <input type="text" name="search" value="{{ request('search') }}" 
                               placeholder="Cari nama role..."
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Visibility</label>
                        <select name="visible" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Visibility</option>
                            <option value="1" {{ request('visible') == '1' ? 'selected' : '' }}>Visible</option>
                            <option value="0" {{ request('visible') == '0' ? 'selected' : '' }}>Hidden</option>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            <option value="">Semua Status</option>
                            <option value="1" {{ request('status') == '1' ? 'selected' : '' }}>Aktif</option>
                            <option value="0" {{ request('status') == '0' ? 'selected' : '' }}>Non-Aktif</option>
                        </select>
                    </div>
                    
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg transition-colors">
                            Filter
                        </button>
                        <a href="{{ route('pengaturanrole.index') }}" 
                           class="px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Data Table - Desktop -->
        <div class="bg-white rounded-lg shadow hidden md:block">
            <div class="px-4 py-3 border-b border-gray-200">
                <h3 class="text-lg font-medium text-gray-900">Daftar Role</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Role</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Visibility</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total User</th>
                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($roles as $index => $role)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    {{ $roles->firstItem() + $index }}
                                </td>
                                <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                    {{ $role->name }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    @if($role->visible)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Visible
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            Hidden
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    @if($role->active)
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            Non-Aktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900">
                                    {{ $role->users()->count() ?? 0 }} user
                                </td>
                                <td class="px-4 py-3 text-sm font-medium">
                                    <div class="flex items-center space-x-2">
                                        <a href="{{ route('pengaturanrole.show', $role) }}" 
                                           class="text-blue-600 hover:text-blue-900" title="Detail">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                        </a>
                                        @menuPrivilege(30, 'edit')
                                        <a href="{{ route('pengaturanrole.edit', $role) }}"
                                           class="text-yellow-600 hover:text-yellow-900" title="Edit">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                        @endmenuPrivilege
                                        <form method="POST" action="{{ route('pengaturanrole.toggle-status', $role) }}" class="inline toggle-status-form">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="role_id" value="{{ $role->id }}">
                                            <input type="hidden" name="current_status" value="{{ $role->active }}">
                                            <input type="hidden" name="rolename" value="{{ $role->name }}">
                                            <button type="button" 
                                                    class="{{ $role->active ? 'text-orange-600 hover:text-orange-900' : 'text-green-600 hover:text-green-900' }} toggle-status-btn" 
                                                    title="{{ $role->active ? 'Non-aktifkan' : 'Aktifkan' }}">
                                                @if($role->active)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                              d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636"/>
                                                    </svg>
                                                @else
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                @endif
                                            </button>
                                        </form>
                                        @menuPrivilege(30, 'delete')
                                        <form method="POST" action="{{ route('pengaturanrole.destroy', $role) }}" class="inline delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="role_id" value="{{ $role->id }}">
                                            <input type="hidden" name="rolename" value="{{ $role->name }}">
                                            <input type="hidden" name="users_count" value="{{ $role->users()->count() }}">
                                            <button type="button"
                                                    class="text-red-600 hover:text-red-900 delete-btn"
                                                    title="Hapus">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                        @endmenuPrivilege
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    Tidak ada data role
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Data Cards - Mobile -->
        <div class="md:hidden space-y-4">
            @forelse($roles as $index => $role)
                <div class="bg-white rounded-lg shadow p-4">
                    <div class="flex justify-between items-start mb-3">
                        <div>
                            <h3 class="font-medium text-gray-900">{{ $role->name }}</h3>
                            <p class="text-sm text-gray-600">{{ $role->users()->count() ?? 0 }} user terdaftar</p>
                        </div>
                        <div class="flex flex-col items-end space-y-1">
                            @if($role->active)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Aktif
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    Non-Aktif
                                </span>
                            @endif
                            @if($role->visible)
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    Visible
                                </span>
                            @else
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                    Hidden
                                </span>
                            @endif
                        </div>
                    </div>

                    <div class="flex justify-end space-x-2">
                        <a href="{{ route('pengaturanrole.show', $role) }}" 
                           class="text-blue-600 hover:text-blue-900 p-1" title="Detail">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </a>
                        @menuPrivilege(30, 'edit')
                        <a href="{{ route('pengaturanrole.edit', $role) }}"
                           class="text-yellow-600 hover:text-yellow-900 p-1" title="Edit">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                        </a>
                        @endmenuPrivilege
                        <form method="POST" action="{{ route('pengaturanrole.toggle-status', $role) }}" class="inline toggle-status-form">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="role_id" value="{{ $role->id }}">
                            <input type="hidden" name="current_status" value="{{ $role->active }}">
                            <input type="hidden" name="rolename" value="{{ $role->name }}">
                            <button type="button" 
                                    class="{{ $role->active ? 'text-orange-600 hover:text-orange-900' : 'text-green-600 hover:text-green-900' }} p-1 toggle-status-btn" 
                                    title="{{ $role->active ? 'Non-aktifkan' : 'Aktifkan' }}">
                                @if($role->active)
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728L5.636 5.636m12.728 12.728L18.364 5.636"/>
                                    </svg>
                                @else
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                              d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @endif
                            </button>
                        </form>
                        @menuPrivilege(30, 'delete')
                        <form method="POST" action="{{ route('pengaturanrole.destroy', $role) }}" class="inline delete-form">
                            @csrf
                            @method('DELETE')
                            <input type="hidden" name="role_id" value="{{ $role->id }}">
                            <input type="hidden" name="rolename" value="{{ $role->name }}">
                            <input type="hidden" name="users_count" value="{{ $role->users()->count() }}">
                            <button type="button"
                                    class="text-red-600 hover:text-red-900 p-1 delete-btn"
                                    title="Hapus">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                          d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </form>
                        @endmenuPrivilege
                    </div>
                </div>
            @empty
                <div class="bg-white rounded-lg shadow p-8 text-center text-gray-500">
                    Tidak ada data role
                </div>
            @endforelse
        </div>

        <!-- Pagination -->
        @if($roles->hasPages())
            <div class="mt-6">
                {{ $roles->links() }}
            </div>
        @endif
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <script>
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: '{{ session('success') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '{{ session('error') }}',
                timer: 3000,
                showConfirmButton: false
            });
        </script>
    @endif

    <!-- SweetAlert Delete Confirmation -->
    <script>
        // Delete confirmation
        document.addEventListener('DOMContentLoaded', function() {
            const deleteButtons = document.querySelectorAll('.delete-btn');
            
            deleteButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('.delete-form');
                    const rolename = form.querySelector('input[name="rolename"]').value;
                    const usersCount = parseInt(form.querySelector('input[name="users_count"]').value);
                    
                    // Check if role has users
                    if (usersCount > 0) {
                        Swal.fire({
                            title: 'Tidak Dapat Dihapus!',
                            html: `Role <strong>${rolename}</strong> masih digunakan oleh <strong>${usersCount}</strong> user.<br><small class="text-red-600">Hapus atau pindahkan user terlebih dahulu.</small>`,
                            icon: 'warning',
                            confirmButtonColor: '#3085d6',
                            confirmButtonText: 'OK'
                        });
                        return;
                    }
                    
                    Swal.fire({
                        title: 'Konfirmasi Hapus',
                        html: `Yakin ingin menghapus role <strong>${rolename}</strong>?<br><small class="text-red-600">Data yang sudah dihapus tidak dapat dikembalikan.</small>`,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Ya, Hapus!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });

            // Toggle status confirmation
            const toggleButtons = document.querySelectorAll('.toggle-status-btn');
            
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const form = this.closest('.toggle-status-form');
                    const rolename = form.querySelector('input[name="rolename"]').value;
                    const currentStatus = form.querySelector('input[name="current_status"]').value;
                    const action = currentStatus === '1' ? 'menonaktifkan' : 'mengaktifkan';
                    const statusText = currentStatus === '1' ? 'Non-aktif' : 'Aktif';
                    
                    Swal.fire({
                        title: 'Konfirmasi Status',
                        html: `Yakin ingin ${action} role <strong>${rolename}</strong>?<br><small>Status akan berubah menjadi: ${statusText}</small>`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#6b7280',
                        confirmButtonText: 'Ya, Ubah!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@endsection