<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password as RulesPassword;
use LaravelJsonApi\Laravel\Http\Requests\ResourceRequest;
use Modules\Identity\Application\Actions\UpdateUserPassword\UpdateUserPasswordPayload;
use Modules\Identity\Domain\ValueObjects\Password;

final class UpdateUserPasswordRequest extends ResourceRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'currentPassword' => [
                'required',
                'string',
                'current_password:sanctum',
            ],
            'newPassword' => [
                'required',
                'string',
                'confirmed:newPasswordConfirmation',
                RulesPassword::min(8)
                    ->mixedCase()
                    ->letters(),
            ],
        ];
    }

    public function toPayload(): UpdateUserPasswordPayload
    {
        return new UpdateUserPasswordPayload(
            password: Password::fromString($this->safe()->input('newPassword')),
        );
    }
}
