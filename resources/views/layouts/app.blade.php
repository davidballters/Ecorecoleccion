<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'EcoRecolección')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gradient-to-br from-green-50 to-blue-50 min-h-screen">
    @auth
    <!-- Navbar -->
    <nav class="bg-white shadow-md">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <div class="flex-shrink-0 flex items-center">
                        <div class="bg-gradient-to-br from-green-400 to-blue-500 p-2 rounded-lg">
                            <i class="fas fa-recycle text-white text-2xl"></i>
                        </div>
                        <span class="ml-3 text-xl font-bold text-gray-800">EcoRecolección</span>
                    </div>
                    <div class="hidden sm:ml-8 sm:flex sm:space-x-4">
                        <a href="/dashboard" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('dashboard') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-home mr-1"></i> Inicio
                        </a>
                        <a href="/recolecciones/create" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('recolecciones/create') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-calendar-plus mr-1"></i> Solicitar
                        </a>
                        <a href="/avisos" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('avisos') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-bell mr-1"></i> Avisos
                            @if(session('notificaciones_pendientes', 0) > 0)
                            <span class="bg-red-500 text-white text-xs px-2 py-1 rounded-full ml-1">{{ session('notificaciones_pendientes') }}</span>
                            @endif
                        </a>
                        <a href="/reportes" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('reportes') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-chart-bar mr-1"></i> Reportes
                        </a>
                        <a href="/puntos" class="px-3 py-2 rounded-md text-sm font-medium {{ request()->is('puntos') ? 'bg-green-100 text-green-700' : 'text-gray-700 hover:bg-gray-100' }}">
                            <i class="fas fa-trophy mr-1"></i> Puntos
                        </a>
                    </div>
                </div>
                <div class="flex items-center" x-data="{ open: false }">
                    <div class="bg-gradient-to-r from-orange-400 to-red-400 text-white px-4 py-2 rounded-lg mr-4">
                        <i class="fas fa-star mr-1"></i>
                        <span class="font-bold">{{ auth()->user()->puntos_totales }}</span>
                        <span class="text-sm">puntos</span>
                    </div>
                    <button @click="open = !open" class="flex items-center text-sm focus:outline-none">
                        <div class="bg-green-500 text-white w-10 h-10 rounded-full flex items-center justify-center font-bold">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </div>
                        <span class="ml-2 text-gray-700 hidden sm:block">{{ auth()->user()->name }}</span>
                        <i class="fas fa-chevron-down ml-2 text-gray-500"></i>
                    </button>
                    <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 top-16 mt-2 w-48 bg-white rounded-md shadow-lg py-1 z-50">
                        <a href="/perfil" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-user mr-2"></i> Mi Perfil
                        </a>
                        <a href="/notificaciones" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-bell mr-2"></i> Notificaciones
                        </a>
                        <a href="/historial" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                            <i class="fas fa-history mr-2"></i> Historial
                        </a>
                        <hr class="my-1">
                        <form method="POST" action="/logout">
                            @csrf
                            <button type="submit" class="block w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100">
                                <i class="fas fa-sign-out-alt mr-2"></i> Cerrar Sesión
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </nav>
    @endauth

    <!-- Mensajes Flash -->
    @if(session('success'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('success') }}</span>
        </div>
    </div>
    @endif

    @if(session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4">
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
            <span class="block sm:inline">{{ session('error') }}</span>
        </div>
    </div>
    @endif

    <!-- Contenido Principal -->
    <main class="py-8">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>