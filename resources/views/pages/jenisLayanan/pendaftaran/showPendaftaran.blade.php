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
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Detail Pendaftaran</h1>
                        <p class="text-sm text-gray-600 mt-1">Halaman hanya menampilkan data pendaftaran secara readonly</p>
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

        <!-- Readonly Details -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pemilik</label>
                                <input type="text"
                                    value="{{ $pendaftaran->nama_pemilik ?? $pendaftaran->kendaraan?->nama_pemilik ?? '' }}"
                                    readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor KTP</label>
                                <input type="text" value="{{ $pendaftaran->kendaraan->nomor_identitas ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Pemilik</label>
                                <textarea readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2"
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

                    <!-- Right Column: Data Kendaraan -->
                    <div class="">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">2. Data Kendaraan</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Polisi</label>
                                <input type="text" value="{{ $pendaftaran->kendaraan?->nomor_kendaraan ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Mesin</label>
                                <input type="text" value="{{ $pendaftaran->kendaraan?->nomor_mesin ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kendaraan</label>
                                <input type="text" value="{{ optional($pendaftaran->jenisKendaraan)->name ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Mati Uji</label>
                                <input type="date"
                                    value="{{ optional($pendaftaran->tanggal_mati_uji)->format('Y-m-d') ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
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
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Layanan</label>
                                <input type="text" value="{{ optional($pendaftaran->jenisPengujian)->name ?? '' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Pengujian</label>
                                <input type="date" value="{{ optional($pendaftaran->tanggal_uji)->format('Y-m-d') ?? '' }}"
                                    readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            @if($pendaftaran->nosuratkehilangan)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Surat Kehilangan</label>
                                <input type="text" value="{{ $pendaftaran->nosuratkehilangan }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            @endif
                            @if($pendaftaran->area_id && $pendaftaran->dataArea)
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Daerah Tujuan</label>
                                <input type="text" value="{{ $pendaftaran->dataArea->area_code }} - {{ $pendaftaran->dataArea->area_name }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            @endif
                        </div>
                    </div>

                    <!-- Right Column: Data Lainnya -->
                    <div class="pb-4">
                        <div
                            class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1 mb-4">
                            <h2 class="text-lg font-bold text-white">5. Data Lainnya</h2>
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Kartu</label>
                                <input type="text" value="{{ $pendaftaran->ganti_kartu ? 'Ya' : 'Tidak' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Dikuasakan</label>
                                <input type="text" value="{{ $pendaftaran->dikuasakan ? 'Ya' : 'Tidak' }}" readonly
                                    class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status Pendaftaran</label>
                                <input type="text"
                                    value="{{ $pendaftaran->status_pendaftaran === 1 ? 'Diterima' : ($pendaftaran->status_pendaftaran === 0 ? 'Ditolak' : 'Menunggu') }}"
                                    readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2">
                            </div>
                            <div class="md:col-span-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Ditolak</label>
                                <textarea readonly class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 py-1 px-2"
                                    rows="2">{{ $pendaftaran->keterangan_ditolak ?? '' }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection