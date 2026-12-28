<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FotoMentah extends Model
{
    use HasFactory;

    protected $table = 'fotomentah';
    protected $primaryKey = 'idx';
    public $timestamps = false;

    public static function store($data)
    {
        try {
            \Log::info('FotoMentah::store called', [
                'nouji' => $data->kendaraans->nomor_uji ?? 'null',
                'foto_depan' => $data->foto_depan ?? 'null',
                'foto_belakang' => $data->foto_belakang ?? 'null',
                'foto_kanan' => $data->foto_kanan ?? 'null',
                'foto_kiri' => $data->foto_kiri ?? 'null'
            ]);

            $foto = FotoMentah::where(['nouji' => $data->kendaraans->nomor_uji])->first();
            if (!isset($foto))
                $foto = new FotoMentah();

            $foto->nouji = $data->kendaraans->nomor_uji;
            // Stempel uuid pengujian terakhir — dipakai alur batal-verifikasi
            // menghapus foto mentah pengujian tsb (28 Des 2026).
            $foto->pengujian_id = $data->id ?? null;

            // Only process photos if they exist and are valid URLs/paths
            if (!empty($data->foto_depan)) {
                try {
                    \Log::info('Processing foto_depan...');

                    // Convert storage path to actual file path
                    $filePath = self::getActualFilePath($data->foto_depan);

                    if (file_exists($filePath)) {
                        $content = file_get_contents($filePath);
                        if ($content !== false) {
                            $foto->fotodepanmentah = $content;
                            \Log::info('foto_depan processed successfully');
                        } else {
                            \Log::warning('foto_depan: file_get_contents returned false');
                        }
                    } else {
                        \Log::warning('foto_depan: file not found at path: ' . $filePath);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to get foto_depan content: ' . $e->getMessage());
                }
            }

            if (!empty($data->foto_belakang)) {
                try {
                    \Log::info('Processing foto_belakang...');

                    // Convert storage path to actual file path
                    $filePath = self::getActualFilePath($data->foto_belakang);

                    if (file_exists($filePath)) {
                        $content = file_get_contents($filePath);
                        if ($content !== false) {
                            $foto->fotobelakangmentah = $content;
                            \Log::info('foto_belakang processed successfully');
                        } else {
                            \Log::warning('foto_belakang: file_get_contents returned false');
                        }
                    } else {
                        \Log::warning('foto_belakang: file not found at path: ' . $filePath);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to get foto_belakang content: ' . $e->getMessage());
                }
            }

            if (!empty($data->foto_kanan)) {
                try {
                    \Log::info('Processing foto_kanan...');

                    // Convert storage path to actual file path
                    $filePath = self::getActualFilePath($data->foto_kanan);

                    if (file_exists($filePath)) {
                        $content = file_get_contents($filePath);
                        if ($content !== false) {
                            $foto->fotokananmentah = $content;
                            \Log::info('foto_kanan processed successfully');
                        } else {
                            \Log::warning('foto_kanan: file_get_contents returned false');
                        }
                    } else {
                        \Log::warning('foto_kanan: file not found at path: ' . $filePath);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to get foto_kanan content: ' . $e->getMessage());
                }
            }

            if (!empty($data->foto_kiri)) {
                try {
                    \Log::info('Processing foto_kiri...');

                    // Convert storage path to actual file path
                    $filePath = self::getActualFilePath($data->foto_kiri);

                    if (file_exists($filePath)) {
                        $content = file_get_contents($filePath);
                        if ($content !== false) {
                            $foto->fotokirimentah = $content;
                            \Log::info('foto_kiri processed successfully');
                        } else {
                            \Log::warning('foto_kiri: file_get_contents returned false');
                        }
                    } else {
                        \Log::warning('foto_kiri: file not found at path: ' . $filePath);
                    }
                } catch (\Exception $e) {
                    \Log::warning('Failed to get foto_kiri content: ' . $e->getMessage());
                }
            }

            $foto->save();
            \Log::info('FotoMentah::store completed successfully');
        } catch (\Exception $e) {
            \Log::error('Error in FotoMentah::store', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    public static function put($data)
    {
        try {
            \Log::info('FotoMentah::put called', [
                'nouji' => $data->kendaraans->nomor_uji ?? 'null',
                'foto_depan' => $data->foto_depan ?? 'null',
                'foto_belakang' => $data->foto_belakang ?? 'null',
                'foto_kanan' => $data->foto_kanan ?? 'null',
                'foto_kiri' => $data->foto_kiri ?? 'null'
            ]);

            $foto = FotoMentah::where(['nouji' => $data->kendaraans->nomor_uji])->first();
            if (!isset($foto))
                $foto = new FotoMentah();

            if (isset($foto)) {
                $foto->nouji = $data->kendaraans->nomor_uji;
                // Stempel uuid pengujian terakhir (28 Des 2026) — lihat store().
                $foto->pengujian_id = $data->id ?? null;

                // Only process photos if they exist and are valid URLs/paths
                if (!empty($data->foto_depan)) {
                    try {
                        \Log::info('Processing foto_depan...');

                        // Convert storage path to actual file path
                        $filePath = self::getActualFilePath($data->foto_depan);

                        if (file_exists($filePath)) {
                            $content = file_get_contents($filePath);
                            if ($content !== false) {
                                $foto->fotodepanmentah = $content;
                                \Log::info('foto_depan processed successfully');
                            } else {
                                \Log::warning('foto_depan: file_get_contents returned false');
                            }
                        } else {
                            \Log::warning('foto_depan: file not found at path: ' . $filePath);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to get foto_depan content: ' . $e->getMessage());
                    }
                }

                if (!empty($data->foto_belakang)) {
                    try {
                        \Log::info('Processing foto_belakang...');

                        // Convert storage path to actual file path
                        $filePath = self::getActualFilePath($data->foto_belakang);

                        if (file_exists($filePath)) {
                            $content = file_get_contents($filePath);
                            if ($content !== false) {
                                $foto->fotobelakangmentah = $content;
                                \Log::info('foto_belakang processed successfully');
                            } else {
                                \Log::warning('foto_belakang: file_get_contents returned false');
                            }
                        } else {
                            \Log::warning('foto_belakang: file not found at path: ' . $filePath);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to get foto_belakang content in put: ' . $e->getMessage());
                    }
                }

                if (!empty($data->foto_kanan)) {
                    try {
                        \Log::info('Processing foto_kanan...');

                        // Convert storage path to actual file path
                        $filePath = self::getActualFilePath($data->foto_kanan);

                        if (file_exists($filePath)) {
                            $content = file_get_contents($filePath);
                            if ($content !== false) {
                                $foto->fotokananmentah = $content;
                                \Log::info('foto_kanan processed successfully');
                            } else {
                                \Log::warning('foto_kanan: file_get_contents returned false');
                            }
                        } else {
                            \Log::warning('foto_kanan: file not found at path: ' . $filePath);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to get foto_kanan content in put: ' . $e->getMessage());
                    }
                }

                if (!empty($data->foto_kiri)) {
                    try {
                        \Log::info('Processing foto_kiri...');

                        // Convert storage path to actual file path
                        $filePath = self::getActualFilePath($data->foto_kiri);

                        if (file_exists($filePath)) {
                            $content = file_get_contents($filePath);
                            if ($content !== false) {
                                $foto->fotokirimentah = $content;
                                \Log::info('foto_kiri processed successfully');
                            } else {
                                \Log::warning('foto_kiri: file_get_contents returned false');
                            }
                        } else {
                            \Log::warning('foto_kiri: file not found at path: ' . $filePath);
                        }
                    } catch (\Exception $e) {
                        \Log::warning('Failed to get foto_kiri content in put: ' . $e->getMessage());
                    }
                }
                $foto->save();
                \Log::info('FotoMentah::put completed successfully');
            }
        } catch (\Exception $e) {
            \Log::error('Error in FotoMentah::put', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            throw $e;
        }
    }

    /**
     * Convert storage path to actual file system path
     */
    private static function getActualFilePath($storagePath)
    {
        // Remove 'storage/' prefix if exists and convert to public storage path
        $path = str_replace('storage/', '', $storagePath);

        // Return the full path to the file in Laravel's public storage
        return storage_path('app/public/' . $path);
    }
}
