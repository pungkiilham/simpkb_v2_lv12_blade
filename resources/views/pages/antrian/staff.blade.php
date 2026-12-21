@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full">
        {{-- ===== Header ===== --}}
        <div class="bg-white rounded-xl shadow-lg p-3 md:p-4 mb-4">
            <div class="flex items-center">
                <div class="p-1.5 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" class="w-5 h-5 md:w-6 md:h-6 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M19.114 5.636a9 9 0 0 1 0 12.728M16.463 8.288a5.25 5.25 0 0 1 0 7.424M6.75 8.25l4.72-4.72a.75.75 0 0 1 1.28.53v15.88a.75.75 0 0 1-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.009 9.009 0 0 1 2.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75Z" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl md:text-2xl font-bold text-gray-800">Panggil &amp; Cetak Antrian</h1>
                    <p class="text-xs md:text-sm text-gray-500">Alur: kendaraan didaftarkan → cetak nomor antrian → panggil saat giliran.</p>
                </div>
            </div>
        </div>

        {{-- ===== Kartu panggilan A/B ===== --}}
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
            {{-- Antrian A --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-blue-600">
                <div class="p-5 text-center">
                    <p class="text-sm font-bold text-blue-700 uppercase tracking-wider">Antrian A — Uji Baru / Berkala / Numpang Masuk</p>
                    <p class="text-xs text-gray-500 mt-3">Terakhir dipanggil</p>
                    <div class="text-6xl font-extrabold text-blue-600 my-1" id="callLastA">—</div>
                    <p class="text-xs text-gray-500" id="callLastAtA">&nbsp;</p>
                    <p class="text-sm font-semibold text-gray-700 mt-2"><span id="callWaitingA">0</span> menunggu</p>
                    <button onclick="callQueue('A')" id="callBtnA"
                        class="mt-4 w-full sm:w-auto px-8 py-3 text-lg font-bold text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors disabled:opacity-50">
                        🔊 Panggil Berikutnya
                    </button>
                </div>
            </div>
            {{-- Antrian B --}}
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-emerald-600">
                <div class="p-5 text-center">
                    <p class="text-sm font-bold text-emerald-700 uppercase tracking-wider">Antrian B — Numpang Keluar / Mutasi / Cetak Ulang / Lainnya</p>
                    <p class="text-xs text-gray-500 mt-3">Terakhir dipanggil</p>
                    <div class="text-6xl font-extrabold text-emerald-600 my-1" id="callLastB">—</div>
                    <p class="text-xs text-gray-500" id="callLastAtB">&nbsp;</p>
                    <p class="text-sm font-semibold text-gray-700 mt-2"><span id="callWaitingB">0</span> menunggu</p>
                    <button onclick="callQueue('B')" id="callBtnB"
                        class="mt-4 w-full sm:w-auto px-8 py-3 text-lg font-bold text-white bg-emerald-600 rounded-lg hover:bg-emerald-700 transition-colors disabled:opacity-50">
                        🔊 Panggil Berikutnya
                    </button>
                </div>
            </div>
        </div>

        {{-- ===== Daftar tiket hari ini ===== --}}
        <div class="bg-white shadow-lg rounded-lg overflow-hidden">
            <div class="p-4 sm:p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="text-base sm:text-lg font-bold text-gray-800">Tiket Antrian Hari Ini</h2>
                    <span class="text-xs text-gray-500" id="tiketCount"></span>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full">
                        <thead>
                            <tr class="bg-gray-800 text-white">
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">Nomor</th>
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">Pemilik</th>
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">No Polisi</th>
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">Layanan</th>
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">Loket</th>
                                <th class="px-3 py-2 text-left text-xs font-bold uppercase tracking-wider">Daftar</th>
                                <th class="px-3 py-2 text-center text-xs font-bold uppercase tracking-wider">Status</th>
                                <th class="px-3 py-2 text-center text-xs font-bold uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="tiket-tbody" class="bg-white">
                            <tr>
                                <td colspan="8" class="px-6 py-8 text-center text-gray-400">Memuat data...</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- ===== Modal panggilan ===== --}}
    <div id="callModal" class="hidden fixed inset-0 z-[100] bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-md w-full p-8 text-center">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Nomor Antrian Dipanggil</p>
            <div id="callModalNumber" class="text-7xl font-extrabold my-3">A001</div>
            <p id="callModalService" class="text-lg text-gray-700 font-medium">&nbsp;</p>
            <p id="callModalLoket" class="text-base text-gray-600 mt-1">&nbsp;</p>
            <p class="text-sm text-gray-500 mt-3">Silahkan menuju loket pelayanan</p>
            <button onclick="closeCallModal()"
                class="mt-5 px-6 py-2 text-sm font-bold text-white bg-gray-800 rounded-lg hover:bg-gray-900">Tutup</button>
        </div>
    </div>

    {{-- ===== Template tiket thermal (hanya saat print; pendek & hemat kertas) ===== --}}
    <div id="ticketPrint">
        <div style="text-align:center;">
            <p style="font-size:10px;font-weight:bold;margin:0;">UPT PENGUJIAN KENDARAAN BERMOTOR</p>
            <p style="font-size:9px;margin:0 0 3px;">DISHUB KOTA BATU</p>
            <p style="border-top:1px dashed #000;margin:0;"></p>
            <p id="tkNumber" style="font-size:34px;font-weight:bold;margin:2px 0;letter-spacing:2px;">A001</p>
            <p id="tkService" style="font-size:11px;margin:0;">Uji Berkala</p>
            <p id="tkLoket" style="font-size:10px;margin:0;">Loket 1</p>
            <p id="tkTime" style="font-size:9px;margin:2px 0 0;">&nbsp;</p>
            <p style="border-top:1px dashed #000;margin:3px 0 0;"></p>
            <p style="font-size:9px;margin:2px 0 0;">Menunggu dipanggil — terima kasih.</p>
        </div>
    </div>

    <style>
        #ticketPrint { display: none; }
        @media print {
            body * { visibility: hidden; }
            #ticketPrint, #ticketPrint * { visibility: visible; }
            #ticketPrint {
                display: block; position: absolute; left: 0; top: 0;
                width: 72mm; font-family: Arial, Helvetica, sans-serif; color: #000;
            }
            @page { margin: 3mm; size: 80mm auto; }
        }
    </style>

    @push('scripts')
        <script>
            const CSRF = '{{ csrf_token() }}';
            const API = {
                current: '{{ route("queue.current") }}',
                tickets: '{{ route("queue.todayList") }}',
                call: (t) => `/api/queue/call/${t}`,
            };
            let ticketsCache = {};

            /* ===== Status antrian (kartu A/B) ===== */
            function fetchQueueStat() {
                fetch(API.current)
                    .then(res => res.json())
                    .then(d => {
                        const A = d.queueA || {}, B = d.queueB || {};
                        document.getElementById('callLastA').textContent = A.number ?? '—';
                        document.getElementById('callLastAtA').innerHTML = A.calledAt ? 'pukul ' + A.calledAt : '&nbsp;';
                        document.getElementById('callWaitingA').textContent = A.waiting ?? 0;
                        document.getElementById('callLastB').textContent = B.number ?? '—';
                        document.getElementById('callLastAtB').innerHTML = B.calledAt ? 'pukul ' + B.calledAt : '&nbsp;';
                        document.getElementById('callWaitingB').textContent = B.waiting ?? 0;
                    })
                    .catch(() => {});
            }

            /* ===== Daftar tiket hari ini ===== */
            function fetchTickets() {
                fetch(API.tickets)
                    .then(res => res.json())
                    .then(rows => {
                        const tb = document.getElementById('tiket-tbody');
                        document.getElementById('tiketCount').textContent = rows.length + ' tiket hari ini';
                        if (!rows.length) {
                            tb.innerHTML = '<tr><td colspan="8" class="px-6 py-8 text-center text-gray-400">Belum ada tiket hari ini.</td></tr>';
                            ticketsCache = {};
                            return;
                        }
                        ticketsCache = {};
                        tb.innerHTML = rows.map(r => {
                            ticketsCache[r.id] = r;
                            const badge = r.type === 'A'
                                ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800';
                            const status = r.called
                                ? `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Dipanggil ${r.called_at ?? ''}</span>`
                                : '<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Menunggu</span>';
                            return `<tr class="border-b hover:bg-gray-50">
                                <td class="px-3 py-2"><span class="px-2.5 py-1 rounded-lg text-sm font-bold ${badge}">${r.queue_number}</span></td>
                                <td class="px-3 py-2 text-sm text-gray-900">${r.nama_pemilik}</td>
                                <td class="px-3 py-2 text-sm text-gray-900">${r.nomor_kendaraan}</td>
                                <td class="px-3 py-2 text-sm text-gray-600">${r.service}</td>
                                <td class="px-3 py-2 text-sm text-gray-600">${r.loket}</td>
                                <td class="px-3 py-2 text-sm text-gray-600">${r.created_at}</td>
                                <td class="px-3 py-2 text-center">${status}</td>
                                <td class="px-3 py-2 text-center">
                                    <button onclick="printTicket(${r.id})" title="Cetak tiket (thermal pendek)"
                                        class="inline-flex items-center px-2.5 py-1 text-xs font-semibold text-white bg-gray-800 rounded-lg hover:bg-gray-900">
                                        🖨 Cetak
                                    </button>
                                </td>
                            </tr>`;
                        }).join('');
                    })
                    .catch(() => {});
            }

            /* ===== Panggil antrian (FIFO) + popup + suara ===== */
            function callQueue(type) {
                const btn = document.getElementById('callBtn' + type);
                btn.disabled = true;
                fetch(API.call(type), {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                })
                    .then(async res => ({ ok: res.ok, data: await res.json() }))
                    .then(({ ok, data }) => {
                        if (ok && data.success) {
                            document.getElementById('callModalNumber').textContent = data.queue_number;
                            document.getElementById('callModalNumber').className =
                                'text-7xl font-extrabold my-3 ' + (data.type === 'A' ? 'text-blue-600' : 'text-emerald-600');
                            document.getElementById('callModalService').textContent = data.service ?? '';
                            document.getElementById('callModalLoket').textContent = data.loket ? '→ ' + data.loket : '';
                            document.getElementById('callModal').classList.remove('hidden');
                            announceQueue(data.queue_number, data.service);
                            setTimeout(() => { fetchQueueStat(); fetchTickets(); }, 400);
                        } else {
                            alert(data.message || 'Gagal memanggil antrian.');
                        }
                    })
                    .catch(() => alert('Terjadi kesalahan koneksi.'))
                    .finally(() => { btn.disabled = false; });
            }
            function closeCallModal() {
                document.getElementById('callModal').classList.add('hidden');
            }
            function announceQueue(queueNumber, service) {
                if (!('speechSynthesis' in window)) return;
                try {
                    const u = new SpeechSynthesisUtterance(
                        `Nomor antrian ${queueNumber}. ${service ?? ''}. Silahkan menuju loket pelayanan.`);
                    u.lang = 'id-ID'; u.rate = 0.85;
                    speechSynthesis.cancel();
                    speechSynthesis.speak(u);
                } catch (e) { /* diamkan */ }
            }

            /* ===== Cetak tiket thermal pendek ===== */
            function printTicket(id) {
                const r = ticketsCache[id];
                if (!r) return;
                document.getElementById('tkNumber').textContent = r.queue_number;
                document.getElementById('tkService').textContent = r.service ?? '';
                document.getElementById('tkLoket').textContent = r.loket ?? '';
                document.getElementById('tkTime').textContent =
                    new Date().toLocaleDateString('id-ID') + ' ' + new Date().toLocaleTimeString('id-ID', { hour12: false });
                window.print();
            }

            fetchQueueStat();
            fetchTickets();
            setInterval(fetchQueueStat, 5000);
            setInterval(fetchTickets, 10000);
        </script>
    @endpush
@endsection
