<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\Category;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class GalleryController extends Controller
{
    /**
     * Display a listing of the gallery items.
     */
    public function index()
    {
        $galleryItems = Gallery::with('category')
            ->orderBy('order')
            ->get();

        $categories = Category::where('type', 'gallery')->get();

        return view('auth.gallery.index', compact('galleryItems', 'categories'));
    }

    public function show()
    {
        $galleryHero = Hero::where('page', 'gallery')->first();

        $galleryItems = Gallery::items()
            ->with('category')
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
        $categories = Category::where('type', 'gallery')->get();
        return view('auth.gallery.create', compact('nextOrder', 'categories'));
    }

    /**
     * Store a newly created gallery item.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'required|image|max:5120', // 5MB
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
            'alt_text' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        // Upload gambar dengan nama custom
        $file = $request->file('image');
        $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        $extension = $file->getClientOriginalExtension();

        // Nama file custom atau default
        $customName = $request->image_name
            ? Str::slug($request->image_name) . '.' . $extension
            : Str::slug($request->title) . '-' . time() . '.' . $extension;

        $imagePath = $file->storeAs('gallery', $customName, 'public');

        // Generate keywords otomatis dari judul jika kosong
        $keywords = $request->image_keywords;
        if (!$keywords && $request->title) {
            $keywords = $this->generateKeywords($request->title, $request->subtitle);
        }

        // Generate alt text otomatis jika kosong
        $altText = $request->alt_text;
        if (!$altText) {
            $altText = $request->title . ($request->subtitle ? ' - ' . $request->subtitle : '');
        }

        Gallery::create([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_url' => $imagePath,
            'image_name' => $request->image_name ?: $originalName,
            'image_keywords' => $keywords,
            'description' => $request->description,
            'alt_text' => $altText,
            'category_id' => $request->category_id,
            'order' => $request->order ?? Gallery::max('order') + 1,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('auth.gallery.index')
            ->with('success', 'Gallery item created successfully.');
    }

    /**
     * Show the form for editing the specified gallery item.
     */
    public function edit($id)
    {
        $galleryItem = Gallery::findOrFail($id);
        $categories = Category::where('type', 'gallery')->get();
        return view('auth.gallery.edit', compact('galleryItem', 'categories'));
    }

    /**
     * Update the specified gallery item.
     */
    public function update(Request $request, $id)
    {
        $galleryItem = Gallery::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'image' => 'nullable|image|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'description' => 'nullable|string|max:500',
            'alt_text' => 'nullable|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'order' => 'nullable|integer',
            'is_active' => 'nullable|boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($galleryItem->image_url) {
                Storage::disk('public')->delete($galleryItem->image_url);
            }

            // Upload gambar baru dengan nama custom
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('gallery', $customName, 'public');
            $galleryItem->image_url = $imagePath;
        }

        // Update image name if changed
        if ($request->has('image_name') && $request->image_name !== $galleryItem->image_name) {
            $galleryItem->image_name = $request->image_name;

            // Jika ada file gambar, rename file
            if ($galleryItem->image_url && $request->hasFile('image') === false) {
                $oldPath = $galleryItem->image_url;
                $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                $newFileName = Str::slug($request->image_name) . '.' . $extension;
                $newPath = 'gallery/' . $newFileName;

                Storage::disk('public')->move($oldPath, $newPath);
                $galleryItem->image_url = $newPath;
            }
        }

        // Generate keywords otomatis jika kosong
        $keywords = $request->image_keywords;
        if (!$keywords && $request->title) {
            $keywords = $this->generateKeywords($request->title, $request->subtitle);
        }

        // Generate alt text otomatis jika kosong
        $altText = $request->alt_text;
        if (!$altText) {
            $altText = $request->title . ($request->subtitle ? ' - ' . $request->subtitle : '');
        }

        $galleryItem->update([
            'title' => $request->title,
            'subtitle' => $request->subtitle,
            'image_name' => $request->image_name ?: $galleryItem->image_name,
            'image_keywords' => $keywords,
            'description' => $request->description,
            'alt_text' => $altText,
            'category_id' => $request->category_id,
            'order' => $request->order ?? $galleryItem->order,
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()->route('admin.gallery.index')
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

    /**
     * Generate keywords from title and subtitle
     */
    private function generateKeywords($title, $subtitle = null)
    {
        $keywords = [];

        // Tambahkan kata dari judul
        $titleWords = preg_split('/\s+/', strtolower($title));
        $keywords = array_merge($keywords, array_slice($titleWords, 0, 5));

        // Tambahkan kata dari subtitle jika ada
        if ($subtitle) {
            $subtitleWords = preg_split('/\s+/', strtolower($subtitle));
            $keywords = array_merge($keywords, array_slice($subtitleWords, 0, 3));
        }

        // Hapus duplikat dan join dengan koma
        $keywords = array_unique($keywords);
        return implode(',', $keywords);
    }

    /**
     * Rename image file
     */
    public function renameImage(Request $request, $id)
    {
        $request->validate([
            'new_name' => 'required|string|max:255'
        ]);

        $galleryItem = Gallery::findOrFail($id);

        if (!$galleryItem->image_url) {
            return response()->json([
                'success' => false,
                'message' => 'No image to rename'
            ]);
        }

        $oldPath = $galleryItem->image_url;
        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
        $newFileName = Str::slug($request->new_name) . '.' . $extension;
        $newPath = 'gallery/' . $newFileName;

        try {
            Storage::disk('public')->move($oldPath, $newPath);

            $galleryItem->update([
                'image_url' => $newPath,
                'image_name' => $request->new_name
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Image renamed successfully',
                'new_url' => asset('storage/' . $newPath)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to rename image: ' . $e->getMessage()
            ]);
        }
    }
}
