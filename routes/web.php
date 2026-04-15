<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DramaController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;

/* =========================
   ROOT (INTELIGENTE)
========================= */

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('profile')
        : view('auth.login');
})->name('login');


/* =========================
   GUEST (NÃO LOGADO)
========================= */

Route::middleware('guest')->group(function () {

    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});


/* =========================
   AUTH (LOGADO)
========================= */

Route::middleware('auth')->group(function () {

    Route::get('/perfil', fn() => view('perfil'))->name('profile');
    Route::get('/moods', fn() => view('moods'))->name('moods.index');

    // DRAMA
    Route::get('/drama', [DramaController::class, 'index'])->name('drama.index');
    Route::post('/drama', [DramaController::class, 'store'])->name('drama.store');
    Route::put('/drama/{drama}', [DramaController::class, 'update'])->name('drama.update');
    Route::delete('/drama/{drama}', [DramaController::class, 'destroy'])->name('drama.destroy');
    Route::post('/drama/{drama}/react', [DramaController::class, 'react'])->name('drama.react');

    // LOGOUT
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});