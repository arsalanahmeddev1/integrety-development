<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'Admin', 'guard_name' => 'web']);
        $electricianRole = Role::firstOrCreate(['name' => 'Electrician', 'guard_name' => 'web']);
        $userRole = Role::firstOrCreate(['name' => 'User', 'guard_name' => 'web']);

        // Create permissions
        $permissions = [
            // Admin permissions (all permissions)
            'admin-dashboard',
            'manage-users',
            'manage-roles',
            'manage-permissions',
            'manage-jobposts',
            'manage-bids',
            'manage-categories',
            'manage-settings',
            
            // Electrician permissions
            'view-jobs',
            'bid-on-jobs',
            'manage-bids',
            'contact-users',
            'electrician-dashboard',
            
            // User permissions
            'create-jobpost',
            'manage-own-jobposts',
            'view-own-bids',
            'user-dashboard',
            // Submittals
            'submittal-list',
            'submittal-create',
            'submittal-edit',
            'submittal-delete',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Assign permissions to roles
        $adminRole->givePermissionTo(Permission::all());
        
        $electricianRole->givePermissionTo([
            'view-jobs',
            'bid-on-jobs',
            'manage-bids',
            'contact-users',
            'electrician-dashboard',
            'submittal-list',
            'submittal-edit',
        ]);
        
        $userRole->givePermissionTo([
            'create-jobpost',
            'manage-own-jobposts',
            'view-own-bids',
            'user-dashboard',
            'submittal-list',
            'submittal-create',
            'submittal-edit',
        ]);
    }
}
