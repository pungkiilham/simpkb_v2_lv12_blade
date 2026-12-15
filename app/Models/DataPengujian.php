<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Log;
use App\Models\Kendaraan;
use App\Models\JenisKendaraan;
use App\Models\SertifikasiKendaraan;
use App\Models\SpesifikasiKendaraan;
use App\Models\KemampuanKendaraan;
use App\Models\UraianSumbuKendaraan;
use App\Models\DataUser;
use App\Models\Constant;
use App\Models\DataSubVehicle;
use App\Models\VarianData;
use App\Models\DataArea;
use App\Models\JenisPengujian;
use App\Models\DataIssuance;


class DataPengujian extends Model
{
    use HasFactory;
    protected $table = 'datapengujian';
    protected $primaryKey = 'idx';
    public $timestamps = false;

    /**
     * Convert storage path to actual file path
     * 
     * @param string $storagePath Path yang tersimpan di database (format: storage/path/to/file)
     * @return string Actual file path in filesystem
     */
    private static function getActualFilePath($storagePath)
    {
        // Remove 'storage/' prefix if exists and get the actual path
        $path = str_replace('storage/', '', $storagePath);

        // Return the full path to the file in public storage
        return public_path('storage/' . $path);
    }

    /**
     * Process and save photos as blob to the given object
     * 
     * @param object $data Source data containing foto paths
     * @param object $ext Target object to save blob data
     * @return void
     */
    private static function processFotos($data, $ext)
    {
        $fotoMappings = [
            'foto_depan' => 'fotodepansmall',
            'foto_belakang' => 'fotobelakangsmall',
            'foto_kanan' => 'fotokanansmall',
            'foto_kiri' => 'fotokirismall',
        ];

        foreach ($fotoMappings as $sourceField => $targetField) {
            if (!empty($data->$sourceField)) {
                try {
                    \Log::info("Processing {$sourceField}...");

                    // Convert storage path to actual file path
                    $filePath = self::getActualFilePath($data->$sourceField);

                    if (file_exists($filePath)) {
                        // Compress image before saving to database
                        $compressedImage = self::compressImage($filePath);

                        if ($compressedImage !== false) {
                            $ext->$targetField = $compressedImage;
                            \Log::info("{$sourceField} processed and compressed successfully");
                        } else {
                            \Log::warning("{$sourceField}: image compression failed, saving original");
                            $content = file_get_contents($filePath);
                            if ($content !== false) {
                                $ext->$targetField = $content;
                            }
                        }
                    } else {
                        \Log::warning("{$sourceField}: file not found at path: " . $filePath);
                    }
                } catch (\Exception $e) {
                    \Log::warning("Failed to get {$sourceField} content: " . $e->getMessage());
                }
            }
        }
    }

    /**
     * Compress image to reduce file size for BLOB storage (max 65KB as per Kemenhub standard)
     * 
     * @param string $filePath Path to the original image
     * @param int $quality Compression quality (0-100, default: 45)
     * @param int $maxWidth Maximum width for resizing (default: 600px)
     * @return string|false Compressed image data or false on failure
     */
    private static function compressImage($filePath, $quality = 45, $maxWidth = 600)
    {
        $maxBlobSize = 65535; // BLOB max size in bytes (Kemenhub standard)
        $attempts = 0;
        $maxAttempts = 3;

        try {
            // Get image info
            $imageInfo = getimagesize($filePath);
            if ($imageInfo === false) {
                \Log::warning("Cannot get image info: {$filePath}");
                return false;
            }

            $mimeType = $imageInfo['mime'];
            $originalWidth = $imageInfo[0];
            $originalHeight = $imageInfo[1];

            // Create image resource based on mime type
            switch ($mimeType) {
                case 'image/jpeg':
                case 'image/jpg':
                    $sourceImage = @imagecreatefromjpeg($filePath);
                    break;
                case 'image/png':
                    $sourceImage = @imagecreatefrompng($filePath);
                    break;
                case 'image/gif':
                    $sourceImage = @imagecreatefromgif($filePath);
                    break;
                default:
                    \Log::warning("Unsupported image type: {$mimeType}");
                    return false;
            }

            if ($sourceImage === false) {
                \Log::warning("Failed to create image resource: {$filePath}");
                return false;
            }

            $currentWidth = $maxWidth;
            $currentQuality = $quality;
            $compressedData = false;

            // Try compression with adaptive quality/size reduction
            while ($attempts < $maxAttempts) {
                $attempts++;

                // Calculate new dimensions
                $ratio = $originalWidth / $originalHeight;
                if ($originalWidth > $currentWidth) {
                    $newWidth = $currentWidth;
                    $newHeight = floor($currentWidth / $ratio);
                } else {
                    $newWidth = $originalWidth;
                    $newHeight = $originalHeight;
                }

                // Create new image with new dimensions
                $newImage = imagecreatetruecolor($newWidth, $newHeight);

                // Preserve transparency for PNG and convert to JPEG for better compression
                if ($mimeType === 'image/png') {
                    // Fill with white background for PNG -> JPEG conversion
                    $white = imagecolorallocate($newImage, 255, 255, 255);
                    imagefill($newImage, 0, 0, $white);
                }

                // Resize image
                imagecopyresampled(
                    $newImage,
                    $sourceImage,
                    0,
                    0,
                    0,
                    0,
                    $newWidth,
                    $newHeight,
                    $originalWidth,
                    $originalHeight
                );

                // Always output as JPEG for consistent compression
                ob_start();
                imagejpeg($newImage, null, $currentQuality);
                $compressedData = ob_get_clean();
                imagedestroy($newImage);

                $compressedSize = strlen($compressedData);

                \Log::info("Compression attempt {$attempts}", [
                    'size' => $compressedSize,
                    'quality' => $currentQuality,
                    'width' => $newWidth,
                    'fits_blob' => $compressedSize <= $maxBlobSize
                ]);

                // Check if it fits
                if ($compressedSize <= $maxBlobSize) {
                    break;
                }

                // Adjust for next attempt
                if ($attempts < $maxAttempts) {
                    // Reduce quality by 15 points and width by 20%
                    $currentQuality = max(20, $currentQuality - 15);
                    $currentWidth = floor($currentWidth * 0.8);
                }
            }

            // Free memory
            imagedestroy($sourceImage);

            // Final validation
            if ($compressedData === false || strlen($compressedData) > $maxBlobSize) {
                \Log::error("Failed to compress image within BLOB limit", [
                    'final_size' => strlen($compressedData ?? ''),
                    'max_size' => $maxBlobSize
                ]);
                return false;
            }

            \Log::info("Image compressed successfully for BLOB storage", [
                'original_size' => filesize($filePath),
                'compressed_size' => strlen($compressedData),
                'compression_ratio' => round((strlen($compressedData) / filesize($filePath)) * 100, 2) . '%',
                'original_dimensions' => "{$originalWidth}x{$originalHeight}",
                'final_quality' => $currentQuality,
                'final_width' => $newWidth ?? $currentWidth,
                'fits_kemenhub_blob' => 'YES'
            ]);

            return $compressedData;
        } catch (\Exception $e) {
            \Log::error("Error compressing image: " . $e->getMessage());
            return false;
        }
    }

    public static function store($data, $penguji_id)
    {
        \Log::info('DataPengujian::store started', [
            'pengujian_id' => $data->id ?? 'null',
            'kendaraan_id' => $data->kendaraan_id ?? 'null',
            'has_kendaraans_property' => isset($data->kendaraans),
            'has_pendaftarans_property' => isset($data->pendaftarans),
            'has_kendaraan_relation' => isset($data->kendaraan),
            'has_pendaftaran_relation' => isset($data->pendaftaran),
            'penguji_id' => $penguji_id
        ]);

        // Ensure kendaraans and pendaftarans exist (set by controller)
        if (!isset($data->kendaraans)) {
            \Log::info('Setting kendaraans from kendaraan relation');
            $data->kendaraans = $data->kendaraan;
        }
        if (!isset($data->pendaftarans)) {
            \Log::info('Setting pendaftarans from pendaftaran relation');
            $data->pendaftarans = $data->pendaftaran;
        }

        \Log::info('About to call Kendaraan::get_one', ['kendaraan_id' => $data->kendaraan_id]);
        $kend = Kendaraan::get_one($data->kendaraan_id);
        \Log::info('Kendaraan::get_one result', ['kend_exists' => !is_null($kend)]);
        $ext = new DataPengujian();

        try {
            \Log::info('Setting statuspenerbitan', ['jenis_pengujian_id' => $data->pendaftarans->jenis_pengujian_id ?? 'null']);
            $jenisPengujianForStatus = JenisPengujian::find($data->pendaftarans->jenis_pengujian_id ?? null);
            $dataIssuanceForStatus = ($jenisPengujianForStatus && $jenisPengujianForStatus->issuance_id) ? DataIssuance::find($jenisPengujianForStatus->issuance_id) : null;
            $ext->statuspenerbitan = $dataIssuanceForStatus ? $dataIssuanceForStatus->issuance_code : ($data->pendaftarans->jenis_pengujian_id ?? '');
        } catch (\Exception $e) {
            \Log::error('Error setting statuspenerbitan: ' . $e->getMessage());
            throw $e;
        }

        try {
            \Log::info('Setting nouji', ['nomor_uji' => $data->kendaraans->nomor_uji ?? 'null']);
            $ext->nouji = $data->kendaraans->nomor_uji;
        } catch (\Exception $e) {
            \Log::error('Error setting nouji: ' . $e->getMessage());
            throw $e;
        }

        $ext->tgluji = isset($data->pendaftarans->tanggal_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_uji)) : "";
        $ext->nosuratkehilangan = $data->pendaftarans->nosuratkehilangan ?? null;

        // KENDARAAN
        $jenis_kendaraan = null;
        if (class_exists('\App\Models\JenisKendaraan')) {
            $jenis_kendaraan = JenisKendaraan::where(['id' => $data->kendaraans->jenis_kendaraan_id])->first();
        }
        $ext->nama = $data->kendaraans->nama_pemilik ?? "0";

        ///MERGE ALAMAT
        $alamat = $data->kendaraans->alamat_pemilik;
        // if (isset($data->kendaraans->rt)) {
        //     $alamat = $alamat . " ," . $data->kendaraans->rt;
        // }
        // if (isset($data->kendaraans->rw)) {
        //     $alamat = $alamat . " ," . $data->kendaraans->rw;
        // }
        // if (isset($data->kendaraans->kecamatan)) {
        //     $alamat = $alamat . " ," . $data->kendaraans->kecamatan;
        // }
        // if (isset($data->kendaraans->kabupaten)) {
        //     $alamat = $alamat . " ," . $data->kendaraans->kabupaten;
        // }
        // if (isset($data->kendaraans->provinsi)) {
        //     $alamat = $alamat . " ," . $data->kendaraans->provinsi;
        // }
        if (isset($data->kendaraans->rt)) {
            $alamat = $alamat . ", RT " . $data->kendaraans->rt;
        }
        if (isset($data->kendaraans->rw)) {
            $alamat = $alamat . ", RW " . $data->kendaraans->rw;
        }
        if (isset($data->kendaraans->kecamatan)) {
            $alamat = $alamat . ", KECAMATAN " . $data->kendaraans->kecamatan;
        }
        if (isset($data->kendaraans->kabupaten)) {
            $alamat = $alamat . ", " . $data->kendaraans->kabupaten;
        }
        if (isset($data->kendaraans->provinsi)) {
            $alamat = $alamat . ",  PROVINSI " . $data->kendaraans->provinsi;
        }

        $ext->alamat = $alamat;
        $ext->noidentitaspemilik = $data->kendaraans->nomor_identitas ?? "0";
        $ext->norangka = $data->kendaraans->nomor_rangka ?? "0";
        $ext->nomesin = $data->kendaraans->nomor_mesin ?? "0";

        // 7. merek dari DataBrand.vehicle_brand_name
        $dataBrand = \App\Models\DataBrand::where('vehicle_brand_id', $data->kendaraans->vehicle_brand_id)->first();
        $ext->merek = $dataBrand->vehicle_brand_name ?? "0";

        // 8. tipe dari DataVarianType.vehicle_varian_type_name
        $dataVarianType = \App\Models\DataVarianType::where('vehicle_varian_type_id', $data->kendaraans->vehicle_varian_type_id)->first();
        $ext->tipe = $dataVarianType->vehicle_varian_type_name ?? "0";

        // 12. jenis dari DataVehicleType.vehicle_type_name
        $dataVehicleType = \App\Models\DataVehicleType::where('vehicle_type_id', $data->kendaraans->vehicle_type_id)->first();
        $ext->jenis = $dataVehicleType->vehicle_type_name ?? "0";

        $ext->thpembuatan = $data->kendaraans->tahun ?? "0";

        // SERTIFIKASI
        $sertifikasi = SertifikasiKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        $ext->nosertifikatreg = $sertifikasi->sertifikat_registrasi_nomor ?? "0";
        $ext->noregistrasikendaraan = $data->kendaraans->nomor_kendaraan ?? "0";
        $ext->tgl_registrasikendaraan = !empty($data->kendaraans->tanggal_stnk) ? date('Y-m-d H:i:s', strtotime($data->kendaraans->tanggal_stnk)) : null;
        $ext->tglsertifikatreg = isset($sertifikasi->sertifikat_registrasi_tanggal) ? date("dmY", strtotime($sertifikasi->sertifikat_registrasi_tanggal)) : "0";

        // SPESIFIKASI
        $spesifikasi = SpesifikasiKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();

        // 15. bahanbakar dari DataFuel.fuel_name
        $dataFuel = \App\Models\DataFuel::where('fuel_id', $data->kendaraans->fuel_id)->first();
        $ext->bahanbakar = $dataFuel->fuel_name ?? "0";

        $ext->isisilinder = $spesifikasi->kubikasi_mesin ?? "0";
        $ext->dayamotorpenggerak = $spesifikasi->daya_mesin ?? "0";
        $ext->panjangkendaraan = $spesifikasi->dimensi_panjang ?? "0";
        $ext->lebarkendaraan = $spesifikasi->dimensi_lebar ?? "0";
        $ext->tinggikendaraan = $spesifikasi->dimensi_tinggi ?? "0";
        $ext->panjangbakatautangki = $spesifikasi->bak_panjang ?? "0";
        $ext->lebarbakatautangki = $spesifikasi->bak_lebar ?? "0";
        $ext->tinggibakatautangki = $spesifikasi->bak_tinggi ?? "0";
        $ext->julurdepan = $spesifikasi->foh ?? "0";
        $ext->julurbelakang = $spesifikasi->roh ?? "0";

        // KEMAMPUAN
        $kemampuan = KemampuanKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        // NULL-safe fix (UAT migration 2026-12-15): (int) cast inside ?? operands
        // threw "read property on null" when kendaraan lacked spesifikasi/kemampuan rows.
        $ext->jbb = (int)($spesifikasi->jbb ?? $kemampuan->jbb ?? 0);
        $ext->jbkb = (int)($spesifikasi->jumlah_berat_diizinkan ?? $kemampuan->jbkb ?? 0);
        $ext->jbi = (int)($spesifikasi->muatan_sumbu_terberat ?? $kemampuan->jbi ?? 0);
        $ext->jbki = (int)($spesifikasi->jumlah_berat_kombinasi_diizinkan ?? $kemampuan->jbki ?? 0);
        $ext->mst = (int)($spesifikasi->mst ?? $kemampuan->daya_angkut_mst ?? 0);
        $ext->dayaangkutorang = (int)($spesifikasi->tempat_duduk ?? 0);
        $ext->dayaangkutbarang = (int)($spesifikasi->daya_angkut_barang ?? 0);

        // 17. kelasjalanterendah dari DataKelasJalan.kelasjalan_name
        $dataKelasJalan = \App\Models\DataKelasJalan::where('kelasjalan_id', $data->kendaraans->kelasjalan_id)->first();
        $ext->kelasjalanterendah = $dataKelasJalan->kelasjalan_name ?? "0";

        // URAIAN SUMBU
        $sumbu = UraianSumbuKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        $ext->konfigurasisumburoda = $sumbu->konfigurasi_sumbu ?? "0";
        $ext->ukuranban = $sumbu->pemakaian_sumbu_1 ?? "0";
        $ext->jaraksumbu1_2 = $sumbu->konfigurasi_sumbu_1 ?? "0";
        $ext->jaraksumbu2_3 = $sumbu->konfigurasi_sumbu_2 ?? "0";
        $ext->jaraksumbu3_4 = $sumbu->konfigurasi_sumbu_3 ?? "0";
        $ext->jaraksumbu5_6 = "0";
        $ext->jaraksumbu6_7 = "0";
        $ext->jaraksumbu7_8 = "0";
        $ext->jaraksumbu8_9 = "0";
        $ext->jaraksumbu9_10 = "0";
        $ext->jaraksumbu10_11 = "0";
        $ext->jaraksumbu11_12 = "0";

        // FIELD TAMBAHAN UNTUK SYNC/VERIFIKASI
        // 13. subjenis_kendaraan dari DataSubVehicle.vehicle_sub_name
        $subVehicle = DataSubVehicle::where('vehicle_sub_id', $data->kendaraans->vehicle_sub_id)->first();
        $ext->subjenis_kendaraan = $subVehicle->vehicle_sub_name ?? "0";

        // 8. varian_kendaraan dari DataVarianType.vehicle_varian_type_name (sama dengan tipe)
        $ext->varian_kendaraan = $dataVarianType->vehicle_varian_type_name ?? "0";

        // 9. sub_varian_kendaraan dari VarianData.vehicle_varian_name
        $varianData = VarianData::where('vehicle_varian_id', $data->kendaraans->vehicle_varian_id)->first();
        $ext->sub_varian_kendaraan = $varianData->vehicle_varian_name ?? "0";

        // 1. jumlah_sumbu dari uraian_sumbu_kendaraans.jumlah_sumbu
        $ext->jumlah_sumbu = $sumbu->jumlah_sumbu ?? "0";

        // 2-3. area_from_id dan area_from_name dari DataArea
        $ext->area_from_id = $data->kendaraans->area_id ?? "0";
        $dataArea = DataArea::where('area_id', $data->kendaraans->area_id)->first();
        $ext->area_from_name = $dataArea->area_name ?? "0";

        // 4-6. Field vehicle brand, type, varian dari kendaraans
        $ext->vehicle_brand_id = $data->kendaraans->vehicle_brand_id ?? "0";
        $ext->vehicle_varian_type_id = $data->kendaraans->vehicle_varian_type_id ?? "0";
        $ext->vehicle_varian_id = $data->kendaraans->vehicle_varian_id ?? "0";

        // 10-11. Field vehicle type dan sub dari kendaraans
        $ext->vehicle_type_id = $data->kendaraans->vehicle_type_id ?? "0";
        $ext->vehicle_sub_id = $data->kendaraans->vehicle_sub_id ?? "0";

        // 14. fuel_id dari kendaraans (harus sama dengan bahanbakar)
        $ext->fuel_id = $data->kendaraans->fuel_id ?? "0";

        // 16. kelasjalan_id dari kendaraans
        $ext->kelasjalan_id = $data->kendaraans->kelasjalan_id ?? "0";

        $ext->kodewilayah = "KBATU";
        $ext->kodewilayahasal = "KBATU";

        $ext->masaberlakuuji = isset($data->pendaftarans->tanggal_mati_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_mati_uji)) : "0";
        $ext->tgluji = isset($data->pendaftarans->tanggal_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_uji)) : "0";
        $ext->statuslulusuji = 0;
        if (class_exists('\App\Models\Constant') && defined('\App\Models\Constant::HASIL_UJI_LULUS')) {
            $ext->statuslulusuji = $data->hasil_pengujian == Constant::HASIL_UJI_LULUS ? 1 : 0;
        }
        $ext->beratkosong = (int)($sumbu->berat_kosong ?? 0);

        // HUM & HUV
        $ext->huv_nomordankondisirangka = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_nomordantipemotorpenggerak = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisitangkicorongdanpipabahanbakar = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisiconverterkit = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisidanposisipipapembuangan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_ukurandankondisiban = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisisistemsuspensi = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisisistemremutama = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisipenutuplampudanalatpantulcahaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisipanelinstrumentdashboard = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisikacaspion = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisispakbor = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_bentukbumper = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_keberadaandankondisiperlengkapan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_rancanganteknis = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisipenerusdaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_sudutbebaskemudi = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisiremparkir = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsilampudanalatpantulcahaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsipenghapuskaca = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_tingkatkegelapankaca = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsiklakson = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisidanfungsisabukkeselamatan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_ukurankendaraan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;

        // DATA DIREKTUR - dari DataUser
        $direktur = DataUser::where('job_name', 'Direktur')->first();
        $ext->iddirektur = $direktur ? $direktur->user_id : null;

        // KEPALA DINAS - dari DataUser
        $kepala_dinas = DataUser::where('job_name', 'Kepala Dinas')->first();
        $ext->idkepaladinas = $kepala_dinas ? $kepala_dinas->user_id : null;

        // ALAT UJI
        $ext->alatuji_penunjukkecepatan = $data->kecepatan ?? 0;
        $ext->alatuji_kincuprodadepan = $data->lebar_kuncup ?? 0;
        $ext->alatuji_tingkatkebisingan = rand(90, 100);
        $ext->alatuji_lampuutamakekuatanpancarlampukanan = $data->kuat_pancar_kanan ?? 0;
        $ext->alatuji_lampuutamakekuatanpancarlampukiri = $data->kuat_pancar_kiri ?? 0;
        $ext->alatuji_lampuutamapenyimpanganlampukanan = $data->simpang_kanan ?? 0;
        $ext->alatuji_lampuutamapenyimpanganlampukiri = $data->simpang_kiri ?? 0;
        $ext->alatuji_kedalamanalurban = rand(2, 3);
        $ext->alatuji_remutamatotalgayapengereman = $data->daya_rem_sumbu_1 + $data->daya_rem_sumbu_2 + $data->daya_rem_sumbu_3 + $data->daya_rem_sumbu_4 + $data->daya_rem_sumbu_5 + $data->daya_rem_sumbu_6;

        // GAYA REM LEFT & RIGHT
        $ext->alatuji_gayapengereman1kanan = $data->daya_rem_s1_r;
        $ext->alatuji_gayapengereman2kanan = $data->daya_rem_s2_r;
        $ext->alatuji_gayapengereman3kanan = $data->daya_rem_s3_r;
        $ext->alatuji_gayapengereman4kanan = $data->daya_rem_s4_r;
        $ext->alatuji_gayapengereman5kanan = "0";
        $ext->alatuji_gayapengereman6kanan = "0";
        $ext->alatuji_gayapengereman7kanan = "0";
        $ext->alatuji_gayapengereman8kanan = "0";
        $ext->alatuji_gayapengereman9kanan = "0";
        $ext->alatuji_gayapengereman10kanan = "0";
        $ext->alatuji_gayapengereman11kanan = "0";
        $ext->alatuji_gayapengereman12kanan = "0";
        $ext->alatuji_gayapengeremanparkirkanan = $data->daya_rem_parkir_r;

        $ext->alatuji_gayapengereman1kiri = $data->daya_rem_s1_l;
        $ext->alatuji_gayapengereman2kiri = $data->daya_rem_s2_l;
        $ext->alatuji_gayapengereman3kiri = $data->daya_rem_s3_l;
        $ext->alatuji_gayapengereman4kiri = $data->daya_rem_s4_l;
        $ext->alatuji_gayapengereman5kiri = "0";
        $ext->alatuji_gayapengereman6kiri = "0";
        $ext->alatuji_gayapengereman7kiri = "0";
        $ext->alatuji_gayapengereman8kiri = "0";
        $ext->alatuji_gayapengereman9kiri = "0";
        $ext->alatuji_gayapengereman10kiri = "0";
        $ext->alatuji_gayapengereman11kiri = "0";
        $ext->alatuji_gayapengereman12kiri = "0";
        $ext->alatuji_gayapengeremanparkirkiri = $data->daya_rem_parkir_l;

        // TOTAL GAYA REM LEFT & RIGHT
        $ext->alatuji_remutamatotalgayapengereman =
            ($data->daya_rem_s1_l + $data->daya_rem_s1_r) +
            ($data->daya_rem_s2_l + $data->daya_rem_s2_r) +
            ($data->daya_rem_s3_l + $data->daya_rem_s3_r) +
            ($data->daya_rem_s4_l + $data->daya_rem_s4_r);
        $ext->alatuji_remparkirtotalgayapengereman =
            $data->daya_rem_parkir_l + $data->daya_rem_parkir_r;

        // BERAT SUMBU
        $ext->berat_sumbu1 = $sumbu->berat_sumbu_1 ?? "0";
        $ext->berat_sumbu2 = $sumbu->berat_sumbu_2 ?? "0";
        $ext->berat_sumbu3 = $sumbu->berat_sumbu_3 ?? "0";
        $ext->berat_sumbu4 = $sumbu->berat_sumbu_4 ?? "0";
        $ext->berat_sumbu5 = "0";
        $ext->berat_sumbu6 = "0";
        $ext->berat_sumbu7 = "0";
        $ext->berat_sumbu8 = "0";
        $ext->berat_sumbu9 = "0";
        $ext->berat_sumbu10 = "0";
        $ext->berat_sumbu11 = "0";
        $ext->berat_sumbu12 = "0";

        // EMISI
        $ext->alatuji_emisiasapbahanbakarsolar = $data->emisi_diesel ?? 0;
        $ext->alatuji_emisicobahanbakarbensin = $data->emisi_bensin_co ?? 0;
        $ext->alatuji_emisihcbahanbakarbensin = $data->emisi_bensin_hc ?? 0;

        // GAYA REM PARKIR TANGAN
        $ext->alatuji_gayaremparkirtangan = 0;
        $ext->alatuji_gayaremparkirkaki = 0;

        $ext->alatuji_alatpemantulcahayatambahan_kuning = "0";
        $ext->alatuji_alatpemantulcahayatambahan_putih = "0";
        $ext->alatuji_alatpemantulcahayatambahan_merah = "0";

        // PENGUJI - dari DataUser
        $penguji = DataUser::where('job_name', 'Penguji')->first();
        $ext->idpetugasuji = $penguji ? $penguji->user_id : $penguji_id;

        $ext->jaraksumbu4_5 = "0";
        // Save record first without photos to avoid binary data insert error
        $ext->save();

        // Process and save photos as blob after record created
        try {
            self::processFotos($data, $ext);
            $ext->save(); // Save again with photos
        } catch (\Exception $e) {
            \Log::warning("Failed to process photos for datapengujian {$ext->idx}: " . $e->getMessage());
        }

        return $ext->idx;
    }

    public static function put($data, $id, $penguji_id)
    {
        $kend = Kendaraan::get_one($data->kendaraan_id);
        $ext = DataPengujian::where(['idx' => $id])->first();
        $jenisPengujianForPut = JenisPengujian::find($data->pendaftarans->jenis_pengujian_id ?? null);
        $dataIssuanceForPut = ($jenisPengujianForPut && $jenisPengujianForPut->issuance_id) ? DataIssuance::find($jenisPengujianForPut->issuance_id) : null;
        $ext->statuspenerbitan = $dataIssuanceForPut ? $dataIssuanceForPut->issuance_code : ($data->pendaftarans->jenis_pengujian_id ?? '');
        $ext->nouji = $data->kendaraans->nomor_uji;
        $ext->tgluji = isset($data->pendaftarans->tanggal_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_uji)) : "0";
        $ext->nosuratkehilangan = $data->pendaftarans->nosuratkehilangan ?? null;

        // KENDARAAN
        $jenis_kendaraan = JenisKendaraan::where(['id' => $data->kendaraans->jenis_kendaraan_id])->first();
        $ext->nama = $data->kendaraans->nama_pemilik ?? "0";

        ///MERGE ALAMAT
        $alamat = $data->kendaraans->alamat_pemilik;
        if (isset($data->kendaraans->rt)) {
            $alamat = $alamat . ", RT " . $data->kendaraans->rt;
        }
        if (isset($data->kendaraans->rw)) {
            $alamat = $alamat . ", RW " . $data->kendaraans->rw;
        }
        if (isset($data->kendaraans->kecamatan)) {
            $alamat = $alamat . ", KECAMATAN " . $data->kendaraans->kecamatan;
        }
        if (isset($data->kendaraans->kabupaten)) {
            $alamat = $alamat . ", " . $data->kendaraans->kabupaten;
        }
        if (isset($data->kendaraans->provinsi)) {
            $alamat = $alamat . ",  PROVINSI " . $data->kendaraans->provinsi;
        }
        $ext->noidentitaspemilik = $data->kendaraans->nomor_identitas ?? "0";
        $ext->alamat = $alamat;
        $ext->norangka = $data->kendaraans->nomor_rangka ?? "0";
        $ext->nomesin = $data->kendaraans->nomor_mesin ?? "0";

        // 7. merek dari DataBrand.vehicle_brand_name
        $dataBrand = \App\Models\DataBrand::where('vehicle_brand_id', $data->kendaraans->vehicle_brand_id)->first();
        $ext->merek = $dataBrand->vehicle_brand_name ?? "0";

        // 8. tipe dari DataVarianType.vehicle_varian_type_name
        $dataVarianType = \App\Models\DataVarianType::where('vehicle_varian_type_id', $data->kendaraans->vehicle_varian_type_id)->first();
        $ext->tipe = $dataVarianType->vehicle_varian_type_name ?? "0";

        // 12. jenis dari DataVehicleType.vehicle_type_name
        $dataVehicleType = \App\Models\DataVehicleType::where('vehicle_type_id', $data->kendaraans->vehicle_type_id)->first();
        $ext->jenis = $dataVehicleType->vehicle_type_name ?? "0";

        $ext->thpembuatan = $data->kendaraans->tahun ?? "0";

        // SERTIFIKASI
        $sertifikasi = SertifikasiKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        $ext->nosertifikatreg = $sertifikasi->sertifikat_registrasi_nomor ?? "0";
        // $ext->tglsertifikatreg =  $sertifikasi->sertifikat_registrasi_tanggal ?? "0";
        $ext->noregistrasikendaraan = $data->kendaraans->nomor_kendaraan ?? "0";
        $ext->tgl_registrasikendaraan = !empty($data->kendaraans->tanggal_stnk) ? date('Y-m-d H:i:s', strtotime($data->kendaraans->tanggal_stnk)) : null;
        $ext->tglsertifikatreg = isset($sertifikasi->sertifikat_registrasi_tanggal) ? date("dmY", strtotime($sertifikasi->sertifikat_registrasi_tanggal)) : "0";

        // SPESIFIKASI
        $spesifikasi = SpesifikasiKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();

        // 15. bahanbakar dari DataFuel.fuel_name
        $dataFuel = \App\Models\DataFuel::where('fuel_id', $data->kendaraans->fuel_id)->first();
        $ext->bahanbakar = $dataFuel->fuel_name ?? "0";

        $ext->isisilinder = $spesifikasi->kubikasi_mesin ?? "0";
        $ext->dayamotorpenggerak = $spesifikasi->daya_mesin ?? "0";
        $ext->panjangkendaraan = $spesifikasi->dimensi_panjang ?? "0";
        $ext->lebarkendaraan = $spesifikasi->dimensi_lebar ?? "0";
        $ext->tinggikendaraan = $spesifikasi->dimensi_tinggi ?? "0";
        $ext->panjangbakatautangki = $spesifikasi->bak_panjang ?? "0";
        $ext->lebarbakatautangki = $spesifikasi->bak_lebar ?? "0";
        $ext->tinggibakatautangki = $spesifikasi->bak_tinggi ?? "0";
        $ext->julurdepan = $spesifikasi->foh ?? "0";
        $ext->julurbelakang = $spesifikasi->roh ?? "0";

        // KEMAMPUAN
        $kemampuan = KemampuanKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        // NULL-safe fix (UAT migration 2026-12-15): (int) cast inside ?? operands
        // threw "read property on null" when kendaraan lacked spesifikasi/kemampuan rows.
        $ext->jbb = (int)($spesifikasi->jbb ?? $kemampuan->jbb ?? 0);
        $ext->jbkb = (int)($spesifikasi->jumlah_berat_diizinkan ?? $kemampuan->jbkb ?? 0);
        $ext->jbi = (int)($spesifikasi->muatan_sumbu_terberat ?? $kemampuan->jbi ?? 0);
        $ext->jbki = (int)($spesifikasi->jumlah_berat_kombinasi_diizinkan ?? $kemampuan->jbki ?? 0);
        $ext->mst = (int)($spesifikasi->mst ?? $kemampuan->daya_angkut_mst ?? 0);
        $ext->dayaangkutorang = (int)($spesifikasi->tempat_duduk ?? 0);
        $ext->dayaangkutbarang = (int)($spesifikasi->daya_angkut_barang ?? 0);

        // 17. kelasjalanterendah dari DataKelasJalan.kelasjalan_name
        $dataKelasJalan = \App\Models\DataKelasJalan::where('kelasjalan_id', $data->kendaraans->kelasjalan_id)->first();
        $ext->kelasjalanterendah = $dataKelasJalan->kelasjalan_name ?? "0";
        //$kemampuan->jbb ?? "0";

        // URAIAN SUMBU
        $sumbu = UraianSumbuKendaraan::where(['kendaraan_id' => $data->kendaraan_id])->first();
        $ext->konfigurasisumburoda = $sumbu->konfigurasi_sumbu ?? "0";
        $ext->ukuranban = $sumbu->pemakaian_sumbu_1 ?? "0";
        $ext->beratkosong = (int)($sumbu->berat_kosong ?? 0);

        $ext->jaraksumbu1_2 = $sumbu->konfigurasi_sumbu_1 ?? "0";
        $ext->jaraksumbu2_3 = $sumbu->konfigurasi_sumbu_2 ?? "0";
        $ext->jaraksumbu3_4 = $sumbu->konfigurasi_sumbu_3 ?? "0";
        $ext->jaraksumbu5_6 =  "0";
        $ext->jaraksumbu6_7 =  "0";
        $ext->jaraksumbu7_8 =  "0";
        $ext->jaraksumbu8_9 = "0";
        $ext->jaraksumbu9_10 = "0";
        $ext->jaraksumbu10_11 = "0";
        $ext->jaraksumbu11_12 = "0";

        // FIELD TAMBAHAN UNTUK SYNC/VERIFIKASI
        // 1. jumlah_sumbu dari uraian_sumbu_kendaraans
        $ext->jumlah_sumbu = $sumbu->jumlah_sumbu ?? "0";

        // 2-3. area_from_id dan area_from_name
        $ext->area_from_id = $data->kendaraans->area_id ?? "0";
        $dataArea = DataArea::where('area_id', $data->kendaraans->area_id)->first();
        $ext->area_from_name = $dataArea->area_name ?? "0";

        // 13. subjenis_kendaraan dari DataSubVehicle.vehicle_sub_name
        $subVehicle = DataSubVehicle::where('vehicle_sub_id', $data->kendaraans->vehicle_sub_id)->first();
        $ext->subjenis_kendaraan = $subVehicle->vehicle_sub_name ?? "0";

        // 8. varian_kendaraan dari DataVarianType.vehicle_varian_type_name
        $varianType = DataVarianType::where('vehicle_varian_type_id', $data->kendaraans->vehicle_varian_type_id)->first();
        $ext->varian_kendaraan = $varianType->vehicle_varian_type_name ?? "0";

        // 9. sub_varian_kendaraan dari VarianData.vehicle_varian_name
        $varianData = VarianData::where('vehicle_varian_id', $data->kendaraans->vehicle_varian_id)->first();
        $ext->sub_varian_kendaraan = $varianData->vehicle_varian_name ?? "0";

        // 7-13. Field langsung dari kendaraans
        $ext->vehicle_brand_id = $data->kendaraans->vehicle_brand_id ?? "0";
        $ext->vehicle_type_id = $data->kendaraans->vehicle_type_id ?? "0";
        $ext->vehicle_sub_id = $data->kendaraans->vehicle_sub_id ?? "0";
        $ext->vehicle_varian_type_id = $data->kendaraans->vehicle_varian_type_id ?? "0";
        $ext->vehicle_varian_id = $data->kendaraans->vehicle_varian_id ?? "0";
        $ext->fuel_id = $data->kendaraans->fuel_id ?? "0";
        $ext->kelasjalan_id = $data->kendaraans->kelasjalan_id ?? "0";

        $ext->kodewilayah = "KBATU";
        $ext->kodewilayahasal = "KBATU";

        $ext->masaberlakuuji = isset($data->pendaftarans->tanggal_mati_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_mati_uji)) : "0";
        $ext->tgluji = isset($data->pendaftarans->tanggal_uji) ? date("dmY", strtotime($data->pendaftarans->tanggal_uji)) : "0";
        $ext->statuslulusuji = 0;
        if (class_exists('\App\Models\Constant') && defined('\App\Models\Constant::HASIL_UJI_LULUS')) {
            $ext->statuslulusuji = $data->hasil_pengujian == Constant::HASIL_UJI_LULUS ? 1 : 0;
        }

        // HUM & HUV
        $ext->huv_nomordankondisirangka = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_nomordantipemotorpenggerak = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisitangkicorongdanpipabahanbakar = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisiconverterkit = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisidanposisipipapembuangan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_ukurandankondisiban = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisisistemsuspensi = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisisistemremutama = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisipenutuplampudanalatpantulcahaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisipanelinstrumentdashboard = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisikacaspion = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisispakbor = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_bentukbumper = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_keberadaandankondisiperlengkapan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_rancanganteknis = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisipenerusdaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_sudutbebaskemudi = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisiremparkir = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsilampudanalatpantulcahaya = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsipenghapuskaca = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_tingkatkegelapankaca = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_fungsiklakson = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_kondisidanfungsisabukkeselamatan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_ukurankendaraan = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;
        $ext->hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus = $data->hasil_pra_uji == Constant::HASIL_UJI_LULUS ? 1 : 0;

        // DATA DIREKTUR - dari DataUser
        $direktur = DataUser::where('job_name', 'Direktur')->first();
        $ext->iddirektur = $direktur ? $direktur->user_id : null;

        // KEPALA DINAS - dari DataUser
        $kepala_dinas = DataUser::where('job_name', 'Kepala Dinas')->first();
        $ext->idkepaladinas = $kepala_dinas ? $kepala_dinas->user_id : null;

        // ALAT UJI
        $ext->alatuji_penunjukkecepatan = $data->kecepatan ?? 0;
        $ext->alatuji_kincuprodadepan = $data->lebar_kuncup ?? 0;
        $ext->alatuji_tingkatkebisingan = rand(90, 100);
        $ext->alatuji_lampuutamakekuatanpancarlampukanan = $data->kuat_pancar_kanan ?? 0;
        $ext->alatuji_lampuutamakekuatanpancarlampukiri = $data->kuat_pancar_kiri ?? 0;
        $ext->alatuji_lampuutamapenyimpanganlampukanan = $data->simpang_kanan ?? 0;
        $ext->alatuji_lampuutamapenyimpanganlampukiri = $data->simpang_kiri ?? 0;
        $ext->alatuji_kedalamanalurban = rand(2, 3);
        $ext->alatuji_remutamatotalgayapengereman = $data->daya_rem_sumbu_1 + $data->daya_rem_sumbu_2 + $data->daya_rem_sumbu_3 + $data->daya_rem_sumbu_4 + $data->daya_rem_sumbu_5 + $data->daya_rem_sumbu_6;

        // GAYA REM LEFT & RIGHT
        $ext->alatuji_gayapengereman1kanan = $data->daya_rem_s1_r;
        $ext->alatuji_gayapengereman2kanan = $data->daya_rem_s2_r;
        $ext->alatuji_gayapengereman3kanan = $data->daya_rem_s3_r;
        $ext->alatuji_gayapengereman4kanan = $data->daya_rem_s4_r;
        $ext->alatuji_gayapengereman5kanan = "0";
        $ext->alatuji_gayapengereman6kanan = "0";
        $ext->alatuji_gayapengereman7kanan = "0";
        $ext->alatuji_gayapengereman8kanan = "0";
        $ext->alatuji_gayapengereman9kanan = "0";
        $ext->alatuji_gayapengereman10kanan = "0";
        $ext->alatuji_gayapengereman11kanan = "0";
        $ext->alatuji_gayapengereman12kanan = "0";
        $ext->alatuji_gayapengeremanparkirkanan = $data->daya_rem_parkir_r;

        $ext->alatuji_gayapengereman1kiri = $data->daya_rem_s1_l;
        $ext->alatuji_gayapengereman2kiri = $data->daya_rem_s2_l;
        $ext->alatuji_gayapengereman3kiri = $data->daya_rem_s3_l;
        $ext->alatuji_gayapengereman4kiri = $data->daya_rem_s4_l;
        $ext->alatuji_gayapengereman5kiri = "0";
        $ext->alatuji_gayapengereman6kiri = "0";
        $ext->alatuji_gayapengereman7kiri = "0";
        $ext->alatuji_gayapengereman8kiri = "0";
        $ext->alatuji_gayapengereman9kiri = "0";
        $ext->alatuji_gayapengereman10kiri = "0";
        $ext->alatuji_gayapengereman11kiri = "0";
        $ext->alatuji_gayapengereman12kiri = "0";
        $ext->alatuji_gayapengeremanparkirkiri = $data->daya_rem_parkir_l;

        // TOTAL GAYA REM LEFT & RIGHT
        $ext->alatuji_remutamatotalgayapengereman =
            ($data->daya_rem_s1_l + $data->daya_rem_s1_r) +
            ($data->daya_rem_s2_l + $data->daya_rem_s2_r) +
            ($data->daya_rem_s3_l + $data->daya_rem_s3_r) +
            ($data->daya_rem_s4_l + $data->daya_rem_s4_r);
        $ext->alatuji_remparkirtotalgayapengereman =
            $data->daya_rem_parkir_l + $data->daya_rem_parkir_r;

        // BERAT SUMBU

        $ext->berat_sumbu1 = $sumbu->berat_sumbu_1 ?? "0";
        $ext->berat_sumbu2 = $sumbu->berat_sumbu_2 ?? "0";
        $ext->berat_sumbu3 = $sumbu->berat_sumbu_3 ?? "0";
        $ext->berat_sumbu4 = $sumbu->berat_sumbu_4 ?? "0";
        $ext->berat_sumbu5 = "0";
        $ext->berat_sumbu6 = "0";
        $ext->berat_sumbu7 = "0";
        $ext->berat_sumbu8 = "0";
        $ext->berat_sumbu9 = "0";
        $ext->berat_sumbu10 = "0";
        $ext->berat_sumbu11 = "0";
        $ext->berat_sumbu12 = "0";

        // EMISI
        $ext->alatuji_emisiasapbahanbakarsolar = $data->emisi_diesel ?? 0;
        $ext->alatuji_emisicobahanbakarbensin = $data->emisi_bensin_co ?? 0;
        $ext->alatuji_emisihcbahanbakarbensin = $data->emisi_bensin_hc ?? 0;

        // GAYA REM PARKIR TANGAN
        $ext->alatuji_gayaremparkirtangan = 0;
        $ext->alatuji_gayaremparkirkaki = 0;
        $ext->jaraksumbu4_5 = "0";

        $ext->alatuji_alatpemantulcahayatambahan_kuning = "0";
        $ext->alatuji_alatpemantulcahayatambahan_putih = "0";
        $ext->alatuji_alatpemantulcahayatambahan_merah = "0";

        // PENGUJI - dari DataUser
        $penguji = DataUser::where('job_name', 'Penguji')->first();
        $ext->idpetugasuji = $penguji ? $penguji->user_id : $penguji_id;

        // Process and save photos as blob
        self::processFotos($data, $ext);

        $ext->save();
    }
}
