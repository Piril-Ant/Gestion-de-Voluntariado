<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Usuarios</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Correo</th>
                        <th class="p-3">Rol</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $u)
                        <tr class="border-b">
                            <td class="p-3">{{ $u['nombre'] }}</td>
                            <td class="p-3">{{ $u['correo'] }}</td>
                            <td class="p-3">{{ $u['rol'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>