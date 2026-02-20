<?php

namespace App\Providers;

use App\Models\Demande;
use App\Policies\DemandePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        Demande::class => DemandePolicy::class,
    ];

    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Gate::policy(Demande::class, DemandePolicy::class);
    }
}
