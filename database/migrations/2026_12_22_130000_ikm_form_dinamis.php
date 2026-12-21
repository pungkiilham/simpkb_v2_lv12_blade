<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * IKM ala Google Form (keputusan owner 22 Des 2026):
 * - ikm_pertanyaans += opsi (JSON, pilihan ganda), wajib (required);
 *   enum tipe diperluas: emoji_rating | skala (1-5) | pilihan_ganda | text | paragraf.
 * - Tabel baru survey_jawabans: 1 baris per (response, pertanyaan) — jawaban dinamis.
 * - survey_responses: 3 kolom skor lama jadi nullable (data lama tetap tersimpan,
 *   data baru masuk ke survey_jawabans).
 * - Backfill jawaban lama → survey_jawabans (cocok kata kunci pertanyaan + saran).
 * - Seed pertanyaan "saran & masukan" (paragraf, tidak wajib) bila belum ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1) Kolom baru + perluas enum tipe
        Schema::table('ikm_pertanyaans', function (Blueprint $t) {
            if (!Schema::hasColumn('ikm_pertanyaans', 'opsi')) {
                $t->json('opsi')->nullable()->after('tipe');
            }
            if (!Schema::hasColumn('ikm_pertanyaans', 'wajib')) {
                $t->boolean('wajib')->default(true)->after('opsi');
            }
        });
        DB::statement("ALTER TABLE ikm_pertanyaans MODIFY tipe ENUM('emoji_rating','skala','pilihan_ganda','text','paragraf') NOT NULL DEFAULT 'emoji_rating'");

        // 2) Tabel jawaban dinamis
        if (!Schema::hasTable('survey_jawabans')) {
            Schema::create('survey_jawabans', function (Blueprint $t) {
                $t->id();
                $t->foreignId('survey_response_id')->constrained('survey_responses')->cascadeOnDelete();
                $t->foreignId('ikm_pertanyaan_id')->nullable()->constrained('ikm_pertanyaans')->nullOnDelete();
                $t->unsignedTinyInteger('jawaban_nilai')->nullable();
                $t->text('jawaban_teks')->nullable();
                $t->timestamps();
                $t->index(['survey_response_id', 'ikm_pertanyaan_id']);
            });
        }

        // 3) Kolom skor lama → nullable
        Schema::table('survey_responses', function (Blueprint $t) {
            $t->unsignedTinyInteger('kecepatan_pelayanan')->nullable()->change();
            $t->unsignedTinyInteger('keramahan_petugas')->nullable()->change();
            $t->unsignedTinyInteger('kebersihan_fasilitas')->nullable()->change();
        });

        // 4) Seed pertanyaan saran (paragraf, tidak wajib) bila belum ada
        $adaSaran = DB::table('ikm_pertanyaans')
            ->where('pertanyaan', 'like', '%saran dan masukan%')->exists();
        if (!$adaSaran) {
            $maxUrut = (int) DB::table('ikm_pertanyaans')->max('urutan');
            DB::table('ikm_pertanyaans')->insert([
                'pertanyaan' => 'Apa saran dan masukan Anda untuk peningkatan layanan kami?',
                'tipe' => 'paragraf',
                'opsi' => null,
                'wajib' => 0,
                'status' => 'aktif',
                'urutan' => $maxUrut + 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        // 5) Backfill jawaban lama (idempotent: skip response yang sudah punya jawaban)
        $pertanyaans = DB::table('ikm_pertanyaans')->orderBy('urutan')->get(['id', 'pertanyaan', 'tipe']);
        $cari = function (string $kata) use ($pertanyaans) {
            return $pertanyaans->first(fn ($p) => str_contains(mb_strtolower($p->pertanyaan), $kata));
        };
        $map = [
            $cari('kecepatan')?->id => 'kecepatan_pelayanan',
            $cari('keramahan')?->id => 'keramahan_petugas',
            $cari('kebersihan')?->id => 'kebersihan_fasilitas',
        ];
        $map = array_filter($map);
        $pTeks = $pertanyaans->first(fn ($p) => in_array($p->tipe, ['paragraf', 'text'], true))?->id;

        foreach (DB::table('survey_responses')->orderBy('id')->get() as $r) {
            if (DB::table('survey_jawabans')->where('survey_response_id', $r->id)->exists()) {
                continue;
            }
            foreach ($map as $pid => $kolom) {
                if (is_null($r->$kolom)) {
                    continue;
                }
                DB::table('survey_jawabans')->insert([
                    'survey_response_id' => $r->id,
                    'ikm_pertanyaan_id' => $pid,
                    'jawaban_nilai' => (int) $r->$kolom,
                    'jawaban_teks' => null,
                    'created_at' => $r->created_at ?? now(),
                    'updated_at' => now(),
                ]);
            }
            if ($pTeks && !is_null($r->saran_masukan) && trim((string) $r->saran_masukan) !== '') {
                DB::table('survey_jawabans')->insert([
                    'survey_response_id' => $r->id,
                    'ikm_pertanyaan_id' => $pTeks,
                    'jawaban_nilai' => null,
                    'jawaban_teks' => (string) $r->saran_masukan,
                    'created_at' => $r->created_at ?? now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_jawabans');
        Schema::table('ikm_pertanyaans', function (Blueprint $t) {
            if (Schema::hasColumn('ikm_pertanyaans', 'opsi')) {
                $t->dropColumn('opsi');
            }
            if (Schema::hasColumn('ikm_pertanyaans', 'wajib')) {
                $t->dropColumn('wajib');
            }
        });
        DB::statement("ALTER TABLE ikm_pertanyaans MODIFY tipe ENUM('emoji_rating','text') NOT NULL DEFAULT 'emoji_rating'");
        // Catatan: down() tidak mengembalikan NOT NULL pada survey_responses
        // (data baru bisa berisi null di kolom tersebut).
    }
};
