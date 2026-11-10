<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Asistencia</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Voluntario</th>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Estado</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($asistencias as $a)
                        <tr class="border-b">
                            <td class="p-3">{{ $a['voluntario'] }}</td>
                            <td class="p-3">{{ $a['actividad'] }}</td>
                            <td class="p-3">{{ $a['estado'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>