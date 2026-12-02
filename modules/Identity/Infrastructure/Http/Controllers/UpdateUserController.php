<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Modules\Identity\Application\Actions\UpdateUser\UpdateUserAction;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Http\Requests\UpdateUserRequest;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class UpdateUserController extends Controller
{
    #[Authorize('update', 'user')]
    public function __invoke(
        #[CurrentUser]
        User $actor,
        UpdateUserRequest $request,
        UpdateUserAction $action,
        User $user,
    ): Response {
        $action->execute($actor, $user, $request->toPayload());

        return $this->response->noContent();
    }
}
