<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $permissions = [
            ['name' => 'View Dashboard', 'slug' => 'view-dashboard', 'description' => 'Can view the dashboard'],
            ['name' => 'Manage Users', 'slug' => 'manage-users', 'description' => 'Can manage users'],
            ['name' => 'Manage Roles', 'slug' => 'manage-roles', 'description' => 'Can manage roles'],
            ['name' => 'Manage Permissions', 'slug' => 'manage-permissions', 'description' => 'Can manage permissions'],
            ['name' => 'Create Posts', 'slug' => 'create-posts', 'description' => 'Can create posts'],
            ['name' => 'Edit Posts', 'slug' => 'edit-posts', 'description' => 'Can edit posts'],
            ['name' => 'Delete Posts', 'slug' => 'delete-posts', 'description' => 'Can delete posts'],
            ['name' => 'Publish Posts', 'slug' => 'publish-posts', 'description' => 'Can publish posts'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Assign permissions to roles
        $adminRole = Role::where('slug', 'admin')->first();
        $editorRole = Role::where('slug', 'editor')->first();
        $userRole = Role::where('slug', 'user')->first();

        $adminRole->permissions()->attach(Permission::all());
        $editorRole->permissions()->attach(Permission::whereIn('slug', [
            'view-dashboard', 'create-posts', 'edit-posts', 'delete-posts'
        ])->get());
        $userRole->permissions()->attach(Permission::where('slug', 'view-dashboard')->first());
    }
}
