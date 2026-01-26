<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\News;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class NewsSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil kategori news untuk dihubungkan
        $politicsCategory = Category::where('name', 'Politics')
            ->where('type', 'news')
            ->first();
            
        $technologyCategory = Category::where('name', 'Technology')
            ->where('type', 'news')
            ->first();
            
        $businessCategory = Category::where('name', 'Business')
            ->where('type', 'news')
            ->first();
            
        // Ambil subkategori untuk variasi
        $aiCategory = Category::where('name', 'AI & Machine Learning')
            ->where('type', 'news')
            ->first();
            
        $startupsCategory = Category::where('name', 'Startups')
            ->where('type', 'news')
            ->first();

        $news = [
            [
                'title' => 'CitiesLab Meluncurkan Inisiatif Kota Pintar di 5 Kota Indonesia',
                'description' => 'CitiesLab secara resmi meluncurkan inisiatif baru untuk pengembangan kota pintar berkelanjutan yang akan diterapkan di 5 kota besar Indonesia. Program ini bertujuan untuk mengintegrasikan teknologi IoT dan AI dalam pengelolaan perkotaan.',
                'image_url' => 'https://example.com/images/smart-city-initiative.jpg',
                'image_name' => 'Peluncuran Inisiatif Kota Pintar CitiesLab 2024',
                'image_keywords' => 'smart city, kota pintar, IoT, artificial intelligence, urban development',
                'news_keywords' => 'CitiesLab smart city, IoT implementation, sustainable urban development, Indonesian cities',
                'meta_description' => 'CitiesLab meluncurkan inisiatif kota pintar berkelanjutan di 5 kota Indonesia dengan integrasi teknologi IoT dan AI untuk pengelolaan perkotaan yang lebih efisien.',
                'category_id' => $technologyCategory ? $technologyCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(5),
            ],
            [
                'title' => 'Studi Terbaru CitiesLab: Dampak Positif Teknologi IoT pada Efisiensi Perkotaan',
                'description' => 'Penelitian terbaru dari CitiesLab mengungkap dampak signifikan teknologi Internet of Things (IoT) dalam meningkatkan efisiensi pengelolaan perkotaan. Studi menunjukkan pengurangan 30% dalam konsumsi energi dan 25% peningkatan efisiensi layanan publik.',
                'image_url' => 'https://example.com/images/iot-impact-study.jpg',
                'image_name' => 'Studi Dampak IoT CitiesLab 2024',
                'image_keywords' => 'IoT study, urban efficiency, smart technology, research findings',
                'news_keywords' => 'IoT impact study, urban efficiency research, CitiesLab research, smart technology benefits',
                'meta_description' => 'Studi terbaru CitiesLab menunjukkan teknologi IoT dapat meningkatkan efisiensi pengelolaan perkotaan hingga 25% dengan pengurangan signifikan dalam konsumsi energi.',
                'category_id' => $aiCategory ? $aiCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(10),
            ],
            [
                'title' => 'Kerjasama Strategis CitiesLab dengan 10 Pemerintah Daerah untuk Program Perkotaan',
                'description' => 'CitiesLab menjalin kerjasama strategis dengan 10 pemerintah daerah di Indonesia untuk program pengembangan perkotaan terpadu. Kerjasama ini mencakup pengembangan infrastruktur digital, sistem transportasi cerdas, dan manajemen sumber daya berkelanjutan.',
                'image_url' => 'https://example.com/images/government-partnership.jpg',
                'image_name' => 'Kerjasama CitiesLab dengan Pemerintah Daerah',
                'image_keywords' => 'government partnership, urban development, local government, strategic cooperation',
                'news_keywords' => 'CitiesLab government partnership, urban development cooperation, local government collaboration',
                'meta_description' => 'CitiesLab menjalin kerjasama strategis dengan 10 pemerintah daerah Indonesia untuk program pengembangan perkotaan terpadu dan berkelanjutan.',
                'category_id' => $politicsCategory ? $politicsCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(15),
            ],
            [
                'title' => 'Inovasi Transportasi Perkotaan: Masa Depan Mobilitas Berkelanjutan',
                'description' => 'Artikel mendatang dari CitiesLab akan membahas tren terbaru dan inovasi dalam transportasi perkotaan yang berkelanjutan. Fokus akan diberikan pada kendaraan listrik, sistem transportasi pintar, dan integrasi multimodal.',
                'image_url' => 'https://example.com/images/future-transportation.jpg',
                'image_name' => 'Masa Depan Transportasi Perkotaan',
                'image_keywords' => 'future transportation, sustainable mobility, urban transport, electric vehicles',
                'news_keywords' => 'urban transportation innovation, sustainable mobility, future transport systems',
                'meta_description' => 'CitiesLab akan mempublikasikan artikel komprehensif tentang inovasi transportasi perkotaan berkelanjutan dan masa depan mobilitas perkotaan.',
                'category_id' => $technologyCategory ? $technologyCategory->id : null,
                'status' => 'draft',
                'publish_date' => now()->addDays(10),
            ],
            [
                'title' => 'Startup UrbanTech Raih Pendanaan Series A dari CitiesLab Ventures',
                'description' => 'Startup lokal di bidang teknologi perkotaan berhasil meraih pendanaan Series A senilai $5 juta dari CitiesLab Ventures. Startup ini mengembangkan platform AI untuk optimasi pengelolaan sampah perkotaan.',
                'image_url' => 'https://example.com/images/startup-funding.jpg',
                'image_name' => 'Startup UrbanTech Pendanaan Series A',
                'image_keywords' => 'startup funding, venture capital, UrbanTech, series A, investment',
                'news_keywords' => 'UrbanTech startup funding, CitiesLab Ventures, series A investment, urban technology startups',
                'meta_description' => 'Startup UrbanTech meraih pendanaan $5 juta dari CitiesLab Ventures untuk pengembangan platform AI pengelolaan sampah perkotaan.',
                'category_id' => $startupsCategory ? $startupsCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(3),
            ],
            [
                'title' => 'Strategi Revolusioner CitiesLab untuk Pengelolaan Sampah Perkotaan 4.0',
                'description' => 'CitiesLab mempublikasikan strategi revolusioner untuk pengelolaan sampah perkotaan 4.0 yang mengintegrasikan teknologi blockchain dan IoT. Sistem ini telah diuji di 3 kota pilot dengan hasil pengurangan sampah sebesar 40%.',
                'image_url' => 'https://example.com/images/waste-management.jpg',
                'image_name' => 'Strategi Pengelolaan Sampah 4.0',
                'image_keywords' => 'waste management, smart waste, blockchain, urban sustainability, recycling',
                'news_keywords' => 'smart waste management, CitiesLab waste strategy, urban waste reduction, blockchain waste tracking',
                'meta_description' => 'CitiesLab mengembangkan strategi pengelolaan sampah perkotaan 4.0 dengan teknologi blockchain dan IoT yang mengurangi sampah hingga 40% di kota pilot.',
                'category_id' => $technologyCategory ? $technologyCategory->id : null,
                'status' => 'archived',
                'publish_date' => now()->subDays(60),
            ],
            [
                'title' => 'Konferensi Internasional: CitiesLab menjadi Pembicara Utama di Urban Innovation Summit 2024',
                'description' => 'CitiesLab diundang sebagai pembicara utama dalam Urban Innovation Summit 2024 di Singapura. CEO CitiesLab akan berbagi pengalaman tentang transformasi digital perkotaan di Indonesia.',
                'image_url' => 'https://example.com/images/conference-speaker.jpg',
                'image_name' => 'CitiesLab di Urban Innovation Summit 2024',
                'image_keywords' => 'international conference, keynote speaker, urban innovation, global summit',
                'news_keywords' => 'Urban Innovation Summit, CitiesLab keynote, international urban conference, global urban forum',
                'meta_description' => 'CitiesLab menjadi pembicara utama di Urban Innovation Summit 2024 Singapura untuk berbagi pengalaman transformasi digital perkotaan Indonesia.',
                'category_id' => $businessCategory ? $businessCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(7),
            ],
            [
                'title' => 'Penghargaan: CitiesLab Raih (Best Urban Tech Solution) di ASEAN Tech Awards',
                'description' => 'CitiesLab meraih penghargaan Best Urban Tech Solution dalam ASEAN Tech Awards 2024 untuk platform manajemen kota pintarnya. Platform ini diakui sebagai solusi terbaik untuk transformasi digital perkotaan di kawasan ASEAN.',
                'image_url' => 'https://example.com/images/award-recognition.jpg',
                'image_name' => 'CitiesLab ASEAN Tech Awards 2024',
                'image_keywords' => 'award, recognition, tech awards, urban solution, ASEAN',
                'news_keywords' => 'ASEAN Tech Awards, CitiesLab award, best urban tech, regional recognition',
                'meta_description' => 'CitiesLab meraih penghargaan Best Urban Tech Solution di ASEAN Tech Awards 2024 untuk platform manajemen kota pintar yang inovatif.',
                'category_id' => $businessCategory ? $businessCategory->id : null,
                'status' => 'published',
                'publish_date' => now()->subDays(2),
            ],
        ];

        foreach ($news as $item) {
            // Generate slug dari title
            $slug = Str::slug($item['title']);
            
            // Cek apakah slug sudah ada, tambahkan timestamp jika perlu
            if (News::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }
            
            News::create(array_merge($item, ['slug' => $slug]));
        }

        $this->command->info('✅ News seeded successfully!');
        $this->command->info('Total news: ' . News::count());
        $this->command->info('Published news: ' . News::where('status', 'published')->count());
        $this->command->info('Draft news: ' . News::where('status', 'draft')->count());
        $this->command->info('Archived news: ' . News::where('status', 'archived')->count());
    }
}