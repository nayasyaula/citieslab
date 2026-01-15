<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Event extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image_url',
        'register_url',
        'status',
        'publish_date'
    ];

    protected $casts = [
        'publish_date' => 'date'
    ];

    // Scope for published events
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }
}