<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('whats_app_templates')) {
            Schema::table('whats_app_templates', function (Blueprint $table) {
                if (!Schema::hasColumn('whats_app_templates', 'template_type')) {
                    $table->string('template_type', 50)->nullable()->after('fitur');
                }
                if (!Schema::hasColumn('whats_app_templates', 'reminder_days_before')) {
                    $table->unsignedInteger('reminder_days_before')->nullable()->after('template_type');
                }
                if (!Schema::hasColumn('whats_app_templates', 'remind_once')) {
                    $table->boolean('remind_once')->default(true)->after('reminder_days_before');
                }
                if (!Schema::hasColumn('whats_app_templates', 'sort_order')) {
                    $table->unsignedInteger('sort_order')->default(0)->after('remind_once');
                }
            });

            DB::table('whats_app_templates')->updateOrInsert(
                ['code' => 'REMINDER_MENDEKATI_MATI_UJI'],
                [
                    'fitur' => 'Pengingat Uji Berkala',
                    'template_type' => 'EXPIRING_SOON',
                    'reminder_days_before' => 10,
                    'remind_once' => 1,
                    'sort_order' => 1,
                    'content' => 'Yth. Bapak/Ibu {nama}, kami informasikan kendaraan dengan nomor {nomor_kendaraan} akan mendekati batas masa uji pada tanggal {tanggal_mati_uji}. Mohon berkenan menjadwalkan uji kendaraan secepatnya agar operasional tetap aman dan sesuai ketentuan. Terima kasih.',
                    'is_active' => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );

            DB::table('whats_app_templates')->updateOrInsert(
                ['code' => 'REMINDER_SUDAH_MATI_UJI'],
                [
                    'fitur' => 'Pengingat Uji Kedaluwarsa',
                    'template_type' => 'EXPIRED',
                    'reminder_days_before' => null,
                    'remind_once' => 1,
                    'sort_order' => 2,
                    'content' => 'Yth. Bapak/Ibu {nama}, kami informasikan kendaraan dengan nomor {nomor_kendaraan} telah melewati masa berlaku uji pada tanggal {tanggal_mati_uji}. Mohon segera melakukan uji kendaraan agar kendaraan dapat kembali beroperasi sesuai ketentuan. Terima kasih atas perhatian dan kerja samanya.',
                    'is_active' => 1,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('whats_app_templates')) {
            Schema::table('whats_app_templates', function (Blueprint $table) {
                if (Schema::hasColumn('whats_app_templates', 'template_type')) {
                    $table->dropColumn('template_type');
                }
                if (Schema::hasColumn('whats_app_templates', 'reminder_days_before')) {
                    $table->dropColumn('reminder_days_before');
                }
                if (Schema::hasColumn('whats_app_templates', 'remind_once')) {
                    $table->dropColumn('remind_once');
                }
                if (Schema::hasColumn('whats_app_templates', 'sort_order')) {
                    $table->dropColumn('sort_order');
                }
            });
        }
    }
};
