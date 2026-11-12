<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AdminController extends Controller
{
    public function usuarios(): View
    {
        $usuarios = [
            ['nombre' => 'Juan Perez', 'correo' => 'juan@correo.com', 'rol' => 'Voluntario'],
            ['nombre' => 'Carlos Diaz', 'correo' => 'carlos@correo.com', 'rol' => 'Coordinador'],
            ['nombre' => 'Ana Torres', 'correo' => 'ana@correo.com', 'rol' => 'Administrador'],
        ];

        return view('admin.usuarios', compact('usuarios'));
    }

    public function reportes(): View
    {
        $reportes = [
            ['indicador' => 'Voluntarios registrados', 'valor' => 85],
            ['indicador' => 'Actividades realizadas', 'valor' => 20],
            ['indicador' => 'Constancias emitidas', 'valor' => 60],
        ];

        return view('admin.reportes', compact('reportes'));
    }
}
