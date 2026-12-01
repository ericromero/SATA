<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AcademicController extends Controller
{
    public function index()
    {
        // TODO: Al conectar BD, filtrar Academic::where('area_id', $areaDelSecretario)
        return view('plantilla.index');
    }

    public function store(Request $request)
    {
        return back();
    }
}
