<?php

declare(strict_types=1);

use Modules\Identity\Domain\Enums\Role;
use Modules\Shared\Domain\Enums\Permission;

it('grants every permission to an admin', function () {
    foreach (Permission::cases() as $permission) {
        expect(Role::Admin->grants($permission))->toBeTrue();
    }
});

it('grants every permission to at least one role', function () {
    foreach (Permission::cases() as $permission) {
        expect(array_filter(Role::cases(), fn (Role $role) => $role->grants($permission)))->not->toBeEmpty();
    }
});
