<?php

namespace Database\Seeders;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'Admin', 'slug' => 'admin', 'description' => 'Administrator with full access'],
            ['name' => 'Editor', 'slug' => 'editor', 'description' => 'Editor with content management access'],
            ['name' => 'User', 'slug' => 'user', 'description' => 'Regular user with basic access'],
        ];

        foreach ($roles as $role) {
            Role::create($role);
        }
    }
}
