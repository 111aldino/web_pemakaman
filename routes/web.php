<?php

use App\Http\Controllers\Admin\BlokController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\LahanController as AdminLahan;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\RetribusiController as AdminRetribusi;
use App\Http\Controllers\Admin\TarifController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Keluarga\BerandaController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Petugas\JenazahController;
use App\Http\Controllers\Petugas\LahanController as PetugasLahan;
use App\Http\Controllers\Petugas\PendaftaranController;
use App\Http\Controllers\Petugas\RetribusiController as PetugasRetribusi;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', [LandingController::class, 'index'])->name('landing');
Route::get('/cari-makam', [LandingController::class, 'cariMakam'])->name('cari-makam');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// Admin TPU
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');

    Route::resource('blok', BlokController::class)->except(['show']);
    Route::resource('lahan', AdminLahan::class)->only(['index', 'create', 'store', 'destroy']);
    Route::resource('tarif', TarifController::class)->except(['show'])->parameters(['tarif' => 'tarif']);
    Route::resource('users', UserController::class)->except(['show']);

    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
    Route::get('/verifikasi/{jenazah}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
    Route::post('/verifikasi/{jenazah}/setujui', [VerifikasiController::class, 'setujui'])->name('verifikasi.setujui');
    Route::post('/verifikasi/{jenazah}/tolak', [VerifikasiController::class, 'tolak'])->name('verifikasi.tolak');
    Route::post('/verifikasi/{jenazah}/batalkan', [VerifikasiController::class, 'batalkan'])->name('verifikasi.batalkan');

    Route::get('/retribusi', [AdminRetribusi::class, 'index'])->name('retribusi.index');
    Route::post('/retribusi/terbitkan', [AdminRetribusi::class, 'terbitkan'])->name('retribusi.terbitkan');
    Route::post('/retribusi/{retribusi}/bayar', [AdminRetribusi::class, 'catatBayar'])->name('retribusi.bayar');
    Route::get('/retribusi/{retribusi}/kuitansi', [AdminRetribusi::class, 'kuitansi'])->name('retribusi.kuitansi');
    Route::delete('/retribusi/{retribusi}', [AdminRetribusi::class, 'destroy'])->name('retribusi.destroy');

    Route::get('/laporan/lahan', [LaporanController::class, 'lahan'])->name('laporan.lahan');
    Route::get('/laporan/lahan/pdf', [LaporanController::class, 'lahanPdf'])->name('laporan.lahan.pdf');
    Route::get('/laporan/lahan/csv', [LaporanController::class, 'lahanCsv'])->name('laporan.lahan.csv');
    Route::get('/laporan/retribusi', [LaporanController::class, 'retribusi'])->name('laporan.retribusi');
    Route::get('/laporan/retribusi/pdf', [LaporanController::class, 'retribusiPdf'])->name('laporan.retribusi.pdf');
    Route::get('/laporan/retribusi/csv', [LaporanController::class, 'retribusiCsv'])->name('laporan.retribusi.csv');
});

// Petugas Makam
Route::middleware(['auth', 'role:petugas,admin'])->prefix('petugas')->name('petugas.')->group(function () {
    Route::get('/dashboard', [PetugasDashboard::class, 'index'])->name('dashboard');

    Route::resource('pendaftaran', PendaftaranController::class)->only(['index', 'create', 'store', 'edit', 'update'])
        ->parameters(['pendaftaran' => 'jenazah']);

    Route::get('/jenazah', [JenazahController::class, 'index'])->name('jenazah.index');
    Route::get('/ahli-waris', [JenazahController::class, 'ahliWaris'])->name('ahli-waris.index');
    Route::get('/lahan', [PetugasLahan::class, 'index'])->name('lahan.index');

    Route::get('/retribusi', [PetugasRetribusi::class, 'index'])->name('retribusi.index');
    Route::post('/retribusi/{retribusi}/bayar', [PetugasRetribusi::class, 'catatBayar'])->name('retribusi.bayar');
    Route::get('/retribusi/{retribusi}/kuitansi', [PetugasRetribusi::class, 'kuitansi'])->name('retribusi.kuitansi');
});

// Ahli Waris / Keluarga
Route::middleware(['auth', 'role:ahli_waris'])->prefix('keluarga')->name('keluarga.')->group(function () {
    Route::get('/', [BerandaController::class, 'index'])->name('beranda');
    Route::get('/lahan/{lahan}', [BerandaController::class, 'lahan'])->name('lahan');
    Route::get('/retribusi/{retribusi}/kuitansi', [BerandaController::class, 'kuitansi'])->name('retribusi.kuitansi');
});
