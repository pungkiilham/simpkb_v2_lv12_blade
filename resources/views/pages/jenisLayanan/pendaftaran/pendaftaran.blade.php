@extends('layouts.admin')

@section('content')
<div class="p-3 md:p-4 max-w-full">
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
            <div class="flex items-center">
                <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Pendaftaran Pengujian Kendaraan</h1>
                    <p class="text-sm text-gray-600 mt-1">Form pendaftaran pengujian kendaraan bermotor</p>
                </div>
            </div>
            <a href="/pendaftaran"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        <!-- Search Section -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mb-4">
                <form onsubmit="return false;">
                    @csrf
                    <div
                        class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                        <h2 class="text-lg font-bold text-white">Cari Data Kendaraan</h2>
                    </div>
                    <div class="flex gap-4 items-end">
                        <div class="flex-1">
                            <label for="search_value" class="block text-sm font-medium text-gray-700 mb-1">Nomor Uji /
                                Rangka</label>
                            <input type="text" id="search_value"
                                class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2"
                                placeholder="Masukkan nomor uji / rangka">
                        </div>
                        <button type="button" id="search-button"
                            class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Cari Data Kendaraan
                        </button>
                    </div>
                    <label class="block text-sm text-gray-700 mb-1 mt-1">*Bila data kendaraan tidak ditemukan, buat data
                        kendaraan di master data terlebih dahulu</label>
                    <div id="error-message" class="mt-2 text-sm text-red-600 hidden"></div>
                </form>
            </div>
        </div>

        <!-- Form Pendaftaran Section -->
        <form action="{{ route('pendaftaran.store') }}" method="POST" class="space-y-6" id="pendaftaran-form">
            @csrf
            <input type="hidden" name="kendaraan_id" id="kendaraan_id" value="{{ old('kendaraan_id') }}">
            {{-- Flash messages --}}
            @if(session('success'))
            <div class="mb-4 text-sm text-green-700 bg-green-100 rounded-lg p-3">{{ session('success') }}</div>
            @endif
            @if(session('error'))
            <div class="mb-4 text-sm text-red-700 bg-red-100 rounded-lg p-3">{{ session('error') }}</div>
            @endif
            @if(session('exception') && config('app.debug'))
            <div class="mb-4 text-sm text-yellow-800 bg-yellow-100 rounded-lg p-3">Exception: {{ session('exception') }}</div>
            @endif
            <div class="p-3 md:p-4 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left Column: Data Pemilik -->
                    <div class="">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">1. Data Pemilik</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nama_pemilik" class="block text-sm font-medium text-gray-700 mb-1">Nama
                                    Pemilik</label>
                                <input type="text" name="nama_pemilik" id="nama_pemilik" value="{{ old('nama_pemilik') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nama_pemilik') border-red-500 @enderror"
                                    placeholder="Masukkan nama pemilik">
                                @error('nama_pemilik') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="nomor_ktp" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    KTP</label>
                                <input type="text" name="nomor_ktp" id="nomor_ktp" value="{{ old('nomor_ktp') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nomor_ktp') border-red-500 @enderror"
                                    placeholder="Masukkan nomor KTP">
                                @error('nomor_ktp') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="md:col-span-2">
                                <label for="alamat_pemilik" class="block text-sm font-medium text-gray-700 mb-1">Alamat
                                    Pemilik</label>
                                <textarea name="alamat_pemilik" id="alamat_pemilik" rows="4" placeholder="Masukkan alamat lengkap"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('alamat_pemilik') border-red-500 @enderror">{{ old('alamat_pemilik') }}</textarea>
                                @error('alamat_pemilik') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="nomor_whatsapp" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    WhatsApp</label>
                                <input type="tel" name="nomor_whatsapp" id="nomor_whatsapp" value="{{ old('nomor_whatsapp') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nomor_whatsapp') border-red-500 @enderror"
                                    placeholder="Masukkan nomor WhatsApp">
                                @error('nomor_whatsapp') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Data Kendaraan -->
                    <div class="">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">2. Data Kendaraan</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="nomor_polisi" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    Polisi</label>
                                <input type="text" name="nomor_polisi" id="nomor_polisi" value="{{ old('nomor_polisi') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nomor_polisi') border-red-500 @enderror"
                                    placeholder="Masukkan nomor polisi">
                                @error('nomor_polisi') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="nomor_mesin" class="block text-sm font-medium text-gray-700 mb-1">Nomor
                                    Mesin</label>
                                <input type="text" name="nomor_mesin" id="nomor_mesin" value="{{ old('nomor_mesin') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nomor_mesin') border-red-500 @enderror"
                                    placeholder="Masukkan nomor mesin">
                                @error('nomor_mesin') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="jenis_kendaraan" class="block text-sm font-medium text-gray-700 mb-1">Jenis
                                    Kendaraan</label>
                                <select name="jenis_kendaraan" id="jenis_kendaraan"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('jenis_kendaraan') border-red-500 @enderror">
                                    <option value="">Pilih Jenis Kendaraan</option>
                                    @if(isset($jenisKendaraans))
                                    @foreach($jenisKendaraans as $jk)
                                    <option value="{{ $jk->id }}" {{ old('jenis_kendaraan') == (string) $jk->id ? 'selected' : '' }}>{{ $jk->name }}</option>
                                    @endforeach
                                    @else
                                    <option value="mobil_penumpang" {{ old('jenis_kendaraan') == 'mobil_penumpang' ? 'selected' : '' }}>Mobil Penumpang</option>
                                    <option value="mobil_bus" {{ old('jenis_kendaraan') == 'mobil_bus' ? 'selected' : '' }}>Mobil Bus</option>
                                    <option value="mobil_barang" {{ old('jenis_kendaraan') == 'mobil_barang' ? 'selected' : '' }}>Mobil Barang</option>
                                    <option value="kendaraan_khusus" {{ old('jenis_kendaraan') == 'kendaraan_khusus' ? 'selected' : '' }}>Kendaraan Khusus</option>
                                    @endif
                                </select>
                                @error('jenis_kendaraan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="tanggal_mati_uji"
                                    class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mati Uji</label>
                                <input type="date" name="tanggal_mati_uji" id="tanggal_mati_uji" value="{{ old('tanggal_mati_uji') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('tanggal_mati_uji') border-red-500 @enderror">
                                @error('tanggal_mati_uji') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="p-3 md:p-4 mb-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Left Column: Data Pengujian -->
                    <div class="pb-4">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">3. Data Pengujian</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="jenis_layanan" class="block text-sm font-medium text-gray-700 mb-1">Jenis
                                    Layanan <span class="text-red-500">*</span></label>
                                <select name="jenis_layanan" id="jenis_layanan" required
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('jenis_layanan') border-red-500 @enderror">
                                    <option value="">Pilih Jenis Pengujian</option>
                                    @if(isset($jenisPengujians))
                                    @foreach($jenisPengujians as $jp)
                                    <option value="{{ $jp->id }}" data-group="{{ $jp->group }}" {{ old('jenis_layanan') == (string) $jp->id ? 'selected' : '' }}>{{ $jp->name }}</option>
                                    @endforeach
                                    @else
                                    <option value="">(Tidak ada jenis pengujian)</option>
                                    @endif
                                </select>
                                @error('jenis_layanan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="tanggal_pengujian"
                                    class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengujian</label>
                                <input type="date" name="tanggal_pengujian" id="tanggal_pengujian" value="{{ old('tanggal_pengujian', date('Y-m-d')) }}"
                                    min="{{ date('Y-m-d') }}" max="{{ date('Y-m-d') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('tanggal_pengujian') border-red-500 @enderror">
                                @error('tanggal_pengujian') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            {{-- Nomor Surat Kehilangan: muncul ketika jenis layanan = Cetak Hilang --}}
                            <div id="nosuratkehilangan-wrapper" class="md:col-span-2" style="display: none;">
                                <label for="nosuratkehilangan" class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat Kehilangan <span class="text-red-500">*</span></label>
                                <input type="text" name="nosuratkehilangan" id="nosuratkehilangan" value="{{ old('nosuratkehilangan') }}"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nosuratkehilangan') border-red-500 @enderror"
                                    placeholder="Masukkan nomor surat kehilangan">
                                @error('nosuratkehilangan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            {{-- Daerah Tujuan: muncul ketika jenis layanan = Mutasi / Numpang Keluar --}}
                            <div id="area-id-wrapper" class="md:col-span-2" style="display: none;">
                                <label for="area_id" class="block text-sm font-medium text-gray-700 mb-1">Daerah Tujuan <span class="text-red-500">*</span></label>
                                <select name="area_id" id="area_id"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('area_id') border-red-500 @enderror">
                                    <option value="">Pilih Daerah Tujuan</option>
                                    @if(isset($areas))
                                    @foreach($areas as $area)
                                    <option value="{{ $area->area_id }}" {{ old('area_id') == $area->area_id ? 'selected' : '' }}>{{ $area->area_code }} - {{ $area->area_name }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                @error('area_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Right Column: Additional Options -->
                    <div class="pb-4">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">5. Data Lainnya</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label for="ganti_kartu" class="block text-sm font-medium text-gray-700 mb-1">Ganti
                                    Kartu</label>
                                <select name="ganti_kartu" id="ganti_kartu"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('ganti_kartu') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="tidak" {{ old('ganti_kartu') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="ya" {{ old('ganti_kartu') == 'ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                                @error('ganti_kartu') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="dikuasakan"
                                    class="block text-sm font-medium text-gray-700 mb-1">Dikuasakan</label>
                                <select name="dikuasakan" id="dikuasakan"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('dikuasakan') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="tidak" {{ old('dikuasakan') == 'tidak' ? 'selected' : '' }}>Tidak</option>
                                    <option value="ya" {{ old('dikuasakan') == 'ya' ? 'selected' : '' }}>Ya</option>
                                </select>
                                @error('dikuasakan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div>
                                <label for="status_pendaftaran"
                                    class="block text-sm font-medium text-gray-700 mb-1">Status Pendaftaran</label>
                                <select name="status_pendaftaran" id="status_pendaftaran"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('status_pendaftaran') border-red-500 @enderror">
                                    <option value="">Pilih</option>
                                    <option value="diterima" {{ old('status_pendaftaran') == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                    <option value="ditolak" {{ old('status_pendaftaran') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                                </select>
                                @error('status_pendaftaran') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="md:col-span-3">
                                <label for="keterangan_ditolak"
                                    class="block text-sm font-medium text-gray-700 mb-1">Keterangan Ditolak</label>
                                <textarea name="keterangan_ditolak" id="keterangan_ditolak" rows="2" placeholder="Masukkan keterangan jika ditolak"
                                    disabled
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 bg-gray-100 @error('keterangan_ditolak') border-red-500 @enderror">{{ old('keterangan_ditolak') }}</textarea>
                                @error('keterangan_ditolak') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="flex justify-end space-x-3">
                <button type="button"
                    class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    Batal
                </button>
                <button type="submit"
                    class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Daftar
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Loading Modal -->
<div id="dishubLoadingModal" class="hidden fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
    <!-- Background overlay -->
    <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity"></div>

    <!-- Modal content wrapper -->
    <div class="flex items-center justify-center min-h-screen px-4">
        <!-- Modal panel -->
        <div class="relative bg-white rounded-lg shadow-xl w-full max-w-2xl z-50">
            <!-- Close button - only show when process complete -->
            <button type="button" id="modalCloseBtn" class="hidden absolute top-4 right-4 text-gray-400 hover:text-gray-600 focus:outline-none">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>

            <div class="p-6">
                <div class="flex items-start">
                    <div class="flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100" id="modalIcon">
                        <svg class="animate-spin h-6 w-6 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" id="spinnerIcon">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <!-- Success Icon (hidden by default) -->
                        <svg class="hidden h-6 w-6 text-green-600" id="successIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        <!-- Error Icon (hidden by default) -->
                        <svg class="hidden h-6 w-6 text-red-600" id="errorIcon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </div>
                    <div class="ml-4 flex-1">
                        <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                            <span id="modalTitle">Memproses...</span>
                        </h3>
                        <div class="mt-2">
                            <p class="text-sm text-gray-500" id="modalMessage">
                                Mohon tunggu...
                            </p>
                        </div>
                        <!-- Progress indicator -->
                        <div class="mt-4" id="progressContainer">
                            <div class="flex items-center justify-between text-xs text-gray-600 mb-2">
                                <span id="progressText">Memulai...</span>
                                <span id="progressPercent" class="font-semibold">0%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                <div id="progressBar" class="bg-blue-600 h-3 rounded-full transition-all duration-300 ease-out" style="width: 0%"></div>
                            </div>
                        </div>
                        <!-- Data detail container (hidden by default) -->
                        <div id="dataDetailContainer" class="hidden mt-4 space-y-3">
                            <div class="border-t pt-3">
                                <h4 class="text-sm font-semibold text-gray-700 mb-2">Detail Data yang Ditemukan:</h4>
                                <div id="dataDetailContent" class="space-y-2 text-sm"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Loading Modal Functions
    const dishubModal = {
        element: null,
        progressBar: null,
        progressText: null,
        progressPercent: null,
        modalTitle: null,
        modalMessage: null,
        modalIcon: null,
        spinnerIcon: null,
        successIcon: null,
        errorIcon: null,
        closeBtn: null,
        progressContainer: null,
        dataDetailContainer: null,
        dataDetailContent: null,
        vehicleData: null,

        init() {
            this.element = document.getElementById('dishubLoadingModal');
            this.progressBar = document.getElementById('progressBar');
            this.progressText = document.getElementById('progressText');
            this.progressPercent = document.getElementById('progressPercent');
            this.modalTitle = document.getElementById('modalTitle');
            this.modalMessage = document.getElementById('modalMessage');
            this.modalIcon = document.getElementById('modalIcon');
            this.spinnerIcon = document.getElementById('spinnerIcon');
            this.successIcon = document.getElementById('successIcon');
            this.errorIcon = document.getElementById('errorIcon');
            this.closeBtn = document.getElementById('modalCloseBtn');
            this.progressContainer = document.getElementById('progressContainer');
            this.dataDetailContainer = document.getElementById('dataDetailContainer');
            this.dataDetailContent = document.getElementById('dataDetailContent');

            // Setup close button handler
            if (this.closeBtn) {
                this.closeBtn.addEventListener('click', () => this.hide());
            }
        },

        show(title, message) {
            if (!this.element) this.init();
            console.log('Showing modal:', title, message);
            console.log('Modal element:', this.element);

            if (!this.element) {
                console.error('Modal element not found!');
                return;
            }

            // Reset modal state
            this.modalTitle.textContent = title || 'Memproses...';
            this.modalMessage.textContent = message || 'Mohon tunggu...';
            this.setProgress(0, 'Memulai...');
            this.closeBtn.classList.add('hidden');
            this.progressContainer.classList.remove('hidden');
            this.dataDetailContainer.classList.add('hidden');
            this.vehicleData = null;

            // Show spinner, hide success/error icons
            this.spinnerIcon.classList.remove('hidden');
            this.successIcon.classList.add('hidden');
            this.errorIcon.classList.add('hidden');
            this.modalIcon.classList.remove('bg-green-100', 'bg-red-100');
            this.modalIcon.classList.add('bg-blue-100');

            // Reset progress bar color
            this.progressBar.classList.remove('bg-green-600', 'bg-red-600');
            this.progressBar.classList.add('bg-blue-600');

            this.element.classList.remove('hidden');

            console.log('Modal classes after show:', this.element.className);
        },

        hide() {
            if (this.element) {
                this.element.classList.add('hidden');
                this.vehicleData = null;
            }
        },

        setProgress(percent, text) {
            if (this.progressBar) {
                this.progressBar.style.width = percent + '%';
                this.progressPercent.textContent = Math.round(percent) + '%';
                this.progressText.textContent = text || '';
            }
        },

        showError(message, details = null) {
            if (this.modalTitle) {
                this.modalTitle.textContent = 'Terjadi Kesalahan';
                this.modalMessage.innerHTML = `<span class="text-red-600">${message}</span>`;

                // Update icons
                this.spinnerIcon.classList.add('hidden');
                this.successIcon.classList.add('hidden');
                this.errorIcon.classList.remove('hidden');
                this.modalIcon.classList.remove('bg-blue-100');
                this.modalIcon.classList.add('bg-red-100');

                // Update progress bar
                this.progressBar.classList.remove('bg-blue-600');
                this.progressBar.classList.add('bg-red-600');
                this.setProgress(100, 'Gagal');

                // Show close button
                this.closeBtn.classList.remove('hidden');

                if (details) {
                    this.showDataDetails(details, false);
                }
            }
        },

        showSuccess(message, vehicleData = null, dishubVerified = false) {
            if (this.modalTitle) {
                this.modalTitle.textContent = 'Berhasil';
                this.modalMessage.innerHTML = `<span class="text-green-600">${message}</span>`;

                // Update icons
                this.spinnerIcon.classList.add('hidden');
                this.errorIcon.classList.add('hidden');
                this.successIcon.classList.remove('hidden');
                this.modalIcon.classList.remove('bg-blue-100');
                this.modalIcon.classList.add('bg-green-100');

                // Update progress bar
                this.progressBar.classList.remove('bg-blue-600');
                this.progressBar.classList.add('bg-green-600');
                this.setProgress(100, 'Selesai');

                // Show close button
                this.closeBtn.classList.remove('hidden');

                if (vehicleData) {
                    this.showDataDetails(vehicleData, true, dishubVerified);
                }
            }
        },

        showDataDetails(data, isSuccess = true, dishubVerified = false) {
            this.progressContainer.classList.add('hidden');
            this.dataDetailContainer.classList.remove('hidden');

            let detailHTML = '<div class="bg-gray-50 rounded-lg p-3 space-y-2">';

            if (data.nama_pemilik) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">Nama Pemilik:</span><span class="font-medium">${data.nama_pemilik}</span></div>`;
            }
            if (data.no_ktp) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">No. KTP:</span><span class="font-medium">${data.no_ktp}</span></div>`;
            }
            if (data.no_polisi) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">No. Polisi:</span><span class="font-medium">${data.no_polisi}</span></div>`;
            }
            if (data.nomor_rangka) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">No. Rangka:</span><span class="font-medium">${data.nomor_rangka}</span></div>`;
            }
            if (data.no_mesin) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">No. Mesin:</span><span class="font-medium">${data.no_mesin}</span></div>`;
            }
            if (data.jenis_kendaraan) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">Jenis Kendaraan:</span><span class="font-medium">${data.jenis_kendaraan}</span></div>`;
            }
            if (data.tanggal_mati_uji) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">Tanggal Mati Uji:</span><span class="font-medium">${data.tanggal_mati_uji}</span></div>`;
            }
            if (data.alamat) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">Alamat:</span><span class="font-medium text-right ml-2">${data.alamat}</span></div>`;
            }
            if (data.no_telpon) {
                detailHTML += `<div class="flex justify-between"><span class="text-gray-600">No. Telpon:</span><span class="font-medium">${data.no_telpon}</span></div>`;
            }

            detailHTML += '</div>';

            // Add verification status
            detailHTML += '<div class="mt-3 pt-3 border-t">';
            detailHTML += '<div class="text-sm font-semibold text-gray-700 mb-2">Status Verifikasi:</div>';
            detailHTML += '<div class="space-y-1 text-sm">';
            detailHTML += `<div class="flex items-center"><span class="${isSuccess ? 'text-green-600' : 'text-red-600'} mr-2">●</span> Database Lokal: <span class="font-medium ml-1">${isSuccess ? 'Ditemukan' : 'Tidak Ditemukan'}</span></div>`;
            if (dishubVerified !== null) {
                detailHTML += `<div class="flex items-center"><span class="${dishubVerified ? 'text-green-600' : 'text-yellow-600'} mr-2">●</span> Server Kementrian: <span class="font-medium ml-1">${dishubVerified ? 'Terverifikasi' : 'Tidak Terverifikasi'}</span></div>`;
            }
            detailHTML += '</div></div>';

            this.dataDetailContent.innerHTML = detailHTML;
        }
    };

    document.getElementById('search-button').addEventListener('click', function() {
        const searchValue = document.getElementById('search_value').value.trim();
        const errorMessageDiv = document.getElementById('error-message');

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }

        function clearErrorMessage() {
            errorMessageDiv.innerHTML = '';
            errorMessageDiv.className = 'mt-2 hidden';
        }

        function showBasicError(message) {
            errorMessageDiv.className = 'mt-2 text-sm text-red-700 bg-red-50 border border-red-200 rounded-lg p-3';
            errorMessageDiv.innerHTML = `<p>${escapeHtml(message)}</p>`;
        }

        function showIncompleteVehicleMessage(errorData) {
            const missingFields = Array.isArray(errorData?.missing_fields) ? errorData.missing_fields : [];
            const missingFieldsList = missingFields.length > 0
                ? `<ol class="list-decimal list-inside mt-2 space-y-1 text-red-700">${missingFields.map(field => `<li>${escapeHtml(field)}</li>`).join('')}</ol>`
                : '<p class="mt-2">Detail field belum tersedia.</p>';

            const editLink = errorData?.edit_url
                ? `<a href="${escapeHtml(errorData.edit_url)}" class="inline-flex items-center mt-3 px-3 py-1.5 text-xs font-medium text-white bg-red-600 rounded-md hover:bg-red-700">Lengkapi Data Kendaraan</a>`
                : '';

            errorMessageDiv.className = 'mt-2 text-sm bg-red-50 border border-red-200 rounded-lg p-3';
            errorMessageDiv.innerHTML = `
                <p class="font-semibold text-red-800">${escapeHtml(errorData?.message || 'Data kendaraan belum lengkap.')}</p>
                <p class="mt-1 text-red-700">Field yang wajib dilengkapi:</p>
                ${missingFieldsList}
                ${editLink}
            `;
        }

        // Clear any previous messages and data
        clearErrorMessage();
        clearFormFields();

        if (!searchValue) {
            showBasicError('Nomor Uji / Rangka tidak boleh kosong.');
            return;
        }

        // Change button text and disable it during search
        this.textContent = 'Mencari...';
        this.disabled = true;

        // Show loading modal
        dishubModal.show('Mencari Data Kendaraan', 'Mencari data kendaraan di database lokal...');
        dishubModal.setProgress(20, 'Menghubungi database...');

        let vehicleData = null;

        fetch(`/api/search-kendaraan?search_value=${encodeURIComponent(searchValue)}`)
            .then(response => {
                return response.json().then(data => {
                    if (!response.ok) {
                        throw {
                            message: data.message || 'Terjadi kesalahan saat mencari data.',
                            status: response.status,
                            data,
                        };
                    }
                    return data;
                });
            })
            .then(result => {
                if (result.success && result.data) {
                    vehicleData = result.data;
                    dishubModal.setProgress(50, 'Data kendaraan ditemukan');
                    fillFormFields(result.data);
                    // Simpan data pendaftaran sebelumnya untuk cek duplikat
                    window.existingRegistrations = result.data.existing_registrations || [];

                    // Check if nomor_rangka exists
                    if (result.data.nomor_rangka && result.data.nomor_rangka.trim() !== '') {
                        // Proceed to Dishub verification
                        return verifyWithDishub(result.data.nomor_rangka, result.data);
                    } else {
                        // No nomor_rangka, skip Dishub verification
                        dishubModal.showSuccess('Data kendaraan berhasil ditemukan (Nomor rangka tidak tersedia untuk verifikasi)', result.data, null);
                        return Promise.resolve({
                            skipVerification: true
                        });
                    }
                } else {
                    throw new Error(result.message || 'Data kendaraan tidak ditemukan.');
                }
            })
            .then(dishubResult => {
                if (dishubResult && !dishubResult.skipVerification) {
                    // Dishub verification completed
                    console.log('Dishub verification result:', dishubResult);
                }
            })
            .catch(error => {
                const isIncompleteError = error?.status === 422 && error?.data?.incomplete;

                if (isIncompleteError) {
                    dishubModal.showError(error.data.message || 'Data kendaraan belum lengkap.');
                    showIncompleteVehicleMessage(error.data);
                } else {
                    const errorMessage = error?.message || 'Terjadi kesalahan saat mencari data.';
                    dishubModal.showError(errorMessage);
                    showBasicError(errorMessage);
                }

                console.error('Error:', error);
            })
            .finally(() => {
                this.textContent = 'Cari Data Kendaraan';
                this.disabled = false;
            });
    });

    // Function to verify with Dishub API
    function verifyWithDishub(nomorRangka, vehicleData) {
        return new Promise((resolve, reject) => {
            dishubModal.setProgress(60, 'Verifikasi Kendaraan ke Server Kementrian');
            dishubModal.modalTitle.textContent = 'Verifikasi Server Kementrian';
            dishubModal.modalMessage.textContent = 'Menghubungi server Kementrian Perhubungan untuk verifikasi data kendaraan...';

            // Set timeout handler
            const timeoutId = setTimeout(() => {
                reject(new Error('Timeout: Server Kementrian tidak merespon dalam waktu yang ditentukan.'));
            }, 35000); // 35 seconds timeout

            fetch(`/api/verify-dishub?nomor_rangka=${encodeURIComponent(nomorRangka)}`)
                .then(response => {
                    clearTimeout(timeoutId);
                    return response.json().then(data => {
                        if (!response.ok && response.status !== 404) {
                            throw new Error(data.message || 'Terjadi kesalahan saat verifikasi.');
                        }
                        return data;
                    });
                })
                .then(result => {
                    dishubModal.setProgress(90, 'Memproses hasil verifikasi...');

                    if (result.success && result.verified) {
                        dishubModal.showSuccess(result.message || 'Data kendaraan berhasil diverifikasi dari server Kementrian', vehicleData, true);
                        console.log('Dishub data:', result.data);
                    } else {
                        // Verification failed but not critical error
                        dishubModal.showSuccess('Data kendaraan ditemukan, namun verifikasi server Kementrian gagal. Pendaftaran dapat dilanjutkan.', vehicleData, false);
                    }

                    resolve(result);
                })
                .catch(error => {
                    clearTimeout(timeoutId);
                    console.error('Dishub verification error:', error);
                    dishubModal.showSuccess(`Data kendaraan ditemukan. Verifikasi server Kementrian gagal: ${error.message}. Pendaftaran dapat dilanjutkan.`, vehicleData, false);
                    resolve({
                        success: false,
                        message: error.message
                    }); // Don't reject, allow continuation
                });
        });
    }

    // Helper function to clear form fields
    function clearFormFields() {
        document.getElementById('kendaraan_id').value = '';
        document.getElementById('nama_pemilik').value = '';
        document.getElementById('nomor_ktp').value = '';
        document.getElementById('alamat_pemilik').value = '';
        document.getElementById('nomor_whatsapp').value = '';
        document.getElementById('nomor_polisi').value = '';
        document.getElementById('nomor_mesin').value = '';
        document.getElementById('jenis_kendaraan').value = ''; // Resets select to default
        document.getElementById('tanggal_mati_uji').value = '';
    }

    // Helper function to fill form fields from API data
    function fillFormFields(data) {
        document.getElementById('kendaraan_id').value = data.id || '';
        document.getElementById('nama_pemilik').value = data.nama_pemilik || '';
        document.getElementById('nomor_ktp').value = data.no_ktp || '';
        document.getElementById('alamat_pemilik').value = data.alamat || '';
        document.getElementById('nomor_whatsapp').value = data.no_telpon || '';
        document.getElementById('nomor_polisi').value = data.no_polisi || '';
        document.getElementById('nomor_mesin').value = data.no_mesin || '';
        // If API provides jenis_kendaraan_id, use it. Otherwise try matching by name
        if (data.jenis_kendaraan_id) {
            document.getElementById('jenis_kendaraan').value = data.jenis_kendaraan_id;
        } else if (data.jenis_kendaraan) {
            // try to find option by text
            const select = document.getElementById('jenis_kendaraan');
            for (let i = 0; i < select.options.length; i++) {
                if (select.options[i].text === data.jenis_kendaraan) {
                    select.selectedIndex = i;
                    break;
                }
            }
        } else {
            document.getElementById('jenis_kendaraan').value = '';
        }
        // Set jenis_layanan if provided from API (prefer id)
        if (data.jenis_pengujian_id) {
            const jl = document.getElementById('jenis_layanan');
            if (jl) {
                jl.value = data.jenis_pengujian_id;
                jl.dispatchEvent(new Event('change'));
            }
        } else if (data.jenis_pengujian) {
            // try matching by option text
            const jl = document.getElementById('jenis_layanan');
            if (jl) {
                for (let i = 0; i < jl.options.length; i++) {
                    if (jl.options[i].text === data.jenis_pengujian) {
                        jl.selectedIndex = i;
                        jl.dispatchEvent(new Event('change'));
                        break;
                    }
                }
            }
        }
        // jenis_layanan is intentionally left as-is otherwise — auto-selecting it from the
        // vehicle's last registration silently overrode the type the petugas meant to register.
        document.getElementById('tanggal_mati_uji').value = data.tanggal_mati_uji || '';
    }

    // Toggle keterangan ditolak berdasarkan status pendaftaran
    document.getElementById('status_pendaftaran').addEventListener('change', function() {
        const keteranganDitolak = document.getElementById('keterangan_ditolak');

        if (this.value === 'ditolak') {
            keteranganDitolak.disabled = false;
            keteranganDitolak.classList.remove('bg-gray-100');
            keteranganDitolak.classList.add('bg-white');
        } else {
            keteranganDitolak.disabled = true;
            keteranganDitolak.classList.remove('bg-white');
            keteranganDitolak.classList.add('bg-gray-100');
            keteranganDitolak.value = '';
        }
    });

    // Set initial state on page load
    window.addEventListener('DOMContentLoaded', function() {
        const statusPendaftaran = document.getElementById('status_pendaftaran');
        const keteranganDitolak = document.getElementById('keterangan_ditolak');

        // Check if there's an old value (from validation error)
        if (statusPendaftaran.value === 'ditolak') {
            keteranganDitolak.disabled = false;
            keteranganDitolak.classList.remove('bg-gray-100');
            keteranganDitolak.classList.add('bg-white');
        }

        // Toggle nomor surat kehilangan field based on jenis layanan
        toggleNoSuratKehilangan();

        // Init Select2 for Daerah Tujuan
        $('#area_id').select2({
            placeholder: 'Cari Daerah Tujuan...',
            allowClear: true,
            width: '100%',
        });
    });

    // Map jenis pengujian names that should show nosuratkehilangan
    const jenisLayananSelect = document.getElementById('jenis_layanan');
    if (jenisLayananSelect) {
        jenisLayananSelect.addEventListener('change', toggleNoSuratKehilangan);
    }

    function toggleNoSuratKehilangan() {
        const wrapper = document.getElementById('nosuratkehilangan-wrapper');
        const input = document.getElementById('nosuratkehilangan');
        const areaWrapper = document.getElementById('area-id-wrapper');
        const areaSelect = document.getElementById('area_id');
        const select = document.getElementById('jenis_layanan');
        if (!wrapper || !select) return;

        const selectedOption = select.options[select.selectedIndex];
        const selectedGroup = selectedOption ? selectedOption.getAttribute('data-group') : '';
        const selectedText = selectedOption ? selectedOption.text.toLowerCase() : '';
        // Show nosuratkehilangan if group is CETAK_ULANG and name contains "hilang"
        const isCetakHilang = (selectedGroup === 'CETAK_ULANG' && selectedText.includes('hilang')) || selectedText.includes('hilang');
        // Show area_id if group is REKOM (Numpang Keluar, Mutasi Keluar)
        const isAreaRequired = selectedGroup === 'REKOM';

        wrapper.style.display = isCetakHilang ? '' : 'none';
        if (input) {
            if (isCetakHilang) {
                input.setAttribute('required', 'required');
            } else {
                input.removeAttribute('required');
                input.value = '';
            }
        }

        if (areaWrapper) {
            areaWrapper.style.display = isAreaRequired ? '' : 'none';
            if (areaSelect) {
                if (isAreaRequired) {
                    areaSelect.setAttribute('required', 'required');
                } else {
                    areaSelect.removeAttribute('required');
                    areaSelect.value = '';
                }
            }
        }
    } // end toggleNoSuratKehilangan

    // Form duplicate check before submit (registered once)
    const pendaftaranForm = document.getElementById('pendaftaran-form');
    if (pendaftaranForm) {
        const duplicateRule = @json($duplicateRule ?? ['enabled' => true, 'window_months' => 3]);
        const duplicateCheckEnabled = !!duplicateRule.enabled;
        const duplicateWindowMonths = Number(duplicateRule.window_months || 0);
        let bypassDuplicateCheck = !duplicateCheckEnabled;

        pendaftaranForm.addEventListener('submit', function(e) {
            if (bypassDuplicateCheck) return true;

            const existingRegs = window.existingRegistrations || [];
            if (existingRegs.length === 0) return true; // No existing registrations

            const selectedJenisLayananId = document.getElementById('jenis_layanan').value;
            if (!selectedJenisLayananId) return true;

            // Check if same jenis pengujian already registered + lulus + still in blocking window
            const samePengujian = existingRegs.find(r =>
                String(r.jenis_pengujian_id) === String(selectedJenisLayananId) &&
                r.is_blocking_duplicate === true
            );
            if (samePengujian) {
                e.preventDefault();
                const windowText = duplicateWindowMonths > 0
                    ? ` dalam ${duplicateWindowMonths} bulan terakhir`
                    : '';

                Swal.fire({
                    icon: 'warning',
                    title: 'Peringatan',
                    html: 'Kendaraan ini sudah terdaftar dan lulus dengan jenis pengujian yang sama (<strong>' + (samePengujian.jenis_pengujian_name || '') + '</strong>)' + windowText + '.<br><br>Apakah Anda tetap ingin melanjutkan pendaftaran?',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        bypassDuplicateCheck = true;
                        pendaftaranForm.submit();
                    }
                });
                return false;
            }

            // Different jenis pengujian - ask confirmation
            const differentPengujian = existingRegs.filter(r => String(r.jenis_pengujian_id) !== String(selectedJenisLayananId));
            if (differentPengujian.length > 0) {
                e.preventDefault();
                const uniqueNames = [...new Set(differentPengujian.map(r => (r.jenis_pengujian_name || 'Unknown').trim()))];
                const names = uniqueNames.join(', ');
                Swal.fire({
                    icon: 'warning',
                    title: 'Kendaraan Sudah Pernah Mendaftar',
                    html: 'Kendaraan ini sudah pernah mendaftar dengan jenis pengujian: <strong>' + names + '</strong>.<br><br>Apakah Anda yakin ingin mendaftarkan jenis pengujian baru?',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        bypassDuplicateCheck = true;
                        pendaftaranForm.submit();
                    }
                });
                return false;
            }
        });
    }
</script>
@endsection