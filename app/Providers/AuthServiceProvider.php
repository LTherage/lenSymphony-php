<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use App\Models\Partition;
use App\Models\Arrangement;
use App\Policies\PartitionPolicy;
use App\Policies\ArrangementPolicy;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Partition::class => PartitionPolicy::class,
        Arrangement::class => ArrangementPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Gates pour les vérifications rapides de rôles
        Gate::define('administrateur', function ($user) {
            return $user->isAdmin();
        });

        Gate::define('arrangeur', function ($user) {
            return $user->isArrangeur() || $user->isAdmin();
        });

        Gate::define('utilisateur', function ($user) {
            return $user !== null;
        });
    }
}
