<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('survey_responses', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('no_telepon')->nullable();
            $table->unsignedTinyInteger('kecepatan_pelayanan'); // 1–4
            $table->unsignedTinyInteger('keramahan_petugas');
            $table->unsignedTinyInteger('kebersihan_fasilitas');
            $table->text('saran_masukan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('survey_responses');
    }
};
