<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logística App</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <!-- Add FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gray-100 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-800 text-white flex flex-col shadow-lg">
        <div class="p-6 text-center border-b border-gray-700">
            <h1 class="text-2xl font-bold text-blue-400"><i class="fas fa-truck-moving mr-2"></i>Logística</h1>
        </div>
        <nav class="flex-1 p-4 space-y-2">
            <a href="{{ url('/') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white {{ request()->is('/') ? 'bg-gray-700 text-blue-400' : 'text-gray-300' }}">
                <i class="fas fa-tachometer-alt mr-2 w-6"></i> Dashboard
            </a>
            <a href="{{ route('shipments.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white {{ request()->routeIs('shipments.*') ? 'bg-gray-700 text-blue-400' : 'text-gray-300' }}">
                <i class="fas fa-box-open mr-2 w-6"></i> Envíos
            </a>
            <a href="{{ route('viajes.index') }}" class="block py-2.5 px-4 rounded transition duration-200 hover:bg-gray-700 hover:text-white {{ request()->routeIs('viajes.*') ? 'bg-gray-700 text-blue-400' : 'text-gray-300' }}">
                <i class="fas fa-route mr-2 w-6"></i> Viajes
            </a>
        </nav>
        <div class="p-4 border-t border-gray-700 text-sm text-gray-400 text-center">
            &copy; 2024 Logística App
        </div>
    </aside>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col overflow-hidden">
        <!-- Header -->
        <header class="bg-white shadow-sm z-10">
            <div class="flex items-center justify-between px-6 py-4">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('title', 'Panel de Control')
                </h2>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-600">Rodrigo</span>
                    <div class="h-8 w-8 rounded-full bg-blue-500 text-white flex items-center justify-center font-bold">
                        R
                    </div>
                </div>
            </div>
        </header>

        <!-- Scrollable Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100 p-6">
            @yield('content')
        </main>
    </div>

</body>
</html>
