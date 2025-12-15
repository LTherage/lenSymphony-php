<?php

/**
 * GESTION DES PERMISSIONS ET RÔLES - SPRINT 2
 *
 * Ce fichier documente la hiérarchie des rôles et les permissions associées.
 *
 * HIÉRARCHIE DES RÔLES (du moins au plus privilégié):
 * ======================================================
 *
 * 1. VISITEUR (Non authentifié)
 *    - Page d'accueil
 *    - Voir un échantillon des partitions (les 3 plus récentes)
 *    - À propos
 *    - Contact
 *    - S'inscrire
 *    - Se connecter
 *
 * 2. UTILISATEUR (role: "utilisateur")
 *    - Tout ce que le visiteur peut faire
 *    - Accéder à son profil (visualiser et modifier)
 *    - Voir la liste complète des partitions
 *    - Voir les détails d'une partition
 *    - Commenter les arrangements (Sprint 3+)
 *    - Liker/Disliker les arrangements (Sprint 3+)
 *    - Se déconnecter
 *
 * 3. ARRANGEUR (role: "arrangeur")
 *    - Tout ce que l'utilisateur peut faire
 *    - Créer des partitions
 *    - Modifier les partitions qu'il a créées
 *    - Supprimer les partitions qu'il a créées (si aucun arrangement)
 *    - Créer des arrangements
 *    - Modifier les arrangements qu'il a créés
 *    - Supprimer les arrangements qu'il a créés (si aucun commentaire)
 *
 * 4. ADMINISTRATEUR (role: "administrateur")
 *    - Tout ce que l'arrangeur peut faire
 *    - Accéder au panneau d'administration
 *    - Gérer tous les utilisateurs (CRUD)
 *    - Modifier/Supprimer TOUTES les partitions
 *    - Modifier/Supprimer TOUS les arrangements
 *    - Supprimer les commentaires (Sprint 3+)
 *
 *
 * MIDDLEWARES DISPONIBLES:
 * ========================
 *
 * Route::middleware('utilisateur')->group(...)
 *     → Vérifier que l'utilisateur est authentifié
 *
 * Route::middleware('arrangeur')->group(...)
 *     → Vérifier que l'utilisateur est arrangeur ou administrateur
 *
 * Route::middleware('administrateur')->group(...)
 *     → Vérifier que l'utilisateur est administrateur
 *
 *
 * POLICIES LARAVEL:
 * =================
 *
 * $this->authorize('create', Partition::class)
 *     → Vérifier si l'utilisateur peut créer une partition
 *
 * $this->authorize('update', $partition)
 *     → Vérifier si l'utilisateur peut modifier cette partition
 *
 * $this->authorize('delete', $partition)
 *     → Vérifier si l'utilisateur peut supprimer cette partition
 *
 *
 * GATES (Vérifications rapides):
 * ==============================
 *
 * Gate::allows('administrateur')    → Est administrateur?
 * Gate::allows('arrangeur')         → Est arrangeur ou admin?
 * Gate::allows('utilisateur')       → Est connecté?
 *
 *
 * UTILISATION DANS LES VUES:
 * ==========================
 *
 * @auth
 *     <!-- Visible uniquement si connecté -->
 * @endauth
 *
 * @guest
 *     <!-- Visible uniquement si non connecté -->
 * @endguest
 *
 * @if(auth()->user()->isAdmin())
 *     <!-- Administrateur -->
 * @elseif(auth()->user()->isArrangeur())
 *     <!-- Arrangeur -->
 * @else
 *     <!-- Utilisateur normal -->
 * @endif
 *
 * @can('create', \App\Models\Partition::class)
 *     <!-- Peut créer une partition -->
 * @endcan
 *
 * @can('update', $partition)
 *     <!-- Peut modifier cette partition -->
 * @endcan
 *
 *
 * UTILISATION DANS LES CONTRÔLEURS:
 * ==================================
 *
 * // Vérifier la permission avant l'action
 * $this->authorize('update', $partition);
 *
 * // Vérifier avec Gate
 * if (Gate::denies('administrateur')) {
 *     abort(403);
 * }
 *
 */

