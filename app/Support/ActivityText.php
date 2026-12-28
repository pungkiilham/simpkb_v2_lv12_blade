<?php

namespace App\Support;

use App\Models\Kendaraan;
use App\Models\Pendaftaran;
use App\Models\Pengujian;
use App\Models\Queue;
use Illuminate\Database\Eloquent\Model;

/**
 * Teks aktivitas yang mudah dibaca user (25 Des 2026).
 *
 * Observer audit dulu mencatat bahasa mesin: "Pengujian diubah (id: <uuid>).
 * Field berubah: hasil_pengujian, pic_verifikator." — sekarang:
 * - referensi record kendaraan/pengujian/pendaftaran/antrean -> "Nopol (No. Uji X)"
 * - nama kolom -> label sesuai form ("Hasil Pengujian", "Verifikator", ...)
 * - perubahan terbaru ikut nilai lama -> baru yang disingkat.
 *
 * humanizeCollection() juga mengubah log LAMA (36rb+ baris existing) saat
 * ditampilkan (in-memory, tanpa menulis ulang DB).
 */
class ActivityText
{
    /** class_basename model => label Indonesia */
    public const MODEL_LABELS = [
        'Kendaraan'   => 'Kendaraan',
        'Pendaftaran' => 'Pendaftaran',
        'Pengujian'   => 'Pengujian',
        'Queue'       => 'Antrean',
    ];

    /** nama kolom => label sesuai form (fallback: ucwords + spasi) */
    private const FIELD_LABELS = [
        // Kendaraan
        'nomor_uji' => 'Nomor Uji',
        'nomor_kendaraan' => 'Nopol',
        'nama_pemilik' => 'Nama Pemilik',
        'jenis_pemilik_id' => 'Jenis Pemilik',
        'jenis_identitas' => 'Jenis Identitas',
        'nomor_identitas' => 'Nomor Identitas (KTP/NPWP)',
        'tempat_lahir' => 'Tempat Lahir',
        'tanggal_lahir' => 'Tanggal Lahir',
        'jenis_kelamin' => 'Jenis Kelamin',
        'alamat_pemilik' => 'Alamat Pemilik',
        'rt' => 'RT',
        'rw' => 'RW',
        'kelurahan' => 'Kelurahan',
        'kecamatan' => 'Kecamatan',
        'kabupaten' => 'Kabupaten/Asal',
        'provinsi' => 'Provinsi',
        'awal_pakai' => 'Awal Pakai',
        'tahun' => 'Tahun Pembuatan',
        'nomor_mesin' => 'Nomor Mesin',
        'nomor_rangka' => 'Nomor Rangka',
        'nomor_wa' => 'Nomor WhatsApp',
        'jenis_kendaraan_id' => 'Jenis Kendaraan',
        'keterangan_jenis_kendaraan' => 'Keterangan Jenis Kendaraan',
        'status' => 'Status',
        'merk' => 'Merk',
        'tipe' => 'Tipe',
        'nama_importir' => 'Nama Importir',
        'tanggal_uji' => 'Tanggal Uji',
        'tanggal_mati_uji' => 'Tanggal Mati Uji',
        'active' => 'Aktif',
        // Pengujian
        'hasil_pengujian' => 'Hasil Pengujian',
        'pic_verifikator' => 'Verifikator',
        'data_pengujian_idx' => 'Indeks Data Pengujian',
        'hasil_pra_uji' => 'Hasil Pra Uji',
        'pic_pra_uji' => 'PIC Pra Uji',
        'keterangan_tidak_lulus_pra_uji' => 'Keterangan Tidak Lulus Pra Uji',
        'hasil_uji_emisi' => 'Hasil Uji Emisi',
        'pic_uji_emisi' => 'PIC Uji Emisi',
        'keterangan_tidak_lulus_uji_emisi' => 'Keterangan Tidak Lulus Uji Emisi',
        'hasil_uji_pit_lift' => 'Hasil Uji Pit Lift',
        'pic_uji_pit_lift' => 'PIC Uji Pit Lift',
        'hasil_uji_lampu' => 'Hasil Uji Lampu',
        'pic_uji_lampu' => 'PIC Uji Lampu',
        'hasil_uji_rem' => 'Hasil Uji Rem',
        'pic_uji_rem' => 'PIC Uji Rem',
        'hasil_uji_kuncup' => 'Hasil Uji Kuncup',
        'pic_uji_kuncup' => 'PIC Uji Kuncup',
        'hasil_uji_speedo' => 'Hasil Uji Speedo',
        'pic_uji_speedo' => 'PIC Uji Speedo',
        'keterangan_tidak_lulus' => 'Keterangan Tidak Lulus',
        'nomor_bap_tidak_lulus' => 'Nomor BAP Tidak Lulus',
        // Pendaftaran / Queue
        'kendaraan_id' => 'Kendaraan',
        'pendaftaran_id' => 'Pendaftaran',
        'jenis_pengujian_id' => 'Jenis Pengujian',
        'is_active' => 'Aktif',
        'called_at' => 'Waktu Dipanggil',
        'queue_number' => 'Nomor Antrean',
        'tanggal' => 'Tanggal',
    ];

    public static function fieldLabel(string $field): string
    {
        return self::FIELD_LABELS[$field] ?? ucwords(str_replace('_', ' ', $field));
    }

    public static function modelLabel(string|Model $model): string
    {
        $base = $model instanceof Model ? class_basename($model) : $model;

        return self::MODEL_LABELS[$base] ?? $base;
    }

    /**
     * Referensi record utk user: "Nopol (No. Uji X)". Null bila tak ditemukan.
     * Kendaraan = dirinya; Pengujian/Pendaftaran = kendaraannya;
     * Queue = kendaraan lewat pendaftaran.
     */
    public static function vehicleRefFor(Model $model): ?string
    {
        $kendaraan = match (class_basename($model)) {
            'Kendaraan'   => $model,
            'Pengujian'   => $model->kendaraan ?? Kendaraan::find($model->kendaraan_id),
            'Pendaftaran' => $model->kendaraan ?? null,
            'Queue'       => $model->pendaftaran?->kendaraan,
            default       => null,
        };

        if (!$kendaraan instanceof Kendaraan) {
            return null;
        }

        $nopol = $kendaraan->nomor_kendaraan ?: '-';
        $nouji = $kendaraan->nomor_uji ?: '-';

        return $nopol . ' (No. Uji ' . $nouji . ')';
    }

    public static function humanValue(mixed $v): string
    {
        if ($v === null || $v === '') {
            return '(kosong)';
        }
        if (is_bool($v)) {
            return $v ? 'Ya' : 'Tidak';
        }
        // Array cast (mis. Pengujian::persetujuan_penguji / kemenhub_lastexam_result)
        // dan object: JANGAN di-(string) langsung — "Array to string conversion"
        // bikin ErrorException (insiden 28 Des 2026: observer audit 500 saat approval).
        if (is_array($v)) {
            $v = json_encode($v, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        } elseif (is_object($v)) {
            $v = method_exists($v, '__toString') ? (string) $v : json_encode($v, JSON_UNESCAPED_UNICODE);
        }
        $s = (string) $v;

        return mb_strlen($s) > 60 ? mb_substr($s, 0, 60) . '…' : $s;
    }

    // ===== builder untuk observer (log baru) =====

    public static function buildCreated(Model $model): string
    {
        $label = self::modelLabel($model);
        $ref = self::vehicleRefFor($model);

        return $ref
            ? $label . ' baru dibuat — ' . $ref . '.'
            : $label . ' baru dibuat (id: ' . $model->getKey() . ').';
    }

    /** Null bila tidak ada perubahan nyata (updated_at saja). */
    public static function buildUpdated(Model $model): ?string
    {
        // getChanges() = [field => nilai BARU]; nilai lama dari getOriginal().
        $changes = $model->getChanges();
        unset($changes['updated_at']);

        if (empty($changes)) {
            return null;
        }

        $parts = [];
        foreach ($changes as $field => $new) {
            $old = $model->getOriginal($field);
            $parts[] = self::fieldLabel((string) $field) . ': '
                . self::humanValue($old) . ' → ' . self::humanValue($new);
        }

        $label = self::modelLabel($model);
        $ref = self::vehicleRefFor($model);
        $who = $ref ?? '(id: ' . $model->getKey() . ')';

        return $label . ' ' . $who . ' diubah — ' . implode('; ', $parts) . '.';
    }

    public static function buildDeleted(Model $model): string
    {
        $label = self::modelLabel($model);
        $ref = self::vehicleRefFor($model);

        return $ref
            ? $label . ' ' . $ref . ' dihapus.'
            : $label . ' dihapus (id: ' . $model->getKey() . ').';
    }

    // ===== humanize log LAMA saat ditampilkan (in-memory) =====

    /**
     * Ubah keterangan log lama ("Kendaraan diubah (id: <uuid>). Field berubah:
     * a, b.") jadi bahasa user + label aksi Queue→Antrean. Mutasi atribut
     * model di memori saja (TIDAK disimpan ke DB).
     */
    public static function humanizeCollection($logs): void
    {
        $pat = '/^([A-Z]\w+) (?:baru )?(diubah|dibuat|dihapus) \(id: ([^)]+)\)(?:\. Field berubah: (.+?))?\s*\.?$/';

        // Kumpulkan id per model utk lookup massal
        $need = [];
        $rows = [];
        foreach ($logs as $i => $log) {
            $m = [];
            if (!preg_match($pat, (string) $log->keterangan, $m)) {
                continue;
            }
            $rows[$i] = $m;
            $need[$m[1]][$m[3]] = true;
        }

        $refs = self::resolveRefs($need);

        foreach ($rows as $i => $m) {
            // Group: 1=model, 2=verb, 3=id, 4=field list
            $verb = $m[2];
            $id = $m[3];
            $fields = $m[4] ?? null;
            $label = self::MODEL_LABELS[$m[1]] ?? $m[1];
            $ref = $refs[$m[1]][$id] ?? null;
            $who = $ref ?? '(id: ' . $id . ')';

            if ($verb === 'diubah') {
                $fieldTxt = '';
                if (!empty($fields)) {
                    $labels = array_map(
                        fn($f) => self::fieldLabel(trim($f)),
                        explode(',', $fields)
                    );
                    $fieldTxt = ' — Field: ' . implode('; ', $labels) . '.';
                }
                $logs[$i]->keterangan = $label . ' ' . $who . ' diubah.' . $fieldTxt;
            } elseif ($verb === 'dibuat') {
                $logs[$i]->keterangan = $ref
                    ? $label . ' baru dibuat — ' . $ref . '.'
                    : $label . ' baru dibuat (id: ' . $id . ').';
            } else { // dihapus
                $logs[$i]->keterangan = $ref
                    ? $label . ' ' . $who . ' dihapus.'
                    : $label . ' dihapus (id: ' . $id . ').';
            }
        }

        // Aksi: Queue -> Antrean (konsisten dgn log baru)
        foreach ($logs as $log) {
            if (str_contains((string) $log->aksi, 'Queue')) {
                $log->aksi = str_replace('Queue', 'Antrean', $log->aksi);
            }
        }
    }

    /**
     * Lookup massal id -> "Nopol (No. Uji X)" per model.
     * @return array<string, array<string, string>> [model => [id => ref]]
     */
    private static function resolveRefs(array $need): array
    {
        $refs = [];

        // Kendaraan langsung
        if (!empty($need['Kendaraan'])) {
            $ids = array_keys($need['Kendaraan']);
            foreach (Kendaraan::whereIn('id', $ids)->get(['id', 'nomor_kendaraan', 'nomor_uji']) as $k) {
                $refs['Kendaraan'][$k->id] = $k->nomor_kendaraan . ' (No. Uji ' . $k->nomor_uji . ')';
            }
        }

        // Pengujian & Pendaftaran -> kendaraan_id -> kendaraans
        foreach (['Pengujian' => Pengujian::class, 'Pendaftaran' => Pendaftaran::class] as $modelName => $cls) {
            if (empty($need[$modelName])) {
                continue;
            }
            $ids = array_keys($need[$modelName]);
            $rows = $cls::whereIn('id', $ids)->get(['id', 'kendaraan_id']);
            $kdIds = $rows->pluck('kendaraan_id')->filter()->unique()->values();
            $kds = $kdIds->isNotEmpty()
                ? Kendaraan::whereIn('id', $kdIds)->get(['id', 'nomor_kendaraan', 'nomor_uji'])->keyBy('id')
                : collect();
            foreach ($rows as $r) {
                $k = $kds->get($r->kendaraan_id);
                if ($k) {
                    $refs[$modelName][$r->id] = $k->nomor_kendaraan . ' (No. Uji ' . $k->nomor_uji . ')';
                }
            }
        }

        // Queue -> pendaftaran -> kendaraans
        if (!empty($need['Queue'])) {
            $ids = array_keys($need['Queue']);
            $qs = Queue::whereIn('id', $ids)->get(['id', 'pendaftaran_id']);
            $pdIds = $qs->pluck('pendaftaran_id')->filter()->unique()->values();
            $pds = $pdIds->isNotEmpty()
                ? Pendaftaran::whereIn('id', $pdIds)->get(['id', 'kendaraan_id'])->keyBy('id')
                : collect();
            $kdIds = $pds->pluck('kendaraan_id')->filter()->unique()->values();
            $kds = $kdIds->isNotEmpty()
                ? Kendaraan::whereIn('id', $kdIds)->get(['id', 'nomor_kendaraan', 'nomor_uji'])->keyBy('id')
                : collect();
            foreach ($qs as $q) {
                $k = $kds->get($pds->get($q->pendaftaran_id)?->kendaraan_id);
                if ($k) {
                    $refs['Queue'][$q->id] = $k->nomor_kendaraan . ' (No. Uji ' . $k->nomor_uji . ')';
                }
            }
        }

        return $refs;
    }
}
