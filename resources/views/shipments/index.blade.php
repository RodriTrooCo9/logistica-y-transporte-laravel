@extends('layouts.app')

@section('title', 'Lista de Envíos')

@section('content')
<div class="bg-white rounded-lg shadow-md p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-xl font-bold text-gray-800">Envíos Registrados</h2>
        <a href="{{ route('shipments.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-4 rounded transition duration-200">
            <i class="fas fa-plus mr-2"></i> Nuevo Envío
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Tracking</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Remitente</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Destinatario</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Origen</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Destino</th>
                    <th class="py-2 px-4 bg-gray-100 font-bold text-gray-600 border-b">Estado</th>
                </tr>
            </thead>
            <tbody>
                @foreach($shipments as $shipment)
                <tr class="hover:bg-gray-50 transition">
                    <td class="py-3 px-4 border-b font-mono text-sm">{{ $shipment->tracking_number }}</td>
                    <td class="py-3 px-4 border-b">{{ $shipment->sender_name }}</td>
                    <td class="py-3 px-4 border-b">{{ $shipment->receiver_name }}</td>
                    <td class="py-3 px-4 border-b">{{ $shipment->origin }}</td>
                    <td class="py-3 px-4 border-b">{{ $shipment->destination }}</td>
                    <td class="py-3 px-4 border-b">
                        <span class="px-2 py-1 rounded text-xs font-bold
                            @if($shipment->status == 'pending') bg-yellow-100 text-yellow-800
                            @elseif($shipment->status == 'in_transit') bg-blue-100 text-blue-800
                            @else bg-green-100 text-green-800 @endif">
                            {{ ucfirst($shipment->status) }}
                        </span>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @if($shipments->isEmpty())
            <div class="text-center py-8 text-gray-500">
                <i class="fas fa-box-open fa-3x mb-3 text-gray-300"></i>
                <p>No hay envíos registrados.</p>
            </div>
        @endif
    </div>
</div>
@endsection
