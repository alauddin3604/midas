<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\JsonApi\Sessions;

final readonly class AuthSession
{
    public function __construct(
        public string $sessionId,
        public string $userId,
    ) {}
}
