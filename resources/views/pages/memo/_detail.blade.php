{{-- Partial modal detail memo (fetch /memo/{id}) — pola preview-hasil.
     Close: tombol X / klik backdrop / Esc (closeMemoModal() di index). --}}
@php $due = $memo->due_status; @endphp
<div class="fixed inset-0 z-50 flex items-center justify-center p-3 md:p-6" style="background-color: rgba(0,0,0,0.5);"
    onclick="if (event.target === this) closeMemoModal()">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[85vh] overflow-y-auto">
        {{-- Header --}}
        <div class="flex items-start justify-between gap-3 px-4 md:px-5 py-3 border-b border-gray-200 sticky top-0 bg-white rounded-t-xl z-10">
            <div class="min-w-0">
                <h3 class="text-base md:text-lg font-bold text-gray-800 break-words">{{ $memo->judul }}</h3>
                <div class="flex flex-wrap items-center gap-2 mt-1">
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $memo->prioritas_badge_class }}">
                        {{ $memo->prioritas_label }}
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $memo->status_badge_class }}">
                        {{ $memo->status_label }}
                    </span>
                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium {{ $due['class'] }}">
                        {{ $due['label'] }}
                    </span>
                </div>
            </div>
            <button type="button" onclick="closeMemoModal()" class="text-gray-400 hover:text-gray-600 shrink-0" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Isi --}}
        <div class="px-4 md:px-5 py-4">
            <div class="text-sm text-gray-700 whitespace-pre-line break-words">{{ $memo->isi }}</div>

            {{-- Meta --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mt-5">
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-400 mb-0.5">Dibuat oleh</p>
                    <p class="text-sm font-medium text-gray-800">{{ $memo->pembuat?->nama_lengkap ?: ($memo->pembuat?->username ?: '-') }}</p>
                    <p class="text-xs text-gray-400 mt-0.5">{{ $memo->created_at?->translatedFormat('d M Y H:i') }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3">
                    <p class="text-xs text-gray-400 mb-0.5">Ditugaskan kepada</p>
                    @if ($memo->penerima->isNotEmpty())
                        <p class="text-sm font-medium text-gray-800">{{ $memo->penerima->map(fn ($u) => $u->nama_lengkap ?: $u->username)->implode(', ') }}</p>
                    @else
                        <p class="text-sm font-medium text-gray-800">Semua (tanpa tugas spesifik)</p>
                    @endif
                    <p class="text-xs text-gray-400 mt-0.5">Due: {{ $memo->due_date?->translatedFormat('d M Y') ?: '-' }}</p>
                </div>
                <div class="bg-gray-50 rounded-lg p-3 md:col-span-2">
                    <p class="text-xs text-gray-400 mb-1">Lampiran</p>
                    @php
                        $aktif = $memo->files->filter(fn ($f) => $f->aktif);
                        $purged = $memo->files->filter(fn ($f) => !$f->aktif && $f->dihapus_pada);
                    @endphp
                    @if ($aktif->isNotEmpty())
                        <div class="space-y-1">
                            @foreach ($aktif as $f)
                                @php $fext = strtolower(pathinfo($f->nama, PATHINFO_EXTENSION)); @endphp
                                <div class="flex items-center gap-3 flex-wrap">
                                    <a href="{{ route('memo.file', [$memo->id, $f->id]) }}"
                                        class="inline-flex items-center gap-1.5 text-sm font-medium text-blue-600 hover:text-blue-800">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" />
                                        </svg>
                                        {{ $f->nama }} <span class="text-xs text-gray-400">({{ $f->size_label }})</span>
                                    </a>
                                    @if (in_array($fext, ['jpg', 'jpeg', 'png', 'pdf', 'txt', 'csv'], true))
                                        <button type="button" class="js-file-preview inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:text-indigo-800"
                                            data-preview-url="{{ route('memo.file.preview', [$memo->id, $f->id]) }}"
                                            data-ext="{{ $fext }}" data-nama="{{ $f->nama }}" title="Preview di layar">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            Preview
                                        </button>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @endif
                    @if ($purged->isNotEmpty())
                        <p class="text-xs text-gray-400 mt-1">
                            {{ $purged->count() }} lampiran dihapus otomatis (retensi 3 bulan setelah due date):
                            {{ $purged->map(fn ($f) => $f->nama)->implode(', ') }}
                        </p>
                    @endif
                    @if ($aktif->isEmpty() && $purged->isEmpty())
                        <p class="text-sm text-gray-400">Tidak ada lampiran.</p>
                    @endif
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="flex items-center justify-end gap-2 px-4 md:px-5 py-3 border-t border-gray-200">
            @menuPrivilege(41, 'edit')
                <button type="button" onclick="closeMemoModal(); openMemoForm('{{ route('memo.edit', $memo->id) }}')"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors">
                    Ubah Memo
                </button>
            @endmenuPrivilege
            <button type="button" onclick="closeMemoModal()"
                class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                Tutup
            </button>
        </div>
    </div>
</div>
