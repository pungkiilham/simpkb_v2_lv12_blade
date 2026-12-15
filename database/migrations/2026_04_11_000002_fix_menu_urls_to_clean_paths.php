<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Koreksi URL menu ke URL bersih (tanpa query param) per controller yang sudah dipisah.
     * - /listpengujian atau /listpengujian?group=PENGUJIAN  → /listpengujian
     * - /listrekom atau /listpengujian?group=REKOM          → /listrekom
     * - /listcetakulang atau /listpengujian?group=CETAK_ULANG → /listcetakulang
     * Entry menu lama (listnumpang, listmutasi, listperubahan) dibiarkan karena sudah inactive.
     */
    public function up(): void
    {
        if (!Schema::hasTable('ms_menu')) {
            return;
        }

        $corrections = [
            '/listpengujian?group=PENGUJIAN'      => '/listpengujian',
            '/listpengujian?group=REKOM'           => '/listrekom',
            '/listpengujian?group=CETAK_ULANG'     => '/listcetakulang',
            // clean up jika ada sisa dari migration sebelumnya
            '/listpengujian?group=NUMPANG_KELUAR'  => '/listnumpang',
            '/listpengujian?group=MUTASI'           => '/listmutasi',
            '/listpengujian?group=PERUBAHAN'        => '/listperubahan',
        ];

        foreach ($corrections as $from => $to) {
            DB::table('ms_menu')->where('url', $from)->update(['url' => $to]);
        }
    }

    public function down(): void
    {
        // tidak perlu rollback karena ini koreksi data
    }
};
