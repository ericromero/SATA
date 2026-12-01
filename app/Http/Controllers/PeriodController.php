<?php

namespace App\Http\Controllers;

use App\Models\OrdinaryPeriod;
use App\Models\ExtraordinaryPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PeriodController extends Controller
{
    // ========================
    // PERIODOS ORDINARIOS
    // ========================
    public function ordinary()
    {
        $periodo = OrdinaryPeriod::where('is_active', true)
            ->latest('ordinary_p_id')
            ->first();

        return view('periodos.ordinary', compact('periodo'));
    }

    public function storeOrdinary(Request $request)
    {
        $validated = $request->validate([
            'fecha_inicio' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio'  => ['required', 'date_format:H:i'],
            'fecha_cierre' => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'hora_cierre'  => ['required', 'date_format:H:i'],
        ]);

        $inicio = Carbon::parse($validated['fecha_inicio'] . ' ' . $validated['hora_inicio']);
        $cierre = Carbon::parse($validated['fecha_cierre'] . ' ' . $validated['hora_cierre']);

        if ($cierre->lessThanOrEqualTo($inicio)) {
            return back()
                ->withErrors(['fecha_cierre' => 'La fecha y hora de cierre deben ser posteriores a las de inicio.'])
                ->withInput();
        }

        $periodo = OrdinaryPeriod::where('is_active', true)->latest('ordinary_p_id')->first();

        $datos = [
            'start_date'        => $validated['fecha_inicio'],
            'start_time'        => $validated['hora_inicio'],
            'end_date'          => $validated['fecha_cierre'],
            'end_time'          => $validated['hora_cierre'],
            'is_active'         => true,
            'is_extemporaneous' => false,
            'manager_id'        => Auth::id(),
        ];

        if ($periodo) {
            $periodo->update($datos);
        } else {
            OrdinaryPeriod::create($datos);
        }

        return back()->with('success', 'Periodo ordinario guardado correctamente en la base de datos.');
    }

    // ========================
    // PERIODOS EXTRAORDINARIOS
    // ========================
    public function extraordinary()
    {
        $periodo = ExtraordinaryPeriod::where('is_active', true)
            ->latest('extraordinary_p_id')
            ->first();

        return view('periodos.extraordinary', compact('periodo'));
    }

    public function storeExtraordinary(Request $request)
    {
        $validated = $request->validate([
            'fecha_inicio'      => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio'       => ['required', 'date_format:H:i'],
            'fecha_cierre'      => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'hora_cierre'       => ['required', 'date_format:H:i'],
            'aplicacion_inicio' => ['required', 'date', 'after_or_equal:today'],
            'aplicacion_fin'    => ['required', 'date', 'after_or_equal:aplicacion_inicio'],
        ]);

        $inicio = Carbon::parse($validated['fecha_inicio'] . ' ' . $validated['hora_inicio']);
        $cierre = Carbon::parse($validated['fecha_cierre'] . ' ' . $validated['hora_cierre']);

        if ($cierre->lessThanOrEqualTo($inicio)) {
            return back()
                ->withErrors(['fecha_cierre' => 'La fecha y hora de cierre del sistema deben ser posteriores a las de inicio.'])
                ->withInput();
        }

        $periodo = ExtraordinaryPeriod::where('is_active', true)->latest('extraordinary_p_id')->first();

        if ($periodo) {
            $periodo->update([
                'start_date'             => $validated['fecha_inicio'],
                'start_time'             => $validated['hora_inicio'],
                'end_date'               => $validated['fecha_cierre'],
                'end_time'               => $validated['hora_cierre'],
                'start_application_date' => $validated['aplicacion_inicio'],
                'end_application_date'   => $validated['aplicacion_fin'],
                'updated_by'             => Auth::id(),
            ]);
        } else {
            ExtraordinaryPeriod::create([
                'start_date'             => $validated['fecha_inicio'],
                'start_time'             => $validated['hora_inicio'],
                'end_date'               => $validated['fecha_cierre'],
                'end_time'               => $validated['hora_cierre'],
                'start_application_date' => $validated['aplicacion_inicio'],
                'end_application_date'   => $validated['aplicacion_fin'],
                'is_active'              => true,
                'period'                 => 1, // Ej. 1 = primera vuelta / periodo actual
                'register_by'            => Auth::id(),
            ]);
        }

        return back()->with('success', 'Periodo extraordinario y días de aplicación guardados correctamente.');
    }
}