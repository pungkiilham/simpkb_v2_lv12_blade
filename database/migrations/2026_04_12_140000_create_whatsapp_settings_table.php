<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('whatsapp_settings')) {
            Schema::create('whatsapp_settings', function (Blueprint $table) {
                $table->id();
                $table->string('msisdn', 20)->nullable();
                $table->text('bearer_token')->nullable();
                $table->string('basic_password')->default('ThisIsPassword');
                $table->boolean('is_connected')->default(false);
                $table->string('last_status_message')->nullable();
                $table->timestamp('last_checked_at')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_settings');
    }
};
