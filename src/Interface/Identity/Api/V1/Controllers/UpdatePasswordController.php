<?php

declare(strict_types=1);

namespace Interface\Identity\Api\V1\Controllers;

use Application\Identity\Actions\UpdateUserPasswordAction;
use Domain\Identity\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Interface\Identity\Api\V1\Requests\UpdateUserPasswordRequest;
use Interface\Shared\Api\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class UpdatePasswordController extends Controller
{
    public function __invoke(
        #[CurrentUser]
        User $user,
        UpdateUserPasswordRequest $request,
        UpdateUserPasswordAction $action,
    ): Response {
        $action->execute($user, $request->toPayload());

        return $this->response->noContent();
    }
}
