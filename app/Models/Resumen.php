<?php

namespace App\Models;

class Resumen
{
    /**
     * @return array<string, int>
     */
    public static function dashboard(string $rol, int $userId): array
    {
        return match ($rol) {
            'voluntario' => [
                'Convocatorias abiertas' => Convocatoria::count(),
                'Mis postulaciones' => count(Postulacion::idsConvocatoriasDe($userId)),
                'Constancias' => Constancia::delUsuario($userId)->count(),
            ],
            'coordinador' => [
                'Postulaciones pendientes' => Postulacion::where('estado', 'pendiente')->count(),
                'Convocatorias publicadas' => Convocatoria::count(),
                'Asistencias registradas' => Asistencia::where('presente', true)->count(),
            ],
            default => [
                'Usuarios registrados' => User::count(),
                'Convocatorias totales' => Convocatoria::count(),
                'Constancias emitidas' => Constancia::count(),
            ],
        };
    }

    /**
     * @return array<string, int>
     */
    public static function general(): array
    {
        return [
            'Voluntarios registrados' => User::where('rol', 'voluntario')->count(),
            'Convocatorias publicadas' => Convocatoria::count(),
            'Postulaciones recibidas' => Postulacion::count(),
            'Postulaciones aprobadas' => Postulacion::where('estado', 'aprobada')->count(),
            'Asistencias registradas' => Asistencia::where('presente', true)->count(),
            'Constancias emitidas' => Constancia::count(),
        ];
    }
}
