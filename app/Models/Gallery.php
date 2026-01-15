<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image_url',
        'type',
        'order',
        'is_active'
    ];

    /**
     * Scope untuk hero section
     */
    public function scopeHero(Builder $query): Builder
    {
        return $query->where('type', 'hero');
    }

    /**
     * Scope untuk gallery items
     */
    public function scopeItems(Builder $query): Builder
    {
        return $query->where('type', 'item');
    }

    /**
     * Scope untuk item aktif saja
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope untuk urutan
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order', 'asc');
    }
}