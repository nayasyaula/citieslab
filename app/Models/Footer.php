<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Footer extends Model
{
    protected $fillable = [
        'logo_path',
        'description',
        'address',
        'phone',
        'email1',
        'email2',
        'business_hours',
        'facebook_url',
        'twitter_url',
        'instagram_url',
        'linkedin_url',
        'youtube_url',
        'copyright_text',
        'is_active'
    ];

    protected $appends = ['logo_url'];

    /**
     * Get full URL for logo
     */
    public function getLogoUrlAttribute()
    {
        return $this->logo_path ? asset('storage/' . $this->logo_path) : null;
    }

    /**
     * Get default footer data
     */
    public static function getDefault()
    {
        return self::first() ?? new self();
    }
}