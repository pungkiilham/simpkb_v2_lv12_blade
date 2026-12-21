<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('consumable_items', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->string('kode')->unique();
            $t->string('nama');
            $t->string('kategori')->nullable();
            $t->string('satuan')->default('pcs');
            $t->integer('stok')->default(0);        // saldo berjalan
            $t->integer('stok_awal')->default(0);
            $t->integer('stok_min')->default(0);
            $t->decimal('harga_satuan', 15, 2)->nullable();
            $t->string('lokasi')->nullable();
            $t->date('kadaluarsa')->nullable();
            $t->text('catatan')->nullable();
            $t->timestamps();
            $t->softDeletes();
        });

        Schema::create('consumable_mutations', function (Blueprint $t) {
            $t->uuid('id')->primary();
            $t->uuid('consumable_item_id');
            $t->string('tipe'); // masuk | keluar | koreksi
            $t->integer('qty');
            $t->integer('stok_sesudah');
            $t->unsignedInteger('user_id')->nullable();
            $t->foreign('user_id')->references('id')->on('users')->nullOnDelete();
            $t->date('tanggal');
            $t->string('catatan')->nullable();
            $t->timestamps();
            $t->index('consumable_item_id');
            $t->foreign('consumable_item_id')->references('id')->on('consumable_items')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('consumable_mutations');
        Schema::dropIfExists('consumable_items');
    }
};
