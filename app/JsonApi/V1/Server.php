<?php

declare(strict_types=1);

namespace App\JsonApi\V1;

use LaravelJsonApi\Core\Server\Server as BaseServer;
use Modules\Identity\Infrastructure\JsonApi\Sessions\SessionSchema;
use Modules\Identity\Infrastructure\JsonApi\Users\UserSchema;

class Server extends BaseServer
{
    /**
     * The base URI namespace for this server.
     */
    protected string $baseUri = '/v1';

    /**
     * Bootstrap the server when it is handling an HTTP request.
     */
    public function serving(): void
    {
        // no-op
    }

    /**
     * Get the server's list of schemas.
     *
     * @return list<class-string>
     */
    protected function allSchemas(): array
    {
        return [
            SessionSchema::class,
            UserSchema::class,
        ];
    }
}
