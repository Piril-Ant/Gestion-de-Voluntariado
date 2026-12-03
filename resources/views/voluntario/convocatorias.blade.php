<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Convocatorias disponibles</h2></x-slot>
    
    <x-filtros-convocatorias :accion="route('convocatorias')" />

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">ONG</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Ubicacion</th>
                        <th class="p-3">Cupos</th>
                        <th class="p-3">Accion</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($convocatorias as $c)
                        <tr class="border-b">
                            <td class="p-3">{{ $c->actividad }}</td>
                            <td class="p-3">{{ $c->ong }}</td>
                            <td class="p-3">{{ $c->fecha->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $c->ubicacion }}</td>
                            <td class="p-3">{{ $c->cupos }}</td>
                            <td class="p-3">
                                @if (in_array($c->id, $postuladas))
                                    <span class="px-3 py-1 rounded bg-acento text-texto font-semibold">Postulado</span>
                                @else
                                    <form method="POST" action="{{ route('postular', $c) }}">
                                        @csrf
                                        <button type="submit" class="bg-secundario text-white px-4 py-2 rounded hover:opacity-90">Postular</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="p-3 text-center">No hay convocatorias disponibles.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>