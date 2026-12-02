<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Modules\Identity\Application\Actions\DeleteUser\DeleteUserAction;
use Modules\Identity\Domain\Models\User;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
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
