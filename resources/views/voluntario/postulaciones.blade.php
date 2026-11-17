<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Mis postulaciones</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">ONG</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Asistencia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($postulaciones as $p)
                        @php
                            $clase = match ($p->estado) {
                                'aprobada' => 'bg-secundario text-white',
                                'rechazada' => 'bg-red-700 text-white',
                                default => 'bg-acento text-texto',
                            };
                        @endphp
                        <tr class="border-b">
                            <td class="p-3">{{ $p->convocatoria->actividad }}</td>
                            <td class="p-3">{{ $p->convocatoria->ong }}</td>
                            <td class="p-3">{{ $p->convocatoria->fecha->format('d/m/Y') }}</td>
                            <td class="p-3"><span class="px-3 py-1 rounded font-semibold {{ $clase }}">{{ ucfirst($p->estado) }}</span></td>
                            <td class="p-3">
                                @if ($p->asistencia)
                                    {{ $p->asistencia->presente ? 'Presente ('.$p->asistencia->horas.' h)' : 'Ausente' }}
                                @else
                                    Sin registrar
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="p-3 text-center">Aun no te has postulado a ninguna convocatoria.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>