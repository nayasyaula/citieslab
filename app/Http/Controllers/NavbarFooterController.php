<?php

namespace App\Http\Controllers;

use App\Models\Navigation;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class NavbarFooterController extends Controller
{
    // Show edit page
    public function edit()
    {
        $navbarItems = Navigation::orderBy('order')->get(); // Perbaikan query
        $footerData = Footer::first();

        return view('auth.navbar-footer', compact(
            'navbarItems',
            'footerData'
        ));
    }

    // Update navigation item
// Update navigation item
public function update(Request $request, $id) // Ini menerima $id, bukan Navigation $navigation
{
    try {
        $item = Navigation::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'url' => 'required|string|max:255',
            'is_active' => 'boolean'
        ]);
        
        // Konversi boolean
        $validated['is_active'] = $request->boolean('is_active');
        
        $item->update($validated);
        
        return response()->json([
            'success' => true,
            'message' => 'Navigation item updated successfully',
            'item' => $item
        ]);
        
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to update navigation item: ' . $e->getMessage()
        ], 500);
    }
}


    // Update order of navigation items
    public function updateOrder(Request $request)
    {
        try {
            $request->validate([
                'items' => 'required|array',
                'items.*.id' => 'required|exists:navigations,id', // Perbaikan: 'navigations' bukan 'navigation'
                'items.*.order' => 'required|integer|min:1'
            ]);

            foreach ($request->items as $item) {
                Navigation::where('id', $item['id'])->update(['order' => $item['order']]);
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

    // Update footer data
    public function updateFooter(Request $request)
    {
        $validated = $request->validate([
            'footer.description' => 'nullable|string|max:500',
            'footer.address' => 'nullable|string|max:255',
            'footer.phone' => 'nullable|string|max:20',
            'footer.email1' => 'nullable|email|max:255',
            'footer.email2' => 'nullable|email|max:255',
            'footer.business_hours' => 'nullable|string|max:100',
            'footer.facebook_url' => 'nullable|url|max:255',
            'footer.instagram_url' => 'nullable|url|max:255',
            'footer.twitter_url' => 'nullable|url|max:255',
            'footer.linkedin_url' => 'nullable|url|max:255',
            'footer.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $footer = Footer::first();
        
        if (!$footer) {
            $footer = new Footer();
        }

        // Update text fields
        $footerData = $validated['footer'] ?? [];
        unset($footerData['logo']); // Remove logo from array to handle separately
        
        foreach ($footerData as $key => $value) {
            $footer->$key = $value;
        }

        // Handle logo upload
        if ($request->hasFile('footer.logo')) {
            // Delete old logo if exists
            if ($footer->logo_path && Storage::disk('public')->exists($footer->logo_path)) {
                Storage::disk('public')->delete($footer->logo_path);
            }
            
            $logoPath = $request->file('footer.logo')->store('logos', 'public');
            $footer->logo_path = $logoPath;
        }

        $footer->save();

        return redirect()->route('admin.navbar-footer.edit')
            ->with('success', 'Footer updated successfully');
    }
}