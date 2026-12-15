<div class="space-y-8">
    <!-- Sertifikasi Kendaraan -->
    <div class="space-y-6">
        <form id="prauji-form" action="{{ route('pengujian.prauji.store', $pengujian->id ?? 0) }}" method="POST">
            @csrf
            <div
                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
                <h2 class="text-lg font-bold text-white">2. Pra Uji</h2>
                @if(!empty($is_editable) && $is_editable === true)
                    <button id="prauji-submit" type="button"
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
                            $userPra = $pengujian->user_pra_uji ?? null;
                            $defaultName = $userPra->nama_lengkap ?? ($pengujian->penerbit_srut ?? auth()->user()->name ?? '');
                        @endphp
                        <input type="text" name="penerbit_srut" value="{{ old('penerbit_srut', $defaultName) }}"
                            readonly
                            class="w-full rounded-lg border-2 border-gray-300 bg-gray-100 text-gray-700 focus:border-blue-500 focus:ring focus:ring-blue-200 focus:ring-opacity-50 transition-all py-1 px-2">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Hasil Pra Uji</label>
                        <select name="hasil_pra_uji"
                            class="w-full rounded-lg border-2 focus:ring focus:ring-opacity-50 transition-all py-1 px-2 {{ (old('hasil_pra_uji', $pengujian->hasil_pra_uji ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }}"
                            onchange="toggleTidakLulusBorder(this, 'keterangan_tidak_lulus_pra_uji')">
                            <option value="">Pilih</option>
                            @php $currentHasil = old('hasil_pra_uji', $pengujian->hasil_pra_uji ?? ''); @endphp
                            @if(!empty($ms_results) && is_array($ms_results))
                                @foreach($ms_results as $key => $label)
                                    <option value="{{ $key }}" {{ (string) $key === (string) $currentHasil ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            @else
                                <option value="lulus" {{ 'lulus' === (string) $currentHasil ? 'selected' : '' }}>Lulus
                                </option>
                                <option value="tidak" {{ 'tidak' === (string) $currentHasil ? 'selected' : '' }}>Tidak Lulus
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
                <input id="keterangan_tidak_lulus_pra_uji" name="keterangan_tidak_lulus_pra_uji"
                    value="{{ old('keterangan_tidak_lulus_pra_uji', $pengujian->keterangan_tidak_lulus_pra_uji ?? '') }}"
                    placeholder="Ketik keterangan dan tekan Enter..." disabled
                    class="w-full rounded-lg border-2 bg-gray-100 focus:ring focus:ring-opacity-50 transition-all {{ (old('hasil_pra_uji', $pengujian->hasil_pra_uji ?? '') == 1) ? 'border-red-500 focus:border-red-500 focus:ring-red-200' : 'border-gray-300 focus:border-blue-500 focus:ring-blue-200' }}">
            </div>
        </form>
    </div>

    <!-- Tagify CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css" rel="stylesheet" type="text/css" />

    <!-- Tagify JS -->
    <script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>

    <script>
        // Initialize Tagify for tags input
        let tagifyKeterangan = null;
        (function () {
            const keteranganInput = document.getElementById('keterangan_tidak_lulus_pra_uji');
            if (keteranganInput) {
                // Load existing value from database as JSON array
                const existingValue = keteranganInput.value.trim();
                let initialTags = [];
                if (existingValue) {
                    try {
                        // Try parse as JSON array first
                        initialTags = JSON.parse(existingValue);
                    } catch (e) {
                        // Fallback: split by newline for old data
                        initialTags = existingValue.split('\n').map(v => v.trim()).filter(v => v);
                    }
                }

                tagifyKeterangan = new Tagify(keteranganInput, {
                    placeholder: 'Ketik keterangan dan tekan Enter...',
                    delimiters: null, // Only Enter key adds tags
                    maxTags: 20,
                    dropdown: {
                        enabled: 0 // No dropdown suggestions
                    },
                    editTags: 1, // Allow editing tags
                    keepInvalidTags: false,
                    backspace: "edit", // Backspace to edit last tag
                    addTagOnBlur: true, // Add tag on blur
                    templates: {
                        tag: function (tagData) {
                            return `<tag title="${tagData.value}" contenteditable='false' spellcheck='false' tabIndex="-1" 
                                class="tagify__tag bg-red-100 border-red-300 text-red-800 hover:bg-red-200" 
                                ${this.getAttributes(tagData)}>
                                <x title='Hapus' class='tagify__tag__removeBtn' role='button' aria-label='remove tag' style='width: 14px; height: 14px; margin-right: 4px;'>
                                    <svg width="14" height="14" viewBox="0 0 14 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M10.5 3.5L3.5 10.5M3.5 3.5L10.5 10.5" stroke="#DC2626" stroke-width="1.5" stroke-linecap="round"/>
                                    </svg>
                                </x>
                                <span class='tagify__tag-text'>${tagData.value}</span>
                            </tag>`;
                        }
                    }
                });

                // Load initial tags if exist
                if (initialTags.length > 0) {
                    tagifyKeterangan.addTags(initialTags);
                }

                // Custom styling untuk disabled state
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

                // Set initial state
                if (keteranganInput.disabled) {
                    tagifyKeterangan.setDisabled(true);
                    updateTagifyState(true);
                }

                // Watch for disabled attribute changes
                const observer = new MutationObserver((mutations) => {
                    mutations.forEach((mutation) => {
                        if (mutation.attributeName === 'disabled') {
                            const isDisabled = keteranganInput.disabled;
                            tagifyKeterangan.setDisabled(isDisabled);
                            updateTagifyState(isDisabled);
                        }
                    });
                });
                observer.observe(keteranganInput, { attributes: true });
            }
        })();

        // Submit handler
        (function () {
            const submitBtn = document.getElementById('prauji-submit');
            const form = document.getElementById('prauji-form');

            if (!submitBtn || !form) return;

            async function confirmAndSubmit() {
                // Client-side validation FIRST
                const hasilEl = form.querySelector('[name="hasil_pra_uji"]');
                const keteranganEl = form.querySelector('[name="keterangan_tidak_lulus_pra_uji"]');

                // 1. Check if hasil is selected
                if (!hasilEl || !hasilEl.value || hasilEl.value === '') {
                    if (window.Swal) {
                        await Swal.fire({ title: 'Validasi', text: 'Pilih hasil Pra Uji sebelum menyimpan.', icon: 'warning' });
                    } else {
                        alert('Pilih hasil Pra Uji sebelum menyimpan.');
                    }
                    return;
                }

                // 2. If Tidak Lulus, check tags
                const hasilVal = String(hasilEl.value);
                if (hasilVal === '1' || hasilVal.toLowerCase() === 'tidak') {
                    // Check if tagify has any tags
                    const tagifyValue = tagifyKeterangan ? tagifyKeterangan.value : [];
                    console.log('Tagify value:', tagifyValue);

                    if (!tagifyValue || tagifyValue.length === 0) {
                        if (window.Swal) {
                            await Swal.fire({ title: 'Validasi', text: 'Tambahkan minimal 1 keterangan tidak lulus.', icon: 'warning' });
                        } else {
                            alert('Tambahkan minimal 1 keterangan tidak lulus.');
                        }
                        return;
                    }
                }

                // 3. Show confirmation dialog
                let ok = false;
                if (window.Swal) {
                    const result = await Swal.fire({
                        title: 'Simpan hasil Pra Uji?',
                        text: 'Pastikan hasil dan keterangan sudah benar sebelum disimpan.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Simpan',
                        cancelButtonText: 'Batal'
                    });
                    ok = result.isConfirmed;
                } else {
                    ok = confirm('Simpan hasil Pra Uji? Pastikan hasil dan keterangan sudah benar.');
                }

                if (!ok) return;

                // Convert tags to JSON array for backend
                let keteranganText = '[]';
                if (tagifyKeterangan) {
                    const tags = tagifyKeterangan.value || [];
                    const tagsArray = tags.map(tag => tag.value.trim());
                    keteranganText = JSON.stringify(tagsArray);
                    console.log('Tags array:', tagsArray);
                    console.log('JSON string:', keteranganText);
                }

                // Build form data manually to ensure converted value is used
                const fd = new FormData();

                // Add all form fields manually
                const hasilPraUji = form.querySelector('[name="hasil_pra_uji"]');
                const penerbitSrut = form.querySelector('[name="penerbit_srut"]');

                if (hasilPraUji) fd.append('hasil_pra_uji', hasilPraUji.value);
                if (penerbitSrut) fd.append('penerbit_srut', penerbitSrut.value);

                // Use converted keterangan text
                fd.append('keterangan_tidak_lulus_pra_uji', keteranganText);

                // Add CSRF token
                const tokenInput = form.querySelector('input[name="_token"]');
                if (tokenInput) fd.append('_token', tokenInput.value);

                // optional: show loading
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
                            await Swal.fire({ title: 'Berhasil', text: json.message || 'Disimpan', icon: 'success' });
                        } else {
                            alert(json.message || 'Disimpan');
                        }
                        // reload to show updated data
                        window.location.reload();
                    } else {
                        if (window.Swal) {
                            Swal.fire({ title: 'Gagal', text: json.message || 'Penyimpanan gagal', icon: 'error' });
                        } else {
                            alert(json.message || 'Penyimpanan gagal');
                        }
                    }
                } catch (err) {
                    console.error(err);
                    if (window.Swal) {
                        Swal.fire({ title: 'Kesalahan', text: 'Terjadi kesalahan saat menyimpan', icon: 'error' });
                    } else {
                        alert('Terjadi kesalahan saat menyimpan');
                    }
                } finally {
                    submitBtn.disabled = false;
                    if (window.Swal) Swal.close();
                }
            }

            if (submitBtn) {
                submitBtn.addEventListener('click', confirmAndSubmit);
            }
        })();

        // Enable/disable keterangan field based on hasil selection
        (function () {
            const hasilSelect = document.querySelector('[name="hasil_pra_uji"]');
            const keteranganField = document.getElementById('keterangan_tidak_lulus_pra_uji');

            if (hasilSelect && keteranganField) {
                // Function to update field state
                const updateFieldState = (enable) => {
                    keteranganField.disabled = !enable;

                    // Update Tagify state
                    if (tagifyKeterangan) {
                        tagifyKeterangan.setDisabled(!enable);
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
                                // Clear tags when disabled
                                tagifyKeterangan.removeAllTags();
                            }
                        }
                    }
                };

                // Set initial state - wait for Tagify to be ready
                setTimeout(() => {
                    const currentValue = hasilSelect.value;
                    updateFieldState(currentValue === '1' || currentValue.toLowerCase() === 'tidak');
                }, 100);

                // Listen for changes
                hasilSelect.addEventListener('change', function () {
                    const value = this.value;
                    updateFieldState(value === '1' || value.toLowerCase() === 'tidak');
                });
            }
        })();
    </script>

    {{-- Global function for red border toggle on tidak lulus --}}
    <script>
        function toggleTidakLulusBorder(selectEl, keteranganId) {
            const isTidakLulus = selectEl.value === '1' || selectEl.value.toLowerCase() === 'tidak';
            const keteranganEl = document.getElementById(keteranganId);

            // Toggle border on select
            if (isTidakLulus) {
                selectEl.classList.remove('border-gray-300', 'focus:border-blue-500', 'focus:ring-blue-200');
                selectEl.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
            } else {
                selectEl.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                selectEl.classList.add('border-gray-300', 'focus:border-blue-500', 'focus:ring-blue-200');
            }

            // Toggle border on keterangan input (and its Tagify wrapper)
            if (keteranganEl) {
                if (isTidakLulus) {
                    keteranganEl.classList.remove('border-gray-300', 'focus:border-blue-500', 'focus:ring-blue-200');
                    keteranganEl.classList.add('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                } else {
                    keteranganEl.classList.remove('border-red-500', 'focus:border-red-500', 'focus:ring-red-200');
                    keteranganEl.classList.add('border-gray-300', 'focus:border-blue-500', 'focus:ring-blue-200');
                }
                // Also style Tagify wrapper if present
                const tagifyWrapper = keteranganEl.closest('.tagify') || keteranganEl.parentElement?.querySelector('.tagify');
                if (tagifyWrapper) {
                    tagifyWrapper.style.borderColor = isTidakLulus ? '#ef4444' : '';
                }
            }
        }
    </script>
</div>