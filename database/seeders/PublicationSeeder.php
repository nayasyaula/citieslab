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
                'is_external' => false,
                'is_published' => true
            ],
            [
                'title' => 'Sustainable Development Goals',
                'description' => 'Analysis of SDG implementation in urban environments.',
                'is_external' => true,
                'external_url' => 'https://example.com/publication1',
                'is_published' => true
            ],
            [
                'title' => 'Community Engagement Methods',
                'description' => 'Effective techniques for community participation in urban projects.',
                'is_external' => false,
                'is_published' => true
            ]
        ];

        foreach ($publications as $publication) {
            Publication::create($publication);
        }
    }
}