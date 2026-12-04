<?php

namespace Modules\Identity\Infrastructure\JsonApi\Users;

use LaravelJsonApi\Laravel\Http\Requests\ResourceQuery;
use LaravelJsonApi\Validation\Rule as JsonApiRule;

final class UserCollectionQuery extends ResourceQuery
{
    /**
     * Get the validation rules that apply to the request query parameters.
     *
     * @return array<string, array<int, string|class-string>>
     */
    public function rules(): array
    {
        return [
            'filter' => [
                'nullable',
                'array',
                JsonApiRule::filter(),
            ],
            'filter.id' => [
                'sometimes',
                'string',
            ],
            'filter.name' => ['sometimes', 'nullable', 'string', 'max:100'],
            'filter.search' => ['sometimes', 'nullable', 'string', 'max:100'],
            'sort' => [
                'nullable',
                'string',
                JsonApiRule::sort(),
            ],
            'page' => [
                'nullable',
                'array',
                JsonApiRule::page(),
            ],
            'page.number' => [
                'integer',
                'min:1',
            ],
            'page.size' => [
                'integer',
                'min:1',
            ],
        ];
    }
}
