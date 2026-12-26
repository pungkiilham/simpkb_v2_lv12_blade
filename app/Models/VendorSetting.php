<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Crypt;

class VendorSetting extends Model
{
    protected $fillable = [
        'rangka_base_url',
        'rangka_username',
        'rangka_password',
        'rangka_is_connected',
        'srut_base_url',
        'srut_api_token',
        'srut_is_connected',
        'sync_internal_endpoint',
        'sync_secret_key',
        'sync_is_connected',
        'last_sync_at',
        'last_global_sync_at',
        // Jam Kerja & Auto-logout (26 Des 2026 — dipindah dari config .env ke
        // Vendor Settings; config/jamkerja.php tetap fallback + kecuali_role)
        'jam_kerja_aktif',
        'hari_kerja',
        'jam_kerja_mulai',
        'jam_kerja_selesai',
        'masa_sesi',
    ];

    protected $casts = [
        'rangka_is_connected' => 'boolean',
        'srut_is_connected' => 'boolean',
        'sync_is_connected' => 'boolean',
        'last_sync_at' => 'datetime',
        'last_global_sync_at' => 'datetime',
        'jam_kerja_aktif' => 'boolean',
        'hari_kerja' => 'array', // 0=Minggu..6=Sabtu; null = semua hari
        'masa_sesi' => 'integer',
    ];

    /**
     * Encrypt sensitive data before saving
     */
    public function setRangkaPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['rangka_password'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt password when accessed
     */
    public function getRangkaPasswordAttribute($value)
    {
        if ($value) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    /**
     * Encrypt secret key before saving
     */
    public function setSyncSecretKeyAttribute($value)
    {
        if ($value) {
            $this->attributes['sync_secret_key'] = Crypt::encryptString($value);
        }
    }

    /**
     * Decrypt secret key when accessed
     */
    public function getSyncSecretKeyAttribute($value)
    {
        if ($value) {
            try {
                return Crypt::decryptString($value);
            } catch (\Exception $e) {
                return null;
            }
        }
        return null;
    }

    /**
     * Get or create singleton instance
     */
    public static function getSettings()
    {
        return self::firstOrCreate([]);
    }
}
