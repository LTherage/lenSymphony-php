<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurFactory extends Factory
{
    protected $model = Utilisateur::class;

    public function definition(): array
    {
        return [
            'email' => $this->faker->unique()->safeEmail(),
            'username' => $this->faker->userName(),
            'avatar' => $this->faker->imageUrl(150, 150, 'people', true, 'Faker'),
            'role' => $this->faker->randomElement(['utilisateur', 'arrangeur', 'administrateur']),
            'password' => Hash::make('password123'),
        ];
    }
}
