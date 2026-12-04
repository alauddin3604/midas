<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http;

use Illuminate\Contracts\Support\Responsable;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Http\Request;
use Modules\Identity\Domain\Exceptions\CannotModifyOwnAccount;
use Modules\Shared\Infrastructure\Http\Utils\JsonApiErrorResponse;

final class IdentityExceptions
{
    public static function register(Exceptions $exceptions): void
    {
        $exceptions->render(function (CannotModifyOwnAccount $e, Request $request): ?Responsable {
            if (! JsonApiErrorResponse::wants($request)) {
                return null;
            }

            return JsonApiErrorResponse::make(
                statusCode: 409,
                title: 'Conflict',
                detail: $e->getMessage(),
            );
        });
    }
}
