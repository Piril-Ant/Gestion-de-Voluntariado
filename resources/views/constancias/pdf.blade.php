<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Constancia {{ $constancia->codigo }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; color: #1F2937; text-align: center; }
        .marco { border: 6px solid #1E3A8A; padding: 40px; margin: 10px; }
        h1 { color: #1E3A8A; font-size: 34px; margin: 0 0 20px; }
        .nombre { font-size: 28px; color: #15803D; margin: 20px 0; }
        .texto { font-size: 16px; line-height: 1.6; }
        .codigo { margin-top: 30px; font-size: 13px; color: #6B7280; }
    </style>
</head>
<body>
    <div class="marco">
        <h1>Constancia de Voluntariado</h1>
        <p class="texto">Se certifica que</p>
        <p class="nombre">{{ $postulacion->user->name }}</p>
        <p class="texto">
            participo en la actividad <strong>{{ $postulacion->convocatoria->actividad }}</strong>
            de la ONG <strong>{{ $postulacion->convocatoria->ong }}</strong>,
            cumpliendo <strong>{{ $constancia->horas }} horas</strong> de servicio voluntario.
        </p>
        <p class="codigo">Codigo: {{ $constancia->codigo }} &middot; Emitida el {{ \Illuminate\Support\Carbon::parse($constancia->emitida_en)->format('d/m/Y') }}</p>
    </div>
</body>
</html>