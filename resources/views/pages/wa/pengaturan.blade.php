@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-full space-y-6">
        <!-- Header -->
        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">Pengaturan WhatsApp</h1>
                    <p class="text-sm text-gray-500 mt-1">Kelola koneksi WhatsApp, template notifikasi, dan test kirim pesan.</p>
                </div>
                <div class="text-sm text-gray-500">
                    Base URL API:
                    <span class="font-semibold text-gray-700">{{ $apiBaseUrl }}</span>
                </div>
            </div>
        </div>

        <!-- Tab Navigation -->
        <div class="bg-white rounded-xl shadow-lg border-b">
            <div class="flex gap-0">
                <button onclick="switchTab(1)" 
                    class="px-6 py-3 font-semibold border-b-2 {{ $activeTab === 1 ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-600 hover:text-gray-800' }}"
                    id="tabBtn1">
                    Pengaturan Koneksi
                </button>
                <button onclick="switchTab(2)" 
                    class="px-6 py-3 font-semibold border-b-2 {{ $activeTab === 2 ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-600 hover:text-gray-800' }}"
                    id="tabBtn2">
                    Template Notifikasi
                </button>
            </div>
        </div>

        <!-- Tab 1: Pengaturan Koneksi -->
        <div id="tab1" class="{{ $activeTab !== 1 ? 'hidden' : '' }}">
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                <!-- Left Column -->
                <div class="xl:col-span-2 space-y-6">
                    <!-- Status Koneksi WhatsApp -->
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="flex items-start justify-between gap-4 mb-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">Status Koneksi WhatsApp</h2>
                                <p class="text-sm text-gray-500 mt-1">Periksa dan kelola status koneksi perangkat WhatsApp Anda.</p>
                            </div>
                            <div id="connectionBadge"
                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold {{ $settings->is_connected ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                                {{ $settings->is_connected ? 'Connected' : 'Not Connected' }}
                            </div>
                        </div>

                        <div id="statusBox" class="mb-4 p-3 rounded-lg border {{ $settings->is_connected ? 'bg-green-50 border-green-200 text-green-700' : 'bg-gray-50 border-gray-200 text-gray-600' }}">
                            {{ $settings->last_status_message ?: 'Belum ada status koneksi terbaru.' }}
                        </div>

                        <div class="flex flex-wrap gap-3">
                            <button id="checkStatusBtn" type="button"
                                class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-medium"
                                onclick="checkStatus()">Cek Status</button>
                            <button id="authBtn" type="button"
                                class="px-4 py-2 rounded-lg bg-slate-700 text-white hover:bg-slate-800 font-medium"
                                onclick="authenticateDevice()">Auth Token</button>
                            <button id="reconnectBtn" type="button"
                                class="px-4 py-2 rounded-lg bg-yellow-400 text-black hover:bg-yellow-500 font-semibold"
                                onclick="reconnectWhatsApp()">Reconnect</button>
                            <button id="logoutBtn" type="button"
                                class="px-4 py-2 rounded-lg bg-red-600 text-white hover:bg-red-700 font-medium {{ !$settings->is_connected ? 'hidden' : '' }}"
                                onclick="logoutWhatsApp()" title="Logout dan ganti nomor WhatsApp">Logout</button>
                        </div>

                        <div class="mt-4 text-xs text-gray-500 space-y-1">
                            <p>Nomor harus format 62xxxxxxxxxxx.</p>
                            <p>Jika belum connected, reconnect akan mencoba auth lalu mengambil QR login jika perlu.</p>
                        </div>
                    </div>

                    <!-- Konfigurasi Device - Hidden when connected -->
                    <div id="configSection" class="{{ $settings->is_connected ? 'hidden' : '' }} bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Konfigurasi Device</h2>
                        <form id="waSettingsForm" class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor HP Device</label>
                                <input id="msisdn" name="msisdn" type="text" value="{{ $settings->msisdn }}"
                                    placeholder="6281234567890"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Password Basic Auth</label>
                                <input id="basic_password" name="basic_password" type="text" value="{{ $settings->basic_password ?: 'ThisIsPassword' }}"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bearer Token Tersimpan</label>
                                <textarea rows="3" readonly
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2 bg-gray-50 text-sm text-gray-600">{{ $settings->bearer_token ?: 'Belum ada bearer token tersimpan.' }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <button id="saveSettingsBtn" type="button"
                                    class="w-full px-4 py-2 rounded-lg bg-green-600 text-white hover:bg-green-700 font-semibold"
                                    onclick="saveSettings()">Simpan Pengaturan</button>
                            </div>
                        </form>
                    </div>

                    <!-- QR Area -->
                    <div id="qrContainer" class="hidden bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <div class="flex items-center justify-between gap-4 mb-4">
                            <div>
                                <h2 class="text-lg font-semibold text-gray-800">QR Login WhatsApp</h2>
                                <p class="text-sm text-gray-500 mt-1">Scan QR ini dengan device WhatsApp untuk menyambungkan akun.</p>
                            </div>
                            <button type="button" class="text-sm text-gray-500 hover:text-gray-700" onclick="hideQr()">Sembunyikan</button>
                        </div>
                        <div id="qrContent" class="border rounded-xl p-4 bg-gray-50 overflow-auto"></div>
                    </div>
                </div>

                <!-- Right Column: Test Kirim Pesan -->
                <div class="space-y-6">
                    <!-- Test Kirim Pesan - Hidden when not connected -->
                    <div id="testSection" class="{{ !$settings->is_connected ? 'hidden' : '' }} bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4">Test Kirim Pesan</h2>
                        <form id="testMessageForm" class="space-y-4">
                            @csrf
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Tujuan</label>
                                <input id="test_msisdn" name="msisdn" type="text" placeholder="6281110128280"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                                <textarea id="test_message" name="message" rows="4" placeholder="halo"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                            </div>
                            <button id="sendTestBtn" type="button"
                                class="w-full px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 font-semibold"
                                onclick="sendTestMessage()">Kirim Test Message</button>
                        </form>
                    </div>

                    <!-- Broadcast Notes -->
                    <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-3">Informasi Broadcast</h2>
                        <div class="text-sm text-gray-600 space-y-2">
                            <p>Service broadcast sudah disiapkan dengan jeda otomatis agar pengiriman lebih aman.</p>
                            <p>Delay antar nomor saat ini: <span class="font-semibold text-gray-800">{{ $broadcastDelayMs }} ms</span></p>
                            <p class="text-xs text-gray-500">Fungsi ini siap dipakai untuk fitur broadcast massal ke banyak nomor sekaligus.</p>
                        </div>
                    </div>

                    <!-- Status Info -->
                    <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                        <p class="text-sm text-blue-700">
                            <strong>Status:</strong>
                            <span id="connectionStatus">{{ $settings->is_connected ? 'Device WhatsApp terkoneksi dan siap mengirim pesan.' : 'Device WhatsApp belum terkoneksi. Silakan atur nomor dan auth.' }}</span>
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Template Notifikasi -->
        <div id="tab2" class="{{ $activeTab !== 2 ? 'hidden' : '' }}">
            <div class="bg-white rounded-xl shadow-lg p-4 md:p-6">
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <h2 class="text-lg font-semibold text-gray-800">Template Pesan Broadcast</h2>
                        <p class="text-sm text-gray-500 mt-1">Kelola template pesan untuk broadcast massal WhatsApp.</p>
                    </div>
                </div>
                <div class="mb-4 flex flex-wrap gap-2">
                    <button type="button" onclick="collectReminderCandidates()"
                        class="px-4 py-2 rounded-lg bg-amber-500 text-white hover:bg-amber-600 text-sm font-medium">
                        Kumpulkan Kandidat Reminder
                    </button>
                    <button type="button" onclick="sendNextReminderNow()"
                        class="px-4 py-2 rounded-lg bg-emerald-600 text-white hover:bg-emerald-700 text-sm font-medium">
                        Kirim 1 Reminder Sekarang
                    </button>
                </div>

                <div id="templateList" class="space-y-3">
                    @forelse($templates as $template)
                        <div class="border border-gray-200 rounded-xl p-4 bg-gray-50">
                            <div class="flex items-center justify-between gap-3 mb-3">
                                <div>
                                    <p class="text-sm text-gray-500">Kode</p>
                                    <p class="font-semibold text-gray-800">{{ $template->code }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-gray-500">Status</p>
                                    <span class="inline-flex px-2 py-1 rounded-full text-xs font-semibold {{ $template->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-700' }}">
                                        {{ $template->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-3 mb-3">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Fitur</label>
                                    <input type="text" value="{{ $template->fitur }}" readonly
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Tipe Reminder</label>
                                    <input type="text" value="{{ $template->template_type }}" readonly
                                        class="w-full border border-gray-300 rounded-lg px-3 py-2 bg-gray-100 text-gray-700">
                                </div>
                            </div>

                            @if($template->template_type === 'EXPIRING_SOON')
                                <div class="mb-3">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Reminder Sebelum Mati Uji (hari)</label>
                                    <input type="number" min="1" max="60" id="days-{{ $template->id }}" value="{{ $template->reminder_days_before ?? 10 }}"
                                        class="w-full md:w-60 border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                                </div>
                            @endif

                            <div class="mb-3">
                                <label class="block text-sm font-medium text-gray-700 mb-1">Isi Template</label>
                                <textarea id="content-{{ $template->id }}" rows="4"
                                    class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">{{ $template->content }}</textarea>
                                <p class="text-xs text-gray-500 mt-1">Variabel: {nama}, {nomor_kendaraan}, {tanggal_mati_uji}</p>
                            </div>

                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="updateTemplate({{ $template->id }}, '{{ $template->template_type }}', {{ $template->is_active ? 'true' : 'false' }})"
                                    class="px-4 py-2 rounded-lg bg-blue-600 text-white hover:bg-blue-700 text-sm font-medium">
                                    Simpan Perubahan
                                </button>
                                <button type="button" onclick="toggleTemplateStatus({{ $template->id }}, {{ $template->is_active ? 'false' : 'true' }}, '{{ $template->template_type }}')"
                                    class="px-4 py-2 rounded-lg {{ $template->is_active ? 'bg-gray-600 hover:bg-gray-700' : 'bg-green-600 hover:bg-green-700' }} text-white text-sm font-medium">
                                    {{ $template->is_active ? 'Set Inactive' : 'Set Active' }}
                                </button>
                            </div>
                        </div>
                    @empty
                        <div class="text-sm text-gray-500 p-4 border border-gray-200 rounded-lg text-center bg-gray-50">
                            Template belum tersedia.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script>
        function switchTab(tabNum) {
            const tab1 = document.getElementById('tab1');
            const tab2 = document.getElementById('tab2');
            const tabBtn1 = document.getElementById('tabBtn1');
            const tabBtn2 = document.getElementById('tabBtn2');

            if (tabNum === 1) {
                tab1.classList.remove('hidden');
                tab2.classList.add('hidden');
                tabBtn1.className = 'px-6 py-3 font-semibold border-b-2 border-blue-600 text-blue-600';
                tabBtn2.className = 'px-6 py-3 font-semibold border-b-2 border-transparent text-gray-600 hover:text-gray-800';
                window.history.replaceState({}, '', '{{ route("pengaturanwa") }}?tab=1');
            } else {
                tab1.classList.add('hidden');
                tab2.classList.remove('hidden');
                tabBtn1.className = 'px-6 py-3 font-semibold border-b-2 border-transparent text-gray-600 hover:text-gray-800';
                tabBtn2.className = 'px-6 py-3 font-semibold border-b-2 border-blue-600 text-blue-600';
                window.history.replaceState({}, '', '{{ route("pengaturanwa") }}?tab=2');
            }
        }

        function setButtonLoading(buttonId, isLoading, loadingText, defaultText) {
            const button = document.getElementById(buttonId);
            if (!button) return;

            button.disabled = isLoading;
            button.classList.toggle('opacity-60', isLoading);
            button.classList.toggle('cursor-not-allowed', isLoading);
            button.innerText = isLoading ? loadingText : defaultText;
        }

        function updateStatusBadge(connected) {
            const badge = document.getElementById('connectionBadge');
            if (!badge) return;

            badge.className = 'inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold ' +
                (connected ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
            badge.innerText = connected ? 'Connected' : 'Not Connected';

            updateUIVisibility(connected);
        }

        function updateUIVisibility(connected) {
            const configSection = document.getElementById('configSection');
            const testSection = document.getElementById('testSection');
            const logoutBtn = document.getElementById('logoutBtn');
            const connectionStatus = document.getElementById('connectionStatus');

            if (configSection) {
                configSection.classList.toggle('hidden', connected);
            }

            if (testSection) {
                testSection.classList.toggle('hidden', !connected);
            }

            if (logoutBtn) {
                logoutBtn.classList.toggle('hidden', !connected);
            }

            if (connectionStatus) {
                connectionStatus.innerText = connected ? 
                    'Device WhatsApp terkoneksi dan siap mengirim pesan.' : 
                    'Device WhatsApp belum terkoneksi. Silakan atur nomor dan auth.';
            }
        }

        function showStatus(message, kind = 'info') {
            const box = document.getElementById('statusBox');
            if (!box) return;

            box.className = 'mb-4 p-3 rounded-lg border ' +
                (kind === 'success' ? 'bg-green-50 border-green-200 text-green-700' :
                 kind === 'error' ? 'bg-red-50 border-red-200 text-red-700' :
                 'bg-blue-50 border-blue-200 text-blue-700');
            box.innerText = message;
        }

        function hideQr() {
            document.getElementById('qrContainer').classList.add('hidden');
            document.getElementById('qrContent').innerHTML = '';
        }

        function showQr(html) {
            document.getElementById('qrContent').innerHTML = html;
            document.getElementById('qrContainer').classList.remove('hidden');
        }

        async function parseJson(response) {
            const data = await response.json().catch(() => ({ success: false, message: 'Response server tidak valid.' }));
            return { ok: response.ok, data };
        }

        async function saveSettings() {
            setButtonLoading('saveSettingsBtn', true, 'Menyimpan...', 'Simpan Pengaturan');
            try {
                const formData = new FormData(document.getElementById('waSettingsForm'));
                const response = await fetch('{{ route('pengaturanwa.store') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const { ok, data } = await parseJson(response);
                showStatus(data.message, ok ? 'success' : 'error');
                if (ok) {
                    setTimeout(() => window.location.reload(), 1000);
                }
            } finally {
                setButtonLoading('saveSettingsBtn', false, 'Menyimpan...', 'Simpan Pengaturan');
            }
        }

        async function checkStatus() {
            setButtonLoading('checkStatusBtn', true, 'Mengecek...', 'Cek Status');
            try {
                const response = await fetch('{{ route('pengaturanwa.checkStatus') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const { ok, data } = await parseJson(response);
                updateStatusBadge(!!data.connected);
                const message = data.message || '';
                showStatus(message, ok ? 'success' : 'error');
                
                if (message.includes('tidak diketahui') || message.includes('unknown')) {
                    setTimeout(() => {
                        Swal.fire({
                            title: 'Status Tidak Jelas',
                            text: 'Status WhatsApp tidak jelas. Coba reconnect untuk refresh status?',
                            icon: 'question',
                            showCancelButton: true,
                            confirmButtonColor: '#3b82f6',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Reconnect',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                reconnectWhatsApp();
                            }
                        });
                    }, 500);
                }
            } finally {
                setButtonLoading('checkStatusBtn', false, 'Mengecek...', 'Cek Status');
            }
        }

        async function authenticateDevice() {
            setButtonLoading('authBtn', true, 'Auth...', 'Auth Token');
            try {
                const response = await fetch('{{ route('pengaturanwa.auth') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const { ok, data } = await parseJson(response);
                showStatus(data.message, ok ? 'success' : 'error');
                if (ok) {
                    window.location.reload();
                }
            } finally {
                setButtonLoading('authBtn', false, 'Auth...', 'Auth Token');
            }
        }

        async function reconnectWhatsApp() {
            hideQr();
            setButtonLoading('reconnectBtn', true, 'Memproses...', 'Reconnect');
            try {
                const response = await fetch('{{ route('pengaturanwa.reconnect') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const { ok, data } = await parseJson(response);
                if (data.requires_qr && data.qr_html) {
                    showQr(data.qr_html);
                    showStatus(data.message, 'info');
                    updateStatusBadge(false);
                    Swal.fire({
                        title: 'QR Code Siap',
                        html: `<p class="text-sm text-gray-600">${data.message}</p><p class="text-xs text-gray-500 mt-2">Scan QR di atas dengan device WhatsApp Anda.</p>`,
                        icon: 'info',
                        confirmButtonColor: '#3b82f6',
                        confirmButtonText: 'OK'
                    });
                    return;
                }

                updateStatusBadge(!!data.connected);
                showStatus(data.message, ok ? 'success' : 'error');
            } finally {
                setButtonLoading('reconnectBtn', false, 'Memproses...', 'Reconnect');
            }
        }

        async function sendTestMessage() {
            setButtonLoading('sendTestBtn', true, 'Mengirim...', 'Kirim Test Message');
            try {
                const formData = new FormData(document.getElementById('testMessageForm'));
                const response = await fetch('{{ route('pengaturanwa.sendTest') }}', {
                    method: 'POST',
                    body: formData,
                    headers: { 'Accept': 'application/json' }
                });
                const { ok, data } = await parseJson(response);
                
                if (ok) {
                    Swal.fire({
                        title: 'Pesan Terkirim',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'OK'
                    });
                } else {
                    Swal.fire({
                        title: 'Pengiriman Gagal',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'OK'
                    });
                }
            } finally {
                setButtonLoading('sendTestBtn', false, 'Mengirim...', 'Kirim Test Message');
            }
        }

        async function logoutWhatsApp() {
            const result = await Swal.fire({
                title: 'Logout WhatsApp?',
                text: 'Logout akan menghapus session WhatsApp. Anda harus auth ulang untuk menghubungkan perangkat baru.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Logout',
                cancelButtonText: 'Batal'
            });

            if (!result.isConfirmed) return;

            setButtonLoading('logoutBtn', true, 'Logout...', 'Logout');
            try {
                const response = await fetch('{{ route('pengaturanwa.logout') }}', {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json'
                    }
                });
                const { ok, data } = await parseJson(response);
                
                if (ok) {
                    Swal.fire({
                        title: 'Logout Berhasil',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#10b981',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{{ route("pengaturanwa") }}?tab=1';
                    });
                } else {
                    Swal.fire({
                        title: 'Logout Gagal',
                        text: data.message,
                        icon: 'error',
                        confirmButtonColor: '#ef4444',
                        confirmButtonText: 'OK'
                    });
                }
            } finally {
                setButtonLoading('logoutBtn', false, 'Logout...', 'Logout');
            }
        }

        async function updateTemplate(templateId, templateType, currentActive) {
            const contentEl = document.getElementById(`content-${templateId}`);
            if (!contentEl) return;

            const payload = {
                content: contentEl.value,
                is_active: !!currentActive,
            };

            const daysEl = document.getElementById(`days-${templateId}`);
            if (templateType === 'EXPIRING_SOON' && daysEl) {
                payload.reminder_days_before = parseInt(daysEl.value || '10', 10);
            }

            try {
                const response = await fetch(`{{ url('/pengaturanwa/template') }}/${templateId}`, {
                    method: 'PUT',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Accept': 'application/json',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                const { ok, data } = await parseJson(response);

                if (ok) {
                    Swal.fire({
                        title: 'Template Diperbarui',
                        text: data.message,
                        icon: 'success',
                        confirmButtonColor: '#10b981'
                    }).then(() => {
                        window.location.reload();
                    });
                } else {
                    Swal.fire({
                        title: 'Gagal Memperbarui',
                        text: data.message || 'Terjadi kesalahan saat menyimpan template.',
                        icon: 'error',
                        confirmButtonColor: '#ef4444'
                    });
                }
            } catch (_error) {
                Swal.fire({
                    title: 'Error',
                    text: 'Terjadi kesalahan saat menyimpan template.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        }

        async function toggleTemplateStatus(templateId, nextActive, templateType) {
            const contentEl = document.getElementById(`content-${templateId}`);
            if (!contentEl) return;

            const confirmResult = await Swal.fire({
                title: nextActive ? 'Aktifkan Template?' : 'Nonaktifkan Template?',
                text: nextActive
                    ? 'Template akan dipakai kembali untuk reminder.'
                    : 'Template tidak akan dipakai saat proses reminder.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3b82f6',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            });

            if (!confirmResult.isConfirmed) return;

            const daysEl = document.getElementById(`days-${templateId}`);
            const payload = {
                content: contentEl.value,
                is_active: !!nextActive,
                reminder_days_before: templateType === 'EXPIRING_SOON' && daysEl ? parseInt(daysEl.value || '10', 10) : null,
            };

            const response = await fetch(`{{ url('/pengaturanwa/template') }}/${templateId}`, {
                method: 'PUT',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(payload)
            });

            const { ok, data } = await parseJson(response);
            if (ok) {
                Swal.fire({
                    title: 'Status Template Diperbarui',
                    text: data.message,
                    icon: 'success',
                    confirmButtonColor: '#10b981'
                }).then(() => window.location.reload());
            } else {
                Swal.fire({
                    title: 'Gagal',
                    text: data.message || 'Gagal mengubah status template.',
                    icon: 'error',
                    confirmButtonColor: '#ef4444'
                });
            }
        }

        async function collectReminderCandidates() {
            const response = await fetch('{{ route('pengaturanwa.reminder.collect') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const { ok, data } = await parseJson(response);

            Swal.fire({
                title: ok ? 'Berhasil' : 'Gagal',
                text: data.message,
                icon: ok ? 'success' : 'error',
                confirmButtonColor: ok ? '#10b981' : '#ef4444'
            });
        }

        async function sendNextReminderNow() {
            const response = await fetch('{{ route('pengaturanwa.reminder.sendNext') }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                }
            });
            const { ok, data } = await parseJson(response);

            Swal.fire({
                title: ok ? 'Proses Selesai' : 'Proses Gagal',
                text: data.message,
                icon: ok ? 'success' : 'error',
                confirmButtonColor: ok ? '#10b981' : '#ef4444'
            });
        }
    </script>
@endpush
