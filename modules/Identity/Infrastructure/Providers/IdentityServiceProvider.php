<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Providers;

use Illuminate\Contracts\Debug\ExceptionHandler;
use Illuminate\Foundation\Exceptions\Handler;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Modules\Identity\Domain\Exceptions\CannotModifyOwnAccount;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Policies\UserPolicy;
use Modules\Shared\Domain\Enums\Permission;
use Symfony\Component\HttpFoundation\Response;

final class IdentityServiceProvider extends ServiceProvider
{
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

        $this->handleExceptions();

        foreach (Permission::cases() as $permission) {
            Gate::define($permission, fn (User $user): bool => $user->role->grants($permission));
        }

        Gate::policy(User::class, UserPolicy::class);
    }

    private function handleExceptions(): void
    {
        $this->callAfterResolving(ExceptionHandler::class, function (ExceptionHandler $handler): void {
            if (! $handler instanceof Handler) {
                return;
            }

            $handler->renderable(function (CannotModifyOwnAccount $e, Request $request): ?JsonResponse {
                if (! $request->is('v1/*')) {
                    return null;
                }

                return new JsonResponse(
                    ['message' => $e->getMessage()],
                    Response::HTTP_CONFLICT,
                );
            });
        });
    }
}
