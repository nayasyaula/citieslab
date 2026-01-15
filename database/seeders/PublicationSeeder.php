<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Publication;

class PublicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $publications = [
            [
                'title' => 'Urban Planning in Modern Cities',
                'description' => 'A comprehensive study on urban planning strategies for modern metropolitan areas.',
                'badge_text' => 'New',
                'is_external' => false,
                'is_published' => true
            ],
            [
                'title' => 'Sustainable Development Goals',
                'description' => 'Analysis of SDG implementation in urban environments.',
                'badge_text' => 'Research',
                'is_external' => true,
                'external_url' => 'https://example.com/publication1',
                'is_published' => true
            ],
            [
                'title' => 'Community Engagement Methods',
                'description' => 'Effective techniques for community participation in urban projects.',
                'badge_text' => 'Featured',
                'is_external' => false,
                'is_published' => true
            ]
        ];

        foreach ($publications as $publication) {
            Publication::create($publication);
        }
    }
}