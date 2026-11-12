<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoordinadorController extends Controller
{
    public function convocatoria(): View
    {
        return view('coordinador.convocatorias');
    }

    public function guardarConvocatoria(Request $request): RedirectResponse
    {
        $request->validate([
            'actividad' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'perfil' => ['required', 'string', 'max:255'],
        ]);

        return back()->with('status', 'Formulario valido (todavia no se guarda en la base de datos).');
    }

    public function postulaciones(): View
    {
        $postulaciones = [
            ['voluntario' => 'Juan Perez', 'actividad' => 'Campana Medica', 'estado' => 'Pendiente'],
            ['voluntario' => 'Maria Lopez', 'actividad' => 'Limpieza de Parque', 'estado' => 'Aprobada'],
            ['voluntario' => 'Luis Ramos', 'actividad' => 'Apoyo Escolar', 'estado' => 'Pendiente'],
        ];

        return view('coordinador.postulaciones', compact('postulaciones'));
    }

    public function asistencia(): View
    {
        $asistencias = [
            ['voluntario' => 'Juan Perez', 'actividad' => 'Limpieza de Parque', 'estado' => 'Presente'],
            ['voluntario' => 'Maria Lopez', 'actividad' => 'Limpieza de Parque', 'estado' => 'Ausente'],
        ];

        return view('coordinador.asistencia', compact('asistencias'));
    }
}
