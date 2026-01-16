@extends('layouts.app')

@section('title', 'Nuevo Viaje')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Programar Nuevo Viaje</h2>

    <form action="{{ route('viajes.store') }}" method="POST">
        @csrf
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Origen</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class="fas fa-map-marker-alt"></i></span>
                    <input type="text" name="origen" required class="w-full pl-10 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Destino</label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class="fas fa-flag-checkered"></i></span>
                    <input type="text" name="destino" required class="w-full pl-10 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                </div>
            </div>
        </div>

        <!-- Date field could be added in schema but using current timestamp for now. User didn't specify DATE input -->

        <div class="mb-5">
            <label class="block text-gray-700 text-sm font-bold mb-2">Vehículo Asignado</label>
            <select name="vehiculo_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                @foreach($vehiculos as $vehiculo)
                    <option value="{{ $vehiculo->id }}">
                        {{ $vehiculo->tipo->nombre }} - {{ $vehiculo->matricula }} (Cap: {{ $vehiculo->capacidad }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Estado Inicial</label>
            <select name="estado_id" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                @foreach($estados as $estado)
                    <option value="{{ $estado->id }}">{{ $estado->nombre }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex justify-end pt-4 border-t">
            <a href="{{ route('viajes.index') }}" class="text-gray-500 hover:text-gray-700 font-bold py-2 px-4 mr-2">
                Cancelar
            </a>
            <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white font-bold py-2 px-6 rounded shadow transition duration-200">
                <i class="fas fa-save mr-2"></i> Guardar Viaje
            </button>
        </div>
    </form>
</div>
@endsection
