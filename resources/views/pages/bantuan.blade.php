@extends('layouts.admin')

@section('content')
    <div class="p-3 md:p-4 max-w-4xl mx-auto">
        {{-- ===== Header ===== --}}
        <div class="bg-white rounded-xl shadow-lg p-4 md:p-6 mb-4">
            <div class="flex items-center justify-between gap-3">
                <div class="flex items-center">
                    <div class="p-2 bg-gradient-to-r from-indigo-600 to-blue-500 rounded-lg mr-3">
                        <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8.228 9c.549-1.165 2.03-2 3.772-2 2.21 0 4 1.343 4 3 0 1.4-1.278 2.575-3.006 2.907-.542.104-.994.54-.994 1.093m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-xl md:text-2xl font-bold text-gray-800">Bantuan & Panduan</h1>
                        <p class="text-xs md:text-sm text-gray-500">Penjelasan tujuan dan alur kerja setiap modul SIM PKB v2.1.1</p>
                    </div>
                </div>
                <a href="{{ route('dashboard') }}"
                    class="inline-flex items-center px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-200 rounded-lg hover:bg-gray-50 shrink-0">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
            <div class="mt-4 rounded-lg bg-indigo-50 border border-indigo-100 px-4 py-3 text-xs md:text-sm text-indigo-900 leading-relaxed">
                Halaman ini menjelaskan <b>untuk apa</b> setiap modul dipakai dan <b>bagaimana alur kerjanya</b> dari awal
                sampai selesai, supaya petugas baru maupun admin dapat mengoperasikan sistem tanpa harus bertanya.
                Klik judul modul untuk membuka pembahasannya.
            </div>
        </div>

        {{-- ===== 1. Antrian Kendaraan ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm" open>
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">1. Antrian Kendaraan</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Mengatur lalu lintas kendaraan di UPT dari kedatangan sampai pengujian: pemberian nomor antrean,
                        pencetakan tiket, pemanggilan nomor, serta pemantauan status pengujian hari ini. Halaman status
                        (<code>/dashboardantrian</code>) dan display (<code>/antrian</code>) bersifat publik tanpa login
                        karena dipakai untuk layar operasional dan TV ruang tunggu.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Kendaraan datang → petugas mendaftarkannya di menu <b>Pendaftaran</b>. Nomor antrean terbit otomatis mengikuti jenis layanan: awalan <b>A</b> (uji baru, uji berkala, numpang masuk) atau <b>B</b> (numpang keluar, mutasi, cetak ulang, layanan lainnya). Nomor urut mengikuti urutan pendaftaran hari itu.</li>
                        <li>Setelah disimpan, muncul banner <b>"Cetak Nomor Antrian"</b> → klik untuk mencetak tiket thermal (desain pendek, hemat kertas) dan serahkan ke pemilik kendaraan.</li>
                        <li>Sampai giliran → buka <b>List Pendaftaran</b> → cari kendaraan → kolom aksi klik <b>ikon speaker (Panggil)</b> → popup nomor + pengumuman suara muncul, dan nomor yang sedang dipanggil otomatis tayang di TV ruang tunggu.</li>
                        <li>Tiket hilang / rusak → kolom aksi klik <b>ikon printer (Cetak Nomor Antrian)</b> untuk cetak ulang tiket nomor yang sama.</li>
                        <li>Pemantauan: layar TV ruang tunggu membuka <code>/antrian</code> (nomor saat ini + jumlah menunggu + video); monitor operasional membuka <code>/dashboardantrian</code> (tabel status proses pengujian hari ini, refresh otomatis 10 detik). Keduanya tidak perlu login.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 2. Master Data ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">2. Master Data (Kendaraan)</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Basis data kendaraan (master) yang menjadi rujukan seluruh transaksi: pendaftaran, pengujian,
                        recommendation, sampai cetak ulang. Data master yang rapi mencegah pendaftaran ganda dan
                        kegagalan lookup data center.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Tambah kendaraan lewat menu <b>Tambah Kendaraan</b> — nomor rangka bersifat unik; jika sudah terdaftar, sistem menolak duplikat.</li>
                        <li>Data yang ada dapat dilihat/diperbarui dari menu <b>Semua Kendaraan</b> — <b>satu kolom pencarian</b> untuk nama pemilik / no uji / nopol sekaligus, plus tombol <b>Reset</b> untuk menghapus semua filter.</li>
                        <li>Dari halaman detail kendaraan, <b>Kartu Induk</b> dapat dicetak sebagai arsip fisik kendaraan.</li>
                        <li><b>Riwayat Uji</b>: di kolom aksi <b>Semua Kendaraan</b> klik <b>ikon jam (cyan)</b> → terbuka <b>halaman riwayat</b> berisi semua record pengujian + hasilnya (Lulus / Tidak Lulus / Dalam Proses / Belum), urut terbaru, plus <b>foto kendaraan</b> bila ada. Klik <b>ikon mata</b> pada baris → <b>popup Preview Hasil Uji</b> (foto kendaraan record tsb + hasil akhir + hasil per uji + hasil ukur + daya rem per sumbu) tanpa pindah halaman. (Halaman "Riwayat Layanan" lama dihapus 25 Des 2026 — fungsinya per kendaraan pindah ke sini.)</li>
                        <li>Semua record pendaftaran &amp; pengujian merujuk ke master ini — perbaiki data di sini bila ada yang salah, bukan membuat data baru.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 3. Pendaftaran ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">3. Pendaftaran (Jenis Layanan)</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Pintu masuk seluruh layanan UPT: memilih jenis pengujian/layanan (uji baru, uji berkala, cetak
                        hilang/rusak, mutasi, numpang keluar/masuk, cetak ulang, dll.) dan menerbitkan nomor antrean.
                        Halaman ini juga pusat operasi <b>cetak &amp; panggil antrian</b> lewat kolom aksi.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Klik <b>Tambah Baru</b> → pilih jenis layanan. Field tambahan muncul sesuai layanan (mis. Cetak Hilang meminta nomor surat kehilangan; Mutasi/Numpang Keluar meminta daerah tujuan).</li>
                        <li>Cari/pilih kendaraan (dari master) + lengkapi data → <b>Simpan</b>. Sistem otomatis: membuat nomor antrean, dan bila status pendaftaran diterima, membuat record pengujian.</li>
                        <li>Setelah simpan, banner hijau <b>"Cetak Nomor Antrian"</b> muncul di list → cetak tiket dan serahkan ke pemilik kendaraan.</li>
                        <li>Memanggil giliran / cetak ulang: di <b>List Pendaftaran</b>, kolom aksi tiap baris punya ikon <b>printer</b> (cetak tiket nomor milik pendaftaran itu) dan <b>speaker</b> (panggil nomor — muncul popup + suara, status baris menjadi "Dipanggil").</li>
                        <li>Pendaftaran yang ditolak tidak menghasilkan record pengujian; statusnya terlihat di kolom status list.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 4. Pengujian ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">4. Pengujian (Inti)</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Tempat pencatatan hasil uji kendaraan secara digital: 7 sub-uji (pra-uji, uji emisi, pit lift,
                        lampu utama, rem, kincup roda/suspensi, speedo) beserta foto bukti, approval tiap penguji, dan
                        verifikasi penanggung jawab. Hasilnya menentukan status lulus/tidak lulus dan masa berlaku uji.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Buka pengujian dari list (filter per layanan/status) → upload foto kendaraan (otomatis diperkecil ≤300px agar hemat storage).</li>
                        <li>Tiap penguji mengisi sub-uji bagiannya: hasil <b>Lulus/Tidak</b> + keterangan, lalu menyetujui (approval) kartunya.</li>
                        <li>Verifikator klik <b>Verifikasi</b>:
                            <b>LULUS</b> → masa mati uji diperbarui +6 bulan, data pengujian + arsip foto dikirim ke sistem BLUE;
                            <b>TIDAK LULUS</b> → nomor BAP terbit dan bisa dicetak sebagai berita acara.</li>
                        <li>Setelah verifikasi, record terkunci (tidak bisa diedit); pembatalan hanya lewat tombol <b>Batalkan</b> bagi yang berprivilege.</li>
                        <li>Kendaraan lulus → nomor uji aktif 6 bulan; saat daftarnya kembali dalam periode itu, layanan uji berkala lebih cepat.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 5. Rekom/Numpang/Mutasi ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">5. Rekom / Numpang / Mutasi</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Layanan yang perlu koordinasi dengan data registrasi pusat (Kemenhub): surat rekomendasi,
                        numpang keluar, dan mutasi. Sistem menarik data kendaraan dari data center agar sesuai
                        dokumen asli sebelum surat diterbitkan.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Buka list layanan terkait → klik <b>Lookup</b> pada record → sistem menarik data kendaraan/registrasi dari data center.</li>
                        <li>Data cocok → klik <b>Proses</b> → surat rekomendasi diterbitkan; status mengikuti progress di center.</li>
                        <li>Lookup <b>gagal</b> = data kendaraan/registrasi belum cocok dengan center → perbaiki data master/registrasi dulu, lalu ulangi lookup.</li>
                        <li><b>Rekom Langsung</b> (baru 29 Des 2026 — menu grup Jenis Layanan): dua layanan kementrian <b>tanpa pendaftaran</b>, berbentuk <b>card berdampingan</b> — <b>(1) Cek Status</b> (read-only, <b>semua role</b>): data penerbitan terakhir kendaraan di sistem kementrian; <b>(2) Kirim Rekom</b> (<b>khusus role vendor</b> — role lain gunakan menu <b>Pendaftaran</b>): kirim rekomendasi Numpang Uji Keluar / Mutasi Keluar (selalu dengan konfirmasi). <b>Nomor uji diketik manual</b> di tiap form; Status Penerbitan = dropdown; Area Tujuan = dropdown dengan pencarian; <b>response API mentah</b> ditampilkan setelah aksi. Kolom <b>cari kendaraan</b> di kartu Riwayat menyaring riwayat aksi. Setiap aksi tercatat di <b>Log Aktivitas</b> + riwayat <b>Rekom Langsung</b> dan dapat <b>diekspor Excel</b>.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 6. Laporan ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">6. Laporan</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                    Monitoring dan akuntabilitas pelayanan: rekap layanan per periode, riwayat lengkap aktivitas
                    per pengujian (siapa mengerjakan apa dan kapan), laporan IKM, serta log aktivitas pengguna.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Pilih menu laporan (Laporan Pelayanan / Laporan IKM / Log Aktivitas / History BLUE).</li>
                        <li><b>Laporan Pelayanan</b>: tentukan periode <b>Dari–Sampai</b> (default bulan berjalan) + filter jenis layanan / asal wilayah (Kota Batu–Luar Kota) / status / hasil uji lewat <b>modal Filter</b> (tiap kategori ada opsi "Semua") → kartu ringkasan + tabel detail ringkas; <b>Ekspor Excel</b> mengikuti filter yang sama. <b>Laporan IKM</b> = rekap historis formulir lama; rekap formulir dinamis ada di menu <b>Hasil IKM</b>.</li>
                        <li><b>Log Aktivitas</b>: riwayat tindakan pengguna dalam bahasa yang mudah dibaca (siapa mengubah data apa — nilai lama → baru); gunakan pencarian untuk investigasi.</li>
                        <li><b>History BLUE</b> (baru 28 Des 2026): riwayat data uji registry BLUE — <b>dapat dilihat semua pengguna</b>, read-only — gabungan data <span class="font-semibold text-green-700">AKTIF</span> (yang saat ini dilihat aplikasi BLUE) dan data <span class="font-semibold text-gray-600">ARSIP</span> (baris lama yang dipindahkan agar app BLUE ringan). Filter: periode tgl uji, cari nouji/nama/no registrasi, status penerbitan, dan sumber; tombol <b>Ekspor Excel</b> mengunduh sesuai filter aktif; <b>ikon mata</b> per baris menampilkan detail data lengkap lewat popup modal. Tabel aktif dijaga <b>cron harian</b> tetap ±1 bulan terakhir (payload BLUE selalu ringan); data lama <b>tidak hilang</b> — semua tetap tampil di halaman ini. Foto tidak dimuat di list (agar ringan).</li>
                        <li>Untuk investigasi per kendaraan: buka <b>Master Data → Semua Kendaraan → ikon jam (Riwayat Uji)</b> → halaman riwayat + foto kendaraan; <b>ikon mata</b> per baris = popup preview hasil uji — fungsi ini pindah dari halaman "Riwayat Layanan" lama (dihapus 25 Des 2026).</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 7. Pengaturan ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">7. Pengaturan</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Administrasi sistem: akun pengguna, hak akses per role, dan sinkronisasi data referensi dari
                        vendor. Semua perubahan hak akses langsung berlaku tanpa deploy ulang.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li><b>Manajemen User</b>: buat akun, tetapkan role, tentukan penguji PIC, reset password bila lupa.</li>
                        <li><b>Pengaturan Role</b>: centang hak per menu (view/add/edit/delete/export) per role — misalnya role penguji hanya view+edit di menu pengujian.</li>
                        <li><b>Halaman Vendor</b>: sinkron master referensi (merek, tipe, varian, bahan bakar, kelas jalan, area, pegawai, dll.) dari sistem vendor; jalankan sinkron berkala agar data pendaftaran lengkap. Halaman ini juga memuat kartu <b>Log Perubahan Sistem</b> — riwayat perubahan/update SIM PKB (tanggal, kategori Fitur/Perbaikan/Peningkatan/Pemeliharaan, deskripsi) supaya perubahan dapat ditraceback dari dalam app. Tersedia tombol <b>Ekspor Excel</b> pada kartu tersebut untuk mengunduh seluruh riwayat (.xlsx) — untuk kebutuhan laporan/audit.</li>
                        <li><b>Jam Kerja &amp; Auto-Logout</b>: aturan sesi diatur dari halaman ini (bukan lagi file .env) — aktif/nonaktif, <b>hari kerja</b> (centang hari), jam kerja mulai–selesai (default 06:00–17:00 WIB), dan <b>masa sesi</b> di luar jam kerja (menit). Berlaku langsung setelah disimpan (cache 60 detik).</li>
                        <li><b>Video Layar Antrian</b>: kelola playlist video TV ruang tunggu (<code>/antrian</code>) — tambah <b>link YouTube</b> (otomatis jadi embed), <b>upload file video</b> (mp4/webm/ogv/mov, maks 64 MB), atau iframe generik; atur urutan + aktif/nonaktif. Playlist kosong = video default lama.</li>
                        <li><b>Monitor Server</b>: pemakaian resource VPS real-time (CPU, RAM, disk, uptime, MySQL, OPcache, queue) + histori grafik per menit — refresh otomatis tiap 10 detik; akses: <b>khusus role vendor</b> (menu grup Pengaturan).</li>
                        <li>Setiap perubahan dicatat di Log Aktivitas (menu Laporan).</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 8. Manajemen Aset ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">8. Manajemen Aset (v2.1)</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Inventarisasi barang modal (aset tidak habis pakai: equipment, kendaraan operasional, mebel, IT)
                        dan barang habis pakai (oli, filter, ATK, seragam), plus mutasi stok dan jejak audit
                        (siapa mengubah apa dan kapan).
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li><b>Aset</b>: Tambah Aset → isi data + upload foto (maks 10 per aset, otomatis dikompres ≤600px) → simpan → cetak <b>stiker QR</b> untuk ditempel di barang → scan/membuka detail menampilkan semua info + riwayat.</li>
                        <li>Menghapus aset = <b>soft delete</b>: masuk ke menu <b>Archive & Riwayat</b>, masih bisa di-restore; setiap tambah/ubah/hapus/restore tercatat di riwayat audit.</li>
                        <li><b>Barang habis pakai</b>: tambah item → stok dikelola lewat <b>Mutasi Stok</b> (masuk/keluar/koreksi) sehingga saldo selalu bisa diaudit.</li>
                        <li><b>Perawatan Aset</b>: jadwal time-based (Rutin/Perbaikan/Inspeksi) dengan catatan rencana; saat <b>Tandai Selesai</b> diisi laporan pelaksanaan + boleh upload dokumentasi foto (maks 5, auto ≤600px). Jika <b>interval bulan</b> diisi, jadwal berikutnya otomatis dibuat saat selesai. List aset punya badge kondisi (Terlambat / Jatuh Tempo ≤7 hari / Rusak-Servis / Aman) + filter, dan dashboard utama punya widget perhitungannya. Riwayat permanen: record selesai tidak bisa dihapus.</li>
                        <li>Hak akses: admin, superadmin, dan vendor dapat menulis; role lain view-only — dapat diubah lewat Pengaturan Role.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 9. Login, Akun & Jam Kerja ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">9. Login, Akun & Jam Kerja</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Keamanan akses: menu dan tombol yang tampil mengikuti hak role Anda, password dapat diganti
                        mandiri, dan sesi dikunci otomatis di luar jam kerja agar akun tidak disalahgunakan
                        (mis. laptop ditinggal terbuka malam hari).
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li>Login dengan username + password dari admin. Menu tidak terlihat = hak role belum diberikan → minta admin cek <b>Pengaturan Role</b>.</li>
                        <li>Ganti password: klik avatar profil (kanan atas) → <b>Ubah Password</b> → masukkan password lama + yang baru (min. 8 karakter).</li>
                        <li><b>Aturan jam kerja diatur di Vendor Settings → "Jam Kerja &amp; Auto-Logout"</b> (bukan lagi di file .env): hari kerja (centang hari — mis. Senin–Jumat saja), jam kerja (default 06:00–17:00 WIB), dan masa sesi di luar jam kerja (menit, default 60).</li>
                        <li>Di dalam jam kerja → sistem normal. <b>Di luar jam kerja</b> (di luar hari/jam setting): sesi yang login pada jam kerja ditutup <b>instan</b> pada request berikutnya; sesi yang baru dibuat di luar jam kerja dibatasi <b>masa sesi</b> — tidak langsung ditendang agar pekerjaan malam/akhir pekan bisa diselesaikan.</li>
                        <li>Di luar jam kerja sistem menjalankan <b>purge sesi tiap jam</b> (cron menit-05) — semua sesi dihapus sehingga cookie tertinggal tidak bisa disalahgunakan.</li>
                        <li>Role <b>superadmin di-bypass</b> (tidak terkena middleware auto-logout — namun tetap kena purge per jam). Login di luar jam kerja tetap boleh + muncul <b>banner di halaman login</b> dan <b>popup notifikasi</b> sekali di halaman berikutnya.</li>
                    </ol>
                </div>
            </div>
        </details>
        {{-- ===== 10. IKM ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">10. IKM — Indeks Kepuasan Masyarakat</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Mengukur kepuasan masyarakat terhadap layanan UPT: formulir survei publik (tanpa login),
                        penyusunan pertanyaan ala Google Form, dan dashboard hasil/skor kepuasan.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li><b>Formulir IKM</b> (<code>/ikm</code>): diakses masyarakat tanpa login — hanya pada <b>jam kerja 06.00–17.00 WIB</b>, dengan batas wajar <b>3 pengiriman per menit</b> (anti spam). Notifikasi muncul saat submit (disimpan / tunggu / di luar jam kerja). Penilaian emoji 5 tingkat: Sangat Kurang s.d. Sangat Baik.</li>
                        <li><b>Pengaturan IKM</b>: atur pertanyaan seperti Google Form — ubah teks pertanyaan, format jawaban (emoji rating 1–5, skala angka 1–5, pilihan ganda dengan opsi sendiri, teks singkat, paragraf), wajib/opional, urutan (naik/turun), dan status aktif. Perubahan langsung terlihat di formulir publik.</li>
                        <li><b>Hasil IKM</b> (<code>/ikm/hasil</code>): dashboard skor kepuasan — skor keseluruhan (persen + kategori A/B/C/D), rekap per pertanyaan (rata-rata, distribusi jawaban, % skor), tren 6 bulan, saran &amp; masukan terbaru, serta daftar responden; semua bisa didates filter.</li>
                        <li>Pertanyaan yang sudah memiliki jawaban <b>tidak bisa dihapus</b> — set status <b>Nonaktif</b> agar hilang dari formulir tanpa merusak riwayat hasil.</li>
                    </ol>
                </div>
            </div>
        </details>

        {{-- ===== 11. Memo Internal ===== --}}
        <details class="mb-3 border border-gray-200 rounded-lg bg-white shadow-sm">
            <summary class="cursor-pointer px-4 py-3 text-sm font-bold text-gray-800 bg-gray-50 rounded-lg">11. Memo Internal</summary>
            <div class="px-4 py-3 space-y-3">
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Fungsi halaman ini</p>
                    <p class="text-xs md:text-sm text-gray-600 leading-relaxed">
                        Papan catatan internal UPT (menu tepat di bawah <b>Dashboard</b>): pengumuman, instruksi kerja,
                        dan follow-up yang <b>dapat dilihat semua pengguna</b>, lengkap dengan prioritas, target
                        penugasan, tenggat (due date), dan lampiran.
                    </p>
                </div>
                <div>
                    <p class="text-xs font-bold text-indigo-700 uppercase tracking-wider mb-1">Alur kerja</p>
                    <ol class="list-decimal list-inside text-xs md:text-sm text-gray-600 space-y-1.5 leading-relaxed">
                        <li><b>Membuat/mengubah memo</b> (khusus role dengan hak kelola: admin, superadmin, verifikator, vendor): tombol <b>Tambah Memo</b> → modal form — judul, isi, <b>prioritas</b> (Normal / Penting / Urgent), <b>due date</b>, status, penugasan, dan lampiran. Semua interaksi (lihat/ubah/tambah) lewat modal — tanpa pindah halaman.</li>
                        <li><b>Status draft/terbit</b>: memo baru default = <b>DRAFT</b> — hanya terlihat pembuat & pengelola; ubah status ke <b>Terbit</b> agar terlihat semua pengguna. Filter "Memo: Semua/Terbit/Draft" hanya untuk pengelola.</li>
                        <li><b>Penugasan by role or by user</b>: centang <b>role</b> = semua user aktif role itu ikut ditugaskan; atau centang user tertentu; atau <b>"Semua orang"</b>. Bisa dikombinasikan. Kosong = tanpa tugas spesifik.</li>
                        <li><b>Lampiran majemuk</b> (pdf/word/excel/ppt/csv/txt/jpg/png, maks 10 MB per file): <b>klik nama lampiran = preview</b> (gambar/PDF/teks tampil langsung; dokumen office = unduh). Lampiran <b>dihapus otomatis 3 bulan setelah due date</b> (isi memo tetap).</li>
                        <li><b>Due date & status</b>: badge otomatis — <span class="text-red-600 font-medium">Terlambat</span> / <span class="text-amber-600 font-medium">Jatuh Tempo</span> (≤7 hari) / <span class="text-green-600 font-medium">Aman</span> / <span class="text-emerald-600 font-medium">Selesai</span>. Tenggat yang sudah selesai dikerjakan klik <b>Tandai Selesai</b> (ikon check) — tidak lagi dihitung terlambat (dapat dibatalkan).</li>
                        <li><b>Keamanan aksi</b>: menghapus memo <b>wajib verifikasi 2 langkah — ketik HAPUS</b>; menandai selesai/batal = konfirmasi dua tahap. Setiap tindakan tercatat di <b>Log Aktivitas</b> (menu Laporan).</li>
                        <li>Kartu ringkasan di atas tabel: <b>Total Memo / Urgent / Terlambat / Jatuh Tempo</b> — angka keseluruhan (draft dihitung utk pengelola). Filter: prioritas, ditugaskan, status tenggat, pencarian judul/isi, baris per halaman (bawah).</li>
                    </ol>
                </div>
            </div>
        </details>
    </div>
@endsection
