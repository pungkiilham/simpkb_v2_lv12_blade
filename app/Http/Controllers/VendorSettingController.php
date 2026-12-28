<?php

namespace App\Http\Controllers;

use App\Models\VendorSetting;
use App\Models\VideoAntrian;
use App\Models\UpdateLog;
use App\Models\ActivityLog;
use App\Support\JamKerja;
use Illuminate\Support\Facades\Storage;
use App\Models\DataBrand;
use App\Models\DataVehicleType;
use App\Models\DataVarianType;
use App\Models\VarianData;
use App\Models\DataFuel;
use App\Models\DataKelasJalan;
use App\Models\DataArea;
use App\Models\DataUser;
use App\Models\DataSubVehicle;
use App\Models\DataIssuance;
use App\Models\SyncLog;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class VendorSettingController extends Controller
{
    public function index(): View
    {
        $settings = VendorSetting::getSettings();
        
        // Get last sync times for all tables
        $tableNames = [
            'brand', 'type', 'variantype', 'variandata', 'color', 'fuel_type', 'kelasjalan', 'area', 'pegawai', 'subvehicletype', 'statuspenerbitan',
            'dealer', 'regional', 'doc_type', 'category', 'tech_specs'
        ];
        $lastSyncs = SyncLog::getLastSyncs($tableNames);

        // Playlist video layar antrian (26 Des 2026)
        $videos = VideoAntrian::orderBy('urutan')->orderBy('id')->get();

        // Log perubahan sistem (28 Des 2026) — kartu riwayat update SIM PKB
        // supaya bisa ditraceback dari dalam app (prod & staging)
        $updateLogs = UpdateLog::orderByDesc('tanggal')->orderByDesc('id')->get();

        return view('pages.pengaturan.vendor', compact('settings', 'lastSyncs', 'videos', 'updateLogs'));
    }

    /**
     * Export Log Perubahan Sistem (28 Des 2026) — Excel dari update_logs.
     * "Jaga-jaga kalau diminta" (laporan/audit); akses sama dgn Halaman Vendor.
     */
    public function changelogExport()
    {
        $logs = UpdateLog::orderByDesc('tanggal')->orderByDesc('id')->get();

        return Excel::download(
            new \App\Exports\UpdateLogExport($logs),
            'log-perubahan-sim-pkb-' . now()->format('Y-m-d') . '.xlsx'
        );
    }

    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'rangka_base_url' => 'nullable|url|max:255',
                'rangka_username' => 'nullable|string|max:255',
                'rangka_password' => 'nullable|string|max:255',
                'srut_base_url' => 'nullable|url|max:255',
                'srut_api_token' => 'nullable|string',
                'sync_internal_endpoint' => 'nullable|url|max:255',
                'sync_secret_key' => 'nullable|string|max:255',
            ], [
                'rangka_base_url.url' => 'Base URL API No. Rangka harus berupa URL yang valid.',
                'srut_base_url.url' => 'Base URL API No. SRUT harus berupa URL yang valid.',
                'sync_internal_endpoint.url' => 'Internal Endpoint harus berupa URL yang valid.',
            ]);

            $settings = VendorSetting::getSettings();
            
            // Only update password if provided
            if (empty($validated['rangka_password'])) {
                unset($validated['rangka_password']);
            }
            
            // Only update secret key if provided
            if (empty($validated['sync_secret_key'])) {
                unset($validated['sync_secret_key']);
            }

            $settings->update($validated);

            return response()->json([
                'success' => true,
                'message' => 'Pengaturan vendor berhasil disimpan!',
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validasi gagal!',
                'errors' => $e->errors(),
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function testConnections(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();
            $results = [
                'rangka' => ['connected' => false, 'message' => ''],
                'srut' => ['connected' => false, 'message' => ''],
            ];

            // Test API No. Rangka (simple ping/GET request)
            if ($settings->rangka_base_url) {
                try {
                    $response = Http::timeout(10)->get($settings->rangka_base_url);
                    
                    if ($response->successful() || $response->status() === 401) {
                        // 200 OK or 401 (API exists but needs auth) = connected
                        $results['rangka']['connected'] = true;
                        $results['rangka']['message'] = 'API No. Rangka dapat dijangkau';
                    } else {
                        $results['rangka']['message'] = 'API No. Rangka tidak merespons dengan benar (Status: ' . $response->status() . ')';
                    }
                } catch (\Exception $e) {
                    $results['rangka']['message'] = 'API No. Rangka tidak dapat dijangkau: ' . $e->getMessage();
                    Log::warning('Rangka API test failed', ['error' => $e->getMessage()]);
                }
            } else {
                $results['rangka']['message'] = 'Base URL API No. Rangka belum dikonfigurasi';
            }

            // Test API No. SRUT (POST request dengan token)
            if ($settings->srut_base_url && $settings->srut_api_token) {
                try {
                    $response = Http::timeout(10)
                        ->withHeaders([
                            'Content-Type' => 'application/json',
                        ])
                        ->post($settings->srut_base_url, [
                            'token' => $settings->srut_api_token,
                            'prefix' => 'kelasjalan'
                        ]);

                    if ($response->successful()) {
                        $results['srut']['connected'] = true;
                        $results['srut']['message'] = 'API No. SRUT berhasil terhubung';
                    } else {
                        $results['srut']['message'] = 'API No. SRUT tidak merespons dengan benar (Status: ' . $response->status() . ')';
                        Log::warning('SRUT API test failed', ['status' => $response->status(), 'body' => $response->body()]);
                    }
                } catch (\Exception $e) {
                    $results['srut']['message'] = 'API No. SRUT tidak dapat dijangkau: ' . $e->getMessage();
                    Log::warning('SRUT API test failed', ['error' => $e->getMessage()]);
                }
            } else {
                $results['srut']['message'] = 'Base URL atau API Token No. SRUT belum dikonfigurasi';
            }

            // Update database dengan hasil test
            $settings->update([
                'rangka_is_connected' => $results['rangka']['connected'],
                'srut_is_connected' => $results['srut']['connected'],
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Test koneksi selesai',
                'data' => $results,
            ]);

        } catch (\Exception $e) {
            Log::error('Test connections failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat test koneksi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function syncBrands(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'merk'
                ]);

            if (!$response->successful()) {
                Log::error('Brand sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Brand sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $brands = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data brands
            DB::beginTransaction();
            try {
                foreach ($brands as $brandData) {
                    if (empty($brandData['vehicle_brand_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingBrand = DataBrand::find($brandData['vehicle_brand_id']);

                    if ($existingBrand) {
                        // Update existing
                        $existingBrand->update([
                            'vehicle_brand_code' => $brandData['vehicle_brand_code'] ?? null,
                            'vehicle_brand_name' => $brandData['vehicle_brand_name'] ?? null,
                            'vehicle_brand_desc' => $brandData['vehicle_brand_desc'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataBrand::create([
                            'vehicle_brand_id' => $brandData['vehicle_brand_id'],
                            'vehicle_brand_code' => $brandData['vehicle_brand_code'] ?? null,
                            'vehicle_brand_name' => $brandData['vehicle_brand_name'] ?? null,
                            'vehicle_brand_desc' => $brandData['vehicle_brand_desc'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Brand selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'brand',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($brands)
                );

                Log::info('Brand sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($brands)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'brand',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Brand sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function getLastSyncs(): JsonResponse
    {
        try {
            $tableNames = [
                'brand', 'type', 'variantype', 'variandata', 'color', 'fuel_type', 'kelasjalan', 'area', 'pegawai', 'subvehicletype', 'statuspenerbitan',
                'dealer', 'regional', 'doc_type', 'category', 'tech_specs'
            ];
            
            $lastSyncs = SyncLog::getLastSyncs($tableNames);
            
            return response()->json([
                'success' => true,
                'data' => $lastSyncs,
            ]);
        } catch (\Exception $e) {
            Log::error('Get last syncs failed', ['error' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengambil data sync logs',
            ], 500);
        }
    }

    public function syncTypes(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'vehicletype'
                ]);

            if (!$response->successful()) {
                Log::error('Type sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Type sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $types = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data types
            DB::beginTransaction();
            try {
                foreach ($types as $typeData) {
                    if (empty($typeData['vehicle_type_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingType = DataVehicleType::find($typeData['vehicle_type_id']);

                    if ($existingType) {
                        // Update existing
                        $existingType->update([
                            'vehicle_type_code' => $typeData['vehicle_type_code'] ?? null,
                            'vehicle_type_name' => $typeData['vehicle_type_name'] ?? null,
                            'vehicle_type_desc' => $typeData['vehicle_type_desc'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataVehicleType::create([
                            'vehicle_type_id' => $typeData['vehicle_type_id'],
                            'vehicle_type_code' => $typeData['vehicle_type_code'] ?? null,
                            'vehicle_type_name' => $typeData['vehicle_type_name'] ?? null,
                            'vehicle_type_desc' => $typeData['vehicle_type_desc'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Type selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'type',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($types)
                );

                Log::info('Type sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($types)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'type',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Type sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }
    /**
     * Sync varian type data from SRUT API
     */
    public function syncVarianTypes()
    {
        // Set time limit and memory for large data sync
        set_time_limit(300); // 5 minutes
        ini_set('memory_limit', '512M');
        
        // Disable query log for better performance
        DB::connection()->disableQueryLog();
        
        try {
            $settings = VendorSetting::first();
            
            if (!$settings || !$settings->srut_base_url || !$settings->srut_api_token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan Token terlebih dahulu.'
                ], 400);
            }

            // Call SRUT API with extended timeout
            $response = Http::timeout(120)->post($settings->srut_base_url, [
                'token' => $settings->srut_api_token,
                'prefix' => 'variantype'
            ]);

            if (!$response->successful()) {
                Log::error('SRUT API Error (Varian Type)', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                SyncLog::createLog(
                    'variantype',
                    'failed',
                    'Gagal mengambil data dari API SRUT: HTTP ' . $response->status()
                );

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal mengambil data dari API SRUT'
                ], 500);
            }

            $data = $response->json();

            if (!isset($data['status']) || !$data['status']) {
                SyncLog::createLog(
                    'variantype',
                    'failed',
                    'Response API tidak valid: ' . ($data['message'] ?? 'Unknown error')
                );

                return response()->json([
                    'success' => false,
                    'message' => 'Data dari API tidak valid: ' . ($data['message'] ?? 'Unknown error')
                ], 500);
            }

            $variants = $data['data'] ?? [];
            
            if (empty($variants)) {
                SyncLog::createLog(
                    'variantype',
                    'success',
                    'Tidak ada data varian type untuk disinkronkan',
                    0, 0, 0, 0
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Tidak ada data varian type untuk disinkronkan',
                    'data' => [
                        'inserted' => 0,
                        'updated' => 0,
                        'failed' => 0,
                        'total' => 0
                    ]
                ]);
            }

            // Sync data to database
            DB::beginTransaction();
            
            $inserted = 0;
            $updated = 0;
            $failed = 0;
            $total = count($variants);

            // Get existing IDs in one query for better performance
            $existingIds = DataVarianType::pluck('vehicle_varian_type_id')->toArray();
            
            // Process in chunks to avoid memory issues
            $chunks = array_chunk($variants, 500);
            
            foreach ($chunks as $chunk) {
                foreach ($chunk as $variant) {
                    try {
                        $exists = in_array($variant['vehicle_varian_type_id'], $existingIds);
                        
                        DataVarianType::updateOrCreate(
                            ['vehicle_varian_type_id' => $variant['vehicle_varian_type_id']],
                            [
                                'vehicle_brand_id' => $variant['vehicle_brand_id'],
                                'vehicle_varian_type_code' => $variant['vehicle_varian_type_code'],
                                'vehicle_varian_type_name' => $variant['vehicle_varian_type_name'],
                                'vehicle_varian_type_desc' => $variant['vehicle_varian_type_desc'] ?? null,
                            ]
                        );

                        if ($exists) {
                            $updated++;
                        } else {
                            $inserted++;
                            // Add to existing IDs for next iterations
                            $existingIds[] = $variant['vehicle_varian_type_id'];
                        }
                    } catch (\Exception $e) {
                        $failed++;
                        Log::error('Failed to sync varian type', [
                            'variant' => $variant,
                            'error' => $e->getMessage()
                        ]);
                    }
                }
                
                // Clear memory after each chunk
                unset($chunk);
            }

            DB::commit();

            // Log the sync result
            SyncLog::createLog(
                'variantype',
                $failed > 0 ? 'failed' : 'success',
                sprintf(
                    'Sinkronisasi selesai: %d data baru, %d data diperbarui%s',
                    $inserted,
                    $updated,
                    $failed > 0 ? ", {$failed} data gagal" : ''
                ),
                $inserted,
                $updated,
                $failed,
                $total
            );

            return response()->json([
                'success' => true,
                'message' => 'Sinkronisasi varian type berhasil',
                'data' => [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed,
                    'total' => $total
                ]
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            
            Log::error('Sync Varian Types Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            SyncLog::createLog(
                'variantype',
                'failed',
                'Error: ' . $e->getMessage()
            );

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi data varian type: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Sync fuel type data from SRUT API
     */
    public function syncFuels(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "fuel"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'fuel'
                ]);

            if (!$response->successful()) {
                Log::error('Fuel sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Fuel sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $fuels = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data fuels
            DB::beginTransaction();
            try {
                foreach ($fuels as $fuelData) {
                    if (empty($fuelData['fuel_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingFuel = DataFuel::find($fuelData['fuel_id']);

                    if ($existingFuel) {
                        // Update existing
                        $existingFuel->update([
                            'fuel_name' => $fuelData['fuel_name'] ?? null,
                            'fuel_desc' => $fuelData['fuel_desc'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataFuel::create([
                            'fuel_id' => $fuelData['fuel_id'],
                            'fuel_name' => $fuelData['fuel_name'] ?? null,
                            'fuel_desc' => $fuelData['fuel_desc'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Fuel Type selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'fuel_type',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($fuels)
                );

                Log::info('Fuel sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($fuels)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'fuel_type',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Fuel sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync kelas jalan data from SRUT API
     */
    public function syncKelasJalan(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "kelasjalan"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'kelasjalan'
                ]);

            if (!$response->successful()) {
                Log::error('Kelas Jalan sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Kelas Jalan sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $kelasJalans = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data kelas jalan
            DB::beginTransaction();
            try {
                foreach ($kelasJalans as $kelasJalanData) {
                    if (empty($kelasJalanData['kelasjalan_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingKelasJalan = DataKelasJalan::find($kelasJalanData['kelasjalan_id']);

                    if ($existingKelasJalan) {
                        // Update existing
                        $existingKelasJalan->update([
                            'kelasjalan_code' => $kelasJalanData['kelasjalan_code'] ?? null,
                            'kelasjalan_name' => $kelasJalanData['kelasjalan_name'] ?? null,
                            'kelasjalan_desc' => $kelasJalanData['kelasjalan_desc'] ?? null,
                            'muatan_sumbu_terberat' => $kelasJalanData['muatan_sumbu_terberat'] ?? null,
                            'vehicle_length' => $kelasJalanData['vehicle_length'] ?? null,
                            'vehicle_height' => $kelasJalanData['vehicle_height'] ?? null,
                            'vehicle_width' => $kelasJalanData['vehicle_width'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataKelasJalan::create([
                            'kelasjalan_id' => $kelasJalanData['kelasjalan_id'],
                            'kelasjalan_code' => $kelasJalanData['kelasjalan_code'] ?? null,
                            'kelasjalan_name' => $kelasJalanData['kelasjalan_name'] ?? null,
                            'kelasjalan_desc' => $kelasJalanData['kelasjalan_desc'] ?? null,
                            'muatan_sumbu_terberat' => $kelasJalanData['muatan_sumbu_terberat'] ?? null,
                            'vehicle_length' => $kelasJalanData['vehicle_length'] ?? null,
                            'vehicle_height' => $kelasJalanData['vehicle_height'] ?? null,
                            'vehicle_width' => $kelasJalanData['vehicle_width'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Kelas Jalan selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'kelasjalan',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($kelasJalans)
                );

                Log::info('Kelas Jalan sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($kelasJalans)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'kelasjalan',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Kelas Jalan sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync area data from SRUT API
     */
    public function syncArea(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "area"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'area'
                ]);

            if (!$response->successful()) {
                Log::error('Area sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Area sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $areas = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data area
            DB::beginTransaction();
            try {
                foreach ($areas as $areaData) {
                    if (empty($areaData['area_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingArea = DataArea::find($areaData['area_id']);

                    if ($existingArea) {
                        // Update existing
                        $existingArea->update([
                            'area_code' => $areaData['area_code'] ?? null,
                            'area_name' => $areaData['area_name'] ?? null,
                            'area_address' => $areaData['area_address'] ?? null,
                            'area_email' => $areaData['area_email'] ?? null,
                            'area_pic' => $areaData['area_pic'] ?? null,
                            'area_telp' => $areaData['area_telp'] ?? null,
                            'area_active' => $areaData['area_active'] ?? true,
                            'area_logo_active' => $areaData['area_logo_active'] ?? null,
                            'logo' => $areaData['logo'] ?? null,
                            'logo_gray' => $areaData['logo_gray'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataArea::create([
                            'area_id' => $areaData['area_id'],
                            'area_code' => $areaData['area_code'] ?? null,
                            'area_name' => $areaData['area_name'] ?? null,
                            'area_address' => $areaData['area_address'] ?? null,
                            'area_email' => $areaData['area_email'] ?? null,
                            'area_pic' => $areaData['area_pic'] ?? null,
                            'area_telp' => $areaData['area_telp'] ?? null,
                            'area_active' => $areaData['area_active'] ?? true,
                            'area_logo_active' => $areaData['area_logo_active'] ?? null,
                            'logo' => $areaData['logo'] ?? null,
                            'logo_gray' => $areaData['logo_gray'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Area selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'area',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($areas)
                );

                Log::info('Area sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($areas)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'area',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Area sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync pegawai (user) data from SRUT API
     */
    public function syncPegawai(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "pegawai"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'pegawai'
                ]);

            if (!$response->successful()) {
                Log::error('Pegawai sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Pegawai sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $users = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data pegawai
            DB::beginTransaction();
            try {
                foreach ($users as $userData) {
                    if (empty($userData['user_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingUser = DataUser::find($userData['user_id']);

                    if ($existingUser) {
                        // Update existing
                        $existingUser->update([
                            'job_type_id' => $userData['job_type_id'] ?? null,
                            'job_type_code' => $userData['job_type_code'] ?? null,
                            'job_type_name' => $userData['job_type_name'] ?? null,
                            'job_id' => $userData['job_id'] ?? null,
                            'job_code' => $userData['job_code'] ?? null,
                            'job_name' => $userData['job_name'] ?? null,
                            'identity_number' => $userData['identity_number'] ?? null,
                            'full_name' => $userData['full_name'] ?? null,
                            'pangkat' => $userData['pangkat'] ?? null,
                            'email' => $userData['email'] ?? null,
                            'phone_number' => $userData['phone_number'] ?? null,
                            'address' => $userData['address'] ?? null,
                            'sign_active' => $userData['sign_active'] ?? null,
                            'sign1' => $userData['sign1'] ?? null,
                            'sign2' => $userData['sign2'] ?? null,
                            'sign3' => $userData['sign3'] ?? null,
                            'job_active' => $userData['job_active'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataUser::create([
                            'user_id' => $userData['user_id'],
                            'job_type_id' => $userData['job_type_id'] ?? null,
                            'job_type_code' => $userData['job_type_code'] ?? null,
                            'job_type_name' => $userData['job_type_name'] ?? null,
                            'job_id' => $userData['job_id'] ?? null,
                            'job_code' => $userData['job_code'] ?? null,
                            'job_name' => $userData['job_name'] ?? null,
                            'identity_number' => $userData['identity_number'] ?? null,
                            'full_name' => $userData['full_name'] ?? null,
                            'pangkat' => $userData['pangkat'] ?? null,
                            'email' => $userData['email'] ?? null,
                            'phone_number' => $userData['phone_number'] ?? null,
                            'address' => $userData['address'] ?? null,
                            'sign_active' => $userData['sign_active'] ?? null,
                            'sign1' => $userData['sign1'] ?? null,
                            'sign2' => $userData['sign2'] ?? null,
                            'sign3' => $userData['sign3'] ?? null,
                            'job_active' => $userData['job_active'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Pegawai selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'pegawai',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($users)
                );

                Log::info('Pegawai sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($users)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'pegawai',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Pegawai sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync sub vehicle type data from SRUT API
     */
    public function syncSubVehicleType(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "subvehicletype"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'subvehicletype'
                ]);

            if (!$response->successful()) {
                Log::error('Sub Vehicle Type sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Sub Vehicle Type sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $subVehicleTypes = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data sub vehicle type
            DB::beginTransaction();
            try {
                foreach ($subVehicleTypes as $subVehicleData) {
                    if (empty($subVehicleData['vehicle_sub_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingSubVehicle = DataSubVehicle::find($subVehicleData['vehicle_sub_id']);

                    if ($existingSubVehicle) {
                        // Update existing
                        $existingSubVehicle->update([
                            'vehicle_type_id' => $subVehicleData['vehicle_type_id'] ?? null,
                            'vehicle_sub_code' => $subVehicleData['vehicle_sub_code'] ?? null,
                            'vehicle_sub_name' => $subVehicleData['vehicle_sub_name'] ?? null,
                            'vehicle_sub_desc' => $subVehicleData['vehicle_sub_desc'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataSubVehicle::create([
                            'vehicle_sub_id' => $subVehicleData['vehicle_sub_id'],
                            'vehicle_type_id' => $subVehicleData['vehicle_type_id'] ?? null,
                            'vehicle_sub_code' => $subVehicleData['vehicle_sub_code'] ?? null,
                            'vehicle_sub_name' => $subVehicleData['vehicle_sub_name'] ?? null,
                            'vehicle_sub_desc' => $subVehicleData['vehicle_sub_desc'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Sub Jenis Kendaraan selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'subvehicletype',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($subVehicleTypes)
                );

                Log::info('Sub Vehicle Type sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($subVehicleTypes)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'subvehicletype',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Sub Vehicle Type sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync varian data from SRUT API
     */
    public function syncVarianData(): JsonResponse
    {
        // Set time limit and memory for large data sync
        set_time_limit(300); // 5 minutes
        ini_set('memory_limit', '512M');
        
        // Disable query log for better performance
        DB::connection()->disableQueryLog();
        
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "varian"
            $response = Http::timeout(120)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'varian'
                ]);

            if (!$response->successful()) {
                Log::error('Varian Data sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                SyncLog::createLog(
                    'variandata',
                    'failed',
                    'Gagal mengambil data dari API SRUT: HTTP ' . $response->status()
                );

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Varian Data sync invalid response', ['response' => $result]);

                SyncLog::createLog(
                    'variandata',
                    'failed',
                    'Response API tidak valid: ' . ($result['message'] ?? 'Unknown error')
                );

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $varianDataList = $result['data'];
            
            if (empty($varianDataList)) {
                SyncLog::createLog(
                    'variandata',
                    'success',
                    'Tidak ada data varian untuk disinkronkan',
                    0, 0, 0, 0
                );

                return response()->json([
                    'success' => true,
                    'message' => 'Tidak ada data varian untuk disinkronkan',
                    'data' => [
                        'inserted' => 0,
                        'updated' => 0,
                        'failed' => 0,
                        'total' => 0
                    ]
                ]);
            }

            $inserted = 0;
            $updated = 0;
            $failed = 0;
            $total = count($varianDataList);

            // Sync data varian
            DB::beginTransaction();
            try {
                // Get existing IDs in one query for better performance
                $existingIds = VarianData::pluck('vehicle_varian_id')->toArray();
                
                // Process in chunks to avoid memory issues
                $chunks = array_chunk($varianDataList, 500);
                
                foreach ($chunks as $chunk) {
                    foreach ($chunk as $varianData) {
                        try {
                            if (empty($varianData['vehicle_varian_id'])) {
                                $failed++;
                                continue;
                            }

                            $exists = in_array($varianData['vehicle_varian_id'], $existingIds);

                            VarianData::updateOrCreate(
                                ['vehicle_varian_id' => $varianData['vehicle_varian_id']],
                                [
                                    'vehicle_varian_type_id' => $varianData['vehicle_varian_type_id'] ?? null,
                                    'vehicle_varian_code' => $varianData['vehicle_varian_code'] ?? null,
                                    'vehicle_varian_name' => $varianData['vehicle_varian_name'] ?? null,
                                    'vehicle_varian_desc' => $varianData['vehicle_varian_desc'] ?? null,
                                ]
                            );

                            if ($exists) {
                                $updated++;
                            } else {
                                $inserted++;
                                // Add to existing IDs for next iterations
                                $existingIds[] = $varianData['vehicle_varian_id'];
                            }
                        } catch (\Exception $e) {
                            $failed++;
                            Log::error('Failed to sync varian data', [
                                'varian' => $varianData,
                                'error' => $e->getMessage()
                            ]);
                        }
                    }
                    
                    // Clear memory after each chunk
                    unset($chunk);
                }

                DB::commit();

                $message = "Sinkronisasi Varian Data selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'variandata',
                    $failed > 0 ? 'failed' : 'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    $total
                );

                Log::info('Varian Data sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => $total
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'variandata',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Varian Data sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync status penerbitan (issuance) data from SRUT API
     */
    public function syncStatusPenerbitan(): JsonResponse
    {
        try {
            $settings = VendorSetting::getSettings();

            // Validasi konfigurasi
            if (empty($settings->srut_base_url) || empty($settings->srut_api_token)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Konfigurasi API SRUT belum lengkap. Silakan lengkapi Base URL dan API Token terlebih dahulu.',
                ], 422);
            }

            // Request ke API dengan prefix "statuspenerbitan"
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->post($settings->srut_base_url, [
                    'token' => $settings->srut_api_token,
                    'prefix' => 'statuspenerbitan'
                ]);

            if (!$response->successful()) {
                Log::error('Status Penerbitan sync API failed', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Gagal menghubungi API SRUT (Status: ' . $response->status() . ')',
                ], 500);
            }

            $result = $response->json();

            // Validasi response
            if (empty($result['status']) || empty($result['data'])) {
                Log::error('Status Penerbitan sync invalid response', ['response' => $result]);

                return response()->json([
                    'success' => false,
                    'message' => 'Response dari API tidak valid',
                ], 500);
            }

            $issuances = $result['data'];
            $inserted = 0;
            $updated = 0;
            $failed = 0;

            // Sync data status penerbitan
            DB::beginTransaction();
            try {
                foreach ($issuances as $issuanceData) {
                    if (empty($issuanceData['issuance_id'])) {
                        $failed++;
                        continue;
                    }

                    $existingIssuance = DataIssuance::find($issuanceData['issuance_id']);

                    if ($existingIssuance) {
                        // Update existing
                        $existingIssuance->update([
                            'issuance_code' => $issuanceData['issuance_code'] ?? null,
                            'issuance_name' => $issuanceData['issuance_name'] ?? null,
                            'issuance_desc' => $issuanceData['issuance_desc'] ?? null,
                        ]);
                        $updated++;
                    } else {
                        // Insert new
                        DataIssuance::create([
                            'issuance_id' => $issuanceData['issuance_id'],
                            'issuance_code' => $issuanceData['issuance_code'] ?? null,
                            'issuance_name' => $issuanceData['issuance_name'] ?? null,
                            'issuance_desc' => $issuanceData['issuance_desc'] ?? null,
                        ]);
                        $inserted++;
                    }
                }

                DB::commit();

                $message = "Sinkronisasi Status Penerbitan selesai! ";
                $message .= "Berhasil insert: {$inserted}, ";
                $message .= "update: {$updated}";
                if ($failed > 0) {
                    $message .= ", gagal: {$failed}";
                }

                // Log sync activity
                SyncLog::createLog(
                    'statuspenerbitan',
                    'success',
                    $message,
                    $inserted,
                    $updated,
                    $failed,
                    count($issuances)
                );

                Log::info('Status Penerbitan sync completed', [
                    'inserted' => $inserted,
                    'updated' => $updated,
                    'failed' => $failed
                ]);

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'inserted' => $inserted,
                        'updated' => $updated,
                        'failed' => $failed,
                        'total' => count($issuances)
                    ]
                ]);

            } catch (\Exception $e) {
                DB::rollBack();
                throw $e;
            }

        } catch (\Exception $e) {
            // Log failed sync
            SyncLog::createLog(
                'statuspenerbitan',
                'failed',
                'Terjadi kesalahan: ' . $e->getMessage(),
                0,
                0,
                0,
                0
            );

            Log::error('Status Penerbitan sync failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat sinkronisasi: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Sync all functional tables
     */
    public function syncAllTables(Request $request): JsonResponse
    {
        try {
            // Daftar table yang akan di-sync (sesuai dengan yang functional=true)
            $syncMethods = [
                'brand' => 'syncBrands',
                'type' => 'syncTypes',
                'variantype' => 'syncVarianTypes',
                'variandata' => 'syncVarianData',
                'fuel_type' => 'syncFuels',
                'kelasjalan' => 'syncKelasJalan',
                'area' => 'syncArea',
                'pegawai' => 'syncPegawai',
                'subvehicletype' => 'syncSubVehicleType',
                'statuspenerbitan' => 'syncStatusPenerbitan',
            ];

            $tableToSync = $request->input('table');

            // Jika request untuk sync specific table
            if ($tableToSync && isset($syncMethods[$tableToSync])) {
                $method = $syncMethods[$tableToSync];
                $response = $this->$method();
                
                // Update last_global_sync_at setelah sync selesai
                // Hanya update jika ini adalah table terakhir yang di-sync
                $this->updateLastGlobalSync();
                
                return $response;
            }

            // Jika tidak ada table spesifik, return error
            return response()->json([
                'success' => false,
                'message' => 'Table tidak valid atau tidak ditemukan',
            ], 400);

        } catch (\Exception $e) {
            Log::error('Sync all tables failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Update last global sync timestamp
     */
    private function updateLastGlobalSync(): void
    {
        try {
            $settings = VendorSetting::first();
            if ($settings) {
                $settings->last_global_sync_at = now();
                $settings->save();
            }
        } catch (\Exception $e) {
            Log::error('Failed to update last global sync', [
                'error' => $e->getMessage()
            ]);
        }
    }

    // ===== Jam Kerja & Auto-logout (26 Des 2026 — dari .env pindah ke DB/UI) =====

    public function jamKerjaSave(Request $request): JsonResponse
    {
        $data = $request->validate([
            'jam_kerja_aktif' => ['nullable', 'boolean'],
            'hari_kerja' => ['nullable', 'array'],
            'hari_kerja.*' => ['integer', 'between:0,6'],
            'jam_kerja_mulai' => ['required', 'date_format:H:i'],
            'jam_kerja_selesai' => ['required', 'date_format:H:i'],
            'masa_sesi' => ['required', 'integer', 'between:5,720'],
        ]);

        $settings = VendorSetting::getSettings();
        $settings->jam_kerja_aktif = $request->boolean('jam_kerja_aktif');

        $hari = $data['hari_kerja'] ?? null;
        $settings->hari_kerja = (is_array($hari) && count($hari))
            ? array_values(array_unique(array_map('intval', $hari)))
            : null; // null = semua hari

        $settings->jam_kerja_mulai = $data['jam_kerja_mulai'];
        $settings->jam_kerja_selesai = $data['jam_kerja_selesai'];
        $settings->masa_sesi = (int) $data['masa_sesi'];
        $settings->save();

        JamKerja::flushCache();

        $hariTxt = $settings->hari_kerja
            ? implode(', ', array_map([JamKerja::class, 'namaHari'], $settings->hari_kerja))
            : 'Setiap hari';
        ActivityLog::catat(
            'Ubah Pengaturan Jam Kerja',
            sprintf(
                'Pengaturan jam kerja diubah — Aktif: %s; Hari: %s; Jam kerja: %s–%s WIB; Masa sesi luar jam: %d menit.',
                $settings->jam_kerja_aktif ? 'Ya' : 'Tidak',
                $hariTxt,
                $settings->jam_kerja_mulai,
                $settings->jam_kerja_selesai,
                $settings->masa_sesi
            )
        );

        return response()->json([
            'error' => false,
            'message' => 'Pengaturan jam kerja disimpan.',
        ]);
    }

    // ===== Video Layar Antrian (/antrian) — 26 Des 2026 =====

    public function videoStore(Request $request): JsonResponse
    {
        $data = $request->validate([
            'tipe' => ['required', 'in:link,upload'],
            'url' => ['required_if:tipe,link', 'nullable', 'url', 'max:500'],
            'judul' => ['nullable', 'string', 'max:100'],
            'video' => ['required_if:tipe,upload', 'nullable', 'file', 'mimes:mp4,webm,ogv,mov', 'max:63000'],
        ]);

        $urutan = (int) VideoAntrian::max('urutan') + 1;

        if ($data['tipe'] === 'upload') {
            $video = VideoAntrian::create([
                'tipe' => 'upload',
                'file_path' => $request->file('video')->store('videos_antrian', 'public'),
                'judul' => $data['judul'] ?? null,
                'aktif' => true,
                'urutan' => $urutan,
            ]);
        } else {
            $video = VideoAntrian::create([
                'tipe' => 'link',
                'url' => $data['url'],
                'judul' => $data['judul'] ?? null,
                'aktif' => true,
                'urutan' => $urutan,
            ]);
        }

        ActivityLog::catat(
            'Tambah Video Antrian',
            'Video antrian ditambahkan (' . $video->tipe . '): '
                . ($video->judul ?: ($video->url ?: $video->file_path)) . '.'
        );

        return response()->json(['error' => false, 'message' => 'Video ditambahkan.'], 201);
    }

    public function videoToggle($id): JsonResponse
    {
        $video = VideoAntrian::findOrFail($id);
        $video->aktif = !$video->aktif;
        $video->save();

        return response()->json([
            'error' => false,
            'aktif' => $video->aktif,
            'message' => $video->aktif ? 'Video diaktifkan.' : 'Video dinonaktifkan.',
        ]);
    }

    public function videoDestroy($id): JsonResponse
    {
        $video = VideoAntrian::findOrFail($id);
        if ($video->tipe === 'upload' && $video->file_path) {
            Storage::disk('public')->delete($video->file_path);
        }
        $judul = $video->judul ?: ($video->url ?: $video->file_path);
        $video->delete();

        ActivityLog::catat('Hapus Video Antrian', 'Video antrian dihapus: ' . $judul . '.');

        return response()->json(['error' => false, 'message' => 'Video dihapus.']);
    }
}
