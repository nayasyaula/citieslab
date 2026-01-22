<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Event extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'description',
        'image_url',
        'image_name',
        'image_keywords',
        'event_keywords',
        'meta_description',
        'register_url',
        'category_id',
        'status',
        'publish_date',
        'start_date',
        'end_date'
    ];

    protected $casts = [
        'publish_date' => 'date',
        'start_date' => 'datetime',
        'end_date' => 'datetime'
    ];

    // Relasi ke kategori
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    // Scope untuk event yang published
    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('publish_date', '<=', now());
    }

    // Scope untuk upcoming events
    public function scopeUpcoming($query)
    {
        return $query->published()
            ->where('start_date', '>', now())
            ->orderBy('start_date', 'asc');
    }

    // Scope untuk ongoing events
    public function scopeOngoing($query)
    {
        return $query->published()
            ->where('start_date', '<=', now())
            ->where('end_date', '>=', now());
    }

    // Scope untuk past events
    public function scopePast($query)
    {
        return $query->published()
            ->where('end_date', '<', now());
    }

    // Accessor untuk keywords array
    public function getImageKeywordsArrayAttribute()
    {
        return $this->image_keywords ? explode(',', $this->image_keywords) : [];
    }

    public function getEventKeywordsArrayAttribute()
    {
        return $this->event_keywords ? explode(',', $this->event_keywords) : [];
    }

    // Accessor untuk nama file yang aman
    public function getSafeImageNameAttribute()
    {
        if ($this->image_name) {
            return Str::slug($this->image_name);
        }
        
        return 'event-' . Str::slug($this->title) . '-' . time();
    }

    // Accessor untuk status label
    public function getStatusLabelAttribute()
    {
        return [
            'draft' => 'Draft',
            'published' => 'Published',
            'archived' => 'Archived'
        ][$this->status] ?? $this->status;
    }

    // Accessor untuk status color
    public function getStatusColorAttribute()
    {
        return [
            'draft' => 'gray',
            'published' => 'green',
            'archived' => 'red'
        ][$this->status] ?? 'gray';
    }

    // Mutator untuk slug otomatis
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($event) {
            if (empty($event->slug)) {
                $event->slug = Str::slug($event->title);
                
                // Jika slug sudah ada, tambahkan timestamp
                $count = Event::where('slug', $event->slug)->count();
                if ($count > 0) {
                    $event->slug = $event->slug . '-' . time();
                }
            }
            
            // Generate nama file otomatis jika tidak ada
            if (empty($event->image_name)) {
                $event->image_name = $event->title;
            }

            // Generate meta description otomatis jika kosong
            if (empty($event->meta_description) && $event->description) {
                $event->meta_description = Str::limit(strip_tags($event->description), 160);
            }
        });

        static::updating(function ($event) {
            if ($event->isDirty('title') && empty($event->slug)) {
                $event->slug = Str::slug($event->title);
                
                // Jika slug sudah ada (selain dirinya sendiri), tambahkan timestamp
                $count = Event::where('slug', $event->slug)
                    ->where('id', '!=', $event->id)
                    ->count();
                if ($count > 0) {
                    $event->slug = $event->slug . '-' . time();
                }
            }
        });
    }
}