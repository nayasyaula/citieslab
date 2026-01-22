<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // User Management
            ['name' => 'View Users', 'slug' => 'view_users', 'group' => 'user'],
            ['name' => 'Create Users', 'slug' => 'create_users', 'group' => 'user'],
            ['name' => 'Edit Users', 'slug' => 'edit_users', 'group' => 'user'],
            ['name' => 'Delete Users', 'slug' => 'delete_users', 'group' => 'user'],
            ['name' => 'Manage User Roles', 'slug' => 'manage_user_roles', 'group' => 'user'],
            
            // Role Management
            ['name' => 'View Roles', 'slug' => 'view_roles', 'group' => 'user'],
            ['name' => 'Create Roles', 'slug' => 'create_roles', 'group' => 'user'],
            ['name' => 'Edit Roles', 'slug' => 'edit_roles', 'group' => 'user'],
            ['name' => 'Delete Roles', 'slug' => 'delete_roles', 'group' => 'user'],
            ['name' => 'Manage Role Permissions', 'slug' => 'manage_role_permissions', 'group' => 'user'],
            
            // Content Management
            ['name' => 'View Content', 'slug' => 'view_content', 'group' => 'content'],
            ['name' => 'Create Content', 'slug' => 'create_content', 'group' => 'content'],
            ['name' => 'Edit Content', 'slug' => 'edit_content', 'group' => 'content'],
            ['name' => 'Delete Content', 'slug' => 'delete_content', 'group' => 'content'],
            ['name' => 'Publish Content', 'slug' => 'publish_content', 'group' => 'content'],
            ['name' => 'Approve Content', 'slug' => 'approve_content', 'group' => 'content'],
            
            // System Settings
            ['name' => 'View Settings', 'slug' => 'view_settings', 'group' => 'system'],
            ['name' => 'Edit Settings', 'slug' => 'edit_settings', 'group' => 'system'],
            ['name' => 'Manage System', 'slug' => 'manage_system', 'group' => 'system'],
            ['name' => 'View Logs', 'slug' => 'view_logs', 'group' => 'system'],
            ['name' => 'Clear Cache', 'slug' => 'clear_cache', 'group' => 'system'],
            
            // Reports & Analytics
            ['name' => 'View Reports', 'slug' => 'view_reports', 'group' => 'report'],
            ['name' => 'Generate Reports', 'slug' => 'generate_reports', 'group' => 'report'],
            ['name' => 'Export Data', 'slug' => 'export_data', 'group' => 'report'],
            
            // API Access
            ['name' => 'Access API', 'slug' => 'access_api', 'group' => 'api'],
            ['name' => 'Manage API Keys', 'slug' => 'manage_api_keys', 'group' => 'api'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Create roles with permissions
        $systemRoles = Role::getSystemRoles();
        
        foreach ($systemRoles as $slug => $data) {
            Role::create([
                'name' => $data['name'],
                'slug' => $slug,
                'description' => $data['description'],
                'level' => $data['level'],
                'is_system' => $data['is_system'],
            ]);
        }

        // Assign permissions to roles
        $superAdmin = Role::where('slug', 'super_admin')->first();
        $superAdmin->permissions()->sync(Permission::all()->pluck('id')->toArray());

        $admin = Role::where('slug', 'admin')->first();
        $adminPermissions = Permission::whereIn('slug', [
            'view_users', 'create_users', 'edit_users', 'delete_users',
            'view_content', 'create_content', 'edit_content', 'delete_content', 'publish_content',
            'view_settings', 'view_reports', 'generate_reports', 'export_data',
        ])->pluck('id')->toArray();
        $admin->permissions()->sync($adminPermissions);

        $editor = Role::where('slug', 'editor')->first();
        $editorPermissions = Permission::whereIn('slug', [
            'view_content', 'create_content', 'edit_content', 'delete_content', 'publish_content',
            'approve_content',
        ])->pluck('id')->toArray();
        $editor->permissions()->sync($editorPermissions);

        $author = Role::where('slug', 'author')->first();
        $authorPermissions = Permission::whereIn('slug', [
            'view_content', 'create_content', 'edit_content',
        ])->pluck('id')->toArray();
        $author->permissions()->sync($authorPermissions);

        $user = Role::where('slug', 'user')->first();
        $userPermissions = Permission::whereIn('slug', [
            'view_content',
        ])->pluck('id')->toArray();
        $user->permissions()->sync($userPermissions);
    }
}