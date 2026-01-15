<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class News extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'description',
        'image_url',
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
}