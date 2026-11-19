<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CoordinadorController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VoluntarioController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::middleware(['auth', 'role:voluntario'])->prefix('voluntario')->group(function () {
    Route::get('/convocatorias', [VoluntarioController::class, 'convocatorias'])->name('convocatorias');
    Route::post('/convocatorias/{convocatoria}/postular', [VoluntarioController::class, 'postular'])->name('postular');
    Route::get('/postulaciones', [VoluntarioController::class, 'postulaciones'])->name('mis-postulaciones');
    Route::get('/perfil', [VoluntarioController::class, 'perfil'])->name('perfil');
    Route::post('/perfil', [VoluntarioController::class, 'guardarPerfil'])->name('perfil.guardar');
    Route::get('/constancias', [VoluntarioController::class, 'constancias'])->name('constancias');
});

Route::middleware(['auth', 'role:coordinador'])->prefix('coordinador')->group(function () {
    Route::get('/convocatoria', [CoordinadorController::class, 'convocatoria'])->name('convocatoria');
    Route::post('/convocatoria', [CoordinadorController::class, 'guardarConvocatoria'])->name('convocatoria.guardar');
    Route::get('/postulaciones', [CoordinadorController::class, 'postulaciones'])->name('postulaciones');
    Route::patch('/postulaciones/{postulacion}', [CoordinadorController::class, 'cambiarEstado'])->name('postulaciones.estado');
    Route::get('/asistencia', [CoordinadorController::class, 'asistencia'])->name('asistencia');
    Route::post('/asistencia/{postulacion}', [CoordinadorController::class, 'guardarAsistencia'])->name('asistencia.guardar');
});

Route::middleware(['auth', 'role:administrador'])->prefix('admin')->group(function () {
    Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('usuarios');
    Route::patch('/usuarios/{user}/rol', [AdminController::class, 'cambiarRol'])->name('usuarios.rol');
    Route::get('/reportes', [AdminController::class, 'reportes'])->name('reportes');
});

require __DIR__.'/settings.php';
