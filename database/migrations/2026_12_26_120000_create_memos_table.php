<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Memo Internal (26 Des 2026) — catatan internal DISHUB Kota Batu.
 *
 * Keputusan owner:
 * - Dilihat SEMUA role (login); CRUD hanya vendor/superadmin/admin/verifikator
 *   (ditegakkan via menuPrivilege menu 41 + privileges per role — migrasi 120100).
 * - Setiap memo: due date + lampiran (file, disk LOCAL/private — internal).
 * - Lampiran dihapus OTOMATIS 3 bulan setelah due date (command memo:purge-lampiran,
 *   cron harian) — baris memo tetap, kolom lampiran dinull + lampiran_dihapus_pada.
 * - Ditugaskan ke satu user (nullable = tanpa tugas spesifik / untuk semua).
 * - Badge prioritas: penting | kritis.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('memos', function (Blueprint $t) {
            $t->id();
            $t->string('judul', 200);
            $t->text('isi');
            $t->string('prioritas', 20)->default('penting'); // penting | kritis
            // users.id = INT UNSIGNED (bukan bigint) — foreignId() = unsignedBigInteger
            // → FK incompatible (MySQL 3780). Pakai unsignedInteger + foreign() eksplisit.
            $t->unsignedInteger('ditugaskan_ke')->nullable();
            $t->unsignedInteger('dibuat_oleh');
            $t->foreign('ditugaskan_ke')->references('id')->on('users')->nullOnDelete();
            $t->foreign('dibuat_oleh')->references('id')->on('users');
            $t->date('due_date');
            $t->string('lampiran_path')->nullable();       // disk 'local' (storage/app/private)
            $t->string('lampiran_nama', 255)->nullable();  // nama asli utk unduhan
            $t->unsignedBigInteger('lampiran_size')->nullable();
            $t->timestamp('lampiran_dihapus_pada')->nullable(); // audit purge otomatis
            $t->timestamps();

            $t->index(['prioritas', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('memos');
    }
};
