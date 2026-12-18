<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\KelasController;
use App\Http\Controllers\Panel\MapelController;
use App\Http\Controllers\Panel\SiswaController;
use App\Http\Controllers\Panel\UjianController;
use App\Http\Controllers\Panel\SoalController;
use App\Http\Controllers\Siswa\UjianSiswaController;
use App\Http\Controllers\Panel\HasilUjianController;
use App\Http\Controllers\Panel\GuruController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Route Panel Admin & Guru
Route::middleware(['auth', 'role:admin,guru'])->prefix('panel')->name('panel.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Khusus Admin: Kelola Akun Guru
    Route::middleware('role:admin')->group(function () {
        Route::resource('guru', GuruController::class)->except(['create', 'show', 'edit']);
    });

    Route::get('/ujian', [UjianController::class, 'index'])->name('ujian.index');
    Route::post('/ujian', [UjianController::class, 'store'])->name('ujian.store');
    Route::patch('/ujian/{ujian}/toggle', [UjianController::class, 'toggleStatus'])->name('ujian.toggle');
    Route::patch('/ujian/{ujian}/token', [UjianController::class, 'refreshToken'])->name('ujian.token');
    Route::delete('/ujian/{ujian}', [UjianController::class, 'destroy'])->name('ujian.destroy');

    Route::get('/ujian/{ujian}/soal', [SoalController::class, 'index'])->name('soal.index');
    Route::post('/ujian/{ujian}/soal', [SoalController::class, 'store'])->name('soal.store');
    Route::delete('/ujian/{ujian}/soal/{soal}', [SoalController::class, 'destroy'])->name('soal.destroy');

    Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas'])->except(['create', 'show', 'edit']);
    Route::resource('mapel', MapelController::class)->except(['create', 'show', 'edit']);
    Route::resource('siswa', SiswaController::class)->except(['create', 'show', 'edit']);

    Route::get('/ujian/{ujian}/hasil', [HasilUjianController::class, 'index'])->name('ujian.hasil');
    Route::delete('/ujian/{ujian}/reset/{siswa}', [HasilUjianController::class, 'resetSiswa'])->name('ujian.reset');
    Route::get('/ujian/{ujian}/export', [HasilUjianController::class, 'exportExcel'])->name('ujian.export');
    
    Route::get('/ujian/{ujian}/soal/template', [SoalController::class, 'downloadTemplate'])->name('soal.template');
    Route::post('/ujian/{ujian}/soal/import', [SoalController::class, 'import'])->name('soal.import');

    Route::get('/siswa/cetak-kartu', [SiswaController::class, 'cetakKartu'])->name('siswa.kartu');
    Route::get('/siswa/template-excel', [SiswaController::class, 'downloadTemplate'])->name('siswa.template');
    Route::post('/siswa/import-excel', [SiswaController::class, 'importExcel'])->name('siswa.import');
});

// Route Ruang Ujian Siswa
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/dashboard', [UjianSiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/ujian/{ujian}/konfirmasi', [UjianSiswaController::class, 'konfirmasi'])->name('ujian.konfirmasi');
    Route::post('/ujian/{ujian}/mulai', [UjianSiswaController::class, 'mulai'])->name('ujian.mulai');
    Route::get('/ujian/{ujian}/kerjakan', [UjianSiswaController::class, 'kerjakan'])->name('ujian.kerjakan');
    Route::post('/ujian/{ujian}/simpan-jawaban', [UjianSiswaController::class, 'simpanJawaban'])->name('ujian.simpan');
    Route::post('/ujian/{ujian}/selesai', [UjianSiswaController::class, 'selesai'])->name('ujian.selesai');
    Route::get('/ujian/{ujian}/hasil', [UjianSiswaController::class, 'hasil'])->name('ujian.hasil');
});
