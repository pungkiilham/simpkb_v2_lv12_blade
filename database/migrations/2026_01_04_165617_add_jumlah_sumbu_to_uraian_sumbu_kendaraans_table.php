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
        Schema::table('uraian_sumbu_kendaraans', function (Blueprint $table) {
            if (!Schema::hasColumn('uraian_sumbu_kendaraans', 'jumlah_sumbu')) {
                $table->string('jumlah_sumbu', 50)->nullable()->after('kendaraan_id');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uraian_sumbu_kendaraans', function (Blueprint $table) {
            if (Schema::hasColumn('uraian_sumbu_kendaraans', 'jumlah_sumbu')) {
                $table->dropColumn('jumlah_sumbu');
            }
        });
    }
};
