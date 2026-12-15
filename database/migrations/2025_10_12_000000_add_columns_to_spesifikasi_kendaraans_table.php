<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('spesifikasi_kendaraans')) {
            Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
                if (!Schema::hasColumn('spesifikasi_kendaraans', 'kapasitas_berdiri')) {
                    $table->string('kapasitas_berdiri', 50)->nullable()->after('tempat_duduk');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'berat_kosong')) {
                    $table->decimal('berat_kosong', 10, 2)->nullable()->after('kapasitas_berdiri');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'jumlah_berat_diizinkan')) {
                    $table->decimal('jumlah_berat_diizinkan', 10, 2)->nullable()->after('berat_kosong');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'muatan_sumbu_terberat')) {
                    $table->decimal('muatan_sumbu_terberat', 10, 2)->nullable()->after('jumlah_berat_diizinkan');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'jumlah_berat_kombinasi_diizinkan')) {
                    $table->decimal('jumlah_berat_kombinasi_diizinkan', 10, 2)->nullable()->after('muatan_sumbu_terberat');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'daya_angkut_barang')) {
                    $table->decimal('daya_angkut_barang', 10, 2)->nullable()->after('jumlah_berat_kombinasi_diizinkan');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'kelas_jalan')) {
                    $table->string('kelas_jalan', 50)->nullable()->after('daya_angkut_barang');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'mst')) {
                    $table->string('mst', 50)->nullable()->after('kelas_jalan');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_qr')) {
                    $table->string('ukuran_qr', 50)->nullable()->after('mst');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_p1')) {
                    $table->string('ukuran_p1', 50)->nullable()->after('ukuran_qr');
                }

                if (!Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_p2')) {
                    $table->string('ukuran_p2', 50)->nullable()->after('ukuran_p1');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('spesifikasi_kendaraans')) {
            Schema::table('spesifikasi_kendaraans', function (Blueprint $table) {
                if (Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_p2')) {
                    $table->dropColumn('ukuran_p2');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_p1')) {
                    $table->dropColumn('ukuran_p1');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'ukuran_qr')) {
                    $table->dropColumn('ukuran_qr');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'mst')) {
                    $table->dropColumn('mst');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'kelas_jalan')) {
                    $table->dropColumn('kelas_jalan');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'daya_angkut_barang')) {
                    $table->dropColumn('daya_angkut_barang');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'jumlah_berat_kombinasi_diizinkan')) {
                    $table->dropColumn('jumlah_berat_kombinasi_diizinkan');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'muatan_sumbu_terberat')) {
                    $table->dropColumn('muatan_sumbu_terberat');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'jumlah_berat_diizinkan')) {
                    $table->dropColumn('jumlah_berat_diizinkan');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'berat_kosong')) {
                    $table->dropColumn('berat_kosong');
                }

                if (Schema::hasColumn('spesifikasi_kendaraans', 'kapasitas_berdiri')) {
                    $table->dropColumn('kapasitas_berdiri');
                }
            });
        }
    }
};
