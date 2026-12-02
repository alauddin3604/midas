<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\JsonApi\Sessions;

use LaravelJsonApi\Core\Schema\Schema;
use LaravelJsonApi\Eloquent\Fields\ID;
use LaravelJsonApi\Eloquent\Fields\Str;

class SessionSchema extends Schema
{
    public static string $model = AuthSession::class;

    public static function type(): string
    {
        return 'sessions';
    }

    /**
     * @return array<int, mixed>
     */
    public function fields(): array
    {
        return [
            ID::make(),
            Str::make('userId')->readOnly(),
            Str::make('email')->hidden(),
            Str::make('password')->hidden(),
        ];
    }

    /**
     * Determine if the resource is authorizable.
     *
     * @return bool
     */
    public function authorizable(): bool
    {
        return false;
    }
}
