<?php

use Illuminate\Support\Facades\Route;
use Livewire\Volt\Volt;
use App\Http\Controllers\TitulacionController;

  Route::get('/dashboard', [TitulacionController::class, 'index'])->name('dashboard');
  Route::get('/titulacion/requisitos', [TitulacionController::class, 'requisitos'])->name('titulacion.requisitos');
  Route::get('/titulacion/editar-documentacion', [TitulacionController::class, 'editarDocumentacion'])->name('titulacion.editar_documentacion');
  Route::get('/titulacion/menu-f1', [TitulacionController::class, 'menuF1'])->name('titulacion.menu_f1');
  Route::get('/titulacion/seleccionar-modalidad', [TitulacionController::class, 'seleccionarModalidad'])->name('titulacion.seleccionar_modalidad');
  Route::get('/titulacion/registrar-f1', [TitulacionController::class, 'registrarF1'])->name('titulacion.registrar_f1');
  Route::get('/titulacion/buscador-docentes', [TitulacionController::class, 'buscadorDocentes'])->name('titulacion.buscador_docentes');
  Route::get('/titulacion/firmas-revision', [TitulacionController::class, 'firmasRevision'])->name('titulacion.firmas_revision');
  Route::get('/titulacion/observaciones', [TitulacionController::class, 'verObservaciones'])->name('titulacion.observaciones');
  Route::get('/titulacion/revision-dictamen', [TitulacionController::class, 'revisionDictamen'])->name('titulacion.revision_dictamen');
  Route::get('/titulacion/menu-f2', [TitulacionController::class, 'menuF2'])->name('titulacion.menu_f2');
  Route::get('/titulacion/f2/cargar-documento', [TitulacionController::class, 'cargarDocumentoF2'])->name('titulacion.cargar_documento_f2');
  Route::get('/titulacion/f2/generador', [TitulacionController::class, 'generadorF2'])->name('titulacion.generador_f2');
  Route::get('/titulacion/f2/revision-dictamen', [TitulacionController::class, 'revisionDictamenF2'])->name('titulacion.revision_dictamen_f2');
  Route::get('/titulacion/f2/firmas-revision', [TitulacionController::class, 'firmasRevisionF2'])->name('titulacion.firmas_revision_f2');
  Route::get('/titulacion/f2/observaciones', [TitulacionController::class, 'observacionesF2'])->name('titulacion.observaciones_f2');
  Route::get('/titulacion/docentes/bandeja', [TitulacionController::class, 'bandejaDocentes'])->name('titulacion.bandeja_docentes');
  Route::get('/titulacion/gestion', [TitulacionController::class, 'menuGestion'])->name('titulacion.menu_gestion');