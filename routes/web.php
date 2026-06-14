<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;

/*
|--------------------------------------------------------------------------
| WEB ROUTES
|--------------------------------------------------------------------------
*/

// HALAMAN AWAL
Route::get('/', function () {
    return view('welcome');
});

// LOGIN
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// =========================
// ROUTE SETELAH LOGIN
// =========================
Route::middleware('ceklogin')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');

    // USER
    Route::get('/dashboard/buku', [UserController::class, 'buku']);
    Route::get('/dashboard/pinjam', [UserController::class, 'pinjam']);

    Route::post('/dashboard/pinjam', [UserController::class, 'storePinjam'])
        ->name('pinjam.store');
    Route::get('/dashboard/anggota', [UserController::class, 'formAnggota']);
    Route::post('/dashboard/anggota', [UserController::class, 'storeAnggota']);
    Route::get('/dashboard/anggota/edit', [UserController::class, 'editAnggota']);
    Route::post('/dashboard/anggota/update', [UserController::class, 'updateAnggota']);

    // ADMIN
    Route::middleware('role:admin')->group(function () {
        Route::resource('buku', BukuController::class);
        Route::resource('anggota', AnggotaController::class);
        Route::resource('peminjaman', PeminjamanController::class);
        Route::resource('pengembalian', PengembalianController::class);
    });

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/kembali', [AuthController::class, 'dashboard']);
    Route::get('/kembali', [AuthController::class, 'dashboard']);


});