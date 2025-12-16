<?php

namespace Database\Factories;

use App\Models\ArrangementInstrument;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Arrangement;
use App\Models\Utilisateur;
use App\Models\Partition;

class ArrangementFactory extends Factory
{
    protected $model = Arrangement::class;

    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(2),
            'description' => $this->faker->paragraph(),
            'dateAjout' => $this->faker->dateTimeBetween('-1 years', 'now'),
            'user_id' => auth()->id() ?? Utilisateur::inRandomOrder()->first()->id,
            'partition_id' => Partition::factory(),
        ];
    }
}
