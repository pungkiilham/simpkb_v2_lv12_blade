<?php

namespace App\Console\Commands;

use App\Models\MemoFile;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Purge lampiran memo yang due date-nya sudah lewat 3 bulan (kebijakan owner
 * 26 Des 2026): file dihapus dari disk 'local', baris memo_files tetap dengan
 * dihapus_pada terisi (jejak audit). Baris memo TETAP ada (historis).
 * Idempoten (file yang sudah di-purge di-skip).
 * Cron staging: 20 3 * * * cd /var/www/simpkb_v21 && php artisan memo:purge-lampiran
 */
class PurgeLampiranMemo extends Command
{
    protected $signature = 'memo:purge-lampiran';

    protected $description = 'Hapus lampiran memo yang due date-nya lewat 3 bulan (retensi internal)';

    public function handle(): int
    {
        $batas = now()->subMonths(3)->toDateString();

        $files = MemoFile::whereNull('dihapus_pada')
            ->whereHas('memo', fn ($q) => $q->whereDate('due_date', '<', $batas))
            ->get();

        $n = 0;
        foreach ($files as $file) {
            if (Storage::disk('local')->exists($file->path)) {
                Storage::disk('local')->delete($file->path);
            }
            $file->update(['dihapus_pada' => now()]);
            $n++;
        }

        $this->info("memo:purge-lampiran: {$n} lampiran dihapus (due < {$batas}).");

        return self::SUCCESS;
    }
}
