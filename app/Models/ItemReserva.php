<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

/**
 * CLASE ASOCIACION entre Reserva y Salida.
 *
 * Se modela como Pivot (y no como Model normal) porque en UML no es una entidad
 * independiente: existe solo mientras exista el par (Reserva, Salida). Al heredar
 * de Pivot, Eloquent la puede usar en belongsToMany()->using(), y como ademas
 * tiene llave primaria propia e incremental, tambien funciona como hasMany().
 */
class ItemReserva extends Pivot
{
    use HasFactory;

    protected $table = 'item_reservas';

    public $incrementing = true;

    protected $fillable = ['reserva_id', 'salida_id', 'cantidad_personas', 'precio_unitario'];

    protected function casts(): array
    {
        return [
            'cantidad_personas' => 'integer',
            'precio_unitario' => 'decimal:2',
        ];
    }

    public function reserva(): BelongsTo
    {
        return $this->belongsTo(Reserva::class);
    }

    public function salida(): BelongsTo
    {
        return $this->belongsTo(Salida::class);
    }

    public function subtotal(): float
    {
        return $this->cantidad_personas * (float) $this->precio_unitario;
    }
}
