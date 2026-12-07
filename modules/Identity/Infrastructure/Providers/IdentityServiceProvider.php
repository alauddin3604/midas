<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Providers;

use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Identity\Application\Contracts\WelcomeNotifier;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Adapters\WelcomeAboardNotifier;
use Modules\Identity\Infrastructure\Policies\UserPolicy;
use Modules\Shared\Domain\Enums\Permission;
use Override;

final class IdentityServiceProvider extends ServiceProvider
{
    #[Override]
    public function register(): void
    {
        $this->app->bind(WelcomeNotifier::class, WelcomeAboardNotifier::class);
    }

    /**
     * Expose every Identity permission as a Gate ability, e.g. `Permission::ManageUsers`.
     */
    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        Route::middleware([
            'api',
            'auth:sanctum',
        ])
            ->prefix('v1/identity')
            ->name('v1.identity.')
            ->group(__DIR__.'/../Http/Routes/api.php');

        foreach (Permission::cases() as $permission) {
            Gate::define($permission, fn (User $user): bool => $user->role->grants($permission));
        }

        Gate::policy(User::class, UserPolicy::class);
    }
}
