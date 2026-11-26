<?php

namespace Database\Factories;

use App\Models\Guia;
use App\Models\Salida;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Salida> */
class SalidaFactory extends Factory
{
    protected $model = Salida::class;

    public function definition(): array
    {
        return [
            'tour_id' => Tour::factory(),
            'guia_id' => Guia::factory(),
            'fecha' => now()->addWeek()->toDateString(),
            'cupos_disponibles' => 10,
        ];
    }
}
