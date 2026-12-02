<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Controllers;

use Modules\Identity\Domain\Models\User;
use Illuminate\Routing\Attributes\Controllers\Authorize;
use Modules\Identity\Infrastructure\Http\Requests\ListUsersRequest;
use Modules\Identity\Infrastructure\Http\Resources\UserResource;
use Modules\Shared\Infrastructure\Http\Controllers\Controller;
use Symfony\Component\HttpFoundation\Response;

final class ListUsersController extends Controller
{
    #[Authorize('viewAny', User::class)]
    public function __invoke(ListUsersRequest $request): Response
    {
        $users = User::query()
            ->search($request->validated('search'))
            ->orderBy('name')
            ->orderBy('id')
            ->paginate($request->integer('per_page', 15))
            ->withQueryString();

        return UserResource::collection($users)->response();
    }
}
