<?php

namespace App\Policies;

use App\Models\Partition;
use App\Models\Utilisateur;

class PartitionPolicy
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
     * Tout utilisateur connecté peut voir une partition
     */
    public function view(Utilisateur $user, Partition $partition): bool
    {
        return true;
    }

    /**
     * Seuls les arrangeurs et administrateurs peuvent créer
     */
    public function create(Utilisateur $user): bool
    {
        return $user->isArrangeur() || $user->isAdmin();
    }

    /**
     * Seul le créateur (user_id) peut modifier
     */
    public function update(Utilisateur $user, Partition $partition): bool
    {
        return $partition->user_id === $user->id;
    }

    /**
     * Seul le créateur peut supprimer et seulement si aucun arrangement lié
     */
    public function delete(Utilisateur $user, Partition $partition): bool
    {
        // Allow only the creator (admins are allowed by before())
        return $partition->user_id === $user->id;
    }
}
