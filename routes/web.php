
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\PetugasAuthController;
use App\Http\Controllers\PetugasDashboardController;
use App\Http\Controllers\PetugasReportController;
use App\Http\Controllers\ItemClaimController;

// Halaman utama
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

// Barang ditemukan
Route::get('/barang-ditemukan', [ReportController::class, 'index'])
    ->name('reports.index');

Route::get('/barang-ditemukan/{report}', [ReportController::class, 'show'])
    ->name('reports.show');

// Form laporan
Route::get('/laporan/{type}', [ReportController::class, 'create'])
    ->name('reports.create');

Route::post('/laporan/{type}', [ReportController::class, 'store'])
    ->name('reports.store');

// Pengajuan pengambilan barang
Route::post('/barang-ditemukan/{report}/klaim', [ItemClaimController::class, 'store'])
    ->name('claims.store');

// Login petugas
Route::get('/petugas/login', [PetugasAuthController::class, 'showLogin'])
    ->name('petugas.login');

Route::post('/petugas/login', [PetugasAuthController::class, 'login'])
    ->name('petugas.login.process');

Route::post('/petugas/logout', [PetugasAuthController::class, 'logout'])
    ->name('petugas.logout');

// Dashboard dan pengelolaan barang petugas
Route::middleware('auth')->group(function () {

    Route::get('/petugas/dashboard', [PetugasDashboardController::class, 'index'])
        ->name('petugas.dashboard');

    // Menerima dan mempublikasikan barang
    Route::post('/petugas/barang/{report}/terima', [PetugasReportController::class, 'terima'])
        ->name('petugas.barang.terima');

    Route::post('/petugas/barang/{report}/publikasikan', [PetugasReportController::class, 'publikasikan'])
        ->name('petugas.barang.publikasikan');

    // Konfirmasi dan pembatalan kecocokan barang
    Route::post('/petugas/pencocokan/{hilang}/{ditemukan}/konfirmasi', [PetugasReportController::class, 'konfirmasiCocok'])
        ->name('petugas.pencocokan.konfirmasi');

    Route::post('/petugas/pencocokan/{hilang}/{ditemukan}/batalkan', [PetugasReportController::class, 'batalkanCocok'])
        ->name('petugas.pencocokan.batalkan');

    // CRUD laporan barang
    Route::get('/petugas/barang/{report}/edit', [PetugasReportController::class, 'edit'])
        ->name('petugas.barang.edit');

    Route::put('/petugas/barang/{report}', [PetugasReportController::class, 'update'])
        ->name('petugas.barang.update');

    Route::delete('/petugas/barang/{report}', [PetugasReportController::class, 'destroy'])
        ->name('petugas.barang.destroy');

    // Verifikasi pengajuan pengambilan barang
    Route::post('/petugas/klaim/{claim}/setujui', [ItemClaimController::class, 'setujui'])
        ->name('petugas.klaim.setujui');

    Route::post('/petugas/klaim/{claim}/tolak', [ItemClaimController::class, 'tolak'])
        ->name('petugas.klaim.tolak');

    Route::post('/petugas/klaim/{claim}/selesaikan', [ItemClaimController::class, 'selesaikan'])
        ->name('petugas.klaim.selesaikan');

});
