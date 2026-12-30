<?php

use App\Http\Controllers\AdminSekretariatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MasterDataController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\RomoParokiController;
use App\Http\Controllers\TimKomsosController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes: Paroki Santo Paulus Wonosobo
|--------------------------------------------------------------------------
*/

// ==========================================
// 1. PUBLIC WEBSITE (GUEST / UMAT UMUM - READ ONLY)
// ==========================================
Route::name('public.')->group(function () {
    Route::get('/', [PublicController::class, 'index'])->name('index');
    Route::get('/profil-dan-sejarah', [PublicController::class, 'profil'])->name('profil');
    Route::get('/filosofi-arsitektur-dan-simbol', [PublicController::class, 'arsitektur'])->name('arsitektur');
    Route::get('/pastor', [PublicController::class, 'pastor'])->name('pastor');
    Route::get('/lingkungan-dan-stasi', [PublicController::class, 'lingkunganStasi'])->name('lingkungan_stasi');
    Route::get('/jadwal-ekaristi', [PublicController::class, 'jadwal'])->name('jadwal');
    Route::get('/agenda-kegiatan', [PublicController::class, 'agenda'])->name('agenda');
    Route::get('/agenda-kegiatan/{slug}', [PublicController::class, 'agendaDetail'])->name('agenda.detail');
    Route::get('/berita', [PublicController::class, 'berita'])->name('berita');
    Route::get('/berita/{slug}', [PublicController::class, 'beritaDetail'])->name('berita.detail');
    Route::get('/renungan-gembala', [PublicController::class, 'renungan'])->name('renungan');
    Route::get('/renungan-gembala/{slug}', [PublicController::class, 'renunganDetail'])->name('renungan.detail');
    Route::get('/warta-paroki', [PublicController::class, 'warta'])->name('warta');
    Route::get('/warta-paroki/{id}/unduh', [PublicController::class, 'wartaDownload'])->name('warta.download');
    Route::get('/galeri', [PublicController::class, 'galeri'])->name('galeri');
    Route::get('/galeri/{slug}', [PublicController::class, 'galeriDetail'])->name('galeri.detail');
    Route::get('/informasi-sakramen', [PublicController::class, 'sakramen'])->name('sakramen');
});

// ==========================================
// 1B. FALLBACK STORAGE ROUTE (WHEN SYMLINK public/storage IS UNAVAILABLE)
// ==========================================
Route::get('/storage/{path}', function (string $path) {
    $normalized = str_replace('\\', '/', $path);

    if ($normalized === '' || str_contains($normalized, "\0") || str_contains($normalized, '..')) {
        abort(404);
    }

    $baseDir = realpath(storage_path('app/public'));
    if ($baseDir === false) {
        abort(404);
    }

    $fullPath = realpath($baseDir . DIRECTORY_SEPARATOR . ltrim($normalized, '/'));
    if ($fullPath === false || !is_file($fullPath)) {
        abort(404);
    }

    $basePrefix = rtrim($baseDir, DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR;
    if (!str_starts_with($fullPath, $basePrefix)) {
        abort(404);
    }

    if (str_starts_with(basename($fullPath), '.')) {
        abort(404);
    }

    return response()->file($fullPath, [
        'Cache-Control' => 'public, max-age=86400',
    ]);
})->where('path', '.*')->name('storage.fallback');

// ==========================================
// 2. AUTENTIKASI (LOGIN & LOGOUT)
// ==========================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:30,1')->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================
// 3. TEROTENTIKASI (DASHBOARD AREA)
// ==========================================
Route::middleware(['auth'])->prefix('dashboard')->group(function () {

    // Beranda Dashboard (Semua Role Terdaftar)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');

    // ==========================================
    // A. MODUL SISTEM & MONITORING (EKSKLUSIF SUPER ADMIN)
    // ==========================================
    Route::middleware(['role:super_admin'])->prefix('admin')->name('admin.')->group(function () {
        // Manajemen Pengguna
        Route::get('/manajemen-pengguna', [AdminSekretariatController::class, 'usersIndex'])->name('users.index');
        Route::post('/manajemen-pengguna', [AdminSekretariatController::class, 'usersStore'])->name('users.store');
        Route::put('/manajemen-pengguna/{id}', [AdminSekretariatController::class, 'usersUpdate'])->whereNumber('id')->name('users.update');
        Route::post('/manajemen-pengguna/{id}/toggle', [AdminSekretariatController::class, 'usersToggleStatus'])->name('users.toggle');

        // Audit & Error Logs (3 Tab Monitoring)
        Route::get('/audit-logs', [AdminSekretariatController::class, 'auditLogs'])->name('audit_logs');
        Route::post('/audit-logs/error/{id}/resolve', [AdminSekretariatController::class, 'resolveErrorLog'])->name('audit_logs.resolve_error');
        Route::post('/audit-logs/simulate-error', [AdminSekretariatController::class, 'simulateError'])->name('audit_logs.simulate_error');
    });

    // ==========================================
    // A2. MODUL PANTAUAN PAROKI READ-ONLY (SUPER ADMIN, SEKRETARIAT & ROMO)
    // ==========================================
    Route::middleware(['role:super_admin,admin_sekretariat,romo_paroki'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/agenda-kegiatan', [AdminSekretariatController::class, 'agendaIndex'])->name('agenda.index');
        Route::get('/warta-paroki', [AdminSekretariatController::class, 'wartaIndex'])->name('warta.index');
    });

    // ==========================================
    // A3. MODUL OPERASIONAL PAROKI (SUPER ADMIN & SEKRETARIAT)
    // ==========================================
    Route::middleware(['role:super_admin,admin_sekretariat'])->prefix('admin')->name('admin.')->group(function () {
        // Jadwal Ekaristi
        Route::get('/jadwal-ekaristi', [AdminSekretariatController::class, 'jadwalIndex'])->name('jadwal.index');
        Route::post('/jadwal-ekaristi', [AdminSekretariatController::class, 'jadwalStore'])->name('jadwal.store');
        Route::put('/jadwal-ekaristi/{id}', [AdminSekretariatController::class, 'jadwalUpdate'])->name('jadwal.update');
        Route::delete('/jadwal-ekaristi/{id}', [AdminSekretariatController::class, 'jadwalDestroy'])->name('jadwal.destroy');

        // Petugas Liturgi
        Route::get('/petugas-liturgi', [AdminSekretariatController::class, 'petugasIndex'])->name('petugas.index');
        Route::post('/petugas-liturgi', [AdminSekretariatController::class, 'petugasStore'])->name('petugas.store');
        Route::put('/petugas-liturgi/{id}', [AdminSekretariatController::class, 'petugasUpdate'])->whereNumber('id')->name('petugas.update');
        Route::delete('/petugas-liturgi/{id}', [AdminSekretariatController::class, 'petugasDestroy'])->name('petugas.destroy');

        // Agenda Kegiatan (Tulis / Ubah / Hapus)
        Route::post('/agenda-kegiatan', [AdminSekretariatController::class, 'agendaStore'])->name('agenda.store');
        Route::put('/agenda-kegiatan/{id}', [AdminSekretariatController::class, 'agendaUpdate'])->whereNumber('id')->name('agenda.update');
        Route::delete('/agenda-kegiatan/{id}', [AdminSekretariatController::class, 'agendaDestroy'])->name('agenda.destroy');

        // Warta Paroki (Tulis / Ubah / Hapus)
        Route::post('/warta-paroki', [AdminSekretariatController::class, 'wartaStore'])->name('warta.store');
        Route::put('/warta-paroki/{id}', [AdminSekretariatController::class, 'wartaUpdate'])->whereNumber('id')->name('warta.update');
        Route::delete('/warta-paroki/{id}', [AdminSekretariatController::class, 'wartaDestroy'])->name('warta.destroy');
    });

    // ==========================================
    // B. MODUL ROMO PAROKI (+ OVERRIDE SUPER ADMIN)
    // ==========================================
    Route::middleware(['role:super_admin,romo_paroki'])->prefix('romo')->name('romo.')->group(function () {
        Route::get('/renungan', [RomoParokiController::class, 'renunganIndex'])->name('renungan.index');
        Route::get('/renungan/tulis', [RomoParokiController::class, 'renunganCreate'])->name('renungan.create');
        Route::post('/renungan', [RomoParokiController::class, 'renunganStore'])->name('renungan.store');
        Route::get('/renungan/{id}/edit', [RomoParokiController::class, 'renunganEdit'])->name('renungan.edit');
        Route::put('/renungan/{id}', [RomoParokiController::class, 'renunganUpdate'])->name('renungan.update');
        Route::delete('/renungan/{id}', [RomoParokiController::class, 'renunganDestroy'])->name('renungan.destroy');
    });

    // ==========================================
    // C1. DATA MASTER READ-ONLY PANTAUAN (SUPER ADMIN, SEKRETARIAT & ROMO)
    // ==========================================
    Route::middleware(['role:super_admin,admin_sekretariat,romo_paroki'])->prefix('master-data')->name('master.')->group(function () {
        Route::get('/lingkungan', [MasterDataController::class, 'lingkunganIndex'])->name('lingkungan.index');
        Route::get('/stasi', [MasterDataController::class, 'stasiIndex'])->name('stasi.index');
    });

    // ==========================================
    // C2. DATA MASTER PAROKI TULIS/KELOLA (SUPER ADMIN & SEKRETARIAT)
    // ==========================================
    Route::middleware(['role:super_admin,admin_sekretariat'])->prefix('master-data')->name('master.')->group(function () {
        // Profil
        Route::get('/profil-paroki', [MasterDataController::class, 'profil'])->name('profil');
        Route::put('/profil-paroki', [MasterDataController::class, 'profilUpdate'])->name('profil.update');

        // Sejarah
        Route::get('/sejarah-paroki', [MasterDataController::class, 'sejarahIndex'])->name('sejarah.index');
        Route::post('/sejarah-paroki', [MasterDataController::class, 'sejarahStore'])->name('sejarah.store');
        Route::put('/sejarah-paroki/{id}', [MasterDataController::class, 'sejarahUpdate'])->whereNumber('id')->name('sejarah.update');
        Route::delete('/sejarah-paroki/{id}', [MasterDataController::class, 'sejarahDestroy'])->name('sejarah.destroy');

        // Arsitektur & Simbol
        Route::get('/arsitektur-dan-simbol', [MasterDataController::class, 'arsitektur'])->name('arsitektur');
        Route::put('/arsitektur-filosofi', [MasterDataController::class, 'arsitekturFilosofiUpdate'])->name('arsitektur.update');
        Route::put('/arsitektur-simbol/{id}', [MasterDataController::class, 'arsitekturSimbolUpdate'])->name('simbol.update');

        // Pastor & Penugasan
        Route::get('/pastor', [MasterDataController::class, 'pastorIndex'])->name('pastor.index');
        Route::post('/pastor', [MasterDataController::class, 'pastorStore'])->name('pastor.store');
        Route::put('/pastor/{id}', [MasterDataController::class, 'pastorUpdate'])->whereNumber('id')->name('pastor.update');
        Route::post('/pastor/{pastorId}/pelayanan', [MasterDataController::class, 'pastorPelayananStore'])->whereNumber('pastorId')->name('pastor.pelayanan.store');

        // Lingkungan (14) - Update
        Route::put('/lingkungan/{id}', [MasterDataController::class, 'lingkunganUpdate'])->name('lingkungan.update');

        // Stasi (7) - Update
        Route::put('/stasi/{id}', [MasterDataController::class, 'stasiUpdate'])->name('stasi.update');

        // Organisasi Kategorial (7)
        Route::get('/organisasi-kategorial', [MasterDataController::class, 'kategorialIndex'])->name('kategorial.index');
        Route::put('/organisasi-kategorial/{id}', [MasterDataController::class, 'kategorialUpdate'])->name('kategorial.update');

        // Informasi Sakramen (7)
        Route::get('/informasi-sakramen', [MasterDataController::class, 'sakramenIndex'])->name('sakramen.index');
        Route::put('/informasi-sakramen/{id}', [MasterDataController::class, 'sakramenUpdate'])->name('sakramen.update');
    });

    // ==========================================
    // D. MODUL TIM KOMSOS / OMK (+ OVERRIDE SUPER ADMIN)
    // ==========================================
    Route::middleware(['role:super_admin,tim_komsos'])->prefix('komsos')->name('komsos.')->group(function () {
        // Berita
        Route::get('/berita', [TimKomsosController::class, 'beritaIndex'])->name('berita.index');
        Route::get('/berita/tulis', [TimKomsosController::class, 'beritaCreate'])->name('berita.create');
        Route::post('/berita', [TimKomsosController::class, 'beritaStore'])->name('berita.store');
        Route::get('/berita/{id}/edit', [TimKomsosController::class, 'beritaEdit'])->name('berita.edit');
        Route::put('/berita/{id}', [TimKomsosController::class, 'beritaUpdate'])->name('berita.update');
        Route::patch('/berita/{id}/toggle-status', [TimKomsosController::class, 'beritaToggleStatus'])->whereNumber('id')->name('berita.toggle_status');
        Route::delete('/berita/{id}', [TimKomsosController::class, 'beritaDestroy'])->name('berita.destroy');

        // Kategori Berita
        Route::get('/kategori-berita', [TimKomsosController::class, 'kategoriIndex'])->name('kategori.index');
        Route::post('/kategori-berita', [TimKomsosController::class, 'kategoriStore'])->name('kategori.store');
        Route::delete('/kategori-berita/{id}', [TimKomsosController::class, 'kategoriDestroy'])->name('kategori.destroy');

        // Galeri & Foto
        Route::get('/galeri', [TimKomsosController::class, 'galeriIndex'])->name('galeri.index');
        Route::post('/galeri', [TimKomsosController::class, 'galeriStore'])->name('galeri.store');
        Route::get('/galeri/{id}', [TimKomsosController::class, 'galeriShow'])->whereNumber('id')->name('galeri.show');
        Route::patch('/galeri/{id}/toggle-status', [TimKomsosController::class, 'galeriToggleStatus'])->whereNumber('id')->name('galeri.toggle_status');
        Route::delete('/galeri/{id}', [TimKomsosController::class, 'galeriDestroy'])->whereNumber('id')->name('galeri.destroy');
        Route::post('/galeri/{albumId}/upload', [TimKomsosController::class, 'galeriFotoUpload'])->whereNumber('albumId')->name('galeri.upload');
        Route::delete('/galeri/foto/{fotoId}', [TimKomsosController::class, 'galeriFotoDestroy'])->whereNumber('fotoId')->name('galeri.foto.destroy');
    });

});
