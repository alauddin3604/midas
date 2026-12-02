<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserAction;
use Modules\Identity\Infrastructure\Http\Requests\RegisterRequest;
use Modules\Identity\Infrastructure\Http\Resources\UserResource;
use Symfony\Component\HttpFoundation\Response;

final class RegisterUserController extends Controller
{
    public function __invoke(RegisterRequest $request, RegisterUserAction $action): Response
    {
        $user = $action->execute($request->payload());

        return UserResource::make($user)->response();
    }
}
