<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Creando Vida - Unión CBTA 35')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @stack('styles')
</head>
<body class="bg-gray-100 font-sans text-gray-800 flex flex-col min-h-screen">

    <!-- NAVBAR SUPERIOR -->
    <header class="bg-white shadow-sm px-6 py-3 flex flex-wrap justify-between items-center z-20 sticky top-0">
        <a href="{{ route('inicio') }}" class="flex items-center space-x-3">
            <div class="text-green-600 text-3xl">
                <i class="fa-solid fa-seedling"></i>
            </div>
            <div>
                <h1 class="text-xl font-bold text-green-700 leading-none">Creando Vida</h1>
            </div>
            <span class="border-l border-gray-300 pl-3 text-xs text-gray-600 font-medium">
                Unión CBTA 35<br>Reforesta
            </span>
        </a>

        <nav class="flex flex-wrap gap-5 text-sm font-medium text-gray-700 mt-2 md:mt-0">
            <a href="{{ route('inicio') }}" 
               class="{{ request()->routeIs('inicio') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 transition' }}">
               Inicio
            </a>

            <a href="{{ route('mapa') }}" 
               class="{{ request()->routeIs('mapa') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 transition' }}">
               Mapa Interactivo
            </a>

            <a href="{{ route('especies') }}" 
               class="{{ request()->routeIs('especies') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 transition' }}">
               Especies
            </a>

            <a href="{{ route('jornadas') }}" 
               class="{{ request()->routeIs('jornadas') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 transition' }}">
               Registro Jornadas
            </a>

            <a href="{{ route('estadisticas') }}" 
               class="{{ request()->routeIs('estadisticas') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 transition' }}">
               Estadísticas
            </a>

            <a href="{{ route('perfil') }}" 
               class="{{ request()->routeIs('perfil') ? 'text-green-700 font-bold border-b-2 border-green-600 pb-1' : 'hover:text-green-600 font-semibold transition' }}">
               Mi Perfil ({{ Auth::user()->name ?? 'Julian Ramirez' }})
            </a>
        </nav>
    </header>

    <!-- CONTENIDO DE CADA SECCIÓN -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- FOOTER -->
    <footer class="bg-[#2c352d] text-gray-300 text-xs py-3 px-6">
        <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-2">
            <div>Contacto | Acerca de | Ubicación</div>
            <div class="font-medium text-white">Propuesta de Proyecto Final | CBTA 35</div>
            <div>Tecnologías: Laravel, Leaflet.js, PostgreSQL</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>