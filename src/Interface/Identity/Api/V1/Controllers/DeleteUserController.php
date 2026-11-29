<?php

declare(strict_types=1);

namespace Interface\Identity\Api\V1\Controllers;

use Application\Identity\Actions\DeleteUserAction;
use Domain\Identity\Models\User;
use Illuminate\Container\Attributes\CurrentUser;
use Interface\Shared\Api\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class DeleteUserController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(#[CurrentUser] User $actor, DeleteUserAction $action, User $user): Response
    {
        $action->execute($actor, $user);

        return $this->response->noContent();
    }
}
