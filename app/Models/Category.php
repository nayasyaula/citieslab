<?php

// app/Models/Category.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name',
        'type',
        'parent_id',
        'order'
    ];

    // Relasi ke parent
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // Relasi ke children
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id')->orderBy('order');
    }

    // Scope untuk tipe tertentu
    public function scopeType($query, $type)
    {
        return $query->where('type', $type);
    }

    // Ambil kategori utama (tanpa parent)
    public function scopeMain($query)
    {
        return $query->whereNull('parent_id');
    }

    // Relasi ke news
    public function news()
    {
        return $this->hasMany(News::class);
    }

    // Relasi ke events
    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public function publications()
    {
        return $this->hasMany(Publication::class);
    }

    public function galleries()
    {
        return $this->hasMany(Gallery::class);
    }
}
