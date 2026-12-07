<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Equipo extends Model
{
    protected $table = 'equipos';

    protected $fillable = [
        'nombre',
        'categoria',
        'descripcion',
        'cantidad_total',
        'cantidad_disponible',
        'precio_alquiler',
        'estado',
    ];
}
