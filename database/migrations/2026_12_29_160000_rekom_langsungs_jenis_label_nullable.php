<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Rekom Langsung rev-2 fix (29 Des 2026): kolom jenis_label WAJIB nullable —
 * aksi 'cek' (dok 2.13) tidak punya jenis layanan. Migration 140000 sempat
 * terlewat membuat kolom ini, sehingga insert log aksi cek gagal diam-diam
 * (caught -> warning "Column 'jenis_label' cannot be null"). Idempoten.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('rekom_langsungs')) {
            return;
        }
        DB::statement('ALTER TABLE rekom_langsungs MODIFY jenis_label VARCHAR(50) NULL');
    }

    public function down(): void
    {
        // Tidak dikembalikan — nullable adalah desain rev-2.
    }
};