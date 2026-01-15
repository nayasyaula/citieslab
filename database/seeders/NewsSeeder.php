<?php

namespace Database\Seeders;

use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        $news = [
            [
                'title' => 'CitiesLab Meluncurkan Inisiatif Kota Pintar',
                'description' => 'CitiesLab meluncurkan inisiatif baru untuk pengembangan kota pintar berkelanjutan di Indonesia.',
                'status' => 'published',
                'publish_date' => now()->subDays(5),
            ],
            [
                'title' => 'Studi Terbaru: Dampak Teknologi IoT pada Perkotaan',
                'description' => 'Penelitian terbaru CitiesLab mengungkap dampak positif teknologi IoT dalam pengelolaan perkotaan.',
                'status' => 'published',
                'publish_date' => now()->subDays(10),
            ],
            [
                'title' => 'Kerjasama dengan Pemerintah Daerah',
                'description' => 'CitiesLab menjalin kerjasama dengan pemerintah daerah untuk program pengembangan perkotaan.',
                'status' => 'published',
                'publish_date' => now()->subDays(15),
            ],
            [
                'title' => 'Artikel Mendatang: Masa Depan Transportasi Perkotaan',
                'description' => 'Artikel mendatang akan membahas inovasi transportasi perkotaan yang berkelanjutan.',
                'status' => 'draft',
                'publish_date' => now()->addDays(10),
            ],
            [
                'title' => 'Strategi Pengelolaan Sampah Perkotaan',
                'description' => 'CitiesLab mempublikasikan strategi efektif untuk pengelolaan sampah perkotaan.',
                'status' => 'archived',
                'publish_date' => now()->subDays(60),
            ],
        ];

        foreach ($news as $item) {
            News::create($item);
        }
    }
}