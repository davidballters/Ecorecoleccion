<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RecoleccionController;
use App\Http\Controllers\ReporteController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Redirección raíz
Route::get('/', function () {
    return redirect('/login');
});

// Rutas de autenticación (guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Recolecciones
    Route::get('/recolecciones/create', [RecoleccionController::class, 'create'])->name('recolecciones.create');
    Route::post('/recolecciones', [RecoleccionController::class, 'store'])->name('recolecciones.store');
    Route::get('/recolecciones', [RecoleccionController::class, 'index'])->name('recolecciones.index');
    Route::post('/recolecciones/{recoleccion}/completar', [RecoleccionController::class, 'completar'])->name('recolecciones.completar');
    Route::post('/recolecciones/{recoleccion}/cancelar', [RecoleccionController::class, 'cancelar'])->name('recolecciones.cancelar');
    
    // Reportes
    Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
    
    // Avisos (placeholder)
    Route::get('/avisos', function () {
        return view('avisos.index');
    })->name('avisos');
    
    // Puntos (placeholder)
    Route::get('/puntos', function () {
        return view('puntos.index');
    })->name('puntos');
    
    // Perfil (placeholder)
    Route::get('/perfil', function () {
        return view('perfil.index');
    })->name('perfil');
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});