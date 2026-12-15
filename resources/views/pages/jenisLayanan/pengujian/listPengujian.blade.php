@extends('layouts.admin')

@push('styles')
<style>
    @keyframes spin {
        from {
            transform: rotate(0deg);
        }

        to {
            transform: rotate(360deg);
        }
    }

    .animate-spin {
        animation: spin 1s linear infinite;
    }

    .sync-loading {
        pointer-events: none;
        opacity: 0.75;
    }

    #global-sync-message {
        animation: slideInRight 0.3s ease-out;
    }

    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }

        to {
            transform: translateX(0);
            opacity: 1;
        }
    }
</style>
<meta name="csrf-token" content="{{ csrf_token() }}">
@endpush

@section('content')
<div class="p-3 md:p-4 max-w-full">
    <!-- Header Section -->
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-4">
            <div class="flex items-center">
                <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">
                        {{ $pageTitle ?? 'List Pengujian (Baru, Berkala, Numpang Masuk)' }}
                    </h1>
                    <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 mt-1 text-sm text-gray-600">
                        <div class="flex items-center gap-2">
                            <span class="font-medium">Total:</span>
                            <span>{{ $total ?? 0 }} Pengujian</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lulus:
                                {{ $lulus ?? 0 }}</span>
                            <span
                                class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Tidak
                                Lulus: {{ $tidakLulus ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ URL::to('/') }}/pendaftaran"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Tambah Baru
                </a>
            </div>
        </div>
    </div>

    @if (session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Sukses!</strong>
        <span class="block sm:inline">{{ session('success') }}</span>
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
        <strong class="font-bold">Error!</strong>
        <span class="block sm:inline">{{ session('error') }}</span>
    </div>
    @endif

    <!-- Main Content -->
    <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
        <!-- Tools Section -->
        <form method="GET" class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3 mb-4">
            <input type="hidden" name="group" value="{{ $group ?? \App\Models\Constant::PENGUJIAN }}">
            <div class="flex flex-wrap items-center gap-3">
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Cari:</label>
                    <input type="text" name="search" value="{{ request('search') }}"
                        placeholder="Nama / No. Pol / No. Uji"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20 w-48">
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Tanggal:</label>
                    <input type="date" name="tanggal" value="{{ $tanggalFilter ?? \Carbon\Carbon::today()->toDateString() }}"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Layanan:</label>
                    <select name="layanan" id="layanan"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all">Semua</option>
                        @if(isset($jenisPengujians) && $jenisPengujians->count())
                        @foreach($jenisPengujians as $jp)
                        <option value="{{ $jp->id }}" {{ (string) request('layanan', 'all') === (string) $jp->id ? 'selected' : '' }}>{{ $jp->name }}</option>
                        @endforeach
                        @else
                        <option value="baru">Baru</option>
                        <option value="berkala">Berkala</option>
                        <option value="numpang">Numpang Masuk</option>
                        @endif
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <label class="text-sm text-gray-600">Status:</label>
                    <select name="status"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="all" {{ request('status', 'all') === 'all' ? 'selected' : '' }}>Semua</option>
                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Uji</option>
                        <option value="3" {{ request('status') === '3' ? 'selected' : '' }}>Berlangsung</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu Persetujuan</option>
                        <option value="2" {{ request('status') === '2' ? 'selected' : '' }}>Lulus</option>
                        <option value="1" {{ request('status') === '1' ? 'selected' : '' }}>Tidak Lulus</option>
                    </select>
                </div>
            </div>

            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                    <!-- Filter Icon -->
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2a1 1 0 01-.293.707L15 14.414V19a1 1 0 01-.553.894l-4 2A1 1 0 019 21v-6.586L3.293 6.707A1 1 0 013 6V4z" />
                    </svg>
                    Filter
                </button>

                <a href="{{ route('listpengujian', ['group' => $group ?? \App\Models\Constant::PENGUJIAN]) }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 transition-all">
                    Reset
                </a>
            </div>
        </form>

        <!-- Table -->
        <div class="overflow-x-auto -mx-3 md:-mx-4">
            <div class="inline-block min-w-full align-middle">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                No</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">
                                Nama Pemilik</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                No. Pol / Uji</th>
                            <th
                                class="hidden md:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Jenis Kendaraan</th>
                            <th
                                class="hidden lg:table-cell px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Pengujian</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Status</th>
                            <th
                                class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">
                                Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @php
                        $startIndex = 0;
                        if (isset($pengujians) && method_exists($pengujians, 'currentPage') && method_exists($pengujians, 'perPage')) {
                        $startIndex = ($pengujians->currentPage() - 1) * $pengujians->perPage();
                        }
                        @endphp
                        @forelse($pengujians as $index => $p)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                {{ $startIndex + $index + 1 }}
                            </td>
                            <td class="px-2 py-2 text-sm text-gray-900">
                                <div class="flex flex-col">
                                    <span
                                        class="font-medium">{{ optional(optional($p->pendaftaran)->kendaraan)->nama_pemilik ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-2 py-2 text-sm text-gray-900">
                                <div class="flex flex-col space-y-1 text-center">
                                    <span>{{ optional(optional($p->pendaftaran)->kendaraan)->nomor_kendaraan ?? '-' }}</span>
                                    <span>{{ optional(optional($p->pendaftaran)->kendaraan)->nomor_uji ?? '-' }}</span>
                                </div>
                            </td>
                            <td
                                class="hidden md:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                {{ optional(optional($p->pendaftaran)->jenisKendaraan)->name ?? '-' }}
                            </td>
                            <td
                                class="hidden lg:table-cell px-2 py-2 text-sm text-gray-900 text-center whitespace-nowrap">
                                {{ optional(optional($p->pendaftaran)->jenisPengujian)->name ?? '-' }}
                            </td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                @php
                                $status = $p->hasil_pengujian ?? null;
                                $hasPic = $p->pic_pra_uji || $p->pic_uji_emisi || $p->pic_uji_pit_lift || $p->pic_uji_lampu || $p->pic_uji_rem || $p->pic_uji_kuncup || $p->pic_uji_speedo;
                                @endphp
                                {{-- Baris 1: Status Pengujian --}}
                                <div class="mb-1">
                                    @if($status == 2)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Lulus</span>
                                    @elseif($status == 1)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">Tidak Lulus</span>
                                    @elseif($hasPic)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Berlangsung</span>
                                    @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">Belum Uji</span>
                                    @endif
                                </div>
                                {{-- Baris 2: Status Approval / Cetak --}}
                                @php
                                $dp = $p->dataPengujian;
                                $sudahCetak = $dp && (int)$dp->cetaksukses === 1;
                                $sudahApproval = $dp && !$sudahCetak && (int)$dp->status_exam_id === 1;
                                @endphp
                                <div>
                                    @if($sudahCetak)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">Sudah Cetak</span>
                                    @elseif($sudahApproval)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">Sudah Approval</span>
                                    @else
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Belum Approval</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-2 py-2 text-sm text-center whitespace-nowrap">
                                <div class="flex justify-center items-center space-x-2">
                                    @if($p->hasil_pengujian == 3)
                                    @menuPrivilege(12, 'edit')
                                    <a href="{{ route('pengujian.edit', $p->id) }}?group={{ $group ?? request('group') }}&layanan={{ request('layanan', 'all') }}&status={{ request('status', 'all') }}"
                                        class="text-emerald-600 hover:text-emerald-800" title="Ubah">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>
                                    @endmenuPrivilege
                                    @endif
                                    <a href="{{ route('pengujian.show', $p->id) }}?group={{ $group ?? request('group') }}&layanan={{ request('layanan', 'all') }}&status={{ request('status', 'all') }}"
                                        class="text-blue-600 hover:text-blue-800" title="Lihat">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                    </a>
                                    @if($p->hasil_pengujian == 1)
                                    @menuPrivilege(12, 'export')
                                    <a href="{{ route('pengujian.exportBap', $p->id) }}?group={{ $group ?? request('group') }}&layanan={{ request('layanan', 'all') }}&status={{ request('status', 'all') }}"
                                        class="text-emerald-600 hover:text-emerald-800" title="Cetak" target="_blank"
                                        rel="noopener">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M6.72 13.829c-.24.03-.48.062-.72.096m.72-.096a42.415 42.415 0 0 1 10.56 0m-10.56 0L6.34 18m10.94-4.171c.24.03.48.062.72.096m-.72-.096L17.66 18m0 0 .229 2.523a1.125 1.125 0 0 1-1.12 1.227H7.231c-.662 0-1.18-.568-1.12-1.227L6.34 18m11.318 0h1.091A2.25 2.25 0 0 0 21 15.75V9.456c0-1.081-.768-2.015-1.837-2.175a48.055 48.055 0 0 0-1.913-.247M6.34 18H5.25A2.25 2.25 0 0 1 3 15.75V9.456c0-1.081.768-2.015 1.837-2.175a48.041 48.041 0 0 1 1.913-.247m10.5 0a48.536 48.536 0 0 0-10.5 0m10.5 0V3.375c0-.621-.504-1.125-1.125-1.125h-8.25c-.621 0-1.125.504-1.125 1.125v3.659M18 10.5h.008v.008H18V10.5Zm-3 0h.008v.008H15V10.5Z" />
                                        </svg>
                                    </a>
                                    @endmenuPrivilege

                                    @elseif($p->hasil_pengujian == 2)
                                    <a href="#" onclick="confirmSync('{{ $p->id }}')"
                                        class="text-red-600 hover:text-red-800" title="Sinkron">
                                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" />
                                        </svg>
                                    </a>

                                    <form id="sync-form-{{ $p->id }}" action="{{ route('pengujian.sync') }}"
                                        method="POST" style="display: none;">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $p->id }}">
                                    </form>
                                    @endif

                                    {{-- Cancel Verifikasi Button (jika sudah diverifikasi) --}}
                                    @if(!empty($p->pic_verifikator))
                                    <!-- <a href="#" onclick="confirmCancelVerifikasi('{{ $p->id }}')"
                                                    class="text-orange-600 hover:text-orange-800" title="Batal Verifikasi">
                                                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2"
                                                        stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M9 15 3 9m0 0 6-6M3 9h12a6 6 0 0 1 0 12h-3" />
                                                    </svg>
                                                </a> -->
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-sm text-gray-500">No pengujian found for
                                selected filters.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination -->
        <div class="flex items-center justify-between mt-4">
            <div class="flex items-center">
                <label class="text-sm text-gray-600 mr-2">Baris per halaman:</label>
                @if(is_object($pengujians) && method_exists($pengujians, 'perPage'))
                <form id="perPageForm" method="get" class="inline-block">
                    <input type="hidden" name="group" value="{{ $group ?? \App\Models\Constant::PENGUJIAN }}">
                    <input type="hidden" name="layanan" value="{{ request('layanan', 'all') }}">
                    <input type="hidden" name="status" value="{{ request('status', 'all') }}">
                    <select name="per_page" onchange="document.getElementById('perPageForm').submit()"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @foreach([25, 50, 100] as $n)
                        <option value="{{ $n }}" {{ $pengujians->perPage() == $n ? 'selected' : '' }}>{{ $n }}</option>
                        @endforeach
                    </select>
                </form>
                @else
                <select
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option>25</option>
                    <option>50</option>
                    <option>100</option>
                </select>
                @endif
            </div>
            <div class="flex items-center space-x-2">
                @if(is_object($pengujians) && method_exists($pengujians, 'links'))
                <div class="text-sm text-gray-500">{!! $pengujians->withQueryString()->links() !!}</div>
                @else
                <button
                    class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50"
                    disabled>
                    Previous
                </button>
                <div class="text-sm text-gray-500">Page 1 of 1</div>
                <button
                    class="px-3 py-1 text-sm text-gray-500 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 disabled:opacity-50"
                    disabled>
                    Next
                </button>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function confirmSync(id) {
        const submitSync = () => {
            // Show loading state
            showSyncLoading(id);

            const form = document.getElementById('sync-form-' + id);
            if (form) form.submit();
        };

        // Use SweetAlert2 if available
        if (window.Swal) {
            Swal.fire({
                title: 'Konfirmasi Sinkron',
                text: 'Apakah Anda yakin ingin sinkron ulang data pengujian ini? Proses ini dapat memakan waktu beberapa menit.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Ya, Sinkron',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    submitSync();
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin sinkron ulang data pengujian ini? Proses ini dapat memakan waktu beberapa menit.')) {
                submitSync();
            }
        }
    }

    function showSyncLoading(id) {
        // Find the sync button
        const syncButton = document.querySelector(`[onclick="confirmSync('${id}')"]`);
        if (syncButton) {
            // Save original content
            syncButton.setAttribute('data-original-content', syncButton.innerHTML);
            syncButton.setAttribute('data-original-onclick', syncButton.getAttribute('onclick'));

            // Update to loading state
            syncButton.innerHTML = `
                                <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                            `;
            syncButton.removeAttribute('onclick');
            syncButton.style.pointerEvents = 'none';
            syncButton.title = 'Sedang memproses...';
            syncButton.classList.add('opacity-75');

            // Show global loading message
            showGlobalMessage('Sedang memproses sinkronisasi data... Mohon tunggu beberapa menit.', 'info');
        }
    }

    function showGlobalMessage(message, type = 'info') {
        // Remove existing message if any
        const existingMessage = document.getElementById('global-sync-message');
        if (existingMessage) {
            existingMessage.remove();
        }

        // Create new message
        const messageDiv = document.createElement('div');
        messageDiv.id = 'global-sync-message';

        let bgColor = 'bg-blue-100 border-blue-400 text-blue-700';
        let iconSvg = `
                            <svg class="w-5 h-5 mr-2 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        `;

        if (type === 'success') {
            bgColor = 'bg-green-100 border-green-400 text-green-700';
            iconSvg = `
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            `;
        }
        if (type === 'error') {
            bgColor = 'bg-red-100 border-red-400 text-red-700';
            iconSvg = `
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            `;
        }

        messageDiv.className = `fixed top-4 right-4 ${bgColor} border px-4 py-3 rounded-lg shadow-lg z-50 max-w-md`;
        messageDiv.innerHTML = `
                            <div class="flex items-start">
                                ${iconSvg}
                                <div class="flex-1">
                                    <span class="text-sm font-medium block">${message}</span>
                                    ${type === 'info' ? `
                                        <div class="mt-2">
                                            <div class="bg-blue-200 rounded-full h-2">
                                                <div class="bg-blue-600 h-2 rounded-full animate-pulse" style="width: 70%"></div>
                                            </div>
                                            <span class="text-xs text-blue-600 mt-1 block">Estimasi: 2-5 menit</span>
                                        </div>
                                    ` : ''}
                                </div>
                                ${type !== 'info' ? `
                                    <button onclick="this.parentElement.parentElement.remove()" class="ml-2 text-gray-400 hover:text-gray-600">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                ` : ''}
                            </div>
                        `;

        document.body.appendChild(messageDiv);

        // Auto remove after some time if not info type
        if (type !== 'info') {
            setTimeout(() => {
                if (document.getElementById('global-sync-message')) {
                    messageDiv.remove();
                }
            }, 7000);
        }
    }

    // Handle page visibility change to detect if user returns to page
    document.addEventListener('visibilitychange', function() {
        if (!document.hidden) {
            // User returned to page, check if sync is still processing
            const loadingButtons = document.querySelectorAll('[data-original-content]');
            if (loadingButtons.length > 0) {
                // Still have loading buttons, show message
                showGlobalMessage('Proses sinkronisasi mungkin masih berjalan. Halaman akan refresh otomatis setelah selesai.', 'info');
            }
        }
    });

    // Auto refresh page every 30 seconds if there's a loading sync button
    setInterval(function() {
        const loadingButtons = document.querySelectorAll('[data-original-content]');
        if (loadingButtons.length > 0) {
            // Check if we should refresh by making a simple request
            fetch(window.location.href, {
                    method: 'HEAD'
                })
                .then(() => {
                    // If server responds normally, refresh the page
                    window.location.reload();
                })
                .catch(() => {
                    // If there's an error, show message
                    showGlobalMessage('Proses masih berjalan... Mohon bersabar.', 'info');
                });
        }
    }, 30000); // Check every 30 seconds

    // Function to confirm cancel verifikasi
    function confirmCancelVerifikasi(id) {
        if (window.Swal) {
            Swal.fire({
                title: 'Konfirmasi Batal Verifikasi',
                text: 'Apakah Anda yakin ingin membatalkan verifikasi pengujian ini? Status akan kembali ke "Belum/Berlangsung".',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Batalkan',
                cancelButtonText: 'Tidak'
            }).then((result) => {
                if (result.isConfirmed) {
                    cancelVerifikasi(id);
                }
            });
        } else {
            if (confirm('Apakah Anda yakin ingin membatalkan verifikasi pengujian ini?')) {
                cancelVerifikasi(id);
            }
        }
    }

    // Function to cancel verifikasi via AJAX
    function cancelVerifikasi(id) {
        // Get CSRF token from Laravel
        const token = '{{ csrf_token() }}';

        // Show loading
        if (window.Swal) {
            Swal.fire({
                title: 'Memproses...',
                text: 'Sedang membatalkan verifikasi',
                allowOutsideClick: false,
                allowEscapeKey: false,
                didOpen: () => {
                    Swal.showLoading();
                }
            });
        }

        // Send AJAX request
        fetch('{{ route("pengujian.cancel_sync") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    id: id
                })
            })
            .then(response => response.json())
            .then(data => {
                if (window.Swal) {
                    Swal.fire({
                        title: 'Berhasil!',
                        text: data.message || 'Verifikasi berhasil dibatalkan',
                        icon: 'success',
                        confirmButtonColor: '#3085d6'
                    }).then(() => {
                        // Reload page after success
                        window.location.reload();
                    });
                } else {
                    alert(data.message || 'Verifikasi berhasil dibatalkan');
                    window.location.reload();
                }
            })
            .catch(error => {
                console.error('Error:', error);
                if (window.Swal) {
                    Swal.fire({
                        title: 'Gagal!',
                        text: 'Terjadi kesalahan saat membatalkan verifikasi',
                        icon: 'error',
                        confirmButtonColor: '#d33'
                    });
                } else {
                    alert('Terjadi kesalahan saat membatalkan verifikasi');
                }
            });
    }
</script>
@endpush