<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Home extends Model
{
    use HasFactory;

    protected $fillable = [
        'section',
        'key',
        'title',
        'description',
        'image_url',
        'link_text',
        'link_url',
        'is_active',
        'order'
    ];

    /**
     * Scope for filtering by section
     */
    public function scopeBySection(Builder $query, string $section): Builder
    {
        return $query->where('section', $section);
    }

    /**
     * Scope for active items
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordering
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order');
    }
}