<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Tabel update_logs + seed riwayat perubahan (28 Des 2026).
 *
 * Ditampilkan sebagai kartu "Log Perubahan Sistem" di Halaman Vendor
 * (/pengaturanvendor) — supaya tim pengembang & DISHUB Kota Batu bisa
 * menraceback perubahan/update SIM PKB dari dalam app. Entri baru ditambah
 * lewat migration seed tiap rilis/promosi (idempoten: hanya seed jika kosong).
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('update_logs')) {
            Schema::create('update_logs', function (Blueprint $table) {
                $table->id();
                $table->date('tanggal');
                $table->string('kategori', 20);   // Fitur | Perbaikan | Peningkatan | Pemeliharaan
                $table->string('judul', 200);
                $table->text('deskripsi')->nullable();
                $table->string('oleh', 100)->default('Tim Pengembang');
                $table->timestamps();
            });
        }

        // Seed hanya jika tabel masih kosong (idempoten)
        if (DB::table('update_logs')->count() > 0) {
            return;
        }

        $now = now();
        $entries = [
            ['tanggal' => '2026-12-28', 'kategori' => 'Pemeliharaan', 'judul' => 'Fix akses aplikasi BLUE (pengarsipan data)', 'deskripsi' => 'Baris lama datapengujian (2.382 record dengan tanggal uji sebelum 1 Des 2026) dipindahkan ke tabel datapengujian_arsip. Load data app BLUE (koneksi langsung port 3306) turun dari ~99 MB menjadi ~17 MB per muat — sebelumnya stuck loading tanpa data. Data lama tetap aman & bisa dipulihkan tim pengembang kapan pun; dump backup lengkap juga disimpan di server.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-28', 'kategori' => 'Fitur', 'judul' => 'Menu History BLUE', 'deskripsi' => 'Menu baru di grup Laporan: halaman read-only gabungan data aktif (yang dilihat app BLUE sekarang) dan data arsip, dengan badge sumber, filter periode tgl uji, pencarian nouji/nama/no registrasi, status penerbitan, dan sumber. Foto tidak dimuat di list agar ringan.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-28', 'kategori' => 'Fitur', 'judul' => 'Kartu Log Perubahan Sistem di Halaman Vendor', 'deskripsi' => 'Kartu ini — ringkasan perubahan/update SIM PKB langsung di dalam app (prod & staging), supaya riwayat perubahan dapat ditraceback bersama.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Fitur', 'judul' => 'Memo Internal', 'deskripsi' => 'Menu baru top-level tepat di bawah Dashboard: memo internal dengan prioritas (Normal/Penting/Urgent), status draft/terbit, penugasan by role/user/semua orang, lampiran majemuk + preview inline, tandai selesai, badge tenggat (Terlambat/Jatuh Tempo/Aman), hapus dengan verifikasi ketik HAPUS. Lampiran dibersihkan otomatis 3 bulan setelah due date. Tersedia di prod & staging.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Perbaikan', 'judul' => 'Fix antrian di produksi', 'deskripsi' => 'Display antrian A/B di prod sebelumnya rusak — diperbaiki lewat seed queue, migrasi called_at, dan fix JS nomor antrean. Sekarang /antrian prod normal.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Peningkatan', 'judul' => 'Bantuan & Panduan diperbarui', 'deskripsi' => 'Modul 11 (Memo Internal) dan modul 10 (IKM — sebelumnya hilang di prod) ditambahkan; modul 6 (Laporan), 7 (Pengaturan: jam kerja DB-driven, video antrian, monitor histori), dan 9 (semantik auto-logout) disegarkan. Prod & staging.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Fitur', 'judul' => 'IKM dinamis (Formulir, Hasil, Laporan)', 'deskripsi' => 'Formulir IKM dinamis (pertanyaan dapat dikelola) + menu Hasil IKM + rekap historis di Laporan IKM. Dipromosikan ke prod 26 Des dengan backfill 22 jawaban lama.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Peningkatan', 'judul' => 'Jam kerja & auto-logout diatur dari database', 'deskripsi' => 'Aturan sesi tidak lagi di file .env: hari kerja, jam kerja, dan masa sesi (grace) di luar jam kerja diatur di Halaman Vendor dan langsung berlaku (cache 60 detik). Purge sesi per jam di luar jam kerja; superadmin di-bypass middleware.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-26', 'kategori' => 'Fitur', 'judul' => 'Video layar antrian', 'deskripsi' => 'Playlist video TV ruang tunggu (/antrian): link YouTube (auto-embed), upload file video (mp4/webm, maks 64 MB), atau iframe generik; atur urutan & aktif/nonaktif. Playlist kosong = video default lama.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-25', 'kategori' => 'Peningkatan', 'judul' => 'Monitor Server + histori grafik', 'deskripsi' => 'Monitoring resource VPS real-time (CPU, RAM, disk, uptime, MySQL, OPcache, queue) + histori grafik per menit; refresh 10 detik; akses khusus role vendor.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-25', 'kategori' => 'Peningkatan', 'judul' => 'Riwayat uji per kendaraan di Master Data', 'deskripsi' => 'Menu "Riwayat Layanan" dihapus; riwayat uji per kendaraan kini diakses lewat Master Data (detail kendaraan → riwayat uji) agar lebih kontekstual.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-22', 'kategori' => 'Fitur', 'judul' => 'Manajemen Aset (staging)', 'deskripsi' => 'Aset tidak habis pakai, barang habis pakai dengan mutasi stok tertelusur, perawatan aset time-based + foto dokumentasi, archive & riwayat permanen; badge kondisi + widget dashboard. Saat ini tersedia di staging.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
            ['tanggal' => '2026-12-21', 'kategori' => 'Perbaikan', 'judul' => 'Timestamp called_at pada antrean', 'deskripsi' => 'Migrasi kolom called_at di tabel queues untuk analisis waktu panggil; juga diterapkan di prod saat promosi 26 Des.', 'oleh' => 'Tim Pengembang', 'created_at' => $now, 'updated_at' => $now],
        ];

        DB::table('update_logs')->insert($entries);
    }

    public function down(): void
    {
        Schema::dropIfExists('update_logs');
    }
};