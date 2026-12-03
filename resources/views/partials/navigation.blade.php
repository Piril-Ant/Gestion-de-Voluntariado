@php
    $menus = [
        'voluntario' => [
            ['convocatorias', 'Convocatorias'],
            ['perfil', 'Mi perfil'],
            ['constancias', 'Constancias'],
            ['mis-postulaciones', 'Mis postulaciones'],
        ],
        'coordinador' => [
            ['convocatoria', 'Convocatorias'],
            ['postulaciones', 'Postulaciones'],
            ['asistencia', 'Asistencia'],
            ['ong', 'Mi ONG'],
        ],
        'administrador' => [
            ['usuarios', 'Usuarios'],
            ['reportes', 'Reportes'],
        ],
    ];
@endphp

<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">

            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="font-bold text-primario text-lg">Voluntariado</a>

                {{-- Menu de escritorio --}}
                <div class="hidden sm:flex items-center gap-5 text-sm">
                    @guest
                        <a href="{{ route('home') }}" class="hover:text-primario">Inicio</a>
                    @endguest

                    @auth
                        <a href="{{ route('dashboard') }}"
                           class="hover:text-primario {{ request()->routeIs('dashboard') ? 'font-bold text-primario' : '' }}">Dashboard</a>

                        @foreach ($menus[auth()->user()->rol] ?? [] as [$ruta, $texto])
                            <a href="{{ route($ruta) }}"
                               class="hover:text-primario {{ request()->routeIs($ruta) ? 'font-bold text-primario' : '' }}">{{ $texto }}</a>
                        @endforeach
                    @endauth
                </div>
            </div>

            <div class="hidden sm:flex items-center gap-3 text-sm">
                @guest
                    <a href="{{ route('login') }}" class="hover:text-primario">Ingresar</a>
                    <a href="{{ route('register') }}" class="bg-primario text-white px-4 py-2 rounded-md hover:opacity-90">Registrarse</a>
                @endguest

                @auth
                    <span class="px-2 py-1 rounded bg-acento text-texto font-semibold">{{ ucfirst(auth()->user()->rol) }}</span>
                    <span>{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-primario text-white px-4 py-2 rounded-md hover:opacity-90">Cerrar sesion</button>
                    </form>
                @endauth
            </div>

            {{-- Menu movil --}}
            <details class="sm:hidden relative">
                <summary class="cursor-pointer px-3 py-2 border rounded list-none">Menu</summary>
                <div class="absolute right-0 mt-2 w-56 bg-white border rounded shadow z-10 p-3 flex flex-col gap-2 text-sm">
                    @guest
                        <a href="{{ route('home') }}">Inicio</a>
                        <a href="{{ route('login') }}">Ingresar</a>
                        <a href="{{ route('register') }}">Registrarse</a>
                    @endguest

                    @auth
                        <a href="{{ route('dashboard') }}">Dashboard</a>
                        @foreach ($menus[auth()->user()->rol] ?? [] as [$ruta, $texto])
                            <a href="{{ route($ruta) }}">{{ $texto }}</a>
                        @endforeach
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-left">Cerrar sesion</button>
                        </form>
                    @endauth
                </div>
            </details>
        </div>
    </div>
</nav>