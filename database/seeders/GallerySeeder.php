<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Gallery;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class GallerySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kategori gallery untuk dihubungkan
        $eventsPhotosCategory = Category::where('name', 'Events Photos')
            ->where('type', 'gallery')
            ->first();
            
        $projectPhotosCategory = Category::where('name', 'Project Photos')
            ->where('type', 'gallery')
            ->first();
            
        $productPhotosCategory = Category::where('name', 'Product Photos')
            ->where('type', 'gallery')
            ->first();

        // Create sample gallery items dengan data lengkap
        $galleryItems = [
            [
                'title' => 'PENINEL',
                'subtitle' => 'Professional Planning Consultant',
                'description' => 'PENINEL adalah konsultan perencanaan profesional yang berfokus pada pengembangan kota dan wilayah.',
                'alt_text' => 'Logo PENINEL - Konsultan Perencanaan Profesional',
                'image_url' => 'gallery/peninel.jpg',
                'image_name' => 'PENINEL Professional Planning Logo',
                'image_keywords' => 'peninel, planning consultant, professional planning, urban consultant',
                'category_id' => $productPhotosCategory ? $productPhotosCategory->id : null,
                'order' => 1,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'BACHETIK',
                'subtitle' => 'Global Professional Planning Solutions',
                'description' => 'BACHETIK menyediakan solusi perencanaan profesional skala global untuk berbagai proyek infrastruktur.',
                'alt_text' => 'Logo BACHETIK - Solusi Perencanaan Global',
                'image_url' => 'gallery/bachetik.jpg',
                'image_name' => 'BACHETIK Global Planning Logo',
                'image_keywords' => 'bachetik, global planning, infrastructure solutions, international consultant',
                'category_id' => $productPhotosCategory ? $productPhotosCategory->id : null,
                'order' => 2,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Urban Development Workshop',
                'subtitle' => 'Sustainable City Planning Session',
                'description' => 'Sesi workshop pengembangan kota berkelanjutan dengan peserta dari berbagai latar belakang profesional.',
                'alt_text' => 'Workshop Pengembangan Kota Berkelanjutan 2024',
                'image_url' => 'gallery/urban-development.jpg',
                'image_name' => 'Urban Development Workshop 2024',
                'image_keywords' => 'urban workshop, sustainable city, planning session, development training',
                'category_id' => $eventsPhotosCategory ? $eventsPhotosCategory->id : null,
                'order' => 3,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Community Engagement Forum',
                'subtitle' => 'Public Participation in Urban Planning',
                'description' => 'Forum keterlibatan masyarakat dalam perencanaan kota dengan diskusi interaktif antara pemerintah dan warga.',
                'alt_text' => 'Forum Keterlibatan Masyarakat dalam Perencanaan Kota',
                'image_url' => 'gallery/community-engagement.jpg',
                'image_name' => 'Community Engagement Forum 2024',
                'image_keywords' => 'community forum, public participation, urban planning, citizen engagement',
                'category_id' => $eventsPhotosCategory ? $eventsPhotosCategory->id : null,
                'order' => 4,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Smart Cities Exhibition',
                'subtitle' => 'Technology Integration Showcase',
                'description' => 'Pameran teknologi smart city dengan berbagai solusi inovatif untuk kota cerdas.',
                'alt_text' => 'Pameran Teknologi Smart Cities 2024',
                'image_url' => 'gallery/smart-cities.jpg',
                'image_name' => 'Smart Cities Technology Exhibition',
                'image_keywords' => 'smart cities, technology exhibition, urban tech, innovation showcase',
                'category_id' => $eventsPhotosCategory ? $eventsPhotosCategory->id : null,
                'order' => 5,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Urban Design Project',
                'subtitle' => 'Architectural Planning and Visualization',
                'description' => 'Proyek desain perkotaan dengan visualisasi 3D untuk perencanaan tata kota yang komprehensif.',
                'alt_text' => 'Visualisasi Proyek Desain Perkotaan',
                'image_url' => 'gallery/urban-design.jpg',
                'image_name' => 'Urban Design Project Visualization',
                'image_keywords' => 'urban design, architectural planning, 3d visualization, city project',
                'category_id' => $projectPhotosCategory ? $projectPhotosCategory->id : null,
                'order' => 6,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Infrastructure Development',
                'subtitle' => 'Modern Transportation Planning',
                'description' => 'Proyek pengembangan infrastruktur transportasi modern untuk mendukung mobilitas perkotaan.',
                'alt_text' => 'Pengembangan Infrastruktur Transportasi Modern',
                'image_url' => 'gallery/infrastructure.jpg',
                'image_name' => 'Infrastructure Development Project',
                'image_keywords' => 'infrastructure, transportation, modern planning, mobility development',
                'category_id' => $projectPhotosCategory ? $projectPhotosCategory->id : null,
                'order' => 7,
                'is_active' => true,
                'type' => 'item',
            ],
            [
                'title' => 'Team Collaboration',
                'subtitle' => 'Planning Consultant Team Meeting',
                'description' => 'Sesi kolaborasi tim konsultan perencanaan dalam membahas proyek pengembangan kota.',
                'alt_text' => 'Rapat Tim Konsultan Perencanaan',
                'image_url' => 'gallery/team-collaboration.jpg',
                'image_name' => 'Planning Team Collaboration Session',
                'image_keywords' => 'team meeting, collaboration, planning team, consultant workshop',
                'category_id' => $eventsPhotosCategory ? $eventsPhotosCategory->id : null,
                'order' => 8,
                'is_active' => true,
                'type' => 'item',
            ],
        ];

        foreach ($galleryItems as $item) {
            // Generate slug dari title
            $slug = Str::slug($item['title']);
            
            // Cek apakah slug sudah ada, tambahkan timestamp jika perlu
            if (Gallery::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }
            
            Gallery::create(array_merge($item, ['slug' => $slug]));
        }

        $this->command->info('✅ Gallery items seeded successfully!');
        $this->command->info('Total gallery items: ' . Gallery::count());
    }
}