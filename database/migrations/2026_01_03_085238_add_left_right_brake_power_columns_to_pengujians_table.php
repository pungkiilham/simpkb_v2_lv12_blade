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
            // Tambah kolom daya rem parkir hanya jika belum ada
            if (!Schema::hasColumn('pengujians', 'daya_rem_sumbu_parkir')) {
                $table->string('daya_rem_sumbu_parkir', 50)->nullable();
            }
            
            // Tambah kolom daya rem left & right untuk setiap sumbu
            $table->decimal('daya_rem_s1_l', 10, 2)->nullable();
            $table->decimal('daya_rem_s1_r', 10, 2)->nullable();
            $table->decimal('daya_rem_s2_l', 10, 2)->nullable();
            $table->decimal('daya_rem_s2_r', 10, 2)->nullable();
            $table->decimal('daya_rem_s3_l', 10, 2)->nullable();
            $table->decimal('daya_rem_s3_r', 10, 2)->nullable();
            $table->decimal('daya_rem_s4_l', 10, 2)->nullable();
            $table->decimal('daya_rem_s4_r', 10, 2)->nullable();
            $table->decimal('daya_rem_parkir_l', 10, 2)->nullable();
            $table->decimal('daya_rem_parkir_r', 10, 2)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengujians', function (Blueprint $table) {
            $table->dropColumn([
                'daya_rem_sumbu_parkir',
                'daya_rem_s1_l',
                'daya_rem_s1_r',
                'daya_rem_s2_l',
                'daya_rem_s2_r',
                'daya_rem_s3_l',
                'daya_rem_s3_r',
                'daya_rem_s4_l',
                'daya_rem_s4_r',
                'daya_rem_parkir_l',
                'daya_rem_parkir_r',
            ]);
        });
    }
};
