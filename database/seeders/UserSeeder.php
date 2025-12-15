<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'Jean.Lepetit@domain.fr'],
            ['name' => 'Jean Lepetit', 'password' => Hash::make('GrosSecret25'), 'role' => 'utilisateur']
        );

        User::updateOrCreate(
            ['email' => 'Gerard.Getta@domain.fr'],
            ['name' => 'Gerard Getta', 'password' => Hash::make('GrosSecret25'), 'role' => 'arrangeur']
        );

        User::updateOrCreate(
            ['email' => 'Robert.Manitou@domain.fr'],
            ['name' => 'Robert Manitou', 'password' => Hash::make('GrosSecret25'), 'role' => 'administrateur']
        );

        // utilisateur de test existant
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}
