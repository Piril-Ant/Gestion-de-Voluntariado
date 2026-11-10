<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Postulaciones</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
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
                    @foreach ($postulaciones as $p)
                        <tr class="border-b">
                            <td class="p-3">{{ $p['voluntario'] }}</td>
                            <td class="p-3">{{ $p['actividad'] }}</td>
                            <td class="p-3">{{ $p['estado'] }}</td>
                            <td class="p-3">
                                <button type="button" class="bg-secundario text-white px-3 py-2 rounded hover:opacity-90">Aprobar</button>
                                <button type="button" class="bg-red-700 text-white px-3 py-2 rounded hover:opacity-90">Rechazar</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>