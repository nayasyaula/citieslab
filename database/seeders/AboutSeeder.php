<?php

namespace Database\Seeders;

use App\Models\About;
use Illuminate\Database\Seeder;

class AboutSeeder extends Seeder
{
    public function run()
    {
        // Introduction
        About::create([
            'section' => 'introduction',
            'title' => 'Who We Are',
            'content' => "Citieslab is a unique entity that evokes the critical thinking of urban planning to provide practical and creative solutions for the many urban challenges faced by today's cities.\n\nThe practice provides practical solutions and inspiration that shall expose people to new and creative ideas and solutions to solve or mitigate urban problems.",
            'order' => 2,
            'is_active' => true,
        ]);

        // Core Activities
        $activities = [
            [
                'section' => 'activities',
                'title' => 'Joint Cooperation with IAP',
                'content' => 'Collaboration in the field survey and design of the Indonesia Most Livable City Index (MLCI)',
                'icon' => 'shield-check',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'activities',
                'title' => 'Research Work',
                'content' => 'Comprehensive research around livability, urban issues, urbanization and urban living',
                'icon' => 'building',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'activities',
                'title' => 'Capacity Building & Workshops',
                'content' => 'Planning workshops and capacity building programs for private enterprises as well as public institutions',
                'icon' => 'book-open',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'section' => 'activities',
                'title' => 'Community Programs',
                'content' => 'Exhibition, public participation program, field trip and visits, and sister city programs',
                'icon' => 'users',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($activities as $activity) {
            About::create($activity);
        }

        // Foundation
        About::create([
            'section' => 'foundation',
            'title' => 'Collaboration & Foundation',
            'content' => "Citieslab is a collaboration effort between leading Indonesian and International experts in the field of urban & regional planning, urban design and development. Our Advisors and Fellow are leading thought leaders in the field.\n\nCitieslab was established in 2017 by Principals and Founders of Nusantara Urban Advisory (NUA) Dr. Hendricus Andy Simarmata and Adriadi Dimastanto to increase the capacity of planners within NUA.\n\nIn the past year CitiesLab expanded its services to the urban surveys and researches, public engagement, capacity building, workshops, education events, etc. The daily operation of Cities Lab is managed by Dayinta Pinasthika.",
            'order' => 5,
            'is_active' => true,
        ]);
    }
}