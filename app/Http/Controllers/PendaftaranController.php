<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran; // Assuming you have a Pendaftaran model
use App\Models\Kendaraan; // Assuming you have a Kendaraan model
use App\Models\Pemilik;   // Assuming you have a Pemilik model
use App\Models\JenisPengujian;
use App\Models\JenisKendaraan;
use App\Models\Pengujian;
use App\Models\Constant;
use App\Models\Queue; // Add Queue model for queue number generation
use App\Models\DataArea;
use App\Models\DataIssuance;
use App\Services\DishubApiService;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Exception;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    /**
     * Export all pendaftaran data to CSV
     */
    public function exportAllCsv()
    {
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="pendaftaran_' . date('Y-m-d_His') . '.csv"',
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');

            // Add BOM for Excel UTF-8 compatibility
            fprintf($file, chr(0xEF) . chr(0xBB) . chr(0xBF));

            // CSV Headers
            fputcsv($file, [
                'No',
                'Tanggal Pendaftaran',
                'Nama Pemilik',
                'No. KTP',
                'Alamat',
                'No. WhatsApp',
                'No. Polisi',
                'No. Uji',
                'Jenis Kendaraan',
                'Jenis Layanan',
                'Tanggal Uji',
                'Tanggal Habis Uji',
                'Ganti Kartu',
                'Dikuasakan',
                'Status',
                'Keterangan'
            ]);

            // Query with eager loading to avoid N+1 problem
            Pendaftaran::with(['kendaraan', 'jenisKendaraan', 'jenisPengujian'])
                ->orderBy('created_at', 'desc')
                ->chunk(100, function ($pendaftarans) use ($file) {
                    foreach ($pendaftarans as $index => $pendaftaran) {
                        fputcsv($file, [
                            $index + 1,
                            $pendaftaran->created_at ? $pendaftaran->created_at->format('d/m/Y') : '-',
                            $pendaftaran->kendaraan->nama_pemilik ?? '-',
                            $pendaftaran->kendaraan->nomor_identitas ?? '-',
                            $pendaftaran->kendaraan->alamat_pemilik ?? '-',
                            $pendaftaran->kendaraan->nomor_wa ?? '-',
                            $pendaftaran->kendaraan->nomor_kendaraan ?? '-',
                            $pendaftaran->kendaraan->nomor_uji ?? '-',
                            $pendaftaran->jenisKendaraan->name ?? '-',
                            $pendaftaran->jenisPengujian->name ?? '-',
                            $pendaftaran->tanggal_uji ? \Carbon\Carbon::parse($pendaftaran->tanggal_uji)->format('d/m/Y') : '-',
                            $pendaftaran->tanggal_mati_uji ? \Carbon\Carbon::parse($pendaftaran->tanggal_mati_uji)->format('d/m/Y') : '-',
                            $pendaftaran->ganti_kartu ? 'Ya' : 'Tidak',
                            $pendaftaran->dikuasakan ? 'Ya' : 'Tidak',
                            $pendaftaran->status_pendaftaran ? 'Diterima' : 'Ditolak',
                            $pendaftaran->keterangan_ditolak ?? '-'
                        ]);
                    }
                });

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
    /**
     * Display a listing of the resource.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        // Per-page (dapat di-override lewat query string ?per_page=25)
        $perPage = (int) $request->input('per_page', 10);

        // Eager-load kendaraan + pemilik, serta jenisKendaraan dan jenisPengujian
        // Order by latest pendaftaran first
        // Note: Kendaraan model doesn't define a 'pemilik' relation; many fields are stored on the
        // kendaraan record itself (e.g., nama_pemilik). Eager-load only existing relations.
        $query = Pendaftaran::with(['kendaraan', 'jenisKendaraan', 'jenisPengujian', 'queue'])->orderBy('created_at', 'desc');

        // Apply filters from query string
        $layanan = $request->query('layanan', 'all');
        $status = $request->query('status', 'all');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');
        $search = $request->query('search');

        // Default tanggal pendaftaran ke hari ini apabila tidak ada filter tanggal diberikan
        // (user requested default to today)
        if (empty($dateFrom) && empty($dateTo)) {
            $today = \Carbon\Carbon::now()->format('Y-m-d');
            $dateFrom = $today;
            $dateTo = $today;
        }

        if ($layanan && $layanan !== 'all') {
            $query->where('jenis_pengujian_id', $layanan);
        }

        if ($status !== null && $status !== '' && $status !== 'all') {
            // Ensure numeric
            if (is_numeric($status)) {
                $query->where('status_pendaftaran', (int) $status);
            }
        }

        // Date range filtering on created_at
        try {
            if (!empty($dateFrom)) {
                $dFrom = \Carbon\Carbon::parse($dateFrom)->startOfDay();
                $query->where('created_at', '>=', $dFrom);
            }

            if (!empty($dateTo)) {
                $dTo = \Carbon\Carbon::parse($dateTo)->endOfDay();
                $query->where('created_at', '<=', $dTo);
            }
        } catch (\Exception $e) {
            // if parsing fails, ignore date filter
        }

        // Jika ingin menambahkan filter/ pencarian, bisa diterapkan di sini (ex: by status, layanan, dll.)

        // Filter pencarian nopol / nomor uji
        if (!empty($search)) {
            $query->whereHas('kendaraan', function ($q) use ($search) {
                $q->where('nomor_kendaraan', 'like', '%' . $search . '%')
                  ->orWhere('nomor_uji', 'like', '%' . $search . '%');
            });
        }

        $pendaftarans = $query->paginate($perPage)->withQueryString();

        // Ambil daftar jenis layanan dari table jenis_pengujians
        $jenisPengujians = JenisPengujian::orderBy('name')->get();

        // Kirim collection paginated dan daftar layanan ke view sehingga relasi tersedia di Blade
        return view('pages.jenisLayanan.pendaftaran.listPendaftaran', compact('pendaftarans', 'jenisPengujians'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function create()
    {
        // This method should return the view for adding a new registration form.
        $jenisKendaraans = JenisKendaraan::orderBy('name')->get();
        $jenisPengujians = JenisPengujian::orderBy('name')->get();
        $areas = DataArea::where('area_active', true)->orderBy('area_code')->get();
        $dataIssuances = DataIssuance::orderBy('issuance_name')->get();
        $duplicateRule = $this->getDuplicateRegistrationRule();

        return view('pages.jenisLayanan.pendaftaran.pendaftaran', compact(
            'jenisKendaraans',
            'jenisPengujians',
            'areas',
            'dataIssuances',
            'duplicateRule'
        ));
    }

    public function store(Request $request)
    {
        // 1. Validate incoming data (we validate form fields; mapping to DB columns happens below)
        $validated = $request->validate([
            'kendaraan_id' => 'nullable|string|exists:kendaraans,id',
            'nama_pemilik' => 'required|string|max:255',
            'nomor_ktp' => 'nullable|string|max:255',
            'alamat_pemilik' => 'nullable|string',
            'nomor_whatsapp' => 'nullable|string|max:255',
            'nomor_polisi' => 'nullable|string|max:255',
            'nomor_mesin' => 'nullable|string|max:255',
            'jenis_kendaraan' => 'nullable|string',
            'tanggal_mati_uji' => 'nullable|date',
            'jenis_layanan' => 'required|exists:jenis_pengujians,id',
            'tanggal_pengujian' => 'nullable|date',
            'ganti_kartu' => 'nullable|string',
            'dikuasakan' => 'nullable|string',
            'status_pendaftaran' => 'nullable|string',
            'keterangan_ditolak' => 'nullable|string',
            'nosuratkehilangan' => 'nullable|string|max:100',
            'area_id' => 'nullable|integer|exists:DataArea,area_id',
        ]);

        // Pre-check: if status is 'rejected' (0) but no rejection reason provided, return JSON error
        if ($request->status_pendaftaran == 0 && !isset($request->keterangan_ditolak)) {
            return response()->json([
                'error' => true,
                'message' => 'Keterangan ditolak harus diisi',
            ]);
        }

        try {
            $duplicateWarning = null;
            DB::transaction(function () use ($validated, $request, &$duplicateWarning) {
                // 2. Find or create Kendaraan record to link to Pendaftaran.
                // Prefer matching by nomor_uji, then nomor_kendaraan (nomor_polisi), then nomor_mesin.
                $kendaraan = null;
                if (!empty($validated['kendaraan_id'])) {
                    $kendaraan = Kendaraan::find($validated['kendaraan_id']);
                }
                if (!empty($validated['nomor_polisi'])) {
                    $kendaraan = $kendaraan ?: Kendaraan::where('nomor_kendaraan', $validated['nomor_polisi'])->first();
                }
                if (!$kendaraan && !empty($validated['nomor_mesin'])) {
                    $kendaraan = Kendaraan::where('nomor_mesin', $validated['nomor_mesin'])->first();
                }

                if (!$kendaraan) {
                    // Create a minimal kendaraan record. Use a UUID for id.
                    $kendaraan = new Kendaraan();
                    $kendaraan->id = (string) Str::uuid();
                    $kendaraan->nomor_kendaraan = $validated['nomor_polisi'] ?? null;
                    $kendaraan->nomor_mesin = $validated['nomor_mesin'] ?? null;
                    $kendaraan->nama_pemilik = $validated['nama_pemilik'] ?? null;
                    $kendaraan->nomor_wa = $validated['nomor_whatsapp'] ?? null;
                    $kendaraan->alamat_pemilik = $validated['alamat_pemilik'] ?? null;
                    // Keep other kendaraan columns null/default. Save the kendaraan.
                    $kendaraan->save();
                } else {
                    // Optionally update some kendaraan fields if missing
                    $updated = false;
                    if (empty($kendaraan->nama_pemilik) && !empty($validated['nama_pemilik'])) {
                        $kendaraan->nama_pemilik = $validated['nama_pemilik'];
                        $updated = true;
                    }
                    if (empty($kendaraan->nomor_wa) && !empty($validated['nomor_whatsapp'])) {
                        $kendaraan->nomor_wa = $validated['nomor_whatsapp'];
                        $updated = true;
                    }
                    if ($updated)
                        $kendaraan->save();
                }

                // 3. Map form inputs to pendaftarans DB columns (those present in migration)
                $pendaftaranData = [
                    'kendaraan_id' => $kendaraan->id,
                    'tanggal_uji' => $validated['tanggal_pengujian'] ?? null,
                    'tanggal_mati_uji' => $validated['tanggal_mati_uji'] ?? null,
                    // jenis_pengujian_id: try numeric first, otherwise attempt to find by name
                    'jenis_pengujian_id' => null,
                    'jenis_kendaraan_id' => null,
                    'ganti_kartu' => null,
                    'dikuasakan' => null,
                    'status_pendaftaran' => null,
                    'keterangan_ditolak' => $validated['keterangan_ditolak'] ?? null,
                    'nosuratkehilangan' => $validated['nosuratkehilangan'] ?? null,
                    'area_id' => $request->area_id ?? null,
                    'active' => 1,
                ];

                // Resolve jenis_pengujian_id from submitted jenis_layanan (if numeric or name)
                if (!empty($validated['jenis_layanan'])) {
                    if (is_numeric($validated['jenis_layanan'])) {
                        $pendaftaranData['jenis_pengujian_id'] = (int) $validated['jenis_layanan'];
                    } else {
                        $jp = JenisPengujian::where('name', $validated['jenis_layanan'])->first();
                        if ($jp)
                            $pendaftaranData['jenis_pengujian_id'] = $jp->id;
                    }
                }

                // If we still don't have a jenis_pengujian_id, throw so transaction rolls back
                if (empty($pendaftaranData['jenis_pengujian_id'])) {
                    throw new \Exception('Jenis pengujian harus dipilih atau tidak valid.');
                }

                $jenisPengujianId = (int) $pendaftaranData['jenis_pengujian_id'];

                // Cegah duplikasi jenis pengujian yang sama sesuai rule env
                $duplicateCheck = $this->evaluateDuplicateRegistrationRule(
                    $kendaraan->id,
                    $jenisPengujianId
                );
                if ($duplicateCheck['blocked']) {
                    $jenisName = optional($duplicateCheck['latest_registration']->jenisPengujian)->name ?: 'layanan ini';
                    $monthsText = $duplicateCheck['window_months'] > 0
                        ? ' dalam ' . $duplicateCheck['window_months'] . ' bulan terakhir'
                        : '';

                    // Hanya peringatan, tidak memblokir pendaftaran.
                    $duplicateWarning = 'Kendaraan ini sudah terdaftar dan lulus dengan jenis pengujian yang sama (' . $jenisName . ')' . $monthsText . '. Pendaftaran tetap dilanjutkan.';
                }

                // Try to map jenis_kendaraan to jenis_kendaraan_id if the kendaraan model has jenis_kendaraan_id
                if (!empty($validated['jenis_kendaraan'])) {
                    if (is_numeric($validated['jenis_kendaraan'])) {
                        $pendaftaranData['jenis_kendaraan_id'] = (int) $validated['jenis_kendaraan'];
                    } else {
                        // If your app has JenisKendaraan model, we could attempt lookup. Keep null for now.
                        $pendaftaranData['jenis_kendaraan_id'] = $kendaraan->jenis_kendaraan_id ?? null;
                    }
                }

                // Convert yes/no or 'ya'/'tidak' strings to tinyint 1/0 for ganti_kartu and dikuasakan
                $yesValues = ['ya', 'yes', '1', 'true', 'on'];
                if (isset($validated['ganti_kartu'])) {
                    $val = strtolower(trim($validated['ganti_kartu']));
                    $pendaftaranData['ganti_kartu'] = in_array($val, $yesValues, true) ? 1 : 0;
                }
                if (isset($validated['dikuasakan'])) {
                    $val = strtolower(trim($validated['dikuasakan']));
                    $pendaftaranData['dikuasakan'] = in_array($val, $yesValues, true) ? 1 : 0;
                }

                // Map status_pendaftaran to tinyint if possible: accepted=1, rejected=0
                if (!empty($validated['status_pendaftaran']) || $request->status_pendaftaran === '0' || $request->status_pendaftaran === 0) {
                    $s = strtolower(trim((string) $request->status_pendaftaran));
                    if (in_array($s, ['diterima', 'accepted', '1'], true)) {
                        $pendaftaranData['status_pendaftaran'] = 1;
                    } elseif (in_array($s, ['ditolak', 'rejected', '0'], true)) {
                        $pendaftaranData['status_pendaftaran'] = 0;
                    }
                }

                // 4. Create the Pendaftaran using the model's fillable (which now matches DB columns)
                // The pendaftarans table uses a string primary 'id' without default, so set one here.
                $pendaftaran = new Pendaftaran($pendaftaranData);
                $pendaftaran->id = (string) Str::uuid();
                $pendaftaran->save();

                // 5. Generate queue number automatically
                $queueNumber = null;
                try {
                    $queueData = Queue::generateQueueNumber($pendaftaran->jenis_pengujian_id);

                    $queue = new Queue([
                        'pendaftaran_id' => $pendaftaran->id,
                        'jenis_pengujian_id' => $pendaftaran->jenis_pengujian_id,
                        'type' => $queueData['type'],
                        'queue_number' => $queueData['queue_number'],
                        'is_active' => true
                    ]);
                    $queue->save();
                    $queueNumber = $queue->queue_number;

                    \Log::info('Queue number generated successfully', [
                        'pendaftaran_id' => $pendaftaran->id,
                        'queue_number' => $queueData['queue_number']
                    ]);
                } catch (\Exception $queueException) {
                    // Log the error but don't fail the entire transaction
                    \Log::warning('Failed to generate queue number', [
                        'pendaftaran_id' => $pendaftaran->id,
                        'error' => $queueException->getMessage()
                    ]);
                }

                // If status is accepted (1), create Pengujian record
                if ($pendaftaran->status_pendaftaran == 1) {
                    // Ensure the request has kendaraan_id for the Pengujian::store helper
                    $request->merge(['kendaraan_id' => $kendaraan->id]);
                    Pengujian::store($request, $pendaftaran->id);
                }
            });
            $redirect = redirect('/pendaftaran')->with('success', 'Pendaftaran berhasil disimpan.');
            if (!empty($duplicateWarning)) {
                $redirect->with('warning', $duplicateWarning);
            }
            if (!empty($queueNumber)) {
                // untuk tombol "Cetak Nomor Antrian" di halaman list (alur:
                // daftarkan dulu → baru cetak nomor antrian)
                $jp = \App\Models\JenisPengujian::with('loket')->find($pendaftaran->jenis_pengujian_id);
                $redirect->with('queue_number', $queueNumber)
                    ->with('queue_service', $jp?->name ?? '-')
                    ->with('queue_loket', $jp?->loket?->name ?? '-');
            }
            return $redirect;
        } catch (ValidationException $e) {
            return back()->withInput()->withErrors($e->errors());
        } catch (\Exception $e) {
            \Log::error('Failed to create pendaftaran: ' . $e->getMessage(), [
                'exception' => $e,
                'request' => $request->all(),
            ]);

            $flash = ['error' => 'Terjadi kesalahan saat menyimpan data. Silakan coba lagi.'];
            if (config('app.debug')) {
                $flash['exception'] = $e->getMessage();
            }
            return back()->withInput()->with($flash);
        }
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function show(Pendaftaran $pendaftaran)
    {
        // Show details in a readonly page. Use the new view under pages.jenisLayanan.pendaftaran
        return view('pages.jenisLayanan.pendaftaran.showPendaftaran', compact('pendaftaran'));
    }

    public function searchKendaraan(Request $request)
    {
        // Set ke TRUE untuk melihat pesan error spesifik, lalu kembalikan ke FALSE setelah selesai.
        $debugMode = true;

        try {
            $searchValue = $request->query('search_value');

            // Cek jika input pencarian kosong
            if (empty($searchValue)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nilai pencarian tidak boleh kosong.'
                ], 400); // 400 Bad Request
            }

            // Cari data kendaraan berdasarkan nomor_uji atau nomor_rangka
            $kendaraan = Kendaraan::where('nomor_uji', 'like', "%{$searchValue}%")
                ->orWhere('nomor_rangka', 'like', "%{$searchValue}%")
                ->first();

            if ($kendaraan) {
                // Validasi kelengkapan data kendaraan
                $validation = $kendaraan->validateCompletenessForRegistration();

                if (!$validation['valid']) {
                    return response()->json([
                        'success' => false,
                        'incomplete' => true,
                        'message' => 'Data kendaraan belum lengkap. Harap lengkapi data master kendaraan terlebih dahulu.',
                        'missing_fields' => $validation['missing_fields'],
                        'edit_url' => route('kendaraan.edit', $kendaraan->id)
                    ], 422); // 422 Unprocessable Entity
                }

                // Buat objek data yang sesuai dengan permintaan, langsung dari objek kendaraan
                $jenisKendaraanId = $kendaraan->jenis_kendaraan_id ?? null;
                $jenisKendaraanName = null;
                if ($jenisKendaraanId) {
                    $jk = JenisKendaraan::find($jenisKendaraanId);
                    $jenisKendaraanName = $jk ? $jk->name : null;
                }

                $responseData = [
                    'id' => $kendaraan->id,
                    'nama_pemilik' => $kendaraan->nama_pemilik,
                    'no_ktp' => $kendaraan->nomor_identitas,
                    'alamat' => $kendaraan->alamat_pemilik,
                    'no_telpon' => $kendaraan->nomor_wa,
                    'no_polisi' => $kendaraan->nomor_kendaraan,
                    'no_mesin' => $kendaraan->nomor_mesin,
                    'jenis_kendaraan_id' => $jenisKendaraanId,
                    'jenis_kendaraan' => $jenisKendaraanName,
                    'tanggal_mati_uji' => $kendaraan->tanggal_mati_uji,
                    'nomor_rangka' => $kendaraan->nomor_rangka,
                ];

                $duplicateRule = $this->getDuplicateRegistrationRule();
                $windowBoundary = $duplicateRule['window_months'] > 0
                    ? now()->subMonths($duplicateRule['window_months'])
                    : null;

                // Cek pendaftaran yang sudah ada untuk kendaraan ini (untuk deteksi duplikat)
                $existingRegistrations = Pendaftaran::where('kendaraan_id', $kendaraan->id)
                    ->with(['jenisPengujian', 'pengujian'])
                    ->orderBy('created_at', 'desc')
                    ->get()
                    ->map(function ($p) use ($duplicateRule, $windowBoundary) {
                        $isLulus = optional($p->pengujian)->hasil_pengujian == Constant::HASIL_UJI_LULUS;
                        $isWithinWindow = false;

                        if ($p->created_at) {
                            $isWithinWindow = $duplicateRule['window_months'] <= 0
                                ? true
                                : $p->created_at->greaterThanOrEqualTo($windowBoundary);
                        }

                        return [
                            'id' => $p->id,
                            'jenis_pengujian_id' => $p->jenis_pengujian_id,
                            'jenis_pengujian_name' => optional($p->jenisPengujian)->name,
                            'jenis_pengujian_group' => optional($p->jenisPengujian)->group,
                            'status_pendaftaran' => $p->status_pendaftaran,
                            'is_lulus' => $isLulus,
                            'is_within_window' => $isWithinWindow,
                            'is_blocking_duplicate' => $duplicateRule['enabled'] && $isLulus && $isWithinWindow,
                            'created_at' => $p->created_at,
                        ];
                    });
                $responseData['existing_registrations'] = $existingRegistrations;
                $responseData['duplicate_rule'] = $duplicateRule;

                // Kembalikan data dalam format JSON
                return response()->json([
                    'success' => true,
                    'data' => $responseData
                ]);
            } else {
                // Jika kendaraan tidak ditemukan
                return response()->json([
                    'success' => false,
                    'message' => 'Data kendaraan tidak ditemukan.'
                ], 404); // 404 Not Found
            }
        } catch (Exception $e) {
            // Tangani semua kesalahan dan kembalikan respons JSON
            if ($debugMode) {
                // Saat mode debug aktif, kembalikan pesan error detail
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan server: ' . $e->getMessage(),
                    'trace' => $e->getTraceAsString(),
                ], 500);
            } else {
                // Saat mode debug non-aktif, kembalikan pesan error umum
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan pada server saat mencari data.'
                ], 500); // 500 Internal Server Error
            }
        }
    }

    /**
     * Verify vehicle with Dishub API
     * 
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyDishub(Request $request)
    {
        try {
            $nomorRangka = $request->query('nomor_rangka');

            if (empty($nomorRangka)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Nomor rangka tidak boleh kosong.',
                    'verified' => false
                ], 400);
            }

            $dishubService = new DishubApiService();
            $result = $dishubService->verifyVehicle($nomorRangka);

            return response()->json($result);
        } catch (Exception $e) {
            \Log::error('Dishub verification error: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan saat verifikasi: ' . $e->getMessage(),
                'verified' => false
            ], 500);
        }
    }
    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Contracts\View\View|\Illuminate\Http\Response
     */
    public function edit(Pendaftaran $pendaftaran)
    {
        $jenisPengujians = JenisPengujian::orderBy('name')->get();
        $areas = DataArea::where('area_active', true)->orderBy('area_code')->get();
        return view('pages.jenisLayanan.pendaftaran.editPendaftaran', compact('pendaftaran', 'jenisPengujians', 'areas'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Pendaftaran  $pendaftaran
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function update(Request $request, Pendaftaran $pendaftaran)
    {
        $validated = $request->validate([
            'jenis_pengujian_id' => 'required',
            'ganti_kartu' => 'nullable|string',
            'dikuasakan' => 'nullable|string',
            'nosuratkehilangan' => 'nullable|string|max:100',
            'area_id' => 'nullable|integer|exists:DataArea,area_id',
        ]);

        try {
            $yesValues = ['ya', 'yes', '1', 'true', 'on'];
            $pendaftaran->jenis_pengujian_id = $validated['jenis_pengujian_id'];
            $pendaftaran->ganti_kartu = isset($validated['ganti_kartu']) && in_array(strtolower($validated['ganti_kartu']), $yesValues, true) ? 1 : 0;
            $pendaftaran->dikuasakan = isset($validated['dikuasakan']) && in_array(strtolower($validated['dikuasakan']), $yesValues, true) ? 1 : 0;
            $pendaftaran->nosuratkehilangan = $validated['nosuratkehilangan'] ?? null;
            $pendaftaran->area_id = $validated['area_id'] ?? null;
            $pendaftaran->save();

            return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil diubah!');
        } catch (\Exception $e) {
            \Log::error('Failed to update pendaftaran: ' . $e->getMessage(), ['id' => $pendaftaran->id]);
            return back()->withInput()->with('error', 'Terjadi kesalahan saat mengubah data.');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
        * @param  string $id
     * @return \Illuminate\Http\RedirectResponse|\Illuminate\Http\Response
     */
    public function destroy($id)
    {
        try {
            $pendaftaran = Pendaftaran::find($id);
            if (!$pendaftaran) {
                return redirect()->route('pendaftaran.index')->with('error', 'Data pendaftaran tidak ditemukan.');
            }
            $pendaftaran->delete();
            return redirect()->route('pendaftaran.index')->with('success', 'Pendaftaran berhasil dihapus!');
        } catch (\Exception $e) {
            \Log::error('Failed to delete pendaftaran: ' . $e->getMessage(), ['id' => $id]);
            return redirect()->route('pendaftaran.index')->with('error', 'Terjadi kesalahan saat menghapus data.');
        }
    }

    private function getDuplicateRegistrationRule(): array
    {
        $enabled = filter_var(env('DUPLICATE_PENGUJIAN_ERROR_ENABLED', true), FILTER_VALIDATE_BOOLEAN);
        $windowMonths = (int) env('DUPLICATE_PENGUJIAN_ERROR_WINDOW_MONTHS', 3);

        return [
            'enabled' => $enabled,
            'window_months' => max(0, $windowMonths),
        ];
    }

    private function evaluateDuplicateRegistrationRule(string $kendaraanId, int $jenisPengujianId): array
    {
        $rule = $this->getDuplicateRegistrationRule();
        if (!$rule['enabled']) {
            return [
                'blocked' => false,
                'latest_registration' => null,
                'window_months' => $rule['window_months'],
            ];
        }

        $latestPassedRegistration = Pendaftaran::where('kendaraan_id', $kendaraanId)
            ->where('jenis_pengujian_id', $jenisPengujianId)
            ->with('jenisPengujian')
            ->whereHas('pengujian', function ($query) {
                $query->where('hasil_pengujian', Constant::HASIL_UJI_LULUS);
            })
            ->orderBy('created_at', 'desc')
            ->first();

        if (!$latestPassedRegistration) {
            return [
                'blocked' => false,
                'latest_registration' => null,
                'window_months' => $rule['window_months'],
            ];
        }

        if ($rule['window_months'] <= 0) {
            return [
                'blocked' => true,
                'latest_registration' => $latestPassedRegistration,
                'window_months' => $rule['window_months'],
            ];
        }

        $isWithinWindow = $latestPassedRegistration->created_at
            && $latestPassedRegistration->created_at->greaterThanOrEqualTo(now()->subMonths($rule['window_months']));

        return [
            'blocked' => $isWithinWindow,
            'latest_registration' => $latestPassedRegistration,
            'window_months' => $rule['window_months'],
        ];
    }
}
