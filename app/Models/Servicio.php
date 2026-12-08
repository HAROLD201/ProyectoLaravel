<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Servicio extends Model
{
    protected $table = 'servicios';

    protected $fillable = [
        'categoria_id',
        'nombre',
        'descripcion',
        'precio',
        'imagen',
        'duracion_estimada',
        'estado',
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function paquetes(): BelongsToMany
    {
        return $this->belongsToMany(
            Paquete::class,
            'paquete_servicio',
            'servicio_id',
            'paquete_id'
        )->withTimestamps();
    }

    public function proyectos(): BelongsToMany
    {
    return $this->belongsToMany(
        Proyecto::class,
        'proyecto_servicio',
        'servicio_id',
        'proyecto_id'
    )->withTimestamps();
    }
}