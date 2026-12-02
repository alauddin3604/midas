<?php

declare(strict_types=1);

namespace Modules\Identity\Application\Actions\DeleteAccessToken;

use Laravel\Sanctum\PersonalAccessToken;

final readonly class DeleteAccessTokenAction
{
    /**
     * Delete the give PAT.
     */
    public function execute(PersonalAccessToken $token): void
    {
        $token->delete();
    }
}
