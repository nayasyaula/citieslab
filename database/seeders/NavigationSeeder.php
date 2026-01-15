<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Footer;

class NavigationSeeder extends Seeder
{
    public function run()
    {
        $now = now();
        
        // Hapus data lama jika ada
        DB::table('navigations')->truncate();
        
        // Data untuk navbar
        $navbarItems = [
            [
                'title' => 'HOME',
                'url' => '/',
                'type' => 'navbar',
                'order' => 1,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'ABOUT',
                'url' => '/about',
                'type' => 'navbar',
                'order' => 2,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'PUBLICATION',
                'url' => '/publications',
                'type' => 'navbar',
                'order' => 3,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'NEWS & EVENTS',
                'url' => '/events',
                'type' => 'navbar',
                'order' => 4,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'GALLERY',
                'url' => '/gallery',
                'type' => 'navbar',
                'order' => 5,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'NUADVISORY',
                'url' => '/nuadvisory',
                'type' => 'navbar',
                'order' => 6,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'title' => 'CONTACT',
                'url' => '/contact',
                'type' => 'navbar',
                'order' => 7,
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];

        // Insert data
        DB::table('navigations')->insert($navbarItems);

        $this->command->info('Navigation items seeded successfully!');
        $this->command->info('Navbar items: ' . count($navbarItems));
    }
}