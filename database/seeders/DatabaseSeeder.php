<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            CategorySeeder::class,
            NavigationSeeder::class,
            FooterSeeder::class,
            HomeSeeder::class,
            AboutSeeder::class,
            GallerySeeder::class,
            ContactSeeder::class,
            PublicationSeeder::class,
            NewsSeeder::class,
            EventSeeder::class,
            VideoSeeder::class,
        ]);
    }
}