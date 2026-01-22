<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'group',
        'description',
    ];

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public static function getGroups(): array
    {
        return [
            'user' => 'User Management',
            'content' => 'Content Management',
            'system' => 'System Settings',
            'report' => 'Reports & Analytics',
            'api' => 'API Access',
        ];
    }

    public function getFormattedGroupAttribute(): string
    {
        return self::getGroups()[$this->group] ?? ucfirst($this->group);
    }
}