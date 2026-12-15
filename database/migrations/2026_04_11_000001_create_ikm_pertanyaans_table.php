<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('ikm_pertanyaans')) {
            Schema::create('ikm_pertanyaans', function (Blueprint $table) {
                $table->id();
                $table->text('pertanyaan');
                $table->enum('tipe', ['emoji_rating', 'text'])->default('emoji_rating');
                $table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
                $table->unsignedSmallInteger('urutan')->default(0);
                $table->timestamps();
            });

            // Seed default questions dari survey yang sudah ada
            DB::table('ikm_pertanyaans')->insertOrIgnore([
                ['pertanyaan' => 'Bagaimana kecepatan pelayanan yang diberikan?', 'tipe' => 'emoji_rating', 'status' => 'aktif', 'urutan' => 1, 'created_at' => now(), 'updated_at' => now()],
                ['pertanyaan' => 'Bagaimana keramahan petugas dalam melayani?', 'tipe' => 'emoji_rating', 'status' => 'aktif', 'urutan' => 2, 'created_at' => now(), 'updated_at' => now()],
                ['pertanyaan' => 'Bagaimana kebersihan fasilitas yang tersedia?', 'tipe' => 'emoji_rating', 'status' => 'aktif', 'urutan' => 3, 'created_at' => now(), 'updated_at' => now()],
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('ikm_pertanyaans');
    }
};
