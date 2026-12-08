<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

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

    public function proyectos(): HasMany
    {
        return $this->hasMany(Proyecto::class);
    }

    public function pagos(): HasManyThrough
    {
        return $this->hasManyThrough(Pago::class, Proyecto::class);
    }
}
