<?php

namespace Database\Seeders;

use App\Models\Video;
use Illuminate\Database\Seeder;

class VideoSeeder extends Seeder
{
    public function run(): void
    {
        $videos = [
            [
                'title' => 'Pengenalan CitiesLab',
                'url' => 'https://www.youtube.com/watch?v=dQw4w9WgXcQ',
                'description' => 'Video pengenalan tentang CitiesLab dan misi kami',
            ],
            [
                'title' => 'Studi Kasus: Kota Pintar',
                'url' => 'https://www.youtube.com/watch?v=9No-FiEInLA',
                'description' => 'Studi kasus penerapan kota pintar di berbagai negara',
            ],
            [
                'title' => 'Wawancara dengan Pakar Urban',
                'url' => 'https://www.youtube.com/watch?v=jNQXAC9IVRw',
                'description' => 'Wawancara eksklusif dengan pakar perkotaan terkemuka',
            ],
        ];

        foreach ($videos as $item) {
            Video::create($item);
        }
    }
}