<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLog extends Model
{
    protected $table = 'activity_logs';

    protected $fillable = [
        'user_id',
        'user_name',
        'aksi',
        'keterangan',
        'ip_address',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Helper statis untuk mencatat aktivitas.
     */
    public static function catat(string $aksi, ?string $keterangan = null): void
    {
        $user = Auth::user();

        static::create([
            'user_id'    => $user?->id,
            'user_name'  => $user?->nama_lengkap ?? $user?->username ?? 'Guest',
            'aksi'       => $aksi,
            'keterangan' => $keterangan,
            'ip_address' => Request::ip(),
        ]);
    }
}
