<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class UtilisateurSeeder extends Seeder
{
    public function run(): void
    {
        // Utilisateur standard (selon le sujet)
        Utilisateur::create([
            'email' => 'Jean.Lepetit@domain.fr',
            'username' => 'Jean',
            'role' => 'utilisateur',
            'avatar' => null,
            'password' => Hash::make('GrosSecret25'),
        ]);

        // Arrangeur (selon le sujet)
        Utilisateur::create([
            'email' => 'Gerard.Getta@domain.fr',
            'username' => 'Gerard',
            'role' => 'arrangeur',
            'avatar' => null,
            'password' => Hash::make('GrosSecret25'),
        ]);

        // Administrateur (selon le sujet)
        Utilisateur::create([
            'email' => 'Robert.Manitou@domain.fr',
            'username' => 'Robert',
            'role' => 'administrateur',
            'avatar' => null,
            'password' => Hash::make('GrosSecret25'),
        ]);

        // Utilisateurs supplémentaires pour tester
        Utilisateur::create([
            'email' => 'alice.doe@example.com',
            'username' => 'AliceDoe',
            'role' => 'utilisateur',
            'avatar' => null,
            'password' => Hash::make('Password123'),
        ]);

        Utilisateur::create([
            'email' => 'bob.smith@example.com',
            'username' => 'BobSmith',
            'role' => 'arrangeur',
            'avatar' => null,
            'password' => Hash::make('Password123'),
        ]);
    }
}
