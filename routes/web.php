<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PpdbController;
use App\Http\Controllers\AppAuthController;
use App\Http\Controllers\AdminPpdbController;
use App\Http\Controllers\AdminPembayaranController;
use App\Http\Controllers\AdminKelasController;

/* ============================================================================
 * HALAMAN PUBLIK
 * ============================================================================ */
Route::get('/', [PpdbController::class, 'home'])->name('ppdb.home');
Route::get('/biaya', [PpdbController::class, 'biaya'])->name('ppdb.biaya');
Route::get('/beasiswa', [PpdbController::class, 'beasiswa'])->name('ppdb.beasiswa');
Route::get('/panduan', [PpdbController::class, 'panduan'])->name('ppdb.panduan');
Route::get('/faq', [PpdbController::class, 'faq'])->name('ppdb.faq');

/* Formulir pendaftaran 4 langkah */
Route::get('/daftar', [PpdbController::class, 'daftarForm'])->name('ppdb.daftar.form');
Route::get('/daftar/submit', [PpdbController::class, 'daftarSubmit'])->name('ppdb.daftar.submit');
Route::post('/daftar/draft', [PpdbController::class, 'saveDraft'])->name('ppdb.daftar.draft');
Route::post('/daftar', [PpdbController::class, 'store'])->name('ppdb.daftar.store')
    ->middleware('throttle:10,1');

Route::get('/sukses', [PpdbController::class, 'sukses'])->name('ppdb.sukses')
    ->middleware('throttle:60,1');

/* Cek status */
Route::get('/cek-status', [PpdbController::class, 'cekStatusForm'])->name('ppdb.cek.form');
Route::post('/cek-status', [PpdbController::class, 'cekStatus'])->name('ppdb.cek.status')
    ->middleware('throttle:20,1');

/* Dokumen cetak */
Route::get('/kartu/{nomorPendaftaran}', [PpdbController::class, 'kartu'])->name('ppdb.kartu')
    ->middleware('throttle:60,1');
Route::get('/kwitansi/{nomorPendaftaran}', [PpdbController::class, 'kwitansi'])->name('ppdb.kwitansi')
    ->middleware('throttle:60,1');

/* Berkas (private disk) */
Route::get('/berkas/{file}', [PpdbController::class, 'berkas'])->name('ppdb.berkas');

/* Login pendaftar */
Route::get('/login', [AppAuthController::class, 'showLogin'])->name('ppdb.login');
Route::post('/login', [AppAuthController::class, 'login'])->name('ppdb.login.post')
    ->middleware('throttle:5,1');
Route::post('/logout', [AppAuthController::class, 'logout'])->name('ppdb.logout');

/* Google login pendaftar */
Route::get('/auth/google/redirect', [AppAuthController::class, 'googleRedirect'])->name('ppdb.google.redirect');
Route::get('/auth/google/callback', [AppAuthController::class, 'googleCallback'])->name('ppdb.google.callback');

/* ============================================================================
 * ADMIN LOGIN (tidak perlu middleware admin)
 * ============================================================================ */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminPpdbController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminPpdbController::class, 'login'])->name('login.post')->middleware('throttle:5,1');
    Route::post('/logout', [AdminPpdbController::class, 'logout'])->name('logout');
});

/* ============================================================================
 * ADMIN (middleware ppdb.admin)
 * ============================================================================ */
Route::prefix('admin')->name('admin.')->middleware(['ppdb.admin'])->group(function () {
    Route::get('/', [AdminPpdbController::class, 'dashboard'])->name('dashboard');
    Route::get('/pendaftar/{pendaftar}', [AdminPpdbController::class, 'show'])->name('show');
    Route::get('/pendaftar/{pendaftar}/edit', [AdminPpdbController::class, 'edit'])->name('edit');
    Route::put('/pendaftar/{pendaftar}', [AdminPpdbController::class, 'update'])->name('update');
    Route::delete('/pendaftar/{pendaftar}', [AdminPpdbController::class, 'destroy'])->name('destroy');
    Route::patch('/pendaftar/{pendaftar}/status', [AdminPpdbController::class, 'status'])->name('status');
    Route::get('/pendaftar/{pendaftar}/kartu', [AdminPpdbController::class, 'kartu'])->name('kartu');
    Route::get('/pendaftar/{pendaftar}/kwitansi', [AdminPpdbController::class, 'kwitansi'])->name('kwitansi');
    Route::get('/export', [AdminPpdbController::class, 'export'])->name('export');

    Route::resource('pembayaran', AdminPembayaranController::class)->except(['create']);
    Route::resource('kelas', AdminKelasController::class);
});
