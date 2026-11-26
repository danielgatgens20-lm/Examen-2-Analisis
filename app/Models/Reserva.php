<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Reserva extends Model
{
    use HasFactory;

    protected $table = 'reservas';

    protected $fillable = ['cliente_id', 'fecha', 'total'];

    protected function casts(): array
    {
        return [
            'fecha' => 'datetime',
            'total' => 'decimal:2',
        ];
    }

    /**
     * Reserva (0..*) -- (1) Cliente. Lado inverso de la asociacion bidireccional.
     */
    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    /**
     * Los items de la reserva (la clase asociacion vista como entidad propia).
     * Es el camino que usa ServicioReservas para crear las lineas.
     */
    public function items(): HasMany
    {
        return $this->hasMany(ItemReserva::class);
    }

    /**
     * Reserva (0..*) --> (1..*) Salida, con la clase asociacion ItemReserva
     * como tabla intermedia: ->using() hace que el pivote se hidrate como
     * ItemReserva y no como un pivote generico.
     */
    public function salidas(): BelongsToMany
    {
        return $this->belongsToMany(Salida::class, 'item_reservas')
            ->using(ItemReserva::class)
            ->withPivot(['id', 'cantidad_personas', 'precio_unitario'])
            ->withTimestamps();
    }

    /**
     * Total calculado a partir de los items (cantidad x precio vigente guardado).
     */
    public function calcularTotal(): string
    {
        return number_format(
            $this->items->sum(fn (ItemReserva $item) => $item->subtotal()),
            2,
            '.',
            ''
        );
    }
}
