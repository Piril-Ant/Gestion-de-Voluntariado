<p>Hola {{ $postulacion->user->name }},</p>

<p>Tu postulacion a la actividad <strong>{{ $postulacion->convocatoria->actividad }}</strong> ({{ $postulacion->convocatoria->ong }}) fue <strong>{{ $estado }}</strong>.</p>

<p>Fecha de la actividad: {{ $postulacion->convocatoria->fecha->format('d/m/Y') }} en {{ $postulacion->convocatoria->ubicacion }}.</p>

<p>Portal de Gestion de Voluntariado</p>