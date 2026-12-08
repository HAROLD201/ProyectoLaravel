<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cotizacion extends Model
{
    protected $table = 'cotizaciones';

    protected $fillable = [
        'user_id',
        'estado',
        'mensaje',
        'respuesta',
        'atendida_por',
        'atendida_en',
    ];

    protected function casts(): array
    {
        return ['atendida_en' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function atendidaPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'atendida_por');
    }

    public function items(): HasMany
    {
        return $this->hasMany(CotizacionItem::class);
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->items->sum(fn ($item) => $item->cantidad * $item->precio_unitario);
    }
}