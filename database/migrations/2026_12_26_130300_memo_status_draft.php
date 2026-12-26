<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Memo Internal rev-2 (26 Des 2026): STATUS DRAFT — "nanti akan disimpan di
 * draft" (permintaan owner). Memo baru default DRAFT; terbit manual via form
 * (status: draft | terbit). Draft hanya terlihat pembuat + role yg boleh edit
 * (menuPrivilege 41 edit); viewer biasa hanya melihat yg terbit.
 * Memo lama (sebelum fitur ini) = terbit (perilaku lama: langsung terlihat).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (!Schema::hasColumn('memos', 'status')) {
                $t->string('status', 10)->default('draft')->after('prioritas');
                $t->index('status');
            }
        });
        DB::table('memos')->update(['status' => 'terbit']);
    }

    public function down(): void
    {
        Schema::table('memos', function (Blueprint $t) {
            if (Schema::hasColumn('memos', 'status')) {
                $t->dropColumn('status');
            }
        });
    }
};
