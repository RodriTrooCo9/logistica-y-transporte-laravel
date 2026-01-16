<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Viaje;
use App\Models\Vehiculo;
use App\Models\EstadoViaje;

class ViajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $viajes = Viaje::with(['vehiculo', 'estado'])->get();
        return view('viajes.index', compact('viajes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $vehiculos = Vehiculo::all();
        $estados = EstadoViaje::all();
        return view('viajes.create', compact('vehiculos', 'estados'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'origen' => 'required|string|max:100',
            'destino' => 'required|string|max:100',
            'vehiculo_id' => 'required|exists:vehiculos,id',
            'estado_id' => 'required|exists:estados_viaje,id',
        ]);

        Viaje::create($validated);

        return redirect()->route('viajes.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
