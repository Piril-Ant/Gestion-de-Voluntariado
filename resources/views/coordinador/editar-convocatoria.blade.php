<x-portal-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-semibold mb-6">Editar convocatoria</h1>

        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('convocatoria.actualizar', $convocatoria) }}" class="grid gap-4 sm:grid-cols-2">
                @csrf
                @method('PUT')
                <div>
                    <label for="actividad" class="block font-medium mb-1">Actividad</label>
                    <input id="actividad" name="actividad" type="text" value="{{ old('actividad', $convocatoria->actividad) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('actividad') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ong" class="block font-medium mb-1">ONG</label>
                    <input id="ong" name="ong" type="text" value="{{ old('ong', $convocatoria->ong) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('ong') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="fecha" class="block font-medium mb-1">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha', $convocatoria->fecha->format('Y-m-d')) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('fecha') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="ubicacion" class="block font-medium mb-1">Ubicacion</label>
                    <input id="ubicacion" name="ubicacion" type="text" value="{{ old('ubicacion', $convocatoria->ubicacion) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('ubicacion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="cupos" class="block font-medium mb-1">Cupos</label>
                    <input id="cupos" name="cupos" type="number" min="1" value="{{ old('cupos', $convocatoria->cupos) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('cupos') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2">
                    <label for="descripcion" class="block font-medium mb-1">Descripcion (opcional)</label>
                    <textarea id="descripcion" name="descripcion" rows="3" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">{{ old('descripcion', $convocatoria->descripcion) }}</textarea>
                    @error('descripcion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="sm:col-span-2 flex gap-2">
                    <button type="submit" class="bg-primario text-white px-5 py-2 rounded hover:opacity-90">Guardar cambios</button>
                    <a href="{{ route('convocatoria') }}" class="px-5 py-2 border border-gray-300 rounded hover:bg-fondo">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</x-portal-layout>