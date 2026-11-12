<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoluntarioController extends Controller
{
    public function convocatorias(): View
    {
        $convocatorias = [
            ['actividad' => 'Limpieza de Parque', 'ong' => 'Huanuco Verde', 'fecha' => '15/11/2026', 'ubicacion' => 'Huanuco'],
            ['actividad' => 'Campana Medica', 'ong' => 'Manos Unidas', 'fecha' => '22/11/2026', 'ubicacion' => 'Tingo Maria'],
            ['actividad' => 'Apoyo Escolar', 'ong' => 'Educa Peru', 'fecha' => '29/11/2026', 'ubicacion' => 'Amarilis'],
        ];

        return view('voluntario.convocatorias', compact('convocatorias'));
    }

    public function perfil(): View
    {
        return view('voluntario.perfil');
    }

    public function guardarPerfil(Request $request): RedirectResponse
    {
        $request->validate([
            'habilidades' => ['required', 'string', 'max:255'],
            'intereses' => ['required', 'string', 'max:255'],
            'experiencia' => ['required', 'string', 'max:500'],
        ]);

        return back()->with('status', 'Formulario valido (todavia no se guarda en la base de datos).');
    }

    public function constancias(): View
    {
        $constancias = [
            ['actividad' => 'Limpieza de Parque', 'fecha' => '15/07/2026', 'horas' => 4],
            ['actividad' => 'Reforestacion', 'fecha' => '02/08/2026', 'horas' => 6],
        ];

        return view('voluntario.constancias', compact('constancias'));
    }
}
