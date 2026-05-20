<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EstudianteController;
use App\Http\Controllers\MateriaController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\DashboardController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('estudiantes', EstudianteController::class);
Route::resource('materias', MateriaController::class);

Route::get('asistencias', [AsistenciaController::class, 'index'])->name('asistencias.index');
Route::post('asistencias', [AsistenciaController::class, 'store'])->name('asistencias.store');
Route::get('asistencias/historial', [AsistenciaController::class, 'historial'])->name('asistencias.historial');
