<?php

namespace App\Http\Controllers;

use App\Models\Resumen;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    /** Lista los usuarios del sistema. */
    public function usuarios(): View
    {
        return view('admin.usuarios', [
            'usuarios' => User::listado(),
        ]);
    }

    /** Cambia el rol de un usuario (no se permite cambiar el propio). */
    public function cambiarRol(Request $request, User $user): RedirectResponse
    {
        $datos = $request->validate([
            'rol' => ['required', 'in:voluntario,coordinador,administrador'],
        ]);

        if ($user->id === auth()->id()) {
            return back()->withErrors(['rol' => 'No puedes cambiar tu propio rol.']);
        }

        $user->cambiarRol((string) $datos['rol']);

        return back()->with('status', 'Rol actualizado correctamente.');
    }

    /** Muestra los indicadores generales del sistema. */
    public function reportes(): View
    {
        return view('admin.reportes', [
            'reportes' => Resumen::general(),
        ]);
    }
}
