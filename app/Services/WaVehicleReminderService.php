<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Kendaraan;
use App\Models\WaVehicleReminder;
use App\Models\WhatsAppSetting;
use App\Models\WhatsAppTemplate;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class WaVehicleReminderService
{
    public function __construct(private WhatsAppGatewayService $whatsAppService)
    {
    }

    public function collectCandidates(): array
    {
        $today = Carbon::today();
        $inserted = 0;

        $templates = WhatsAppTemplate::getReminderTemplates();

        foreach ($templates as $template) {
            if (!$template instanceof WhatsAppTemplate) {
                continue;
            }

            $this->getVehiclesByTemplateQuery($template, $today)
                ->orderBy('id')
                ->chunk(500, function ($vehicles) use ($template, &$inserted) {
                    $now = now();
                    $payload = [];

                    foreach ($vehicles as $vehicle) {
                        $normalizedPhone = $this->normalizePhoneNumber((string) $vehicle->nomor_wa);
                        if (strlen($normalizedPhone) < 10) {
                            continue;
                        }

                        $payload[] = [
                            'kendaraan_id' => $vehicle->id,
                            'template_id' => $template->id,
                            'template_code' => $template->code,
                            'reminder_type' => $template->template_type,
                            'nomor_wa' => $normalizedPhone,
                            'tanggal_mati_uji' => $vehicle->tanggal_mati_uji,
                            'scheduled_at' => $now,
                            'status' => 'pending',
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }

                    if (!empty($payload)) {
                        $inserted += WaVehicleReminder::query()->insertOrIgnore($payload);
                    }
                });
        }

        ActivityLog::catat('Collect WA Reminder', "Berhasil mengumpulkan {$inserted} kandidat reminder kendaraan.");

        return [
            'success' => true,
            'inserted' => $inserted,
        ];
    }

    public function sendNextPending(): array
    {
        $queue = WaVehicleReminder::query()
            ->with(['template', 'kendaraan'])
            ->where('status', 'pending')
            ->where(function ($q) {
                $q->whereNull('scheduled_at')->orWhere('scheduled_at', '<=', now());
            })
            ->orderBy('id')
            ->first();

        if (!$queue) {
            return [
                'success' => true,
                'message' => 'Tidak ada reminder pending.',
                'processed' => false,
            ];
        }

        $throttle = $this->checkOneMinuteThrottle();
        if (!$throttle['allowed']) {
            return [
                'success' => false,
                'processed' => false,
                'message' => $throttle['message'],
            ];
        }

        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->bearer_token)) {
            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'last_error' => 'Bearer token WhatsApp belum tersedia.',
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => 'Bearer token belum tersedia.',
            ];
        }

        $message = $this->renderTemplateMessage($queue->template->content ?? '', $queue->kendaraan);

        try {
            $result = $this->whatsAppService->sendText($settings->bearer_token, $queue->nomor_wa, $message);
            $ok = (bool) ($result['ok'] ?? false) && (bool) (($result['json']['status'] ?? false));
            $responseMessage = $result['json']['message'] ?? ($result['message'] ?? null);

            if ($ok) {
                $queue->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'attempt_count' => $queue->attempt_count + 1,
                    'message_rendered' => $message,
                    'last_error' => null,
                ]);

                ActivityLog::catat('Kirim Reminder WA Berhasil', 'Reminder untuk kendaraan ' . ($queue->kendaraan->nomor_kendaraan ?? '-') . ' berhasil dikirim.');

                return [
                    'success' => true,
                    'processed' => true,
                    'message' => $responseMessage ?? 'Reminder berhasil dikirim.',
                ];
            }

            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'message_rendered' => $message,
                'last_error' => $responseMessage ?? 'Gagal mengirim reminder.',
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => $responseMessage ?? 'Gagal mengirim reminder.',
            ];
        } catch (\Throwable $e) {
            Log::error('wa.reminder.send.exception', ['error' => $e->getMessage(), 'queue_id' => $queue->id]);

            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'message_rendered' => $message,
                'last_error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => 'Exception saat mengirim reminder.',
            ];
        }
    }

    public function sendById(int $id): array
    {
        $queue = WaVehicleReminder::query()
            ->with(['template', 'kendaraan'])
            ->find($id);

        if (!$queue) {
            return [
                'success' => false,
                'processed' => false,
                'message' => 'Data reminder tidak ditemukan.',
            ];
        }

        if ($queue->status === 'sent') {
            return [
                'success' => false,
                'processed' => false,
                'message' => 'Reminder ini sudah pernah terkirim.',
            ];
        }

        $normalizedPhone = $this->normalizePhoneNumber((string) $queue->nomor_wa);
        if (strlen($normalizedPhone) < 10) {
            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'last_error' => 'Nomor WhatsApp tidak valid. Minimal 10 digit.',
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => 'Nomor WhatsApp tidak valid. Minimal 10 digit.',
            ];
        }

        if ($queue->nomor_wa !== $normalizedPhone) {
            $queue->update(['nomor_wa' => $normalizedPhone]);
            $queue->refresh();
        }

        $throttle = $this->checkOneMinuteThrottle();
        if (!$throttle['allowed']) {
            return [
                'success' => false,
                'processed' => false,
                'message' => $throttle['message'],
            ];
        }

        $settings = WhatsAppSetting::getSettings();
        if (empty($settings->bearer_token)) {
            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'last_error' => 'Bearer token WhatsApp belum tersedia.',
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => 'Bearer token belum tersedia.',
            ];
        }

        $message = $this->renderTemplateMessage($queue->template->content ?? '', $queue->kendaraan);

        try {
            $result = $this->whatsAppService->sendText($settings->bearer_token, $normalizedPhone, $message);
            $ok = (bool) ($result['ok'] ?? false) && (bool) (($result['json']['status'] ?? false));
            $responseMessage = $result['json']['message'] ?? ($result['message'] ?? null);

            if ($ok) {
                $queue->update([
                    'status' => 'sent',
                    'sent_at' => now(),
                    'attempt_count' => $queue->attempt_count + 1,
                    'message_rendered' => $message,
                    'last_error' => null,
                ]);

                ActivityLog::catat('Kirim Reminder WA Berhasil', 'Reminder per baris untuk kendaraan ' . ($queue->kendaraan->nomor_kendaraan ?? '-') . ' berhasil dikirim.');

                return [
                    'success' => true,
                    'processed' => true,
                    'message' => $responseMessage ?? 'Reminder berhasil dikirim.',
                ];
            }

            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'message_rendered' => $message,
                'last_error' => $responseMessage ?? 'Gagal mengirim reminder.',
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => $responseMessage ?? 'Gagal mengirim reminder.',
            ];
        } catch (\Throwable $e) {
            Log::error('wa.reminder.send_by_id.exception', ['error' => $e->getMessage(), 'queue_id' => $queue->id]);

            $queue->update([
                'status' => 'failed',
                'attempt_count' => $queue->attempt_count + 1,
                'message_rendered' => $message,
                'last_error' => $e->getMessage(),
            ]);

            return [
                'success' => false,
                'processed' => true,
                'message' => 'Exception saat mengirim reminder.',
            ];
        }
    }

    private function checkOneMinuteThrottle(): array
    {
        $lastSent = WaVehicleReminder::query()
            ->where('status', 'sent')
            ->whereNotNull('sent_at')
            ->orderByDesc('sent_at')
            ->first();

        if (!$lastSent || !$lastSent->sent_at) {
            return ['allowed' => true, 'message' => null];
        }

        $seconds = now()->diffInSeconds($lastSent->sent_at);
        if ($seconds >= 60) {
            return ['allowed' => true, 'message' => null];
        }

        $wait = 60 - $seconds;

        return [
            'allowed' => false,
            'message' => "Mohon tunggu {$wait} detik lagi sebelum kirim pesan berikutnya.",
        ];
    }

    private function getVehiclesByTemplateQuery(WhatsAppTemplate $template, Carbon $today)
    {
        $query = Kendaraan::query()
            ->where('active', 1)
            ->whereNotNull('nomor_wa')
            ->where('nomor_wa', '!=', '')
            ->whereNotNull('tanggal_mati_uji')
            ->whereYear('tanggal_mati_uji', $today->year);

        if ($template->template_type === 'EXPIRING_SOON') {
            $days = max(1, (int) ($template->reminder_days_before ?? 10));
            $targetDate = $today->copy()->addDays($days)->toDateString();
            $query->whereDate('tanggal_mati_uji', '=', $targetDate);
        }

        if ($template->template_type === 'EXPIRED') {
            $query->whereDate('tanggal_mati_uji', '<', $today->toDateString());
        }

        return $query->select(['id', 'nomor_kendaraan', 'nama_pemilik', 'nomor_wa', 'tanggal_mati_uji']);
    }

    private function renderTemplateMessage(string $template, ?Kendaraan $kendaraan): string
    {
        $tanggal = $kendaraan?->tanggal_mati_uji ? Carbon::parse($kendaraan->tanggal_mati_uji)->format('d-m-Y') : '-';
        $map = [
            '{nama}' => $kendaraan?->nama_pemilik ?? 'Pemilik Kendaraan',
            '{nama_pemilik}' => $kendaraan?->nama_pemilik ?? 'Pemilik Kendaraan',
            '{nomor_kendaraan}' => $kendaraan?->nomor_kendaraan ?? '-',
            '{tanggal}' => $tanggal,
            '{tanggal_mati_uji}' => $tanggal,
        ];

        return strtr($template, $map);
    }

    public function normalizePhoneNumber(string $raw): string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            return '';
        }

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        if (str_starts_with($digits, '620')) {
            return '62' . ltrim(substr($digits, 2), '0');
        }

        if (str_starts_with($digits, '62')) {
            return $digits;
        }

        return $digits;
    }
}
