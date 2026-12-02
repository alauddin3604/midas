<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\UpdateUser;

use Modules\Identity\Domain\Enums\Role;

final readonly class UpdateUserPayload
{
    public function __construct(
        public string $name,
        public string $email,
        public Role $role,
    ) {}
}
