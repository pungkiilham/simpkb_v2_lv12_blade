<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <form id="rem-form" action="{{ route('pengujian.rem.store', $pengujian->id ?? 0) }}" method="POST">
            @csrf
            <div
                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
                <h2 class="text-lg font-bold text-white">6. Rem</h2>
                @if(!empty($is_editable) && $is_editable === true)
                <button id="rem-submit" type="button"
                    class="inline-flex items-center p-1 bg-white text-indigo-600 rounded-lg hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all text-sm font-semibold gap-1">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="size-6">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M7.5 7.5h-.75A2.25 2.25 0 0 0 4.5 9.75v7.5a2.25 2.25 0 0 0 2.25 2.25h7.5a2.25 2.25 0 0 0 2.25-2.25v-7.5a2.25 2.25 0 0 0-2.25-2.25h-.75m0-3-3-3m0 0-3 3m3-3v11.25m6-2.25h.75a2.25 2.25 0 0 1 2.25 2.25v7.5a2.25 2.25 0 0 1-2.25 2.25h-7.5a2.25 2.25 0 0 1-2.25-2.25v-.75" />
                    </svg>
                    Simpan
                </button>
                @endif
            </div>


            <!-- Nama Penguji -->
            <div class="md:col-span-2 space-y-4 mt-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penguji</label>
                        @php
                        $userRem = $pengujian->user_uji_rem ?? null;
                        $defaultName = $userRem->nama_lengkap ?? ($pengujian->penerbit_srut ?? auth()->user()->name ?? '');
                        @endphp
                        <input type="text" name="penerbit_srut" value="{{ old('penerbit_srut', $defaultName) }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 text-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Rem</label>
                        <select name="hasil_uji_rem"
                            onchange="toggleTidakLulusBorder(this, 'keterangan_tidak_lulus_uji_rem')"
                            class="w-full rounded-lg border-2 {{ (old('hasil_uji_rem', $pengujian->hasil_uji_rem ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} focus:ring focus:ring-opacity-50 transition-all py-1 px-2">
                            <option value="">Pilih</option>
                            @php $current = old('hasil_uji_rem', $pengujian->hasil_uji_rem ?? ''); @endphp
                            @if(!empty($ms_results) && is_array($ms_results))
                            @foreach($ms_results as $key => $label)
                            <option value="{{ $key }}" {{ (string) $key === (string) $current ? 'selected' : '' }}>
                                {{ $label }}
                            </option>
                            @endforeach
                            @else
                            <option value="lulus" {{ 'lulus' === (string) $current ? 'selected' : '' }}>Lulus</option>
                            <option value="tidak" {{ 'tidak' === (string) $current ? 'selected' : '' }}>Tidak Lulus
                            </option>
                            @endif
                        </select>
                    </div>
                </div>
            </div>
            <!-- Keterangan Tidak Lulus -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">
                    Keterangan Tidak Lulus
                    <span class="text-xs text-gray-500 ml-1">(Tekan Enter untuk menambah keterangan)</span>
                </label>
                <input id="keterangan_tidak_lulus_uji_rem" name="keterangan_tidak_lulus_uji_rem"
                    value="{{ old('keterangan_tidak_lulus_uji_rem', $pengujian->keterangan_tidak_lulus_uji_rem ?? '') }}"
                    placeholder="Ketik keterangan dan tekan Enter..." disabled
                    class="w-full rounded-lg border-2 {{ (old('hasil_uji_rem', $pengujian->hasil_uji_rem ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} bg-gray-100 focus:ring focus:ring-opacity-50 transition-all">
            </div>

            <!-- Daya Rem Grid (L & R) -->
            <div class="md:col-span-2 space-y-4">
                <div class="flex items-center gap-2 border-b border-gray-100 pb-2">
                    <h3 class="text-md font-bold text-gray-800">Daya Rem (KgF / Nm)</h3>
                </div>

                <div class="space-y-3">
                    <!-- Sumbu I -->
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Sumbu I</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">L</label>
                                <input type="text" id="daya_rem_s1_l" name="daya_rem_s1_l"
                                    value="{{ old('daya_rem_s1_l', $pengujian->daya_rem_s1_l ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">R</label>
                                <input type="text" id="daya_rem_s1_r" name="daya_rem_s1_r"
                                    value="{{ old('daya_rem_s1_r', $pengujian->daya_rem_s1_r ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-gray-200"></div>

                    <!-- Sumbu II -->
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Sumbu II</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">L</label>
                                <input type="text" id="daya_rem_s2_l" name="daya_rem_s2_l"
                                    value="{{ old('daya_rem_s2_l', $pengujian->daya_rem_s2_l ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">R</label>
                                <input type="text" id="daya_rem_s2_r" name="daya_rem_s2_r"
                                    value="{{ old('daya_rem_s2_r', $pengujian->daya_rem_s2_r ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-gray-200"></div>

                    <!-- Sumbu III -->
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Sumbu III</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">L</label>
                                <input type="text" id="daya_rem_s3_l" name="daya_rem_s3_l"
                                    value="{{ old('daya_rem_s3_l', $pengujian->daya_rem_s3_l ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">R</label>
                                <input type="text" id="daya_rem_s3_r" name="daya_rem_s3_r"
                                    value="{{ old('daya_rem_s3_r', $pengujian->daya_rem_s3_r ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-gray-200"></div>

                    <!-- Sumbu IV -->
                    <div>
                        <p class="text-xs font-bold text-gray-500 uppercase tracking-wide mb-2">Sumbu IV</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">L</label>
                                <input type="text" id="daya_rem_s4_l" name="daya_rem_s4_l"
                                    value="{{ old('daya_rem_s4_l', $pengujian->daya_rem_s4_l ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-gray-400 uppercase tracking-tighter mb-1">R</label>
                                <input type="text" id="daya_rem_s4_r" name="daya_rem_s4_r"
                                    value="{{ old('daya_rem_s4_r', $pengujian->daya_rem_s4_r ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-semibold">
                            </div>
                        </div>
                    </div>

                    <div class="border-t border-dashed border-gray-200"></div>

                    <!-- Sumbu Parkir -->
                    <div class="pt-1">
                        <p class="text-xs font-bold text-indigo-500 uppercase tracking-wide mb-2">Sumbu Parkir</p>
                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-tighter mb-1">L</label>
                                <input type="text" id="daya_rem_parkir_l" name="daya_rem_parkir_l"
                                    value="{{ old('daya_rem_parkir_l', $pengujian->daya_rem_parkir_l ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-indigo-200 bg-indigo-50/30 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-bold text-indigo-700">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-indigo-400 uppercase tracking-tighter mb-1">R</label>
                                <input type="text" id="daya_rem_parkir_r" name="daya_rem_parkir_r"
                                    value="{{ old('daya_rem_parkir_r', $pengujian->daya_rem_parkir_r ?? '') }}"
                                    oninput="hitungSelisihRem()"
                                    class="w-full rounded-lg border-2 border-indigo-200 bg-indigo-50/30 focus:border-indigo-500 focus:ring focus:ring-indigo-200 focus:ring-opacity-50 transition-all py-1 px-2 text-sm font-bold text-indigo-700">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-2 space-y-4">
                <h2 class="text-lg font-semibold text-gray-800 mb-1">Selisih Daya Rem (%)</h2>
                <p class="text-xs text-gray-500 -mt-2">Dihitung otomatis: |R−L| / (R+L) × 100</p>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu I</label>
                        <input type="text" id="selisih_daya_rem_sumbu_1" name="selisih_daya_rem_sumbu_1"
                            value="{{ old('selisih_daya_rem_sumbu_1', $pengujian->selisih_daya_rem_sumbu_1 ?? '') }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed text-gray-700 py-1 px-2 font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu II</label>
                        <input type="text" id="selisih_daya_rem_sumbu_2" name="selisih_daya_rem_sumbu_2"
                            value="{{ old('selisih_daya_rem_sumbu_2', $pengujian->selisih_daya_rem_sumbu_2 ?? '') }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed text-gray-700 py-1 px-2 font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu III</label>
                        <input type="text" id="selisih_daya_rem_sumbu_3" name="selisih_daya_rem_sumbu_3"
                            value="{{ old('selisih_daya_rem_sumbu_3', $pengujian->selisih_daya_rem_sumbu_3 ?? '') }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed text-gray-700 py-1 px-2 font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu IV</label>
                        <input type="text" id="selisih_daya_rem_sumbu_4" name="selisih_daya_rem_sumbu_4"
                            value="{{ old('selisih_daya_rem_sumbu_4', $pengujian->selisih_daya_rem_sumbu_4 ?? '') }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 cursor-not-allowed text-gray-700 py-1 px-2 font-semibold">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Sumbu Parkir</label>
                        <input type="text" id="selisih_daya_rem_sumbu_parkir" name="selisih_daya_rem_sumbu_parkir"
                            value="{{ old('selisih_daya_rem_sumbu_parkir', $pengujian->selisih_daya_rem_sumbu_parkir ?? '') }}"
                            readonly
                            class="w-full rounded-lg border-2 border-indigo-200 bg-indigo-50/30 cursor-not-allowed text-indigo-700 py-1 px-2 font-semibold">
                    </div>
                </div>
            </div>

        </form>
    </div>

    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        function hitungSelisihRem() {
            function selisih(l, r) {
                const L = parseFloat(l) || 0;
                const R = parseFloat(r) || 0;
                const total = L + R;
                if (total === 0) return '';
                return (Math.abs(R - L) / total * 100).toFixed(2);
            }
            const el = (id) => document.getElementById(id);
            const set = (id, val) => {
                const e = el(id);
                if (e) e.value = val;
            };

            set('selisih_daya_rem_sumbu_1', selisih(el('daya_rem_s1_l')?.value, el('daya_rem_s1_r')?.value));
            set('selisih_daya_rem_sumbu_2', selisih(el('daya_rem_s2_l')?.value, el('daya_rem_s2_r')?.value));
            set('selisih_daya_rem_sumbu_3', selisih(el('daya_rem_s3_l')?.value, el('daya_rem_s3_r')?.value));
            set('selisih_daya_rem_sumbu_4', selisih(el('daya_rem_s4_l')?.value, el('daya_rem_s4_r')?.value));
            set('selisih_daya_rem_sumbu_parkir', selisih(el('daya_rem_parkir_l')?.value, el('daya_rem_parkir_r')?.value));
        }
        // Hitung saat halaman dimuat
        document.addEventListener('DOMContentLoaded', hitungSelisihRem);
    </script>

    <script>
        let tagifyKeteranganRem = null;
        (function() {
            const keteranganInput = document.getElementById('keterangan_tidak_lulus_uji_rem');
            if (keteranganInput) {
                const existingValue = keteranganInput.value.trim();
                let initialTags = [];
                if (existingValue) {
                    try {
                        initialTags = JSON.parse(existingValue);
                    } catch (e) {
                        initialTags = existingValue.split('\n').map(v => v.trim()).filter(v => v);
                    }
                }
                tagifyKeteranganRem = new Tagify(keteranganInput, {
                    placeholder: 'Ketik keterangan dan tekan Enter...',
                    delimiters: null,
                    maxTags: 20,
                    dropdown: {
                        enabled: 0
                    },
                    editTags: 1,
                    keepInvalidTags: false,
                    backspace: "edit",
                    addTagOnBlur: true,
                    templates: {
                        tag: function(tagData) {
                            return `<tag title="${tagData.value}" contenteditable='false' spellcheck='false' tabIndex="-1" class="tagify__tag bg-red-100 border-red-300 text-red-800 hover:bg-red-200" ${this.getAttributes(tagData)}><x title='Hapus' class='tagify__tag__removeBtn' role='button' aria-label='remove tag' style='width: 14px; height: 14px; margin-right: 4px;'><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.5L3.5 10.5M3.5 3.5L10.5 10.5" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/></svg></x><span class='tagify__tag-text'>${tagData.value}</span></tag>`;
                        }
                    }
                });
                if (initialTags.length > 0) tagifyKeteranganRem.addTags(initialTags);
                const updateTagifyState = (disabled) => {
                    const tagifyEl = keteranganInput.nextElementSibling;
                    if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                        if (disabled) {
                            tagifyEl.classList.add('tagify--disabled');
                            tagifyEl.style.backgroundColor = '#f3f4f6';
                            tagifyEl.style.cursor = 'not-allowed';
                            tagifyEl.style.opacity = '0.6';
                        } else {
                            tagifyEl.classList.remove('tagify--disabled');
                            tagifyEl.style.backgroundColor = '#ffffff';
                            tagifyEl.style.cursor = 'text';
                            tagifyEl.style.opacity = '1';
                        }
                    }
                };
                if (keteranganInput.disabled) {
                    tagifyKeteranganRem.setDisabled(true);
                    updateTagifyState(true);
                }
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        if (mutation.attributeName === 'disabled') {
                            const isDisabled = keteranganInput.disabled;
                            tagifyKeteranganRem.setDisabled(isDisabled);
                            updateTagifyState(isDisabled);
                        }
                    });
                });
                observer.observe(keteranganInput, {
                    attributes: true
                });
            }
        })();
    </script>
</div>

<script>
    (function() {
        const submitBtn = document.getElementById('rem-submit');
        const form = document.getElementById('rem-form');
        if (!submitBtn || !form) return;

        async function confirmAndSubmit() {
            const hasilEl = form.querySelector('[name="hasil_uji_rem"]');
            if (!hasilEl || !hasilEl.value || hasilEl.value === '') {
                if (window.Swal) await Swal.fire({
                    title: 'Validasi',
                    text: 'Pilih hasil Uji Rem sebelum menyimpan.',
                    icon: 'warning'
                });
                else alert('Pilih hasil Uji Rem sebelum menyimpan.');
                return;
            }
            const hasilVal = String(hasilEl.value);
            if (hasilVal === '1' || hasilVal.toLowerCase() === 'tidak') {
                const tagifyValue = tagifyKeteranganRem ? tagifyKeteranganRem.value : [];
                if (!tagifyValue || tagifyValue.length === 0) {
                    if (window.Swal) await Swal.fire({
                        title: 'Validasi',
                        text: 'Tambahkan minimal 1 keterangan tidak lulus.',
                        icon: 'warning'
                    });
                    else alert('Tambahkan minimal 1 keterangan tidak lulus.');
                    return;
                }
            }
            let ok = false;
            if (window.Swal) {
                const result = await Swal.fire({
                    title: 'Simpan hasil Uji Rem?',
                    text: 'Pastikan nilai dan keterangan sudah benar sebelum disimpan.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonText: 'Simpan',
                    cancelButtonText: 'Batal'
                });
                ok = result.isConfirmed;
            } else ok = confirm('Simpan hasil Uji Rem? Pastikan nilai dan keterangan sudah benar.');
            if (!ok) return;
            let keteranganText = '[]';
            if (tagifyKeteranganRem) {
                const tags = tagifyKeteranganRem.value || [];
                keteranganText = JSON.stringify(tags.map(tag => tag.value.trim()));
            }
            const fd = new FormData();
            Array.from(form.elements).forEach(el => {
                if (el.name && el.name !== 'keterangan_tidak_lulus_uji_rem' && el.type !== 'submit') fd.append(el.name, el.value);
            });
            fd.append('keterangan_tidak_lulus_uji_rem', keteranganText);
            const tokenInput = form.querySelector('input[name="_token"]');
            if (tokenInput) fd.append('_token', tokenInput.value);

            if (window.Swal) {
                Swal.fire({
                    title: 'Menyimpan...',
                    allowOutsideClick: false,
                    didOpen: () => Swal.showLoading()
                });
            }

            submitBtn.disabled = true;
            try {
                const action = form.getAttribute('action');
                const res = await fetch(action, {
                    method: 'POST',
                    body: fd,
                    credentials: 'same-origin'
                });
                const json = await res.json().catch(() => ({}));
                if (res.ok) {
                    if (window.Swal) {
                        await Swal.fire({
                            title: 'Berhasil',
                            text: json.message || 'Disimpan',
                            icon: 'success'
                        });
                    } else {
                        alert(json.message || 'Disimpan');
                    }
                    window.location.reload();
                } else {
                    if (window.Swal) Swal.fire({
                        title: 'Gagal',
                        text: json.message || 'Penyimpanan gagal',
                        icon: 'error'
                    });
                    else alert(json.message || 'Penyimpanan gagal');
                }
            } catch (err) {
                console.error(err);
                if (window.Swal) Swal.fire({
                    title: 'Kesalahan',
                    text: 'Terjadi kesalahan saat menyimpan',
                    icon: 'error'
                });
                else alert('Terjadi kesalahan saat menyimpan');
            } finally {
                submitBtn.disabled = false;
                if (window.Swal) Swal.close();
            }
        }

        submitBtn.addEventListener('click', function(e) {
            e.preventDefault();
            confirmAndSubmit();
        });
    })();

    (function() {
        const hasilSelect = document.querySelector('[name="hasil_uji_rem"]');
        const keteranganField = document.getElementById('keterangan_tidak_lulus_uji_rem');
        if (hasilSelect && keteranganField) {
            const updateFieldState = (enable) => {
                keteranganField.disabled = !enable;
                if (tagifyKeteranganRem) {
                    tagifyKeteranganRem.setDisabled(!enable);
                    const tagifyEl = keteranganField.nextElementSibling;
                    if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                        if (enable) {
                            tagifyEl.classList.remove('tagify--disabled');
                            tagifyEl.style.backgroundColor = '#ffffff';
                            tagifyEl.style.cursor = 'text';
                            tagifyEl.style.opacity = '1';
                        } else {
                            tagifyEl.classList.add('tagify--disabled');
                            tagifyEl.style.backgroundColor = '#f3f4f6';
                            tagifyEl.style.cursor = 'not-allowed';
                            tagifyEl.style.opacity = '0.6';
                            tagifyKeteranganRem.removeAllTags();
                        }
                    }
                }
            };
            setTimeout(() => {
                const currentValue = hasilSelect.value;
                updateFieldState(currentValue === '1' || currentValue.toLowerCase() === 'tidak');
            }, 100);
            hasilSelect.addEventListener('change', function() {
                updateFieldState(this.value === '1' || this.value.toLowerCase() === 'tidak');
            });
        }
    })();
</script>