<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Auth\LoginController;

// Halaman utama diarahkan ke halaman login
Route::get('/', function () {
    return redirect()->route('login');
});

// Route untuk login
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');

// Route untuk logout
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Route yang hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {

    // Admin dan pembaca bisa melihat daftar buku
    Route::get('/buku', [BukuController::class, 'index'])
        ->name('buku.index');

    // Hanya admin yang bisa mengelola buku
    Route::middleware('can:kelola-buku')->group(function () {
        Route::resource('buku', BukuController::class)
            ->except(['index', 'show']);
    });

});