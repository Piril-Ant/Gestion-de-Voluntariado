<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Mis constancias</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Actividad</th>
                        <th class="p-3">Fecha</th>
                        <th class="p-3">Horas</th>
                        <th class="p-3">Descargar</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($constancias as $c)
                        <tr class="border-b">
                            <td class="p-3">{{ $c['actividad'] }}</td>
                            <td class="p-3">{{ $c['fecha'] }}</td>
                            <td class="p-3">{{ $c['horas'] }}</td>
                            <td class="p-3"><button type="button" class="bg-acento text-texto px-4 py-2 rounded hover:opacity-90">PDF</button></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>