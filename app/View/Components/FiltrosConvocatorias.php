<?php

namespace App\View\Components;

use App\Models\Convocatoria;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class FiltrosConvocatorias extends Component
{
    public function __construct(public string $accion) {}

    public function render(): View
    {
        return view('components.filtros-convocatorias', [
            'ongs' => Convocatoria::ongs(),
        ]);
    }
}
