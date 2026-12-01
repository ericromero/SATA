<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuzonController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Módulo de Buzón (Vista Profesor)
    Route::prefix('buzon')->name('buzon.')->group(function () {
        Route::get('/', [BuzonController::class, 'index'])->name('index');
        Route::get('/crear-mensaje', [BuzonController::class, 'crearMensaje'])->name('crear-mensaje');
        Route::post('/guardar-mensaje', [BuzonController::class, 'guardarMensaje'])->name('guardar-mensaje');
        Route::put('/mensaje/{id}', [BuzonController::class, 'actualizarMensaje'])->name('actualizar-mensaje');
        Route::delete('/mensaje/{id}', [BuzonController::class, 'eliminarMensaje'])->name('eliminar-mensaje');
        Route::get('/crear-aviso', [BuzonController::class, 'crearAviso'])->name('crear-aviso');
        Route::post('/guardar-aviso', [BuzonController::class, 'guardarAviso'])->name('guardar-aviso');
        Route::get('/grupos', [BuzonController::class, 'grupos'])->name('grupos');
        Route::get('/grupos/{grupo}/alumnos', [BuzonController::class, 'alumnosPorGrupo'])->name('alumnos');

        // Rutas específicas para la vista de Alumno
        Route::prefix('alumno')->name('alumno.')->group(function () {
            Route::get('/', [BuzonController::class, 'alumnoIndex'])->name('index');
            Route::get('/chats', [BuzonController::class, 'alumnoChats'])->name('chats');
            Route::post('/guardar-mensaje', [BuzonController::class, 'alumnoGuardarMensaje'])->name('guardar-mensaje');
            Route::put('/mensaje/{id}', [BuzonController::class, 'alumnoActualizarMensaje'])->name('actualizar-mensaje');
            Route::delete('/mensaje/{id}', [BuzonController::class, 'alumnoEliminarMensaje'])->name('eliminar-mensaje');
            Route::get('/grupos', [BuzonController::class, 'alumnoGrupos'])->name('grupos');
            Route::get('/grupos/{grupo}/companeros', [BuzonController::class, 'alumnoCompaneros'])->name('companeros');
            Route::get('/avisos', [BuzonController::class, 'alumnoAvisos'])->name('avisos');
        });
    });

});