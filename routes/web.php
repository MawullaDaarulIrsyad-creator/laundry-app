<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\PesananController;

Route::get('/', function () {
    return auth()->check() ? redirect('/home') : redirect()->route('login');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::middleware('auth')->group(function () {
    Route::resource('pelanggan', PelangganController::class)->except('show');
    Route::resource('kategori', KategoriController::class)->except('show');
    Route::resource('layanan', LayananController::class)->except('show');
    Route::resource('pesanan', PesananController::class)->except('show');
});
