<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

/**
 * Mengisi/memperbarui baris `fotomentah` (BLOB foto) dari file storage,
 * DI LUAR request web (kebijakan owner 18 Des 2026 — "Opsi A"):
 * verifikasi/sync hanya update status + datapengujian (cepat), lalu job ini
 * menyusul mengisi fotomentah yang dibaca BLUE dari tabel.
 *
 * Dijalankan oleh cron per menit:
 *   php artisan queue:work database --queue=syncfoto --stop-when-empty --max-time=50
 * Antrian dipisah ('syncfoto') supaya job WA (queue default) tidak ikut terkirim
 * selagi fitur WA ON HOLD.
 *
 * Idempoten: FotoMentah::store melakukan upsert berdasarkan nouji.
 * Aman terhadap purge file storage oleh owner: bila file hilang, atribut BLOB
 * yang sudah ada dipertahankan (baris lama dimuat dulu, field tidak ditimpa null).
 */
class SyncFotoMentahJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $tries = 3;

    public int $timeout = 120;

    public function __construct(public string $pengujianId)
    {
        $this->onQueue('syncfoto');
    }

    public function handle(): void
    {
        $t0 = microtime(true);

        $data = \App\Models\Pengujian::with([
            'kendaraan',
            'pendaftaran.jenisPengujian',
            'pendaftaran.jenisKendaraan',
        ])->find($this->pengujianId);

        if (!$data) {
            \Log::info('SyncFotoMentahJob: pengujian tidak ditemukan, skip', [
                'pengujian_id' => $this->pengujianId,
            ]);
            return;
        }

        if (!$data->kendaraan) {
            \Log::warning('SyncFotoMentahJob: kendaraan tidak ada, skip', [
                'pengujian_id' => $this->pengujianId,
            ]);
            return;
        }

        // Alias yang dibaca FotoMentah::store (pola sama dengan controller).
        $data->kendaraans = $data->kendaraan;
        $data->pendaftarans = $data->pendaftaran;

        \App\Models\FotoMentah::store($data);

        \Log::info('SyncFotoMentahJob completed', [
            'pengujian_id' => $this->pengujianId,
            'nouji' => $data->kendaraan->nomor_uji ?? null,
            'ms' => (int) round((microtime(true) - $t0) * 1000),
        ]);
    }
}
