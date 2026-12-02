<?php

declare(strict_types=1);

namespace Modules\Identity\Infrastructure\JsonApi\Sessions;

use Illuminate\Http\Request;
use LaravelJsonApi\Core\Resources\JsonApiResource;

/**
 * @property AuthSession $resource
 */
final class SessionResource extends JsonApiResource
{
    public function id(): string
    {
        return $this->resource->sessionId;
    }

    /**
     * @return iterable<string, mixed>
     */
    public function attributes($request): iterable
    {
        return [
            'userId' => $this->resource->userId,
        ];
    }
}
