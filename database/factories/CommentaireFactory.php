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
            'contenu' => $this->faker->paragraph(),
            'dateAjout' => $this->faker->dateTimeThisYear(),
            'user_id' => Utilisateur::factory(),
            'arrangement_id' => Arrangement::factory(),
        ];
    }
}
