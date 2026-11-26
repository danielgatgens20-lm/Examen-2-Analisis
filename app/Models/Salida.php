<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Salida extends Model
{
    use HasFactory;

    protected $table = 'salidas';

    protected $fillable = ['tour_id', 'guia_id', 'fecha', 'cupos_disponibles'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'cupos_disponibles' => 'integer',
        ];
    }

    /**
     * Lado "parte" de la composicion Tour (1) <>-- (0..*) Salida.
     * Multiplicidad 1: toda salida pertenece siempre a un tour.
     */
    public function tour(): BelongsTo
    {
        return $this->belongsTo(Tour::class);
    }

    /**
     * Salida (0..*) --> Guia (0..1). Unidireccional hacia Guia y opcional.
     */
    public function guia(): BelongsTo
    {
        return $this->belongsTo(Guia::class);
    }

    /*
     * Reserva --> Salida tambien es unidireccional: Salida NO expone reservas().
     */
}
