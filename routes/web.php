<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return view('welcome');
});

// Route Registrasi Masyarakat
Route::get('/registrasi', [MasyarakatController::class, 'index'])
    ->name('masyarakat.index');

Route::post('/registrasi', [MasyarakatController::class, 'store'])
    ->name('masyarakat.store');

// Route Login Masyarakat
Route::get('/login', [MasyarakatController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [MasyarakatController::class, 'login'])
    ->name('login.process');

Route::post('/logout', [MasyarakatController::class, 'logout'])
    ->name('logout');


// Route Halaman Lapor Sampah
Route::middleware(['checkMasyarakatSession'])->group(function () {

    // Menampilkan form laporan
    Route::get('/lapor-sampah', [LaporanController::class, 'index'])
        ->name('lapor.index');

    // Menyimpan laporan
    Route::post('/lapor-sampah', [LaporanController::class, 'store'])
        ->name('lapor.store');

});

// Hanya bisa diakses jika sudah login
// Route Halaman Lapor Sampah
Route::middleware(['checkMasyarakatSession'])->group(function () {
    Route::get('/lapor-sampah', function () {
        return view('lapor_sampah');
    })->name('lapor.index');

});
