<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;
use Modules\Identity\Infrastructure\Http\Controllers\CreateUserController;
use Modules\Identity\Infrastructure\Http\Controllers\DeleteUserController;
use Modules\Identity\Infrastructure\Http\Controllers\ListUsersController;
use Modules\Identity\Infrastructure\Http\Controllers\LogoutController;
use Modules\Identity\Infrastructure\Http\Controllers\RegisterUserController;
use Modules\Identity\Infrastructure\Http\Controllers\SessionController;
use Modules\Identity\Infrastructure\Http\Controllers\UpdatePasswordController;
use Modules\Identity\Infrastructure\Http\Controllers\UpdateUserController;

JsonApiRoute::server('v1')
    ->name('')
    ->withoutMiddleware('auth:sanctum')
    ->resources(function (ResourceRegistrar $server): void {
        $server
            ->resource('sessions', SessionController::class)
            ->only('store');
    });

Route::post('register', RegisterUserController::class)
    ->middleware('throttle:5,1')
    ->withoutMiddleware('auth:sanctum')
    ->name('register');

Route::delete('auth', LogoutController::class)->name('logout');

Route::put('password', UpdatePasswordController::class)
    ->name('password.update');

Route::prefix('users')
    ->name('users.')
    ->group(function (): void {
        Route::get('/', ListUsersController::class)
            ->name('index');

        Route::post('/', CreateUserController::class)
            ->name('store');

        Route::put('{user}', UpdateUserController::class)
            ->name('update');

        Route::delete('{user}', DeleteUserController::class)
            ->name('destroy');
    });
