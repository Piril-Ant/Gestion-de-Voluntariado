<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{
    public function index()
    {
        $resumen = [
            'voluntario'    => ['Convocatorias abiertas' => 2, 'Mis postulaciones' => 1, 'Constancias' => 1],
            'coordinador'   => ['Postulaciones pendientes' => 3, 'Convocatorias activas' => 2, 'Asistencias hoy' => 5],
            'administrador' => ['Usuarios registrados' => 120, 'Convocatorias totales' => 20, 'Participacion %' => 72],
        ];

        return view('dashboard', [
            'tarjetas' => $resumen[auth()->user()->rol] ?? [],
        ]);
    }
}