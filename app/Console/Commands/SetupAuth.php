<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Hash;

class SetupAuth extends Command
{
    protected $signature = 'setup:auth';
    protected $description = 'Setup authentication and create test users';

    public function handle()
    {
        $this->info('Initialisation de l\'authentification...');

        // Vérifier si la table existe
        if (!\Illuminate\Support\Facades\Schema::hasTable('utilisateurs')) {
            $this->error('La table utilisateurs n\'existe pas. Exécutez: php artisan migrate');
            return 1;
        }

        // Supprimer les utilisateurs existants
        Utilisateur::truncate();
        $this->info('✓ Utilisateurs précédents supprimés');

        // Créer les utilisateurs de test
        $users = [
            [
                'email' => 'Jean.Lepetit@domain.fr',
                'username' => 'Jean',
                'role' => 'utilisateur',
                'password' => Hash::make('GrosSecret25'),
            ],
            [
                'email' => 'Gerard.Getta@domain.fr',
                'username' => 'Gerard',
                'role' => 'arrangeur',
                'password' => Hash::make('GrosSecret25'),
            ],
            [
                'email' => 'Robert.Manitou@domain.fr',
                'username' => 'Robert',
                'role' => 'administrateur',
                'password' => Hash::make('GrosSecret25'),
            ],
        ];

        foreach ($users as $userData) {
            Utilisateur::create($userData);
            $this->info("✓ Utilisateur créé: {$userData['email']}");
        }

        $this->info('✓ Authentification initialisée avec succès!');
        return 0;
    }
}

