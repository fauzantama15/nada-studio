<?php

use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublikController::class, 'beranda'])->name('publik.beranda');
Route::get('/katalog', [PublikController::class, 'katalog'])->name('publik.katalog');
Route::get('/tentang', [PublikController::class, 'tentang'])->name('publik.tentang');
Route::get('/alat/{alat:kode_alat}', [PublikController::class, 'detail'])->name('publik.detail');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'form'])->name('login');
    Route::post('/login', [LoginController::class, 'masuk'])->name('login.proses');
});

Route::post('/keluar', [LoginController::class, 'keluar'])->name('keluar');

Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AlatController::class, 'beranda'])->name('beranda');
    Route::get('/laporan/pdf', [AlatController::class, 'pdf'])->name('laporan.pdf');
    Route::resource('alat', AlatController::class)->except('destroy');
    Route::delete('/alat/{alat}', [AlatController::class, 'destroy'])->name('alat.destroy');
});