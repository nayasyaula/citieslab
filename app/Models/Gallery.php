<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Gallery extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'image_url',
        'image_name',
        'image_keywords',
        'description',
        'alt_text',
        'slug',
        'category_id',
        'order',
        'is_active',
        'type'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'order' => 'integer'
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope untuk items (bukan hero)
    public function scopeItems($query)
    {
        return $query->where('type', 'item');
    }

    // Scope untuk active items
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // Accessor untuk keywords array
    public function getKeywordsArrayAttribute()
    {
        return $this->image_keywords ? explode(',', $this->image_keywords) : [];
    }

    // Accessor untuk alt text otomatis
    public function getAutoAltTextAttribute()
    {
        if ($this->alt_text) {
            return $this->alt_text;
        }
        
        return $this->title . ($this->subtitle ? ' - ' . $this->subtitle : '');
    }

    // Accessor untuk nama file yang aman
    public function getSafeImageNameAttribute()
    {
        if ($this->image_name) {
            return Str::slug($this->image_name);
        }
        
        return Str::slug($this->title) . '-' . time();
    }

    // Mutator untuk slug otomatis
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($gallery) {
            if (empty($gallery->slug)) {
                $gallery->slug = Str::slug($gallery->title);
            }
            
            // Generate nama file otomatis jika tidak ada
            if (empty($gallery->image_name)) {
                $gallery->image_name = $gallery->title;
            }
        });

        static::updating(function ($gallery) {
            if ($gallery->isDirty('title') && empty($gallery->slug)) {
                $gallery->slug = Str::slug($gallery->title);
            }
        });
    }
}