<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('wa_vehicle_reminders')) {
            Schema::create('wa_vehicle_reminders', function (Blueprint $table) {
                $table->id();
                $table->string('kendaraan_id', 36);
                $table->unsignedBigInteger('template_id');
                $table->string('template_code', 100);
                $table->string('reminder_type', 50);
                $table->string('nomor_wa', 50);
                $table->date('tanggal_mati_uji');
                $table->dateTime('scheduled_at')->nullable();
                $table->dateTime('sent_at')->nullable();
                $table->string('status', 20)->default('pending');
                $table->unsignedInteger('attempt_count')->default(0);
                $table->text('message_rendered')->nullable();
                $table->text('last_error')->nullable();
                $table->timestamps();

                $table->unique(['kendaraan_id', 'reminder_type'], 'wa_vehicle_reminders_unique_once');
                $table->index(['status', 'scheduled_at']);
                $table->index('template_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('wa_vehicle_reminders');
    }
};
