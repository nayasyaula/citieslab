<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Nonaktifkan foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        
        // Hapus data lama jika ada
        Category::truncate();
        
        // Aktifkan kembali foreign key checks
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Data kategori untuk News
        $this->createNewsCategories();
        
        // Data kategori untuk Publications
        $this->createPublicationCategories();
        
        // Data kategori untuk Events
        $this->createEventCategories();
        
        // Data kategori untuk Videos
        $this->createVideoCategories();
        
        // Data kategori untuk Gallery
        $this->createGalleryCategories();
        
        $this->command->info('✅ Categories seeded successfully!');
        $this->command->info('Total categories: ' . Category::count());
    }
    
    /**
     * Create News Categories
     */
    private function createNewsCategories(): void
    {
        $newsCategories = [
            // Main Categories
            'Politics' => [
                'National',
                'International',
                'Local Government'
            ],
            'Technology' => [
                'Software',
                'Hardware',
                'AI & Machine Learning'
            ],
            'Business' => [
                'Finance',
                'Market',
                'Startups'
            ],
            'Sports' => [
                'Football',
                'Basketball',
                'Other Sports'
            ],
            'Entertainment' => [
                'Movies',
                'Music',
                'TV Shows'
            ]
        ];
        
        $this->createCategoriesByType('news', $newsCategories);
    }
    
    /**
     * Create Publication Categories
     */
    private function createPublicationCategories(): void
    {
        $publicationCategories = [
            // Main Categories
            'Research Papers' => [
                'Scientific Research',
                'Academic Journals'
            ],
            'Reports' => [
                'Annual Reports',
                'Market Analysis'
            ],
            'Articles' => [
                'Opinion Pieces',
                'Feature Stories'
            ]
        ];
        
        $this->createCategoriesByType('publication', $publicationCategories);
    }
    
    /**
     * Create Event Categories
     */
    private function createEventCategories(): void
    {
        $eventCategories = [
            // Main Categories
            'Conferences' => [
                'Tech Conferences',
                'Business Conferences'
            ],
            'Workshops' => [
                'Training Workshops',
                'Hands-on Workshops'
            ],
            'Seminars' => [
                'Educational Seminars',
                'Webinars'
            ]
        ];
        
        $this->createCategoriesByType('event', $eventCategories);
    }
    
    /**
     * Create Video Categories
     */
    private function createVideoCategories(): void
    {
        $videoCategories = [
            // Main Categories
            'Tutorials' => [
                'How-to Guides',
                'Beginner Tutorials'
            ],
            'Interviews' => [
                'Expert Interviews',
                'Panel Discussions'
            ],
            'Presentations' => [
                'Conference Recordings',
                'Lecture Videos'
            ]
        ];
        
        $this->createCategoriesByType('video', $videoCategories);
    }
    
    /**
     * Create Gallery Categories
     */
    private function createGalleryCategories(): void
    {
        $galleryCategories = [
            // Main Categories
            'Events Photos' => [
                'Conference Photos',
                'Workshop Photos'
            ],
            'Team Photos' => [
                'Staff Portraits',
                'Team Activities'
            ],
            'Project Photos' => [
                'Project Documentation',
                'Progress Photos'
            ],
            'Product Photos' => [
                'Product Shots',
                'Detail Shots'
            ]
        ];
        
        $this->createCategoriesByType('gallery', $galleryCategories);
    }
    
    /**
     * Create categories with subcategories for a specific type
     */
    private function createCategoriesByType(string $type, array $categories): void
    {
        $order = 0;
        
        foreach ($categories as $mainCategory => $subcategories) {
            $order++;
            
            // Create main category
            $mainCat = Category::create([
                'name' => $mainCategory,
                'type' => $type,
                'parent_id' => null,
                'order' => $order,
            ]);
            
            $this->command->info("📁 Created {$type} category: {$mainCategory}");
            
            // Create subcategories
            $subOrder = 0;
            foreach ($subcategories as $subcategory) {
                $subOrder++;
                
                Category::create([
                    'name' => $subcategory,
                    'type' => $type,
                    'parent_id' => $mainCat->id,
                    'order' => $subOrder,
                ]);
            }
        }
    }
}