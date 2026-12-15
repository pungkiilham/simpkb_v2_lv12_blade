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
        if (!Schema::hasTable('jenis_pemiliks')) {
            if (!Schema::hasTable('jenis_pemiliks')) {
                Schema::create('jenis_pemiliks', function (Blueprint $table) {
                    $table->increments('id');
                    $table->string('name', 200);
                    $table->tinyInteger('active')->default(1);
                    $table->timestamps();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_pemiliks');
    }
};
