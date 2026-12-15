<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('kode_wilayahs')) {
            Schema::create('kode_wilayahs', function (Blueprint $table) {
                $table->increments('id');
                $table->string('kode', 10)->unique();
                $table->string('nama', 200);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kode_wilayahs');
    }
};
