@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">

        <input type="hidden" id="rlCsrfToken" value="{{ csrf_token() }}">

        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex items-center">
                <div class="p-1.5 bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg mr-2 flex-shrink-0">
                    <svg class="w-5 h-5 md:w-6 md:h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Rekom Langsung</h1>
                    <p class="text-sm text-gray-500 mt-0.5">Proses rekomendasi Mutasi / Numpang Keluar langsung dari kendaraan — tanpa pendaftaran. <span class="font-semibold text-amber-600">Khusus role vendor.</span></p>
                </div>
            </div>
        </div>

        <!-- Info -->
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 md:p-4 mb-4">
            <div class="flex items-start gap-2">
                <svg class="w-5 h-5 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="text-xs md:text-sm text-amber-800 leading-relaxed">
                    Alur: <b>cari kendaraan</b> → form terisi otomatis → <b>pilih jenis layanan &amp; area tujuan</b> →
                    <b>Cek Status</b> (data ke sistem kementrian, read-only) → <b>Proses Rekom</b> (daftar rekomendasi).
                    Tombol proses hanya aktif setelah cek status berhasil (maks 30 menit).
                    <b>Setiap aksi tercatat</b> di Log Aktivitas + tabel riwayat di bawah, dan dapat diekspor Excel.
                </p>
            </div>
        </div>

        <!-- Cari Kendaraan -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h2 class="font-bold text-gray-800">1. Cari Kendaraan</h2>
            </div>
            <form method="GET" action="{{ route('rekom.langsung') }}" class="flex flex-col md:flex-row gap-2 mb-3">
                <input type="text" name="q" value="{{ $q }}" placeholder="Nopol / nomor uji / nama pemilik…"
                    class="flex-1 border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                <div class="flex gap-2">
                    <button type="submit"
                        class="px-4 py-2 text-sm font-medium text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm">
                        Cari
                    </button>
                    @if ($q !== '')
                        <a href="{{ route('rekom.langsung') }}"
                            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            @if ($q === '')
                <p class="text-sm text-gray-400 py-4 text-center">Ketik nopol / nomor uji / nama pemilik, lalu tekan Cari.</p>
            @elseif ($kendaraans->isEmpty())
                <p class="text-sm text-gray-400 py-4 text-center">Kendaraan tidak ditemukan.</p>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nopol</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nouji</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Pemilik</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">No Rangka</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Area</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($kendaraans as $k)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm font-medium text-gray-900">{{ $k->nomor_kendaraan ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm font-mono text-gray-700">{{ $k->nomor_uji ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ $k->nama_pemilik ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm font-mono text-gray-700">{{ $k->nomor_rangka ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-700">{{ $k->area->area_name ?? '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            <button type="button"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors shadow-sm
                                                    {{ empty($k->nomor_uji) ? 'opacity-40 cursor-not-allowed' : '' }}"
                                                {{ empty($k->nomor_uji) ? 'disabled title="Nomor uji kosong — tidak bisa diproses"' : '' }}
                                                data-id="{{ $k->id }}"
                                                data-nopol="{{ $k->nomor_kendaraan }}"
                                                data-nouji="{{ $k->nomor_uji }}"
                                                data-nama="{{ $k->nama_pemilik }}"
                                                data-norangka="{{ $k->nomor_rangka }}"
                                                data-areacode="{{ $k->area->area_code ?? '' }}"
                                                data-areaname="{{ $k->area->area_name ?? '' }}"
                                                onclick="bukaRekom(this)">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                </svg>
                                                Rekom
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Ditampilkan maks. 25 kendaraan — persempit pencarian bila lebih.</p>
            @endif
        </div>

        <!-- Riwayat -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-3">
                <h2 class="font-bold text-gray-800">2. Riwayat Rekom Langsung <span class="text-xs font-normal text-gray-400">(15 terbaru)</span></h2>
                <a href="{{ route('rekom.langsung.export') }}"
                    class="shrink-0 inline-flex items-center gap-1.5 px-3 py-2 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Ekspor Excel
                </a>
            </div>

            @if ($logs->isEmpty())
                <p class="text-sm text-gray-400 py-6 text-center">Belum ada aksi Rekom Langsung.</p>
            @else
                <div class="overflow-x-auto -mx-3 md:-mx-4">
                    <div class="inline-block min-w-full align-middle">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-32">Waktu</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Vendor</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kendaraan</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jenis</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-20">Area</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-28">Aksi</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Hasil</th>
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Pesan</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($logs as $r)
                                    <tr class="hover:bg-gray-50 transition-colors">
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-500">{{ $r->created_at->format('d/m/Y H:i') }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->user_name ?: '-' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                            {{ $r->nopol ?: '—' }}<br><span class="text-xs text-gray-400 font-mono">{{ $r->nouji ?: '-' }}</span>
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->jenis_label ?: '-' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->area_code_tujuan ?: '-' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->aksi === 'proses')
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-purple-100 text-purple-700">PROSES</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-blue-100 text-blue-700">CEK</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->success)
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-green-100 text-green-700">BERHASIL</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-red-100 text-red-700">GAGAL</span>
                                            @endif
                                        </td>
                                        <td class="px-3 md:px-4 py-3 text-sm text-gray-600 max-w-xs">
                                            <span class="block truncate" title="{{ $r->message }}">{{ $r->message ?: '—' }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                <p class="text-xs text-gray-400 mt-2">Riwayat lengkap (hingga 10.000 baris) tersedia lewat <b>Ekspor Excel</b>.</p>
            @endif
        </div>
    </div>

    <!-- Modal Form Rekom -->
    <div id="rlModal" class="hidden fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-black bg-opacity-50" onclick="tutupRekom()"></div>
        <div class="relative min-h-screen flex items-start justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-xl mt-10 mb-10">
                <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">
                    <div>
                        <h3 class="font-bold text-gray-800">Form Rekom Langsung</h3>
                        <p class="text-xs text-gray-500 mt-0.5">Data kendaraan terisi otomatis — lengkapi jenis layanan &amp; area tujuan.</p>
                    </div>
                    <button type="button" onclick="tutupRekom()" class="text-gray-400 hover:text-gray-600 p-1" title="Tutup">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <div class="px-5 py-4 space-y-4">
                    <!-- Info kendaraan (read-only) -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-0.5">Nopol</label>
                            <p id="rlNopol" class="text-sm font-semibold text-gray-800"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-0.5">Nomor Uji</label>
                            <p id="rlNouji" class="text-sm font-mono text-gray-800"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-0.5">Nama Pemilik</label>
                            <p id="rlNama" class="text-sm text-gray-800"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold uppercase text-gray-400 mb-0.5">No Rangka</label>
                            <p id="rlNorangka" class="text-sm font-mono text-gray-800"></p>
                        </div>
                    </div>

                    <!-- Jenis layanan -->
                    <div>
                        <label for="rlJenis" class="block text-xs font-bold text-gray-600 mb-1">Jenis Layanan</label>
                        <select id="rlJenis"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @foreach ($jenisList as $j)
                                <option value="{{ $j->id }}">{{ $j->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Area tujuan -->
                    <div>
                        <label for="rlArea" class="block text-xs font-bold text-gray-600 mb-1">Area Tujuan <span class="font-normal text-gray-400">(default = area kendaraan)</span></label>
                        <select id="rlArea"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            @foreach ($areas as $a)
                                <option value="{{ $a->area_code }}">{{ $a->area_code }} — {{ $a->area_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <p id="rlStatus" class="text-xs p-3 rounded-lg border hidden"></p>

                    <!-- Aksi -->
                    <div class="flex flex-col md:flex-row gap-2 pt-1">
                        <button type="button" id="rlCekBtn" onclick="rlCek()"
                            class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                            Cek Status Kemenhub
                        </button>
                        <button type="button" id="rlProsesBtn" onclick="rlProses()" disabled
                            class="flex-1 px-4 py-2.5 text-sm font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-all shadow-sm disabled:opacity-40 disabled:cursor-not-allowed">
                            Proses Rekom
                        </button>
                    </div>
                    <p class="text-[10px] text-gray-400">Proses Rekom mengirim data ke sistem kementrian (insertexam) — hanya aktif setelah Cek Status berhasil (valid 30 menit).</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let rlKendaraan = null;
            let rlBusy = false;

            const modal = document.getElementById('rlModal');
            const statusEl = document.getElementById('rlStatus');
            const cekBtn = document.getElementById('rlCekBtn');
            const prosesBtn = document.getElementById('rlProsesBtn');
            const jenisSel = document.getElementById('rlJenis');
            const areaSel = document.getElementById('rlArea');

            window.bukaRekom = function (btn) {
                rlKendaraan = {
                    id: btn.dataset.id,
                    nopol: btn.dataset.nopol,
                    nouji: btn.dataset.nouji,
                    nama: btn.dataset.nama,
                    norangka: btn.dataset.norangka,
                    areacode: btn.dataset.areacode,
                    areaname: btn.dataset.areaname
                };
                document.getElementById('rlNopol').textContent = rlKendaraan.nopol || '—';
                document.getElementById('rlNouji').textContent = rlKendaraan.nouji || '—';
                document.getElementById('rlNama').textContent = rlKendaraan.nama || '—';
                document.getElementById('rlNorangka').textContent = rlKendaraan.norangka || '—';
                if (rlKendaraan.areacode) { areaSel.value = rlKendaraan.areacode; }
                rlSetStatus('hidden', '');
                prosesBtn.disabled = true;
                cekBtn.disabled = false;
                cekBtn.textContent = 'Cek Status Kemenhub';
                modal.classList.remove('hidden');
            };

            window.tutupRekom = function () {
                modal.classList.add('hidden');
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) tutupRekom();
            });

            function rlSetStatus(kind, msg) {
                statusEl.className = 'text-xs p-3 rounded-lg border';
                if (kind === 'info') statusEl.className += ' bg-blue-50 text-blue-700 border-blue-200';
                else if (kind === 'success') statusEl.className += ' bg-green-50 text-green-700 border-green-200';
                else if (kind === 'error') statusEl.className += ' bg-red-50 text-red-700 border-red-200';
                statusEl.textContent = msg;
                statusEl.classList.toggle('hidden', !msg);
            }

            async function rlKirim(endpoint) {
                if (rlBusy) return null;
                rlBusy = true;
                const res = await fetch(endpoint, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('rlCsrfToken').value,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        kendaraan_id: rlKendaraan.id,
                        jenis_pengujian_id: jenisSel.value,
                        area_code_tujuan: areaSel.value
                    })
                }).catch(function () { return null; });
                rlBusy = false;
                if (!res) return { success: false, message: 'Tidak dapat terhubung ke server.' };
                const d = await res.json().catch(function () { return {}; });
                return d;
            }

            window.rlCek = async function () {
                cekBtn.disabled = true;
                cekBtn.textContent = 'Mengecek…';
                rlSetStatus('info', 'Menghubungi sistem kementrian…');
                const d = await rlKirim('{{ route('rekom.langsung.cek') }}');
                cekBtn.textContent = 'Cek Status Kemenhub';
                if (d && d.success) {
                    prosesBtn.disabled = false;
                    rlSetStatus('success', 'Cek status berhasil — data kendaraan terdaftar di sistem kementrian. Tombol Proses Rekom aktif.');
                } else {
                    prosesBtn.disabled = true;
                    rlSetStatus('error', (d && d.message) ? d.message : 'Cek status gagal.');
                }
                cekBtn.disabled = false;
            };

            window.rlProses = async function () {
                if (prosesBtn.disabled) return;
                prosesBtn.disabled = true;
                prosesBtn.textContent = 'Memproses…';
                rlSetStatus('info', 'Memproses rekomendasi ke sistem kementrian…');
                const d = await rlKirim('{{ route('rekom.langsung.proses') }}');
                prosesBtn.textContent = 'Proses Rekom';
                if (d && d.success) {
                    rlSetStatus('success', 'Rekom berhasil diproses dan diterima' + (d.processed_at ? ' (' + d.processed_at + ')' : '') + '.');
                } else {
                    rlSetStatus('error', (d && d.message) ? d.message : 'Proses gagal.');
                    // setelah gagal, wajib cek ulang sebelum bisa proses lagi
                    prosesBtn.disabled = true;
                }
                if (!d || !d.success) cekBtn.disabled = false;
            };
        })();
    </script>
@endsection