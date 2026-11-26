<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tour extends Model
{
    use HasFactory;

    protected $table = 'tours';

    protected $fillable = ['nombre', 'precio_por_persona', 'duracion_horas'];

    protected function casts(): array
    {
        return [
            'precio_por_persona' => 'decimal:2',
            'duracion_horas' => 'integer',
        ];
    }

    /**
     * Tour (1) <>-- (0..*) Salida: COMPOSICION, bidireccional.
     * El todo (Tour) conoce sus partes (Salidas) y es duenno de su ciclo de vida:
     * al borrar el tour se borran sus salidas (cascada en la migracion).
     */
    public function salidas(): HasMany
    {
        return $this->hasMany(Salida::class);
    }
}
