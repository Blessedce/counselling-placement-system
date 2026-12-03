<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Role;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'name' => 'Administrator',
                'description' => 'Manages the entire system.',
            ],
            [
                'name' => 'Counsellor',
                'description' => 'Provides counselling services to students.',
            ],
            [
                'name' => 'Student',
                'description' => 'Accesses counselling and placement services.',
            ],
            [
                'name' => 'Company',
                'description' => 'Manages company activities and placement opportunities.',
            ],
        ];

        foreach ($roles as $role) {
            Role::updateOrCreate(
                ['name' => $role['name']],
                ['description' => $role['description']]
            );
        }
    }
}
