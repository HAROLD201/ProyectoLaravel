<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Paquete extends Model
{
    protected $table = 'paquetes';

    protected $fillable = [
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'estado',
    ];

    public function servicios(): BelongsToMany
    {
        return $this->belongsToMany(
            Servicio::class,
            'paquete_servicio',
            'paquete_id',
            'servicio_id'
        )->withTimestamps();
    }

    public function proyectos()
    {
    return $this->hasMany(Proyecto::class);
    }

}