<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Queue extends Model
{
    use HasFactory;

    protected $fillable = [
        'pendaftaran_id',
        'jenis_pengujian_id',
        'type',
        'queue_number',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'called_at' => 'datetime',
    ];

    // Relations
    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class, 'pendaftaran_id');
    }

    public function jenisPengujian()
    {
        return $this->belongsTo(JenisPengujian::class, 'jenis_pengujian_id');
    }

    /**
     * Generate next queue number for specific type and date
     */
    public static function generateQueueNumber($jenisPengujianId)
    {
        // Get jenis pengujian with loket
        $jenisPengujian = JenisPengujian::with('loket')->find($jenisPengujianId);

        if (!$jenisPengujian || !$jenisPengujian->loket) {
            throw new \Exception('Jenis pengujian atau loket tidak ditemukan');
        }

        $prefix = $jenisPengujian->loket->prefix;
        $today = Carbon::now()->format('Y-m-d');

        // Get last queue number for today with same prefix
        $lastQueue = self::where('type', $prefix)
            ->whereDate('created_at', $today)
            ->orderBy('id', 'desc')
            ->first();

        $nextNumber = 1;
        if ($lastQueue) {
            // Extract number from queue_number (e.g., A001 -> 001 -> 1)
            $lastNumber = intval(substr($lastQueue->queue_number, 1));
            $nextNumber = $lastNumber + 1;
        }

        // Format with leading zeros
        $queueNumber = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return [
            'type' => $prefix,
            'queue_number' => $queueNumber,
            'jenis_pengujian_id' => $jenisPengujianId
        ];
    }
}
