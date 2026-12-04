<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Validation\Rules\Password;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserPayload;

final class RegisterRequest extends ResourceRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::defaults()],
        ];
    }

    /**
     * The role is never read from the request: self-registration always creates a member.
     */
    public function payload(): RegisterUserPayload
    {
        return new RegisterUserPayload(
            name: $this->string('data.attributes.name')->toString(),
            email: $this->string('data.attributes.email')->toString(),
            password: $this->string('data.attributes.password')->toString(),
        );
    }
}
