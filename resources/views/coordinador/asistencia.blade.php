<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Asistencia</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Voluntario</th>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Registro actual</th>
                        <th class="p-3">Registrar</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($postulaciones as $p)
                        <tr class="border-b">
                            <td class="p-3">{{ $p->user->name }}</td>
                            <td class="p-3">{{ $p->convocatoria->actividad }}</td>
                            <td class="p-3">
                                @if ($p->asistencia)
                                    {{ $p->asistencia->presente ? 'Presente ('.$p->asistencia->horas.' h)' : 'Ausente' }}
                                @else
                                    Sin registrar
                                @endif
                            </td>
                            <td class="p-3">
                                <form method="POST" action="{{ route('asistencia.guardar', $p) }}" class="flex gap-2 items-center">
                                    @csrf
                                    <select name="presente" class="border border-gray-300 rounded px-2 py-1">
                                        <option value="1" @selected($p->asistencia?->presente === true)>Presente</option>
                                        <option value="0" @selected($p->asistencia?->presente === false)>Ausente</option>
                                    </select>
                                    <input type="number" name="horas" min="1" max="24" value="{{ $p->asistencia && $p->asistencia->horas > 0 ? $p->asistencia->horas : 4 }}" class="w-20 border border-gray-300 rounded px-2 py-1">
                                    <button type="submit" class="bg-primario text-white px-3 py-2 rounded hover:opacity-90">Guardar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="p-3 text-center">No hay postulaciones aprobadas.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>