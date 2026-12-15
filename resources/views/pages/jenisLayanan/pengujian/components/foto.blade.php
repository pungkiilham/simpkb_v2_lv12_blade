<div class="space-y-8">
    <!-- Foto kendaraan -->
    <div class="space-y-6">
        <form id="foto-form" action="{{ route('pengujian.foto.store', $pengujian->id ?? 0) }}" method="POST"
            enctype="multipart/form-data">
            @csrf
            <div
                class="flex justify-between items-center bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg px-2 py-1">
                <h2 class="text-lg font-bold text-white">1. Foto Kendaraan</h2>
                @if(!empty($is_editable) && $is_editable === true)
                    <button id="foto-submit" type="button"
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

            <div class="grid grid-cols-2 gap-4 mt-4">
                <!-- Foto Depan -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Depan</label>
                    <input type="file" name="foto_depan" id="foto_depan" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        onchange="previewImage(this, 'preview_foto_depan', 'no_foto_depan')">
                    <div id="preview_foto_depan" class="{{ !empty($pengujian->foto_depan) ? 'mt-2' : 'hidden mt-2' }}">
                        <img src="{{ !empty($pengujian->foto_depan) ? '/' . $pengujian->foto_depan : '#' }}" alt="Foto Depan"
                            class="h-24 w-auto object-cover rounded-lg border-2 border-gray-200"
                            onerror="onFotoError(this, 'preview_foto_depan', 'no_foto_depan')">
                    </div>
                    <div id="no_foto_depan" class="{{ !empty($pengujian->foto_depan) ? 'hidden' : '' }} mt-2 flex items-center gap-2 text-sm text-amber-700 bg-amber-50 border border-amber-300 rounded-lg px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Foto tidak tersedia, silahkan upload ulang</span>
                    </div>
                </div>

                <!-- Foto Belakang -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Belakang</label>
                    <input type="file" name="foto_belakang" id="foto_belakang" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        onchange="previewImage(this, 'preview_foto_belakang', 'no_foto_belakang')">
                    <div id="preview_foto_belakang" class="{{ !empty($pengujian->foto_belakang) ? 'mt-2' : 'hidden mt-2' }}">
                        <img src="{{ !empty($pengujian->foto_belakang) ? '/' . $pengujian->foto_belakang : '#' }}" alt="Foto Belakang"
                            class="h-24 w-auto object-cover rounded-lg border-2 border-gray-200"
                            onerror="onFotoError(this, 'preview_foto_belakang', 'no_foto_belakang')">
                    </div>
                    <div id="no_foto_belakang" class="{{ !empty($pengujian->foto_belakang) ? 'hidden' : '' }} mt-2 flex items-center gap-2 text-sm text-amber-700 bg-amber-50 border border-amber-300 rounded-lg px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Foto tidak tersedia, silahkan upload ulang</span>
                    </div>
                </div>

                <!-- Foto kiri -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Kiri</label>
                    <input type="file" name="foto_kiri" id="foto_kiri" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        onchange="previewImage(this, 'preview_foto_kiri', 'no_foto_kiri')">
                    <div id="preview_foto_kiri" class="{{ !empty($pengujian->foto_kiri) ? 'mt-2' : 'hidden mt-2' }}">
                        <img src="{{ !empty($pengujian->foto_kiri) ? '/' . $pengujian->foto_kiri : '#' }}" alt="Foto Kiri"
                            class="h-24 w-auto object-cover rounded-lg border-2 border-gray-200"
                            onerror="onFotoError(this, 'preview_foto_kiri', 'no_foto_kiri')">
                    </div>
                    <div id="no_foto_kiri" class="{{ !empty($pengujian->foto_kiri) ? 'hidden' : '' }} mt-2 flex items-center gap-2 text-sm text-amber-700 bg-amber-50 border border-amber-300 rounded-lg px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Foto tidak tersedia, silahkan upload ulang</span>
                    </div>
                </div>

                <!-- Foto kanan -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-gray-700">Foto Kanan</label>
                    <input type="file" name="foto_kanan" id="foto_kanan" accept="image/*"
                        class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        onchange="previewImage(this, 'preview_foto_kanan', 'no_foto_kanan')">
                    <div id="preview_foto_kanan" class="{{ !empty($pengujian->foto_kanan) ? 'mt-2' : 'hidden mt-2' }}">
                        <img src="{{ !empty($pengujian->foto_kanan) ? '/' . $pengujian->foto_kanan : '#' }}" alt="Foto Kanan"
                            class="h-24 w-auto object-cover rounded-lg border-2 border-gray-200"
                            onerror="onFotoError(this, 'preview_foto_kanan', 'no_foto_kanan')">
                    </div>
                    <div id="no_foto_kanan" class="{{ !empty($pengujian->foto_kanan) ? 'hidden' : '' }} mt-2 flex items-center gap-2 text-sm text-amber-700 bg-amber-50 border border-amber-300 rounded-lg px-3 py-2">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="size-5 shrink-0">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                        </svg>
                        <span>Foto tidak tersedia, silahkan upload ulang</span>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    function onFotoError(img, previewId, noPhotoId) {
        img.parentElement.classList.add('hidden');
        const noPhoto = document.getElementById(noPhotoId);
        if (noPhoto) noPhoto.classList.remove('hidden');
    }

    function previewImage(input, previewId, noPhotoId) {
        const preview = document.getElementById(previewId);
        const previewImg = preview.querySelector('img');
        const noPhoto = noPhotoId ? document.getElementById(noPhotoId) : null;

        if (input.files && input.files[0]) {
            const reader = new FileReader();

            reader.onload = function (e) {
                previewImg.src = e.target.result;
                preview.classList.remove('hidden');
                if (noPhoto) noPhoto.classList.add('hidden');
            }

            reader.readAsDataURL(input.files[0]);
        } else {
            previewImg.src = '#';
            preview.classList.add('hidden');
        }
    }
</script>

<script>
    // Improved vanilla JS image validation, compression (>500KB), and SweetAlert2 confirmation (if available)
    (function () {
        const form = document.getElementById('foto-form');
        const submitBtn = document.getElementById('foto-submit');

        const MAX_SIZE = 500 * 1024; // 500 KB
        const allowedTypes = ['image/jpeg', 'image/png', 'image/webp', 'image/heic', 'image/heif'];

        function dataURLtoBlob(dataurl) {
            var arr = dataurl.split(','), mime = arr[0].match(/:(.*?);/)[1], bstr = atob(arr[1]), n = bstr.length, u8arr = new Uint8Array(n);
            while (n--) {
                u8arr[n] = bstr.charCodeAt(n);
            }
            return new Blob([u8arr], { type: mime });
        }

        function compressImage(file, quality = 0.9) {
            return new Promise((resolve, reject) => {
                const img = new Image();
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.onload = function () {
                        const canvas = document.createElement('canvas');
                        const ctx = canvas.getContext('2d');
                        canvas.width = img.width;
                        canvas.height = img.height;
                        ctx.drawImage(img, 0, 0);

                        // prefer matching output type when possible
                        let outputType = file.type === 'image/png' ? 'image/png' : (file.type === 'image/webp' ? 'image/webp' : 'image/jpeg');
                        let q = quality;
                        let dataUrl = canvas.toDataURL(outputType, q);

                        (function shrink() {
                            try {
                                const blob = dataURLtoBlob(dataUrl);
                                if (blob.size <= MAX_SIZE) {
                                    resolve(blob);
                                    return;
                                }

                                // If PNG can't be compressed by quality param, try converting to JPEG/WebP
                                if (outputType === 'image/png') {
                                    outputType = 'image/jpeg';
                                    q = 0.9; // start higher for jpeg
                                    dataUrl = canvas.toDataURL(outputType, q);
                                    shrink();
                                    return;
                                }

                                // reduce quality progressively for lossy formats
                                if (q > 0.3) {
                                    q = Math.max(0.3, q - 0.1);
                                    dataUrl = canvas.toDataURL(outputType, q);
                                    shrink();
                                } else {
                                    // quality floor reached, return current blob
                                    resolve(blob);
                                }
                            } catch (err) {
                                reject(err);
                            }
                        })();
                    };
                    img.onerror = reject;
                    img.src = e.target.result;
                };
                reader.onerror = reject;
                reader.readAsDataURL(file);
            });
        }

        async function prepareFiles() {
            const inputs = ['foto_depan', 'foto_belakang', 'foto_kiri', 'foto_kanan'];
            const fd = new FormData();
            for (const name of inputs) {
                const input = document.getElementById(name);
                if (!input || !input.files || !input.files[0]) continue;
                const file = input.files[0];
                if (!allowedTypes.includes(file.type)) {
                    alert('Tipe file tidak diizinkan: ' + file.type);
                    return null;
                }
                let blob = file;
                const rawTypes = ['image/heic', 'image/heif'];
                if (file.size > MAX_SIZE && !rawTypes.includes(file.type)) {
                    try {
                        blob = await compressImage(file, 0.9);
                    } catch (e) {
                        console.error('Compress error', e);
                        alert('Gagal mengompres gambar');
                        return null;
                    }
                }
                // ensure filename extension matches blob MIME type if conversion happened
                let filename = file.name;
                try {
                    const mime = blob.type;
                    const extMap = { 'image/jpeg': 'jpg', 'image/png': 'png', 'image/webp': 'webp', 'image/heic': 'heic', 'image/heif': 'heif' };
                    const targetExt = extMap[mime] || file.name.split('.').pop();
                    // replace extension
                    if (file.name && file.name.includes('.')) {
                        filename = file.name.replace(/\.[^/.]+$/, '.' + targetExt);
                    } else {
                        filename = file.name + '.' + targetExt;
                    }
                } catch (e) {
                    // fallback to original name
                    filename = file.name;
                }

                fd.append(name, blob, filename);
            }
            return fd;
        }

        if (submitBtn) {
            submitBtn.addEventListener('click', async function (e) {
                e.preventDefault();
                const fd = await prepareFiles();
                if (fd === null) return;

                // Use SweetAlert2 if available, otherwise fallback to browser confirm
                const confirmUpload = async () => {
                    if (window.Swal) {
                        const result = await Swal.fire({
                            title: 'Simpan foto kendaraan?',
                            text: 'Pastikan file sudah benar sebelum disimpan.',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonText: 'Simpan',
                            cancelButtonText: 'Batal'
                        });
                        return result.isConfirmed;
                    } else {
                        return confirm('Simpan foto kendaraan? Pastikan file sudah benar.');
                    }
                };

                const ok = await confirmUpload();
                if (!ok) return;

                // Append CSRF token
                const tokenInput = document.querySelector('input[name="_token"]');
                if (tokenInput) fd.append('_token', tokenInput.value);

                // Show uploading indicator when Swal available
                let loadingSwal = false;
                if (window.Swal) {
                    Swal.fire({
                        title: 'Mengunggah...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });
                    loadingSwal = true;
                }

                const action = form.getAttribute('action');
                try {
                    submitBtn.disabled = true;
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
                                text: json.message || 'Upload berhasil',
                                icon: 'success'
                            });
                        } else {
                            alert(json.message || 'Upload berhasil');
                        }
                        window.location.reload();
                    } else {
                        if (window.Swal) {
                            Swal.fire({ title: 'Gagal', text: json.message || 'Upload gagal', icon: 'error' });
                        } else {
                            alert(json.message || 'Upload gagal');
                        }
                    }
                } catch (err) {
                    console.error(err);
                    if (window.Swal) {
                        Swal.fire({ title: 'Kesalahan', text: 'Terjadi kesalahan saat upload', icon: 'error' });
                    } else {
                        alert('Terjadi kesalahan saat upload');
                    }
                } finally {
                    submitBtn.disabled = false;
                    if (loadingSwal && window.Swal) Swal.close();
                }
            });
        }

    })();
</script>