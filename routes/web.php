<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PermintaanController;
use App\Models\Permintaan;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.proses');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'cache.headers:no_store;private'])->group(function () {
    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');

    Route::get('/permintaan/create', [PermintaanController::class, 'create'])
        ->name('permintaan.create')->can('create', Permintaan::class);
    Route::post('/permintaan', [PermintaanController::class, 'store'])
        ->name('permintaan.store')->can('create', Permintaan::class);

    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])
        ->name('permintaan.show')->can('view', 'permintaan');
    Route::delete('/permintaan/{permintaan}', [PermintaanController::class, 'destroy'])
        ->name('permintaan.destroy')->can('batal', 'permintaan');
    Route::patch('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'putuskan'])
        ->name('permintaan.putuskan')->can('putuskan', 'permintaan');
});
