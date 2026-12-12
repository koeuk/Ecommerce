<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $this->seedUser(
            [
                'name' => 'Koeuk Kos',
                'email' => 'koeukkos@gmail.com',
                'phone' => '+855 12 345 678',
                'password' => '12345678',
            ],
            Role::SuperAdmin,
        );

        $this->seedUser(
            [
                'name' => 'Store Manager',
                'email' => 'manager@example.com',
                'password' => 'password',
            ],
            Role::Manager,
        );

        $this->seedUser(
            [
                'name' => 'Test Customer',
                'email' => 'customer@example.com',
                'password' => 'password',
            ],
            Role::Customer,
        );
    }

    private function seedUser(array $attributes, Role $role): void
    {
        $user = User::firstOrCreate(
            ['email' => $attributes['email']],
            $attributes,
        );

        $user->syncRoles([$role->value]);
    }
}
