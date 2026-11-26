<?php

namespace Database\Factories;

use App\Models\Tour;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Tour> */
class TourFactory extends Factory
{
    protected $model = Tour::class;

    public function definition(): array
    {
        return [
            'nombre' => 'Tour '.fake()->word(),
            'precio_por_persona' => fake()->randomFloat(2, 20, 120),
            'duracion_horas' => fake()->numberBetween(2, 8),
        ];
    }
}
