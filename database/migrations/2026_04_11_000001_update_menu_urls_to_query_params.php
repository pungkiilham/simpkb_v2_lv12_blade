<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Update menu URLs dari alias redirect ke URL langsung dengan query param,
     * agar sidebar active detection bisa mencocokkan URL dengan benar.
     */
    public function up(): void
    {
        if (!Schema::hasTable('ms_menu')) {
            return;
        }

        $updates = [
            '/listpengujian'  => '/listpengujian?group=PENGUJIAN',
            '/listnumpang'    => '/listpengujian?group=NUMPANG_KELUAR',
            '/listmutasi'     => '/listpengujian?group=MUTASI',
            '/listperubahan'  => '/listpengujian?group=PERUBAHAN',
            '/listrekom'      => '/listpengujian?group=REKOM',
            '/listcetakulang' => '/listpengujian?group=CETAK_ULANG',
        ];

        foreach ($updates as $old => $new) {
            DB::table('ms_menu')->where('url', $old)->update(['url' => $new]);
        }
    }

    /**
     * Kembalikan URL ke alias redirect semula.
     */
    public function down(): void
    {
        if (!Schema::hasTable('ms_menu')) {
            return;
        }

        $reverts = [
            '/listpengujian?group=PENGUJIAN'      => '/listpengujian',
            '/listpengujian?group=NUMPANG_KELUAR' => '/listnumpang',
            '/listpengujian?group=MUTASI'          => '/listmutasi',
            '/listpengujian?group=PERUBAHAN'       => '/listperubahan',
            '/listpengujian?group=REKOM'           => '/listrekom',
            '/listpengujian?group=CETAK_ULANG'     => '/listcetakulang',
        ];

        foreach ($reverts as $old => $new) {
            DB::table('ms_menu')->where('url', $old)->update(['url' => $new]);
        }
    }
};
