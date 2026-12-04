<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Illuminate\Container\Attributes\CurrentUser;
use LaravelJsonApi\Core\Responses\DataResponse;
use LaravelJsonApi\Laravel\Http\Controllers\Actions\FetchMany;
use Modules\Identity\Application\Actions\DeleteUser\DeleteUserAction;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserAction;
use Modules\Identity\Application\Actions\UpdateUser\UpdateUserAction;
use Modules\Identity\Application\Actions\UpdateUserPassword\UpdateUserPasswordAction;
use Modules\Identity\Domain\Models\User;
use Modules\Identity\Infrastructure\Http\Requests\StoreUserRequest;
use Modules\Identity\Infrastructure\Http\Requests\UpdateUserPasswordRequest;
use Modules\Identity\Infrastructure\Http\Requests\UpdateUserRequest;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class UserController extends Controller
{
    use FetchMany;

    public function store(StoreUserRequest $request, RegisterUserAction $action): Response
    {
        $user = $action->execute($request->payload());

        return new DataResponse($user)->didCreate()->toResponse($request);
    }

    public function update(
        #[CurrentUser]
        User $actor,
        UpdateUserRequest $request,
        UpdateUserAction $action,
        User $user,
    ): Response {
        $action->execute($actor, $user, $request->toPayload());

        return $this->response->noContent();
    }

    public function updatePassword(
        #[CurrentUser]
        User $user,
        UpdateUserPasswordRequest $request,
        UpdateUserPasswordAction $action,
    ): Response {
        $action->execute($user, $request->toPayload());

        return $this->response->noContent();
    }

    public function destroy(#[CurrentUser] User $actor, DeleteUserAction $action, User $user): Response
    {
        $action->execute($actor, $user);

        return $this->response->noContent();
    }
}
