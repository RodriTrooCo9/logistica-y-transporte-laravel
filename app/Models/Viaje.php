<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
    use HasFactory;

    public $timestamps = false;
    
    // Default current timestamp for 'fecha' handled by DB but good to cast
    protected $casts = [
        'fecha' => 'datetime',
    ];

    protected $fillable = [
        'origen',
        'destino',
        'fecha',
        'vehiculo_id',
        'estado_id'
    ];

    public function vehiculo()
    {
        return $this->belongsTo(Vehiculo::class);
    }

    public function estado()
    {
        return $this->belongsTo(EstadoViaje::class, 'estado_id');
    }
}
