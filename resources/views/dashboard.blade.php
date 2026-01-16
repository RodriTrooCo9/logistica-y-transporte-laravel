@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Stat Card 1 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-blue-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-medium uppercase">Envíos Totales</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Shipment::count() }}</h3>
            </div>
            <div class="p-3 rounded-full bg-blue-100 text-blue-500">
                <i class="fas fa-box fa-2x"></i>
            </div>
        </div>
    </div>

    <!-- Stat Card 2 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-purple-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-medium uppercase">Viajes Activos</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Viaje::whereHas('estado', function($q){ $q->where('nombre', 'En Ruta'); })->count() }}</h3>
            </div>
            <div class="p-3 rounded-full bg-purple-100 text-purple-500">
                <i class="fas fa-truck fa-2x"></i>
            </div>
        </div>
    </div>
    
    <!-- Stat Card 3 -->
    <div class="bg-white rounded-lg shadow p-6 border-l-4 border-green-500">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-gray-500 text-sm font-medium uppercase">Vehículos Disp.</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ \App\Models\Vehiculo::count() }}</h3>
            </div>
            <div class="p-3 rounded-full bg-green-100 text-green-500">
                <i class="fas fa-car fa-2x"></i>
            </div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-700 mb-4">Acciones Rápidas</h3>
        <div class="flex flex-col space-y-3">
            <a href="{{ route('shipments.create') }}" class="block w-full text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded transition">
                <i class="fas fa-plus mr-2"></i> Registrar Nuevo Envío
            </a>
            <a href="{{ route('viajes.create') }}" class="block w-full text-center bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 px-4 rounded transition">
                <i class="fas fa-map-marker-alt mr-2"></i> Programar Viaje
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow-md p-6">
        <h3 class="text-lg font-bold text-gray-700 mb-4">Información del Sistema</h3>
        <p class="text-gray-600">Bienvenido al sistema de logística. Utiliza el menú lateral para navegar entre las diferentes secciones.</p>
    </div>
</div>
@endsection
