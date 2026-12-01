<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class TitulacionController extends Controller
{
    // ================= GENERAL / TRANSVERSAL =================
    public function index()
    {
        return view('dashboard');
    }

    public function requisitos()
    {
        return view('titulacion.general.requisitos');
    }

    public function editarDocumentacion()
    {
        return view('titulacion.general.editar_documentacion');
    }

    public function buscadorDocentes()
    {
        return view('titulacion.general.buscador_docentes');
    }

    // ================= FASE I (FORMATO 1) =================
    public function menuF1()
    {
        return view('titulacion.fase1.menu_f1');
    }

    public function seleccionarModalidad()
    {
        return view('titulacion.fase1.seleccionar_modalidad');
    }

    public function registrarF1()
    {
        return view('titulacion.fase1.registrar_f1');
    }

    public function firmasRevision()
    {
        return view('titulacion.fase1.firmas_revision');
    }

    public function observaciones()
    {
        return view('titulacion.fase1.observaciones');
    }

    // ================= FASE II (FORMATO 2) =================
    public function menuF2()
    {
        return view('titulacion.fase2.menu_f2');
    }

    public function cargarDocumentoF2()
    {
        return view('titulacion.fase2.cargar_documento_f2');
    }

    public function generadorF2()
    {
        return view('titulacion.fase2.generador_f2');
    }

    public function firmasRevisionF2()
    {
        return view('titulacion.fase2.firmas_revision_f2');
    }

    public function observacionesF2()
    {
        return view('titulacion.fase2.observaciones_f2');
    }

    // ================= PANEL DOCENTES / SÍNODO =================
    public function bandejaDocentes()
    {
        return view('titulacion.docentes.bandeja_docentes');
    }

    public function revisionDictamen()
    {
        return view('titulacion.docentes.revision_dictamen');
    }

    public function revisionDictamenF2()
    {
        return view('titulacion.docentes.revision_dictamen_f2');
    }
    // ================= GESTIÓN DE PROYECTO =================
    public function menuGestion()
    {
        return view('titulacion.gestion.menu_gestion');
    }
}