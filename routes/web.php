<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasyarakatController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/registrasi', [MasyarakatController::class, 'index'])
    ->name('masyarakat.index');

Route::post('/registrasi', [MasyarakatController::class, 'store'])
    ->name('masyarakat.store');
