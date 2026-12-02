<?php

declare(strict_types=1);

use Modules\Identity\Domain\Models\User;
use Laravel\Sanctum\Sanctum;
use Modules\Identity\Domain\Enums\Role;

it('cannot list users if unauthenticated', function (): void {
    $response = $this->getJson(route('v1.identity.users.index'));
    $response->assertUnauthorized();
    $response->assertJson(['message' => 'Unauthenticated.']);
});

it('cannot list users if unauthorized', function (): void {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->getJson(route('v1.identity.users.index'));
    $response->assertForbidden();
    $response->assertJson(['message' => 'This action is unauthorized.']);
});

it('can list users', function (): void {
    $user = User::factory()->create([
        'role' => Role::Admin,
    ]);

    Sanctum::actingAs($user);

    $response = $this->getJson(route('v1.identity.users.index'));
    $response->assertOk();
    $response->assertJsonCount(1, 'data');
    $response->assertJson([
        'data' => [
            [
                'id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => 'Admin',
            ],
        ],
    ]);
});

it('can list users with pagination', function (): void {
    $user = User::factory()->create([
        'role' => Role::Admin,
    ]);
    
    User::factory()->count(10)->createMany();

    Sanctum::actingAs($user);

    $response = $this->getJson(route('v1.identity.users.index', [
        'per_page' => 3,
        'page' => 2,
    ]));
    $response->assertOk();
    $response->assertJsonCount(3, 'data');
    $response->assertJsonPath('meta.current_page', 2);
    $response->assertJsonPath('meta.per_page', 3);
    $response->assertJsonPath('meta.total', 11);
});
