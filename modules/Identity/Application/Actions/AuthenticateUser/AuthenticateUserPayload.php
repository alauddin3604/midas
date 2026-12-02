<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\AuthenticateUser;

final readonly class AuthenticateUserPayload
{
    public function __construct(
        public string $email,
        public string $password,
    ) {}
}
