<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Log resource server per menit (monitor:sample via cron) — histori grafik
 * Monitor Server. Retensi 90 hari (prune otomatis di command).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('server_monitor_logs', function (Blueprint $t) {
            $t->id();
            $t->dateTime('sampled_at')->index();
            $t->decimal('cpu_pct', 5, 2)->nullable();
            $t->decimal('ram_pct', 5, 2)->nullable();
            $t->unsignedInteger('ram_used_mb')->nullable();
            $t->decimal('disk_pct', 5, 2)->nullable();
            $t->decimal('load1', 6, 2)->nullable();
            $t->unsignedInteger('sessions')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_monitor_logs');
    }
};
