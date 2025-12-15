<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Instrument;

class InstrumentFactory extends Factory
{
    protected $model = Instrument::class;

    public function definition(): array
    {
        return [
            'nom' => $this->faker->randomElement(['Piano', 'Violon', 'Guitare', 'Batterie', 'Flûte']),
        ];
    }
}
