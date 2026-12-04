<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\Http\Utils;

use Illuminate\Http\Request;
use LaravelJsonApi\Core\Document\Error;
use LaravelJsonApi\Core\Responses\ErrorResponse;

final class JsonApiErrorResponse
{
    public static function wants(Request $request): bool
    {
        return str_contains((string) $request->header('Accept'), 'application/vnd.api+json');
    }

    public static function make(int $statusCode, string $title, ?string $detail = null): ErrorResponse
    {
        return ErrorResponse::make(
            Error::make()->setStatus($statusCode)->setTitle($title)->setDetail($detail),
        );
    }
}
