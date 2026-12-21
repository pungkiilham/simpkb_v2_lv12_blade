<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Antrian - SIM PKB</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen max-w-7xl mx-auto p-4">
        {{-- ===== Top bar (publik — tanpa login, untuk layar operasional) ===== --}}
        <nav class="bg-white shadow-lg sticky top-0 z-50 mb-4 rounded-lg">
            <div class="px-4 sm:px-6">
                <div class="flex justify-between items-center h-16">
                    <div class="flex items-center space-x-3">
                        <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-10 w-auto">
                        <div class="border-l-2 border-gray-300 pl-3">
                            <div class="text-base sm:text-lg font-bold text-gray-800 leading-tight">Status Pengujian</div>
                            <div class="text-xs text-gray-500">UPT Pengujian Kendaraan Bermotor — DISHUB Kota Batu</div>
                        </div>
                    </div>
                    <div class="hidden md:block text-sm font-medium text-gray-600" id="currentDateTime"></div>
                </div>
            </div>
        </nav>

        {{-- ===== Tabel status pengujian hari ini ===== --}}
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
    </div>

    <script>
        const API_STATUS = '{{ route("antrian.today") }}';

        /* ===== Jam ===== */
        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDateTime').textContent =
                now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) +
                ' ' + now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        /* ===== Tabel status (refresh 10 detik) ===== */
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
            fetch(API_STATUS)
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
                .catch(() => { /* network error: pertahankan baris lama */ });
        }
        fetchStatus();
        setInterval(fetchStatus, 10000);
    </script>
</body>

</html>
