<?php

namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class HomeController extends Controller
{
    public function show()
    {
        $heroSlides = Home::bySection('hero_slider')->active()->orderBy('order')->get();
        $features = Home::bySection('features')->active()->orderBy('order')->get();
        $quickLinks = Home::bySection('quick_links')->active()->orderBy('order')->get();

        return view('home', compact('heroSlides', 'features', 'quickLinks'));
    }

    // Menampilkan form edit konten
    public function edit()
    {
        $heroSlides = Home::bySection('hero_slider')->orderBy('order')->get();
        $features = Home::bySection('features')->orderBy('order')->get();
        $quickLinks = Home::bySection('quick_links')->orderBy('order')->get();

        return view('auth.home', compact('heroSlides', 'features', 'quickLinks'));
    }

    // Update konten (batch update dari form lama)
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Features validation
            'features.*.title' => 'nullable|string|max:255',
            'features.*.description' => 'nullable|string',
        ]);

        try {
            // Process Hero Slides
            if ($request->has('hero_slides')) {
                foreach ($request->hero_slides as $id => $data) {
                    $home = Home::find($id);
                    if ($home) {
                        $home->title = $data['title'] ?? $home->title;
                        $home->description = $data['description'] ?? $home->description;

                        if ($request->hasFile("hero_slides.{$id}.image")) {
                            // Delete old image if exists
                            if ($home->image_url && Storage::exists('public/' . $home->image_url)) {
                                Storage::delete('public/' . $home->image_url);
                            }
                            // Save new image
                            $imagePath = $request->file("hero_slides.{$id}.image")->store('hero-slides', 'public');
                            $home->image_url = $imagePath;
                        }

                        $home->save();
                    }
                }
            }

            // Process Features
            if ($request->has('features')) {
                foreach ($request->features as $id => $data) {
                    $home = Home::find($id);
                    if ($home) {
                        $home->title = $data['title'] ?? $home->title;
                        $home->description = $data['description'] ?? $home->description;
                        $home->save();
                    }
                }
            }

            // Process Quick Links
            if ($request->has('quick_links')) {
                foreach ($request->quick_links as $id => $data) {
                    $home = Home::find($id);
                    if ($home) {
                        $home->title = $data['title'] ?? $home->title;
                        $home->description = $data['description'] ?? $home->description;
                        $home->link_text = $data['link_text'] ?? $home->link_text;
                        $home->link_url = $data['link_url'] ?? $home->link_url;
                        $home->save();
                    }
                }
            }

            return redirect()->route('admin.home.edit')
                ->with('success', 'Content updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update content: ' . $e->getMessage());
        }
    }

    // Toggle status item (untuk semua section)
    public function toggleStatus(Request $request, $id)
    {
        try {
            $home = Home::findOrFail($id);
            $home->is_active = !$home->is_active;
            $home->save();

            return response()->json([
                'success' => true,
                'is_active' => $home->is_active,
                'message' => 'Status updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to toggle status: ' . $e->getMessage()
            ], 500);
        }
    }

    // Hapus konten (untuk semua section)
    public function destroy($id)
    {
        try {
            $home = Home::findOrFail($id);

            // Hapus gambar jika ada
            if ($home->image_url && Storage::exists('public/' . $home->image_url)) {
                Storage::delete('public/' . $home->image_url);
            }

            $section = $home->section;
            $home->delete();

            // Update order untuk section yang sama
            $this->reorderSection($section);

            return response()->json([
                'success' => true,
                'message' => 'Content deleted successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete content: ' . $e->getMessage()
            ], 500);
        }
    }

    // Update order untuk semua section
    public function updateOrder(Request $request)
    {
        try {
            $request->validate([
                'items' => 'required|array',
                'items.*.id' => 'required|exists:home,id',
                'items.*.order' => 'required|integer'
            ]);

            foreach ($request->items as $item) {
                Home::where('id', $item['id'])->update(['order' => $item['order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update order: ' . $e->getMessage()
            ], 500);
        }
    }

    // Reorder section setelah delete
    private function reorderSection($section)
    {
        $items = Home::where('section', $section)->orderBy('order')->get();

        foreach ($items as $index => $item) {
            $item->order = $index + 1;
            $item->save();
        }
    }

    // ================= HERO SLIDES SPECIFIC METHODS =================

    // Get single hero slide for modal
    public function getHeroSlide($id)
    {
        $slide = Home::findOrFail($id);

        return response()->json([
            'success' => true,
            'slide' => $slide
        ]);
    }

    // Store new hero slide via modal
    public function storeHeroSlide(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'is_active' => 'boolean'
        ]);

        // Get the next order number for hero_slider section
        $order = Home::where('section', 'hero_slider')->max('order') ?? 0;
        $order++;

        // Store image
        $imagePath = $request->file('image')->store('hero-slider', 'public');

        $slide = Home::create([
            'section' => 'hero_slider',
            'title' => $validated['title'],
            'description' => $validated['description'],
            'image_url' => $imagePath,
            'is_active' => $validated['is_active'] ?? true,
            'order' => $order
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Slide created successfully',
            'slide' => $slide
        ]);
    }

    // Update hero slide via modal
    public function updateHeroSlide(Request $request, $id)
    {
        try {
            // Cari slide berdasarkan ID
            $slide = Home::findOrFail($id);

            // Validasi data untuk SATU slide
            $validated = $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
                'is_active' => 'boolean'
            ]);

            // Update data slide
            $slide->title = $validated['title'];
            $slide->description = $validated['description'];
            $slide->is_active = $request->boolean('is_active');

            // Update image jika ada
            if ($request->hasFile('image')) {
                // Delete old image if exists
                if ($slide->image_url && Storage::exists('public/' . $slide->image_url)) {
                    Storage::delete('public/' . $slide->image_url);
                }

                // Save new image
                $imagePath = $request->file('image')->store('hero-slides', 'public');
                $slide->image_url = $imagePath;
            }

            $slide->save();

            return response()->json([
                'success' => true,
                'message' => 'Slide updated successfully',
                'slide' => $slide
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update slide: ' . $e->getMessage()
            ], 500);
        }
    }

    // Delete hero slide via modal
    public function destroyHeroSlide($id)
    {
        $slide = Home::findOrFail($id);

        // Delete image
        if ($slide->image_url) {
            Storage::disk('public')->delete($slide->image_url);
        }

        $slide->delete();

        // Reorder remaining slides in hero_slider section
        $heroSlides = Home::where('section', 'hero_slider')->orderBy('order')->get();
        foreach ($heroSlides as $index => $slide) {
            $slide->update(['order' => $index + 1]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Slide deleted successfully'
        ]);
    }

    // Toggle hero slide status via modal
    public function toggleHeroSlide($id)
    {
        $slide = Home::findOrFail($id);
        $slide->update([
            'is_active' => !$slide->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $slide->is_active,
            'message' => 'Status updated successfully'
        ]);
    }

    // ================= FEATURES SPECIFIC METHODS =================

    // Toggle feature status
    public function toggleFeature($id)
    {
        $feature = Home::findOrFail($id);
        $feature->update([
            'is_active' => !$feature->is_active
        ]);

        return response()->json([
            'success' => true,
            'is_active' => $feature->is_active,
            'message' => 'Feature status updated successfully'
        ]);
    }
}
