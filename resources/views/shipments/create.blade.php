@extends('layouts.app')

@section('title', 'Nuevo Envío')

@section('content')
<div class="max-w-2xl mx-auto bg-white rounded-lg shadow-md p-6">
    <h2 class="text-xl font-bold text-gray-800 mb-6 border-b pb-2">Registrar Nuevo Envío</h2>

    <form action="{{ route('shipments.store') }}" method="POST">
        @csrf
        
        <div class="mb-5">
            <label class="block text-gray-700 text-sm font-bold mb-2">Tracking Number</label>
            <div class="relative">
                <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500"><i class="fas fa-barcode"></i></span>
                <input type="text" name="tracking_number" required class="w-full pl-10 px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="TRK-000XXX">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Remitente</label>
                <input type="text" name="sender_name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Destinatario</label>
                <input type="text" name="receiver_name" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-6">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Origen</label>
                <input type="text" name="origin" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Destino</label>
                <input type="text" name="destination" required class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex justify-end pt-4 border-t">
            <a href="{{ route('shipments.index') }}" class="text-gray-500 hover:text-gray-700 font-bold py-2 px-4 mr-2">
                Cancelar
            </a>
            <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 px-6 rounded shadow transition duration-200">
                <i class="fas fa-save mr-2"></i> Guardar
            </button>
        </div>
    </form>
</div>
@endsection
