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
        Schema::create('vendor_settings', function (Blueprint $table) {
            $table->id();
            
            // API No. Rangka Configuration
            $table->string('rangka_base_url')->nullable()->comment('Base URL for No. Rangka API');
            $table->string('rangka_username')->nullable()->comment('Username for No. Rangka API');
            $table->string('rangka_password')->nullable()->comment('Encrypted password for No. Rangka API');
            $table->boolean('rangka_is_connected')->default(false)->comment('Connection status');
            
            // API No. SRUT Configuration
            $table->string('srut_base_url')->nullable()->comment('Base URL for No. SRUT API');
            $table->text('srut_api_token')->nullable()->comment('API Token for No. SRUT API');
            $table->boolean('srut_is_connected')->default(false)->comment('Connection status');
            
            // Sync DB Lokal x Kementrian Configuration
            $table->string('sync_internal_endpoint')->nullable()->comment('Internal endpoint for DB sync');
            $table->string('sync_secret_key')->nullable()->comment('Encrypted secret key for DB sync');
            $table->boolean('sync_is_connected')->default(false)->comment('Connection status');
            
            $table->timestamp('last_sync_at')->nullable()->comment('Last successful sync timestamp');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vendor_settings');
    }
};
