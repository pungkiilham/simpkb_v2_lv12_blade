<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Antrian - SIM PKB</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .tab-panel.hidden { display: none; }
    </style>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen max-w-7xl mx-auto p-4">
        {{-- ===== Top bar (publik — tanpa link akun) ===== --}}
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
                    <div class="hidden md:block text-sm font-medium text-gray-600" id="currentDateTime"></div>
                </div>
            </div>
        </nav>

        {{-- ===== Tabs: Status | Layar TV ===== --}}
        <div class="flex flex-wrap gap-2 mb-4" id="tabBar">
            <button data-tab="status"
                class="px-4 py-2 text-sm font-semibold rounded-lg shadow-sm transition-colors">Status Pengujian</button>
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

        {{-- ===== TAB 2: Layar TV ===== --}}
        <section id="tab-layar-tv" class="tab-panel hidden">
            <div class="bg-white shadow-lg rounded-lg p-4 sm:p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-base sm:text-lg font-bold text-gray-800">Layar Display Antrian</h2>
                        <p class="text-xs text-gray-500">Tampilan layar TV ruang tunggu — nomor ter-update otomatis saat dipanggil petugas.</p>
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

    <script>
        const API = {
            status: '{{ route("antrian.today") }}',
            current: '{{ route("queue.current") }}',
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

        /* ===== Tabs (hash: #status / #layar-tv) ===== */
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

        /* ===== Tab Layar TV: preview nomor terakhir dipanggil ===== */
        function fetchQueueStat() {
            fetch(API.current)
                .then(res => res.json())
                .then(d => {
                    const A = d.queueA || {}, B = d.queueB || {};
                    document.getElementById('tvPreviewA').textContent = A.number ?? '—';
                    document.getElementById('tvPreviewAw').textContent = (A.waiting ?? 0) + ' antrian menunggu';
                    document.getElementById('tvPreviewB').textContent = B.number ?? '—';
                    document.getElementById('tvPreviewBw').textContent = (B.waiting ?? 0) + ' antrian menunggu';
                })
                .catch(() => {});
        }

        /* ===== Polling ===== */
        fetchStatus();
        fetchQueueStat();
        setInterval(fetchStatus, 10000);
        setInterval(fetchQueueStat, 5000);
    </script>
</body>

</html>
