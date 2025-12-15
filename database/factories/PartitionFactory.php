<?php

namespace Database\Factories;

use App\Models\Partition;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Factories\Factory;

class PartitionFactory extends Factory
{
    protected $model = Partition::class;

    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(3),
            'compositeur' => $this->faker->name(),
            'genre' => $this->faker->randomElement(['Classique', 'Jazz', 'Pop', 'Rock', 'Electronique']),
            'description' => $this->faker->paragraph(),
            'dateAjout' => $this->faker->dateTimeThisYear(),
            'utilisateur_id' => Utilisateur::inRandomOrder()->first()->id ?? Utilisateur::factory(),
        ];
    }
}
