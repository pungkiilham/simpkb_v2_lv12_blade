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
        if (Schema::hasTable('pengujians') && !Schema::hasColumn('pengujians', 'kemenhub_lastexam_result')) {
            Schema::table('pengujians', function (Blueprint $table) {
                $table->json('kemenhub_lastexam_result')->nullable()->after('keterangan_tidak_lulus');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('pengujians') && Schema::hasColumn('pengujians', 'kemenhub_lastexam_result')) {
            Schema::table('pengujians', function (Blueprint $table) {
                $table->dropColumn('kemenhub_lastexam_result');
            });
        }
    }
};
