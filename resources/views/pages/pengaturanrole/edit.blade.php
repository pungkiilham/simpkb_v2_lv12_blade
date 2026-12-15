@extends('layouts.admin')

@section('content')
    <div class="w-full max-w-none px-4 py-6">
        <!-- Header -->
        <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-6">
            <div class="mb-4 md:mb-0">
                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">Edit Role: {{ $pengaturanrole->name }}</h1>
                <p class="text-sm text-gray-600 mt-1">Update informasi role</p>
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
                <p class="text-sm text-gray-600">Update form di bawah untuk mengubah informasi role</p>
            </div>

            <form action="{{ route('pengaturanrole.update', $pengaturanrole) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <!-- Basic Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Role Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Role <span class="text-red-500">*</span>
                        </label>
                        <input type="text" name="name" id="name" value="{{ old('name', $pengaturanrole->name) }}"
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
                            <option value="1" {{ old('active', $pengaturanrole->active) == '1' ? 'selected' : '' }}>Aktif
                            </option>
                            <option value="0" {{ old('active', $pengaturanrole->active) == '0' ? 'selected' : '' }}>Non-Aktif
                            </option>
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
                        <option value="1" {{ old('visible', $pengaturanrole->visible) == '1' ? 'selected' : '' }}>Visible
                            (Tampil di pilihan)</option>
                        <option value="0" {{ old('visible', $pengaturanrole->visible) == '0' ? 'selected' : '' }}>Hidden
                            (Tersembunyi)</option>
                    </select>
                    <p class="mt-1 text-sm text-gray-500">Role yang visible akan tampil dalam pilihan saat menambah user</p>
                    @error('visible')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Menu Access -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">
                        Hak Akses Menu
                    </label>
                    <div class="bg-gray-50 rounded-lg p-4">
                        <div class="flex items-center justify-between mb-4">
                            <p class="text-sm text-gray-600">Pilih menu yang dapat diakses oleh role ini:</p>
                            <button type="button" onclick="toggleAllMenus(this)" 
                                class="text-sm px-3 py-1 bg-blue-100 hover:bg-blue-200 text-blue-700 rounded-lg transition-colors">
                                Select All
                            </button>
                        </div>

                        @if($menus->count() > 0)
                            <div class="space-y-3">
                                @foreach($menus as $parentMenu)
                                    @php
                                        $parentChecked = false;
                                        if (old('menus')) {
                                            $parentChecked = in_array($parentMenu->id, old('menus', []));
                                        } else {
                                            $parentChecked = $pengaturanrole->menus->contains('id', $parentMenu->id);
                                        }
                                    @endphp
                                    
                                    <div class="bg-white border border-gray-200 rounded-lg overflow-hidden">
                                        <!-- Parent Menu -->
                                        <label class="flex items-center p-4 bg-gradient-to-r from-blue-50 to-white hover:from-blue-100 cursor-pointer transition-colors border-b border-gray-100">
                                            <input type="checkbox" 
                                                name="menus[]" 
                                                value="{{ $parentMenu->id }}"
                                                {{ $parentChecked ? 'checked' : '' }}
                                                class="parent-menu w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2"
                                                data-parent-id="{{ $parentMenu->id }}"
                                                onchange="handleParentChange(this)">
                                            <div class="ml-3 flex-1">
                                                <div class="flex items-center">
                                                    @if($parentMenu->icon)
                                                        <i class="{{ $parentMenu->icon }} text-blue-600 mr-2"></i>
                                                    @endif
                                                    <span class="text-base font-semibold text-gray-900">{{ $parentMenu->name }}</span>
                                                    @if($parentMenu->children->count() > 0)
                                                        <span class="ml-2 px-2 py-0.5 bg-blue-100 text-blue-700 text-xs font-medium rounded-full">{{ $parentMenu->children->count() }} item</span>
                                                    @endif
                                                </div>
                                            </div>
                                        </label>
                                        @php
                                            $parentPrivileges = $pengaturanrole->privileges[$parentMenu->id] ?? [];
                                        @endphp
                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 px-4 py-2 border-b border-gray-100 bg-white text-xs">
                                            <span class="font-medium text-gray-500">Aksi:</span>
                                            <input type="hidden" class="privilege-view-value" data-menu-id="{{ $parentMenu->id }}" name="privileges[{{ $parentMenu->id }}][view]" value="{{ $parentChecked ? '1' : '0' }}">
                                            <label class="flex items-center gap-1 text-gray-700"><input type="checkbox" class="privilege-view-display" data-menu-id="{{ $parentMenu->id }}" {{ $parentChecked ? 'checked' : '' }} disabled> Lihat</label>
                                            @foreach ($privilegeTypes as $key => $label)
                                                @continue($key === 'view')
                                                <label class="flex items-center gap-1 text-gray-700"><input type="checkbox" name="privileges[{{ $parentMenu->id }}][{{ $key }}]" value="1" {{ old("privileges.{$parentMenu->id}.{$key}", !empty($parentPrivileges[$key])) ? 'checked' : '' }}> {{ $label }}</label>
                                            @endforeach
                                        </div>

                                        <!-- Children Menus -->
                                        @if($parentMenu->children->count() > 0)
                                            <div class="p-2 bg-gray-50">
                                                <div class="space-y-1">
                                                    @foreach($parentMenu->children as $childMenu)
                                                        @php
                                                            $childChecked = false;
                                                            if (old('menus')) {
                                                                $childChecked = in_array($childMenu->id, old('menus', []));
                                                            } else {
                                                                $childChecked = $pengaturanrole->menus->contains('id', $childMenu->id);
                                                            }
                                                        @endphp
                                                        <label class="flex items-center p-3 ml-6 bg-white border border-gray-100 rounded hover:bg-blue-50 hover:border-blue-200 cursor-pointer transition-colors">
                                                            <input type="checkbox" 
                                                                name="menus[]" 
                                                                value="{{ $childMenu->id }}"
                                                                {{ $childChecked ? 'checked' : '' }}
                                                                class="child-menu w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2"
                                                                data-parent-id="{{ $parentMenu->id }}"
                                                                onchange="handleChildChange(this)">
                                                            <div class="ml-3 flex-1">
                                                                <div class="flex items-center">
                                                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                                                    </svg>
                                                                    <span class="text-sm font-medium text-gray-700">{{ $childMenu->name }}</span>
                                                                </div>
                                                            </div>
                                                        </label>
                                                        @php
                                                            $childPrivileges = $pengaturanrole->privileges[$childMenu->id] ?? [];
                                                        @endphp
                                                        <div class="flex flex-wrap items-center gap-x-4 gap-y-2 py-2 pl-16 pr-3 text-xs text-gray-700">
                                                            <span class="font-medium text-gray-500">Aksi:</span>
                                                            <input type="hidden" class="privilege-view-value" data-menu-id="{{ $childMenu->id }}" name="privileges[{{ $childMenu->id }}][view]" value="{{ $childChecked ? '1' : '0' }}">
                                                            <label class="flex items-center gap-1"><input type="checkbox" class="privilege-view-display" data-menu-id="{{ $childMenu->id }}" {{ $childChecked ? 'checked' : '' }} disabled> Lihat</label>
                                                            @foreach ($privilegeTypes as $key => $label)
                                                                @continue($key === 'view')
                                                                <label class="flex items-center gap-1"><input type="checkbox" name="privileges[{{ $childMenu->id }}][{{ $key }}]" value="1" {{ old("privileges.{$childMenu->id}.{$key}", !empty($childPrivileges[$key])) ? 'checked' : '' }}> {{ $label }}</label>
                                                            @endforeach
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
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
                    @error('menus')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Role Usage Information -->
                @if($pengaturanrole->users()->count() > 0)
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                        <div class="flex items-start">
                            <svg class="w-5 h-5 text-blue-600 mt-0.5 mr-3 flex-shrink-0" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div>
                                <h4 class="text-sm font-medium text-blue-800">Informasi Penggunaan</h4>
                                <p class="text-sm text-blue-700 mt-1">Role ini digunakan oleh
                                    <strong>{{ $pengaturanrole->users()->count() }}</strong> user. Perubahan status atau
                                    privileges akan mempengaruhi akses mereka.
                                </p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Submit Buttons -->
                <div class="flex flex-col sm:flex-row gap-3 pt-4 border-t border-gray-200">
                    <button type="submit"
                        class="flex-1 sm:flex-none inline-flex justify-center items-center px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update Role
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

    <script>
        function toggleAllMenus(button) {
            const checkboxes = document.querySelectorAll('input[name="menus[]"]');
            const allChecked = Array.from(checkboxes).every(cb => cb.checked);
            
            checkboxes.forEach(checkbox => {
                checkbox.checked = !allChecked;
                syncViewPrivilege(checkbox);
            });
            
            button.textContent = allChecked ? 'Select All' : 'Deselect All';
        }

        // Handle ketika child di-check/uncheck
        function handleChildChange(childCheckbox) {
            const parentId = childCheckbox.dataset.parentId;
            
            // Jika child di-check, auto-check parent
            if (childCheckbox.checked) {
                const parentCheckbox = document.querySelector(`.parent-menu[data-parent-id="${parentId}"]`);
                if (parentCheckbox) {
                    parentCheckbox.checked = true;
                    syncViewPrivilege(parentCheckbox);
                }
            }
            syncViewPrivilege(childCheckbox);
        }

        // Handle ketika parent di-uncheck
        function handleParentChange(parentCheckbox) {
            const parentId = parentCheckbox.dataset.parentId;
            
            // Jika parent di-uncheck, uncheck semua children
            if (!parentCheckbox.checked) {
                const childCheckboxes = document.querySelectorAll(`.child-menu[data-parent-id="${parentId}"]`);
                childCheckboxes.forEach(child => {
                    child.checked = false;
                    syncViewPrivilege(child);
                });
            }
            syncViewPrivilege(parentCheckbox);
        }

        // Hak "Lihat" selalu mengikuti checkbox akses menu agar role_menu dan
        // privileges tidak lagi menyimpan status yang saling bertentangan.
        function syncViewPrivilege(menuCheckbox) {
            const menuId = menuCheckbox.value;
            const hiddenInput = document.querySelector(`.privilege-view-value[data-menu-id="${menuId}"]`);
            const displayCheckbox = document.querySelector(`.privilege-view-display[data-menu-id="${menuId}"]`);
            if (hiddenInput) hiddenInput.value = menuCheckbox.checked ? '1' : '0';
            if (displayCheckbox) displayCheckbox.checked = menuCheckbox.checked;
        }
    </script>
@endsection
