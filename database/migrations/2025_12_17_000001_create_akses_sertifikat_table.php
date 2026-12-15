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
        if (!Schema::hasTable('akses_sertifikat')) {
            Schema::create('akses_sertifikat', function (Blueprint $table) {
                $table->bigIncrements('idx');
                $table->string('nouji', 255)->unique('akses_sertifikat_nouji');
                $table->string('kodewilayah', 255);
                $table->integer('counter')->default(0);
                $table->longText('signature')->nullable();
                $table->string('created_at', 14)->nullable();
                $table->string('updated_at', 14)->nullable();

                $table->unique('idx', 'idx_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akses_sertifikat');
    }
};
