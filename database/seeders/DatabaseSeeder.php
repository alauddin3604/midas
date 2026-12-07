<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Identity\Domain\Enums\Role;
use Modules\Identity\Infrastructure\Database\Factories\UserFactory;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        UserFactory::new()->create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'role' => Role::Admin,
        ]);
    }
}
