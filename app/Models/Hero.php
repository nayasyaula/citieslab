<?php
// app/Models/Hero.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Hero extends Model
{
    use HasFactory;

    protected $fillable = [
        'page',
        'title',
        'subtitle',
        'image_url',
    ];

    /**
     * Get the full URL for the image
     */
    public function getImageUrlAttribute($value): ?string
    {
        if (!$value) {
            return null;
        }

        // If value is already a full URL, return it
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Ensure we have the correct path format
        $path = $this->attributes['image_url'] ?? '';
        
        if (empty($path)) {
            return null;
        }
        
        // Remove any leading slashes or 'public/' prefixes
        $path = ltrim($path, '/');
        $path = str_replace('public/', '', $path);
        
        // Use asset() for public storage
        return asset('storage/' . $path);
    }

    /**
     * Get image path (safe method)
     */
    public function getImagePath(): ?string
    {
        $path = $this->attributes['image_url'] ?? null;
        
        if (!$path) {
            return null;
        }
        
        $path = ltrim($path, '/');
        $path = str_replace('public/', '', $path);
        
        return $path;
    }

    /**
     * Check if hero has image
     */
    public function hasImage(): bool
    {
        $path = $this->getImagePath();
        
        if (!$path) {
            return false;
        }
        
        // Check in public storage
        $fullPath = public_path('storage/' . $path);
        
        return file_exists($fullPath);
    }

    /**
     * Scope for specific page
     */
    public function scopeForPage($query, $page)
    {
        return $query->where('page', $page);
    }

    /**
     * Create or update hero for a specific page
     */
    public static function updateForPage(string $page, array $data): self
    {
        return static::updateOrCreate(
            ['page' => $page],
            $data
        );
    }
}