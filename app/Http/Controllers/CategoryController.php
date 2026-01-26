<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::with('children')
            ->whereNull('parent_id')
            ->orderBy('order')
            ->get();

        return view('auth.category.index', compact('categories'));
    }

    // Controller
    public function create()
    {
        $defaultOrder = Category::max('order') + 1;

        // Get all parent categories grouped by type
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('type')
            ->orderBy('order')
            ->get();

        // Group parent categories by type for JavaScript
        $parentCategoriesByType = Category::whereNull('parent_id')
            ->withCount('children')
            ->get()
            ->groupBy('type')
            ->toArray();

        return view('auth.category.create', compact(
            'defaultOrder',
            'parentCategories',
            'parentCategoriesByType'
        ));
    }

    // Controller edit method
    public function edit($type, Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('type', $type)
            ->orderBy('order')
            ->get();

        // Group parent categories by type for JavaScript
        $parentCategoriesByType = Category::whereNull('parent_id')
            ->withCount('children')
            ->get()
            ->groupBy('type')
            ->toArray();

        return view('auth.category.edit', compact(
            'type',
            'category',
            'parentCategories',
            'parentCategoriesByType'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:news,publication,event,video,gallery',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'integer|min:0'
        ]);

        Category::create($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Category created successfully.');
    }

    public function update(Request $request, Category $category)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'type' => 'required|in:news,publication,event,video,gallery',
            'parent_id' => 'nullable|exists:categories,id',
            'order' => 'integer|min:0'
        ]);

        // Prevent circular reference (category cannot be parent of itself)
        if ($validated['parent_id'] == $category->id) {
            return back()->withErrors(['parent_id' => 'Category cannot be parent of itself']);
        }

        // Prevent setting child as parent
        if ($category->children()->where('id', $validated['parent_id'])->exists()) {
            return back()->withErrors(['parent_id' => 'Cannot set a sub-category as parent']);
        }

        $category->update($validated);

        return redirect()->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

public function destroy($type, Category $category)
{
    // Check if category is being used and get the count
    $contentCount = 0;
    $contentType = '';
    
    switch ($category->type) {
        case 'news':
            $contentCount = $category->news()->count();
            $contentType = 'news articles';
            break;
        case 'event':
            $contentCount = $category->events()->count();
            $contentType = 'events';
            break;
        case 'publication':
            $contentCount = $category->publications()->count();
            $contentType = 'publications';
            break;
        case 'video':
            $contentCount = $category->videos()->count();
            $contentType = 'videos';
            break;
        case 'gallery':
            $contentCount = $category->galleries()->count();
            $contentType = 'galleries';
            break;
    }
    
    if ($contentCount > 0) {
        return redirect()->route('categories.index', $type)
            ->with('error', "Cannot delete category. It is currently used by $contentCount $contentType.");
    }

    // Delete children first (cascade)
    $category->children()->delete();

    // Delete the category
    $category->delete();

    return redirect()->route('categories.index', $type)
        ->with('success', 'Category deleted successfully');
}

    /**
     * Check if category is being used by any content
     */
    private function isCategoryInUse(Category $category)
    {
        // List of models that might use categories
        $models = [
            'news' => \App\Models\News::class,
            'publications' => \App\Models\Publication::class,
            'events' => \App\Models\Event::class,
            'galleries' => \App\Models\Gallery::class,
        ];

        if (isset($models[$category->type])) {
            $modelClass = $models[$category->type];
            return $modelClass::where('category_id', $category->id)->exists();
        }

        return false;
    }
}
