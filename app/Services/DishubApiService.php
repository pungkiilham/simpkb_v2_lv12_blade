<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Exception;

class DishubApiService
{
    protected $baseUrl;
    protected $email;
    protected $password;
    protected $timeout;
    protected $mode;
    protected $environment;

    public function __construct()
    {
        $this->mode = config('services.dishub.mode', 'mock');
        $this->environment = config('services.dishub.environment', 'dev');
        
        // Set base URL based on environment
        if ($this->environment === 'production') {
            $this->baseUrl = config('services.dishub.url');
        } else {
            $this->baseUrl = config('services.dishub.url_dev');
        }
        
        $this->email = config('services.dishub.email');
        $this->password = config('services.dishub.password');
        $this->timeout = config('services.dishub.timeout', 30);
    }

    /**
     * Get authentication token from Dishub API
     * Token akan di-cache selama masa berlakunya
     * 
     * @return array ['success' => bool, 'token' => string|null, 'message' => string]
     */
    public function getToken()
    {
        try {
            // Check if token exists in cache
            $cachedToken = Cache::get('dishub_api_token');
            if ($cachedToken) {
                return [
                    'success' => true,
                    'token' => $cachedToken,
                    'message' => 'Token retrieved from cache'
                ];
            }

            // Mode mock - return dummy token
            if ($this->mode === 'mock') {
                $mockToken = 'mock_token_' . time();
                // Cache for 1 hour
                Cache::put('dishub_api_token', $mockToken, now()->addHours(1));
                
                return [
                    'success' => true,
                    'token' => $mockToken,
                    'message' => 'Mock token generated successfully'
                ];
            }

            // Check credentials
            if (empty($this->email) || empty($this->password)) {
                throw new Exception('API credentials not configured. Please check DISHUB_API_EMAIL and DISHUB_API_PASSWORD in .env file.');
            }

            // Make API call to get token
            $response = Http::timeout($this->timeout)
                ->post($this->baseUrl . '/auth-service/auth/open/token', [
                    'email' => $this->email,
                    'password' => $this->password,
                ]);

            if (!$response->successful()) {
                throw new Exception('Failed to get token: ' . $response->body());
            }

            $data = $response->json();

            if (!isset($data['data']['token'])) {
                throw new Exception('Token not found in response');
            }

            $token = $data['data']['token'];
            $expired = $data['data']['expired'] ?? 3600; // default 1 hour

            // Cache token until expired (minus 5 minutes for safety)
            $cacheMinutes = max(1, intval($expired / 60) - 5);
            Cache::put('dishub_api_token', $token, now()->addMinutes($cacheMinutes));

            Log::info('Dishub API token retrieved successfully');

            return [
                'success' => true,
                'token' => $token,
                'message' => 'Token retrieved successfully'
            ];
        } catch (Exception $e) {
            Log::error('Dishub API getToken error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'token' => null,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Find vehicle data by SRUT number or chassis number
     * 
     * @param string $searchValue SRUT number or chassis number
     * @return array ['success' => bool, 'data' => array|null, 'message' => string]
     */
    public function findSrut($searchValue)
    {
        try {
            // Mode mock - return dummy data
            if ($this->mode === 'mock') {
                return $this->getMockSrutData($searchValue);
            }

            // Get token first
            $tokenResult = $this->getToken();
            if (!$tokenResult['success']) {
                throw new Exception('Failed to get authentication token: ' . $tokenResult['message']);
            }

            $token = $tokenResult['token'];

            // Make API call to find SRUT
            $response = Http::timeout($this->timeout)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                ])
                ->get($this->baseUrl . '/data-integration-service/vta/srut/find', [
                    'search' => $searchValue,
                ]);

            if (!$response->successful()) {
                $statusCode = $response->status();
                
                if ($statusCode === 401) {
                    // Token expired, clear cache and retry once
                    Cache::forget('dishub_api_token');
                    throw new Exception('Authentication token expired. Please try again.');
                } elseif ($statusCode === 404) {
                    return [
                        'success' => false,
                        'data' => null,
                        'message' => 'Data kendaraan tidak ditemukan di server Kementrian'
                    ];
                } elseif ($statusCode === 408 || $statusCode === 504) {
                    throw new Exception('Request timeout. Server Kementrian tidak merespon dalam waktu yang ditentukan.');
                } else {
                    throw new Exception('API Error (HTTP ' . $statusCode . '): ' . $response->body());
                }
            }

            $data = $response->json();

            if (!isset($data['data'])) {
                return [
                    'success' => false,
                    'data' => null,
                    'message' => 'Data kendaraan tidak ditemukan di server Kementrian'
                ];
            }

            Log::info('Dishub API SRUT found for: ' . $searchValue);

            return [
                'success' => true,
                'data' => $data['data'],
                'message' => 'Data kendaraan berhasil diverifikasi dari server Kementrian'
            ];
        } catch (Exception $e) {
            Log::error('Dishub API findSrut error: ' . $e->getMessage());
            
            return [
                'success' => false,
                'data' => null,
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Generate mock SRUT data for testing
     * 
     * @param string $searchValue
     * @return array
     */
    protected function getMockSrutData($searchValue)
    {
        // Simulate network delay
        usleep(500000); // 0.5 second delay

        return [
            'success' => true,
            'data' => [
                'objectid' => rand(1000, 9999),
                'nomor_chasis' => $searchValue,
                'nomor_mesin' => 'MKE' . rand(100000, 999999),
                'tahun_pembuatan' => date('Y', strtotime('-' . rand(1, 10) . ' years')),
                'sut_no' => 'SUT' . rand(100000, 999999),
                'srut_no' => 'SRUT' . rand(100000, 999999),
                'srut_tanggal' => date('Y-m-d'),
                'sut_tanggal' => date('Y-m-d', strtotime('-30 days')),
                'merk' => 'MOCK BRAND',
                'jenis_kendaraan' => 'Mobil Penumpang',
                'peruntukan' => 'Umum',
                'jbb' => rand(1000, 5000),
                'jbkb' => rand(1000, 5000),
                'daya_motor' => rand(80, 200),
                'isi_silinder' => rand(1200, 3000),
                'bahan_bakar_id' => 2,
                'jenis_bahan_bakar' => 'Bensin',
            ],
            'message' => 'Mock data - Data kendaraan berhasil diverifikasi (MODE TESTING)'
        ];
    }

    /**
     * Verify vehicle by chassis number
     * High-level method that combines the workflow
     * 
     * @param string $nomorRangka
     * @return array ['success' => bool, 'data' => array|null, 'message' => string, 'verified' => bool]
     */
    public function verifyVehicle($nomorRangka)
    {
        if (empty($nomorRangka)) {
            return [
                'success' => false,
                'data' => null,
                'message' => 'Nomor rangka tidak boleh kosong',
                'verified' => false
            ];
        }

        // Mode check message
        $modeMessage = $this->mode === 'mock' 
            ? ' (MODE TESTING - Gunakan data real dengan mengatur DISHUB_API_MODE=live di .env)' 
            : '';

        try {
            $result = $this->findSrut($nomorRangka);
            
            if ($result['success']) {
                return [
                    'success' => true,
                    'data' => $result['data'],
                    'message' => $result['message'] . $modeMessage,
                    'verified' => true
                ];
            } else {
                return [
                    'success' => false,
                    'data' => null,
                    'message' => $result['message'] . $modeMessage,
                    'verified' => false
                ];
            }
        } catch (Exception $e) {
            return [
                'success' => false,
                'data' => null,
                'message' => 'Error saat verifikasi: ' . $e->getMessage(),
                'verified' => false
            ];
        }
    }
}
