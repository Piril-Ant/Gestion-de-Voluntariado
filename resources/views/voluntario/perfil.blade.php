<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Mi perfil de voluntario</h2></x-slot>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6">
            <x-alerta />

            <form method="POST" action="{{ route('perfil.guardar') }}">
                @csrf

                <div class="mb-4">
                    <label for="habilidades" class="block font-medium mb-1">Habilidades</label>
                    <input id="habilidades" name="habilidades" type="text" value="{{ old('habilidades', $perfil?->habilidades) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('habilidades') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="intereses" class="block font-medium mb-1">Intereses</label>
                    <input id="intereses" name="intereses" type="text" value="{{ old('intereses', $perfil?->intereses) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('intereses') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="experiencia" class="block font-medium mb-1">Experiencia</label>
                    <input id="experiencia" name="experiencia" type="text" value="{{ old('experiencia', $perfil?->experiencia) }}" class="w-full border border-gray-300 rounded px-3 py-2">
                    @error('experiencia') <p class="text-sm text-red-700 mt-1">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="bg-secundario text-white px-5 py-2 rounded hover:opacity-90">Guardar</button>
            </form>
        </div>
    </div>
</x-portal-layout>