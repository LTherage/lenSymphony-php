<?php

namespace App\Policies;

use App\Models\Arrangement;
use App\Models\Utilisateur;

class ArrangementPolicy
{
    /**
     * Les administrateurs peuvent toujours faire n'importe quoi
     */
    public function before(Utilisateur $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return null;
    }

    /**
     * Vérifier si l'utilisateur peut voir l'arrangement
     */
    public function view(Utilisateur $user, Arrangement $arrangement): bool
    {
        return true; // Tout utilisateur connecté peut voir
    }

    /**
     * Vérifier si l'utilisateur peut créer un arrangement
     */
    public function create(Utilisateur $user): bool
    {
        return $user->isArrangeur() || $user->isAdmin();
    }

    /**
     * Vérifier si l'utilisateur peut modifier l'arrangement
     */
    public function update(Utilisateur $user, Arrangement $arrangement): bool
    {
        if ($user->isArrangeur()) {
            return $user->id === $arrangement->user_id;
        }
        return $user->isAdmin();
    }

    public function delete(Utilisateur $user, Arrangement $arrangement): bool
    {
        if ($user->id == $arrangement->user_id && $user->isArrangeur() === true) {
            return $arrangement->commentaires()->count() === 0;
        }
        if($user->isAdmin()){
            return $arrangement->commentaires()->count() === 0;
        }
        return false;
    }
}
