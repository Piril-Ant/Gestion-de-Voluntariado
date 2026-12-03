<?php

namespace App\Http\Controllers;

use App\Http\Requests\FiltroConvocatorias;
use App\Mail\PostulacionActualizada;
use App\Models\Asistencia;
use App\Models\Convocatoria;
use App\Models\PerfilOng;
use App\Models\Postulacion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class CoordinadorController extends Controller
{
    public function convocatoria(FiltroConvocatorias $request): View
    {
        return view('coordinador.convocatorias', [
            'convocatorias' => Convocatoria::buscar($request->filtros()),
            'ongNombre' => PerfilOng::deUsuario((int) auth()->id())->nombre ?? '',
        ]);
    }

    public function guardarConvocatoria(Request $request): RedirectResponse
    {
        $datos = $request->validate($this->reglas(true));

        Convocatoria::crear($datos);

        return back()->with('status', 'Convocatoria creada correctamente.');
    }

    public function editarConvocatoria(Convocatoria $convocatoria): View
    {
        return view('coordinador.editar-convocatoria', compact('convocatoria'));
    }

    public function actualizarConvocatoria(Request $request, Convocatoria $convocatoria): RedirectResponse
    {
        $convocatoria->actualizarDatos($request->validate($this->reglas(false)));

        return redirect()->route('convocatoria')->with('status', 'Convocatoria actualizada correctamente.');
    }

    public function eliminarConvocatoria(Convocatoria $convocatoria): RedirectResponse
    {
        if ($convocatoria->tieneAprobadas()) {
            return back()->withErrors(['eliminar' => 'No se puede eliminar: la convocatoria tiene postulaciones aprobadas.']);
        }

        $convocatoria->delete();

        return back()->with('status', 'Convocatoria eliminada correctamente.');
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

        $estado = (string) $datos['estado'];

        $postulacion->cambiarEstado($estado);

        Mail::to($postulacion->user)->send(new PostulacionActualizada($postulacion, $estado));

        return back()->with('status', 'Postulacion '.$estado.' y voluntario notificado por correo.');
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

    public function ong(): View
    {
        return view('coordinador.ong', [
            'perfil' => PerfilOng::deUsuario((int) auth()->id()),
        ]);
    }

    public function guardarOng(Request $request): RedirectResponse
    {
        $datos = $request->validate([
            'nombre' => ['required', 'string', 'max:150'],
            'descripcion' => ['required', 'string', 'max:500'],
            'contacto' => ['required', 'string', 'max:150'],
            'sitio_web' => ['nullable', 'url', 'max:200'],
        ]);

        PerfilOng::guardarPara((int) auth()->id(), $datos);

        return back()->with('status', 'Perfil de la ONG guardado correctamente.');
    }

    /** @return array<string, array<int, string>> */
    private function reglas(bool $nueva): array
    {
        return [
            'actividad' => ['required', 'string', 'max:150'],
            'ong' => ['required', 'string', 'max:150'],
            'fecha' => $nueva ? ['required', 'date', 'after_or_equal:today'] : ['required', 'date'],
            'ubicacion' => ['required', 'string', 'max:150'],
            'cupos' => ['required', 'integer', 'min:1', 'max:500'],
            'descripcion' => ['nullable', 'string', 'max:500'],
        ];
    }
}
