<?php

namespace App\Providers;

use App\Models\Loan;
use App\Models\User;
use App\Policies\LoanPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Loan::class => LoanPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Admin gate
        Gate::define('view-admin', function (User $user) {
            return in_array($user->role, ['admin']);
        });

        // Cashier gate
        Gate::define('view-cashier', function (User $user) {
            return in_array($user->role, ['admin', 'cashier']);
        });

        // HR/Finance gate
        Gate::define('view-hr', function (User $user) {
            return in_array($user->role, ['admin', 'hr', 'finance']);
        });
    }
}
