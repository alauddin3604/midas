<?php

declare(strict_types=1);

namespace Modules\Identity\Domain\Enums;

use Modules\Shared\Domain\Enums\Permission;

use function in_array;

enum Role: string
{
    case Admin = 'admin';
    case Member = 'member';

    /**
     * @return list<Permission>
     */
    public function permissions(): array
    {
        return match ($this) {
            self::Admin => Permission::cases(),
            self::Member => [],
        };
    }

    public function grants(Permission $permission): bool
    {
        return in_array($permission, $this->permissions(), true);
    }

    public function label(): string
    {
        return ucfirst($this->value);
    }
}
