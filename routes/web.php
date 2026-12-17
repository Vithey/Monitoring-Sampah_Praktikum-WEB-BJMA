<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\AdminController;


Route::get('/', function () {
    return view('welcome');
});

// Route Registrasi Masyarakat
Route::get('/admin/dashboard', [AdminController::class, 'index'])
    ->name('admin.dashboard');

Route::get('/admin/peta-laporan', [AdminController::class, 'peta'])
    ->name('admin.peta');

Route::get('/admin/perhitungan-vikor', [AdminController::class,'vikor'])
    ->name('admin.vikor');

Route::get('/admin/perhitungan-wp', [AdminController::class, 'wp'])
    ->name('admin.wp');

Route::get('/admin/perbandingan-metode', [AdminController::class,'perbandingan'])->name('admin.perbandingan');

Route::post('/admin/laporan/update-status/{id}' , [AdminController::class,'updateStatus'])->name('admin.laporan.status');

Route::get('/registrasi', [MasyarakatController::class, 'index'])
    ->name('masyarakat.index');

Route::post('/registrasi', [MasyarakatController::class, 'store'])
    ->name('masyarakat.store');
//Route untuk mengambil data JSOn Laporan berdasarkan ID
Route::get('/admin/lapor/detail/(id)', [AdminController::class, 'datailLaporan'])
    ->name('admin.laporan.detail');

// Route Login Masyarakat
Route::get('/login', [MasyarakatController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [MasyarakatController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [MasyarakatController::class, 'logout'])
    ->name('logout');

// Route Halaman Masyarakat yang Memerlukan Login
Route::middleware(['checkMasyarakatSession'])->group(function () {

    // Menampilkan form laporan
    Route::get('/lapor-sampah', [LaporanController::class, 'index'])
        ->name('lapor.index');

    // Menyimpan laporan
    Route::post('/lapor-sampah', [LaporanController::class, 'store'])
        ->name('lapor.store');

    // Riwayat laporan masyarakat (Pertemuan III)
    Route::get('/riwayat-laporan', [LaporanController::class, 'history'])
        ->name('lapor.history');

});
