<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use LaravelJsonApi\Core\Responses\DataResponse;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserAction;
use Modules\Identity\Infrastructure\Http\Requests\RegisterRequest;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class RegisterUserController extends Controller
{
    public function register(RegisterRequest $request, RegisterUserAction $action): Response
    {
        $user = $action->execute($request->payload());

        return DataResponse::make($user)->didCreate()->toResponse($request);
    }
}
