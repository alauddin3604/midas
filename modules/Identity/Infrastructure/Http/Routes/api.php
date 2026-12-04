<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;
use LaravelJsonApi\Laravel\Facades\JsonApiRoute;
use LaravelJsonApi\Laravel\Routing\ActionRegistrar;
use LaravelJsonApi\Laravel\Routing\ResourceRegistrar;
use Modules\Identity\Infrastructure\Http\Controllers\LogoutController;
use Modules\Identity\Infrastructure\Http\Controllers\RegisterUserController;
use Modules\Identity\Infrastructure\Http\Controllers\SessionController;
use Modules\Identity\Infrastructure\Http\Controllers\UserController;

JsonApiRoute::server('v1')
    ->name('')
    ->withoutMiddleware('auth:sanctum')
    ->resources(function (ResourceRegistrar $server): void {
        $server
            ->resource('sessions', SessionController::class)
            ->only('store');
    });

Route::middleware([
    'throttle:5,1',
])
    ->withoutMiddleware('auth:sanctum')
    ->group(function (): void {
        JsonApiRoute::server('v1')
            ->name('')
            ->resources(function (ResourceRegistrar $server): void {
                $server
                    ->resource('users', RegisterUserController::class)
                    ->actions('-actions', function (ActionRegistrar $actions): void {
                        $actions
                            ->post('register');
                    });
            });
    });

Route::delete('auth', LogoutController::class)->name('logout');

JsonApiRoute::server('v1')
    ->name('')
    ->resources(function (ResourceRegistrar $server): void {
        $server
            ->resource('users', UserController::class)
            ->actions('-actions', function (ActionRegistrar $actions): void {
                $actions->put('password', 'updatePassword')->name('password.update');
            })
            ->only('index', 'store', 'update', 'destroy');
    });
