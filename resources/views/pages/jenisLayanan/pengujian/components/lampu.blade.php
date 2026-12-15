<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <form id="lampu-form" action="{{ route('pengujian.lampu.store', $pengujian->id ?? 0) }}" method="POST">
            @csrf
            <div
                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
                <h2 class="text-lg font-bold text-white">5. Lampu Utama</h2>
                @if(!empty($is_editable) && $is_editable === true)
                    <button id="lampu-submit" type="button"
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
                            $userLampu = $pengujian->user_uji_lampu ?? null;
                            $defaultName = $userLampu->nama_lengkap ?? ($pengujian->penerbit_srut ?? auth()->user()->name ?? '');
                        @endphp
                        <input type="text" name="penerbit_srut" value="{{ old('penerbit_srut', $defaultName) }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 text-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Lampu Utama</label>
                        <select name="hasil_uji_lampu"
                            onchange="toggleTidakLulusBorder(this, 'keterangan_tidak_lulus_uji_lampu')"
                            class="w-full rounded-lg border-2 {{ (old('hasil_uji_lampu', $pengujian->hasil_uji_lampu ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} focus:ring focus:ring-opacity-50 transition-all py-1 px-2">
                            <option value="">Pilih</option>
                            @php $current = old('hasil_uji_lampu', $pengujian->hasil_uji_lampu ?? ''); @endphp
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
                <input id="keterangan_tidak_lulus_uji_lampu" name="keterangan_tidak_lulus_uji_lampu"
                    value="{{ old('keterangan_tidak_lulus_uji_lampu', $pengujian->keterangan_tidak_lulus_uji_lampu ?? '') }}"
                    placeholder="Ketik keterangan dan tekan Enter..." disabled
                    class="w-full rounded-lg border-2 {{ (old('hasil_uji_lampu', $pengujian->hasil_uji_lampu ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }} bg-gray-100 focus:ring focus:ring-opacity-50 transition-all">
            </div>

            <div class="md:col-span-2 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kuat Pancar Kiri (hcd)</label>
                        <input type="text" name="kuat_pancar_kiri"
                            value="{{ old('kuat_pancar_kiri', $pengujian->kuat_pancar_kiri ?? '') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kuat Pancar Kanan (hcd)</label>
                        <input type="text" name="kuat_pancar_kanan"
                            value="{{ old('kuat_pancar_kanan', $pengujian->kuat_pancar_kanan ?? '') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Simpang Kiri (Derajat)</label>
                        <input type="text" name="simpang_kiri"
                            value="{{ old('simpang_kiri', $pengujian->simpang_kiri ?? '') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Simpang Kanan (Derajat)</label>
                        <input type="text" name="simpang_kanan"
                            value="{{ old('simpang_kanan', $pengujian->simpang_kanan ?? '') }}"
                            class="w-full rounded-lg border-2 border-gray-300 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                </div>
            </div>

        </form>
    </div>

    <!-- Tagify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        let tagifyKeteranganLampu = null;
        (function () {
            const keteranganInput = document.getElementById('keterangan_tidak_lulus_uji_lampu');
            if (keteranganInput) {
                const existingValue = keteranganInput.value.trim();
                let initialTags = [];
                if (existingValue) {
                    try { initialTags = JSON.parse(existingValue); }
                    catch (e) { initialTags = existingValue.split('\n').map(v => v.trim()).filter(v => v); }
                }
                tagifyKeteranganLampu = new Tagify(keteranganInput, {
                    placeholder: 'Ketik keterangan dan tekan Enter...',
                    delimiters: null, maxTags: 20, dropdown: { enabled: 0 }, editTags: 1,
                    keepInvalidTags: false, backspace: "edit", addTagOnBlur: true,
                    templates: {
                        tag: function (tagData) {
                            return `<tag title="${tagData.value}" contenteditable='false' spellcheck='false' tabIndex="-1" class="tagify__tag bg-red-100 border-red-300 text-red-800 hover:bg-red-200" ${this.getAttributes(tagData)}><x title='Hapus' class='tagify__tag__removeBtn' role='button' aria-label='remove tag' style='width: 14px; height: 14px; margin-right: 4px;'><svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M10.5 3.5L3.5 10.5M3.5 3.5L10.5 10.5" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/></svg></x><span class='tagify__tag-text'>${tagData.value}</span></tag>`;
                        }
                    }
                });
                if (initialTags.length > 0) tagifyKeteranganLampu.addTags(initialTags);
                const updateTagifyState = (disabled) => {
                    const tagifyEl = keteranganInput.nextElementSibling;
                    if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                        if (disabled) { tagifyEl.classList.add('tagify--disabled'); tagifyEl.style.backgroundColor = '#f3f4f6'; tagifyEl.style.cursor = 'not-allowed'; tagifyEl.style.opacity = '0.6'; }
                        else { tagifyEl.classList.remove('tagify--disabled'); tagifyEl.style.backgroundColor = '#ffffff'; tagifyEl.style.cursor = 'text'; tagifyEl.style.opacity = '1'; }
                    }
                };
                if (keteranganInput.disabled) { tagifyKeteranganLampu.setDisabled(true); updateTagifyState(true); }
                const observer = new MutationObserver((mutations) => { mutations.forEach((mutation) => { if (mutation.attributeName === 'disabled') { const isDisabled = keteranganInput.disabled; tagifyKeteranganLampu.setDisabled(isDisabled); updateTagifyState(isDisabled); } }); });
                observer.observe(keteranganInput, { attributes: true });
            }
        })();
    </script>
</div>

<script>
    (function () {
        const submitBtn = document.getElementById('lampu-submit');
        const form = document.getElementById('lampu-form');
        if (!submitBtn || !form) return;

        async function confirmAndSubmit() {
            const hasilEl = form.querySelector('[name="hasil_uji_lampu"]');
            if (!hasilEl || !hasilEl.value || hasilEl.value === '') {
                if (window.Swal) await Swal.fire({ title: 'Validasi', text: 'Pilih hasil Uji Lampu sebelum menyimpan.', icon: 'warning' });
                else alert('Pilih hasil Uji Lampu sebelum menyimpan.');
                return;
            }
            const hasilVal = String(hasilEl.value);
            if (hasilVal === '1' || hasilVal.toLowerCase() === 'tidak') {
                const tagifyValue = tagifyKeteranganLampu ? tagifyKeteranganLampu.value : [];
                if (!tagifyValue || tagifyValue.length === 0) {
                    if (window.Swal) await Swal.fire({ title: 'Validasi', text: 'Tambahkan minimal 1 keterangan tidak lulus.', icon: 'warning' });
                    else alert('Tambahkan minimal 1 keterangan tidak lulus.');
                    return;
                }
            }
            let ok = false;
            if (window.Swal) {
                const result = await Swal.fire({ title: 'Simpan hasil Uji Lampu?', text: 'Pastikan nilai dan keterangan sudah benar sebelum disimpan.', icon: 'question', showCancelButton: true, confirmButtonText: 'Simpan', cancelButtonText: 'Batal' });
                ok = result.isConfirmed;
            } else ok = confirm('Simpan hasil Uji Lampu? Pastikan nilai dan keterangan sudah benar.');
            if (!ok) return;
            let keteranganText = '[]';
            if (tagifyKeteranganLampu) {
                const tags = tagifyKeteranganLampu.value || [];
                keteranganText = JSON.stringify(tags.map(tag => tag.value.trim()));
            }
            const fd = new FormData();
            Array.from(form.elements).forEach(el => { if (el.name && el.name !== 'keterangan_tidak_lulus_uji_lampu' && el.type !== 'submit') fd.append(el.name, el.value); });
            fd.append('keterangan_tidak_lulus_uji_lampu', keteranganText);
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
        const hasilSelect = document.querySelector('[name="hasil_uji_lampu"]');
        const keteranganField = document.getElementById('keterangan_tidak_lulus_uji_lampu');
        if (hasilSelect && keteranganField) {
            const updateFieldState = (enable) => {
                keteranganField.disabled = !enable;
                if (tagifyKeteranganLampu) {
                    tagifyKeteranganLampu.setDisabled(!enable);
                    const tagifyEl = keteranganField.nextElementSibling;
                    if (tagifyEl && tagifyEl.classList.contains('tagify')) {
                        if (enable) { tagifyEl.classList.remove('tagify--disabled'); tagifyEl.style.backgroundColor = '#ffffff'; tagifyEl.style.cursor = 'text'; tagifyEl.style.opacity = '1'; }
                        else { tagifyEl.classList.add('tagify--disabled'); tagifyEl.style.backgroundColor = '#f3f4f6'; tagifyEl.style.cursor = 'not-allowed'; tagifyEl.style.opacity = '0.6'; tagifyKeteranganLampu.removeAllTags(); }
                    }
                }
            };
            setTimeout(() => { const currentValue = hasilSelect.value; updateFieldState(currentValue === '1' || currentValue.toLowerCase() === 'tidak'); }, 100);
            hasilSelect.addEventListener('change', function () { updateFieldState(this.value === '1' || this.value.toLowerCase() === 'tidak'); });
        }
    })();
</script>