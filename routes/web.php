<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PegawaiController;

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/', function () {
    return view('pasien.welcome');
})->name('welcome');

Route::middleware('ceklogin')->group(function () {

    // ===== PASIEN =====
    Route::get('/pasien/data', [PasienController::class, 'index'])
        ->name('pasien.index');

    Route::resource('pasien', PasienController::class)
        ->except(['index']);

    // ===== PEGAWAI (TAMPIL DATA SAJA) =====
    Route::middleware('role:PJ IT')->group(function () {
        Route::get('/pegawai', [PegawaiController::class, 'index'])
            ->name('pegawai.index');
    });

});
