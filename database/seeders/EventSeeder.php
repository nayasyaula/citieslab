<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Event;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori event untuk dihubungkan
        $conferenceCategory = Category::where('name', 'Conferences')
            ->where('type', 'event')
            ->first();
            
        $workshopCategory = Category::where('name', 'Workshops')
            ->where('type', 'event')
            ->first();
            
        $seminarCategory = Category::where('name', 'Seminars')
            ->where('type', 'event')
            ->first();

        // Data event yang lebih lengkap sesuai dengan migrasi baru
        $events = [
            [
                'title' => 'Workshop Kota Berkelanjutan',
                'subtitle' => 'Strategi dan Implementasi',
                'description' => 'Workshop interaktif tentang strategi dan implementasi kota berkelanjutan. Acara ini akan membahas best practices dari berbagai kota di dunia dan bagaimana menerapkannya di konteks lokal.',
                'image_url' => 'https://example.com/images/workshop-kota-berkelanjutan.jpg',
                'image_name' => 'Workshop Kota Berkelanjutan 2024',
                'image_keywords' => 'workshop, kota berkelanjutan, sustainable city, urban planning',
                'event_keywords' => 'sustainable city workshop, urban development, city planning workshop',
                'meta_description' => 'Workshop interaktif tentang strategi dan implementasi kota berkelanjutan dengan pembicara ahli dari dalam dan luar negeri.',
                'register_url' => 'https://example.com/register/workshop',
                'category_id' => $workshopCategory ? $workshopCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(5),
                'start_date' => Carbon::now()->addDays(15)->setTime(9, 0, 0),
                'end_date' => Carbon::now()->addDays(15)->setTime(17, 0, 0),
            ],
            [
                'title' => 'Konferensi Nasional Perencanaan Kota',
                'subtitle' => 'Tantangan dan Peluang di Era Digital',
                'description' => 'Konferensi nasional yang membahas tantangan dan peluang perencanaan kota modern di era digital. Acara ini menghadirkan pembicara dari pemerintah, akademisi, dan praktisi industri.',
                'image_url' => 'https://example.com/images/konferensi-perencanaan-kota.jpg',
                'image_name' => 'Konferensi Nasional Perencanaan Kota 2024',
                'image_keywords' => 'konferensi, perencanaan kota, urban conference, national conference',
                'event_keywords' => 'urban planning conference, city development conference, national urban forum',
                'meta_description' => 'Konferensi nasional membahas tantangan dan peluang perencanaan kota modern dengan fokus pada transformasi digital.',
                'register_url' => 'https://example.com/register/conference',
                'category_id' => $conferenceCategory ? $conferenceCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(10),
                'start_date' => Carbon::now()->addDays(30)->setTime(8, 30, 0),
                'end_date' => Carbon::now()->addDays(32)->setTime(16, 0, 0),
            ],
            [
                'title' => 'Webinar: Teknologi Smart City',
                'subtitle' => 'Penerapan dan Implementasi di Indonesia',
                'description' => 'Webinar online yang membahas penerapan teknologi smart city di Indonesia, termasuk studi kasus dari kota-kota yang sudah menerapkan solusi smart city.',
                'image_url' => 'https://example.com/images/webinar-smart-city.jpg',
                'image_name' => 'Webinar Teknologi Smart City',
                'image_keywords' => 'webinar, smart city, teknologi, Indonesia',
                'event_keywords' => 'smart city webinar, teknologi perkotaan, webinar urban tech',
                'meta_description' => 'Webinar membahas penerapan teknologi smart city di Indonesia dengan pembahasan studi kasus dan implementasi praktis.',
                'register_url' => null,
                'category_id' => $seminarCategory ? $seminarCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(15),
                'start_date' => Carbon::now()->subDays(5)->setTime(14, 0, 0),
                'end_date' => Carbon::now()->subDays(5)->setTime(16, 30, 0),
            ],
            [
                'title' => 'Urban Innovation Summit 2024',
                'subtitle' => 'Masa Depan Kota yang Lebih Cerdas',
                'description' => 'Pertemuan tahunan para inovator, pemikir, dan praktisi perkotaan untuk berbagi ide, solusi, dan inovasi terbaru dalam pengembangan kota.',
                'image_url' => 'https://example.com/images/urban-innovation-summit.jpg',
                'image_name' => 'Urban Innovation Summit 2024',
                'image_keywords' => 'summit, innovation, urban, future city',
                'event_keywords' => 'urban innovation summit, smart city summit, future cities conference',
                'meta_description' => 'Pertemuan para inovator perkotaan untuk berbagi ide dan solusi inovatif dalam menghadapi tantangan perkotaan masa depan.',
                'register_url' => 'https://example.com/register/summit',
                'category_id' => $conferenceCategory ? $conferenceCategory->id : null,
                'status' => 'draft',
                'publish_date' => now()->addDays(10),
                'start_date' => Carbon::now()->addDays(45)->setTime(9, 0, 0),
                'end_date' => Carbon::now()->addDays(47)->setTime(18, 0, 0),
            ],
            [
                'title' => 'Training Workshop: Data Analytics untuk Perencanaan Kota',
                'subtitle' => 'Praktik Penggunaan Data dalam Pengambilan Keputusan',
                'description' => 'Workshop hands-on tentang penggunaan data analytics dalam perencanaan dan pengambilan keputusan perkotaan. Peserta akan belajar tools dan teknik analisis data yang relevan.',
                'image_url' => 'https://example.com/images/workshop-data-analytics.jpg',
                'image_name' => 'Workshop Data Analytics untuk Perencanaan Kota',
                'image_keywords' => 'training, workshop, data analytics, urban data',
                'event_keywords' => 'data analytics workshop, urban data training, city planning data workshop',
                'meta_description' => 'Workshop praktis tentang penggunaan data analytics dalam perencanaan kota untuk pengambilan keputusan yang lebih baik.',
                'register_url' => 'https://example.com/register/data-workshop',
                'category_id' => $workshopCategory ? $workshopCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(3),
                'start_date' => Carbon::now()->addDays(20)->setTime(13, 0, 0),
                'end_date' => Carbon::now()->addDays(21)->setTime(17, 0, 0),
            ],
        ];

        foreach ($events as $item) {
            // Generate slug dari title
            $slug = Str::slug($item['title']);
            
            // Cek apakah slug sudah ada, tambahkan timestamp jika perlu
            if (Event::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }
            
            Event::create(array_merge($item, ['slug' => $slug]));
        }
        
        $this->command->info('✅ Events seeded successfully!');
        $this->command->info('Total events: ' . Event::count());
    }
}