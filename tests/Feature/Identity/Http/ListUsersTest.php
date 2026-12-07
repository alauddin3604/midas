<?php

declare(strict_types=1);

use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Infrastructure\Database\Factories\UserFactory;

it('cannot list users if unauthenticated', function (): void {
    $this->jsonApi()
        ->expects('users')
        ->get(route('v1.identity.users.index'))
        ->assertError(401, [
            'detail' => 'Unauthenticated.',
            'status' => '401',
            'title' => 'Unauthorized',
        ]);
});

it('cannot list users if unauthorized', function (): void {
    Sanctum::actingAs(UserFactory::new()->create());

    $this
        ->jsonApi()
        ->expects('users')
        ->get(route('v1.identity.users.index'))
        ->assertError(403, [
            'detail' => 'This action is unauthorized.',
        ]);
});

it('can list users without pagination', function (): void {
    $user = UserFactory::new()->create([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($user);

    $this
        ->jsonApi()
        ->expects('users')
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([
            [
                'type' => 'users',
                'id' => $user->id,
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->label(),
                    'emailVerified' => $user->email_verified_at !== null,
                ],
            ],
        ]);
});

it('can list users sorted by name', function (): void {
    $admin = actingAsAdmin();
    $alice = UserFactory::new()->create(['name' => 'Alice']);
    $bob = UserFactory::new()->create(['name' => 'Bob']);

    $this->jsonApi()
        ->expects('users')
        ->query(['sort' => 'name'])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([$alice, $bob, $admin]);
});

it('can list users sorted by name descending', function (): void {
    $admin = actingAsAdmin();
    $alice = UserFactory::new()->create(['name' => 'Alice']);
    $bob = UserFactory::new()->create(['name' => 'Bob']);

    $this->jsonApi()
        ->expects('users')
        ->query(['sort' => '-name'])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([$admin, $bob, $alice]);
});

it('can filter users by name', function (): void {
    actingAsAdmin();
    $alice = UserFactory::new()->create(['name' => 'Alice']);
    UserFactory::new()->create(['name' => 'Bob']);

    $this->jsonApi()
        ->expects('users')
        ->query(['filter' => ['name' => 'Alice']])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([$alice]);
});

it('can search users', function (): void {
    actingAsAdmin();
    $alice = UserFactory::new()->create(['name' => 'Alice Wonder', 'email' => 'alice@example.com']);
    UserFactory::new()->create(['name' => 'Bob Builder', 'email' => 'bob@example.com']);

    $this->jsonApi()
        ->expects('users')
        ->query(['filter' => ['search' => 'wonder'], 'sort' => 'name'])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([$alice]);
});

it('returns an empty list when nothing matches', function (): void {
    actingAsAdmin();

    $this->jsonApi()
        ->expects('users')
        ->query(['filter' => ['search' => 'no-such-user']])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedNone();
});

it('can filter users by ids', function (): void {
    actingAsAdmin();
    $alice = UserFactory::new()->create(['name' => 'Alice']);
    $bob = UserFactory::new()->create(['name' => 'Bob']);
    UserFactory::new()->create(['name' => 'Carol']);

    $this->jsonApi()
        ->expects('users')
        ->query(['filter' => ['id' => $alice->id.','.$bob->id], 'sort' => 'name'])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany([$alice, $bob]);
});

it('never exposes the password', function (): void {
    actingAsAdmin();

    $this->jsonApi()
        ->expects('users')
        ->get(route('v1.identity.users.index'))
        ->assertSuccessful()
        ->assertJsonMissingPath('data.0.attributes.password');
});

it('can list users with pagination', function (): void {
    $user = UserFactory::new()->create([
        'role' => Role::Admin,
    ]);

    $users = UserFactory::new()->count(10)->createMany();

    Sanctum::actingAs($user);

    $this
        ->jsonApi()
        ->expects('users')
        ->query([
            'page' => [
                'number' => 2,
                'size' => 3,
            ],
        ])
        ->get(route('v1.identity.users.index'))
        ->assertFetchedMany($users->slice(2, 3)->values()->all())
        ->assertMeta([
            'page' => [
                'currentPage' => 2,
                'from' => 4,
                'perPage' => 3,
                'total' => 11,
            ],
        ]);
});

it('rejects invalid query parameters', function (string $param, array $query): void {
    actingAsAdmin();

    $this->jsonApi()
        ->expects('users')
        ->query($query)
        ->get(route('v1.identity.users.index'))
        ->assertErrorStatus([
            'source' => ['parameter' => $param],
            'status' => '400',
            'title' => 'Invalid Query Parameter',
        ]);
})->with([
    'unknown sort field' => ['sort', ['sort' => 'password']],
    'unknown filter' => ['filter', ['filter' => ['nope' => 'x']]],
    'name filter too long' => ['filter.name', ['filter' => ['name' => str_repeat('a', 101)]]],
    'search filter too long' => ['filter.search', ['filter' => ['search' => str_repeat('a', 101)]]],
    'page size zero' => ['page.size', ['page' => ['number' => 1, 'size' => 0]]],
    'page number zero' => ['page.number', ['page' => ['number' => 0, 'size' => 3]]],
    'unknown page key' => ['page', ['page' => ['offset' => 3]]],
]);
