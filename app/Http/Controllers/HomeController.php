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

    // Update konten
    public function update(Request $request)
    {
        $validated = $request->validate([
            // Hero Slides validation
            'hero_slides.*.title' => 'nullable|string|max:255',
            'hero_slides.*.description' => 'nullable|string',
            'hero_slides.*.image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            
            // Features validation
            'features.*.title' => 'nullable|string|max:255',
            'features.*.description' => 'nullable|string',
            
            // Quick Links validation
            'quick_links.*.title' => 'nullable|string|max:255',
            'quick_links.*.description' => 'nullable|string',
            'quick_links.*.link_text' => 'nullable|string|max:255',
            'quick_links.*.link_url' => 'nullable|url',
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

            return redirect()->route('home.edit')
                ->with('success', 'Content updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Failed to update content: ' . $e->getMessage());
        }
    }

    // Toggle status item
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

    // Hapus konten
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

    // Update order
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

    // Update single item
    public function updateItem(Request $request, $id)
    {
        try {
            $home = Home::findOrFail($id);
            
            $validated = $request->validate([
                'title' => 'nullable|string|max:255',
                'description' => 'nullable|string',
                'link_text' => 'nullable|string|max:255',
                'link_url' => 'nullable|url',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048'
            ]);

            $home->title = $validated['title'] ?? $home->title;
            $home->description = $validated['description'] ?? $home->description;
            
            if ($home->section === 'quick_links') {
                $home->link_text = $validated['link_text'] ?? $home->link_text;
                $home->link_url = $validated['link_url'] ?? $home->link_url;
            }

            if (isset($validated['image'])) {
                // Hapus gambar lama jika ada
                if ($home->image_url && Storage::exists('public/' . $home->image_url)) {
                    Storage::delete('public/' . $home->image_url);
                }
                // Simpan gambar baru
                $home->image_url = $validated['image']->store('hero-slides', 'public');
            }

            $home->save();

            return response()->json([
                'success' => true,
                'message' => 'Item updated successfully!',
                'data' => $home
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update item: ' . $e->getMessage()
            ], 500);
        }
    }
}