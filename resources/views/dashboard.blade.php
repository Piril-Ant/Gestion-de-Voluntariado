<x-portal-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl">Dashboard</h2>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <div class="bg-white rounded-xl shadow p-8">
            <h1 class="text-3xl font-bold text-primario">Bienvenido {{ auth()->user()->name }}</h1>
            <p class="mt-2">Rol: <span class="font-bold text-secundario">{{ ucfirst(auth()->user()->rol) }}</span></p>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mt-6">
                @foreach ($tarjetas as $titulo => $valor)
                    <div class="border-l-4 border-acento bg-fondo rounded p-4">
                        <p class="text-sm">{{ $titulo }}</p>
                        <p class="text-3xl font-bold text-primario">{{ $valor }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-portal-layout>