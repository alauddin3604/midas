<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\JsonApi\Users;

use LaravelJsonApi\Core\Resources\JsonApiResource;
use Modules\Identity\Domain\Models\User;
use Override;

/**
 * @mixin User
 */
final class UserResource extends JsonApiResource
{
    /**
     * @return array<string, mixed>
     */
    #[Override]
    public function attributes($request): iterable
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'role' => $this->role->label(),
            'emailVerified' => $this->email_verified_at !== null,
        ];
    }
}
