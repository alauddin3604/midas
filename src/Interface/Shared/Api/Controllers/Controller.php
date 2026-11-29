<?php

declare(strict_types=1);

namespace Interface\Shared\Api\Controllers;

use Illuminate\Auth\AuthManager;
use Illuminate\Contracts\Routing\ResponseFactory;

abstract class Controller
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
