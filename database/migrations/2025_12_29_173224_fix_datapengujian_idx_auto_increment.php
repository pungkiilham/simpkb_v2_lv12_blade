<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Pastikan kolom idx adalah auto increment
        DB::statement('ALTER TABLE `datapengujian` MODIFY COLUMN `idx` BIGINT(20) NOT NULL AUTO_INCREMENT');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Kembalikan ke non-auto increment jika diperlukan rollback
        DB::statement('ALTER TABLE `datapengujian` MODIFY COLUMN `idx` BIGINT(20) NOT NULL');
    }
};
