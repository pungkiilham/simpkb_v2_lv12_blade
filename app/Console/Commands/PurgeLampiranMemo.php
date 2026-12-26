<?php

namespace App\Console\Commands;

use App\Models\Memo;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/**
 * Purge lampiran memo yang due date-nya sudah lewat 3 bulan (kebijakan owner
 * 26 Des 2026): file dihapus dari disk 'local', kolom lampiran dinull,
 * lampiran_dihapus_pada dicatat (audit). Baris memo TETAP ada (isi/judul
 * historical). Jalankan harian via cron:
 *   20 3 * * * cd /var/www/simpkb_v21 && php artisan memo:purge-lampiran
 */
class PurgeLampiranMemo extends Command
{
    protected $signature = 'memo:purge-lampiran';

    protected $description = 'Hapus lampiran memo yang due date-nya lewat 3 bulan (retensi internal)';

    public function handle(): int
    {
        $batas = now()->subMonths(3)->toDateString();

        $memos = Memo::whereNotNull('lampiran_path')
            ->whereDate('due_date', '<', $batas)
            ->get();

        $n = 0;
        foreach ($memos as $memo) {
            if (Storage::disk('local')->exists($memo->lampiran_path)) {
                Storage::disk('local')->delete($memo->lampiran_path);
            }
            $memo->update([
                'lampiran_path' => null,
                'lampiran_nama' => null,
                'lampiran_size' => null,
                'lampiran_dihapus_pada' => now(),
            ]);
            $n++;
        }

        $this->info("memo:purge-lampiran: {$n} lampiran dihapus (due < {$batas}).");

        return self::SUCCESS;
    }
}
