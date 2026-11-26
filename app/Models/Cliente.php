<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = ['nombre', 'correo'];

    /**
     * Cliente (1) -- (0..*) Reserva. Asociacion bidireccional:
     * este es el lado Cliente -> Reserva.
     */
    public function reservas(): HasMany
    {
        return $this->hasMany(Reserva::class);
    }
}
