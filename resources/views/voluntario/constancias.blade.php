<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Mis constancias</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Codigo</th>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Emitida</th>
                        <th class="p-3">Horas</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($constancias as $c)
                        <tr class="border-b">
                            <td class="p-3 font-semibold">{{ $c->codigo }}</td>
                            <td class="p-3">{{ $c->postulacion->convocatoria->actividad }}</td>
                            <td class="p-3">{{ $c->emitida_en->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $c->horas }}</td>
                            <td class="p-3">
                                <a href="{{ route('constancias.pdf', $c) }}" class="bg-secundario text-white px-3 py-1 rounded hover:opacity-90">Descargar PDF</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-center">Todavia no tienes constancias. Se emiten cuando el coordinador registra tu asistencia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>