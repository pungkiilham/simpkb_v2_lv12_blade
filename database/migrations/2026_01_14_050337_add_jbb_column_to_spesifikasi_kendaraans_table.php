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
        Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
            if (!Schema::hasColumn('spesifikasi_kendaraans', 'jbb')) {
                $table->decimal('jbb', 10, 2)->nullable()->after('kapasitas_berdiri');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
            if (Schema::hasColumn('spesifikasi_kendaraans', 'jbb')) {
                $table->dropColumn('jbb');
            }
        });
    }
};
