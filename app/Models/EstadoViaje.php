<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EstadoViaje extends Model
{
    use HasFactory;

    protected $table = 'estados_viaje';
    public $timestamps = false;

    protected $fillable = ['nombre'];
}
