<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'level',
        'is_system',
    ];

    public function users()
    {
        return $this->hasMany(User::class, 'role', 'slug');
    }

    public function permissions()
    {
        return $this->belongsToMany(Permission::class);
    }

    public function hasPermission($permissionSlug): bool
    {
        return $this->permissions()->where('slug', $permissionSlug)->exists();
    }

    public function hasAnyPermission(array $permissionSlugs): bool
    {
        return $this->permissions()->whereIn('slug', $permissionSlugs)->exists();
    }

    public function assignPermission($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        return $this->permissions()->syncWithoutDetaching($permission);
    }

    public function revokePermission($permission)
    {
        if (is_string($permission)) {
            $permission = Permission::where('slug', $permission)->firstOrFail();
        }

        return $this->permissions()->detach($permission);
    }

    public function syncPermissions(array $permissions)
    {
        $permissionIds = [];
        foreach ($permissions as $permission) {
            if (is_string($permission)) {
                $perm = Permission::where('slug', $permission)->first();
                if ($perm) {
                    $permissionIds[] = $perm->id;
                }
            } elseif ($permission instanceof Permission) {
                $permissionIds[] = $permission->id;
            }
        }

        return $this->permissions()->sync($permissionIds);
    }

    public static function getSystemRoles(): array
    {
        return [
            'super_admin' => [
                'name' => 'Super Admin',
                'description' => 'Full system access and control',
                'level' => 100,
                'is_system' => true,
            ],
            'admin' => [
                'name' => 'Administrator',
                'description' => 'Administrative access with most permissions',
                'level' => 90,
                'is_system' => true,
            ],
            'editor' => [
                'name' => 'Editor',
                'description' => 'Content editing and publishing permissions',
                'level' => 70,
                'is_system' => true,
            ],
            'author' => [
                'name' => 'Author',
                'description' => 'Content creation permissions',
                'level' => 50,
                'is_system' => true,
            ],
            'user' => [
                'name' => 'User',
                'description' => 'Basic user permissions',
                'level' => 10,
                'is_system' => true,
            ],
        ];
    }
}