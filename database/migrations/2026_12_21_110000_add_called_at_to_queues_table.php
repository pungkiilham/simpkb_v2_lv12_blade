<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom called_at pada queues = waktu nomor dipanggil (keputusan owner
 * 21 Des 2026: panggil dari halaman terpadu, display tahu nomor yang
 * sedang dipanggil, bukan sekadar "aktif terakhir").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('queues', function (Blueprint $t) {
            if (!Schema::hasColumn('queues', 'called_at')) {
                $t->timestamp('called_at')->nullable()->after('is_active');
            }
        });
    }

    public function down(): void
    {
        Schema::table('queues', function (Blueprint $t) {
            if (Schema::hasColumn('queues', 'called_at')) {
                $t->dropColumn('called_at');
            }
        });
    }
};
