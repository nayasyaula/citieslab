<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Gallery;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create sample gallery items
        $galleryItems = [
            [
                'title' => 'PENINEL',
                'subtitle' => 'Professional Planning',
                'image_url' => 'gallery/peninel.jpg',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'BACHETIK',
                'subtitle' => 'Global Professional Planning',
                'image_url' => 'gallery/bachetik.jpg',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Urban Development',
                'subtitle' => 'Sustainable Planning',
                'image_url' => 'gallery/urban-development.jpg',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Community Engagement',
                'subtitle' => 'Public Participation',
                'image_url' => 'gallery/community-engagement.jpg',
                'order' => 4,
                'is_active' => true,
            ],
            [
                'title' => 'Smart Cities',
                'subtitle' => 'Technology Integration',
                'image_url' => 'gallery/smart-cities.jpg',
                'order' => 5,
                'is_active' => true,
            ],
            [
                'title' => 'Urban Design',
                'subtitle' => 'Architectural Planning',
                'image_url' => 'gallery/urban-design.jpg',
                'order' => 6,
                'is_active' => true,
            ],
        ];

        foreach ($galleryItems as $item) {
            Gallery::create(array_merge($item, ['type' => 'item']));
        }
    }
}