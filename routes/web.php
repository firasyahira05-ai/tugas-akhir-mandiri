<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResepController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'masuk']);
});

Route::middleware('auth')->group(function () {
    Route::get('/', [ResepController::class, 'index'])->name('resep.index');
    Route::resource('resep', ResepController::class)->except('index');
    Route::post('/logout', [AuthController::class, 'keluar'])->name('logout');
});
