<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Crear convocatoria</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 grid gap-6 lg:grid-cols-2">
        <div class="bg-white rounded-xl shadow p-6">
            <x-alerta />

            <form method="POST" action="{{ route('convocatoria.guardar') }}">
                @csrf

                <div class="mb-4">
                    <label for="actividad" class="block font-medium mb-1">Actividad</label>
                    <input id="actividad" name="actividad" type="text" value="{{ old('actividad') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('actividad') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="ong" class="block font-medium mb-1">ONG organizadora</label>
                    <input id="ong" name="ong" type="text" value="{{ old('ong') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('ong') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="fecha" class="block font-medium mb-1">Fecha</label>
                    <input id="fecha" name="fecha" type="date" value="{{ old('fecha') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('fecha') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="ubicacion" class="block font-medium mb-1">Ubicacion</label>
                    <input id="ubicacion" name="ubicacion" type="text" value="{{ old('ubicacion') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('ubicacion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="cupos" class="block font-medium mb-1">Cupos</label>
                    <input id="cupos" name="cupos" type="number" value="{{ old('cupos', 20) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('cupos') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="descripcion" class="block font-medium mb-1">Descripcion y perfil requerido</label>
                    <textarea id="descripcion" name="descripcion" rows="3" class="w-full border border-gray-300 rounded px-3 py-2">{{ old('descripcion') }}</textarea>
                    @error('descripcion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="bg-primario text-white px-5 py-2 rounded hover:opacity-90">Guardar</button>
            </form>
        </div>

        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <h3 class="font-semibold text-lg mb-3 text-primario">Convocatorias publicadas</h3>
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Cupos</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($convocatorias as $c)
                        <tr class="border-b">
                            <td class="p-3">{{ $c->actividad }}</td>
                            <td class="p-3">{{ $c->fecha->format('d/m/Y') }}</td>
                            <td class="p-3">{{ $c->cupos }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>