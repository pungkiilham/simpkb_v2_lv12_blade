<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class SyncLog extends Model
{
    protected $fillable = [
        'table_name',
        'status',
        'message',
        'inserted',
        'updated',
        'failed',
        'total',
        'synced_at',
    ];

    protected $casts = [
        'synced_at' => 'datetime',
    ];

    /**
     * Get last sync for specific table
     */
    public static function getLastSync(string $tableName): ?self
    {
        return self::where('table_name', $tableName)
            ->orderBy('synced_at', 'desc')
            ->first();
    }

    /**
     * Get all last syncs for multiple tables
     */
    public static function getLastSyncs(array $tableNames): array
    {
        $logs = self::whereIn('table_name', $tableNames)
            ->orderBy('synced_at', 'desc')
            ->get()
            ->groupBy('table_name')
            ->map(function ($group) {
                return $group->first();
            });

        $result = [];
        foreach ($tableNames as $tableName) {
            $log = $logs->get($tableName);
            $result[$tableName] = $log ? [
                'synced_at' => $log->synced_at->format('Y-m-d H:i:s'),
                'synced_at_human' => $log->synced_at->diffForHumans(),
                'status' => $log->status,
                'message' => $log->message,
                'inserted' => $log->inserted,
                'updated' => $log->updated,
                'failed' => $log->failed,
                'total' => $log->total,
            ] : null;
        }

        return $result;
    }

    /**
     * Create sync log
     */
    public static function createLog(
        string $tableName,
        string $status,
        string $message,
        int $inserted = 0,
        int $updated = 0,
        int $failed = 0,
        int $total = 0
    ): self {
        return self::create([
            'table_name' => $tableName,
            'status' => $status,
            'message' => $message,
            'inserted' => $inserted,
            'updated' => $updated,
            'failed' => $failed,
            'total' => $total,
            'synced_at' => now(),
        ]);
    }
}
