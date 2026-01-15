<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Navigation extends Model
{
    protected $fillable = [
        'title',
        'url',
        'type',
        'order',
        'is_active'
    ];

    public function scopeNavbar($query)
    {
        return $query->where('type', 'navbar');
    }

    public function scopeFooter($query)
    {
        return $query->where('type', 'footer');
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('order', 'asc');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
