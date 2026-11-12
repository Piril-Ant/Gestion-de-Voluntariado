<?php

namespace App\Http\Controllers;

use App\Models\Convocatoria;
use App\Models\Postulacion;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $userId = (int) auth()->id();

        $resumen = [
            'voluntario' => [
                'Convocatorias abiertas' => Convocatoria::count(),
                'Mis postulaciones' => count(Postulacion::idsConvocatoriasDe($userId)),
                'Constancias' => 2,
            ],
            'coordinador' => ['Postulaciones pendientes' => 3, 'Convocatorias activas' => 2, 'Asistencias hoy' => 5],
            'administrador' => ['Usuarios registrados' => 120, 'Convocatorias totales' => 20, 'Participacion %' => 72],
        ];

        return view('dashboard', [
            'tarjetas' => $resumen[auth()->user()->rol] ?? [],
        ]);
    }
}
