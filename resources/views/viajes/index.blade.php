@extends('layouts.app')

@section('title', 'Gestión de Viajes')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Viajes Programados</h2>
        <a href="{{ route('viajes.create') }}" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-4 rounded transition duration-200">
            <i class="fas fa-plus mr-2"></i> Nuevo Viaje
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">ID</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Origen</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Destino</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Fecha</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Vehículo</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($viajes as $viaje)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-3 px-4 border-b text-gray-500">#{{ $viaje->id }}</td>
                    <td class="py-3 px-4 border-b">{{ $viaje->origen }}</td>
                    <td class="py-3 px-4 border-b">{{ $viaje->destino }}</td>
                    <td class="py-3 px-4 border-b">{{ $viaje->fecha->format('d/m/Y H:i') }}</td>
                    <td class="py-3 px-4 border-b">
                        <div class="flex items-center">
                            @if($viaje->vehiculo->tipo->nombre == 'Camión') <i class="fas fa-truck text-gray-400 mr-2"></i>
                            @elseif($viaje->vehiculo->tipo->nombre == 'Moto') <i class="fas fa-motorcycle text-gray-400 mr-2"></i>
                            @else <i class="fas fa-car text-gray-400 mr-2"></i> @endif
                            
                            {{ $viaje->vehiculo->matricula }}
                            <span class="text-xs text-gray-500 ml-1">({{ $viaje->vehiculo->tipo->nombre }})</span>
                        </div>
                    </td>
                    <td class="py-3 px-4 border-b">
                        <span class="px-2 py-1 rounded text-xs font-bold
                            @if($viaje->estado->nombre == 'Pendiente') bg-orange-100 text-orange-800
                            @elseif($viaje->estado->nombre == 'En Ruta') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ $viaje->estado->nombre }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($viajes->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-route fa-3x mb-3 text-gray-300"></i>
                <p>No hay viajes registrados.</p>
            </div>
        @endif
    </div>
</div>
@endsection
