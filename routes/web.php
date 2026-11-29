<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExerciseController;
use App\Http\Controllers\ProgressController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\WorkoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes — SALES FIT
|--------------------------------------------------------------------------
|
| Rotas públicas: catálogo de treinos e exercícios.
| Rotas autenticadas: dashboard, progresso, perfil, modo treino.
|
*/

// ── Rotas públicas (catálogo) ──
Route::get('/workouts', [WorkoutController::class, 'index'])->name('workouts');
Route::get('/workouts/{workout}', [WorkoutController::class, 'show'])->name('workouts.show');
Route::get('/workouts/{workout}/exercises/{exercise}', [ExerciseController::class, 'show'])->name('exercises.show');

// ── Rotas autenticadas ──
Route::middleware(['auth'])->group(function () {
    // Dashboard (página inicial)
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Progresso
    Route::get('/progress', [ProgressController::class, 'index'])->name('progress');

    // Perfil
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile');
    Route::patch('/profile', [ProfileController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])
        ->middleware('throttle:5,1')
        ->name('profile.avatar.update');
    Route::delete('/profile/avatar', [ProfileController::class, 'destroyAvatar'])
        ->middleware('throttle:5,1')
        ->name('profile.avatar.destroy');

    // Modo treino — execução dos exercícios
    Route::get('/workouts/{workout}/start', [WorkoutController::class, 'start'])->name('workouts.start');

    // Finalizar sessão de treino
    Route::patch('/workouts/{workout}/sessions/{session}/complete', [WorkoutController::class, 'complete'])->name('workouts.complete');

    // Sincronização offline
    Route::post('/workouts/sync', [\App\Http\Controllers\SyncController::class, 'store'])
        ->middleware('throttle:30,1')
        ->name('workouts.sync');
});

// ── Breeze auth routes (login, register, logout, etc.) ──
require __DIR__.'/auth.php';
