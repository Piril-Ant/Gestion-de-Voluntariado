<?php

namespace App\Http\Controllers;

use App\Models\Resumen;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('dashboard', [
            'tarjetas' => Resumen::dashboard((string) auth()->user()->rol, (int) auth()->id()),
        ]);
    }
}
