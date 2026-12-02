<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password as RulesPassword;
use Modules\Identity\Application\Actions\UpdateUserPassword\UpdateUserPasswordPayload;
use Modules\Identity\Domain\ValueObjects\Password;

final class UpdateUserPasswordRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'current_password' => [
                'required',
                'string',
                'current_password:sanctum',
            ],
            'new_password' => [
                'required',
                'string',
                'confirmed',
                RulesPassword::min(8)
                    ->mixedCase()
                    ->letters(),
            ],
        ];
    }

    public function toPayload(): UpdateUserPasswordPayload
    {
        return new UpdateUserPasswordPayload(
            password: Password::fromString($this->safe()->input('new_password')),
        );
    }
}
