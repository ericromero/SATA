<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeriodController;
use App\Http\Controllers\AcademicController;

Route::middleware(['auth'])->group(function () {
    
    // 1. Vista Secretario Técnico (Crea propuestas iniciales)
    Route::get('/propuestas/crear', function () {
        return view('propuestas.create');
    })->name('proposals.create');

    // 2. Vista Secretario Técnico (Bandeja para revisar cancelaciones y modificaciones)
    Route::get('/revision', function () { 
        return view('propuestas.review'); 
    })->name('proposals.review');

    // 3. Vista Docente (Bandeja para aceptar, modificar, cancelar o agregar)
    Route::get('/mis-propuestas', function () {
        return view('propuestas.my_proposals');
    })->name('proposals.my_proposals');

    // 4. Periodos Ordinarios y Extraordinarios
    Route::get('/periodos/ordinarios', [PeriodController::class, 'ordinary'])->name('periods.ordinary');
    Route::post('/periodos/ordinarios', [PeriodController::class, 'storeOrdinary'])->name('periods.ordinary.store');

    Route::get('/periodos/extraordinarios', [PeriodController::class, 'extraordinary'])->name('periods.extraordinary');
    Route::post('/periodos/extraordinarios', [PeriodController::class, 'storeExtraordinary'])->name('periods.extraordinary.store');

    // 5. Gestión de Plantilla
    Route::get('/plantilla', [AcademicController::class, 'index'])->name('academics.index');

    // Ruta pendiente
    Route::get('/periodos', function () { return view('dashboard'); })->name('periods.index');
});