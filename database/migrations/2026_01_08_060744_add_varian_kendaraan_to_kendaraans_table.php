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
        Schema::table('kendaraans', function (Blueprint $table) {
            if (!Schema::hasColumn('kendaraans', 'varian_kendaraan')) {
                $table->string('varian_kendaraan', 100)->nullable()->after('tipe')->comment('Diisi dari DataVarianType.vehicle_varian_type_name');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kendaraans', function (Blueprint $table) {
            if (Schema::hasColumn('kendaraans', 'varian_kendaraan')) {
                $table->dropColumn('varian_kendaraan');
            }
        });
    }
};
