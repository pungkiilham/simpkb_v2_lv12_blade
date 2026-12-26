@extends('layouts.admin')

@php
    $isEdit = $memo !== null;
@endphp

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        <!-- Header Section (style disamakan dgn Laporan Pelayanan/Master) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">{{ $isEdit ? 'Ubah Memo' : 'Tambah Memo' }}</h1>
                        <p class="text-sm text-gray-600 mt-0.5">Memo internal — terlihat semua pengguna; lampiran dihapus otomatis 3 bulan setelah due date</p>
                    </div>
                </div>
                <a href="{{ route('memo.index') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 rounded-xl p-3 md:p-4 mb-4 text-sm">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" enctype="multipart/form-data"
            action="{{ $isEdit ? route('memo.update', $memo->id) : route('memo.store') }}"
            class="bg-white rounded-xl shadow-lg p-4 md:p-6 max-w-3xl space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Memo <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="judul" value="{{ old('judul', $memo->judul ?? '') }}" maxlength="200" required
                    placeholder="Contoh: Rapat persiapan auditinternal Senin depan"
                    class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div>
                <label for="isi" class="block text-sm font-medium text-gray-700 mb-1">Isi Memo <span class="text-red-500">*</span></label>
                <textarea name="isi" id="isi" rows="6" required
                    placeholder="Tulis memo di sini..."
                    class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('isi', $memo->isi ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label for="prioritas" class="block text-sm font-medium text-gray-700 mb-1">Prioritas <span class="text-red-500">*</span></label>
                    <select name="prioritas" id="prioritas" required
                        class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="penting" {{ old('prioritas', $memo->prioritas ?? 'penting') === 'penting' ? 'selected' : '' }}>Penting</option>
                        <option value="kritis" {{ old('prioritas', $memo->prioritas ?? '') === 'kritis' ? 'selected' : '' }}>Kritis</option>
                    </select>
                    <p class="text-xs text-gray-400 mt-1">Kritis = butuh tindakan segera (badge merah).</p>
                </div>
                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700 mb-1">Due Date <span class="text-red-500">*</span></label>
                    <input type="date" name="due_date" id="due_date" required
                        value="{{ old('due_date', $isEdit ? $memo->due_date?->format('Y-m-d') : '') }}"
                        class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <p class="text-xs text-gray-400 mt-1">Lampiran dihapus otomatis 3 bulan setelah due date.</p>
                </div>
            </div>

            <div>
                <label for="ditugaskan_ke" class="block text-sm font-medium text-gray-700 mb-1">Ditugaskan kepada</label>
                <select name="ditugaskan_ke" id="ditugaskan_ke"
                    class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                    <option value="">— Tanpa tugas spesifik (untuk semua) —</option>
                    @foreach ($users as $u)
                        <option value="{{ $u->id }}" {{ (string) old('ditugaskan_ke', $memo?->ditugaskan_ke) === (string) $u->id ? 'selected' : '' }}>
                            {{ $u->nama_lengkap ?: $u->username }} ({{ $u->username }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="lampiran" class="block text-sm font-medium text-gray-700 mb-1">Lampiran</label>
                @if ($isEdit && $memo->lampiran_path)
                    <div class="flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                        </svg>
                        <span>Lampiran saat ini: <b>{{ $memo->lampiran_nama }}</b> ({{ $memo->lampiran_size ? round($memo->lampiran_size / 1024) . ' KB' : '-' }})</span>
                    </div>
                    <label class="inline-flex items-center gap-2 text-sm text-gray-600 mb-2">
                        <input type="checkbox" name="hapus_lampiran" value="1"
                            class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        Hapus lampiran saat ini
                    </label>
                @endif
                <input type="file" name="lampiran" id="lampiran"
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.jpg,.jpeg,.png"
                    class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">
                    pdf, doc(x), xls(x), ppt(x), csv, txt, jpg, png — maks 10 MB.
                    {{ $isEdit ? 'Mengunggah file baru mengganti lampiran lama.' : 'Disimpan privat (tidak publik) — hanya lewat aplikasi.' }}
                </p>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Memo' }}
                </button>
                <a href="{{ route('memo.index') }}"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
