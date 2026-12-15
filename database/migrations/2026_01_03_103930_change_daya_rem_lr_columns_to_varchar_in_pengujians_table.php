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
            // Ubah tipe data kolom daya rem L/R dari decimal ke varchar
            $table->string('daya_rem_s1_l', 50)->nullable()->change();
            $table->string('daya_rem_s1_r', 50)->nullable()->change();
            $table->string('daya_rem_s2_l', 50)->nullable()->change();
            $table->string('daya_rem_s2_r', 50)->nullable()->change();
            $table->string('daya_rem_s3_l', 50)->nullable()->change();
            $table->string('daya_rem_s3_r', 50)->nullable()->change();
            $table->string('daya_rem_s4_l', 50)->nullable()->change();
            $table->string('daya_rem_s4_r', 50)->nullable()->change();
            $table->string('daya_rem_parkir_l', 50)->nullable()->change();
            $table->string('daya_rem_parkir_r', 50)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pengujians', function (Blueprint $table) {
            // Kembalikan ke tipe decimal
            $table->decimal('daya_rem_s1_l', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s1_r', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s2_l', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s2_r', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s3_l', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s3_r', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s4_l', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_s4_r', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_parkir_l', 10, 2)->nullable()->change();
            $table->decimal('daya_rem_parkir_r', 10, 2)->nullable()->change();
        });
    }
};
