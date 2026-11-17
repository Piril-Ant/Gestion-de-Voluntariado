<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Postulaciones</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Voluntario</th>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Estado</th>
                        <th class="p-3">Acciones</th>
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
                            <td class="p-3">{{ $p->user->name }}</td>
                            <td class="p-3">{{ $p->convocatoria->actividad }}</td>
                            <td class="p-3"><span class="px-3 py-1 rounded font-semibold {{ $clase }}">{{ ucfirst($p->estado) }}</span></td>
                            <td class="p-3">
                                @if ($p->estado === 'pendiente')
                                    <div class="flex gap-2">
                                        <form method="POST" action="{{ route('postulaciones.estado', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="aprobada">
                                            <button type="submit" class="bg-secundario text-white px-3 py-2 rounded hover:opacity-90">Aprobar</button>
                                        </form>
                                        <form method="POST" action="{{ route('postulaciones.estado', $p) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="estado" value="rechazada">
                                            <button type="submit" class="bg-red-700 text-white px-3 py-2 rounded hover:opacity-90">Rechazar</button>
                                        </form>
                                    </div>
                                @else
                                    <span>Revisada</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-center">No hay postulaciones.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>