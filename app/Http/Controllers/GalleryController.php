<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    /**
     * Display a listing of the gallery items.
     */
    public function index()
    {
        $galleryItems = Gallery::items()->get();
        return view('auth.gallery.index', compact('galleryItems'));
    }

    public function show()
    {
        $galleryHero = Hero::where('page', 'gallery')->first();

        $galleryItems = Gallery::items()
            ->active()
            ->orderBy('order')
            ->get();

        return view('gallery', compact('galleryItems', 'galleryHero'));
    }

    /**
     * Show the form for creating a new gallery item.
     */
    public function create()
    {
        $nextOrder = Gallery::max('order') + 1;
        return view('auth.gallery.create', compact('nextOrder'));
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'image' => 'required|image|max:5120', // 5MB
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        $imagePath = $request->file('image')->store('gallery', 'public');

        Gallery::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_url' => $imagePath,
            'order' => $request->order ?? Gallery::max('order') + 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery item created successfully.');
    }

    /**
     * Show the form for editing the specified gallery item.
     */
    public function edit($id)
    {
        $galleryItem = Gallery::findOrFail($id);
        return view('auth.gallery.edit', compact('galleryItem'));
    }

    /**
     * Update the specified gallery item.
     */
    public function update(Request $request, $id)
    {
        $galleryItem = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($galleryItem->image_url) {
                Storage::disk('public')->delete($galleryItem->image_url);
            }

            $imagePath = $request->file('image')->store('gallery', 'public');
            $galleryItem->image_url = $imagePath;
        }

        $galleryItem->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'order' => $request->order ?? $galleryItem->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery item updated successfully.');
    }

    /**
     * Remove the specified gallery item.
     */
    public function destroy($id)
    {
        $galleryItem = Gallery::findOrFail($id);

        if ($galleryItem->image_url) {
            Storage::disk('public')->delete($galleryItem->image_url);
        }

        $galleryItem->delete();

        return redirect()->route('gallery.index')
            ->with('success', 'Gallery item deleted successfully.');
    }

    /**
     * Toggle the status of a gallery item.
     */
    public function toggleStatus($id)
    {
        $galleryItem = Gallery::findOrFail($id);

        $galleryItem->update([
            'is_active' => !$galleryItem->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $galleryItem->is_active
        ]);
    }

}
