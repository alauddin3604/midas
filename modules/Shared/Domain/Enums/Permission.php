<?php

declare(strict_types=1);

namespace Modules\Shared\Domain\Enums;

enum Permission: string
{
    case ManageUsers = 'users.manage';
}
