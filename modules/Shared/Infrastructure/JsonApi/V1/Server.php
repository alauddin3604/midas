<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\JsonApi\V1;

use LaravelJsonApi\Core\Server\Server as BaseServer;
use Modules\Identity\Infrastructure\JsonApi\Sessions\SessionSchema;
use Modules\Identity\Infrastructure\JsonApi\Users\UserSchema;

final class Server extends BaseServer
{
    /**
     * The base URI namespace for this server.
     */
    protected string $baseUri = '/v1';

    /**
     * Get the server's list of schemas.
     */
    protected function allSchemas(): array
    {
        return [
            SessionSchema::class,
            UserSchema::class,
        ];
    }
}
