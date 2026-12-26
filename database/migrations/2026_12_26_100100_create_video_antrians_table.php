<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Playlist video layar antrian (/antrian) — 26 Des 2026.
 * Vendor dapat menambah lewat link (YouTube / URL video) atau upload file
 * (mp4/webm). Diputar bergantian di halaman display; kosong = video default lama.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('video_antrians', function (Blueprint $table) {
            $table->id();
            $table->enum('tipe', ['link', 'upload']);
            $table->text('url')->nullable();          // tipe link
            $table->string('file_path')->nullable();  // tipe upload (relatif disk public)
            $table->string('judul')->nullable();
            $table->boolean('aktif')->default(true);
            $table->integer('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('video_antrians');
    }
};
