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
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Edit Pendaftaran</h1>
                        <p class="text-sm text-gray-600 mt-1">Ubah hanya bidang yang diperbolehkan</p>
                    </div>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('pendaftaran.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <form action="{{ route('pendaftaran.update', $pendaftaran->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-3 md:p-4 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Column: Data Pemilik (readonly) -->
                        <div class="">
                            <div
                                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                                <h2 class="text-lg font-bold text-white">1. Data Pemilik</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik</label>
                                    <input type="text"
                                        value="{{ $pendaftaran->nama_pemilik ?? $pendaftaran->kendaraan?->nama_pemilik ?? '' }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor KTP</label>
                                    <input type="text" value="{{ $pendaftaran->nomor_ktp ?? '' }}" readonly
                                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pemilik</label>
                                    <textarea readonly
                                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2"
                                        rows="4">{{ $pendaftaran->alamat_pemilik ?? $pendaftaran->kendaraan?->alamat_pemilik ?? '' }}</textarea>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor WhatsApp</label>
                                    <input type="text"
                                        value="{{ $pendaftaran->nomor_whatsapp ?? $pendaftaran->kendaraan?->nomor_wa ?? '' }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Data Kendaraan (readonly) -->
                        <div class="">
                            <div
                                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                                <h2 class="text-lg font-bold text-white">2. Data Kendaraan</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Polisi</label>
                                    <input type="text" value="{{ $pendaftaran->kendaraan?->nomor_kendaraan ?? '' }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Mesin</label>
                                    <input type="text" value="{{ $pendaftaran->kendaraan?->nomor_mesin ?? '' }}" readonly
                                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan</label>
                                    <input type="text" value="{{ optional($pendaftaran->jenisKendaraan)->name ?? '' }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mati Uji</label>
                                    <input type="date"
                                        value="{{ optional($pendaftaran->tanggal_mati_uji)->format('Y-m-d') ?? '' }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-3 md:p-4 mb-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Column: Data Pengujian (editable jenis_pengujian_id) -->
                        <div class="pb-4">
                            <div
                                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                                <h2 class="text-lg font-bold text-white">3. Data Pengujian</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan</label>
                                    <select name="jenis_pengujian_id" id="edit_jenis_pengujian_id"
                                        class="w-full rounded-lg border-2 border-gray-300 py-1 px-2">
                                        <option value="">Pilih Jenis Pengujian</option>
                                        @foreach($jenisPengujians as $jp)
                                            <option value="{{ $jp->id }}"
                                                data-group="{{ $jp->group }}"
                                                {{ (string) $pendaftaran->jenis_pengujian_id === (string) $jp->id ? 'selected' : '' }}>
                                                {{ $jp->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengujian</label>
                                    <input type="date"
                                        value="{{ optional($pendaftaran->tanggal_uji)->format('Y-m-d') ?? '' }}" readonly
                                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                {{-- Nomor Surat Kehilangan --}}
                                <div id="edit-nosuratkehilangan-wrapper" class="md:col-span-2" style="display: none;">
                                    <label for="edit_nosuratkehilangan" class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat Kehilangan <span class="text-red-500">*</span></label>
                                    <input type="text" name="nosuratkehilangan" id="edit_nosuratkehilangan"
                                        value="{{ old('nosuratkehilangan', $pendaftaran->nosuratkehilangan) }}"
                                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('nosuratkehilangan') border-red-500 @enderror"
                                        placeholder="Masukkan nomor surat kehilangan">
                                    @error('nosuratkehilangan') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                                </div>
                                {{-- Daerah Tujuan --}}
                                <div id="edit-area-id-wrapper" class="md:col-span-2" style="display: none;">
                                    <label for="edit_area_id" class="block text-sm font-medium text-gray-700 mb-1">Daerah Tujuan <span class="text-red-500">*</span></label>
                                    <select name="area_id" id="edit_area_id"
                                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 @error('area_id') border-red-500 @enderror">
                                        <option value="">Cari Daerah Tujuan...</option>
                                        @foreach($areas as $area)
                                            <option value="{{ $area->area_id }}"
                                                {{ (string) old('area_id', $pendaftaran->area_id) === (string) $area->area_id ? 'selected' : '' }}>
                                                {{ $area->area_code }} - {{ $area->area_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('area_id') <div class="text-sm text-red-600 mt-1">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Data Lainnya (editable ganti_kartu, dikuasakan) -->
                        <div class="pb-4">
                            <div
                                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                                <h2 class="text-lg font-bold text-white">5. Data Lainnya</h2>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Kartu</label>
                                    <select name="ganti_kartu" class="w-full rounded-lg border-2 border-gray-300 py-1 px-2">
                                        <option value="tidak" {{ $pendaftaran->ganti_kartu ? '' : 'selected' }}>Tidak
                                        </option>
                                        <option value="ya" {{ $pendaftaran->ganti_kartu ? 'selected' : '' }}>Ya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Dikuasakan</label>
                                    <select name="dikuasakan" class="w-full rounded-lg border-2 border-gray-300 py-1 px-2">
                                        <option value="tidak" {{ $pendaftaran->dikuasakan ? '' : 'selected' }}>Tidak
                                        </option>
                                        <option value="ya" {{ $pendaftaran->dikuasakan ? 'selected' : '' }}>Ya</option>
                                    </select>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Status Pendaftaran</label>
                                    <input type="text"
                                        value="{{ $pendaftaran->status_pendaftaran === 1 ? 'Diterima' : ($pendaftaran->status_pendaftaran === 0 ? 'Ditolak' : 'Menunggu') }}"
                                        readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Ditolak</label>
                                    <textarea readonly
                                        class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2"
                                        rows="2">{{ $pendaftaran->keterangan_ditolak ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Buttons -->
                <div class="flex justify-end space-x-3">
                    <a href="{{ route('pendaftaran.index') }}"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">Kembali</a>
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Init Select2 for Daerah Tujuan
            $('#edit_area_id').select2({
                placeholder: 'Cari Daerah Tujuan...',
                allowClear: true,
                width: '100%',
            });

            // Toggle fields berdasarkan jenis layanan
            const jenisSelect = document.getElementById('edit_jenis_pengujian_id');
            function toggleEditFields() {
                const opt = jenisSelect.options[jenisSelect.selectedIndex];
                const group = opt ? opt.getAttribute('data-group') : '';
                const text = opt ? opt.text.toLowerCase() : '';
                const isCetakHilang = (group === 'CETAK_ULANG' && text.includes('hilang')) || text.includes('hilang');
                const isRekom = group === 'REKOM';

                const noSuratWrapper = document.getElementById('edit-nosuratkehilangan-wrapper');
                const noSuratInput = document.getElementById('edit_nosuratkehilangan');
                const areaWrapper = document.getElementById('edit-area-id-wrapper');

                noSuratWrapper.style.display = isCetakHilang ? '' : 'none';
                if (noSuratInput) {
                    if (isCetakHilang) {
                        noSuratInput.setAttribute('required', 'required');
                    } else {
                        noSuratInput.removeAttribute('required');
                        noSuratInput.value = '';
                    }
                }

                areaWrapper.style.display = isRekom ? '' : 'none';
                if (isRekom) {
                    document.getElementById('edit_area_id').setAttribute('required', 'required');
                } else {
                    document.getElementById('edit_area_id').removeAttribute('required');
                    $('#edit_area_id').val(null).trigger('change');
                }
            }

            jenisSelect.addEventListener('change', toggleEditFields);
            toggleEditFields(); // set initial state on load

            // Use SweetAlert2 if available to show flash messages
            @if(session('success'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: @json(session('success')),
                        timer: 2500,
                        showConfirmButton: false
                    });
                } else {
                    alert(@json(session('success')));
                }
            @endif

            @if(session('error'))
                if (window.Swal) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: @json(session('error')),
                    });
                } else {
                    alert(@json(session('error')));
                }
            @endif

                    // Confirmation when clicking the Save button (prevent accidental submits)
                    try {
                const formSelector = 'form[action="{{ route('pendaftaran.update', $pendaftaran->id) }}"]';
                const pendaftaranForm = document.querySelector(formSelector);
                if (pendaftaranForm) {
                    pendaftaranForm.addEventListener('submit', function (e) {
                        e.preventDefault();
                        // Show confirmation dialog
                        if (window.Swal) {
                            Swal.fire({
                                title: 'Konfirmasi Simpan',
                                text: 'Apakah Anda yakin ingin menyimpan perubahan?',
                                icon: 'warning',
                                showCancelButton: true,
                                confirmButtonColor: '#3085d6',
                                cancelButtonColor: '#d33',
                                confirmButtonText: 'Simpan',
                                cancelButtonText: 'Batal'
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    pendaftaranForm.submit();
                                }
                            });
                        } else {
                            if (confirm('Apakah Anda yakin ingin menyimpan perubahan?')) {
                                pendaftaranForm.submit();
                            }
                        }
                    });
                }
            } catch (err) {
                // Fail silently — do not block form if script errors
                console.error('Form confirmation script error:', err);
            }
        });
    </script>
@endpush