<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Footer;

class FooterSeeder extends Seeder
{
    public function run()
    {
        // Hapus data lama jika ada
        Footer::truncate();
        
        // Buat data footer
        Footer::create([
            'logo_path' => 'logos/citieslab-logo.png',
            'description' => 'Citieslab is a unique entity that evokes the critical thinking of urban planning to provide practical and creative solutions for the many urban challenges faced by today\'s cities. The practice provides practical solutions and inspiration that shall expose people to new and creative ideas and solutions to solve or mitigate urban problems.',
            'address' => 'Jl. Achmad Adnawijaya No. 102, Bogor Utara, Kota Bogor 16152, Indonesia',
            'phone' => '+62 251 836 5701',
            'email1' => 'citieslab@nuadvisory.id',
            'email2' => 'nua.citieslab@gmail.com',
            'business_hours' => 'Monday - Friday, 9:00 AM - 5:00 PM',
            'copyright_text' => '© ' . date('Y') . ' CitiesLab. All rights reserved.',
            'facebook_url' => 'https://facebook.com/citieslab',
            'twitter_url' => 'https://twitter.com/citieslab',
            'instagram_url' => 'https://instagram.com/citieslab',
            'linkedin_url' => 'https://linkedin.com/company/citieslab',
            'youtube_url' => 'https://youtube.com/citieslab',
            'is_active' => true,
        ]);

        $this->command->info('Footer data seeded successfully!');
    }
}