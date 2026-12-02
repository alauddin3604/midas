<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use Modules\Identity\Application\Actions\AuthenticateUser\AuthenticateUserPayload;

final class AuthenticateUserRequest extends ResourceRequest
{
    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function payload(): AuthenticateUserPayload
    {
        return new AuthenticateUserPayload(
            email: (string) $this->input('data.attributes.email'),
            password: (string) $this->input('data.attributes.password'),
        );
    }
}
