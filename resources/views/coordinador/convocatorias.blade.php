<x-portal-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-semibold mb-6">Convocatorias</h1>

        <x-alerta />

        @error('eliminar')
            <div class="mb-4 rounded bg-red-100 text-red-800 px-4 py-3">{{ $message }}</div>
        @enderror

        <div class="bg-white rounded-xl shadow p-6 mb-8">
            <h2 class="text-lg font-semibold mb-4">Nueva convocatoria</h2>
            <form method="POST" action="{{ route('convocatoria.guardar') }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                <div>
                    <label for="actividad" class="block font-medium mb-1">Actividad</label>
                    <input id="actividad" name="actividad" type="text" value="{{ old('actividad') }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('actividad') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ong" class="block font-medium mb-1">ONG</label>
                    <input id="ong" name="ong" type="text" value="{{ old('ong', $ongNombre) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('ong') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="fecha" class="block font-medium mb-1">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha') }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('fecha') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ubicacion" class="block font-medium mb-1">Ubicacion</label>
                    <input id="ubicacion" name="ubicacion" type="text" value="{{ old('ubicacion') }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('ubicacion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="cupos" class="block font-medium mb-1">Cupos</label>
                    <input id="cupos" name="cupos" type="number" min="1" value="{{ old('cupos', 20) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('cupos') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="descripcion" class="block font-medium mb-1">Descripcion (opcional)</label>
                    <textarea id="descripcion" name="descripcion" rows="3" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">{{ old('descripcion') }}</textarea>
                    @error('descripcion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <button type="submit" class="bg-primario text-white px-5 py-2 rounded hover:opacity-90">Guardar</button>
                </div>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Convocatorias registradas</h2>

            <x-filtros-convocatorias :accion="route('convocatoria')" />

            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-primario text-white">
                        <tr>
                            <th class="p-3">Actividad</th>
                            <th class="p-3">ONG</th>
                            <th class="p-3">Fecha</th>
                            <th class="p-3">Ubicacion</th>
                            <th class="p-3">Cupos</th>
                            <th class="p-3">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($convocatorias as $convocatoria)
                            <tr class="border-b">
                                <td class="p-3">{{ $convocatoria->actividad }}</td>
                                <td class="p-3">{{ $convocatoria->ong }}</td>
                                <td class="p-3">{{ $convocatoria->fecha->format('d/m/Y') }}</td>
                                <td class="p-3">{{ $convocatoria->ubicacion }}</td>
                                <td class="p-3">{{ $convocatoria->cupos }}</td>
                                <td class="p-3 flex gap-2">
                                    <a href="{{ route('convocatoria.editar', $convocatoria) }}" class="bg-acento text-texto px-3 py-1 rounded hover:opacity-90">Editar</a>
                                    <form method="POST" action="{{ route('convocatoria.eliminar', $convocatoria) }}" onsubmit="return confirm('Eliminar esta convocatoria?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="bg-red-700 text-white px-3 py-1 rounded hover:opacity-90">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="p-3 text-center">No hay convocatorias que coincidan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-portal-layout>