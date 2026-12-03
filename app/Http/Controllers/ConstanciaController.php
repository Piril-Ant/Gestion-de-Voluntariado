<?php

namespace App\Http\Controllers;

use App\Models\Constancia;
use App\Models\Postulacion;
use Dompdf\Dompdf;
use Illuminate\Http\Response;

class ConstanciaController extends Controller
{
    // Genera el PDF de la constancia, solo para el voluntario dueno
    public function pdf(Constancia $constancia): Response
    {
        $postulacion = Postulacion::query()->whereKey($constancia->postulacion_id)->firstOrFail();

        abort_unless((int) $postulacion->user_id === (int) auth()->id(), 403);

        $dompdf = new Dompdf;
        $dompdf->loadHtml(view('constancias.pdf', [
            'constancia' => $constancia,
            'postulacion' => $postulacion,
        ])->render());
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        return response((string) $dompdf->output(), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="'.$constancia->codigo.'.pdf"',
        ]);
    }
}
