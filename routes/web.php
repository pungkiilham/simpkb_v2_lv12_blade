<?php

use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\PendaftaranController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PengujianController;
use App\Http\Controllers\RekomController;
use App\Http\Controllers\CetakUlangController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SurveyController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QueueController;
use App\Http\Controllers\LaporanPelayananController;
use App\Http\Controllers\VendorSettingController;
use App\Http\Controllers\LogAktivitasController;
use App\Http\Controllers\HistoryBlueController;
use App\Http\Controllers\RekomLangsungController;
use App\Http\Controllers\MemoController;
use App\Http\Controllers\WhatsAppSettingController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;

// Landing page publik — statistik riil + layanan dinamis (22 Des 2026)
Route::get('/', [HomeController::class, 'index']);

// P0 fix 15-12-2026: brute-force protection for login
Route::group(['middleware' => ['guest', 'throttle:10,1']], function () {
    Route::get('/login', [AuthController::class, 'index'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
});

Route::group(['middleware' => ['auth', 'jamkerja']], function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    //Master kendaraan route ai
    Route::get('/kendaraan', [KendaraanController::class, 'showCombinedKendaraanData'])->name('kendaraan.index');
    Route::get('/kendaraan/{kendaraanId}', [KendaraanController::class, 'showSpecificKendaraanData'])->name('kendaraan.show');
    Route::get('/kendaraan/combined', [KendaraanController::class, 'showCombinedKendaraanData'])->name('kendaraan.combined');

    Route::get('/tambahkendaraan', [KendaraanController::class, 'create'])->name('kendaraan.create');

    Route::post('/kendaraan', [KendaraanController::class, 'store'])->name('kendaraan.store');

    Route::get('/kendaraan/{kendaraanId}/edit', [KendaraanController::class, 'edit'])->name('kendaraan.edit');
    Route::put('/kendaraan/{kendaraanId}', [KendaraanController::class, 'update'])->name('kendaraan.update');
    
    // AJAX routes for cascading dropdown
    Route::get('/api/varian-types/{brandId}', [KendaraanController::class, 'getVarianTypesByBrand'])->name('api.varianTypes');
    Route::get('/api/varians/{typeId}', [KendaraanController::class, 'getVariansByType'])->name('api.varians');
    Route::get('/api/sub-vehicles/{typeId}', [KendaraanController::class, 'getSubVehiclesByType'])->name('api.subVehicles');

    Route::delete('/kendaraan/{kendaraanId}', [KendaraanController::class, 'destroy'])->name('kendaraan.destroy');
    Route::get('/kendaraan/export/all-csv', [KendaraanController::class, 'exportAllKendaraanData'])->name('kendaraan.exportAllCsv');
    Route::get('/kendaraan/{kendaraanId}/export-pdf', [KendaraanController::class, 'exportSpecificKendaraanToPdf'])->name('kendaraan.exportPdf');
    Route::get('/kendaraan/{kendaraanId}/export-excel', [KendaraanController::class, 'exportKartuIndukExcel'])->name('kendaraan.exportExcel');
    // Riwayat Uji per kendaraan (halaman penuh + foto; preview hasil per baris = modal) —
    // pindah dari halaman "Riwayat Layanan" lama (25 Des 2026)
    Route::get('/kendaraan/{kendaraanId}/riwayat-uji', [KendaraanController::class, 'riwayatUji'])->name('kendaraan.riwayatUji');

    Route::get('/pendaftaran', [PendaftaranController::class, 'index'])->name('pendaftaran.index');
    Route::get('/newpendaftaran', [PendaftaranController::class, 'create'])->name('pendaftaran.create');

    // Route for submitting the registration form
    Route::post('/newpendaftaran', [PendaftaranController::class, 'store'])->name('pendaftaran.store');

    // Route for the AJAX search functionality
    Route::get('/api/search-kendaraan', [PendaftaranController::class, 'searchKendaraan'])->name('api.search.kendaraan');

    // Route for Dishub verification
    Route::get('/api/verify-dishub', [PendaftaranController::class, 'verifyDishub'])->name('api.verify.dishub');

    // Show pendaftaran (readonly)
    Route::get('/pendaftaran/{pendaftaran}/show', [PendaftaranController::class, 'show'])->name('pendaftaran.show');

    // Edit pendaftaran (form) and update action
    Route::get('/pendaftaran/{pendaftaran}/edit', [PendaftaranController::class, 'edit'])->name('pendaftaran.edit');
    Route::put('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'update'])->name('pendaftaran.update');

    // Delete pendaftaran
    Route::delete('/pendaftaran/{pendaftaran}', [PendaftaranController::class, 'destroy'])->name('pendaftaran.destroy');
    Route::get('/pendaftaran/export/all-csv', [PendaftaranController::class, 'exportAllCsv'])->name('pendaftaran.exportAllCsv');

    // pengujian
    Route::get('/listpengujian', [PengujianController::class, 'indexLivewire'])->name('listpengujian');

    // Manajemen Aset (v2.1 Livewire) — shell Blade + island; view semua role,
    // tulis admin/superadmin (dicek di component)
    Route::prefix('manajemen-aset')->name('aset.')->group(function () {
        Route::get('/aset', [\App\Http\Controllers\AsetController::class, 'assetList'])->name('index');
        Route::get('/aset/create', [\App\Http\Controllers\AsetController::class, 'assetCreate'])->name('create');
        Route::get('/aset/{asset}/edit', [\App\Http\Controllers\AsetController::class, 'assetEdit'])->name('edit');
        Route::get('/aset/{asset}/stiker', [\App\Http\Controllers\AsetController::class, 'stiker'])->name('stiker');
        Route::get('/aset/{asset}', [\App\Http\Controllers\AsetController::class, 'assetShow'])->name('show');
        Route::get('/consumable', [\App\Http\Controllers\AsetController::class, 'consumableList'])->name('consumable.index');
        Route::get('/consumable/create', [\App\Http\Controllers\AsetController::class, 'consumableCreate'])->name('consumable.create');
        Route::get('/consumable/{consumable}/edit', [\App\Http\Controllers\AsetController::class, 'consumableEdit'])->name('consumable.edit');
        Route::get('/mutasi', [\App\Http\Controllers\AsetController::class, 'mutasi'])->name('mutasi');
        Route::get('/archive', [\App\Http\Controllers\AsetController::class, 'archive'])->name('archive');
        // Perawatan Aset (jadwal time-based + riwayat + dokumentasi foto)
        Route::get('/perawatan', [\App\Http\Controllers\AsetController::class, 'maintenance'])->name('perawatan');
        Route::get('/perawatan/export', [\App\Http\Controllers\AsetController::class, 'maintenanceExport'])->name('perawatan.export');
    });

    // Menu entry for pengujian -> redirect to list
    Route::get('/pengujian', function () {
        return redirect()->route('listpengujian');
    })->name('pengujian');
    // Edit pengujian (load form with existing data)
    Route::get('/pengujian/{pengujian}/edit', [PengujianController::class, 'edit'])->name('pengujian.edit');
    // Show pengujian (view-only)
    Route::get('/pengujian/{pengujian}', [PengujianController::class, 'show'])->name('pengujian.show');
    // Preview hasil uji — partial modal (25 Des 2026), dipanggil AJAX dari Riwayat Uji
    Route::get('/pengujian/{pengujian}/preview-hasil', [PengujianController::class, 'previewHasil'])->name('pengujian.previewHasil');
    // P0 fix 15-12-2026: server-side privilege gate for pengujian mutations
    // (was UI-only gating; any authenticated user could POST via curl)
    Route::group(['middleware' => ['menuPrivilege:12,edit']], function () {
    // Store pengujian photos
    Route::post('/pengujian/{pengujian}/foto', [PengujianController::class, 'store_foto_kendaraan'])->name('pengujian.foto.store');
    // Store uji emisi results
    Route::post('/pengujian/{pengujian}/emisi', [PengujianController::class, 'store_uji_emisi'])->name('pengujian.emisi.store');
    // Store pit-lift results
    Route::post('/pengujian/{pengujian}/pitlift', [PengujianController::class, 'store_uji_pit_lift'])->name('pengujian.pitlift.store');
    // Store lampu utama results
    Route::post('/pengujian/{pengujian}/lampu', [PengujianController::class, 'store_uji_lampu_utama'])->name('pengujian.lampu.store');
    // Store rem results
    Route::post('/pengujian/{pengujian}/rem', [PengujianController::class, 'store_uji_rem'])->name('pengujian.rem.store');
    // Store kincup roda results
    Route::post('/pengujian/{pengujian}/kincup', [PengujianController::class, 'store_uji_kincup_roda'])->name('pengujian.kincup.store');
    // Store speedo results
    Route::post('/pengujian/{pengujian}/speedo', [PengujianController::class, 'store_uji_speedo'])->name('pengujian.speedo.store');
    // Store pra uji results
    Route::post('/pengujian/{pengujian}/prauji', [PengujianController::class, 'store_pra_uji'])->name('pengujian.prauji.store');
    // Verify pengujian
    Route::post('/pengujian/{pengujian}/verifikasi', [PengujianController::class, 'verifikasi'])->name('pengujian.verifikasi');
    });
    // Export BAP (surat keterangan tidak lulus) as PDF
    Route::get('/pengujian/{pengujian}/export-bap', [PengujianController::class, 'export_bap'])->name('pengujian.exportBap');
    // P0 fix 15-12-2026: mutations gated server-side
    Route::group(['middleware' => ['menuPrivilege:12,edit']], function () {
    // Sync pengujian to external system
    Route::post('/pengujian/sync', [PengujianController::class, 'sync'])->name('pengujian.sync');
    // Cancel sync pengujian (reset verification)
    Route::post('/pengujian/cancel-sync', [PengujianController::class, 'cancel_sync'])->name('pengujian.cancel_sync');

    // Penguji Approval Routes
    Route::post('/pengujian/approval/initialize', [PengujianController::class, 'initializeApproval'])->name('pengujian.approval.initialize');
    Route::post('/pengujian/approval/update', [PengujianController::class, 'updatePengujiApproval'])->name('pengujian.approval.update');
    Route::post('/pengujian/approval/refresh', [PengujianController::class, 'refreshPengujiApproval'])->name('pengujian.approval.refresh');
    });
    Route::get('/pengujian/{id}/approval/status', [PengujianController::class, 'getApprovalStatus'])->name('pengujian.approval.status');

    Route::get('/pengujianlulus', function () {
        return view('pages.jenisLayanan.pengujian.pengujianlulus');
    })->name('pengujianlulus');

    // Menu entry for numpang -> redirect to consolidated list with group filter
    Route::get('/listnumpang', function () {
        return redirect()->route('listpengujian', ['group' => \App\Models\Constant::NUMPANG_KELUAR]);
    })->name('listNumpang');

    Route::get('/listmutasi', function () {
        return redirect()->route('listpengujian', ['group' => \App\Models\Constant::MUTASI]);
    })->name('listmutasi');

    Route::get('/listperubahan', function () {
        return redirect()->route('listpengujian', ['group' => \App\Models\Constant::PERUBAHAN]);
    })->name('listperubahan');

    Route::get('/listrekom', [RekomController::class, 'index'])->name('listrekom');
    Route::get('/listrekom/{pengujian}/preview', [RekomController::class, 'preview'])->name('listrekom.preview');
    // P0 fix 15-12-2026: rekom lookup/proses gated server-side (was UI-only)
    Route::group(['middleware' => ['menuPrivilege:15,edit']], function () {
        Route::patch('/listrekom/{pengujian}/lookup', [RekomController::class, 'lookup'])->name('listrekom.lookup');
        Route::patch('/listrekom/{pengujian}/proses', [RekomController::class, 'proses'])->name('listrekom.proses');
    });

    Route::get('/listcetakulang', [CetakUlangController::class, 'index'])->name('listcetakulang');
    Route::get('/cetakulang/{pengujian}/edit', [CetakUlangController::class, 'edit'])->name('cetakulang.edit');

    //ikm (dalam middleware auth)
    Route::get('/pengaturanikm', [SurveyController::class, 'pengaturan'])->name('pengaturanikm');
    Route::post('/pengaturanikm/pertanyaan', [SurveyController::class, 'storePertanyaan'])->name('pengaturanikm.store');
    Route::put('/pengaturanikm/pertanyaan/{pertanyaan}', [SurveyController::class, 'updatePertanyaan'])->name('pengaturanikm.update');
    Route::delete('/pengaturanikm/pertanyaan/{pertanyaan}', [SurveyController::class, 'destroyPertanyaan'])->name('pengaturanikm.destroy');
    Route::patch('/pengaturanikm/pertanyaan/{pertanyaan}/urut', [SurveyController::class, 'urutPertanyaan'])->name('pengaturanikm.urut');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Ubah password sendiri (dropdown profil → "Ubah Password")
    Route::get('/ubahpassword', [AuthController::class, 'ubahPasswordForm'])->name('ubahpassword');
    Route::post('/ubahpassword', [AuthController::class, 'ubahPassword'])->name('ubahpassword.submit');

    // Halaman Bantuan & Panduan (dropdown profil) — tujuan + alur per modul
    Route::get('/bantuan', function () {
        return view('pages.bantuan');
    })->name('bantuan');
});

//ikm (public - tidak perlu login)
Route::get('/ikm', [SurveyController::class, 'index'])->name('ikm');
// Batas 3 submit/menit per IP (anti brute traffic) — keputusan owner 22 Des 2026
Route::post('/ikm/submit', [SurveyController::class, 'store'])->middleware('throttle:3,1')->name('ikm.submit');
// Hasil IKM (dashboard skor kepuasan) — staff, perlu login
Route::get('/ikm/hasil', [SurveyController::class, 'hasil'])->middleware('auth')->name('ikm.hasil');

// Queue/Antrian routes
// === PUBLIK (TV ruang tunggu, tanpa login) ===
// /antrian = layar display penuh; /dashboardantrian = tab Status + preview Layar TV.
Route::get('/antrian', [QueueController::class, 'display'])->name('antrian');
Route::get('/api/queue/current', [QueueController::class, 'getCurrentQueue'])->name('queue.current');
Route::get('/dashboardantrian', [QueueController::class, 'dashboardAntrian'])->name('dashboardantrian');
Route::get('/api/antrian/today', [QueueController::class, 'antrianToday'])->name('antrian.today');

// === STAFF (wajib login) ===
Route::middleware('auth')->group(function () {
    // Panggil nomor antrian milik satu pendaftaran — tombol "Panggil" di
    // kolom aksi List Pendaftaran (nomor mengikuti urutan/id pendaftaran).
    // Implicit binding: parameter name = nama method param + use Model di
    // controller (JANGAN pakai {param:Class} — itu bukan sintaks valid,
    // pattern-nya regex dan tidak pernah match).
    Route::post('/api/queue/panggil/{pendaftaran}', [QueueController::class, 'panggil'])->name('queue.panggil');
});

// URL lama di-redirect ke List Pendaftaran (kolom aksi: Cetak + Panggil)
Route::get('/cetakantrian', function () {
    return redirect()->route('pendaftaran.index');
})->name('cetakantrian');
Route::get('/panggilantrian', function () {
    return redirect()->route('pendaftaran.index');
})->name('panggildantrian');





// Example route to a list of pendaftaran data
// Route::get('/listpendaftaran', function () {
//     return view('listpendaftaran'); // Assuming you have this view
// });


// pendaftaran
Route::get('/pendaftaranbaru', function () {
    return view('pages.jenisLayanan.pendaftaran.pendaftaran');
})->name('pendaftaran');
// Route::get('/listpendaftaran', function () {
//     return view('pages.jenisLayanan.pendaftaran.listPendaftaran');
// })->name('listpendaftaran');


// numpang keluar
Route::get('/cetaknumpang', function () {
    return view('pages.jenisLayanan.numpang.cetak');
})->name('cetaknumpang');

// Mutasi
Route::get('/cetakmutasi', function () {
    return view('pages.jenisLayanan.mutasi.cetak');
})->name('cetakmutasi');

// perubahan
Route::get('/cetakperubahan', function () {
    return view('pages.jenisLayanan.perubahan.cetak');
})->name('cetakperubahan');

// Cetak Ulang
Route::get('/cetakulang', function () {
    return view('pages.jenisLayanan.cetakUlang.cetak');
})->name('cetakulang');

//wa notif
Route::get('/wa', [WhatsAppSettingController::class, 'waIndex'])->name('wa');
Route::get('/pengaturanwa', [WhatsAppSettingController::class, 'index'])->name('pengaturanwa');
Route::post('/pengaturanwa', [WhatsAppSettingController::class, 'store'])->name('pengaturanwa.store');
Route::post('/pengaturanwa/check-status', [WhatsAppSettingController::class, 'checkStatus'])->name('pengaturanwa.checkStatus');
Route::post('/pengaturanwa/auth', [WhatsAppSettingController::class, 'authenticate'])->name('pengaturanwa.auth');
Route::post('/pengaturanwa/reconnect', [WhatsAppSettingController::class, 'reconnect'])->name('pengaturanwa.reconnect');
Route::post('/pengaturanwa/send-test', [WhatsAppSettingController::class, 'sendTest'])->name('pengaturanwa.sendTest');
Route::post('/pengaturanwa/logout', [WhatsAppSettingController::class, 'logout'])->name('pengaturanwa.logout');
Route::post('/pengaturanwa/save-template', [WhatsAppSettingController::class, 'saveTemplate'])->name('pengaturanwa.saveTemplate');
Route::put('/pengaturanwa/template/{id}', [WhatsAppSettingController::class, 'updateTemplate'])->name('pengaturanwa.template.update');
Route::post('/pengaturanwa/reminder/collect', [WhatsAppSettingController::class, 'collectReminderCandidates'])->name('pengaturanwa.reminder.collect');
Route::post('/pengaturanwa/reminder/send-next', [WhatsAppSettingController::class, 'sendNextReminder'])->name('pengaturanwa.reminder.sendNext');
Route::post('/wa/send-row/{id}', [WhatsAppSettingController::class, 'sendReminderRow'])->name('wa.sendRow');
Route::put('/wa/update-phone/{id}', [WhatsAppSettingController::class, 'updateReminderPhone'])->name('wa.updatePhone');


//laporan
// (Riwayat Layanan /riwayat + /riwayat/export + /lihatriwayat DIHAPUS 25 Des 2026 —
//  riwayat uji per kendaraan pindah ke Master Data: /kendaraan/{id}/riwayat-uji)
Route::get('/laporanpelayanan', [LaporanPelayananController::class, 'index'])->name('laporanpelayanan');
Route::get('/laporanpelayanan/export', [LaporanPelayananController::class, 'export'])->name('laporanpelayanan.export');
Route::get('/laporanikm', [SurveyController::class, 'laporanIkm'])->name('laporanikm');
Route::get('/logaktivitas', [LogAktivitasController::class, 'index'])->name('logaktivitas');

// History BLUE (28 Des 2026) — read-only: datapengujian AKTIF (dibaca app BLUE
// via port 3306) + datapengujian_arsip (baris lama, fix payload BLUE Fase-1).
// Menu 42 di grup Laporan; TANPA operasi tulis (rollback arsip = SQL/artisan).
Route::group(['middleware' => ['auth', 'menuPrivilege:42,view']], function () {
    Route::get('/history-blue', [HistoryBlueController::class, 'index'])->name('history.blue');
    // Ekspor Excel + detail per baris (28 Des 2026) — read-only, semua role view
    Route::get('/history-blue/export', [HistoryBlueController::class, 'export'])->name('history.blue.export');
    Route::get('/history-blue/{sumber}/detail/{idx}', [HistoryBlueController::class, 'detail'])
        ->where('sumber', 'aktif|arsip')
        ->where('idx', '[0-9]+')
        ->name('history.blue.detail');
});

// Rekom Langsung (29 Des 2026, rev-3) — CEK STATUS + riwayat + ekspor utk
// SEMUA role dgn menu 43 (view); KIRIM REKOM khusus vendor (edit — role 2/3
// privileges edit=false; admin/superadmin bypass middleware → hard guard
// role_id===4 di controller catch mereka). Cek = lastexam read-only;
// kirim = insertexam (menulis ke kementrian) + riwayat & ekspor Excel.
Route::group(['middleware' => ['auth', 'menuPrivilege:43,view']], function () {
    Route::get('/rekom-langung', [RekomLangsungController::class, 'index'])->name('rekom.langsung');
    Route::get('/rekom-langung/export', [RekomLangsungController::class, 'export'])->name('rekom.langsung.export');
    Route::post('/rekom-langung/cek-status', [RekomLangsungController::class, 'cekStatus'])->name('rekom.langsung.cek');
});
Route::group(['middleware' => ['auth', 'menuPrivilege:43,edit']], function () {
    Route::post('/rekom-langung/kirim', [RekomLangsungController::class, 'kirim'])->name('rekom.langsung.kirim');
});

// Memo Internal (26 Des 2026) — dilihat semua role (menu 41 view); CRUD hanya
// role dgn privilege edit (admin/verifikator/vendor/superadmin; admin/superadmin
// di-bypass middleware). Group CRUD DIDAFTERKAN LEBIH DULU supaya /memo/create
// tidak tertangkap pola /memo/{memo}.
Route::group(['middleware' => ['auth', 'menuPrivilege:41,edit']], function () {
    Route::get('/memo/create', [MemoController::class, 'create'])->name('memo.create');
    Route::post('/memo', [MemoController::class, 'store'])->name('memo.store');
    Route::get('/memo/{memo}/edit', [MemoController::class, 'edit'])->name('memo.edit');
    Route::put('/memo/{memo}', [MemoController::class, 'update'])->name('memo.update');
    Route::delete('/memo/{memo}', [MemoController::class, 'destroy'])->name('memo.destroy');
    // Toggle "Tandai Selesai" (rev-3) — memo selesai tidak dihitung terlambat
    Route::post('/memo/{memo}/selesai', [MemoController::class, 'toggleSelesai'])->name('memo.selesai');
});
Route::group(['middleware' => ['auth', 'menuPrivilege:41,view']], function () {
    Route::get('/memo', [MemoController::class, 'index'])->name('memo.index');
    Route::get('/memo/{memo}', [MemoController::class, 'show'])->name('memo.show');
    Route::get('/memo/{memo}/lampiran/{file}', [MemoController::class, 'downloadFile'])->name('memo.file');
    // Preview inline (gambar/pdf/teks) — render di browser, bukan unduh (26 Des 2026)
    Route::get('/memo/{memo}/lampiran/{file}/preview', [MemoController::class, 'previewFile'])->name('memo.file.preview');
});


// P0 fix 15-12-2026: these blocks were shipped OUTSIDE the auth middleware
// ("temporary outside auth middleware for testing") and exposed user/role
// management + vendor syncs to the internet. Now gated by auth + menu privilege.
Route::group(['middleware' => ['auth', 'menuPrivilege:29,edit']], function () {
    // User management routes
    Route::resource('pengaturanuser', UserController::class);
    Route::patch('/pengaturanuser/{pengaturanuser}/toggle-status', [UserController::class, 'toggleStatus'])->name('pengaturanuser.toggle-status');
});

Route::group(['middleware' => ['auth', 'menuPrivilege:30,edit']], function () {
    // Role management routes
    Route::resource('pengaturanrole', RoleController::class);
    Route::patch('/pengaturanrole/{pengaturanrole}/toggle-status', [RoleController::class, 'toggleStatus'])->name('pengaturanrole.toggle-status');
});

Route::group(['middleware' => ['auth', 'menuPrivilege:31,edit']], function () {
    // Vendor setting routes
    Route::get('/pengaturanvendor', [VendorSettingController::class, 'index'])->name('pengaturanvendor');
    // Ekspor Log Perubahan Sistem (28 Des 2026) — "jaga-jaga kalau diminta"
    Route::get('/pengaturanvendor/changelog/export', [VendorSettingController::class, 'changelogExport'])->name('pengaturanvendor.changelog.export');
    Route::post('/pengaturanvendor', [VendorSettingController::class, 'store'])->name('pengaturanvendor.store');
    Route::post('/pengaturanvendor/test-connections', [VendorSettingController::class, 'testConnections'])->name('pengaturanvendor.testConnections');
    Route::post('/pengaturanvendor/sync-brands', [VendorSettingController::class, 'syncBrands'])->name('pengaturanvendor.syncBrands');
    Route::post('/pengaturanvendor/sync-types', [VendorSettingController::class, 'syncTypes'])->name('pengaturanvendor.syncTypes');
    Route::post('/pengaturanvendor/sync-variantypes', [VendorSettingController::class, 'syncVarianTypes'])->name('pengaturanvendor.syncVarianTypes');
    Route::post('/pengaturanvendor/sync-variandata', [VendorSettingController::class, 'syncVarianData'])->name('pengaturanvendor.syncVarianData');
    Route::post('/pengaturanvendor/sync-fuels', [VendorSettingController::class, 'syncFuels'])->name('pengaturanvendor.syncFuels');
    Route::post('/pengaturanvendor/sync-kelasjalan', [VendorSettingController::class, 'syncKelasJalan'])->name('pengaturanvendor.syncKelasJalan');
    Route::post('/pengaturanvendor/sync-area', [VendorSettingController::class, 'syncArea'])->name('pengaturanvendor.syncArea');
    Route::post('/pengaturanvendor/sync-pegawai', [VendorSettingController::class, 'syncPegawai'])->name('pengaturanvendor.syncPegawai');
    Route::post('/pengaturanvendor/sync-subvehicletype', [VendorSettingController::class, 'syncSubVehicleType'])->name('pengaturanvendor.syncSubVehicleType');
    Route::post('/pengaturanvendor/sync-statuspenerbitan', [VendorSettingController::class, 'syncStatusPenerbitan'])->name('pengaturanvendor.syncStatusPenerbitan');
    Route::post('/pengaturanvendor/sync-all-tables', [VendorSettingController::class, 'syncAllTables'])->name('pengaturanvendor.syncAllTables');
    Route::get('/pengaturanvendor/last-syncs', [VendorSettingController::class, 'getLastSyncs'])->name('pengaturanvendor.getLastSyncs');
    // Jam Kerja & Video Antrian (26 Des 2026)
    Route::post('/pengaturanvendor/jam-kerja', [VendorSettingController::class, 'jamKerjaSave'])->name('pengaturanvendor.jamkerja');
    Route::post('/pengaturanvendor/video', [VendorSettingController::class, 'videoStore'])->name('pengaturanvendor.video.store');
    Route::post('/pengaturanvendor/video/{id}/toggle', [VendorSettingController::class, 'videoToggle'])->name('pengaturanvendor.video.toggle');
    Route::post('/pengaturanvendor/video/{id}/delete', [VendorSettingController::class, 'videoDestroy'])->name('pengaturanvendor.video.delete');
});

// Monitor Server (v2.1, menu 40) — resource usage read-only; HANYA role 4 vendor
// (migrasi 2026_12_25_170000 + revisi 170200)
Route::get('/monitor-server', [\App\Http\Controllers\SystemController::class, 'monitor'])
    ->name('monitor.server')
    ->middleware(['auth', 'menuPrivilege:40,view']);
Route::get('/monitor-server/data', [\App\Http\Controllers\SystemController::class, 'data'])
    ->name('monitor.server.data')
    ->middleware(['auth', 'menuPrivilege:40,view']);
Route::get('/monitor-server/export', [\App\Http\Controllers\SystemController::class, 'export'])
    ->name('monitor.server.export')
    ->middleware(['auth', 'menuPrivilege:40,view']);

// P0 fix 15-12-2026: /debug-edit and /test-edit removed (unauthenticated info leak)

