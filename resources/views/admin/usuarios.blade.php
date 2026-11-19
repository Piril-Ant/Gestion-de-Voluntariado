<x-portal-layout>
    <x-slot name="header"><h2 class="font-semibold text-2xl">Usuarios</h2></x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <x-alerta />

        <div class="bg-white rounded-xl shadow p-6 overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-primario text-white">
                    <tr>
                        <th class="p-3">Nombre</th>
                        <th class="p-3">Correo</th>
                        <th class="p-3">Rol</th>
                        <th class="p-3">Cambiar rol</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($usuarios as $u)
                        <tr class="border-b">
                            <td class="p-3">{{ $u->name }}</td>
                            <td class="p-3">{{ $u->email }}</td>
                            <td class="p-3">{{ ucfirst($u->rol) }}</td>
                            <td class="p-3">
                                @if ($u->id === auth()->id())
                                    <span>Tu cuenta</span>
                                @else
                                    <form method="POST" action="{{ route('usuarios.rol', $u) }}" class="flex gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="rol" class="border border-gray-300 rounded px-2 py-1">
                                            @foreach (['voluntario', 'coordinador', 'administrador'] as $rol)
                                                <option value="{{ $rol }}" @selected($u->rol === $rol)>{{ ucfirst($rol) }}</option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="bg-secundario text-white px-3 py-2 rounded hover:opacity-90">Cambiar</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-portal-layout>