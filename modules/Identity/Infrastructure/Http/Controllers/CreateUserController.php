<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Modules\Identity\Domain\Models\User;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Modules\Identity\Infrastructure\Http\Requests\CreateUserRequest;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserAction;
use Modules\Identity\Infrastructure\Http\Resources\UserResource;
use Symfony\Component\HttpFoundation\Response;

final class CreateUserController extends Controller
{
    #[Authorize('create', User::class)]
    public function __invoke(CreateUserRequest $request, RegisterUserAction $action): Response
    {
        return UserResource::make($action->execute($request->payload()))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
