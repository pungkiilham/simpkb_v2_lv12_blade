<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->string('pendaftaran_id', 36)->nullable();
            $table->integer('jenis_pengujian_id', false, true)->length(11)->nullable();
            $table->string('type', 1); // A atau B (prefix dari loket)
            $table->string('queue_number'); // contoh A001, B002
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // Add indexes for better performance
            $table->index(['type', 'created_at']);
            $table->index('queue_number');

            // Foreign key constraints
            $table->foreign('pendaftaran_id')->references('id')->on('pendaftarans')->onDelete('cascade');
            $table->foreign('jenis_pengujian_id')->references('id')->on('jenis_pengujians')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
