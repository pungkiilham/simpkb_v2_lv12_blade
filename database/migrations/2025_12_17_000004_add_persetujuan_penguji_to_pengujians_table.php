<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pengujians', function (Blueprint $table) {
            if (!Schema::hasColumn('pengujians', 'persetujuan_penguji')) {
                $table->json('persetujuan_penguji')->nullable()->after('pic_verifikator');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengujians', function (Blueprint $table) {
            if (Schema::hasColumn('pengujians', 'persetujuan_penguji')) {
                $table->dropColumn('persetujuan_penguji');
            }
        });
    }
};
