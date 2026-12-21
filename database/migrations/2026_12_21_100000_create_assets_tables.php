<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assets', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('kode_inventaris')->unique();
            $t->string('nama');
            $t->string('kategori')->nullable();
            $t->string('merek')->nullable();
            $t->string('tipe')->nullable();
            $t->string('no_seri')->nullable();
            $t->string('lokasi')->nullable();
            $t->date('tanggal_perolehan')->nullable();
            $t->decimal('harga_perolehan', 15, 2)->nullable();
            $t->string('kondisi')->default('baek'); // baek | kurang | rusak | hilang
            $t->string('status')->default('aktif'); // aktif | servis | pensiun
            // users.id di project ini INT UNSIGNED (bukan bigint) -> FK harus unsignedInteger
            $t->unsignedInteger('custodian_id')->nullable();
            $t->foreign('custodian_id')->references('id')->on('users')->nullOnDelete();
            $t->string('foto')->nullable();
            $t->text('catatan')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('asset_histories', function (Blueprint $t) {
            $t->id();
            $t->uuid('asset_id');
            $t->string('aksi'); // created | updated | deleted | restored
            $t->json('snapshot')->nullable();
            $t->unsignedInteger('user_id')->nullable();
            $t->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $t->timestamps();
            $t->index(['asset_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('asset_histories');
        Schema::dropIfExists('assets');
    }
};
