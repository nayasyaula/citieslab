<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class Publication extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'is_external',
        'external_url',
        'pdf_file',
        'image_url',
        'badge_text',
        'is_published'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($publication) {
            if (empty($publication->slug)) {
                $publication->slug = Str::slug($publication->title);
            }
        });

        static::updating(function ($publication) {
            if ($publication->isDirty('title')) {
                $publication->slug = Str::slug($publication->title);
            }
        });
    }

    /**
     * Get the correct PDF URL
     */
    public function getPdfUrlAttribute()
    {
        if (!$this->pdf_file) {
            return null;
        }

        // Jika sudah URL lengkap
        if (filter_var($this->pdf_file, FILTER_VALIDATE_URL)) {
            return $this->pdf_file;
        }

        // Jika file ada di storage
        if (Storage::disk('public')->exists($this->pdf_file)) {
            return Storage::disk('public')->url($this->pdf_file);
        }

        // Coba dengan path asset
        return asset('storage/' . $this->pdf_file);
    }

    /**
     * Get the correct image URL
     */
    public function getImageUrlAttribute($value)
    {
        // Jika dipanggil sebagai accessor ($publication->image_url)
        if (!$value) {
            return $this->getDefaultImage();
        }

        // Jika sudah URL lengkap (http:// atau https://)
        if (filter_var($value, FILTER_VALIDATE_URL)) {
            return $value;
        }

        // Hapus 'storage/' dari awal jika ada
        $cleanPath = preg_replace('/^storage\//', '', $value);

        // Coba dari storage
        if (Storage::disk('public')->exists($cleanPath)) {
            return Storage::disk('public')->url($cleanPath);
        }

        // Coba sebagai asset dengan 'storage/'
        $storagePath = 'storage/' . $cleanPath;
        if (file_exists(public_path($storagePath))) {
            return asset($storagePath);
        }

        return $this->getDefaultImage();
    }

    /**
     * Get raw image URL (tanpa accessor)
     */
    public function getRawImageUrl()
    {
        return $this->getRawOriginal('image_url');
    }

    /**
     * Get raw PDF file path (tanpa accessor)
     */
    public function getRawPdfFile()
    {
        return $this->getRawOriginal('pdf_file');
    }

    /**
     * Get default image URL
     */
    private function getDefaultImage()
    {
        return $this->is_external
            ? 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'
            : 'https://images.unsplash.com/photo-1544716278-ca5e3f4abd8c?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';
    }

    /**
     * Get the PDF path for preview
     */
    public function getPdfPathAttribute()
    {
        if (!$this->pdf_file) {
            return null;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->pdf_file);
        return storage_path('app/public/' . $cleanPath);
    }

    /**
     * Scope for internal publications (non-external)
     */
    public function scopeInternal($query)
    {
        return $query->where('is_external', false);
    }

    /**
     * Scope for external publications
     */
    public function scopeExternal($query)
    {
        return $query->where('is_external', true);
    }

    /**
     * Check if PDF file exists
     */
    public function pdfFileExists()
    {
        if (!$this->pdf_file) {
            return false;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->pdf_file);
        return Storage::disk('public')->exists($cleanPath);
    }

    /**
     * Check if image file exists
     */
    public function imageFileExists()
    {
        if (!$this->image_url) {
            return false;
        }

        // Jika URL eksternal, anggap selalu ada
        if (filter_var($this->image_url, FILTER_VALIDATE_URL)) {
            return true;
        }

        $cleanPath = preg_replace('/^storage\//', '', $this->image_url);
        return Storage::disk('public')->exists($cleanPath);
    }

    public function getInitialsAttribute()
    {
        $words = explode(' ', $this->title);
        $initials = '';

        foreach (array_slice($words, 0, 2) as $word) {
            $initials .= strtoupper(substr($word, 0, 1));
        }

        return $initials;
    }
}
