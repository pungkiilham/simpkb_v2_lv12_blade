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
                    <p class="text-sm text-gray-500 mt-0.5">Layanan kementrian langsung dari nomor uji — tanpa pendaftaran. Cek Status untuk <b>semua role</b>; <span class="font-semibold text-amber-600">Kirim Rekom khusus vendor</span> (role lain gunakan alur Pendaftaran).</p>
                </div>
            </div>
        </div>

        <!-- Dua form: grid card (rev-2b) -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-4 items-start">

            <!-- CARD: CEK STATUS -->
            <div class="bg-white rounded-xl shadow-lg p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="p-1.5 bg-blue-100 rounded-lg">
                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                    </span>
                    <h2 class="font-bold text-gray-800">Cek Status</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-green-100 text-green-700 uppercase">Read-only</span>
                </div>
                <p class="text-xs text-gray-500 mb-3">Lihat data penerbitan terakhir kendaraan di sistem kementrian (API <i>CEK DATA PENERBITAN TERAKHIR</i>). Tidak mengubah data apa pun.</p>

                <label for="rlCekNouji" class="block text-xs font-bold text-gray-600 mb-1">Nomor Uji (No Uji) <span class="text-red-500">*</span></label>
                <input type="text" id="rlCekNouji" placeholder="Ketik nomor uji…" autocomplete="off"
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-blue-500 focus:border-blue-500 mb-3">

                <button type="button" id="rlCekBtn" onclick="rlCek()"
                    class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-gradient-to-r from-blue-500 to-blue-600 rounded-lg hover:from-blue-600 hover:to-blue-700 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Cek Status
                </button>

                <div class="mt-3 space-y-2">
                    <p id="rlCekStatus" class="text-xs p-3 rounded-lg border hidden"></p>
                    <div id="rlCekData" class="hidden border border-green-200 bg-green-50 rounded-lg p-3">
                        <p class="text-[10px] font-bold uppercase text-green-700 mb-2">Data Penerbitan Terakhir</p>
                        <dl id="rlCekDataGrid" class="grid grid-cols-2 gap-x-3 gap-y-1.5 text-xs"></dl>
                    </div>
                    <details id="rlCekRaw" class="hidden">
                        <summary class="text-xs font-semibold text-gray-500 cursor-pointer hover:text-gray-700">Response API mentah</summary>
                        <pre id="rlCekRawPre" class="mt-2 p-3 rounded-lg text-[10px] leading-relaxed"
                            style="background-color:#0f172a;color:#4ade80;height:208px;overflow-y:auto;white-space:pre-wrap;word-break:break-word;"></pre>
                    </details>
                </div>
            </div>

            <!-- CARD: KIRIM REKOM -->
            <div class="bg-white rounded-xl shadow-lg p-4">
                <div class="flex items-center gap-2 mb-1">
                    <span class="p-1.5 bg-amber-100 rounded-lg">
                        <svg class="w-4 h-4 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                    </span>
                    <h2 class="font-bold text-gray-800">Kirim Rekom</h2>
                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-red-100 text-red-700 uppercase">Menulis ke kementrian</span>
                    @unless ($isVendor)
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-gray-200 text-gray-600 uppercase">Khusus vendor</span>
                    @endunless
                </div>
                <p class="text-xs text-gray-500 mb-3">Kirim rekomendasi Numpang Uji Keluar / Mutasi Keluar (API <i>SEND DATA NUMPANG UJI KELUAR / MUTASI KELUAR</i>). Selalu dengan konfirmasi.</p>

                @if (! $isVendor)
                    <div class="mb-3 p-3 rounded-lg border border-amber-200 bg-amber-50 text-xs text-amber-700">
                        <b>Kirim Rekom hanya untuk vendor.</b> Role Anda dapat memakai <b>Cek Status</b> (read-only) — untuk Numpang Uji Keluar / Mutasi Keluar gunakan menu <b>Pendaftaran</b> (grup Jenis Layanan).
                    </div>
                @endif

                <label for="rlKirimNouji" class="block text-xs font-bold text-gray-600 mb-1">Nomor Uji (No Uji) <span class="text-red-500">*</span></label>
                <input type="text" id="rlKirimNouji" placeholder="Ketik nomor uji…" autocomplete="off" @disabled(! $isVendor)
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm font-mono focus:ring-2 focus:ring-amber-500 focus:border-amber-500 mb-3">

                <label for="rlJenis" class="block text-xs font-bold text-gray-600 mb-1">Status Penerbitan <span class="text-red-500">*</span></label>
                <select id="rlJenis" @disabled(! $isVendor)
                    class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-3 focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    @foreach ($jenisList as $j)
                        <option value="{{ $j->id }}">{{ $j->name }}</option>
                    @endforeach
                </select>

                <label for="rlArea" class="block text-xs font-bold text-gray-600 mb-1">Area Tujuan <span class="text-red-500">*</span></label>
                <select id="rlArea" @disabled(! $isVendor) class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm mb-1 focus:ring-2 focus:ring-amber-500 focus:border-amber-500">
                    @foreach ($areas as $a)
                        <option value="{{ $a->area_code }}">{{ $a->area_code }} — {{ $a->area_name }}</option>
                    @endforeach
                </select>
                <p class="text-[10px] text-gray-400 mb-3">Dropdown dengan pencarian — mulai mengetik nama/kode area untuk memfilter.</p>

                <button type="button" id="rlKirimBtn" onclick="rlKonfirmasi()" @disabled(! $isVendor)
                    class="w-full px-4 py-2.5 text-sm font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-all shadow-sm disabled:opacity-50 disabled:cursor-not-allowed">
                    Kirim Rekom
                </button>

                <div class="mt-3 space-y-2">
                    <p id="rlKirimStatus" class="text-xs p-3 rounded-lg border hidden"></p>
                    <details id="rlKirimRaw" class="hidden">
                        <summary class="text-xs font-semibold text-gray-500 cursor-pointer hover:text-gray-700">Response API mentah</summary>
                        <pre id="rlKirimRawPre" class="mt-2 p-3 rounded-lg text-[10px] leading-relaxed"
                            style="background-color:#0f172a;color:#4ade80;height:208px;overflow-y:auto;white-space:pre-wrap;word-break:break-word;"></pre>
                    </details>
                </div>
            </div>
        </div>
        <!-- Riwayat (cari kendaraan = filter riwayat, rev-2b) -->
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-2 mb-3">
                <div class="flex items-center gap-2 shrink-0">
                    <h2 class="font-bold text-gray-800">Riwayat Rekom Langsung</h2>
                    <span class="text-xs font-normal text-gray-400">(15 terbaru)</span>
                </div>
                <div class="flex items-center gap-2">
                    <form method="GET" action="{{ route('rekom.langsung') }}" class="flex items-center gap-1.5">
                        <input type="text" name="q" value="{{ $q }}" placeholder="Cari nopol / nouji / nama…"
                            class="w-44 border border-gray-300 rounded-lg px-2.5 py-1.5 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <button type="submit" title="Cari di riwayat"
                            class="shrink-0 inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-semibold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            Cari
                        </button>
                        @if ($q !== '')
                            <a href="{{ route('rekom.langsung') }}" title="Reset pencarian"
                                class="shrink-0 px-2 py-1.5 text-xs font-medium text-gray-600 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                                Reset
                            </a>
                        @endif
                    </form>
                    <a href="{{ route('rekom.langsung.export') }}"
                        class="shrink-0 inline-flex items-center gap-1.5 px-2.5 py-1.5 text-xs font-semibold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors shadow-sm">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Ekspor Excel
                    </a>
                </div>
            </div>

            @if ($logs->isEmpty())
                <p class="text-sm text-gray-400 py-6 text-center">
                    {{ $q !== '' ? 'Tidak ada riwayat untuk pencarian "' . $q . '".' : 'Belum ada aksi Rekom Langsung.' }}
                </p>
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
                                    <th class="px-3 md:px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider w-24">Aksi</th>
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
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->jenis_label ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm text-gray-700">{{ $r->area_code_tujuan ?: '—' }}</td>
                                        <td class="px-3 md:px-4 py-3 whitespace-nowrap text-sm">
                                            @if ($r->aksi === 'kirim')
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-purple-100 text-purple-700">KIRIM</span>
                                            @elseif ($r->aksi === 'cek')
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-blue-100 text-blue-700">CEK</span>
                                            @else
                                                <span class="px-2 py-0.5 inline-flex text-[10px] leading-4 font-bold rounded-full bg-gray-200 text-gray-600">PROSES</span>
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

    <!-- Konfirmasi Kirim (fallback bila Swal/CDN tidak tersedia; gaya utama = Swal) -->
    <div id="rlConfirm" class="hidden fixed inset-0 z-50 overflow-y-auto">
        <div class="fixed inset-0" style="background-color:rgba(0,0,0,0.5)" onclick="tutupConfirm()"></div>
        <div class="relative min-h-screen flex items-center justify-center p-4">
            <div class="relative bg-white rounded-xl shadow-2xl w-full max-w-sm p-5">
                <h3 class="font-bold text-gray-800 mb-2">Kirim ke sistem kementrian?</h3>
                <p id="rlConfirmText" class="text-sm text-gray-600 mb-4 leading-relaxed"></p>
                <div class="flex gap-2 justify-end">
                    <button type="button" onclick="tutupConfirm()"
                        class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">
                        Batal
                    </button>
                    <button type="button" id="rlConfirmYes" onclick="rlKirimEksekusi()"
                        class="px-4 py-2 text-sm font-semibold text-white bg-amber-500 rounded-lg hover:bg-amber-600 transition-colors">
                        Ya, Kirim
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            let rlBusy = false;
            let rlSelect2Ok = false;
            const rlIsVendor = @json($isVendor); // rev-3: Kirim Rekom vendor-only (UI); server = guard 403

            const cekUrl = '{{ route('rekom.langsung.cek') }}';
            const kirimUrl = '{{ route('rekom.langsung.kirim') }}';

            const el = (id) => document.getElementById(id);

            // Dropdown area dengan pencarian (Select2 bawaan layout; fallback native)
            // — hanya di-init utk vendor (select non-vendor di-disable, tak perlu Search)
            function rlSelect2Area() {
                if (!rlIsVendor || rlSelect2Ok) return;
                if (window.jQuery && jQuery.fn.select2) {
                    try {
                        jQuery('#rlArea').select2({ width: '100%', placeholder: 'Cari / pilih area tujuan…' });
                        rlSelect2Ok = true;
                    } catch (e) { /* native select tetap terpakai */ }
                }
            }
            rlSelect2Area();

            window.tutupConfirm = function () { el('rlConfirm').classList.add('hidden'); };

            function rlSetStatus(id, kind, msg) {
                const st = el(id);
                st.className = 'text-xs p-3 rounded-lg border ' + (
                    kind === 'success' ? 'bg-green-50 text-green-700 border-green-200'
                        : kind === 'error' ? 'bg-red-50 text-red-700 border-red-200'
                            : 'bg-blue-50 text-blue-700 border-blue-200');
                st.textContent = msg;
                st.classList.remove('hidden');
            }

            function rlEsc(s) {
                return String(s ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
            }

            function rlShowRaw(preId, detId, obj) {
                el(preId).textContent = JSON.stringify(obj ?? {}, null, 2);
                el(detId).open = true; // auto-buka — user langsung lihat response API
                el(detId).classList.remove('hidden');
            }

            async function rlPost(url, body) {
                if (rlBusy) return null;
                rlBusy = true;
                const res = await fetch(url, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.getElementById('rlCsrfToken').value,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify(body),
                }).catch(() => null);
                rlBusy = false;
                if (!res) return { success: false, message: 'Tidak dapat terhubung ke server.' };
                return await res.json().catch(() => ({}));
            }

            window.rlCek = async function () {
                const nouji = el('rlCekNouji').value.trim();
                if (!nouji) { rlSetStatus('rlCekStatus', 'error', 'Nomor uji wajib diisi.'); return; }
                el('rlCekBtn').disabled = true;
                rlSetStatus('rlCekStatus', 'info', 'Menghubungi sistem kementrian…');
                el('rlCekData').classList.add('hidden');
                const d = await rlPost(cekUrl, { kendaraan_id: null, nouji: nouji });
                el('rlCekBtn').disabled = false;
                if (d && d.success) {
                    rlSetStatus('rlCekStatus', 'success', d.message || 'Cek status berhasil.');
                    const dp = d.data_penerbitan || {};
                    const baris = [
                        ['Kode Uji', dp.exam_code], ['Penerbitan', dp.penerbitan],
                        ['Pemilik', dp.owner_name], ['No Rangka', dp.norangka],
                        ['No Mesin', dp.nomesin], ['Sertifikat', dp.sertifikat],
                        ['Tgl Uji', dp.tgluji], ['Dibuat', dp.dibuat],
                    ];
                    el('rlCekDataGrid').innerHTML = baris.map(([k, v]) =>
                        '<div><dt class="text-[10px] font-bold uppercase text-green-700">' + k + '</dt><dd class="text-gray-800 break-words">' + rlEsc(v || '—') + '</dd></div>'
                    ).join('');
                    el('rlCekData').classList.remove('hidden');
                } else {
                    rlSetStatus('rlCekStatus', 'error', (d && d.message) ? d.message : 'Cek status gagal.');
                }
                rlShowRaw('rlCekRawPre', 'rlCekRaw', d ? (d.raw || d) : null);
            };

            window.rlKonfirmasi = function () {
                // Guard UI (lapis ke-2; server-side guardVendor 403 tetap lapisan utama)
                if (!rlIsVendor) {
                    rlSetStatus('rlKirimStatus', 'error', 'Kirim Rekom khusus role vendor — role lain gunakan alur Pendaftaran.');
                    return;
                }
                const nouji = el('rlKirimNouji').value.trim();
                if (!nouji) { rlSetStatus('rlKirimStatus', 'error', 'Nomor uji wajib diisi.'); return; }
                const jenisSel = el('rlJenis');
                const jenisTxt = jenisSel.options[jenisSel.selectedIndex] ? jenisSel.options[jenisSel.selectedIndex].text : '-';
                const areaSel = el('rlArea');
                const areaTxt = areaSel.options[areaSel.selectedIndex] ? areaSel.options[areaSel.selectedIndex].text : '-';

                // Popup konfirmasi gaya Swal — konsisten dgn konfirmasi lain di
                // aplikasi (Halaman Vendor dkk). Fallback: modal custom kecil bila
                // Swal (CDN) tidak ter-load.
                if (window.Swal) {
                    Swal.fire({
                        title: 'Kirim ke sistem kementrian?',
                        html: 'Nomor uji: <b>' + rlEsc(nouji) + '</b> — ' + rlEsc(jenisTxt) + ', area tujuan: ' + rlEsc(areaTxt)
                            + '<br><span style="font-size:12px;color:#6b7280">Data akan terkirim ke sistem kementrian dan tidak bisa dibatalkan dari aplikasi.</span>',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Kirim',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#d97706',
                        cancelButtonColor: '#6b7280',
                    }).then(function (res) {
                        if (res && res.isConfirmed) rlKirimEksekusi();
                    });
                    return;
                }

                el('rlConfirmText').textContent = 'Nomor uji: ' + nouji + ' — ' + jenisTxt + ', area tujuan: ' + areaTxt + '. Data akan terkirim ke sistem kementrian dan tidak bisa dibatalkan dari aplikasi.';
                el('rlConfirm').classList.remove('hidden');
            };

            window.rlKirimEksekusi = async function () {
                window.tutupConfirm();
                const nouji = el('rlKirimNouji').value.trim();
                el('rlKirimBtn').disabled = true;
                rlSetStatus('rlKirimStatus', 'info', 'Mengirim ke sistem kementrian…');
                const d = await rlPost(kirimUrl, {
                    kendaraan_id: null,
                    nouji: nouji,
                    jenis_pengujian_id: el('rlJenis').value,
                    area_code_tujuan: el('rlArea').value,
                });
                el('rlKirimBtn').disabled = false;
                if (d && d.success) {
                    rlSetStatus('rlKirimStatus', 'success', (d.message || 'Rekom terkirim.') + (d.processed_at ? ' (' + d.processed_at + ')' : ''));
                } else {
                    rlSetStatus('rlKirimStatus', 'error', (d && d.message) ? d.message : 'Kirim rekomendasi gagal.');
                }
                rlShowRaw('rlKirimRawPre', 'rlKirimRaw', d ? (d.raw || d) : null);
            };

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') window.tutupConfirm();
            });
        })();
    </script>
@endsection