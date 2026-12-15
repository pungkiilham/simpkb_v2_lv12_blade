<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('datapengujian', function (Blueprint $table) {
            // Cek apakah kolom sudah ada sebelum menambahkan
            if (!Schema::hasColumn('datapengujian', 'cetaksukses')) {
                $table->tinyInteger('cetaksukses')->default(1)->after('vcode');
            }
            
            if (!Schema::hasColumn('datapengujian', 'tgl_registrasikendaraan')) {
                $table->dateTime('tgl_registrasikendaraan')->nullable()->after('cetaksukses');
            }
            
            if (!Schema::hasColumn('datapengujian', 'nosuratkehilangan')) {
                $table->string('nosuratkehilangan', 100)->nullable()->after('tgl_registrasikendaraan');
            }
            
            if (!Schema::hasColumn('datapengujian', 'subjenis_kendaraan')) {
                $table->string('subjenis_kendaraan', 100)->nullable()->after('nosuratkehilangan');
            }
            
            if (!Schema::hasColumn('datapengujian', 'vehicle_type_id')) {
                $table->integer('vehicle_type_id')->nullable()->after('subjenis_kendaraan');
            }
            
            if (!Schema::hasColumn('datapengujian', 'vehicle_sub_id')) {
                $table->integer('vehicle_sub_id')->nullable()->after('vehicle_type_id');
            }
            
            if (!Schema::hasColumn('datapengujian', 'vehicle_varian_type_id')) {
                $table->integer('vehicle_varian_type_id')->nullable()->after('vehicle_sub_id');
            }
            
            if (!Schema::hasColumn('datapengujian', 'vehicle_varian_id')) {
                $table->integer('vehicle_varian_id')->nullable()->after('vehicle_varian_type_id');
            }
            
            if (!Schema::hasColumn('datapengujian', 'fuel_id')) {
                $table->integer('fuel_id')->nullable()->after('vehicle_varian_id');
            }
            
            // Berat sumbu 1-12
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu1')) {
                $table->string('berat_sumbu1', 100)->nullable()->after('fuel_id');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu2')) {
                $table->string('berat_sumbu2', 100)->nullable()->after('berat_sumbu1');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu3')) {
                $table->string('berat_sumbu3', 100)->nullable()->after('berat_sumbu2');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu4')) {
                $table->string('berat_sumbu4', 100)->nullable()->after('berat_sumbu3');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu5')) {
                $table->string('berat_sumbu5', 100)->nullable()->after('berat_sumbu4');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu6')) {
                $table->string('berat_sumbu6', 100)->nullable()->after('berat_sumbu5');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu7')) {
                $table->string('berat_sumbu7', 100)->nullable()->after('berat_sumbu6');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu8')) {
                $table->string('berat_sumbu8', 100)->nullable()->after('berat_sumbu7');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu9')) {
                $table->string('berat_sumbu9', 100)->nullable()->after('berat_sumbu8');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu10')) {
                $table->string('berat_sumbu10', 100)->nullable()->after('berat_sumbu9');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu11')) {
                $table->string('berat_sumbu11', 100)->nullable()->after('berat_sumbu10');
            }
            if (!Schema::hasColumn('datapengujian', 'berat_sumbu12')) {
                $table->string('berat_sumbu12', 100)->nullable()->after('berat_sumbu11');
            }
            
            // Alat uji tambahan
            if (!Schema::hasColumn('datapengujian', 'alatuji_remparkirtotalgayapengereman')) {
                $table->string('alatuji_remparkirtotalgayapengereman', 100)->nullable()->after('berat_sumbu12');
            }
            
            // Selisih gaya pengereman 1-12
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman1')) {
                $table->integer('alatuji_selisihgayapengereman1')->nullable()->after('alatuji_remparkirtotalgayapengereman');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman2')) {
                $table->integer('alatuji_selisihgayapengereman2')->nullable()->after('alatuji_selisihgayapengereman1');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman3')) {
                $table->integer('alatuji_selisihgayapengereman3')->nullable()->after('alatuji_selisihgayapengereman2');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman4')) {
                $table->integer('alatuji_selisihgayapengereman4')->nullable()->after('alatuji_selisihgayapengereman3');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman5')) {
                $table->integer('alatuji_selisihgayapengereman5')->nullable()->after('alatuji_selisihgayapengereman4');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman6')) {
                $table->integer('alatuji_selisihgayapengereman6')->nullable()->after('alatuji_selisihgayapengereman5');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman7')) {
                $table->integer('alatuji_selisihgayapengereman7')->nullable()->after('alatuji_selisihgayapengereman6');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman8')) {
                $table->integer('alatuji_selisihgayapengereman8')->nullable()->after('alatuji_selisihgayapengereman7');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman9')) {
                $table->integer('alatuji_selisihgayapengereman9')->nullable()->after('alatuji_selisihgayapengereman8');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman10')) {
                $table->integer('alatuji_selisihgayapengereman10')->nullable()->after('alatuji_selisihgayapengereman9');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman11')) {
                $table->integer('alatuji_selisihgayapengereman11')->nullable()->after('alatuji_selisihgayapengereman10');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_selisihgayapengereman12')) {
                $table->integer('alatuji_selisihgayapengereman12')->nullable()->after('alatuji_selisihgayapengereman11');
            }
            
            // Alat pemantul cahaya tambahan
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_kuningsudut5')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_kuningsudut5')->nullable()->after('alatuji_selisihgayapengereman12');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_kuningsudut30')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_kuningsudut30')->nullable()->after('alatuji_alatpemantulcahayatambahan_kuningsudut5');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_kuningsudut40')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_kuningsudut40')->nullable()->after('alatuji_alatpemantulcahayatambahan_kuningsudut30');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_kuningsudut60')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_kuningsudut60')->nullable()->after('alatuji_alatpemantulcahayatambahan_kuningsudut40');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_putihsudut5')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_putihsudut5')->nullable()->after('alatuji_alatpemantulcahayatambahan_kuningsudut60');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_putihsudut30')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_putihsudut30')->nullable()->after('alatuji_alatpemantulcahayatambahan_putihsudut5');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_putihsudut40')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_putihsudut40')->nullable()->after('alatuji_alatpemantulcahayatambahan_putihsudut30');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_putihsudut60')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_putihsudut60')->nullable()->after('alatuji_alatpemantulcahayatambahan_putihsudut40');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_merahsudut5')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_merahsudut5')->nullable()->after('alatuji_alatpemantulcahayatambahan_putihsudut60');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_merahsudut20')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_merahsudut20')->nullable()->after('alatuji_alatpemantulcahayatambahan_merahsudut5');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_merahsudut30')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_merahsudut30')->nullable()->after('alatuji_alatpemantulcahayatambahan_merahsudut20');
            }
            if (!Schema::hasColumn('datapengujian', 'alatuji_alatpemantulcahayatambahan_merahsudut40')) {
                $table->integer('alatuji_alatpemantulcahayatambahan_merahsudut40')->nullable()->after('alatuji_alatpemantulcahayatambahan_merahsudut30');
            }
            
            // ID dan referensi tambahan
            if (!Schema::hasColumn('datapengujian', 'status_exam_id')) {
                $table->integer('status_exam_id')->nullable()->after('alatuji_alatpemantulcahayatambahan_merahsudut40');
            }
            if (!Schema::hasColumn('datapengujian', 'kelasjalan_id')) {
                $table->integer('kelasjalan_id')->nullable()->after('status_exam_id');
            }
            if (!Schema::hasColumn('datapengujian', 'vehicle_brand_id')) {
                $table->integer('vehicle_brand_id')->nullable()->after('kelasjalan_id');
            }
            if (!Schema::hasColumn('datapengujian', 'area_from_name')) {
                $table->string('area_from_name', 255)->nullable()->after('vehicle_brand_id');
            }
            if (!Schema::hasColumn('datapengujian', 'idn')) {
                $table->string('idn', 50)->nullable()->after('area_from_name');
            }
            if (!Schema::hasColumn('datapengujian', 'area_from_id')) {
                $table->integer('area_from_id')->nullable()->after('idn');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datapengujian', function (Blueprint $table) {
            $columns = [
                'cetaksukses', 'tgl_registrasikendaraan', 'nosuratkehilangan', 'subjenis_kendaraan',
                'vehicle_type_id', 'vehicle_sub_id', 'vehicle_varian_type_id', 'vehicle_varian_id', 'fuel_id',
                'berat_sumbu1', 'berat_sumbu2', 'berat_sumbu3', 'berat_sumbu4', 'berat_sumbu5', 'berat_sumbu6',
                'berat_sumbu7', 'berat_sumbu8', 'berat_sumbu9', 'berat_sumbu10', 'berat_sumbu11', 'berat_sumbu12',
                'alatuji_remparkirtotalgayapengereman',
                'alatuji_selisihgayapengereman1', 'alatuji_selisihgayapengereman2', 'alatuji_selisihgayapengereman3',
                'alatuji_selisihgayapengereman4', 'alatuji_selisihgayapengereman5', 'alatuji_selisihgayapengereman6',
                'alatuji_selisihgayapengereman7', 'alatuji_selisihgayapengereman8', 'alatuji_selisihgayapengereman9',
                'alatuji_selisihgayapengereman10', 'alatuji_selisihgayapengereman11', 'alatuji_selisihgayapengereman12',
                'alatuji_alatpemantulcahayatambahan_kuningsudut5', 'alatuji_alatpemantulcahayatambahan_kuningsudut30',
                'alatuji_alatpemantulcahayatambahan_kuningsudut40', 'alatuji_alatpemantulcahayatambahan_kuningsudut60',
                'alatuji_alatpemantulcahayatambahan_putihsudut5', 'alatuji_alatpemantulcahayatambahan_putihsudut30',
                'alatuji_alatpemantulcahayatambahan_putihsudut40', 'alatuji_alatpemantulcahayatambahan_putihsudut60',
                'alatuji_alatpemantulcahayatambahan_merahsudut5', 'alatuji_alatpemantulcahayatambahan_merahsudut20',
                'alatuji_alatpemantulcahayatambahan_merahsudut30', 'alatuji_alatpemantulcahayatambahan_merahsudut40',
                'status_exam_id', 'kelasjalan_id', 'vehicle_brand_id', 'area_from_name', 'idn', 'area_from_id'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('datapengujian', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
