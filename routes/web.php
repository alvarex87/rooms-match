<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\RoomRequestController;
use App\Models\Sector;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    $sectors = Sector::orderBy('name')->get();

    return view('welcome', compact('sectors'));
})->name('home');

Route::get('/habitaciones', [RoomController::class, 'index'])->name('rooms.index');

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

    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    Route::middleware('role:propietario,administrador')->group(function () {
        Route::get('/habitaciones/nueva', [RoomController::class, 'create'])->name('rooms.create');
        Route::post('/habitaciones', [RoomController::class, 'store'])->name('rooms.store');
    });

    Route::get('/habitaciones/{room}', [RoomController::class, 'show'])
        ->whereNumber('room')
        ->name('rooms.show');

    Route::post('/habitaciones/{room}/solicitar', [RoomRequestController::class, 'store'])
        ->whereNumber('room')
        ->middleware('role:inquilino')
        ->name('rooms.requests.store');

    Route::patch('/solicitudes/{roomRequest}', [RoomRequestController::class, 'updateStatus'])
        ->whereNumber('roomRequest')
        ->name('requests.update');
});