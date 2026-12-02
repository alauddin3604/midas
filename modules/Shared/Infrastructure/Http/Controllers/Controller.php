<?php

declare(strict_types=1);

namespace Modules\Shared\Infrastructure\Http\Controllers;

use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Routing\ResponseFactory;
use Illuminate\Routing\Controller as RoutingController;

abstract class Controller extends RoutingController
{
    /**
     * @param  AuthManager  $auth  The authentication manager, used to access auth guards.
     * @param  ResponseFactory  $response  The factory used to build HTTP responses.
     */
    public function __construct(
        protected readonly AuthManager $auth,
        protected readonly ResponseFactory $response,
    ) {}
}
