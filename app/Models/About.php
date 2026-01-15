<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $table = 'abouts';
    
    protected $fillable = [
        'section',
        'title',
        'content',
        'icon',
        'image_url',
        'order',
        'is_active'
    ];
    
    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];
    
    // Scope for active items
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
    
    // Scope by section
    public function scopeBySection($query, $section)
    {
        return $query->where('section', $section);
    }
}