<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\OrdenServicioController;
use App\Http\Controllers\ReparacionController;
use App\Http\Controllers\TecnicoController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;

// Rutas públicas (solo invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('login.post');
});

// Rutas protegidas (requieren sesión iniciada)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [AuthController::class, 'dashboard'])->name('dashboard');

    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('clientes', ClienteController::class)->only(['destroy']);

        Route::resource('tecnicos', TecnicoController::class)->except(['destroy']);
        Route::patch('tecnicos/{tecnico}/estado', [TecnicoController::class, 'cambiarEstado'])
            ->name('tecnicos.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador y Recepción
    Route::middleware('rol:administrador,recepcion')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (lectura de clientes al final)
    Route::resource('clientes', ClienteController::class)
        ->only(['index', 'show']);

    // Órdenes de Servicio y Reparaciones
    Route::resource('ordenes', OrdenServicioController::class)->parameters(['ordenes' => 'orden']);
    Route::resource('reparaciones', ReparacionController::class)->parameters(['reparaciones' => 'reparacion']);
});