<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Antrian - SIM PKB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-panel.hidden { display: none; }
        /* Tiket thermal: pendek & hemat kertas — hanya #ticketPrint yang tercetak */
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
</head>

<body class="bg-gray-100">
    <div class="min-h-screen max-w-7xl mx-auto p-4">
        {{-- ===== Top bar ===== --}}
        <nav class="bg-white shadow-lg sticky top-0 z-50 mb-4 rounded-lg">
            <div class="px-4 sm:px-6">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-10 w-auto">
                        <div class="border-l-2 border-gray-300 pl-3">
                            <div class="text-base sm:text-lg font-bold text-gray-800 leading-tight">Dashboard Antrian</div>
                            <div class="text-xs text-gray-500">UPT Pengujian Kendaraan Bermotor — DISHUB Kota Batu</div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-3">
                        <div class="hidden md:block text-sm font-medium text-gray-600" id="currentDateTime"></div>
                        <a href="{{ route('dashboard') }}"
                            class="text-xs font-medium px-3 py-1.5 rounded-lg bg-gray-100 text-gray-700 hover:bg-gray-200">← Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="text-xs font-medium px-3 py-1.5 rounded-lg bg-red-50 text-red-600 hover:bg-red-100">Keluar</button>
                        </form>
                    </div>
                </div>
            </div>
        </nav>

        {{-- ===== Tabs ===== --}}
        <div class="flex flex-wrap gap-2 mb-4" id="tabBar">
            <button data-tab="status"
                class="px-4 py-2 text-sm font-semibold rounded-lg shadow-sm transition-colors">Status Pengujian</button>
            <button data-tab="panggil-cetak"
                class="px-4 py-2 text-sm font-semibold rounded-lg shadow-sm transition-colors">Panggil &amp; Cetak</button>
            <button data-tab="layar-tv"
                class="px-4 py-2 text-sm font-semibold rounded-lg shadow-sm transition-colors">Layar TV</button>
        </div>

        {{-- ===== TAB 1: Status Pengujian ===== --}}
        <section id="tab-status" class="tab-panel">
            <div class="bg-white shadow-lg rounded-lg overflow-hidden">
                <div class="p-4 sm:p-6">
                    <div class="overflow-x-auto">
                        <table class="min-w-full">
                            <thead>
                                <tr class="bg-blue-600 text-white">
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">No</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">Status Proses</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">Nama Pemilik</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">No Polisi</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">No Uji</th>
                                    <th class="px-4 py-3 text-center text-sm font-bold uppercase tracking-wider">Jenis Kendaraan</th>
                                </tr>
                            </thead>
                            <tbody id="antrian-tbody" class="bg-white">
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Memuat data...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        {{-- ===== TAB 2: Panggil & Cetak ===== --}}
        <section id="tab-panggil-cetak" class="tab-panel hidden">
            {{-- Kartu panggilan A/B --}}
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

            {{-- Daftar tiket hari ini --}}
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
        </section>
        {{-- ===== TAB 3: Layar TV (display antrian lebur ke sini) ===== --}}
        <section id="tab-layar-tv" class="tab-panel hidden">
            <div class="bg-white shadow-lg rounded-lg p-4 sm:p-6 mb-4">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-gray-800">Layar Display Antrian</h2>
                        <p class="text-xs text-gray-500">Tampilan yang ada di layar TV ruang tunggu. Nomor ter-update otomatis saat dipanggil.</p>
                    </div>
                    <button onclick="window.open('{{ route('antrian') }}', '_blank')"
                        class="px-4 py-2 text-sm font-bold text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 transition-colors">
                        ⛶ Buka Layar Penuh (TV)
                    </button>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <div class="rounded-xl border-2 border-blue-200 bg-blue-50 p-4 text-center">
                        <p class="text-sm font-bold text-blue-700 uppercase">Antrian A</p>
                        <p class="text-5xl font-extrabold text-blue-600 my-2" id="tvPreviewA">—</p>
                        <p class="text-xs text-gray-600" id="tvPreviewAw">&nbsp;</p>
                    </div>
                    <div class="rounded-xl border-2 border-emerald-200 bg-emerald-50 p-4 text-center">
                        <p class="text-sm font-bold text-emerald-700 uppercase">Antrian B</p>
                        <p class="text-5xl font-extrabold text-emerald-600 my-2" id="tvPreviewB">—</p>
                        <p class="text-xs text-gray-600" id="tvPreviewBw">&nbsp;</p>
                    </div>
                </div>
                <iframe src="{{ route('antrian') }}" title="Pratinjau Layar TV"
                    class="w-full h-[26rem] rounded-lg border border-gray-200"></iframe>
            </div>
        </section>
    </div>

    {{-- ===== Modal panggilan (popup besar + suara) ===== --}}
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

    {{-- ===== Template tiket thermal (hanya saat print) ===== --}}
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

    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        const API = {
            status: '{{ route("antrian.today") }}',
            current: '{{ route("queue.current") }}',
            tickets: '{{ route("queue.todayList") }}',
            call: (t) => `/api/queue/call/${t}`,
        };

        /* ===== Jam ===== */
        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDateTime').textContent =
                now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) +
                ' ' + now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        /* ===== Tabs (hash-based: #status / #panggil-cetak / #layar-tv) ===== */
        function showTab(name) {
            if (!document.getElementById('tab-' + name)) name = 'status';
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('tab-' + name).classList.remove('hidden');
            document.querySelectorAll('#tabBar [data-tab]').forEach(b => {
                const on = b.dataset.tab === name;
                b.className = 'px-4 py-2 text-sm font-semibold rounded-lg shadow-sm transition-colors ' +
                    (on ? 'bg-blue-600 text-white' : 'bg-white text-gray-700 hover:bg-gray-50');
            });
            if (location.hash.slice(1) !== name) history.replaceState(null, '', '#' + name);
        }
        document.querySelectorAll('#tabBar [data-tab]').forEach(b =>
            b.addEventListener('click', () => showTab(b.dataset.tab)));
        window.addEventListener('hashchange', () => showTab(location.hash.slice(1)));
        showTab(location.hash.slice(1) || 'status');

        /* ===== Tab Status: tabel pengujian hari ini ===== */
        function statusBadge(status) {
            const map = {
                'Dalam Proses': 'px-3 py-1 text-sm font-semibold rounded-full bg-yellow-100 text-yellow-800',
                'Cetak Kartu': 'px-3 py-1 text-sm font-semibold rounded-full bg-green-100 text-green-800',
                'Tunggu': 'px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-900',
            };
            const cls = map[status] ?? 'px-3 py-1 text-sm font-semibold rounded-full bg-gray-100 text-gray-700';
            return `<span class="${cls}">${status}</span>`;
        }
        function fetchStatus() {
            fetch(API.status)
                .then(res => res.json())
                .then(data => {
                    const tb = document.getElementById('antrian-tbody');
                    if (!data || data.length === 0) {
                        tb.innerHTML = '<tr><td colspan="6" class="px-6 py-8 text-center text-gray-400">Belum ada data pengujian hari ini.</td></tr>';
                        return;
                    }
                    tb.innerHTML = data.map((row, idx) => {
                        const bg = idx % 2 === 0 ? 'bg-blue-50' : 'bg-white';
                        return `<tr class="${bg} border-b-2">
                            <td class="px-4 py-2 text-center text-sm font-medium text-gray-900">${row.no}</td>
                            <td class="px-4 py-2 text-center">${statusBadge(row.status)}</td>
                            <td class="px-4 py-2 text-center text-sm text-gray-900">${row.nama_pemilik}</td>
                            <td class="px-4 py-2 text-center text-sm text-gray-900">${row.nomor_kendaraan}</td>
                            <td class="px-4 py-2 text-center text-sm text-gray-900">${row.nomor_uji}</td>
                            <td class="px-4 py-2 text-center text-sm text-gray-900">${row.jenis_kendaraan}</td>
                        </tr>`;
                    }).join('');
                })
                .catch(() => {});
        }

        /* ===== Tab Panggil & Cetak + preview Layar TV: status antrian ===== */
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
                    document.getElementById('tvPreviewA').textContent = A.number ?? '—';
                    document.getElementById('tvPreviewAw').textContent = (A.waiting ?? 0) + ' antrian menunggu';
                    document.getElementById('tvPreviewB').textContent = B.number ?? '—';
                    document.getElementById('tvPreviewBw').textContent = (B.waiting ?? 0) + ' antrian menunggu';
                })
                .catch(() => {});
        }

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
                        const badgeA = r.type === 'A'
                            ? 'bg-blue-100 text-blue-800' : 'bg-emerald-100 text-emerald-800';
                        const status = r.called
                            ? `<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-800">Dipanggil ${r.called_at ?? ''}</span>`
                            : '<span class="px-2 py-0.5 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-800">Menunggu</span>';
                        return `<tr class="border-b hover:bg-gray-50">
                            <td class="px-3 py-2"><span class="px-2.5 py-1 rounded-lg text-sm font-bold ${badgeA}">${r.queue_number}</span></td>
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

        /* ===== Polling ===== */
        let ticketsCache = {};
        fetchStatus();
        fetchTickets();
        fetchQueueStat();
        setInterval(fetchStatus, 10000);
        setInterval(fetchTickets, 10000);
        setInterval(fetchQueueStat, 5000);
    </script>
</body>

</html>
