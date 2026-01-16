<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehiculo extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'matricula',
        'capacidad',
        'tipo_id'
    ];

    public function tipo()
    {
        return $this->belongsTo(TipoVehiculo::class, 'tipo_id');
    }
}
