<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'image_url',
        'image_name',
        'image_keywords',
        'news_keywords',
        'meta_description',
        'category_id',
        'status',
        'publish_date'
    ];

    protected $casts = [
        'publish_date' => 'date'
    ];

    // Scope for published news
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->where('publish_date', '<=', now());
    }

    // Scope for active (published or draft)
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['published', 'draft']);
    }

    // Relationship dengan category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Accessor untuk image URL lengkap
    public function getImageFullUrlAttribute()
    {
        if (!$this->image_url) {
            return null;
        }

        if (strpos($this->image_url, 'http') === 0) {
            return $this->image_url;
        }

        return Storage::url($this->image_url);
    }

    // Accessor untuk status label
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'published' => 'Published',
            'draft' => 'Draft',
            'archived' => 'Archived',
            default => ucfirst($this->status)
        };
    }

    // Automatically generate slug sebelum save
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($news) {
            if (empty($news->slug)) {
                $news->slug = Str::slug($news->title);
                
                // Cek jika slug sudah ada
                $count = static::where('slug', $news->slug)->count();
                if ($count > 0) {
                    $news->slug = $news->slug . '-' . time();
                }
            }
        });

        static::updating(function ($news) {
            if ($news->isDirty('title') && empty($news->slug)) {
                $news->slug = Str::slug($news->title);
                
                // Cek jika slug sudah ada (selain dirinya sendiri)
                $count = static::where('slug', $news->slug)
                    ->where('id', '!=', $news->id)
                    ->count();
                if ($count > 0) {
                    $news->slug = $news->slug . '-' . time();
                }
            }
        });
    }
}