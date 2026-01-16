<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\TipoVehiculo;
use App\Models\EstadoViaje;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users
        User::create(['name' => 'rodrigo', 'email' => 'rodrigo@gmail.com', 'password' => bcrypt('password')]);
        User::create(['name' => 'rodrigo2', 'email' => 'rodrigo2@gmail.com', 'password' => bcrypt('password')]);

        // Vehicle Types
        TipoVehiculo::create(['nombre' => 'Camión']);
        TipoVehiculo::create(['nombre' => 'Furgoneta']);
        TipoVehiculo::create(['nombre' => 'Moto']);

        // Trip Statuses
        EstadoViaje::create(['nombre' => 'Pendiente']);
        EstadoViaje::create(['nombre' => 'En Ruta']);
        EstadoViaje::create(['nombre' => 'Finalizado']);

        // Vehicles (assuming IDs 1, 2, 3 from above)
        \App\Models\Vehiculo::create(['matricula' => 'ABC-123', 'capacidad' => 100, 'tipo_id' => 1]);
        \App\Models\Vehiculo::create(['matricula' => 'XYZ-987', 'capacidad' => 50, 'tipo_id' => 2]);
    }
}
