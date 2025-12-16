<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Like;
use App\Models\Utilisateur;
use App\Models\Arrangement;

class LikeFactory extends Factory
{
    protected $model = Like::class;

    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['like', 'dislike']),
            'user_id' => Utilisateur::inRandomOrder()->first()->id ?? Utilisateur::factory(),
            'arrangement_id' => Arrangement::inRandomOrder()->first()->id ?? Arrangement::factory(),

        ];
    }
}
