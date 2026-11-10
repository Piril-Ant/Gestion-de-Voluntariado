<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Crear convocatoria</h2></x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
                    <label for="perfil" class="block font-medium mb-1">Perfil requerido</label>
                    <input id="perfil" name="perfil" type="text" value="{{ old('perfil') }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('perfil') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="bg-primario text-white px-5 py-2 rounded hover:opacity-90">Guardar</button>
            </form>
        </div>
    </div>
</x-portal-layout>