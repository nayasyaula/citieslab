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
    
    public function create()
    {
        $parentCategories = Category::whereNull('parent_id')
            ->orderBy('order')
            ->get();
            
        return view('auth.category.create', compact('parentCategories'));
    }
    
    public function edit(Category $category)
    {
        $parentCategories = Category::whereNull('parent_id')
            ->where('id', '!=', $category->id)
            ->orderBy('order')
            ->get();
            
        return view('auth.category.edit', compact('category', 'parentCategories'));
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
    
    public function destroy(Category $category)
    {
        // Check if category is being used
        if ($this->isCategoryInUse($category)) {
            return redirect()->route('categories.index')
                ->with('error', 'Cannot delete category that is in use');
        }
        
        // Delete children first (cascade)
        $category->children()->delete();
        
        // Delete the category
        $category->delete();
        
        return redirect()->route('categories.index')
            ->with('success', 'Category deleted successfully.');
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
            'videos' => \App\Models\Video::class,
            'galleries' => \App\Models\Gallery::class,
        ];
        
        if (isset($models[$category->type])) {
            $modelClass = $models[$category->type];
            return $modelClass::where('category_id', $category->id)->exists();
        }
        
        return false;
    }
}