<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use App\Models\PerfilVoluntario;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class VoluntarioController extends Controller
{
    public function convocatorias(): View
    {
        return view('voluntario.convocatorias', [
            'convocatorias' => Convocatoria::listado(),
            'postuladas' => Postulacion::idsConvocatoriasDe((int) auth()->id()),
        ]);
    }

    public function postular(Convocatoria $convocatoria): RedirectResponse
    {
        $nueva = Postulacion::registrar((int) auth()->id(), $convocatoria->id);

        return back()->with(
            'status',
            $nueva ? 'Postulacion registrada correctamente.' : 'Ya estabas postulado a esta convocatoria.'
        );
    }

    public function perfil(): View
    {
        return view('voluntario.perfil', [
            'perfil' => PerfilVoluntario::deUsuario((int) auth()->id()),
        ]);
    }

    public function guardarPerfil(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'habilidades' => ['required', 'string', 'max:255'],
            'intereses' => ['required', 'string', 'max:255'],
            'experiencia' => ['required', 'string', 'max:500'],
        ]);

        PerfilVoluntario::guardarPara((int) auth()->id(), $datos);

        return back()->with('status', 'Perfil guardado correctamente.');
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
