{{-- Partial modal form Memo (create/edit) — di-inject ke #memoModalRoot oleh index.
     Submit via AJAX (fetch + FormData, data-ajax); error 422 dirender di #memoFormErrors.
     JANGAN menulis directive blade di dalam komentar JS/HTML ini (Blade merender @xxx). --}}
@php $isEdit = $memo !== null; @endphp
<div class="fixed inset-0 z-50 flex items-center justify-center p-3 md:p-6" style="background-color: rgba(0,0,0,0.5);"
    onclick="if (event.target === this) closeMemoModal()">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        {{-- Header --}}
        <div class="flex items-start justify-between gap-3 px-4 md:px-5 py-3 border-b border-gray-200 sticky top-0 bg-white rounded-t-xl z-10">
            <div>
                <h3 class="text-base md:text-lg font-bold text-gray-800">{{ $isEdit ? 'Ubah Memo' : 'Tambah Memo' }}</h3>
                <p class="text-xs text-gray-500 mt-0.5">Memo internal — terbit = terlihat semua pengguna; draft = hanya Anda & pengelola</p>
            </div>
            <button type="button" onclick="closeMemoModal()" class="text-gray-400 hover:text-gray-600 shrink-0" title="Tutup">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Area error validasi (diisi JS saat 422) --}}
        <div id="memoFormErrors" class="hidden mx-4 md:mx-5 mt-3"></div>

        <form method="POST" enctype="multipart/form-data" data-ajax
            action="{{ $isEdit ? route('memo.update', $memo->id) : route('memo.store') }}"
            class="px-4 md:px-5 py-4 space-y-4">
            @csrf
            @if ($isEdit)
                @method('PUT')
            @endif

            <div>
                <label for="f-judul" class="block text-sm font-medium text-gray-700 mb-1">Judul Memo <span class="text-red-500">*</span></label>
                <input type="text" name="judul" id="f-judul" value="{{ old('judul', $memo->judul ?? '') }}" maxlength="200" required
                    placeholder="Contoh: Persiapan audit internal Senin depan"
                    class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
            </div>

            <div>
                <label for="f-isi" class="block text-sm font-medium text-gray-700 mb-1">Isi Memo <span class="text-red-500">*</span></label>
                <textarea name="isi" id="f-isi" rows="5" required placeholder="Tulis memo di sini..."
                    class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">{{ old('isi', $memo->isi ?? '') }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label for="f-prioritas" class="block text-sm font-medium text-gray-700 mb-1">Prioritas <span class="text-red-500">*</span></label>
                    <select name="prioritas" id="f-prioritas" required
                        class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        @foreach (['normal' => 'Normal', 'penting' => 'Penting', 'urgent' => 'Urgent'] as $val => $lbl)
                            <option value="{{ $val }}" {{ old('prioritas', $memo->prioritas ?? 'normal') === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="f-status" class="block text-sm font-medium text-gray-700 mb-1">Status <span class="text-red-500">*</span></label>
                    <select name="status" id="f-status" required
                        class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                        <option value="draft" {{ old('status', $memo->status ?? 'draft') === 'draft' ? 'selected' : '' }}>Draft (belum terbit)</option>
                        <option value="terbit" {{ old('status', $memo->status ?? '') === 'terbit' ? 'selected' : '' }}>Terbit</option>
                    </select>
                </div>
                <div>
                    <label for="f-due" class="block text-sm font-medium text-gray-700 mb-1">Due Date <span class="text-red-500">*</span></label>
                    <input type="date" name="due_date" id="f-due" required
                        value="{{ old('due_date', $isEdit ? $memo->due_date?->format('Y-m-d') : '') }}"
                        class="w-full text-sm border border-gray-200 rounded-lg py-2 px-3 focus:outline-none focus:ring-2 focus:ring-blue-500/20">
                </div>
            </div>
            <p class="text-xs text-gray-400 -mt-2">Lampiran dihapus otomatis 3 bulan setelah due date. Draft hanya terlihat pembuat & pengelola memo.</p>

            @php
                $assignedIds = $isEdit ? $memo->penerima->pluck('id')->all() : [];
            @endphp
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ditugaskan kepada <span class="text-gray-400 font-normal">(by role or by user — boleh lebih dari satu)</span></label>

                <label class="inline-flex items-center gap-2 px-3 py-1.5 mb-2 rounded-lg border border-gray-200 text-sm font-medium text-gray-800 cursor-pointer hover:bg-gray-50">
                    <input type="checkbox" id="tugas-semua-orang"
                        {{ $isEdit && $users->isNotEmpty() && count($assignedIds) >= $users->count() ? 'checked' : '' }}
                        class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                    Semua orang
                </label>

                <p class="text-xs text-gray-500 mb-1.5">Per role — centang role = SEMUA user aktif dengan role itu ikut di-assign:</p>
                <div class="flex flex-wrap gap-2 mb-3">
                    @foreach ($roles as $r)
                        @php
                            $members = $users->where('role_id', $r->id);
                            $allAssigned = $members->isNotEmpty() && $members->every(fn ($u) => in_array($u->id, $assignedIds));
                        @endphp
                        <label class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 text-sm text-gray-700 cursor-pointer hover:bg-gray-50">
                            <input type="checkbox" name="roles[]" value="{{ $r->id }}" data-role="{{ $r->id }}"
                                class="js-role-cb rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                {{ $allAssigned ? 'checked' : '' }}>
                            {{ $r->name }}
                        </label>
                    @endforeach
                </div>

                <p class="text-xs text-gray-500 mb-1.5">Per user:</p>
                <div class="border border-gray-200 rounded-lg max-h-40 overflow-y-auto p-2 space-y-1">
                    @foreach ($users as $u)
                        <label class="flex items-center gap-2 px-2 py-1 rounded-lg hover:bg-gray-50 cursor-pointer">
                            <input type="checkbox" name="ditugaskan[]" value="{{ $u->id }}" data-role="{{ $u->role_id }}"
                                {{ $isEdit && $memo->penerima->contains('id', $u->id) ? 'checked' : '' }}
                                class="js-user-cb rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                            <span class="text-sm text-gray-700">{{ $u->nama_lengkap ?: $u->username }} <span class="text-xs text-gray-400">({{ $u->username }})</span></span>
                        </label>
                    @endforeach
                </div>
                <p class="text-xs text-gray-400 mt-1">Kosong = tanpa tugas spesifik (untuk semua). "Semua orang" = centang seluruh user aktif.</p>
            </div>

            <div>
                <label for="f-lampiran" class="block text-sm font-medium text-gray-700 mb-1">Lampiran <span class="text-gray-400 font-normal">(boleh lebih dari satu)</span></label>
                @if ($isEdit && $memo->files->isNotEmpty())
                    <div class="space-y-1 mb-2">
                        @foreach ($memo->files as $f)
                            @if ($f->aktif)
                                <label class="flex items-center gap-2 text-sm text-gray-600">
                                    <input type="checkbox" name="hapus_file[]" value="{{ $f->id }}"
                                        class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                                    <span>{{ $f->nama }} <span class="text-xs text-gray-400">({{ $f->size_label }})</span></span>
                                    <span class="text-xs text-gray-400">— centang untuk hapus</span>
                                </label>
                            @else
                                <p class="text-xs text-gray-400">{{ $f->nama }} — dihapus otomatis {{ $f->dihapus_pada?->translatedFormat('d M Y') }} (retensi 3 bulan)</p>
                            @endif
                        @endforeach
                    </div>
                @endif
                <input type="file" name="lampiran[]" id="f-lampiran" multiple
                    accept=".pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.csv,.txt,.jpg,.jpeg,.png"
                    class="w-full text-sm text-gray-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                <p class="text-xs text-gray-400 mt-1">pdf, doc(x), xls(x), ppt(x), csv, txt, jpg, png — maks 10 MB per file. Disimpan privat (tidak publik).</p>
            </div>

            <div class="flex items-center justify-end gap-2 pt-2 border-t border-gray-100">
                <button type="button" onclick="closeMemoModal()"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Memo' }}
                </button>
            </div>
        </form>
    </div>
</div>
