<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Models\Sector;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $sectors = Sector::orderBy('name')->get();

    return view('welcome', compact('sectors'));
})->name('home');

Route::view('/privacidad', 'privacy')->name('privacy');

Route::middleware('guest')->group(function () {
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.store');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/panel', function () {
        return view('dashboard');
    })->name('dashboard');

    Route::get('/admin', function () {
        return view('dashboard');
    })->middleware('role:administrador')->name('admin.index');

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');
});