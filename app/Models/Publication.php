<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class Publication extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'pdf_file',
        'pdf_name',
        'image_url',
        'image_name',
        'image_keywords',
        'news_keywords',
        'meta_description',
        'category_id',
        'is_external',
        'external_url',
        'status', // changed from is_published
        'download_count',
        'author',
        'publisher',
        'publication_date',
        'pages',
    ];

    protected $casts = [
        'is_external' => 'boolean',
        'status' => 'string',
        'download_count' => 'integer',
        'pages' => 'integer',
        'publication_date' => 'date',
    ];

    // Relationship dengan category
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope for published publications
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    // Scope for active publications
    public function scopeActive($query)
    {
        return $query->whereIn('status', ['published', 'draft']);
    }

    // Scope for internal publications (non-external)
    public function scopeInternal($query)
    {
        return $query->where('is_external', false);
    }

    // Scope for external publications
    public function scopeExternal($query)
    {
        return $query->where('is_external', true);
    }

    // Accessor untuk image URL lengkap
    public function getImageFullUrlAttribute()
    {
        if (!$this->image_url) {
            return $this->getDefaultImage();
        }

        if (strpos($this->image_url, 'http') === 0) {
            return $this->image_url;
        }

        return Storage::url($this->image_url);
    }

    // Accessor untuk PDF URL lengkap
    public function getPdfFullUrlAttribute()
    {
        if (!$this->pdf_file) {
            return null;
        }

        if (strpos($this->pdf_file, 'http') === 0) {
            return $this->pdf_file;
        }

        return Storage::url($this->pdf_file);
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

    // Get default image URL
    private function getDefaultImage()
    {
        return $this->is_external
            ? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
            : 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
    }

    // Get PDF path for preview/download
    public function getPdfPathAttribute()
    {
        if (!$this->pdf_file) {
            return null;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->pdf_file);
        return storage_path('app/public/' . $cleanPath);
    }

    // Check if PDF file exists in storage
    public function pdfFileExists()
    {
        if (!$this->pdf_file) {
            return false;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->pdf_file);
        return Storage::disk('public')->exists($cleanPath);
    }

    // Check if image file exists in storage
    public function imageFileExists()
    {
        if (!$this->image_url) {
            return false;
        }

        if (filter_var($this->image_url, FILTER_VALIDATE_URL)) {
            return true;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->image_url);
        return Storage::disk('public')->exists($cleanPath);
    }

    // Get initials from title (for avatars)
    public function getInitialsAttribute()
    {
        $words = explode(' ', $this->title);
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return $initials;
    }

    // Automatically generate slug
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($publication) {
            if (empty($publication->slug)) {
                $publication->slug = Str::slug($publication->title);
                
                $count = static::where('slug', $publication->slug)->count();
                if ($count > 0) {
                    $publication->slug = $publication->slug . '-' . time();
                }
            }
        });

        static::updating(function ($publication) {
            if ($publication->isDirty('title')) {
                $publication->slug = Str::slug($publication->title);
                
                $count = static::where('slug', $publication->slug)
                    ->where('id', '!=', $publication->id)
                    ->count();
                if ($count > 0) {
                    $publication->slug = $publication->slug . '-' . time();
                }
            }
        });
    }
}