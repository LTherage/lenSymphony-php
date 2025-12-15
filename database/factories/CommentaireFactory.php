<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Commentaire;
use App\Models\Utilisateur;
use App\Models\Arrangement;

class CommentaireFactory extends Factory
{
    protected $model = Commentaire::class;

    public function definition(): array
    {
        return [
            'titre' => $this->faker->sentence(2),
            'contenu' => $this->faker->paragraph(),
            'note' => $this->faker->numberBetween(1, 5),
            'datePublication' => $this->faker->dateTimeThisYear(),
            'utilisateur_id' => Utilisateur::factory(),
            'arrangement_id' => Arrangement::factory(),
        ];
    }
}
