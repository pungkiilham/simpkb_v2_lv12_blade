@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section (style disamakan dgn Laporan Pelayanan/Master — 26 Des 2026) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Memo Internal</h1>
                        <p class="text-sm text-gray-600 mt-0.5">Catatan internal DISHUB Kota Batu — terbit terlihat semua pengguna; lampiran dihapus otomatis 3 bulan setelah due date</p>
                    </div>
                </div>
                @menuPrivilege(41, 'add')
                    <button type="button" onclick="openMemoForm('{{ route('memo.create') }}')"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Memo
                    </button>
                @endmenuPrivilege
            </div>
        </div>

        {{-- Flash success/error (fallback non-AJAX; pola proyek) --}}
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({ icon: 'success', title: @json(session('success')), showConfirmButton: false, timer: 2200 });
                });
            </script>
        @endif
        @if (session('error'))
            <script>
                document.addEventListener('DOMContentLoaded', function () {
                    Swal.fire({ icon: 'error', title: @json(session('error')), showConfirmButton: false, timer: 3000 });
                });
            </script>
        @endif

        <!-- Statistics Cards (pola dashboard; ringkasan = data yang terlihat user ini) -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-3 md:gap-5 mb-4">
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-blue-50 text-blue-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Total Memo</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($summary['total']) }}</h3>
                <p class="text-xs text-gray-400 mt-1">memo tercatat</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-red-50 text-red-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Urgent</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($summary['urgent']) }}</h3>
                <p class="text-xs text-gray-400 mt-1">butuh tindakan segera</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-amber-50 text-amber-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Terlambat</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($summary['terlambat']) }}</h3>
                <p class="text-xs text-gray-400 mt-1">melewati due date</p>
            </div>
            <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-4 md:p-5">
                <div class="flex items-center gap-2.5 mb-3">
                    <div class="p-2 bg-indigo-50 text-indigo-600 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <span class="text-xs md:text-sm font-medium text-gray-500">Jatuh Tempo</span>
                </div>
                <h3 class="text-2xl md:text-3xl font-bold text-gray-800">{{ number_format($summary['jatuh_tempo']) }}</h3>
                <p class="text-xs text-gray-400 mt-1">due ≤ 7 hari ke depan</p>
            </div>
        </div>

        <!-- Filter Section (inline — gaya Laporan Pelayanan/Master Data) -->
        <form action="{{ route('memo.index') }}" method="GET" id="filterMemoForm"
            class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4 flex flex-wrap items-center gap-x-4 gap-y-2">
            <div class="flex items-center gap-2">
                <label for="filter-prioritas" class="text-sm text-gray-600 whitespace-nowrap">Prioritas:</label>
                <select name="prioritas" id="filter-prioritas"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="normal" {{ request('prioritas') === 'normal' ? 'selected' : '' }}>Normal</option>
                    <option value="penting" {{ request('prioritas') === 'penting' ? 'selected' : '' }}>Penting</option>
                    <option value="urgent" {{ request('prioritas') === 'urgent' ? 'selected' : '' }}>Urgent</option>
                </select>
            </div>
            <div class="flex items-center gap-2">
                <label for="filter-ditugaskan" class="text-sm text-gray-600 whitespace-nowrap">Ditugaskan:</label>
                <select name="ditugaskan" id="filter-ditugaskan"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ (string) request('ditugaskan') === (string) $u->id ? 'selected' : '' }}>{{ $u->nama_lengkap ?: $u->username }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex items-center gap-2">
                <label for="filter-status" class="text-sm text-gray-600 whitespace-nowrap">Status:</label>
                <select name="status_due" id="filter-status"
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">Semua</option>
                    <option value="terlambat" {{ request('status_due') === 'terlambat' ? 'selected' : '' }}>Terlambat</option>
                    <option value="jatuh_tempo" {{ request('status_due') === 'jatuh_tempo' ? 'selected' : '' }}>Jatuh Tempo (≤7 hr)</option>
                    <option value="aman" {{ request('status_due') === 'aman' ? 'selected' : '' }}>Aman</option>
                    <option value="selesai" {{ request('status_due') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>
            @if ($canManage)
                <div class="flex items-center gap-2">
                    <label for="filter-memo-status" class="text-sm text-gray-600 whitespace-nowrap">Memo:</label>
                    <select name="status_memo" id="filter-memo-status"
                        class="text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="">Semua</option>
                        <option value="terbit" {{ request('status_memo') === 'terbit' ? 'selected' : '' }}>Terbit</option>
                        <option value="draft" {{ request('status_memo') === 'draft' ? 'selected' : '' }}>Draft</option>
                    </select>
                </div>
            @endif
            <div class="flex items-center gap-2">
                <label for="search-memo" class="sr-only">Cari</label>
                <input type="text" name="search" id="search-memo" value="{{ request('search') }}"
                    placeholder="Cari judul atau isi memo..."
                    class="text-sm border border-gray-200 rounded-lg py-2 px-3 w-56 md:w-64 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    Tampilkan Data
                </button>
                @if (request()->hasAny(['prioritas', 'ditugaskan', 'status_due', 'status_memo', 'search']))
                    <a href="{{ route('memo.index') }}"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Detail Table Section (kartu + header gaya Master/Riwayat) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <div class="flex flex-wrap items-center justify-between gap-2 mb-3">
                <h2 class="text-base md:text-lg font-bold text-gray-800">Daftar Memo</h2>
                <span class="text-sm text-gray-500">{{ number_format($memos->total()) }} record</span>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                        <tr class="bg-gray-50">
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center w-10">No</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Memo</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Prioritas</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left">Ditugaskan</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Due Date</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">Lampiran</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-left whitespace-nowrap">Dibuat</th>
                            <th class="px-2 py-2 text-xs font-medium text-gray-500 uppercase tracking-wider text-center whitespace-nowrap">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse ($memos as $index => $memo)
                            @php $due = $memo->due_status; @endphp
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-2 py-2 text-sm text-gray-500 text-center whitespace-nowrap align-top">
                                    {{ $memos->firstItem() + $index }}
                                </td>
                                <td class="px-2 py-2 text-sm">
                                    <div class="font-medium text-gray-900">
                                        {{ $memo->judul }}
                                        @if ($memo->status === 'draft')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium ml-1 {{ $memo->status_badge_class }}">Draft</span>
                                        @endif
                                    </div>
                                    <div class="text-xs text-gray-500 line-clamp-2 mt-0.5">{{ $memo->isi }}</div>
                                </td>
                                <td class="px-2 py-2 text-sm text-center whitespace-nowrap align-top">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $memo->prioritas_badge_class }}">
                                        {{ $memo->prioritas_label }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-sm text-gray-900 align-top">
                                    @if ($memo->penerima->isNotEmpty())
                                        <div class="max-w-[180px] truncate" title="{{ $memo->tugas_label }}">{{ $memo->tugas_label }}</div>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-2 py-2 text-sm text-center align-top whitespace-nowrap">
                                    <div class="text-gray-900">{{ $memo->due_date?->translatedFormat('d M Y') ?: '-' }}</div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium mt-1 {{ $due['class'] }}">
                                        {{ $due['label'] }}
                                    </span>
                                </td>
                                <td class="px-2 py-2 text-sm align-top">
                                    @php
                                        $aktif = $memo->files->filter(fn ($f) => $f->aktif);
                                        $purged = $memo->files->filter(fn ($f) => !$f->aktif && $f->dihapus_pada);
                                    @endphp
                                    @if ($aktif->isNotEmpty())
                                        <div class="space-y-0.5 max-w-[160px]">
                                            @foreach ($aktif as $f)
                                                @php $fext = strtolower(pathinfo($f->nama, PATHINFO_EXTENSION)); @endphp
                                                @if (in_array($fext, ['jpg', 'jpeg', 'png', 'pdf', 'txt', 'csv'], true))
                                                    {{-- klik = modal preview (rev-3: tanpa button view terpisah) --}}
                                                    <button type="button"
                                                        class="js-file-preview inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs min-w-0"
                                                        data-preview-url="{{ route('memo.file.preview', [$memo->id, $f->id]) }}"
                                                        data-ext="{{ $fext }}" data-nama="{{ $f->nama }}"
                                                        title="Klik untuk preview {{ $f->nama }}">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                        </svg>
                                                        <span class="truncate max-w-[120px]">{{ $f->nama }}</span>
                                                    </button>
                                                @else
                                                    <a href="{{ route('memo.file', [$memo->id, $f->id]) }}"
                                                        class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-xs min-w-0"
                                                        title="Unduh {{ $f->nama }}">
                                                        <svg class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                                        </svg>
                                                        <span class="truncate max-w-[120px]">{{ $f->nama }}</span>
                                                    </a>
                                                @endif
                                            @endforeach
                                        </div>
                                    @elseif ($purged->isNotEmpty())
                                        <span class="text-xs text-gray-400" title="Dihapus otomatis (retensi 3 bulan setelah due date)">
                                            {{ $purged->count() }} dihapus otomatis
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-2 py-2 text-sm align-top whitespace-nowrap">
                                    <div class="text-gray-700">{{ $memo->created_at?->format('d/m/Y H:i') }}</div>
                                    <div class="text-xs text-gray-400">{{ $memo->pembuat?->nama_lengkap ?: $memo->pembuat?->username ?: '-' }}</div>
                                </td>
                                <td class="px-2 py-2 text-sm text-center align-top whitespace-nowrap">
                                    <div class="inline-flex items-center gap-1">
                                        <button type="button" onclick="openMemoDetail({{ $memo->id }})"
                                            class="p-1.5 text-blue-600 hover:bg-blue-50 rounded-lg" title="Lihat">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                        </button>
                                        @menuPrivilege(41, 'edit')
                                            <button type="button" onclick="openMemoForm('{{ route('memo.edit', $memo->id) }}')"
                                                class="p-1.5 text-emerald-600 hover:bg-emerald-50 rounded-lg" title="Ubah">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>
                                            <form method="POST" action="{{ route('memo.selesai', $memo->id) }}" class="inline js-form-selesai"
                                                data-judul="{{ $memo->judul }}" data-mode="{{ $memo->selesai_pada ? 'batal' : 'selesai' }}">
                                                @csrf
                                                <button type="submit"
                                                    class="p-1.5 rounded-lg {{ $memo->selesai_pada ? 'text-gray-400 hover:text-gray-600' : 'text-emerald-600 hover:bg-emerald-50' }}"
                                                    title="{{ $memo->selesai_pada ? 'Batalkan selesai' : 'Tandai selesai' }}">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                    </svg>
                                                </button>
                                            </form>
                                            <form method="POST" action="{{ route('memo.destroy', $memo->id) }}" class="inline js-form-hapus"
                                                data-judul="{{ $memo->judul }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="p-1.5 text-red-600 hover:bg-red-50 rounded-lg" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        @endmenuPrivilege
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-gray-500">
                                    <div class="flex flex-col items-center gap-2">
                                        <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                        </svg>
                                        <span>Belum ada memo{{ request()->hasAny(['prioritas', 'ditugaskan', 'status_due', 'status_memo', 'search']) ? ' yang cocok dengan filter.' : '.' }}</span>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Pagination + baris/halaman (dipindah ke bawah — filter atas cukup 1
             row, 26 Des 2026; select auto-submit, filter aktif ikut terbawa) -->
        <div class="flex flex-wrap items-center justify-between gap-2 mt-4">
            <form method="GET" action="{{ route('memo.index', request()->except('per_page')) }}"
                class="flex items-center gap-2 text-sm text-gray-600">
                <label for="per_page_bottom" class="whitespace-nowrap">Baris per halaman:</label>
                <select name="per_page" id="per_page_bottom" onchange="this.form.submit()"
                    class="text-sm border border-gray-200 rounded-lg py-1.5 px-2 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="25" {{ $perPage == 25 ? 'selected' : '' }}>25</option>
                    <option value="50" {{ $perPage == 50 ? 'selected' : '' }}>50</option>
                    <option value="100" {{ $perPage == 100 ? 'selected' : '' }}>100</option>
                </select>
            </form>
            @if ($memos->hasPages())
                <div>{{ $memos->links() }}</div>
            @endif
        </div>
    </div>

    {{-- Root modal (detail + form create/edit — fetch partial) --}}
    <div id="memoModalRoot"></div>

    <script>
        function showMemoLoading(label) {
            document.getElementById('memoModalRoot').innerHTML =
                '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-gray-600 shadow-xl">' + label + '</div></div>';
            document.body.style.overflow = 'hidden';
        }
        function closeMemoModal() {
            document.getElementById('memoModalRoot').innerHTML = '';
            document.body.style.overflow = '';
        }
        function fetchMemoPartial(url, labelLoading) {
            showMemoLoading(labelLoading);
            fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' }, credentials: 'same-origin' })
                .then(function (r) { if (!r.ok) throw new Error(r.status); return r.text(); })
                .then(function (html) { document.getElementById('memoModalRoot').innerHTML = html; })
                .catch(function () {
                    document.getElementById('memoModalRoot').innerHTML =
                        '<div class="fixed inset-0 z-50 flex items-center justify-center" style="background-color:rgba(0,0,0,.5);"><div class="bg-white rounded-lg px-6 py-4 text-sm text-red-600 shadow-xl">Gagal memuat — coba lagi.</div></div>';
                });
        }
        function openMemoDetail(id) { fetchMemoPartial('{{ url("memo") }}/' + encodeURIComponent(id), 'Memuat memo…'); }
        function openMemoForm(url) { fetchMemoPartial(url, 'Memuat form…'); }

        // ===== Preview lampiran (26 Des 2026) — gambar/pdf/txt/csv di-render di
        // modal (img/iframe). Data lewat dataset (BUKAN interpolated ke atribut
        // blade — nama file bisa mengandung quote). Listener delegated (modal
        // di-inject dinamis). Office (doc/xls/ppt) tidak dipreview — hanya unduh.
        function escAttr(s) {
            return String(s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
        }
        function openFilePreview(url, ext, nama) {
            var root = document.getElementById('memoModalRoot');
            var isImg = ['jpg', 'jpeg', 'png'].indexOf(ext) >= 0;
            var body = isImg
                ? '<img src="' + url + '" alt="' + escAttr(nama) + '" class="block mx-auto max-w-full max-h-[65vh] rounded-lg">'
                : '<iframe src="' + url + '" class="w-full h-[65vh] rounded-lg border border-gray-200 bg-white" title="' + escAttr(nama) + '"></iframe>';
            var dlUrl = url.replace(/\/preview$/, '');
            root.innerHTML = '<div class="fixed inset-0 z-50 flex items-center justify-center p-3 md:p-6" style="background-color:rgba(0,0,0,.5);" onclick="if (event.target === this) closeMemoModal()">' +
                '<div class="bg-white rounded-xl shadow-2xl w-full max-w-3xl flex flex-col max-h-[90vh]">' +
                '<div class="flex items-center justify-between gap-3 px-4 py-3 border-b border-gray-200">' +
                '<h3 class="text-sm md:text-base font-bold text-gray-800 truncate">Preview — ' + escAttr(nama) + '</h3>' +
                '<div class="flex items-center gap-2 shrink-0">' +
                '<a href="' + dlUrl + '" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-white bg-green-600 rounded-lg hover:bg-green-700">Unduh</a>' +
                '<button type="button" onclick="closeMemoModal()" class="text-gray-400 hover:text-gray-600" title="Tutup">' +
                '<svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>' +
                '</button></div></div>' +
                '<div class="p-3 md:p-4 bg-gray-50 rounded-b-xl overflow-auto">' + body + '</div>' +
                '</div></div>';
            document.body.style.overflow = 'hidden';
        }
        document.addEventListener('click', function (e) {
            var btn = e.target.closest ? e.target.closest('.js-file-preview') : null;
            if (!btn) return;
            e.preventDefault();
            openFilePreview(btn.dataset.previewUrl, btn.dataset.ext, btn.dataset.nama);
        });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeMemoModal(); });

        // Submit form modal via AJAX (FormData + X-Requested-With); 422 → error di modal;
        // sukses → tutup + Swal + reload list.
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (!form.matches('#memoModalRoot form[data-ajax]')) return;
            e.preventDefault();
            var btn = form.querySelector('button[type="submit"]');
            var labelAsli = btn ? btn.innerHTML : '';
            if (btn) { btn.disabled = true; btn.innerHTML = 'Menyimpan…'; }
            var fd = new FormData(form);
            fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                body: fd,
                credentials: 'same-origin'
            }).then(function (r) {
                return r.json().catch(function () { return null; }).then(function (j) { return { status: r.status, json: j }; });
            }).then(function (res) {
                if (res.status === 422 && res.json && res.json.errors) {
                    var html = '<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm"><ul class="list-disc list-inside space-y-0.5">';
                    Object.keys(res.json.errors).forEach(function (k) {
                        res.json.errors[k].forEach(function (m) { html += '<li>' + m + '</li>'; });
                    });
                    html += '</ul></div>';
                    var box = document.getElementById('memoFormErrors');
                    if (box) { box.innerHTML = html; box.classList.remove('hidden'); }
                    box && box.scrollIntoView({ behavior: 'smooth', block: 'center' });
                } else if (res.json && res.json.ok) {
                    closeMemoModal();
                    Swal.fire({ icon: 'success', title: res.json.message, showConfirmButton: false, timer: 1600 }).then(function () { location.reload(); });
                    return;
                } else {
                    var msg = (res.json && res.json.message) || ('Gagal menyimpan (status ' + res.status + ').');
                    var box2 = document.getElementById('memoFormErrors');
                    if (box2) {
                        box2.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">' + msg + '</div>';
                        box2.classList.remove('hidden');
                    }
                }
            }).catch(function () {
                var box3 = document.getElementById('memoFormErrors');
                if (box3) {
                    box3.innerHTML = '<div class="bg-red-50 border border-red-200 text-red-700 rounded-lg p-3 text-sm">Gagal menyimpan — periksa koneksi/server.</div>';
                    box3.classList.remove('hidden');
                }
            }).finally(function () {
                if (btn) { btn.disabled = false; btn.innerHTML = labelAsli; }
            });
        });

        // ===== Verifikasi 2 LANGKAH utk aksi penting (owner 26 Des 2026 —
        // cegah klik salah): HAPUS = konfirmasi + WAJIB KETIK "HAPUS";
        // TANDAI/BATAL SELESAI = konfirmasi + konfirmasi final.
        // data-judul (BUKAN directive blade di atribut — quote memotong atribut).
        function duaLangkahHapus(form, judul) {
            Swal.fire({
                icon: 'warning',
                title: 'Hapus Memo?',
                html: 'Memo <b>"' + judul + '"</b> beserta lampirannya akan dihapus permanen.',
                showCancelButton: true,
                confirmButtonText: 'Lanjutkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626'
            }).then(function (r1) {
                if (!r1.isConfirmed) return;
                Swal.fire({
                    icon: 'error',
                    title: 'Yakin benar-benar hapus?',
                    html: 'Tindakan ini <b>tidak dapat dibatalkan</b>.<br>Ketik <b>HAPUS</b> untuk mengonfirmasi penghapusan memo "<b>' + judul + '</b>".',
                    showCancelButton: true,
                    confirmButtonText: 'Hapus Permanen',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: '#dc2626',
                    input: 'text',
                    inputPlaceholder: 'Ketik HAPUS di sini',
                    inputValidator: function (value) {
                        // return string = error (tombol confirm tetap disabled);
                        // undefined/null = valid.
                        return String(value).trim() !== 'HAPUS'
                            ? 'Ketik HAPUS (huruf besar semua) untuk konfirmasi.'
                            : undefined;
                    }
                }).then(function (r2) {
                    if (r2.isConfirmed) form.submit();
                });
            });
        }

        function duaLangkahSelesai(form, judul, mode) {
            var selesai = mode !== 'batal';
            var warna = selesai ? '#059669' : '#6b7280';
            Swal.fire({
                icon: 'question',
                title: selesai ? 'Tandai selesai?' : 'Batalkan selesai?',
                html: selesai
                    ? 'Memo <b>"' + judul + '"</b> ditandai selesai — tidak lagi dihitung terlambat/jatuh tempo.'
                    : 'Memo <b>"' + judul + '"</b> kembali berstatus aktif — bisa terhitung terlambat lagi.',
                showCancelButton: true,
                confirmButtonText: selesai ? 'Tandai Selesai' : 'Batalkan',
                cancelButtonText: 'Batal',
                confirmButtonColor: warna
            }).then(function (r1) {
                if (!r1.isConfirmed) return;
                Swal.fire({
                    icon: 'warning',
                    title: 'Yakin?',
                    html: selesai
                        ? 'Konfirmasi: tandai "<b>' + judul + '</b>" sebagai selesai.'
                        : 'Konfirmasi: batalkan status selesai "<b>' + judul + '</b>".',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Lanjutkan',
                    cancelButtonText: 'Batal',
                    confirmButtonColor: warna
                }).then(function (r2) {
                    if (r2.isConfirmed) form.submit();
                });
            });
        }

        // Delegated (menangkap form statis list + form partial modal yang di-inject)
        document.addEventListener('submit', function (e) {
            var form = e.target;
            if (form.matches('form.js-form-hapus')) {
                e.preventDefault();
                duaLangkahHapus(form, form.dataset.judul || '');
            } else if (form.matches('form.js-form-selesai')) {
                e.preventDefault();
                duaLangkahSelesai(form, form.dataset.judul || '', form.dataset.mode || 'selesai');
            }
        });

        // ===== Sinkronisasi penugasan dlm form modal (rev-4: by role/user/
        // semua orang). Centang role = semua user aktif role itu ikut
        // ter-centang (snapshot saat simpan dilakukan server). Listener
        // delegated — form modal di-inject dinamis.
        function syncTugasSemuaOrang() {
            var box = document.getElementById('tugas-semua-orang');
            if (!box) return;
            var all = document.querySelectorAll('#memoModalRoot .js-user-cb');
            var checked = document.querySelectorAll('#memoModalRoot .js-user-cb:checked');
            box.checked = all.length > 0 && all.length === checked.length;
        }
        document.addEventListener('change', function (e) {
            var t = e.target;
            if (!t.matches || !t.closest('#memoModalRoot')) return;
            if (t.matches('.js-role-cb')) {
                var rid = t.getAttribute('data-role');
                var cbs = document.querySelectorAll('#memoModalRoot .js-user-cb[data-role="' + rid + '"]');
                for (var i = 0; i < cbs.length; i++) { cbs[i].checked = t.checked; }
                syncTugasSemuaOrang();
            } else if (t.matches('.js-user-cb')) {
                syncTugasSemuaOrang();
            } else if (t.id === 'tugas-semua-orang') {
                var allU = document.querySelectorAll('#memoModalRoot .js-user-cb');
                var allR = document.querySelectorAll('#memoModalRoot .js-role-cb');
                for (var j = 0; j < allU.length; j++) { allU[j].checked = t.checked; }
                for (var k = 0; k < allR.length; k++) { allR[k].checked = t.checked; }
            }
        });
    </script>
@endsection
