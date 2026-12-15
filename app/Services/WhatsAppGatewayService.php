<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppGatewayService
{
    public function getBaseUrl(): string
    {
        return rtrim((string) env('WHATSAPP_API_BASE_URL', 'http://103.103.22.72:3000/api/v1/whatsapp'), '/');
    }

    public function getTimeout(): int
    {
        return max(5, (int) env('WHATSAPP_API_TIMEOUT', 30));
    }

    public function getBroadcastDelayMs(): int
    {
        return max(1000, (int) env('WHATSAPP_BROADCAST_DELAY_MS', 5000));
    }

    public function authenticate(string $msisdn, string $password): array
    {
        $url = $this->buildUrl('/auth');
        $basic = 'Basic ' . base64_encode($msisdn . ':' . $password);

        return $this->sendRequest('GET', $url, [
            'headers' => [
                'accept' => 'application/json',
                'authorization' => $basic,
            ],
        ], 'whatsapp.auth');
    }

    public function checkRegistered(string $msisdn, string $bearerToken): array
    {
        $url = $this->buildUrl('/registered?msisdn=' . urlencode($msisdn));

        return $this->sendRequest('GET', $url, [
            'headers' => [
                'accept' => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ],
        ], 'whatsapp.registered');
    }

    public function login(string $bearerToken): array
    {
        $url = $this->buildUrl('/login');

        return $this->sendRequest('POST', $url, [
            'headers' => [
                'accept' => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ],
            'multipart' => [
                ['name' => 'output', 'contents' => 'html'],
            ],
        ], 'whatsapp.login');
    }

    public function sendText(string $bearerToken, string $msisdn, string $message): array
    {
        $url = $this->buildUrl('/send/text');

        return $this->sendRequest('POST', $url, [
            'headers' => [
                'accept' => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ],
            'multipart' => [
                ['name' => 'msisdn', 'contents' => $msisdn],
                ['name' => 'message', 'contents' => $message],
            ],
        ], 'whatsapp.send_text');
    }

    public function logout(string $bearerToken): array
    {
        $url = $this->buildUrl('/logout');

        return $this->sendRequest('POST', $url, [
            'headers' => [
                'accept' => 'application/json',
                'Authorization' => 'Bearer ' . $bearerToken,
            ],
        ], 'whatsapp.logout');
    }

    public function sendBroadcast(string $bearerToken, array $msisdns, string $message): array
    {
        $results = [];
        $delayMs = $this->getBroadcastDelayMs();

        foreach ($msisdns as $index => $msisdn) {
            $results[] = [
                'msisdn' => $msisdn,
                'result' => $this->sendText($bearerToken, $msisdn, $message),
            ];

            if ($index < count($msisdns) - 1) {
                usleep($delayMs * 1000);
            }
        }

        return $results;
    }

    private function buildUrl(string $path): string
    {
        return $this->getBaseUrl() . $path;
    }

    private function sendRequest(string $method, string $url, array $options, string $logChannel): array
    {
        try {
            $request = Http::timeout($this->getTimeout());

            if (!empty($options['headers'])) {
                $request = $request->withHeaders($options['headers']);
            }

            if (!empty($options['multipart'])) {
                $request = $request->asMultipart();
                $payload = $options['multipart'];
            } else {
                $payload = [];
            }

            $response = match (strtoupper($method)) {
                'GET' => $request->get($url),
                'POST' => $request->post($url, $payload),
                default => throw new \InvalidArgumentException('Unsupported method: ' . $method),
            };

            $body = $response->body();
            $contentType = strtolower((string) $response->header('Content-Type'));
            $isHtml = str_contains($contentType, 'text/html') || str_starts_with(ltrim($body), '<html');
            $json = !$isHtml ? $response->json() : null;

            Log::info($logChannel . '.response', [
                'url' => $url,
                'status' => $response->status(),
                'content_type' => $contentType,
                'json' => is_array($json) ? $json : null,
                'html_preview' => $isHtml ? substr($body, 0, 500) : null,
            ]);

            return [
                'ok' => $response->successful(),
                'status_code' => $response->status(),
                'is_html' => $isHtml,
                'json' => is_array($json) ? $json : null,
                'html' => $isHtml ? $body : null,
                'message' => is_array($json) ? ($json['message'] ?? null) : null,
            ];
        } catch (\Throwable $e) {
            Log::error($logChannel . '.error', [
                'url' => $url,
                'message' => $e->getMessage(),
            ]);

            return [
                'ok' => false,
                'status_code' => 500,
                'is_html' => false,
                'json' => null,
                'html' => null,
                'message' => $e->getMessage(),
            ];
        }
    }
}
