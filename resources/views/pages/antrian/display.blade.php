<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - DISHUB Kota Batu</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        {{-- Header --}}
        <div class="text-center mb-6">
            <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-16 mx-auto mb-3">
            <h1 class="text-2xl sm:text-3xl font-bold text-gray-800 mb-1">UPT Pengujian Kendaraan Bermotor</h1>
            <p class="text-lg sm:text-xl font-medium text-gray-600">DISHUB KOTA BATU</p>
            <p class="text-sm text-gray-500 mt-1" id="currentDateTime"></p>
        </div>

        {{-- Konten: video + kartu antrian --}}
        <div class="container mx-auto grid grid-cols-12 gap-6">
            {{-- Video --}}
            <div class="col-span-12 lg:col-span-9">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="relative w-full" style="padding-top: 56.25%;">
                        <iframe src="https://www.youtube.com/embed/mRr4YvPvunI" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen class="absolute top-0 left-0 w-full h-full"></iframe>
                    </div>
                </div>
            </div>

            {{-- Kartu Antrian A --}}
            <div class="col-span-12 lg:col-span-3 space-y-4">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-blue-600">
                    <div class="bg-blue-600 text-white p-3">
                        <h2 class="text-xl font-bold text-center">Antrian A</h2>
                    </div>
                    <div class="p-5 text-center">
                        <p class="text-gray-600 mb-1 text-sm">Sedang Dipanggil</p>
                        <div class="text-6xl font-extrabold text-blue-600 mb-2" id="displayQueueA">—</div>
                        <p class="text-xs text-gray-500 mb-3" id="displayQueueAt">&nbsp;</p>
                        <div class="text-xs font-medium text-blue-700 space-y-0.5">
                            <p>Uji Baru</p>
                            <p>Uji Berkala</p>
                            <p>Numpang Masuk</p>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-gray-700"><span id="waitingA">0</span> antrian menunggu</p>
                    </div>
                </div>

                {{-- Kartu Antrian B --}}
                <div class="bg-white rounded-xl shadow-lg overflow-hidden border-t-4 border-emerald-600">
                    <div class="bg-emerald-600 text-white p-3">
                        <h2 class="text-xl font-bold text-center">Antrian B</h2>
                    </div>
                    <div class="p-5 text-center">
                        <p class="text-gray-600 mb-1 text-sm">Sedang Dipanggil</p>
                        <div class="text-6xl font-extrabold text-emerald-600 mb-2" id="displayQueueB">—</div>
                        <p class="text-xs text-gray-500 mb-3" id="displayQueueBt">&nbsp;</p>
                        <div class="text-xs font-medium text-emerald-700 space-y-0.5">
                            <p>Numpang Keluar</p>
                            <p>Mutasi</p>
                            <p>Cetak Ulang</p>
                            <p>Layanan Lainnya</p>
                        </div>
                        <p class="mt-3 text-sm font-semibold text-gray-700"><span id="waitingB">0</span> antrian menunggu</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Popup panggilan (muncul saat nomor baru dipanggil dari panel staff) --}}
    <div id="callPopup" class="hidden fixed inset-0 z-50 bg-black/60 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-2xl max-w-lg w-full p-8 text-center">
            <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider">Nomor Antrian</p>
            <div id="popupNumber" class="text-7xl font-extrabold my-3 text-blue-600">A001</div>
            <p id="popupService" class="text-xl text-gray-700 mb-1">&nbsp;</p>
            <p class="text-lg font-semibold text-gray-800">Silahkan menuju loket pelayanan</p>
        </div>
    </div>

    <script>
        const API_CURRENT = '{{ route("queue.current") }}';
        let lastA = null, lastB = null;

        function updateDateTime() {
            const now = new Date();
            document.getElementById('currentDateTime').textContent =
                now.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) +
                ' — ' + now.toLocaleTimeString('id-ID', { hour12: false });
        }
        updateDateTime();
        setInterval(updateDateTime, 1000);

        function announceQueue(queueNumber, service) {
            if (!('speechSynthesis' in window)) return;
            try {
                const u = new SpeechSynthesisUtterance(
                    `Nomor antrian ${queueNumber}. ${service ?? ''}. Silahkan menuju loket pelayanan.`);
                u.lang = 'id-ID'; u.rate = 0.8; u.volume = 0.95;
                speechSynthesis.cancel();
                speechSynthesis.speak(u);
            } catch (e) { /* diamkan */ }
        }

        function showPopup(number, service, type) {
            document.getElementById('popupNumber').textContent = number;
            document.getElementById('popupNumber').className =
                'text-7xl font-extrabold my-3 ' + (type === 'A' ? 'text-blue-600' : 'text-emerald-600');
            document.getElementById('popupService').textContent = service ?? '';
            document.getElementById('callPopup').classList.remove('hidden');
            announceQueue(number, service);
            setTimeout(() => document.getElementById('callPopup').classList.add('hidden'), 8000);
        }

        function refresh() {
            fetch(API_CURRENT)
                .then(res => res.json())
                .then(d => {
                    const A = d.queueA || {}, B = d.queueB || {};
                    document.getElementById('displayQueueA').textContent = A.number ?? '—';
                    document.getElementById('displayQueueAt').textContent = A.calledAt ? 'pukul ' + A.calledAt : '';
                    document.getElementById('waitingA').textContent = A.waiting ?? 0;
                    document.getElementById('displayQueueB').textContent = B.number ?? '—';
                    document.getElementById('displayQueueBt').textContent = B.calledAt ? 'pukul ' + B.calledAt : '';
                    document.getElementById('waitingB').textContent = B.waiting ?? 0;

                    // Nomor baru dipanggil? → popup + suara
                    // (lastA/lastB sudah di-seed saat init, jadi perubahan = panggilan baru)
                    if (A.number && A.number !== lastA) {
                        lastA = A.number;
                        showPopup(A.number, 'Uji Baru / Berkala / Numpang Masuk', 'A');
                    }
                    if (B.number && B.number !== lastB) {
                        lastB = B.number;
                        showPopup(B.number, 'Numpang Keluar / Mutasi / Cetak Ulang', 'B');
                    }
                })
                .catch(() => { /* network error: pertahankan tampilan lama */ });
        }

        // Inisialisasi: tandai nomor yang sudah ada TANPA popup (hindari
        // popup saat halaman TV pertama kali dibuka / di-refresh)
        fetch(API_CURRENT)
            .then(res => res.json())
            .then(d => {
                lastA = d.queueA?.number ?? null;
                lastB = d.queueB?.number ?? null;
                refresh();
            })
            .catch(refresh);

        setInterval(refresh, 5000);
    </script>
</body>

</html>
