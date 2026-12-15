<?php

namespace App\Http\Controllers;

use App\Jobs\CollectVehicleReminderCandidatesJob;
use App\Models\ActivityLog;
use App\Models\WaVehicleReminder;
use App\Models\WhatsAppTemplate;
use App\Models\WhatsAppSetting;
use App\Services\WaVehicleReminderService;
use App\Services\WhatsAppGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Log;

class WhatsAppSettingController extends Controller
{
    public function __construct(
        private WhatsAppGatewayService $whatsAppService,
        private WaVehicleReminderService $waVehicleReminderService
    )
    {
    }

    public function index(Request $request): View
    {
        $settings = WhatsAppSetting::getSettings();
        $activeTab = (int) $request->query('tab', 1);

        return view('pages.wa.pengaturan', [
            'settings' => $settings,
            'apiBaseUrl' => $this->whatsAppService->getBaseUrl(),
            'broadcastDelayMs' => $this->whatsAppService->getBroadcastDelayMs(),
            'activeTab' => $activeTab,
            'templates' => WhatsAppTemplate::getReminderTemplates(),
        ]);
    }

    public function waIndex(): View
    {
        $rows = WaVehicleReminder::query()
            ->with(['kendaraan', 'template'])
            ->whereYear('tanggal_mati_uji', now()->year)
            ->orderByDesc('id')
            ->paginate(50);

        return view('pages.wa.wa', [
            'rows' => $rows,
            'total_kendaraan' => $rows->total(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'msisdn' => ['required', 'regex:/^62[0-9]{8,15}$/'],
            'basic_password' => ['required', 'string', 'max:255'],
        ], [
            'msisdn.regex' => 'Nomor HP harus diawali 62 dan hanya berisi angka.',
        ]);

        $settings = WhatsAppSetting::getSettings();
        $settings->update([
            'msisdn' => $validated['msisdn'],
            'basic_password' => $validated['basic_password'],
        ]);

        ActivityLog::catat('Ubah WhatsApp Setting', 'Pengaturan nomor HP WhatsApp diperbarui ke ' . $validated['msisdn']);

        return response()->json([
            'success' => true,
            'message' => 'Pengaturan WhatsApp berhasil disimpan.',
        ]);
    }

    public function checkStatus(): JsonResponse
    {
        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->msisdn) || empty($settings->bearer_token)) {
            return $this->updateStatusAndRespond($settings, false, 'Nomor HP atau bearer token belum tersedia. Silakan lakukan auth/reconnect terlebih dahulu.', null, 422);
        }

        $result = $this->whatsAppService->checkRegistered($settings->msisdn, $settings->bearer_token);
        $json = $result['json'] ?? [];
        $connected = $result['ok'] && (bool) ($json['status'] ?? false);
        $message = $json['message'] ?? ($result['message'] ?: 'Status WhatsApp tidak diketahui.');

        ActivityLog::catat('Cek Status WhatsApp', $message);

        return $this->updateStatusAndRespond($settings, $connected, $message, $result, $connected ? 200 : 422);
    }

    public function reconnect(): JsonResponse
    {
        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->msisdn)) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor HP WhatsApp belum diisi. Gunakan format 62xxxxxxxxxxx.',
            ], 422);
        }

        if (empty($settings->basic_password)) {
            return response()->json([
                'success' => false,
                'message' => 'Password basic auth WhatsApp belum tersedia.',
            ], 422);
        }

        if (empty($settings->bearer_token)) {
            $authResponse = $this->authenticateInternal($settings);
            if (!$authResponse['success']) {
                return response()->json($authResponse, 422);
            }
        }

        $statusResult = $this->whatsAppService->checkRegistered($settings->msisdn, $settings->bearer_token);
        $statusJson = $statusResult['json'] ?? [];
        if ($statusResult['ok'] && ($statusJson['status'] ?? false)) {
            return $this->updateStatusAndRespond($settings, true, $statusJson['message'] ?? 'WhatsApp sudah connected.', $statusResult, 200);
        }

        $loginResult = $this->whatsAppService->login($settings->bearer_token);
        if (!$loginResult['ok'] && !$loginResult['is_html']) {
            $message = $loginResult['message'] ?: 'Gagal melakukan reconnect WhatsApp.';
            ActivityLog::catat('Reconnect WhatsApp Gagal', $message);
            Log::error('whatsapp.reconnect.failed', ['result' => $loginResult]);

            return $this->updateStatusAndRespond($settings, false, $message, $loginResult, 422);
        }

        if ($loginResult['is_html']) {
            $settings->update([
                'is_connected' => false,
                'last_status_message' => 'QR tersedia, silakan scan untuk menyambungkan perangkat.',
                'last_checked_at' => now(),
            ]);

            ActivityLog::catat('Reconnect WhatsApp', 'QR Code login WhatsApp berhasil dibuat.');

            return response()->json([
                'success' => true,
                'requires_qr' => true,
                'message' => 'QR Code berhasil dibuat. Silakan scan QR untuk menghubungkan perangkat.',
                'qr_html' => $loginResult['html'],
            ]);
        }

        $loginJson = $loginResult['json'] ?? [];
        $connected = (bool) ($loginJson['status'] ?? false);
        $message = $loginJson['message'] ?? ($loginResult['message'] ?: 'Reconnect selesai.');
        ActivityLog::catat($connected ? 'Reconnect WhatsApp Berhasil' : 'Reconnect WhatsApp Gagal', $message);

        return $this->updateStatusAndRespond($settings, $connected, $message, $loginResult, $connected ? 200 : 422);
    }

    public function sendTest(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'msisdn' => ['required', 'regex:/^62[0-9]{8,15}$/'],
            'message' => ['required', 'string', 'max:1000'],
        ], [
            'msisdn.regex' => 'Nomor tujuan harus diawali 62 dan hanya berisi angka.',
        ]);

        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->bearer_token)) {
            return response()->json([
                'success' => false,
                'message' => 'Bearer token WhatsApp belum tersedia. Lakukan auth/reconnect terlebih dahulu.',
            ], 422);
        }

        $result = $this->whatsAppService->sendText($settings->bearer_token, $validated['msisdn'], $validated['message']);
        $json = $result['json'] ?? [];
        $success = $result['ok'] && (bool) ($json['status'] ?? false);
        $message = $json['message'] ?? ($result['message'] ?: 'Gagal mengirim pesan WhatsApp.');

        ActivityLog::catat($success ? 'Kirim Test WhatsApp Berhasil' : 'Kirim Test WhatsApp Gagal', $message . ' ke ' . $validated['msisdn']);
        Log::info('whatsapp.test_send', [
            'success' => $success,
            'to' => $validated['msisdn'],
            'message' => $message,
            'response' => $result,
        ]);

        return response()->json([
            'success' => $success,
            'message' => $message,
            'data' => $json['data'] ?? null,
        ], $success ? 200 : 422);
    }

    public function authenticate(): JsonResponse
    {
        $settings = WhatsAppSetting::getSettings();
        $result = $this->authenticateInternal($settings);

        return response()->json($result, $result['success'] ? 200 : 422);
    }

    public function logout(): JsonResponse
    {
        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->bearer_token)) {
            return response()->json([
                'success' => false,
                'message' => 'Bearer token WhatsApp tidak tersedia. Tidak ada session untuk logout.',
            ], 422);
        }

        $result = $this->whatsAppService->logout($settings->bearer_token);
        $json = $result['json'] ?? [];
        $success = $result['ok'] && (bool) ($json['status'] ?? false);
        $message = $json['message'] ?? ($result['message'] ?: 'Logout WhatsApp gagal.');

        if ($success) {
            $settings->update([
                'bearer_token' => null,
                'is_connected' => false,
                'last_status_message' => 'Session WhatsApp telah dihapus. Silakan auth ulang untuk menghubungkan perangkat baru.',
                'last_checked_at' => now(),
            ]);

            ActivityLog::catat('Logout WhatsApp Berhasil', $message);
        } else {
            ActivityLog::catat('Logout WhatsApp Gagal', $message);
            Log::error('whatsapp.logout.failed', ['response' => $result]);
        }

        return response()->json([
            'success' => $success,
            'message' => $message,
        ], $success ? 200 : 422);
    }

    private function authenticateInternal(WhatsAppSetting $settings): array
    {
        if (empty($settings->msisdn) || empty($settings->basic_password)) {
            return [
                'success' => false,
                'message' => 'Nomor HP atau password basic auth WhatsApp belum tersedia.',
            ];
        }

        $result = $this->whatsAppService->authenticate($settings->msisdn, $settings->basic_password);
        $json = $result['json'] ?? [];
        $success = $result['ok'] && (bool) ($json['status'] ?? false) && !empty($json['data']['token']);
        $message = $json['message'] ?? ($result['message'] ?: 'Autentikasi WhatsApp gagal.');

        if (!$success) {
            ActivityLog::catat('Auth WhatsApp Gagal', $message);
            Log::error('whatsapp.auth.failed', ['response' => $result]);

            return [
                'success' => false,
                'message' => $message,
            ];
        }

        $settings->update([
            'bearer_token' => $json['data']['token'],
            'last_status_message' => $message,
            'last_checked_at' => now(),
        ]);

        ActivityLog::catat('Auth WhatsApp Berhasil', $message);

        return [
            'success' => true,
            'message' => $message,
        ];
    }

    private function updateStatusAndRespond(WhatsAppSetting $settings, bool $connected, string $message, ?array $result = null, int $statusCode = 200): JsonResponse
    {
        $settings->update([
            'is_connected' => $connected,
            'last_status_message' => $message,
            'last_checked_at' => now(),
        ]);

        return response()->json([
            'success' => $statusCode === 200,
            'connected' => $connected,
            'message' => $message,
            'data' => $result['json']['data'] ?? null,
        ], $statusCode);
    }

    public function saveTemplate(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'code' => ['required', 'string', 'max:100'],
            'fitur' => ['required', 'string', 'max:100'],
            'content' => ['required', 'string', 'max:2000'],
            'template_type' => ['nullable', 'string', 'max:50'],
            'reminder_days_before' => ['nullable', 'integer', 'min:1', 'max:60'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $template = \App\Models\WhatsAppTemplate::updateOrCreate(
                ['code' => $validated['code']],
                [
                    'fitur' => $validated['fitur'],
                    'content' => $validated['content'],
                    'template_type' => $validated['template_type'] ?? null,
                    'reminder_days_before' => $validated['reminder_days_before'] ?? null,
                    'is_active' => $validated['is_active'] ?? true,
                    'remind_once' => true,
                ]
            );

            ActivityLog::catat('Template WhatsApp Tersimpan', "Template '{$validated['code']}' untuk fitur '{$validated['fitur']}' berhasil disimpan.");

            return response()->json([
                'success' => true,
                'message' => 'Template pesan berhasil disimpan.',
                'template' => $template,
            ]);
        } catch (\Exception $e) {
            Log::error('whatsapp.save_template.failed', ['error' => $e->getMessage(), 'request' => $validated]);

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan template pesan. Silakan coba lagi.',
            ], 422);
        }
    }

    public function updateTemplate(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'content' => ['required', 'string', 'max:2000'],
            'reminder_days_before' => ['nullable', 'integer', 'min:1', 'max:60'],
            'is_active' => ['required', 'boolean'],
        ]);

        $template = WhatsAppTemplate::findOrFail($id);

        $template->update([
            'content' => $validated['content'],
            'is_active' => (bool) $validated['is_active'],
            'reminder_days_before' => $template->template_type === 'EXPIRING_SOON'
                ? ($validated['reminder_days_before'] ?? $template->reminder_days_before ?? 10)
                : null,
        ]);

        ActivityLog::catat(
            'Update Template Reminder WA',
            "Template {$template->code} diperbarui. Status: " . ($template->is_active ? 'aktif' : 'inactive')
        );

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil diperbarui.',
            'template' => $template,
        ]);
    }

    public function collectReminderCandidates(): JsonResponse
    {
        CollectVehicleReminderCandidatesJob::dispatchAfterResponse();

        return response()->json([
            'success' => true,
            'message' => 'Proses tarik data sedang berjalan di background. Silakan refresh halaman beberapa saat lagi.',
        ]);
    }

    public function sendNextReminder(): JsonResponse
    {
        $result = $this->waVehicleReminderService->sendNextPending();

        return response()->json([
            'success' => (bool) ($result['success'] ?? false),
            'processed' => (bool) ($result['processed'] ?? false),
            'message' => $result['message'] ?? 'OK',
        ], ($result['success'] ?? false) ? 200 : 422);
    }

    public function sendReminderRow(int $id): JsonResponse
    {
        $result = $this->waVehicleReminderService->sendById($id);

        return response()->json([
            'success' => (bool) ($result['success'] ?? false),
            'processed' => (bool) ($result['processed'] ?? false),
            'message' => $result['message'] ?? 'OK',
        ], ($result['success'] ?? false) ? 200 : 422);
    }

    public function updateReminderPhone(Request $request, int $id): JsonResponse
    {
        $validated = $request->validate([
            'nomor_wa' => ['required', 'string', 'max:30'],
        ]);

        $normalized = $this->waVehicleReminderService->normalizePhoneNumber((string) $validated['nomor_wa']);
        if (strlen($normalized) < 10) {
            return response()->json([
                'success' => false,
                'message' => 'Nomor WhatsApp minimal 10 digit angka.',
            ], 422);
        }

        $row = WaVehicleReminder::findOrFail($id);
        $row->update(['nomor_wa' => $normalized]);

        ActivityLog::catat('Update Nomor WA Reminder', "Nomor WA reminder ID {$row->id} diperbarui ke {$normalized}");

        return response()->json([
            'success' => true,
            'message' => 'Nomor WhatsApp berhasil diperbarui.',
            'nomor_wa' => $normalized,
        ]);
    }
}
