<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Galeri foto aset: sampai 10 foto per aset (keputusan owner 21 Des 2026),
 * masing-masing dikompres+resize <=600px saat upload.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('asset_photos', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('asset_id');
            $t->string('path');
            $t->integer('position')->default(0);
            $t->timestamps();
            $t->index('asset_id');
            $t->foreign('asset_id')->references('id')->on('assets')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_photos');
    }
};
