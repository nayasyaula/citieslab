<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    use HasFactory;

    protected $fillable = ['title', 'url', 'description']; // Gunakan 'url' bukan 'video_url'

    // Accessor untuk mendapatkan video ID
    public function getVideoIdAttribute()
    {
        preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $this->url, $matches); // Gunakan $this->url
        return $matches[1] ?? null;
    }

    // Accessor untuk embed URL
    public function getEmbedUrlAttribute()
    {
        if ($this->video_id) {
            return "https://www.youtube.com/embed/{$this->video_id}";
        }
        return null;
    }

    // Accessor untuk thumbnail
    public function getThumbnailUrlAttribute()
    {
        if ($this->video_id) {
            return "https://img.youtube.com/vi/{$this->video_id}/hqdefault.jpg";
        }
        return null;
    }
}