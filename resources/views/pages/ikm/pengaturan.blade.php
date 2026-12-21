@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full"
        x-data="{
            showModal: false,
            isEdit: false,
            form: { id: null, pertanyaan: '', tipe: 'emoji_rating', status: 'aktif', wajib: true, opsi: '' },
            openAdd() {
                this.isEdit = false;
                this.form = { id: null, pertanyaan: '', tipe: 'emoji_rating', status: 'aktif', wajib: true, opsi: '' };
                this.showModal = true;
            },
            openEdit(id, pertanyaan, tipe, status, wajib, opsi) {
                this.isEdit = true;
                this.form = { id, pertanyaan, tipe, status, wajib, opsi };
                this.showModal = true;
            }
        }">

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <strong class="font-bold">Sukses!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="bg-amber-100 border border-amber-400 text-amber-800 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <strong class="font-bold">Perhatian!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg relative mb-4" role="alert">
                <strong class="font-bold">Periksa!</strong>
                <ul class="list-disc list-inside text-sm mt-1">
                    @foreach ($errors->all() as $err) <li>{{ $err }}</li> @endforeach
                </ul>
            </div>
        @endif

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
                <div class="flex items-center">
                    <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2 flex-shrink-0">
                        <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Pengaturan Pertanyaan IKM</h1>
                        <p class="text-sm text-gray-500 mt-0.5">
                            {{ $pertanyaans->count() }} pertanyaan — urut, tipe jawaban, dan wajib/nonwajib diatur di sini
                            (langsung tampil di Formulir IKM publik)
                        </p>
                    </div>
                </div>
                @menuPrivilege(19, 'add')
                    <button @click="openAdd()"
                        class="inline-flex items-center px-3 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Tambah Pertanyaan
                    </button>
                @endmenuPrivilege
            </div>
        </div>

        <!-- Table Card -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            @if ($pertanyaans->isEmpty())
                <div class="text-center py-12">
                    <p class="text-gray-500">Belum ada pertanyaan. Klik <strong>Tambah Pertanyaan</strong> untuk memulai.</p>
                </div>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-10">#</th>
                                    <th class="px-3 md:px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pertanyaan</th>
                                    <th class="px-3 md:px-5 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-40">Tipe Jawaban</th>
                                    <th class="px-3 md:px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Wajib</th>
                                    <th class="px-3 md:px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Status</th>
                                    <th class="px-3 md:px-5 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($pertanyaans as $index => $item)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-5 py-3 whitespace-nowrap text-sm text-gray-500">{{ $index + 1 }}</td>
                                        <td class="px-3 md:px-5 py-3 text-sm text-gray-900">
                                            {{ $item->pertanyaan }}
                                            @if ($item->tipe === 'pilihan_ganda' && $item->opsi)
                                                <div class="text-xs text-gray-400 mt-0.5">Opsi: {{ implode(' • ', $item->opsi) }}</div>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-5 py-3 whitespace-nowrap text-sm text-gray-500">{{ $item->tipe_label }}</td>
                                        <td class="px-3 md:px-5 py-3 text-center text-sm">
                                            @if ($item->wajib)
                                                <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-indigo-100 text-indigo-800">Wajib</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-xs font-semibold rounded-full bg-gray-100 text-gray-600">Opsional</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-5 py-3 whitespace-nowrap text-center text-sm">
                                            @if ($item->status === 'aktif')
                                                <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Aktif</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-600">Nonaktif</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-5 py-3 whitespace-nowrap text-sm font-medium">
                                            <div class="flex items-center justify-center gap-1.5">
                                                @menuPrivilege(19, 'edit')
                                                    <form action="{{ route('pengaturanikm.urut', $item->id) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="arah" value="up">
                                                        <button type="submit" @disabled($index === 0)
                                                            class="p-1 text-gray-500 hover:text-indigo-600 disabled:opacity-30" title="Naikkan urutan">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('pengaturanikm.urut', $item->id) }}" method="POST" class="inline">
                                                        @csrf @method('PATCH')
                                                        <input type="hidden" name="arah" value="down">
                                                        <button type="submit" @disabled($loop->last)
                                                            class="p-1 text-gray-500 hover:text-indigo-600 disabled:opacity-30" title="Turunkan urutan">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                    <button @click='openEdit({{ $item->id }}, {{ json_encode($item->pertanyaan) }}, "{{ $item->tipe }}", "{{ $item->status }}", {{ $item->wajib ? 'true' : 'false' }}, {{ json_encode(implode("\n", $item->opsi ?? [])) }})'
                                                        class="p-1 text-blue-600 hover:text-blue-900 transition-colors" title="Edit">
                                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                        </svg>
                                                    </button>
                                                @endmenuPrivilege
                                                @menuPrivilege(19, 'delete')
                                                    <form action="{{ route('pengaturanikm.destroy', $item->id) }}" method="POST"
                                                        onsubmit="return confirm('Hapus pertanyaan ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="p-1 text-red-600 hover:text-red-900 transition-colors" title="Hapus">
                                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endmenuPrivilege
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- Modal Tambah / Edit -->
        <div x-show="showModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-modal="true">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" @click="showModal = false"></div>
            <div class="flex items-center justify-center min-h-full p-4">
                <div class="relative bg-white rounded-xl shadow-xl w-full max-w-lg" @click.stop>
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-900"
                            x-text="isEdit ? 'Edit Pertanyaan' : 'Tambah Pertanyaan Baru'"></h3>
                        <button @click="showModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>
                    <form :action="isEdit ? '{{ url('/pengaturanikm/pertanyaan') }}/' + form.id : '{{ route('pengaturanikm.store') }}'"
                        method="POST">
                        @csrf
                        <input type="hidden" name="_method" :value="isEdit ? 'PUT' : 'POST'">
                        <div class="px-5 py-4 space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Pertanyaan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="pertanyaan" x-model="form.pertanyaan" rows="2" required maxlength="500"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                    placeholder="Tulis pertanyaan survey..."></textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Format Jawaban</label>
                                <select name="tipe" x-model="form.tipe"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                    <option value="emoji_rating">Emoji Rating (5 tingkat: 😞 Sangat Kurang s.d. 😄 Sangat Baik)</option>
                                    <option value="skala">Skala Angka (1 s.d. 5)</option>
                                    <option value="pilihan_ganda">Pilihan Ganda (opsi di bawah)</option>
                                    <option value="text">Teks Singkat (1 baris)</option>
                                    <option value="paragraf">Teks Paragraf (banyak baris)</option>
                                </select>
                            </div>
                            <div x-show="form.tipe === 'pilihan_ganda'">
                                <label class="block text-sm font-medium text-gray-700 mb-1">
                                    Opsi Pilihan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="opsi" x-model="form.opsi" rows="4"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500 resize-none"
                                    placeholder="Satu opsi per baris, contoh:&#10;Sangat Cepat&#10;Cepat&#10;Lambat"></textarea>
                                <p class="text-xs text-gray-400 mt-1">Minimal 2 opsi, maksimal 20 — satu opsi per baris.</p>
                            </div>
                            <div class="flex items-center gap-6">
                                <label class="inline-flex items-center gap-2 text-sm text-gray-700 cursor-pointer">
                                    <input type="checkbox" name="wajib" value="1" x-model="form.wajib"
                                        class="w-4 h-4 text-blue-600 border-gray-300 rounded">
                                    Wajib diisi
                                </label>
                                <div class="flex items-center gap-2">
                                    <label class="text-sm font-medium text-gray-700">Status</label>
                                    <select name="status" x-model="form.status"
                                        class="border border-gray-300 rounded-lg px-3 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                        <option value="aktif">Aktif</option>
                                        <option value="nonaktif">Nonaktif</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="flex justify-end gap-2 px-5 py-4 bg-gray-50 rounded-b-xl border-t border-gray-200">
                            <button type="button" @click="showModal = false"
                                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                                Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
@endsection
