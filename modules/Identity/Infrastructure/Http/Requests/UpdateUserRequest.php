<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use Modules\Identity\Application\Actions\UpdateUser\UpdateUserPayload;
use Modules\Identity\Domain\Enums\Role;

final class UpdateUserRequest extends ResourceRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'required'],
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($this->route('user'))],
            'role' => ['sometimes', 'nullable', Rule::enum(Role::class)],
        ];
    }

    public function toPayload(): UpdateUserPayload
    {
        return new UpdateUserPayload(
            $this->input('data.attributes.name'),
            $this->input('data.attributes.email'),
            $this->enum('data.attributes.role', Role::class),
        );
    }
}
