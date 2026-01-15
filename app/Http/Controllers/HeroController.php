<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class HeroController extends Controller
{
    /**
     * Page configurations
     */
    protected $pages = [
        'about' => [
            'name' => 'About',
            'default_title' => 'ABOUT CITIESLAB',
            'default_subtitle' => 'Critical Thinking for Urban Issues - Practical Solutions for Modern Cities',
        ],
        'publications' => [
            'name' => 'Publications',
            'default_title' => 'PUBLICATIONS',
            'default_subtitle' => 'Research, Insights, and Thought Leadership in Urban Planning',
        ],
        'news' => [
            'name' => 'News',
            'default_title' => 'NEWS & EVENTS',
            'default_subtitle' => 'Stay Updated with the Latest Urban Planning Insights, Research, and Activities from CitiesLab',
        ],
        'gallery' => [
            'name' => 'Gallery',
            'default_title' => 'GALLERY',
            'default_subtitle' => 'Visual Stories of Urban Innovation and Community Engagement',
        ],
        'contact' => [
            'name' => 'Contact',
            'default_title' => 'CONTACT US',
            'default_subtitle' => 'Get in touch with our team for inquiries and collaborations',
        ],
    ];

    /**
     * Show form to edit hero for a specific page
     */
    public function edit(string $page)
    {
        // Validate page parameter
        if (!array_key_exists($page, $this->pages)) {
            abort(404, 'Page not found');
        }

        $pageConfig = $this->pages[$page];

        $hero = Hero::firstOrCreate(
            ['page' => $page],
            [
                'title' => $pageConfig['default_title'],
                'subtitle' => $pageConfig['default_subtitle'],
            ]
        );

        return view('auth.hero.edit', compact('hero', 'page', 'pageConfig'));
    }

    /**
     * Update hero for a specific page
     */

    public function update(Request $request, string $page)
    {
        // Validate page parameter
        if (!array_key_exists($page, $this->pages)) {
            abort(404, 'Page not found');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        $hero = Hero::where('page', $page)->firstOrFail();

        // Handle image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            $oldImagePath = $hero->getImagePath();
            if ($oldImagePath) {
                $oldFullPath = public_path('storage/' . $oldImagePath);
                if (file_exists($oldFullPath)) {
                    unlink($oldFullPath);
                }
            }

            // Generate unique filename
            $filename = $page . '_hero_' . time() . '_' .
                uniqid() . '.' . $request->file('image')->getClientOriginalExtension();

            // Store directly to public/storage/heroes
            $destinationPath = public_path('storage/heroes');

            // Create directory if not exists
            if (!file_exists($destinationPath)) {
                mkdir($destinationPath, 0755, true);
            }

            $request->file('image')->move($destinationPath, $filename);

            // Save relative path
            $validated['image_url'] = 'heroes/' . $filename;
        } elseif ($request->has('remove_image')) {
            // Remove image
            $oldImagePath = $hero->getImagePath();
            if ($oldImagePath) {
                $oldFullPath = public_path('storage/' . $oldImagePath);
                if (file_exists($oldFullPath)) {
                    unlink($oldFullPath);
                }
            }
            $validated['image_url'] = null;
        }

        $hero->update($validated);

        return redirect()
            ->route('admin.hero.index')
            ->with('success', $this->pages[$page]['name'] . ' hero section updated successfully!');
    }

    /**
     * Show all heroes in a list
     */
    public function index()
    {
        $heroes = Hero::orderBy('page')->get();

        // Ensure all pages exist
        foreach ($this->pages as $page => $config) {
            if (!$heroes->where('page', $page)->first()) {
                Hero::create([
                    'page' => $page,
                    'title' => $config['default_title'],
                    'subtitle' => $config['default_subtitle'],
                ]);
            }
        }

        $heroes = Hero::orderBy('page')->get();

        return view('auth.hero.index', compact('heroes'));
    }

    /**
     * Helper to get page display name
     */
    public function getPageName(string $page): string
    {
        return $this->pages[$page]['name'] ?? ucfirst($page);
    }

    /**
     * Get all available pages
     */
    public function getPages(): array
    {
        return array_keys($this->pages);
    }
}
