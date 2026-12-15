<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <form id="speedo-form" action="{{ route('pengujian.speedo.store', $pengujian->id ?? 0) }}" method="POST">
            @csrf
            <div
                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
                <h2 class="text-lg font-bold text-white">8. Speedo</h2>
                @if(!empty($is_editable) && $is_editable === true)
                    <button id="speedo-submit" type="button"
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
                            $userSpeedo = $pengujian->user_uji_speedo ?? null;
                            $defaultName = $userSpeedo->nama_lengkap ?? ($pengujian->penerbit_srut ?? auth()->user()->name ?? '');
                        @endphp
                        <input type="text" name="penerbit_srut" value="{{ old('penerbit_srut', $defaultName) }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 text-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Speedo</label>
                        <select name="hasil_uji_speedo"
                            onchange="toggleTidakLulusBorder(this, 'keterangan_tidak_lulus_uji_speedo')"
                            class="w-full rounded-lg border-2 {{ (old('hasil_uji_speedo', $pengujian->hasil_uji_speedo ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} focus:ring focus:ring-opacity-50 transition-all py-1 px-2">
                            <option value="">Pilih</option>
                            @php $current = old('hasil_uji_speedo', $pengujian->hasil_uji_speedo ?? ''); @endphp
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
                <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan Tidak Lulus</label>
                <input id="keterangan_tidak_lulus_uji_speedo" name="keterangan_tidak_lulus_uji_speedo" type="text"
                    value="{{ old('keterangan_tidak_lulus_uji_speedo', $pengujian->keterangan_tidak_lulus_uji_speedo ?? '') }}"
                    disabled placeholder="Ketik keterangan dan tekan Enter untuk menambah tag..."
                    class="w-full rounded-lg border-2 {{ (old('hasil_uji_speedo', $pengujian->hasil_uji_speedo ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} bg-gray-100 focus:ring focus:ring-opacity-50 transition-all py-1 px-2" />
                <small class="text-gray-500 text-xs">💡 Ketik keterangan, lalu tekan <strong>Enter</strong> atau
                    <strong>Tab</strong> untuk menambah tag. Klik <strong>X</strong> untuk menghapus.</small>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kecepatan (Km/jam)</label>
                    <input type="text" name="kecepatan" value="{{ old('kecepatan', $pengujian->kecepatan ?? '') }}"
                        class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                </div>
            </div>

        </form>
    </div>
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify@4/dist/tagify.css" />
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify@4/dist/tagify.min.js"></script>

<script>
    let tagifyKeteranganSpeedo = null;
    (function () {
        const keteranganInput = document.getElementById('keterangan_tidak_lulus_uji_speedo');
        if (keteranganInput && typeof Tagify !== 'undefined') {
            let initialValue = keteranganInput.value || '';
            let parsedTags = [];
            if (initialValue.trim().length > 0) {
                try { parsedTags = JSON.parse(initialValue); if (!Array.isArray(parsedTags)) parsedTags = initialValue.split('\n').filter(t => t.trim().length > 0); }
                catch { parsedTags = initialValue.split('\n').filter(t => t.trim().length > 0); }
            }
            tagifyKeteranganSpeedo = new Tagify(keteranganInput, {
                maxTags: 50,
                placeholder: 'Ketik keterangan dan tekan Enter...',
                dropdown: { enabled: 0 },
                editTags: 1,
                templates: {
                    tag: function (tagData) {
                        return `<tag title='${tagData.value}' contenteditable='false' spellcheck='false' tabIndex='-1' class='tagify__tag' ${this.getAttributes(tagData)}>
                            <x title='Hapus tag' class='tagify__tag__removeBtn' role='button' aria-label='remove tag'>
                                <svg width='14' height='14' viewBox='0 0 14 14' fill='none' xmlns='http://www.w3.org/2000/svg'>
                                    <path d='M2 2L12 12M2 12L12 2' stroke='#DC2626' stroke-width='2' stroke-linecap='round'/>
                                </svg>
                            </x>
                            <div><span class='tagify__tag-text'>${tagData.value}</span></div>
                        </tag>`;
                    }
                }
            });
            if (parsedTags.length > 0) tagifyKeteranganSpeedo.addTags(parsedTags);
        }
    })();
</script>

<script>
    (function () {
        const submitBtn = document.getElementById('speedo-submit');
        const form = document.getElementById('speedo-form');
        if (!submitBtn || !form) return;

        async function confirmAndSubmit() {
            const hasilEl = form.querySelector('[name="hasil_uji_speedo"]');
            if (!hasilEl || !hasilEl.value || hasilEl.value === '') {
                if (window.Swal) await Swal.fire({ title: 'Validasi', text: 'Pilih hasil Uji Speedo sebelum menyimpan.', icon: 'warning' });
                else alert('Pilih hasil Uji Speedo sebelum menyimpan.');
                return;
            }
            const hasilVal = String(hasilEl.value);
            if (hasilVal === '1' || hasilVal.toLowerCase() === 'tidak') {
                const tagifyValue = tagifyKeteranganSpeedo ? tagifyKeteranganSpeedo.value : [];
                if (!tagifyValue || tagifyValue.length === 0) {
                    if (window.Swal) await Swal.fire({ title: 'Validasi', text: 'Tambahkan minimal 1 keterangan tidak lulus.', icon: 'warning' });
                    else alert('Tambahkan minimal 1 keterangan tidak lulus.');
                    return;
                }
            }
            let ok = false;
            if (window.Swal) {
                const result = await Swal.fire({ title: 'Simpan hasil Uji Speedo?', text: 'Pastikan nilai kecepatan dan keterangan sudah benar sebelum disimpan.', icon: 'question', showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal' });
                ok = result.isConfirmed;
            } else ok = confirm('Simpan hasil Uji Speedo? Pastikan nilai kecepatan dan keterangan sudah benar.');
            if (!ok) return;
            let keteranganText = '[]';
            if (tagifyKeteranganSpeedo) {
                const tags = tagifyKeteranganSpeedo.value || [];
                keteranganText = JSON.stringify(tags.map(tag => tag.value.trim()));
            }
            const fd = new FormData();
            Array.from(form.elements).forEach(el => { if (el.name && el.name !== 'keterangan_tidak_lulus_uji_speedo' && el.type !== 'submit') fd.append(el.name, el.value); });
            fd.append('keterangan_tidak_lulus_uji_speedo', keteranganText);
            const tokenInput = form.querySelector('input[name="_token"]');
            if (tokenInput) fd.append('_token', tokenInput.value);

            if (window.Swal) {
                Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });
            }

            submitBtn.disabled = true;
            try {
                const action = form.getAttribute('action');
                const res = await fetch(action, { method: 'POST', body: fd, credentials: 'same-origin' });
                const json = await res.json().catch(() => ({}));
                if (res.ok) {
                    if (window.Swal) {
                        await Swal.fire({ title: 'Berhasil', text: json.message || 'Disimpan', icon: 'success' });
                    } else {
                        alert(json.message || 'Disimpan');
                    }
                    window.location.reload();
                } else {
                    if (window.Swal) Swal.fire({ title: 'Gagal', text: json.message || 'Penyimpanan gagal', icon: 'error' });
                    else alert(json.message || 'Penyimpanan gagal');
                }
            } catch (err) {
                console.error(err);
                if (window.Swal) Swal.fire({ title: 'Kesalahan', text: 'Terjadi kesalahan saat menyimpan', icon: 'error' });
                else alert('Terjadi kesalahan saat menyimpan');
            } finally {
                submitBtn.disabled = false;
                if (window.Swal) Swal.close();
            }
        }

        submitBtn.addEventListener('click', function (e) { e.preventDefault(); confirmAndSubmit(); });
    })();

    (function () {
        const hasilSelect = document.querySelector('[name="hasil_uji_speedo"]');
        const keteranganField = document.getElementById('keterangan_tidak_lulus_uji_speedo');
        if (hasilSelect && keteranganField) {
            const updateFieldState = (enable) => {
                keteranganField.disabled = !enable;
                if (tagifyKeteranganSpeedo) {
                    tagifyKeteranganSpeedo.setDisabled(!enable);
                    const tagifyEl = keteranganField.nextElementSibling;
                    if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                        if (enable) { tagifyEl.classList.remove('tagify--disabled'); tagifyEl.style.backgroundColor = '#ffffff'; tagifyEl.style.cursor = 'text'; tagifyEl.style.opacity = '1'; }
                        else { tagifyEl.classList.add('tagify--disabled'); tagifyEl.style.backgroundColor = '#f3f4f6'; tagifyEl.style.cursor = 'not-allowed'; tagifyEl.style.opacity = '0.6'; tagifyKeteranganSpeedo.removeAllTags(); }
                    }
                }
            };
            setTimeout(() => { const currentValue = hasilSelect.value; updateFieldState(currentValue === '1' || currentValue.toLowerCase() === 'tidak'); }, 100);
            hasilSelect.addEventListener('change', function () { updateFieldState(this.value === '1' || this.value.toLowerCase() === 'tidak'); });
        }
    })();
</script>