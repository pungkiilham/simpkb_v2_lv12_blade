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
                        <div id="videoPlayer" class="absolute top-0 left-0 w-full h-full bg-black"></div>
                        <div id="videoIndikator"
                            class="hidden absolute bottom-2 right-2 px-2 py-0.5 rounded text-white text-xs font-medium"
                            style="background:rgba(0,0,0,.6);"></div>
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

    {{-- Player playlist video antrian (26 Des 2026) — link YouTube/upload/generic,
         rotasi otomatis; kosong = video default lama (mRr4YvPvunI). --}}
    <script>
        @php
            // Dibangun di @php — @json() Blade tidak mampu mem-parse ekspansi
            // arrow function + array di dalam argumennya (terpotong saat compile).
            $videoPlaylistData = $videos->map(fn($v) => [
                'tipe' => $v->tipe,
                'src' => $v->tipe === 'upload' ? $v->fileUrl() : $v->url,
                'judul' => $v->judul ?: 'Video',
            ])->values();
        @endphp
        const videoPlaylistRaw = @json($videoPlaylistData);

        (function () {
            const playerEl = document.getElementById('videoPlayer');
            const indikator = document.getElementById('videoIndikator');
            if (!playerEl) return;

            function ytId(url) {
                try {
                    const u = new URL(url);
                    if (u.hostname.includes('youtube.com')) {
                        if (u.pathname.startsWith('/embed/')) return u.pathname.split('/')[2] || null;
                        if (u.hostname === 'youtu.be') return u.pathname.slice(1) || null;
                        return u.searchParams.get('v');
                    }
                } catch (e) { return null; }
                return null;
            }
            function isFileUrl(url) {
                return /\.(mp4|webm|ogv|mov)(\?.*)?$/i.test(url || '');
            }

            let playlist;
            if (Array.isArray(videoPlaylistRaw) && videoPlaylistRaw.length) {
                playlist = videoPlaylistRaw.map(v => {
                    const id = ytId(v.src);
                    if (id) return { kind: 'yt', id: id, judul: v.judul };
                    if (v.tipe === 'upload' || isFileUrl(v.src)) return { kind: 'file', src: v.src, judul: v.judul };
                    return { kind: 'iframe', src: v.src, judul: v.judul };
                });
            } else {
                playlist = [{ kind: 'yt', id: 'mRr4YvPvunI', judul: 'Video Default' }];
            }

            let idx = 0;
            let timer = null;
            let ytApiReady = !!(window.YT && window.YT.Player);

            function ensureYTApi(cb) {
                if (ytApiReady || (window.YT && window.YT.Player)) { ytApiReady = true; return cb(); }
                if (!window.onYouTubeIframeAPIReady) {
                    window.onYouTubeIframeAPIReady = function () { ytApiReady = true; cb(); };
                    const s = document.createElement('script');
                    s.src = 'https://www.youtube.com/iframe_api';
                    document.head.appendChild(s);
                } else {
                    const iv = setInterval(function () {
                        if (window.YT && window.YT.Player) { clearInterval(iv); ytApiReady = true; cb(); }
                    }, 200);
                }
            }

            function next() {
                if (playlist.length <= 1) return;
                idx = (idx + 1) % playlist.length;
                render();
            }

            function render() {
                const item = playlist[idx];
                clearTimeout(timer);
                playerEl.innerHTML = '';
                indikator.textContent = playlist.length > 1 ? (idx + 1) + '/' + playlist.length : '';
                indikator.classList.toggle('hidden', playlist.length <= 1);

                if (item.kind === 'yt') {
                    const loop = playlist.length === 1;
                    const params = new URLSearchParams({ autoplay: '1', mute: '1', rel: '0', playsinline: '1' });
                    if (loop) {
                        params.set('loop', '1');
                        params.set('playlist', item.id);
                    }
                    const iframe = document.createElement('iframe');
                    iframe.className = 'absolute top-0 left-0 w-full h-full';
                    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                    iframe.allowFullscreen = true;
                    iframe.src = 'https://www.youtube.com/embed/' + item.id + '?' + params.toString();
                    playerEl.appendChild(iframe);
                    if (!loop) {
                        ensureYTApi(function () {
                            new YT.Player(iframe, {
                                events: { onStateChange: function (e) { if (e.data === YT.PlayerState.ENDED) next(); } }
                            });
                        });
                    }
                } else if (item.kind === 'file') {
                    const video = document.createElement('video');
                    video.className = 'absolute top-0 left-0 w-full h-full object-contain bg-black';
                    video.src = item.src;
                    video.autoplay = true;
                    video.muted = true;
                    video.playsInline = true;
                    if (playlist.length === 1) video.loop = true;
                    video.addEventListener('ended', next);
                    playerEl.appendChild(video);
                } else {
                    const iframe = document.createElement('iframe');
                    iframe.className = 'absolute top-0 left-0 w-full h-full';
                    iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture';
                    iframe.allowFullscreen = true;
                    iframe.src = item.src;
                    playerEl.appendChild(iframe);
                    timer = setTimeout(next, 120000); // iframe generik: tanpa event ended → timer 2 menit
                }
            }

            render();
        })();
    </script>
</body>

</html>
