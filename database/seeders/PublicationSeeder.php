<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Publication;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Carbon\Carbon;

class PublicationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil kategori publication untuk dihubungkan
        $researchCategory = Category::where('name', 'Research Papers')
            ->where('type', 'publication')
            ->first();
            
        $reportsCategory = Category::where('name', 'Reports')
            ->where('type', 'publication')
            ->first();
            
        $articlesCategory = Category::where('name', 'Articles')
            ->where('type', 'publication')
            ->first();
            
        // Ambil subkategori
        $scientificResearchCategory = Category::where('name', 'Scientific Research')
            ->where('type', 'publication')
            ->first();
            
        $annualReportsCategory = Category::where('name', 'Annual Reports')
            ->where('type', 'publication')
            ->first();

        $publications = [
            [
                'title' => 'Urban Planning in Modern Cities: A Comprehensive Study',
                'description' => 'A comprehensive research study analyzing urban planning strategies for modern metropolitan areas, focusing on sustainability, technology integration, and community resilience. This 150-page report includes case studies from 20 major cities worldwide.',
                'publication_date' => now()->subMonths(3),
                'pages' => 150,
                'pdf_file' => 'publications/urban-planning-modern-cities-2024.pdf',
                'pdf_name' => 'Urban Planning in Modern Cities - Full Report 2024',
                'image_url' => 'https://example.com/images/urban-planning-report.jpg',
                'image_name' => 'Urban Planning Research Publication Cover',
                'image_keywords' => 'urban planning, modern cities, research report, publication cover, city planning',
                'news_keywords' => 'urban planning research, modern cities study, sustainable urban development, city planning strategies',
                'meta_description' => 'Comprehensive 150-page research study on urban planning strategies for modern metropolitan areas with case studies from 20 major cities worldwide.',
                'category_id' => $researchCategory ? $researchCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'published',
                'download_count' => 245,
            ],
            [
                'title' => 'Sustainable Development Goals: Urban Implementation Analysis',
                'description' => 'Detailed analysis of Sustainable Development Goals (SDG) implementation in urban environments across Southeast Asia. This report evaluates progress, challenges, and best practices for achieving SDGs in rapidly urbanizing regions.',
                'publication_date' => now()->subMonths(2),
                'pages' => 95,
                'pdf_file' => 'publications/sdg-urban-implementation-2024.pdf',
                'pdf_name' => 'SDG Urban Implementation Analysis - 2024 Edition',
                'image_url' => 'https://example.com/images/sdg-report.jpg',
                'image_name' => 'SDG Implementation Analysis Report Cover',
                'image_keywords' => 'SDG, sustainable development, urban implementation, analysis report, sustainability goals',
                'news_keywords' => 'SDG urban implementation, sustainable development analysis, urban sustainability report, SDG progress',
                'meta_description' => 'Analysis of Sustainable Development Goals implementation in urban environments across Southeast Asia with evaluation of progress and best practices.',
                'category_id' => $reportsCategory ? $reportsCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'published',
                'download_count' => 178,
            ],
            [
                'title' => 'Community Engagement Methods for Urban Development Projects',
                'description' => 'A practical guide to effective techniques and methodologies for community participation in urban development projects. This publication provides frameworks, tools, and case studies for successful community engagement.',
                'publication_date' => now()->subMonths(1),
                'pages' => 120,
                'pdf_file' => 'publications/community-engagement-methods-2024.pdf',
                'pdf_name' => 'Community Engagement Methods Handbook 2024',
                'image_url' => 'https://example.com/images/community-engagement-guide.jpg',
                'image_name' => 'Community Engagement Methods Handbook Cover',
                'image_keywords' => 'community engagement, urban development, participation methods, handbook, guide',
                'news_keywords' => 'community engagement methods, urban project participation, public engagement guide, community development',
                'meta_description' => 'Practical guide to effective community engagement techniques and methodologies for urban development projects with frameworks and case studies.',
                'category_id' => $articlesCategory ? $articlesCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'published',
                'download_count' => 312,
            ],
            [
                'title' => 'Global Urban Sustainability Index 2024',
                'description' => 'Annual report analyzing urban sustainability performance of 100 major cities worldwide based on environmental, social, and economic indicators. Includes rankings, trends analysis, and policy recommendations.',
                'publication_date' => now()->subDays(15),
                'pages' => 200,
                'pdf_file' => 'publications/urban-sustainability-index-2024.pdf',
                'pdf_name' => 'Global Urban Sustainability Index 2024 Report',
                'image_url' => 'https://example.com/images/sustainability-index.jpg',
                'image_name' => 'Urban Sustainability Index Report Cover 2024',
                'image_keywords' => 'sustainability index, urban rankings, global cities, sustainability report, annual report',
                'news_keywords' => 'urban sustainability index, global city rankings, sustainability report 2024, city performance analysis',
                'meta_description' => 'Annual report analyzing urban sustainability performance of 100 major cities worldwide with rankings and policy recommendations.',
                'category_id' => $annualReportsCategory ? $annualReportsCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'published',
                'download_count' => 421,
            ],
            [
                'title' => 'Smart City Technologies: Impact Assessment Framework',
                'description' => 'Scientific research paper presenting a comprehensive framework for assessing the impact of smart city technologies on urban quality of life, efficiency, and sustainability.',
                'publication_date' => now()->subDays(30),
                'pages' => 65,
                'pdf_file' => 'publications/smart-city-impact-framework.pdf',
                'pdf_name' => 'Smart City Technologies Impact Assessment Framework',
                'image_url' => 'https://example.com/images/smart-city-research.jpg',
                'image_name' => 'Smart City Research Paper Cover',
                'image_keywords' => 'smart city, impact assessment, research paper, scientific study, technology evaluation',
                'news_keywords' => 'smart city impact assessment, technology evaluation framework, urban tech research, scientific urban studies',
                'meta_description' => 'Scientific research paper presenting a framework for assessing smart city technologies impact on urban quality of life and sustainability.',
                'category_id' => $scientificResearchCategory ? $scientificResearchCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'published',
                'download_count' => 189,
            ],
            [
                'title' => 'The Future of Urban Mobility: External Research Paper',
                'description' => 'External research paper on emerging trends in urban mobility, including autonomous vehicles, micromobility, and integrated transport systems. Published by International Urban Research Institute.',
                'publication_date' => now()->subDays(10),
                'pages' => 85,
                'pdf_file' => null,
                'pdf_name' => null,
                'image_url' => 'https://example.com/images/urban-mobility-external.jpg',
                'image_name' => 'External Urban Mobility Research',
                'image_keywords' => 'urban mobility, external research, future transport, mobility trends, external publication',
                'news_keywords' => 'urban mobility research, external study, future transport systems, mobility innovations',
                'meta_description' => 'External research paper on emerging trends in urban mobility including autonomous vehicles and integrated transport systems.',
                'category_id' => $researchCategory ? $researchCategory->id : null,
                'is_external' => true,
                'external_url' => 'https://example.com/publications/urban-mobility-future',
                'status' => 'published',
                'download_count' => 0,
            ],
            [
                'title' => 'Urban Resilience in Climate Change Era',
                'description' => 'Draft report analyzing strategies for building urban resilience against climate change impacts. Includes vulnerability assessments and adaptation frameworks for coastal and inland cities.',
                'publication_date' => now()->addDays(20),
                'pages' => 110,
                'pdf_file' => 'publications/urban-resilience-draft.pdf',
                'pdf_name' => 'Urban Resilience in Climate Change Era - Draft Report',
                'image_url' => 'https://example.com/images/urban-resilience-draft.jpg',
                'image_name' => 'Urban Resilience Draft Report Cover',
                'image_keywords' => 'urban resilience, climate change, draft report, adaptation strategies, vulnerability assessment',
                'news_keywords' => 'urban resilience climate change, adaptation strategies draft, resilience planning report',
                'meta_description' => 'Draft report on strategies for building urban resilience against climate change impacts with vulnerability assessments and adaptation frameworks.',
                'category_id' => $reportsCategory ? $reportsCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'draft',
                'download_count' => 0,
            ],
            [
                'title' => 'Historical Urban Development Patterns: Archived Study',
                'description' => 'Archived historical study of urban development patterns in Southeast Asian cities from 1950-2000. This research provides insights into historical urban growth and transformation processes.',
                'publication_date' => now()->subYears(2),
                'pages' => 180,
                'pdf_file' => 'publications/historical-urban-patterns-2022.pdf',
                'pdf_name' => 'Historical Urban Development Patterns - 2022 Study',
                'image_url' => 'https://example.com/images/historical-study.jpg',
                'image_name' => 'Historical Urban Development Study Cover',
                'image_keywords' => 'historical study, urban development patterns, archived research, historical analysis, urban history',
                'news_keywords' => 'historical urban development, archived urban study, historical patterns analysis, urban history research',
                'meta_description' => 'Archived historical study analyzing urban development patterns in Southeast Asian cities from 1950-2000 with insights into urban transformation.',
                'category_id' => $researchCategory ? $researchCategory->id : null,
                'is_external' => false,
                'external_url' => null,
                'status' => 'archived',
                'download_count' => 156,
            ],
        ];

        foreach ($publications as $item) {
            // Generate slug dari title
            $slug = Str::slug($item['title']);
            
            // Cek apakah slug sudah ada, tambahkan timestamp jika perlu
            if (Publication::where('slug', $slug)->exists()) {
                $slug = $slug . '-' . time();
            }
            
            Publication::create(array_merge($item, ['slug' => $slug]));
        }

        $this->command->info('✅ Publications seeded successfully!');
        $this->command->info('Total publications: ' . Publication::count());
        $this->command->info('Published: ' . Publication::where('status', 'published')->count());
        $this->command->info('Draft: ' . Publication::where('status', 'draft')->count());
        $this->command->info('Archived: ' . Publication::where('status', 'archived')->count());
        $this->command->info('External: ' . Publication::where('is_external', true)->count());
        $this->command->info('Total downloads: ' . Publication::sum('download_count'));
    }
}