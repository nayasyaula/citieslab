<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'title' => 'Workshop Kota Berkelanjutan',
                'subtitle' => 'Strategi dan Implementasi',
                'description' => 'Workshop interaktif tentang strategi dan implementasi kota berkelanjutan.',
                'register_url' => 'https://example.com/register/workshop',
                'status' => 'published',
                'publish_date' => now()->addDays(15),
            ],
            [
                'title' => 'Konferensi Nasional Perencanaan Kota',
                'subtitle' => 'Tantangan dan Peluang',
                'description' => 'Konferensi nasional membahas tantangan dan peluang perencanaan kota modern.',
                'register_url' => 'https://example.com/register/conference',
                'status' => 'published',
                'publish_date' => now()->addDays(30),
            ],
            [
                'title' => 'Webinar: Teknologi Smart City',
                'subtitle' => 'Penerapan di Indonesia',
                'description' => 'Webinar membahas penerapan teknologi smart city di Indonesia.',
                'status' => 'published',
                'publish_date' => now()->subDays(5),
            ],
            [
                'title' => 'Event Mendatang: Urban Innovation Summit',
                'description' => 'Pertemuan para inovator perkotaan untuk berbagi ide dan solusi.',
                'status' => 'draft',
                'publish_date' => now()->addDays(45),
            ],
        ];

        foreach ($events as $item) {
            Event::create($item);
        }
    }
}