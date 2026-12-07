<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $fillable = [
        'nombre',
        'tipo_cliente',
        'identidad',
        'email',
        'telefono',
        'direccion',
        'nombre_empresa',
        'estado',
    ];
}
