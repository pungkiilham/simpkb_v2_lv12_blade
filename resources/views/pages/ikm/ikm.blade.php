<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Formulir IKM - DISHUB Kota Batu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .opt-label { border: 2px solid #e5e7eb; border-radius: 0.5rem; padding: 0.75rem; cursor: pointer; transition: all .15s; background: #fff; }
        .opt-label:hover { border-color: #93c5fd; }
        .opt-label.opt-active { border-color: #3b82f6; background: #eff6ff; }
    </style>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        <!-- Header with Logo -->
        <div class="text-center mb-8">
            <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-24 mx-auto mb-4">
            <h1 class="text-3xl font-bold text-gray-800">DINAS PERHUBUNGAN KOTA BATU</h1>
            <p class="text-xl text-gray-600">UPT Pengujian Kendaraan Bermotor</p>
        </div>

        <!-- Survey Form -->
        <div class="max-w-3xl mx-auto bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-2xl font-bold text-center text-gray-800 mb-2">Formulir IKM</h2>
            <p class="text-center text-sm text-gray-500 mb-6">Indeks Kepuasan Masyarakat â€” penilaian Anda terhadap layanan kami</p>

            @if (!$buka)
                <div class="mb-6 rounded-lg bg-amber-50 border border-amber-200 text-amber-800 text-sm px-4 py-3 text-center">
                    Formulir hanya dapat diisi pada <b>jam kerja (06.00â€“17.00 WIB)</b>.
                    Silakan kembali pada jam kerja â€” terima kasih atas pengertiannya.
                </div>
            @endif

            <form id="formIkm" action="{{ route('ikm.submit') }}" method="POST" class="space-y-6">
                @csrf
                <!-- Personal Information -->
                <div class="space-y-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">Nama Lengkap <span
                                    class="text-red-500">*</span></label>
                            <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('nama_lengkap') border-red-500 @enderror">
                            @error('nama_lengkap')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-gray-700 font-medium mb-2">No. Telepon</label>
                            <input type="tel" name="no_telepon" value="{{ old('no_telepon') }}"
                                class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 @error('no_telepon') border-red-500 @enderror">
                            @error('no_telepon')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Pertanyaan dinamis (dari Pengaturan IKM) -->
                <div class="space-y-6">
                    <h3 class="text-lg font-semibold text-gray-800">Penilaian Layanan</h3>

                    @forelse ($pertanyaans as $p)
                        <div class="bg-gray-50 p-4 rounded-lg">
                            <p class="text-gray-700 font-medium mb-3">
                                {{ $loop->iteration }}. {{ $p->pertanyaan }}
                                @if ($p->wajib) <span class="text-red-500">*</span> @endif
                            </p>

                            @if ($p->tipe === 'emoji_rating')
                                <div class="flex justify-center gap-3 flex-wrap">
                                    @foreach ([1 => ['ðŸ˜ž', 'Kurang'], 2 => ['ðŸ˜', 'Cukup'], 3 => ['ðŸ˜Š', 'Baik'], 4 => ['ðŸ˜„', 'Sangat Baik']] as $v => [$emo, $lbl])
                                        <label class="opt-label flex flex-col items-center w-24 text-center">
                                            <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $v }}" class="hidden"
                                                {{ $p->wajib ? 'required' : '' }} {{ old('jawaban.' . $p->id) == $v ? 'checked' : '' }}>
                                            <div class="text-4xl mb-1">{{ $emo }}</div>
                                            <span class="text-sm text-gray-600">{{ $lbl }}</span>
                                        </label>
                                    @endforeach
                                </div>

                            @elseif ($p->tipe === 'skala')
                                <div class="flex justify-center gap-3 flex-wrap">
                                    @for ($v = 1; $v <= 5; $v++)
                                        <label class="opt-label flex flex-col items-center w-16 text-center">
                                            <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $v }}" class="hidden"
                                                {{ $p->wajib ? 'required' : '' }} {{ old('jawaban.' . $p->id) == $v ? 'checked' : '' }}>
                                            <div class="w-11 h-11 rounded-full border-2 border-gray-300 flex items-center justify-center text-lg font-bold text-gray-700">{{ $v }}</div>
                                        </label>
                                    @endfor
                                </div>
                                <p class="text-xs text-gray-400 text-center mt-2">1 = paling rendah, 5 = paling tinggi</p>

                            @elseif ($p->tipe === 'pilihan_ganda')
                                <div class="space-y-2">
                                    @foreach ($p->opsi ?? [] as $i => $opsi)
                                        <label class="opt-label flex items-center gap-3">
                                            <input type="radio" name="jawaban[{{ $p->id }}]" value="{{ $i + 1 }}" class="accent-blue-600"
                                                {{ $p->wajib ? 'required' : '' }} {{ old('jawaban.' . $p->id) == ($i + 1) ? 'checked' : '' }}>
                                            <span class="text-sm text-gray-700">{{ $opsi }}</span>
                                        </label>
                                    @endforeach
                                </div>

                            @elseif ($p->tipe === 'text')
                                <input type="text" name="jawaban[{{ $p->id }}]" maxlength="255"
                                    value="{{ old('jawaban.' . $p->id) }}" {{ $p->wajib ? 'required' : '' }}
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500">

                            @else
                                <textarea name="jawaban[{{ $p->id }}]" rows="4" maxlength="2000" {{ $p->wajib ? 'required' : '' }}
                                    class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                    placeholder="Tulis jawaban Anda...">{{ old('jawaban.' . $p->id) }}</textarea>
                            @endif

                            @error('jawaban.' . $p->id)
                                <p class="text-red-500 text-sm mt-2 text-center">{{ $message }}</p>
                            @enderror
                        </div>
                    @empty
                        <p class="text-center text-gray-500 py-4">Belum ada pertanyaan aktif. Hubungi admin UPT.</p>
                    @endforelse
                </div>
                    <!-- Submit Button -->
                    <div class="text-center">
                        <button type="submit" id="btnKirim" @disabled(!$buka)
                            class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                            Kirim Penilaian
                        </button>
                        <p class="text-xs text-gray-400 mt-2">
                            Batas pengiriman wajar: 3x per menit. Formulir hanya melayani jam kerja 06.00â€“17.00 WIB.
                        </p>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        (function () {
            const form = document.getElementById('formIkm');
            const btn = document.getElementById('btnKirim');
            const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
            let saving = false;

            // Styling opsi terpilih (radio)
            function syncOptLabels() {
                document.querySelectorAll('input[type="radio"]').forEach(r => {
                    const label = r.closest('label');
                    if (!label) return;
                    label.classList.toggle('opt-active', r.checked);
                });
            }
            document.addEventListener('change', (e) => {
                if (e.target.matches('input[type="radio"]')) syncOptLabels();
            });
            syncOptLabels();

            // Submit via fetch â†’ notifikasi rapi + tangani 429/422
            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                if (@json(!$buka)) return; // di luar jam kerja: server juga menolak
                if (saving) {
                    Swal.fire({
                        icon: 'info',
                        title: 'Sedang diproses',
                        text: 'Jawaban Anda akan disimpan â€” mohon tungguâ€¦',
                        timer: 1800,
                        showConfirmButton: false,
                    });
                    return;
                }
                saving = true;
                const teksAsli = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Menyimpan jawabanâ€¦';

                try {
                    const res = await fetch(form.action, {
                        method: 'POST',
                        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                        body: new FormData(form),
                    });
                    let data = {};
                    try { data = await res.json(); } catch (err) { /* non-JSON */ }

                    if (res.status === 429) {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Terlalu Sering Mengirim',
                            text: 'Mohon tunggu Â±1 menit sebelum mengirim ulang. Jawaban belum tersimpan.',
                            confirmButtonColor: '#d97706',
                        });
                    } else if (data.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: data.message || 'Jawaban Anda telah disimpan.',
                            confirmButtonColor: '#059669',
                        });
                        form.reset();
                        syncOptLabels();
                    } else {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Periksa Jawaban',
                            text: data.message || 'Mohon lengkapi semua field yang diperlukan.',
                            confirmButtonColor: '#dc2626',
                        });
                    }
                } catch (err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Koneksi Bermasalah',
                        text: 'Jawaban belum tersimpan. Periksa koneksi lalu coba lagi.',
                        confirmButtonColor: '#dc2626',
                    });
                } finally {
                    saving = false;
                    btn.disabled = @json(!$buka);
                    btn.textContent = teksAsli;
                }
            });

            // Flash non-fetch (fallback redirect) + validasi server
            @if (session('success'))
                Swal.fire({ title: 'Berhasil!', text: @json(session('success')), icon: 'success', confirmButtonColor: '#059669' });
            @endif
            @if (session('error'))
                Swal.fire({ title: 'Perhatian!', text: @json(session('error')), icon: 'warning', confirmButtonColor: '#d97706' });
            @endif
            @if ($errors->any())
                Swal.fire({ title: 'Periksa Input!', text: 'Mohon lengkapi semua field yang diperlukan dengan benar.', icon: 'warning', confirmButtonColor: '#dc2626' });
            @endif
        })();
    </script>
</body>

</html>
