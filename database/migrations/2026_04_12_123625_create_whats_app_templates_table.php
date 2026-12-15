<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('whats_app_templates', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique()->comment('Kode Template');
            $table->string('fitur')->comment('Fitur/Tipe Template');
            $table->longText('content')->comment('Isi Template Pesan');
            $table->integer('usage_count')->default(0)->comment('Jumlah penggunaan');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->index('fitur');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('whats_app_templates');
    }
};
