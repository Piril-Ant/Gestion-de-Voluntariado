<x-portal-layout>
    <div class="max-w-5xl mx-auto px-4 py-12">
        <div class="bg-white rounded-xl shadow p-10 text-center">
            <h1 class="text-4xl font-bold text-primario">Portal de Gestion de Voluntariado</h1>
            <p class="mt-4 text-lg">
                Las ONG publican convocatorias, los voluntarios se postulan y los coordinadores
                aprueban postulaciones, registran asistencia y emiten constancias.
            </p>

            <div class="mt-8">
                @guest
                    <a href="{{ route('register') }}" class="inline-block bg-primario text-white px-6 py-3 rounded-md font-semibold hover:opacity-90">Crear cuenta</a>
                    <a href="{{ route('login') }}" class="inline-block bg-acento text-texto px-6 py-3 rounded-md font-semibold hover:opacity-90 ml-2">Ingresar</a>
                @endguest

                @auth
                    <p class="mb-4">Hola, <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->rol }})</p>
                    <a href="{{ route('dashboard') }}" class="inline-block bg-secundario text-white px-6 py-3 rounded-md font-semibold hover:opacity-90">Ir al dashboard</a>
                @endauth
            </div>
        </div>
    </div>
</x-portal-layout>