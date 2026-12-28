@extends('layouts.admin')

@section('content')
        <div class="p-4 sm:p-6 space-y-6 max-w-7xl mx-auto">
            <!-- Header Section -->
            <div
                class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 bg-white rounded-2xl shadow-sm border border-gray-100 p-5">
                <div class="flex items-center gap-4">
                    <div class="p-3 bg-gradient-to-br from-indigo-600 to-blue-500 rounded-xl shadow-md shadow-blue-100">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                            stroke="currentColor" class="w-6 h-6 text-white">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M4.5 12a7.5 7.5 0 0 0 15 0m-15 0a7.5 7.5 0 1 1 15 0m-15 0H3m16.5 0H21m-1.5 0H12m-8.457 3.077 1.41-.513m14.095-5.13 1.41-.513M5.106 17.785l1.15-.964m11.49-9.642 1.149-.964M7.501 19.795l.75-1.3m7.5-12.99.75-1.3m-6.063 16.658.26-1.477m2.605-14.772.26-1.477m-1.524 17.116h0" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900 leading-tight">Vendor Settings</h1>
                        <p class="text-sm text-gray-500">Manage API integrations and manual database synchronization</p>
                    </div>
                </div>
                <div class="flex gap-2">
                    <button type="button" onclick="refreshConnectionStatus()"
                        class="px-4 py-2 text-sm font-semibold text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-all">
                        <span class="flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-4 h-4">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                            <span>Refresh Status</span>
                        </span>
                    </button>
                </div>
            </div>

            <form id="vendorSettingsForm">
                @csrf
                <!-- MAIN CONFIGURATION GRID -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    <!-- API Via No. Rangka -->
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-200 flex flex-col">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <h2 class="font-bold text-gray-800">API No. Rangka</h2>
                                <span id="rangka-status-badge"
                                    class="px-2 py-0.5 text-[10px] font-bold {{ $settings->rangka_is_connected ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }} rounded-full uppercase tracking-wider">
                                    {{ $settings->rangka_is_connected ? 'Connected' : 'Not Connected' }}
                                </span>
                            </div>
                            <button type="button" onclick="saveVendorSettings('rangka')"
                                class="text-sm font-bold text-blue-600 hover:text-blue-700">Simpan</button>
                        </div>
                        <div class="p-6 space-y-4 flex-1">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Base URL</label>
                                <input type="url" name="rangka_base_url"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                    value="{{ old('rangka_base_url', $settings->rangka_base_url) }}"
                                    placeholder="https://api.example.com/vin">
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Username</label>
                                    <input type="text" name="rangka_username"
                                        class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                        value="{{ old('rangka_username', $settings->rangka_username) }}">
                                </div>
                                <div>
                                    <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Password</label>
                                    <input type="password" name="rangka_password"
                                        class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                        placeholder="{{ $settings->rangka_password ? '••••••••' : 'Masukkan password' }}">
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- API Via No. SRUT -->
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-200 flex flex-col">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <h2 class="font-bold text-gray-800">API No. SRUT</h2>
                                <span id="srut-status-badge"
                                    class="px-2 py-0.5 text-[10px] font-bold {{ $settings->srut_is_connected ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }} rounded-full uppercase tracking-wider">
                                    {{ $settings->srut_is_connected ? 'Connected' : 'Not Connected' }}
                                </span>
                            </div>
                            <button type="button" onclick="saveVendorSettings('srut')"
                                class="text-sm font-bold text-blue-600 hover:text-blue-700">Simpan</button>
                        </div>
                        <div class="p-6 space-y-4 flex-1">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Base URL</label>
                                <input type="url" name="srut_base_url"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                    value="{{ old('srut_base_url', $settings->srut_base_url) }}"
                                    placeholder="https://api.example.com/srut">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">API Token</label>
                                <input type="text" name="srut_api_token"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                    value="{{ old('srut_api_token', $settings->srut_api_token) }}"
                                    placeholder="Bearer eyJhbGciOiJIUzI1NiI...">
                            </div>
                        </div>
                    </section>

                    <!-- Sync DB Lokal x Kementrian -->
                    <section class="bg-white rounded-2xl shadow-sm border border-gray-200 lg:col-span-2">
                        <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                            <div class="flex items-center gap-2">
                                <h2 class="font-bold text-gray-800">Sync Master Data Settings</h2>
                                <span
                                    class="px-2 py-0.5 text-[10px] font-bold bg-blue-100 text-blue-700 rounded-full uppercase tracking-wider">Internal
                                    Service</span>
                            </div>
                            <button type="button" onclick="saveVendorSettings('sync')"
                                class="text-sm font-bold text-blue-600 hover:text-blue-700">Simpan</button>
                        </div>
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Internal Endpoint</label>
                                <input type="url" name="sync_internal_endpoint"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                    value="{{ old('sync_internal_endpoint', $settings->sync_internal_endpoint) }}"
                                    placeholder="https://internal.sync.endpoint">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Secret Key</label>
                                <input type="password" name="sync_secret_key"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"
                                    placeholder="{{ $settings->sync_secret_key ? '••••••••' : 'Masukkan secret key' }}">
                            </div>
                        </div>
                    </section>
                </div>
            </form>

            <!-- MANUAL SYNC DASHBOARD (10 Table Triggers) -->
            <section class="bg-white rounded-2xl shadow-lg border border-indigo-100 overflow-hidden">
                <div class="bg-indigo-50 px-6 py-4 border-b border-indigo-100">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="font-bold text-indigo-900">Manual Synchronization Dashboard</h2>
                            <p class="text-xs text-indigo-600">Trigger manual data updates for specific tables from Ministry
                                Servers</p>
                        </div>
                        <div class="text-right">
                            <span class="text-[10px] font-bold text-indigo-400 block uppercase">Last Global Sync</span>
                            <span id="last-global-sync" class="text-xs font-semibold text-indigo-900">
                                @if($settings->last_global_sync_at)
                                    {{ $settings->last_global_sync_at->format('Y-m-d H:i') }}
                                @else
                                    <span class="text-gray-400 italic">Never synced</span>
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="p-6 grid grid-cols-2 md:grid-cols-5 gap-4">
                    <!-- Brand Sync Button (Functional) -->
                    <button type="button" onclick="syncBrandData()"
                        data-table="brand"
                        class="sync-btn group relative flex flex-col items-center justify-center p-4 bg-white border border-gray-100 rounded-xl hover:border-blue-500 hover:shadow-md transition-all">
                        <div class="mb-2 p-2 bg-gray-50 rounded-lg group-hover:bg-blue-50 transition-colors">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor" class="w-5 h-5 text-gray-400 group-hover:text-blue-600">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                            </svg>
                        </div>
                        <span class="text-xs font-bold text-gray-700 mb-1">Brand</span>
                        <span class="text-[9px] text-gray-400 uppercase tracking-tighter">Sync Table</span>

                        <!-- Last Sync Time -->
                        <div class="mt-2 text-center w-full px-2" data-last-sync="brand">
                            @if(isset($lastSyncs['brand']))
                                @php
        $syncTime = \Carbon\Carbon::parse($lastSyncs['brand']['synced_at']);
        $now = \Carbon\Carbon::now();
        $diffInHours = $syncTime->diffInHours($now);
        $diffInDays = $syncTime->diffInDays($now);

        // Color logic: green (< 24h), orange (1-30 days), red (> 30 days)
        if ($diffInHours < 24) {
            $dotColor = 'bg-green-500';
            $textColor = 'text-green-600';
        } elseif ($diffInDays <= 30) {
            $dotColor = 'bg-orange-500';
            $textColor = 'text-orange-600';
        } else {
            $dotColor = 'bg-red-500';
            $textColor = 'text-red-600';
        }
                                @endphp
                                <div class="flex items-center justify-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                    <span class="text-[8px] {{ $textColor }} font-medium" title="{{ $lastSyncs['brand']['synced_at'] }}">
                                        {{ $lastSyncs['brand']['synced_at_human'] }}
                                    </span>
                                </div>
                            @else
                                <div class="flex items-center justify-center gap-1">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    <span class="text-[8px] text-red-600 font-medium italic">Never synced</span>
                                </div>
                            @endif
                        </div>

                        <!-- Loading Indicator -->
                        <div id="brand-sync-loading"
                            class="absolute inset-0 bg-white/80 backdrop-blur-[1px] hidden items-center justify-center rounded-xl">
                            <div class="flex flex-col items-center gap-1">
                                <div class="w-5 h-5 border-2 border-blue-600 border-t-transparent rounded-full animate-spin"></div>
                                <span class="text-[10px] font-black text-blue-600">SYNCING...</span>
                            </div>
                        </div>
                    </button>

                    @php
                    $syncTables = [
                        ['id' => 'type', 'name' => 'Type', 'functional' => true],
                        ['id' => 'variantype', 'name' => 'Varian Type', 'functional' => true],
                        ['id' => 'variandata', 'name' => 'Varian Data', 'functional' => true],
                        ['id' => 'fuel_type', 'name' => 'Fuel Type', 'functional' => true],
                        ['id' => 'kelasjalan', 'name' => 'Kelas Jalan', 'functional' => true],
                        ['id' => 'area', 'name' => 'Area', 'functional' => true],
                        ['id' => 'pegawai', 'name' => 'Pegawai', 'functional' => true],
                        ['id' => 'subvehicletype', 'name' => 'Sub Jenis Kendaraan', 'functional' => true],
                        ['id' => 'statuspenerbitan', 'name' => 'Status Penerbitan', 'functional' => true],
                    ];
                    @endphp

                    @foreach ($syncTables as $table)
                        <button type="button"
                            data-table="{{ $table['id'] }}"
                            @if($table['functional'])
                                onclick="syncTableData('{{ $table['id'] }}', '{{ $table['name'] }}')"
                                class="sync-btn group relative flex flex-col items-center justify-center p-4 bg-white border border-gray-100 rounded-xl hover:border-blue-500 hover:shadow-md transition-all"
                            @else
                                class="sync-btn group relative flex flex-col items-center justify-center p-4 bg-white border border-gray-100 rounded-xl hover:border-blue-500 hover:shadow-md transition-all opacity-50 cursor-not-allowed"
                            @endif
                            >
                            <div class="mb-2 p-2 bg-gray-50 rounded-lg group-hover:bg-blue-50 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" class="w-5 h-5 text-gray-400 group-hover:text-blue-600">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                </svg>
                            </div>
                            <span class="text-xs font-bold text-gray-700 mb-1">{{ $table['name'] }}</span>
                            <span class="text-[9px] text-gray-400 uppercase tracking-tighter">Sync Table</span>

                            <!-- Last Sync Time -->
                            <div class="mt-2 text-center w-full px-2" data-last-sync="{{ $table['id'] }}">
                                @if(isset($lastSyncs[$table['id']]))
                                    @php
            $syncTime = \Carbon\Carbon::parse($lastSyncs[$table['id']]['synced_at']);
            $now = \Carbon\Carbon::now();
            $diffInHours = $syncTime->diffInHours($now);
            $diffInDays = $syncTime->diffInDays($now);

            // Color logic: green (< 24h), orange (1-30 days), red (> 30 days)
            if ($diffInHours < 24) {
                $dotColor = 'bg-green-500';
                $textColor = 'text-green-600';
            } elseif ($diffInDays <= 30) {
                $dotColor = 'bg-orange-500';
                $textColor = 'text-orange-600';
            } else {
                $dotColor = 'bg-red-500';
                $textColor = 'text-red-600';
            }
                                    @endphp
                                    <div class="flex items-center justify-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                        <span class="text-[8px] {{ $textColor }} font-medium" title="{{ $lastSyncs[$table['id']]['synced_at'] }}">
                                            {{ $lastSyncs[$table['id']]['synced_at_human'] }}
                                        </span>
                                    </div>
                                @else
                                    <div class="flex items-center justify-center gap-1">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        <span class="text-[8px] text-red-600 font-medium italic">Never synced</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Loading Indicator (only for functional buttons) -->
                            @if($table['functional'])
                            <div id="{{ $table['id'] }}-sync-loading" class="hidden absolute inset-0 bg-white bg-opacity-90 rounded-xl items-center justify-center">
                                <div class="flex flex-col items-center">
                                    <svg class="animate-spin h-6 w-6 text-blue-600 mb-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span class="text-xs text-blue-600 font-medium">Syncing...</span>
                                </div>
                            </div>
                            @endif

                            <!-- Coming Soon Badge (only for non-functional buttons) -->
                            @if(!$table['functional'])
                            <div class="absolute top-2 right-2">
                                <span class="px-1.5 py-0.5 bg-gray-100 text-gray-600 text-[8px] font-bold rounded uppercase">Soon</span>
                            </div>
                            @endif
                        </button>
                    @endforeach
                </div>

                <div class="px-6 py-3 bg-gray-50 border-t border-gray-100 flex items-center justify-between">
                    <p class="text-[10px] text-gray-500 italic font-medium">Note: Manual sync may take several minutes depending
                        on data volume.</p>
                    <button onclick="syncAllTables()" id="sync-all-btn"
                        class="flex items-center gap-1.5 px-3 py-1.5 bg-indigo-600 text-black text-xs font-bold rounded-lg hover:bg-indigo-700 shadow-sm transition-all">
                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" class="w-3.5 h-3.5">
                            <path fill-rule="evenodd"
                                d="M15.312 11.424a5.5 5.5 0 0 1-9.201 2.466l-.312-.311h2.433a.75.75 0 0 0 0-1.5H3.989a.75.75 0 0 0-.75.75v4.242a.75.75 0 0 0 1.5 0v-2.43l.31.31a7 7 0 0 0 11.712-3.138.75.75 0 0 0-1.449-.39Zm1.23-5.038a7 7 0 0 0-11.712 3.138.75.75 0 0 0 1.449.39 5.5 5.5 0 0 1 9.201-2.466l.312.311h-2.433a.75.75 0 0 0 0 1.5H16.01a.75.75 0 0 0 .75-.75V2.839a.75.75 0 0 0-1.5 0v2.43l-.31-.31Z"
                                clip-rule="evenodd" />
                        </svg>
                        Sync All Tables
                    </button>
                </div>
            </section>

            <!-- JAM KERJA & AUTO-LOGOUT (26 Des 2026 — sebelumnya config .env) -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                    <div>
                        <h2 class="font-bold text-gray-800">Jam Kerja &amp; Auto-Logout</h2>
                        <p class="text-xs text-gray-500">Aturan sesi otomatis di luar jam kerja — berlaku untuk semua halaman sistem</p>
                    </div>
                    <button type="button" onclick="saveJamKerja()"
                        class="text-sm font-bold text-blue-600 hover:text-blue-700">Simpan</button>
                </div>
                <div class="p-6 space-y-4">
                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700">
                        <input type="checkbox" id="jam_kerja_aktif" value="1" {{ $settings->jam_kerja_aktif ? 'checked' : '' }}
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        Aktifkan pembatasan jam kerja (auto-logout di luar jam kerja)
                    </label>

                    <div>
                        <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Hari Kerja</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach ([1 => 'Senin', 2 => 'Selasa', 3 => 'Rabu', 4 => 'Kamis', 5 => 'Jumat', 6 => 'Sabtu', 0 => 'Minggu'] as $dow => $namaHari)
                                <label
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-sm text-gray-700 cursor-pointer hover:bg-gray-50">
                                    <input type="checkbox" name="hari_kerja[]" value="{{ $dow }}"
                                        {{ ($settings->hari_kerja === null || in_array($dow, $settings->hari_kerja)) ? 'checked' : '' }}
                                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                    {{ $namaHari }}
                                </label>
                            @endforeach
                        </div>
                        <p class="text-[11px] text-gray-400 mt-1">Hari yang tidak dicentang = di luar jam kerja sepanjang hari itu (sesi dibatasi). Tidak ada yang dicentang = semua hari.</p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Mulai Jam Kerja</label>
                            <input type="time" id="jamKerjaMulai" value="{{ $settings->jam_kerja_mulai ?: '06:00' }}"
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Selesai Jam Kerja</label>
                            <input type="time" id="jamKerjaSelesai" value="{{ $settings->jam_kerja_selesai ?: '17:00' }}"
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Masa Sesi di Luar Jam (menit)</label>
                            <input type="number" id="masaSesi" min="5" max="720" value="{{ $settings->masa_sesi ?: 60 }}"
                                class="w-full px-4 py-2 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        </div>
                    </div>

                    <p class="text-[11px] text-gray-400">
                        Di luar jam kerja: sesi yang login pada jam kerja langsung ditutup otomatis; sesi yang login malam
                        dibatasi sesuai masa sesi di atas. Role superadmin dikecualikan. Window boleh melewati tengah malam
                        (mis. 18:00–02:00).
                    </p>
                </div>
            </section>

            <!-- VIDEO LAYAR ANTRIAN /antrian (26 Des 2026) -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-gray-100">
                    <h2 class="font-bold text-gray-800">Video Layar Antrian (/antrian)</h2>
                    <p class="text-xs text-gray-500">Playlist yang diputar bergantian di layar display antrian. Jika kosong, video default lama dipakai.</p>
                </div>
                <div class="p-6 space-y-4">
                    {{-- Daftar video --}}
                    <div class="space-y-2">
                        @forelse ($videos as $v)
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 px-4 py-2.5 {{ $v->aktif ? '' : 'bg-gray-50 opacity-70' }}">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2 flex-wrap">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $v->tipe === 'link' ? 'bg-blue-100 text-blue-700' : 'bg-purple-100 text-purple-700' }}">{{ $v->tipe }}</span>
                                        <span class="text-sm font-medium text-gray-800 truncate">{{ $v->judul ?: ($v->tipe === 'link' ? $v->url : basename((string) $v->file_path)) }}</span>
                                        @if (!$v->aktif)
                                            <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-600 uppercase">Nonaktif</span>
                                        @endif
                                    </div>
                                    @if ($v->tipe === 'link')
                                        <p class="text-[11px] text-gray-400 truncate">{{ $v->url }}</p>
                                    @endif
                                </div>
                                <div class="flex items-center gap-3 shrink-0">
                                    <button type="button" onclick="toggleVideo({{ $v->id }})"
                                        class="text-xs font-bold {{ $v->aktif ? 'text-amber-600 hover:text-amber-700' : 'text-green-600 hover:text-green-700' }}">
                                        {{ $v->aktif ? 'Nonaktifkan' : 'Aktifkan' }}
                                    </button>
                                    <button type="button" onclick="deleteVideo({{ $v->id }})"
                                        class="text-xs font-bold text-red-600 hover:text-red-700">Hapus</button>
                                </div>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Belum ada video — layar antrian memakai video default.</p>
                        @endforelse
                    </div>

                    {{-- Tambah video --}}
                    <form id="videoForm" class="rounded-xl border border-dashed border-gray-300 p-4 space-y-3">
                        @csrf
                        <p class="text-xs font-bold text-gray-500 uppercase">Tambah Video</p>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Sumber</label>
                                <select id="videoTipe" name="tipe" onchange="toggleVideoForm()"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                                    <option value="link">Link (YouTube / URL video)</option>
                                    <option value="upload">Upload file (mp4/webm, maks 64 MB)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">Judul (opsional)</label>
                                <input type="text" name="judul" maxlength="100" placeholder="cth: Promo Layanan"
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div id="wrapUrl">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">URL Video</label>
                                <input type="url" name="url" placeholder="https://www.youtube.com/watch?v=..."
                                    class="w-full px-4 py-2 rounded-xl border border-gray-200 bg-gray-50 text-gray-600 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                            </div>
                            <div id="wrapFile" class="hidden">
                                <label class="block text-xs font-bold text-gray-500 uppercase mb-1">File Video</label>
                                <input type="file" name="video" accept=".mp4,.webm,.ogv,.mov"
                                    class="w-full text-sm text-gray-600 file:mr-3 file:px-4 file:py-2 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            </div>
                        </div>
                        <button type="button" onclick="saveVideo()"
                            class="px-4 py-2 text-sm font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-all">
                            Tambah Video
                        </button>
                    </form>
                </div>
            </section>

            <!-- LOG PERUBAHAN SISTEM (28 Des 2026) -->
            <section class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden mt-6">
                <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="font-bold text-gray-800">Log Perubahan Sistem</h2>
                        <p class="text-xs text-gray-500">Riwayat perubahan &amp; update SIM PKB — ditelusuri bersama oleh tim pengembang dan DISHUB Kota Batu. Terbaru di atas.</p>
                    </div>
                    <a href="{{ route('pengaturanvendor.changelog.export') }}"
                        class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-all shadow-sm">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Ekspor Excel
                    </a>
                </div>
                <div class="p-6">
                    <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                        @forelse ($updateLogs as $u)
                            <div class="rounded-xl border border-gray-200 px-4 py-3">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-100 text-gray-600">{{ \Illuminate\Support\Carbon::parse($u->tanggal)->format('d/m/Y') }}</span>
                                    @php
                                        $chipWarna = match ($u->kategori) {
                                            'Fitur'         => 'bg-green-100 text-green-700',
                                            'Perbaikan'    => 'bg-red-100 text-red-700',
                                            'Peningkatan'  => 'bg-blue-100 text-blue-700',
                                            'Pemeliharaan' => 'bg-purple-100 text-purple-700',
                                            default        => 'bg-gray-100 text-gray-700',
                                        };
                                    @endphp
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ $chipWarna }}">{{ $u->kategori }}</span>
                                    <span class="text-sm font-semibold text-gray-800">{{ $u->judul }}</span>
                                </div>
                                @if ($u->deskripsi)
                                    <p class="text-xs text-gray-500 mt-1 leading-relaxed">{{ $u->deskripsi }}</p>
                                @endif
                                <p class="text-[10px] text-gray-400 mt-1">{{ $u->oleh }}</p>
                            </div>
                        @empty
                            <p class="text-sm text-gray-400">Belum ada catatan perubahan.</p>
                        @endforelse
                    </div>
                </div>
            </section>
        </div>

        <input type="hidden" id="csrfToken" value="{{ csrf_token() }}">

        @push('scripts')
            <script>
                // ===== Jam Kerja & Video Antrian (26 Des 2026) =====
                function csrfHeaders() {
                    return {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('csrfToken').value
                    };
                }

                function saveJamKerja() {
                    Swal.fire({
                        title: 'Simpan Pengaturan Jam Kerja?',
                        text: 'Perubahan langsung berlaku untuk seluruh user (cache 60 detik).',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Simpan',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#3085d6'
                    }).then((r) => {
                        if (!r.isConfirmed) return;
                        const fd = new FormData();
                        fd.append('_token', document.getElementById('csrfToken').value);
                        if (document.getElementById('jam_kerja_aktif').checked) {
                            fd.append('jam_kerja_aktif', '1');
                        }
                        document.querySelectorAll('input[name="hari_kerja[]"]:checked').forEach((cb) => {
                            fd.append('hari_kerja[]', cb.value);
                        });
                        fd.append('jam_kerja_mulai', document.getElementById('jamKerjaMulai').value);
                        fd.append('jam_kerja_selesai', document.getElementById('jamKerjaSelesai').value);
                        fd.append('masa_sesi', document.getElementById('masaSesi').value);

                        Swal.showLoading();
                        fetch('{{ route('pengaturanvendor.jamkerja') }}', {
                            method: 'POST',
                            body: fd,
                            headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                        })
                            .then(async (res) => {
                                const d = await res.json();
                                if (!res.ok) throw new Error(d.message || 'Gagal menyimpan');
                                return d;
                            })
                            .then((d) => {
                                Swal.fire({ icon: 'success', title: 'Tersimpan', text: d.message, confirmButtonColor: '#3085d6' })
                                    .then(() => window.location.reload());
                            })
                            .catch((e) => Swal.fire({ icon: 'error', title: 'Gagal', text: e.message }));
                    });
                }

                function toggleVideoForm() {
                    const tipe = document.getElementById('videoTipe').value;
                    document.getElementById('wrapUrl').classList.toggle('hidden', tipe !== 'link');
                    document.getElementById('wrapFile').classList.toggle('hidden', tipe !== 'upload');
                }

                function saveVideo() {
                    const fd = new FormData(document.getElementById('videoForm'));
                    fetch('{{ route('pengaturanvendor.video.store') }}', {
                        method: 'POST',
                        body: fd,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' }
                    })
                        .then(async (res) => {
                            const d = await res.json();
                            if (!res.ok) throw new Error(d.message || 'Gagal menambahkan video');
                            return d;
                        })
                        .then((d) => {
                            Swal.fire({ icon: 'success', title: 'Ditambahkan', text: d.message, confirmButtonColor: '#3085d6' })
                                .then(() => window.location.reload());
                        })
                        .catch((e) => Swal.fire({ icon: 'error', title: 'Gagal', text: e.message }));
                }

                function toggleVideo(id) {
                    fetch('{{ url('pengaturanvendor/video') }}/' + id + '/toggle', {
                        method: 'POST',
                        headers: csrfHeaders()
                    })
                        .then(async (res) => {
                            const d = await res.json();
                            if (!res.ok) throw new Error(d.message || 'Gagal');
                            return d;
                        })
                        .then(() => window.location.reload())
                        .catch((e) => Swal.fire({ icon: 'error', title: 'Gagal', text: e.message }));
                }

                function deleteVideo(id) {
                    Swal.fire({
                        title: 'Hapus video ini?',
                        text: 'Video akan dihapus dari playlist layar antrian.',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#d33'
                    }).then((r) => {
                        if (!r.isConfirmed) return;
                        fetch('{{ url('pengaturanvendor/video') }}/' + id + '/delete', {
                            method: 'POST',
                            headers: csrfHeaders()
                        })
                            .then(async (res) => {
                                const d = await res.json();
                                if (!res.ok) throw new Error(d.message || 'Gagal');
                                return d;
                            })
                            .then(() => window.location.reload())
                            .catch((e) => Swal.fire({ icon: 'error', title: 'Gagal', text: e.message }));
                    });
                }

                function saveVendorSettings(section) {
                    Swal.fire({
                        title: 'Konfirmasi Penyimpanan',
                        text: `Apakah Anda yakin ingin menyimpan pengaturan ${section === 'rangka' ? 'API No. Rangka' : section === 'srut' ? 'API No. SRUT' : 'Sync DB'}?`,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Simpan!',
                        cancelButtonText: 'Batal',
                        showLoaderOnConfirm: true,
                        preConfirm: () => {
                            const form = document.getElementById('vendorSettingsForm');
                            const formData = new FormData(form);

                            return fetch('{{ route('pengaturanvendor.store') }}', {
                                    method: 'POST',
                                    body: formData,
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json'
                                    }
                                })
                                .then(response => {
                                    if (!response.ok) {
                                        return response.json().then(data => {
                                            throw new Error(data.message || 'Terjadi kesalahan pada server');
                                        });
                                    }
                                    return response.json();
                                })
                                .catch(error => {
                                    Swal.showValidationMessage(`Request failed: ${error.message}`);
                                });
                        },
                        allowOutsideClick: () => !Swal.isLoading()
                    }).then((result) => {
                        if (result.isConfirmed && result.value) {
                            Swal.fire({
                                title: 'Berhasil!',
                                text: result.value.message || 'Pengaturan vendor berhasil disimpan',
                                icon: 'success',
                                confirmButtonColor: '#3085d6',
                            }).then(() => {
                                // Reload page to show updated connection status
                                window.location.reload();
                            });
                        }
                    });
                }

                function refreshConnectionStatus() {
                    Swal.fire({
                        title: 'Test Koneksi API',
                        text: 'Apakah Anda ingin melakukan test koneksi ke semua API vendor?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Test Sekarang!',
                        cancelButtonText: 'Batal'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading state on badges
                            updateBadgeStatus('rangka', 'testing');
                            updateBadgeStatus('srut', 'testing');

                            // Show loading alert
                            Swal.fire({
                                title: 'Menguji Koneksi...',
                                html: '<div class="flex flex-col items-center gap-3"><div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600"></div><p class="text-sm text-gray-600">Mohon tunggu, sedang melakukan test koneksi ke API vendor...</p></div>',
                                showConfirmButton: false,
                                allowOutsideClick: false,
                                allowEscapeKey: false
                            });

                            // Perform AJAX request
                            fetch('{{ route('pengaturanvendor.testConnections') }}', {
                                    method: 'POST',
                                    headers: {
                                        'X-Requested-With': 'XMLHttpRequest',
                                        'Accept': 'application/json',
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    Swal.close();

                                    if (data.success) {
                                        // Update badges with real results
                                        updateBadgeStatus('rangka', data.data.rangka.connected ? 'connected' :
                                            'disconnected');
                                        updateBadgeStatus('srut', data.data.srut.connected ? 'connected' : 'disconnected');

                                        // Show detailed results
                                        let resultsHtml = '<div class="text-left space-y-3">';
                                        resultsHtml +=
                                            `<div class="p-3 rounded-lg ${data.data.rangka.connected ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}">`;
                                        resultsHtml +=
                                            `<div class="font-semibold ${data.data.rangka.connected ? 'text-green-800' : 'text-red-800'}">API No. Rangka</div>`;
                                        resultsHtml +=
                                            `<div class="text-sm ${data.data.rangka.connected ? 'text-green-700' : 'text-red-700'}">${data.data.rangka.message}</div>`;
                                        resultsHtml += '</div>';

                                        resultsHtml +=
                                            `<div class="p-3 rounded-lg ${data.data.srut.connected ? 'bg-green-50 border border-green-200' : 'bg-red-50 border border-red-200'}">`;
                                        resultsHtml +=
                                            `<div class="font-semibold ${data.data.srut.connected ? 'text-green-800' : 'text-red-800'}">API No. SRUT</div>`;
                                        resultsHtml +=
                                            `<div class="text-sm ${data.data.srut.connected ? 'text-green-700' : 'text-red-700'}">${data.data.srut.message}</div>`;
                                        resultsHtml += '</div>';
                                        resultsHtml += '</div>';

                                        Swal.fire({
                                            title: 'Hasil Test Koneksi',
                                            html: resultsHtml,
                                            icon: 'info',
                                            confirmButtonColor: '#3085d6',
                                            confirmButtonText: 'OK'
                                        });
                                    } else {
                                        // Reset badges on error
                                        updateBadgeStatus('rangka', 'disconnected');
                                        updateBadgeStatus('srut', 'disconnected');

                                        Swal.fire({
                                            title: 'Gagal!',
                                            text: data.message || 'Terjadi kesalahan saat test koneksi',
                                            icon: 'error',
                                            confirmButtonColor: '#d33'
                                        });
                                    }
                                })
                                .catch(error => {
                                    Swal.close();
                                    // Reset badges on error
                                    updateBadgeStatus('rangka', 'disconnected');
                                    updateBadgeStatus('srut', 'disconnected');

                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Gagal melakukan test koneksi: ' + error.message,
                                        icon: 'error',
                                        confirmButtonColor: '#d33'
                                    });
                                });
                        }
                    });
                }

                function updateBadgeStatus(type, status) {
                    const badge = document.getElementById(`${type}-status-badge`);
                    if (!badge) return;

                    // Remove all status classes
                    badge.classList.remove('bg-green-100', 'text-green-700', 'bg-gray-100', 'text-gray-600', 'bg-yellow-100',
                        'text-yellow-700', 'animate-pulse');

                    if (status === 'testing') {
                        badge.classList.add('bg-yellow-100', 'text-yellow-700', 'animate-pulse');
                        badge.innerHTML =
                            '<span class="flex items-center gap-1"><svg class="animate-spin h-3 w-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>TESTING...</span>';
                    } else if (status === 'connected') {
                        badge.classList.add('bg-green-100', 'text-green-700');
                        badge.textContent = 'CONNECTED';
                    } else {
                        badge.classList.add('bg-gray-100', 'text-gray-600');
                        badge.textContent = 'NOT CONNECTED';
                    }
                }

                function syncBrandData() {
                    Swal.fire({
                        title: 'Sinkronisasi Data Brand?',
                        html: `
                            <p class="text-sm text-gray-600 mb-2">Sistem akan mengambil data brand terbaru dari API SRUT dan menyinkronkannya ke database lokal.</p>
                            <div class="text-xs text-left bg-gray-50 p-3 rounded-lg mt-3">
                                <p class="font-semibold text-gray-700 mb-1">Proses:</p>
                                <ul class="list-disc list-inside text-gray-600 space-y-1">
                                    <li>Data baru akan ditambahkan</li>
                                    <li>Data yang sudah ada akan diperbarui</li>
                                    <li>Proses mungkin memakan waktu beberapa detik</li>
                                </ul>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Sinkronkan!',
                        cancelButtonText: 'Batal',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            const loadingDiv = document.getElementById('brand-sync-loading');
                            if (loadingDiv) {
                                loadingDiv.classList.remove('hidden');
                                loadingDiv.classList.add('flex');
                            }

                            Swal.fire({
                                title: 'Menyinkronkan...',
                                html: 'Mohon tunggu, sedang mengambil data dari API SRUT...',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Call sync API
                            fetch('{{ route('pengaturanvendor.syncBrands') }}', {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    // Hide loading
                                    if (loadingDiv) {
                                        loadingDiv.classList.add('hidden');
                                        loadingDiv.classList.remove('flex');
                                    }

                                    if (data.success) {
                                        const stats = data.data || {};
                                        Swal.fire({
                                            title: 'Sinkronisasi Berhasil!',
                                            html: `
                                                <div class="text-sm text-gray-700">
                                                    <p class="mb-3">${data.message}</p>
                                                    <div class="bg-green-50 p-4 rounded-lg">
                                                        <div class="grid grid-cols-2 gap-3 text-left">
                                                            <div>
                                                                <p class="text-xs text-gray-600">Data Baru:</p>
                                                                <p class="text-xl font-bold text-green-600">${stats.inserted || 0}</p>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-gray-600">Data Diperbarui:</p>
                                                                <p class="text-xl font-bold text-blue-600">${stats.updated || 0}</p>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-gray-600">Total Diproses:</p>
                                                                <p class="text-xl font-bold text-gray-700">${stats.total || 0}</p>
                                                            </div>
                                                            ${stats.failed > 0 ? `
                                                            <div>
                                                                <p class="text-xs text-gray-600">Gagal:</p>
                                                                <p class="text-xl font-bold text-red-600">${stats.failed}</p>
                                                            </div>
                                                            ` : ''}
                                                        </div>
                                                    </div>
                                                </div>
                                            `,
                                            icon: 'success',
                                            confirmButtonColor: '#10b981',
                                            confirmButtonText: 'OK'
                                        });

                                        // Refresh last sync time
                                        updateLastSyncTime('brand');
                                    } else {
                                        Swal.fire({
                                            title: 'Sinkronisasi Gagal!',
                                            text: data.message || 'Terjadi kesalahan saat sinkronisasi data',
                                            icon: 'error',
                                            confirmButtonColor: '#d33'
                                        });
                                    }
                                })
                                .catch(error => {
                                    // Hide loading
                                    if (loadingDiv) {
                                        loadingDiv.classList.add('hidden');
                                        loadingDiv.classList.remove('flex');
                                    }

                                    Swal.fire({
                                        title: 'Error!',
                                        text: 'Gagal melakukan sinkronisasi: ' + error.message,
                                        icon: 'error',
                                        confirmButtonColor: '#d33'
                                    });
                                });
                        }
                    });
                }

                function updateLastSyncTime(tableName) {
                    fetch('{{ route('pengaturanvendor.getLastSyncs') }}', {
                            method: 'GET',
                            headers: {
                                'Content-Type': 'application/json',
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success && data.data[tableName]) {
                                const syncData = data.data[tableName];
                                const lastSyncDiv = document.querySelector(`[data-last-sync="${tableName}"]`);

                                if (lastSyncDiv) {
                                    // Parse sync time and calculate age
                                    const syncTime = new Date(syncData.synced_at);
                                    const now = new Date();
                                    const diffInHours = Math.floor((now - syncTime) / (1000 * 60 * 60));
                                    const diffInDays = Math.floor(diffInHours / 24);

                                    // Color logic: green (< 24h), orange (1-30 days), red (> 30 days)
                                    let dotColor, textColor;
                                    if (diffInHours < 24) {
                                        dotColor = 'bg-green-500';
                                        textColor = 'text-green-600';
                                    } else if (diffInDays <= 30) {
                                        dotColor = 'bg-orange-500';
                                        textColor = 'text-orange-600';
                                    } else {
                                        dotColor = 'bg-red-500';
                                        textColor = 'text-red-600';
                                    }

                                    lastSyncDiv.innerHTML = `
                                        <div class="flex items-center justify-center gap-1">
                                            <span class="w-1.5 h-1.5 rounded-full ${dotColor}"></span>
                                            <span class="text-[8px] ${textColor} font-medium" title="${syncData.synced_at}">
                                                ${syncData.synced_at_human}
                                            </span>
                                        </div>
                                    `;
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Failed to update last sync time:', error);
                        });
                }

                // Sync All Tables Function
                function syncAllTables() {
                    const tables = [
                    { id: 'brand', name: 'Brand' },
                    { id: 'type', name: 'Type' },
                    { id: 'variantype', name: 'Varian Type' },
                    { id: 'variandata', name: 'Varian Data' },
                    { id: 'fuel_type', name: 'Fuel Type' },
                    { id: 'kelasjalan', name: 'Kelas Jalan' },
                    { id: 'area', name: 'Area' },
                    { id: 'pegawai', name: 'Pegawai' },
                    { id: 'subvehicletype', name: 'Sub Jenis Kendaraan' },
                    { id: 'statuspenerbitan', name: 'Status Penerbitan' }
                ];

                Swal.fire({
                    title: 'Sinkronisasi Semua Tabel?',
                    html: `
                        <p class="text-sm text-gray-600 mb-3">Sistem akan menyinkronkan <strong>${tables.length} tabel</strong> secara berurutan.</p>
                            <div class="text-xs text-left bg-gray-50 p-3 rounded-lg">
                                <p class="font-semibold text-gray-700 mb-2">Tabel yang akan di-sync:</p>
                                <ul class="list-disc list-inside text-gray-600 space-y-1">
                                    ${tables.map(t => `<li>${t.name}</li>`).join('')}
                                </ul>
                            </div>
                            <p class="text-xs text-orange-600 mt-3">⚠️ Proses ini mungkin memakan waktu beberapa menit.</p>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#4f46e5',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Sync Semua!',
                        cancelButtonText: 'Batal',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            performSyncAll(tables);
                        }
                    });
                }

                async function performSyncAll(tables) {
                    let currentIndex = 0;
                    let successCount = 0;
                    let failedCount = 0;
                    const results = [];

                    // Show progress modal
                    Swal.fire({
                        title: 'Menyinkronkan Data...',
                        html: `
                            <div class="space-y-4">
                                <div class="flex items-center justify-center gap-3">
                                    <div class="w-8 h-8 border-4 border-indigo-600 border-t-transparent rounded-full animate-spin"></div>
                                    <span class="text-sm font-semibold text-gray-700">Sedang memproses...</span>
                                </div>
                                <div class="bg-gray-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-center mb-2">
                                        <span class="text-xs font-semibold text-gray-600">Progress</span>
                                        <span id="sync-progress-text" class="text-xs font-bold text-indigo-600">0/${tables.length}</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2.5">
                                        <div id="sync-progress-bar" class="bg-indigo-600 h-2.5 rounded-full transition-all duration-300" style="width: 0%"></div>
                                    </div>
                                    <div id="current-sync-status" class="mt-3 text-xs text-gray-600 text-left">
                                        <span class="font-semibold">Memulai sinkronisasi...</span>
                                    </div>
                                </div>
                            </div>
                        `,
                        showConfirmButton: false,
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    });

                    // Sync each table sequentially
                    for (let i = 0; i < tables.length; i++) {
                        const table = tables[i];
                        currentIndex = i + 1;

                        // Update progress
                        updateSyncProgress(currentIndex, tables.length, table.name, 'syncing');

                        try {
                            const response = await fetch('{{ route('pengaturanvendor.syncAllTables') }}', {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                },
                                body: JSON.stringify({ table: table.id })
                            });

                            const data = await response.json();

                            if (data.success) {
                                successCount++;
                                results.push({ table: table.name, status: 'success', data: data.data });
                                updateSyncProgress(currentIndex, tables.length, table.name, 'success');
                            } else {
                                failedCount++;
                                results.push({ table: table.name, status: 'failed', message: data.message });
                                updateSyncProgress(currentIndex, tables.length, table.name, 'failed');
                            }
                        } catch (error) {
                            failedCount++;
                            results.push({ table: table.name, status: 'error', message: error.message });
                            updateSyncProgress(currentIndex, tables.length, table.name, 'error');
                        }

                        // Small delay between syncs
                        await new Promise(resolve => setTimeout(resolve, 500));
                    }

                    // Update last global sync time
                    await updateLastGlobalSync();

                    // Show final results
                    showSyncAllResults(successCount, failedCount, tables.length, results);
                }

                function updateSyncProgress(current, total, tableName, status) {
                    const percentage = (current / total) * 100;
                    const progressBar = document.getElementById('sync-progress-bar');
                    const progressText = document.getElementById('sync-progress-text');
                    const statusElement = document.getElementById('current-sync-status');

                    if (progressBar) progressBar.style.width = percentage + '%';
                    if (progressText) progressText.textContent = `${current}/${total}`;

                    if (statusElement) {
                        let statusIcon = '⏳';
                        let statusColor = 'text-blue-600';
                        let statusText = 'Sedang sync';

                        if (status === 'success') {
                            statusIcon = '✅';
                            statusColor = 'text-green-600';
                            statusText = 'Berhasil sync';
                        } else if (status === 'failed' || status === 'error') {
                            statusIcon = '❌';
                            statusColor = 'text-red-600';
                            statusText = 'Gagal sync';
                        }

                        statusElement.innerHTML = `<span class="${statusColor} font-semibold">${statusIcon} ${statusText}: ${tableName}</span>`;
                    }
                }

                async function updateLastGlobalSync() {
                    try {
                        // Refresh page data to get updated last_global_sync_at
                        const response = await fetch(window.location.href, {
                            method: 'GET',
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest'
                            }
                        });

                        if (response.ok) {
                            // Update last global sync display
                            const now = new Date();
                            const formatted = now.getFullYear() + '-' + 
                                String(now.getMonth() + 1).padStart(2, '0') + '-' + 
                                String(now.getDate()).padStart(2, '0') + ' ' + 
                                String(now.getHours()).padStart(2, '0') + ':' + 
                                String(now.getMinutes()).padStart(2, '0');

                            const lastGlobalSyncElement = document.getElementById('last-global-sync');
                            if (lastGlobalSyncElement) {
                                lastGlobalSyncElement.textContent = formatted;
                            }
                        }
                    } catch (error) {
                        console.error('Failed to update last global sync:', error);
                    }
                }

                function showSyncAllResults(success, failed, total, results) {
                    let resultsHtml = '<div class="space-y-3 max-h-96 overflow-y-auto">';

                    results.forEach(result => {
                        const bgColor = result.status === 'success' ? 'bg-green-50 border-green-200' : 'bg-red-50 border-red-200';
                        const textColor = result.status === 'success' ? 'text-green-800' : 'text-red-800';
                        const icon = result.status === 'success' ? '✅' : '❌';

                        resultsHtml += `
                            <div class="p-3 rounded-lg border ${bgColor}">
                                <div class="font-semibold ${textColor} flex items-center gap-2">
                                    <span>${icon}</span>
                                    <span>${result.table}</span>
                                </div>
                        `;

                        if (result.status === 'success' && result.data) {
                            resultsHtml += `
                                <div class="text-xs ${textColor} mt-1 grid grid-cols-3 gap-2">
                                    <div>Insert: <strong>${result.data.inserted || 0}</strong></div>
                                    <div>Update: <strong>${result.data.updated || 0}</strong></div>
                                    <div>Total: <strong>${result.data.total || 0}</strong></div>
                                </div>
                            `;
                        } else if (result.message) {
                            resultsHtml += `<div class="text-xs ${textColor} mt-1">${result.message}</div>`;
                        }

                        resultsHtml += '</div>';
                    });

                    resultsHtml += '</div>';

                    const summaryHtml = `
                        <div class="mb-4 p-4 bg-indigo-50 rounded-lg">
                            <div class="grid grid-cols-3 gap-4 text-center">
                                <div>
                                    <div class="text-2xl font-bold text-green-600">${success}</div>
                                    <div class="text-xs text-gray-600">Berhasil</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-red-600">${failed}</div>
                                    <div class="text-xs text-gray-600">Gagal</div>
                                </div>
                                <div>
                                    <div class="text-2xl font-bold text-indigo-600">${total}</div>
                                    <div class="text-xs text-gray-600">Total</div>
                                </div>
                            </div>
                        </div>
                    `;

                    Swal.fire({
                        title: 'Sinkronisasi Selesai!',
                        html: summaryHtml + resultsHtml,
                        icon: failed === 0 ? 'success' : 'warning',
                        confirmButtonColor: '#4f46e5',
                        confirmButtonText: 'OK',
                        width: '600px'
                    }).then(() => {
                        // Refresh last sync times for all tables
                        tables.forEach(table => {
                            updateLastSyncTime(table.id);
                        });
                    });
                }

                // Generic sync function for all tables
                function syncTableData(tableId, tableName) {
                    const routeMap = {
                        'brand': '{{ route('pengaturanvendor.syncBrands') }}',
                        'type': '{{ route('pengaturanvendor.syncTypes') }}',
                        'variantype': '{{ route('pengaturanvendor.syncVarianTypes') }}',
                        'variandata': '{{ route('pengaturanvendor.syncVarianData') }}',
                        'fuel_type': '{{ route('pengaturanvendor.syncFuels') }}',
                        'kelasjalan': '{{ route('pengaturanvendor.syncKelasJalan') }}',
                        'area': '{{ route('pengaturanvendor.syncArea') }}',
                        'pegawai': '{{ route('pengaturanvendor.syncPegawai') }}',
                        'subvehicletype': '{{ route('pengaturanvendor.syncSubVehicleType') }}',
                        'statuspenerbitan': '{{ route('pengaturanvendor.syncStatusPenerbitan') }}'
                    };

                    console.log('DEBUG - tableId:', tableId, 'tableName:', tableName);
                    console.log('DEBUG - routeMap:', routeMap);
                    console.log('DEBUG - route found:', routeMap[tableId]);

                    const route = routeMap[tableId];
                    if (!route) {
                        console.error('ERROR - Route not found for tableId:', tableId);
                        Swal.fire({
                            title: 'Error!',
                            text: 'Route untuk tabel ' + tableName + ' belum tersedia',
                            icon: 'error'
                        });
                        return;
                    }

                Swal.fire({
                    title: 'Sinkronisasi Data ' + tableName + '?',
                    html: `
                        <p class="text-sm text-gray-600 mb-2">Sistem akan mengambil data ${tableName} terbaru dari API SRUT dan menyinkronkannya ke database lokal.</p>
                        <div class="text-xs text-left bg-gray-50 p-3 rounded-lg mt-3">
                            <p class="font-semibold text-gray-700 mb-1">Proses:</p>
                            <ul class="list-disc list-inside text-gray-600 space-y-1">
                                <li>Data baru akan ditambahkan</li>
                                <li>Data yang sudah ada akan diperbarui</li>
                                    <li>Proses mungkin memakan waktu beberapa detik</li>
                                </ul>
                            </div>
                        `,
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#3085d6',
                        cancelButtonColor: '#d33',
                        confirmButtonText: 'Ya, Sinkronkan!',
                        cancelButtonText: 'Batal',
                        allowOutsideClick: false
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading
                            const loadingDiv = document.getElementById(tableId + '-sync-loading');
                            if (loadingDiv) {
                                loadingDiv.classList.remove('hidden');
                                loadingDiv.classList.add('flex');
                            }

                            Swal.fire({
                                title: 'Menyinkronkan...',
                                html: 'Mohon tunggu, sedang mengambil data dari API SRUT...',
                                allowOutsideClick: false,
                                allowEscapeKey: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            // Call sync API
                            fetch(route, {
                                    method: 'POST',
                                    headers: {
                                        'Content-Type': 'application/json',
                                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                                    }
                                })
                                .then(response => response.json())
                                .then(data => {
                                    // Hide loading
                                    if (loadingDiv) {
                                        loadingDiv.classList.add('hidden');
                                        loadingDiv.classList.remove('flex');
                                    }

                                    if (data.success) {
                                        const stats = data.data || {};
                                        Swal.fire({
                                            title: 'Sinkronisasi Berhasil!',
                                            html: `
                                                <div class="text-sm text-gray-700">
                                                    <p class="mb-3">${data.message}</p>
                                                    <div class="bg-green-50 p-4 rounded-lg">
                                                        <div class="grid grid-cols-2 gap-3 text-left">
                                                            <div>
                                                                <p class="text-xs text-gray-600">Data Baru:</p>
                                                                <p class="text-xl font-bold text-green-600">${stats.inserted || 0}</p>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-gray-600">Data Diperbarui:</p>
                                                                <p class="text-xl font-bold text-blue-600">${stats.updated || 0}</p>
                                                            </div>
                                                            <div>
                                                                <p class="text-xs text-gray-600">Total Diproses:</p>
                                                                <p class="text-xl font-bold text-gray-700">${stats.total || 0}</p>
                                                            </div>
                                                            ${stats.failed > 0 ? `
                                                            <div>
                                                                <p class="text-xs text-gray-600">Gagal:</p>
                                                                <p class="text-xl font-bold text-red-600">${stats.failed}</p>
                                                            </div>
                                                            ` : ''}
                                                        </div>
                                                    </div>
                                                </div>
                                            `,
                                            icon: 'success',
                                            confirmButtonColor: '#10b981',
                                            confirmButtonText: 'OK'
                                        });

                                        // Refresh last sync time
                                        updateLastSyncTime(tableId);
                                    } else {
                                        Swal.fire({
                                            title: 'Sinkronisasi Gagal!',
                                            html: `<p class="text-sm">${data.message || 'Terjadi kesalahan saat melakukan sinkronisasi.'}</p>`,
                                            icon: 'error',
                                            confirmButtonColor: '#ef4444'
                                        });
                                    }
                                })
                                .catch(error => {
                                    // Hide loading
                                    if (loadingDiv) {
                                        loadingDiv.classList.add('hidden');
                                        loadingDiv.classList.remove('flex');
                                    }

                                    Swal.fire({
                                        title: 'Error!',
                                        html: `<p class="text-sm">Gagal melakukan koneksi: ${error.message}</p>`,
                                        icon: 'error',
                                        confirmButtonColor: '#ef4444'
                                    });
                                });
                        }
                    });
                }
            </script>
        @endpush
@endsection
