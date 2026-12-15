<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Display Antrian - DISHUB Kota Batu</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>

<body class="bg-gray-100">
    <div class="min-h-screen p-4">
        <!-- Header with Logo and Title -->
        <div class="text-center mb-8">
            <img src="{{ asset('assets/logodishub.png') }}" alt="DISHUB Logo" class="h-20 mx-auto mb-4">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">UPT Pengujian Kendaraan Bermotor</h1>
            <p class="text-2xl font-medium text-gray-600">DISHUB KOTA BATU</p>
        </div>

        <!-- Main Content Grid -->
        <div class="container mx-auto grid grid-cols-12 gap-8">

            <!-- Left Side: Video Player -->
            <div class="col-span-12 lg:col-span-9">
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="relative w-full" style="padding-top: 56.25%;"> <!-- 16:9 Aspect Ratio -->
                        <iframe src="https://www.youtube.com/embed/mRr4YvPvunI" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                            allowfullscreen class="absolute top-0 left-0 w-full h-full"></iframe>
                    </div>
                </div>
            </div>

            <!-- Right Side: Queue Cards -->
            <div class="col-span-12 lg:col-span-3 space-y-6">
                <!-- Queue A Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-blue-600 text-white p-4">
                        <h2 class="text-2xl font-bold text-center">Antrian A</h2>
                    </div>
                    <div class="p-6">
                        <div class="text-center">
                            @if($queueA)
                                <p class="text-gray-600 mb-2">Nomor Antrian Saat Ini</p>
                                <div class="text-6xl font-bold text-blue-600 mb-4" id="displayQueueA">
                                    {{ $queueA->queue_number }}
                                </div>
                                <div class="text-sm font-medium text-blue-600 space-y-1">
                                    <p>Uji Baru</p>
                                    <p>Uji Berkala</p>
                                    <p>Numpang Masuk</p>
                                </div>
                            @else
                                <div class="py-8">
                                    <i class="fas fa-clock text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-2xl font-semibold text-gray-500 mb-2">Tidak Ada Antrian</p>
                                    <p class="text-gray-400">Belum ada pendaftaran hari ini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Queue B Card -->
                <div class="bg-white rounded-xl shadow-lg overflow-hidden">
                    <div class="bg-green-600 text-white p-4">
                        <h2 class="text-2xl font-bold text-center">Antrian B</h2>
                    </div>
                    <div class="p-6">
                        <div class="text-center">
                            @if($queueB)
                                <p class="text-gray-600 mb-2">Nomor Antrian Saat Ini</p>
                                <div class="text-6xl font-bold text-green-600 mb-4" id="displayQueueB">
                                    {{ $queueB->queue_number }}
                                </div>
                                <div class="text-sm font-medium text-green-600 space-y-1">
                                    <p>Numpang Keluar</p>
                                    <p>Mutasi</p>
                                    <p>Cetak Ulang</p>
                                    <p>Layanan Lainnya</p>
                                </div>
                            @else
                                <div class="py-8">
                                    <i class="fas fa-clock text-gray-400 text-4xl mb-4"></i>
                                    <p class="text-2xl font-semibold text-gray-500 mb-2">Tidak Ada Antrian</p>
                                    <p class="text-gray-400">Belum ada pendaftaran hari ini</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Test Buttons - Only show if there are queues -->
    @if($queueA || $queueB)
        <div class="fixed bottom-4 right-4 space-y-2">
            <div class="flex space-x-4">
                @if($queueA)
                    <button onclick="testQueue('A')"
                        class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        Test Queue A
                    </button>
                @endif
                @if($queueB)
                    <button onclick="testQueue('B')"
                        class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors">
                        Test Queue B
                    </button>
                @endif
            </div>
            <!-- Voice Test Button -->
            <div class="flex justify-center">
                <button onclick="testVoiceAnnouncement()"
                    class="bg-purple-600 text-white px-3 py-1 rounded text-sm hover:bg-purple-700 transition-colors">
                    🔊 Test Voice
                </button>
            </div>
        </div>
    @endif
    <script>
        console.log('Queue Display Initialized');

        // Refresh queue data every 5 seconds
        setInterval(async function () {
            try {
                const response = await fetch('/api/queue/current');
                const data = await response.json();

                if (data.queueA) {
                    const elementA = document.getElementById('displayQueueA');
                    if (elementA) elementA.textContent = data.queueA;
                }

                if (data.queueB) {
                    const elementB = document.getElementById('displayQueueB');
                    if (elementB) elementB.textContent = data.queueB;
                }

                console.log('Queue data refreshed:', data);
            } catch (error) {
                console.error('Error refreshing queue data:', error);
            }
        }, 5000);

        // Function to test queue
        async function testQueue(type) {
            try {
                const response = await fetch(`/api/queue/test/${type}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const data = await response.json();

                if (data.success) {
                    // Announce with voice
                    announceQueue(data.queue_number, data.service, data.type);

                    // Show popup
                    const color = type === 'A' ? '#2563eb' : '#059669';

                    Swal.fire({
                        title: 'Nomor Antrian',
                        html: `
                            <div class="text-center">
                                <div class="text-6xl font-bold my-4" style="color: ${color}">${data.queue_number}</div>
                                <p class="text-xl text-gray-600 mb-2">${data.service}</p>
                                <p class="text-lg font-semibold text-gray-800">Silahkan menuju loket pelayanan</p>
                            </div>
                        `,
                        showConfirmButton: false,
                        timer: 5000,
                        timerProgressBar: true,
                        width: '28rem'
                    });

                    // Refresh after 1 second
                    setTimeout(() => window.location.reload(), 1000);
                } else {
                    Swal.fire({
                        title: 'Tidak Ada Antrian',
                        text: data.message,
                        icon: 'warning',
                        confirmButtonText: 'OK'
                    });
                }
            } catch (error) {
                console.error('Error calling queue:', error);
                Swal.fire({
                    title: 'Error',
                    text: 'Terjadi kesalahan saat memanggil antrian',
                    icon: 'error',
                    confirmButtonText: 'OK'
                });
            }
        }

        // Function to announce with voice
        function announceQueue(queueNumber, service, type) {
            if ('speechSynthesis' in window) {
                try {
                    const queueLetter = queueNumber.charAt(0);
                    const queueNumbers = queueNumber.slice(1);
                    const announcement = `Nomor antrian ${queueLetter} ${queueNumbers}. ${service}. Silahkan menuju loket pelayanan.`;

                    const utterance = new SpeechSynthesisUtterance(announcement);
                    utterance.lang = 'id-ID';
                    utterance.rate = 0.8;
                    utterance.volume = 0.9;

                    speechSynthesis.cancel();
                    speechSynthesis.speak(utterance);

                    console.log('Voice announcement:', announcement);
                } catch (error) {
                    console.error('Voice error:', error);
                }
            }
        }

        // Test voice function
        function testVoiceAnnouncement() {
            Swal.fire({
                title: 'Test Voice',
                text: 'Testing voice announcement...',
                icon: 'info',
                timer: 2000,
                showConfirmButton: false
            });

            announceQueue('A001', 'Uji Berkala', 'A');
        }

        console.log('All functions loaded successfully');
    </script>
</body>

</html>