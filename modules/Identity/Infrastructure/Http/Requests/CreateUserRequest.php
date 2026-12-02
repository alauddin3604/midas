<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Modules\Identity\Application\Actions\RegisterUser\RegisterUserPayload;
use Modules\Identity\Domain\Enums\Role;

final class CreateUserRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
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
            $this->input('name'),
            $this->input('email'),
            $this->input('password'),
            $this->enum('role', Role::class),
        );
    }
}
