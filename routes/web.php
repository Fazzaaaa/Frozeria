<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\TestController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Test Upload
Route::get('/test-upload', [TestController::class, 'form']);
Route::post('/test-upload', [TestController::class, 'testUpload']);

// Kategori Resource Routes
Route::resource('kategori', KategoriController::class);

// Barang Resource Routes
Route::resource('barang', BarangController::class);

// Bantuan
Route::get('/bantuan', function () {
    return view('bantuan.index');
})->name('bantuan');
