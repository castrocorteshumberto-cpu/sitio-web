<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])
        ->middleware('2fa.confirmado')
        ->name('dashboard');

    Route::get('/seguridad', [SecurityController::class, 'index'])->name('seguridad.index');
});
