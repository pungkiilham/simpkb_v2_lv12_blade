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
        Schema::table('datarfid', function (Blueprint $table) {
            // Kolom yang sudah ada di SQL tapi belum ada di migration
            if (!Schema::hasColumn('datarfid', 'iddirektur')) {
                $table->integer('iddirektur')->nullable()->after('idkepaladinas');
            }
            
            if (!Schema::hasColumn('datarfid', 'kodewilayah')) {
                $table->string('kodewilayah', 5)->after('iddirektur');
            }
            
            if (!Schema::hasColumn('datarfid', 'kodewilayahasal')) {
                $table->string('kodewilayahasal', 5)->after('kodewilayah');
            }
            
            // HUV fields
            if (!Schema::hasColumn('datarfid', 'huv_nomordankondisirangka')) {
                $table->string('huv_nomordankondisirangka', 1)->default('0')->after('kodewilayahasal');
            }
            if (!Schema::hasColumn('datarfid', 'huv_nomordantipemotorpenggerak')) {
                $table->string('huv_nomordantipemotorpenggerak', 1)->default('0')->after('huv_nomordankondisirangka');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisitangkicorongdanpipabahanbakar')) {
                $table->string('huv_kondisitangkicorongdanpipabahanbakar', 1)->default('0')->after('huv_nomordantipemotorpenggerak');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisiconverterkit')) {
                $table->string('huv_kondisiconverterkit', 1)->default('0')->after('huv_kondisitangkicorongdanpipabahanbakar');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisidanposisipipapembuangan')) {
                $table->string('huv_kondisidanposisipipapembuangan', 1)->default('0')->after('huv_kondisiconverterkit');
            }
            if (!Schema::hasColumn('datarfid', 'huv_ukurandankondisiban')) {
                $table->string('huv_ukurandankondisiban', 1)->default('0')->after('huv_kondisidanposisipipapembuangan');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisisistemsuspensi')) {
                $table->string('huv_kondisisistemsuspensi', 1)->default('0')->after('huv_ukurandankondisiban');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisisistemremutama')) {
                $table->string('huv_kondisisistemremutama', 1)->default('0')->after('huv_kondisisistemsuspensi');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisipenutuplampudanalatpantulcahaya')) {
                $table->string('huv_kondisipenutuplampudanalatpantulcahaya', 1)->default('0')->after('huv_kondisisistemremutama');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisipanelinstrumentdashboard')) {
                $table->string('huv_kondisipanelinstrumentdashboard', 1)->default('0')->after('huv_kondisipenutuplampudanalatpantulcahaya');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisikacaspion')) {
                $table->string('huv_kondisikacaspion', 1)->default('0')->after('huv_kondisipanelinstrumentdashboard');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisispakbor')) {
                $table->string('huv_kondisispakbor', 1)->default('0')->after('huv_kondisikacaspion');
            }
            if (!Schema::hasColumn('datarfid', 'huv_bentukbumper')) {
                $table->string('huv_bentukbumper', 1)->default('0')->after('huv_kondisispakbor');
            }
            if (!Schema::hasColumn('datarfid', 'huv_keberadaandankondisiperlengkapan')) {
                $table->string('huv_keberadaandankondisiperlengkapan', 1)->default('0')->after('huv_bentukbumper');
            }
            if (!Schema::hasColumn('datarfid', 'huv_rancanganteknis')) {
                $table->string('huv_rancanganteknis', 1)->default('0')->after('huv_keberadaandankondisiperlengkapan');
            }
            if (!Schema::hasColumn('datarfid', 'huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus')) {
                $table->string('huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus', 1)->default('0')->after('huv_rancanganteknis');
            }
            if (!Schema::hasColumn('datarfid', 'huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup')) {
                $table->string('huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup', 1)->default('0')->after('huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus');
            }
            
            // HUM fields
            if (!Schema::hasColumn('datarfid', 'hum_kondisipenerusdaya')) {
                $table->string('hum_kondisipenerusdaya', 1)->default('0')->after('huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup');
            }
            if (!Schema::hasColumn('datarfid', 'hum_sudutbebaskemudi')) {
                $table->string('hum_sudutbebaskemudi', 1)->default('0')->after('hum_kondisipenerusdaya');
            }
            if (!Schema::hasColumn('datarfid', 'hum_kondisiremparkir')) {
                $table->string('hum_kondisiremparkir', 1)->default('0')->after('hum_sudutbebaskemudi');
            }
            if (!Schema::hasColumn('datarfid', 'hum_fungsilampudanalatpantulcahaya')) {
                $table->string('hum_fungsilampudanalatpantulcahaya', 1)->default('0')->after('hum_kondisiremparkir');
            }
            if (!Schema::hasColumn('datarfid', 'hum_fungsipenghapuskaca')) {
                $table->string('hum_fungsipenghapuskaca', 1)->default('0')->after('hum_fungsilampudanalatpantulcahaya');
            }
            if (!Schema::hasColumn('datarfid', 'hum_tingkatkegelapankaca')) {
                $table->string('hum_tingkatkegelapankaca', 1)->default('0')->after('hum_fungsipenghapuskaca');
            }
            if (!Schema::hasColumn('datarfid', 'hum_fungsiklakson')) {
                $table->string('hum_fungsiklakson', 1)->default('0')->after('hum_tingkatkegelapankaca');
            }
            if (!Schema::hasColumn('datarfid', 'hum_kondisidanfungsisabukkeselamatan')) {
                $table->string('hum_kondisidanfungsisabukkeselamatan', 1)->default('0')->after('hum_fungsiklakson');
            }
            if (!Schema::hasColumn('datarfid', 'hum_ukurankendaraan')) {
                $table->string('hum_ukurankendaraan', 1)->default('0')->after('hum_kondisidanfungsisabukkeselamatan');
            }
            if (!Schema::hasColumn('datarfid', 'hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus')) {
                $table->string('hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus', 1)->default('0')->after('hum_ukurankendaraan');
            }
            
            // Alat uji fields
            if (!Schema::hasColumn('datarfid', 'alatuji_emisiasapbahanbakarsolar')) {
                $table->string('alatuji_emisiasapbahanbakarsolar', 255)->nullable()->after('hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_emisicobahanbakarbensin')) {
                $table->string('alatuji_emisicobahanbakarbensin', 255)->nullable()->after('alatuji_emisiasapbahanbakarsolar');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_emisihcbahanbakarbensin')) {
                $table->string('alatuji_emisihcbahanbakarbensin', 255)->nullable()->after('alatuji_emisicobahanbakarbensin');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remutamatotalgayapengereman')) {
                $table->string('alatuji_remutamatotalgayapengereman', 255)->nullable()->after('alatuji_emisihcbahanbakarbensin');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remutamaselisihgayapengeremanrodakirikanan1')) {
                $table->string('alatuji_remutamaselisihgayapengeremanrodakirikanan1', 255)->nullable()->after('alatuji_remutamatotalgayapengereman');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remutamaselisihgayapengeremanrodakirikanan2')) {
                $table->string('alatuji_remutamaselisihgayapengeremanrodakirikanan2', 255)->nullable()->after('alatuji_remutamaselisihgayapengeremanrodakirikanan1');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remutamaselisihgayapengeremanrodakirikanan3')) {
                $table->string('alatuji_remutamaselisihgayapengeremanrodakirikanan3', 255)->nullable()->after('alatuji_remutamaselisihgayapengeremanrodakirikanan2');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remutamaselisihgayapengeremanrodakirikanan4')) {
                $table->string('alatuji_remutamaselisihgayapengeremanrodakirikanan4', 255)->nullable()->after('alatuji_remutamaselisihgayapengeremanrodakirikanan3');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remparkirtangan')) {
                $table->string('alatuji_remparkirtangan', 255)->nullable()->after('alatuji_remutamaselisihgayapengeremanrodakirikanan4');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_remparkirkaki')) {
                $table->string('alatuji_remparkirkaki', 255)->nullable()->after('alatuji_remparkirtangan');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_kincuprodadepan')) {
                $table->string('alatuji_kincuprodadepan', 255)->nullable()->after('alatuji_remparkirkaki');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_tingkatkebisingan')) {
                $table->string('alatuji_tingkatkebisingan', 255)->nullable()->after('alatuji_kincuprodadepan');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_lampuutamakekuatanpancarlampukanan')) {
                $table->string('alatuji_lampuutamakekuatanpancarlampukanan', 255)->nullable()->after('alatuji_tingkatkebisingan');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_lampuutamakekuatanpancarlampukiri')) {
                $table->string('alatuji_lampuutamakekuatanpancarlampukiri', 255)->nullable()->after('alatuji_lampuutamakekuatanpancarlampukanan');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_lampuutamapenyimpanganlampukanan')) {
                $table->string('alatuji_lampuutamapenyimpanganlampukanan', 255)->nullable()->after('alatuji_lampuutamakekuatanpancarlampukiri');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_lampuutamapenyimpanganlampukiri')) {
                $table->string('alatuji_lampuutamapenyimpanganlampukiri', 255)->nullable()->after('alatuji_lampuutamapenyimpanganlampukanan');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_penunjukkecepatan')) {
                $table->string('alatuji_penunjukkecepatan', 255)->nullable()->after('alatuji_lampuutamapenyimpanganlampukiri');
            }
            if (!Schema::hasColumn('datarfid', 'alatuji_kedalamanalurban')) {
                $table->string('alatuji_kedalamanalurban', 255)->nullable()->after('alatuji_penunjukkecepatan');
            }
            
            // QR dan status fields
            if (!Schema::hasColumn('datarfid', 'qrcodeurl')) {
                $table->string('qrcodeurl', 32)->nullable()->after('alatuji_kedalamanalurban');
            }
            if (!Schema::hasColumn('datarfid', 'qrnoujipm133')) {
                $table->string('qrnoujipm133', 255)->nullable()->after('qrcodeurl');
            }
            if (!Schema::hasColumn('datarfid', 'masaberlakuuji')) {
                $table->string('masaberlakuuji', 8)->nullable()->after('qrnoujipm133');
            }
            if (!Schema::hasColumn('datarfid', 'tgluji')) {
                $table->string('tgluji', 8)->after('masaberlakuuji');
            }
            if (!Schema::hasColumn('datarfid', 'statuslulusuji')) {
                $table->tinyInteger('statuslulusuji')->default(0)->after('tgluji');
            }
            if (!Schema::hasColumn('datarfid', 'uid')) {
                $table->string('uid', 255)->nullable()->after('statuslulusuji');
            }
            if (!Schema::hasColumn('datarfid', 'nokendalikartu')) {
                $table->string('nokendalikartu', 255)->nullable()->after('uid');
            }
            if (!Schema::hasColumn('datarfid', 'datetimepersochip')) {
                $table->string('datetimepersochip', 14)->nullable()->after('nokendalikartu');
            }
            if (!Schema::hasColumn('datarfid', 'datetimepersovisual')) {
                $table->string('datetimepersovisual', 14)->nullable()->after('datetimepersochip');
            }
            if (!Schema::hasColumn('datarfid', 'datetimecetaksertifikat')) {
                $table->string('datetimecetaksertifikat', 14)->nullable()->after('datetimepersovisual');
            }
            if (!Schema::hasColumn('datarfid', 'datetimeupload')) {
                $table->string('datetimeupload', 14)->nullable()->after('datetimecetaksertifikat');
            }
            if (!Schema::hasColumn('datarfid', 'vcode')) {
                $table->string('vcode', 32)->nullable()->after('datetimeupload');
            }
            if (!Schema::hasColumn('datarfid', 'cetaksukses')) {
                $table->tinyInteger('cetaksukses')->default(0)->after('vcode');
            }
            
            // RFID fields
            if (!Schema::hasColumn('datarfid', 'rfid')) {
                $table->string('rfid', 100)->nullable()->after('cetaksukses');
            }
            if (!Schema::hasColumn('datarfid', 'datetimepersorfid')) {
                $table->string('datetimepersorfid', 14)->nullable()->after('rfid');
            }
        });
        
        // Tambahkan unique key untuk idx jika belum ada
        if (!Schema::hasColumn('datarfid', 'idx') || !collect(Schema::getIndexes('datarfid'))->contains('name', 'idx_idx')) {
            Schema::table('datarfid', function (Blueprint $table) {
                $table->unique('idx', 'idx_idx');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('datarfid', function (Blueprint $table) {
            $columns = [
                'iddirektur', 'kodewilayah', 'kodewilayahasal',
                'huv_nomordankondisirangka', 'huv_nomordantipemotorpenggerak', 'huv_kondisitangkicorongdanpipabahanbakar',
                'huv_kondisiconverterkit', 'huv_kondisidanposisipipapembuangan', 'huv_ukurandankondisiban',
                'huv_kondisisistemsuspensi', 'huv_kondisisistemremutama', 'huv_kondisipenutuplampudanalatpantulcahaya',
                'huv_kondisipanelinstrumentdashboard', 'huv_kondisikacaspion', 'huv_kondisispakbor',
                'huv_bentukbumper', 'huv_keberadaandankondisiperlengkapan', 'huv_rancanganteknis',
                'huv_keberadaandankondisifasilitastanggapdaruratuntukmobilbus', 'huv_kondisibadankacaengseltempatdudukmbarangbakmuatantertutup',
                'hum_kondisipenerusdaya', 'hum_sudutbebaskemudi', 'hum_kondisiremparkir',
                'hum_fungsilampudanalatpantulcahaya', 'hum_fungsipenghapuskaca', 'hum_tingkatkegelapankaca',
                'hum_fungsiklakson', 'hum_kondisidanfungsisabukkeselamatan', 'hum_ukurankendaraan',
                'hum_ukurantempatdudukdanbagiandalamkendaraanuntukmobilbus',
                'alatuji_emisiasapbahanbakarsolar', 'alatuji_emisicobahanbakarbensin', 'alatuji_emisihcbahanbakarbensin',
                'alatuji_remutamatotalgayapengereman', 'alatuji_remutamaselisihgayapengeremanrodakirikanan1',
                'alatuji_remutamaselisihgayapengeremanrodakirikanan2', 'alatuji_remutamaselisihgayapengeremanrodakirikanan3',
                'alatuji_remutamaselisihgayapengeremanrodakirikanan4', 'alatuji_remparkirtangan', 'alatuji_remparkirkaki',
                'alatuji_kincuprodadepan', 'alatuji_tingkatkebisingan', 'alatuji_lampuutamakekuatanpancarlampukanan',
                'alatuji_lampuutamakekuatanpancarlampukiri', 'alatuji_lampuutamapenyimpanganlampukanan',
                'alatuji_lampuutamapenyimpanganlampukiri', 'alatuji_penunjukkecepatan', 'alatuji_kedalamanalurban',
                'qrcodeurl', 'qrnoujipm133', 'masaberlakuuji', 'tgluji', 'statuslulusuji', 'uid', 'nokendalikartu',
                'datetimepersochip', 'datetimepersovisual', 'datetimecetaksertifikat', 'datetimeupload',
                'vcode', 'cetaksukses', 'rfid', 'datetimepersorfid'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('datarfid', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
