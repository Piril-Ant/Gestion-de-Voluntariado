<form method="GET" action="{{ $accion }}" class="grid gap-3 sm:grid-cols-4 mb-6">
    <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar por actividad, ONG o ubicacion" aria-label="Buscar" class="sm:col-span-2 border-gray-300 rounded focus:border-primario focus:ring-primario">
    <select name="ong" aria-label="ONG" class="border-gray-300 rounded focus:border-primario focus:ring-primario">
        <option value="">Todas las ONG</option>
        @foreach ($ongs as $ong)
            <option value="{{ $ong }}" @selected(request('ong') === $ong)>{{ $ong }}</option>
        @endforeach
    </select>
    <input type="date" name="desde" value="{{ request('desde') }}" aria-label="Desde la fecha" class="border-gray-300 rounded focus:border-primario focus:ring-primario">
    <div class="sm:col-span-4 flex gap-2">
        <button type="submit" class="bg-primario text-white px-4 py-2 rounded hover:opacity-90">Filtrar</button>
        <a href="{{ $accion }}" class="px-4 py-2 border border-gray-300 rounded hover:bg-fondo">Limpiar</a>
    </div>
    @error('buscar') <p class="sm:col-span-4 text-sm text-red-700">{{ $message }}</p> @enderror
    @error('desde') <p class="sm:col-span-4 text-sm text-red-700">{{ $message }}</p> @enderror
</form>