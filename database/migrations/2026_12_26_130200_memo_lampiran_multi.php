<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Memo Internal rev-2 (26 Des 2026): LAMPIRAN MAJEMUK — tabel memo_files
 * (menggantikan kolom lampirantunggal di memos). File tetap di disk 'local'
 * (storage/app/private); purge otomatis 3 bulan setelah due date men-set
 * dihapus_pada per file (baris file tetap = jejak audit, memo tetap).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('memo_files')) {
            // TANPA FK level DB (alasan sama memo_users: int memo_id vs bigint
            // memos.id = 3780 di ALTER; cascade via MemoController::destroy).
            Schema::create('memo_files', function (Blueprint $t) {
                $t->id();
                $t->unsignedInteger('memo_id');
                $t->string('path');                        // memo_attachments/xxx.ext (disk local)
                $t->string('nama', 255);                   // nama asli utk unduhan
                $t->unsignedBigInteger('size')->nullable();
                $t->timestamp('dihapus_pada')->nullable(); // audit purge otomatis
                $t->timestamps();
                $t->index('memo_id');
            });
        }

        // Migrasi data lampiran tunggal lama (bila ada)
        foreach (DB::table('memos')->whereNotNull('lampiran_path')->get() as $m) {
            $ada = DB::table('memo_files')->where('path', $m->lampiran_path)->exists();
            if (!$ada) {
                DB::table('memo_files')->insert([
                    'memo_id' => $m->id,
                    'path' => $m->lampiran_path,
                    'nama' => $m->lampiran_nama,
                    'size' => $m->lampiran_size,
                    'dihapus_pada' => $m->lampiran_dihapus_pada,
                    'created_at' => $m->created_at ?? now(),
                    'updated_at' => now(),
                ]);
            }
        }

        // Drop kolom lampiran tunggal
        Schema::table('memos', function (Blueprint $t) {
            foreach (['lampiran_path', 'lampiran_nama', 'lampiran_size', 'lampiran_dihapus_pada'] as $col) {
                if (Schema::hasColumn('memos', $col)) {
                    $t->dropColumn($col);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (!Schema::hasColumn('memos', 'lampiran_path')) {
                $t->string('lampiran_path')->nullable()->after('due_date');
                $t->string('lampiran_nama', 255)->nullable()->after('lampiran_path');
                $t->unsignedBigInteger('lampiran_size')->nullable()->after('lampiran_nama');
                $t->timestamp('lampiran_dihapus_pada')->nullable()->after('lampiran_size');
            }
        });
        // Backfill best-effort: file aktif pertama per memo
        foreach (DB::table('memo_files')->whereNull('dihapus_pada')->get() as $f) {
            $ada = DB::table('memos')->where('id', $f->memo_id)->whereNotNull('lampiran_path')->exists();
            if (!$ada) {
                DB::table('memos')->where('id', $f->memo_id)->update([
                    'lampiran_path' => $f->path,
                    'lampiran_nama' => $f->nama,
                    'lampiran_size' => $f->size,
                ]);
            }
        }
        Schema::dropIfExists('memo_files');
    }
};
