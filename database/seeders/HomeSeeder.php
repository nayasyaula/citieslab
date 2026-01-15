<?php

namespace Database\Seeders;

use App\Models\Home;
use Illuminate\Database\Seeder;

class HomeSeeder extends Seeder
{
    public function run()
    {
        // Hero Slider Content
        $heroSlides = [
            [
                'section' => 'hero_slider',
                'key' => 'slide_1',
                'title' => 'KNOWLEDGE SHARING',
                'description' => 'We create a space to discuss the latest urban issues and share different perspectives.',
                'image_url' => 'hero-slides/slide1.jpg',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'hero_slider',
                'key' => 'slide_2',
                'title' => 'CAPACITY BUILDING',
                'description' => 'We provide training and planning workshops for private enterprises as well as public institutions.',
                'image_url' => 'hero-slides/slide2.jpg',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'hero_slider',
                'key' => 'slide_3',
                'title' => 'CITIESTALK',
                'description' => 'We conduct urban research and analysis primarily focusing on Livability, Urbanization, and Urban Living.',
                'image_url' => 'hero-slides/slide3.jpg',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        // Features Section
        $features = [
            [
                'section' => 'features',
                'key' => 'section_title',
                'title' => 'CRITICAL THINKING FOR URBAN ISSUES',
                'description' => 'Citieslab is a unique entity that evokes the critical thinking of urban planning to provide practical and creative solutions for the many urban challenges faced by today\'s cities. The practice provides practical solutions and inspiration that shall expose people to new and creative ideas and solutions to solve or mitigate urban problems.',
                'order' => 1,
                'is_active' => true,
            ],
        ];

        // Quick Links
        $quickLinks = [
            [
                'section' => 'quick_links',
                'key' => 'publications',
                'title' => 'PUBLICATIONS',
                'description' => 'Explore our research papers, articles, and publications on urban planning and development.',
                'link_text' => 'View Publications',
                'link_url' => '#',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'section' => 'quick_links',
                'key' => 'news_events',
                'title' => 'NEWS & EVENTS',
                'description' => 'Stay updated with our latest news, upcoming events, and community activities.',
                'link_text' => 'View Updates',
                'link_url' => '#',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'section' => 'quick_links',
                'key' => 'gallery',
                'title' => 'GALLERY',
                'description' => 'Browse through our visual collection of projects, events, and urban planning initiatives.',
                'link_text' => 'View Gallery',
                'link_url' => '#',
                'order' => 3,
                'is_active' => true,
            ],
        ];

        // Insert all content
        foreach (array_merge($heroSlides, $features, $quickLinks) as $content) {
            Home::create($content);
        }
    }
}