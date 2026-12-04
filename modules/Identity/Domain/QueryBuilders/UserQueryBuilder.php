<?php

declare(strict_types=1);

namespace Modules\Identity\Domain\QueryBuilders;

use Illuminate\Database\Eloquent\Builder;
use Modules\Identity\Domain\Models\User;

/**
 * @extends Builder<User>
 */
final class UserQueryBuilder extends Builder
{
    /**
     * Match users whose name or email contains the term.
     */
    public function search(?string $term): static
    {
        return $this->when(
            $term !== null && $term !== '',
            fn (Builder $query): Builder => $query->where(
                fn (Builder $query) => $query
                    ->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%"),
            ),
        );
    }

    /**
     * Filter by name.
     */
    public function name(string $name): static
    {
        return $this->when(
            $name !== '',
            fn (Builder $query): Builder => $query->where(
                'name',
                'like',
                "%{$name}%",
            ),
        );
    }
}
