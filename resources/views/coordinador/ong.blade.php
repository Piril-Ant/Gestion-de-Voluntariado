<x-portal-layout>
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <h1 class="text-2xl font-semibold mb-6">Perfil de la ONG</h1>

        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('ong.guardar') }}">
                @csrf
                <div class="mb-4">
                    <label for="nombre" class="block font-medium mb-1">Nombre de la ONG</label>
                    <input id="nombre" name="nombre" type="text" value="{{ old('nombre', $perfil?->nombre) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('nombre') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="descripcion" class="block font-medium mb-1">Descripcion</label>
                    <textarea id="descripcion" name="descripcion" rows="4" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">{{ old('descripcion', $perfil?->descripcion) }}</textarea>
                    @error('descripcion') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="contacto" class="block font-medium mb-1">Contacto (correo o telefono)</label>
                    <input id="contacto" name="contacto" type="text" value="{{ old('contacto', $perfil?->contacto) }}" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('contacto') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <div class="mb-4">
                    <label for="sitio_web" class="block font-medium mb-1">Sitio web (opcional)</label>
                    <input id="sitio_web" name="sitio_web" type="text" value="{{ old('sitio_web', $perfil?->sitio_web) }}" placeholder="https://" class="w-full border-gray-300 rounded focus:border-primario focus:ring-primario">
                    @error('sitio_web') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="bg-primario text-white px-5 py-2 rounded hover:opacity-90">Guardar</button>
            </form>
        </div>
    </div>
</x-portal-layout>