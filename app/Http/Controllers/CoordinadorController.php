<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CoordinadorController extends Controller
{
    public function convocatoria(): View
    {
        return view('coordinador.convocatorias', [
            'convocatorias' => Convocatoria::listado(),
        ]);
    }

    public function guardarConvocatoria(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'actividad' => ['required', 'string', 'max:150'],
            'ong' => ['required', 'string', 'max:150'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'cupos' => ['required', 'integer', 'min:1', 'max:500'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ]);

        Convocatoria::crear($datos);

        return back()->with('status', 'Convocatoria creada correctamente.');
    }

    public function postulaciones(): View
    {
        return view('coordinador.postulaciones', [
            'postulaciones' => Postulacion::todas(),
        ]);
    }

    public function cambiarEstado(Request $request, Postulacion $postulacion): RedirectResponse
    {
        $datos = $request->validate([
            'estado' => ['required', 'in:aprobada,rechazada'],
        ]);

        $postulacion->cambiarEstado((string) $datos['estado']);

        return back()->with('status', 'Postulacion '.$datos['estado'].' correctamente.');
    }

    public function asistencia(): View
    {
        return view('coordinador.asistencia', [
            'postulaciones' => Postulacion::aprobadas(),
        ]);
    }

    public function guardarAsistencia(Request $request, Postulacion $postulacion): RedirectResponse
    {
        abort_if($postulacion->estado !== 'aprobada', 403, 'Solo se registra asistencia a postulaciones aprobadas.');

        $datos = $request->validate([
            'presente' => ['required', 'boolean'],
            'horas' => ['required', 'integer', 'min:1', 'max:24'],
        ]);

        Asistencia::registrar($postulacion->id, (bool) $datos['presente'], (int) $datos['horas']);

        return back()->with('status', 'Asistencia registrada correctamente.');
    }
}
