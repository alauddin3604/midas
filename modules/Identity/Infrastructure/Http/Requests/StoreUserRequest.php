<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserPayload;
use Modules\Identity\Domain\Enums\Role;

class StoreUserRequest extends ResourceRequest
{
    /**
     * Get the validation rules for the resource.
     *
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', Password::defaults()],
            'role' => ['required', 'string', Rule::enum(Role::class)],
        ];
    }

    public function payload(): RegisterUserPayload
    {
        return new RegisterUserPayload(
            $this->input('data.attributes.name'),
            $this->input('data.attributes.email'),
            $this->input('data.attributes.password'),
            $this->enum('data.attributes.role', Role::class),
        );
    }
}
