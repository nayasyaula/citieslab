<?php

namespace App\Http\Controllers;

use App\Models\Navigation;
use App\Models\Footer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class NavbarFooterController extends Controller
{
    public function edit()
    {
        $navbarItems = Navigation::navbar()->ordered()->get();
        $footerData = Footer::first();
        $footerMenuItems = Navigation::footer()->ordered()->get();

        return view('auth.navbar-footer', compact(
            'navbarItems', 
            'footerData', 
            'footerMenuItems'
        ));
    }

    public function update(Request $request)
    {
        // Validasi untuk semua data
        $validator = Validator::make($request->all(), [
            // Navbar items
            'navbar_items' => 'sometimes|array',
            'navbar_items.*.title' => 'required|string|max:50',
            'navbar_items.*.url' => 'required|string|max:255',
            'navbar_items.*.order' => 'integer',
            'navbar_items.*.is_active' => 'boolean',
            
            // New navbar item
            'new_navbar.title' => 'nullable|string|max:50',
            'new_navbar.url' => 'nullable|required_with:new_navbar.title|string|max:255',
            'new_navbar.is_active' => 'boolean',
            
            // Footer data
            'footer.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'footer.description' => 'nullable|string|max:500',
            'footer.address' => 'nullable|string|max:200',
            'footer.phone' => 'nullable|string|max:20',
            'footer.email1' => 'nullable|email|max:100',
            'footer.email2' => 'nullable|email|max:100',
            'footer.business_hours' => 'nullable|string|max:100',
            'footer.copyright_text' => 'nullable|string|max:200',
            
            // Social media
            'footer.facebook_url' => 'nullable|url|max:255',
            'footer.instagram_url' => 'nullable|url|max:255',
            'footer.twitter_url' => 'nullable|url|max:255',
            'footer.linkedin_url' => 'nullable|url|max:255',
            'footer.youtube_url' => 'nullable|url|max:255',
            
            // Footer menu items
            'footer_items' => 'sometimes|array',
            'footer_items.*.title' => 'nullable|string|max:50',
            'footer_items.*.url' => 'nullable|string|max:255',
            'footer_items.*.order' => 'integer',
            'footer_items.*.is_active' => 'boolean',
            
            // New footer menu item
            'new_footer_item.title' => 'nullable|string|max:50',
            'new_footer_item.url' => 'nullable|required_with:new_footer_item.title|string|max:255',
            'new_footer_item.is_active' => 'boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput()
                ->with('error', 'Please fix the errors below.');
        }

        try {
            // Update navbar items
            if ($request->has('navbar_items')) {
                foreach ($request->navbar_items as $id => $data) {
                    Navigation::where('id', $id)
                        ->where('type', 'navbar')
                        ->update([
                            'title' => $data['title'],
                            'url' => $data['url'],
                            'order' => $data['order'] ?? 0,
                            'is_active' => $data['is_active'] ?? false
                        ]);
                }
            }

            // Tambah navbar item baru
            if ($request->filled('new_navbar.title')) {
                $order = Navigation::navbar()->max('order') + 1;
                
                Navigation::create([
                    'type' => 'navbar',
                    'title' => $request->new_navbar['title'],
                    'url' => $request->new_navbar['url'],
                    'order' => $order,
                    'is_active' => $request->new_navbar['is_active'] ?? true
                ]);
            }

            // Update footer data
            $footerData = Footer::firstOrNew();
            
            // Handle logo upload
            if ($request->hasFile('footer.logo')) {
                // Hapus logo lama jika ada
                if ($footerData->logo_path && Storage::exists('public/' . $footerData->logo_path)) {
                    Storage::delete('public/' . $footerData->logo_path);
                }

                // Simpan logo baru
                $path = $request->file('footer.logo')->store('logos', 'public');
                $footerData->logo_path = $path;
            }

            // Update data footer
            $footerData->fill([
                'description' => $request->input('footer.description'),
                'address' => $request->input('footer.address'),
                'phone' => $request->input('footer.phone'),
                'email1' => $request->input('footer.email1'),
                'email2' => $request->input('footer.email2'),
                'business_hours' => $request->input('footer.business_hours'),
                'copyright_text' => $request->input('footer.copyright_text'),
                'facebook_url' => $request->input('footer.facebook_url'),
                'twitter_url' => $request->input('footer.twitter_url'),
                'instagram_url' => $request->input('footer.instagram_url'),
                'linkedin_url' => $request->input('footer.linkedin_url'),
                'youtube_url' => $request->input('footer.youtube_url'),
            ]);
            
            $footerData->save();

            // Update footer menu items
            if ($request->has('footer_items')) {
                foreach ($request->footer_items as $id => $data) {
                    if (isset($data['title'])) {
                        Navigation::where('id', $id)
                            ->where('type', 'footer')
                            ->update([
                                'title' => $data['title'],
                                'url' => $data['url'] ?? '#',
                                'order' => $data['order'] ?? 0,
                                'is_active' => $data['is_active'] ?? false
                            ]);
                    }
                }
            }

            // Tambah footer menu item baru
            if ($request->filled('new_footer_item.title')) {
                $order = Navigation::footer()->max('order') + 1;
                
                Navigation::create([
                    'type' => 'footer',
                    'title' => $request->new_footer_item['title'],
                    'url' => $request->new_footer_item['url'],
                    'order' => $order,
                    'is_active' => $request->new_footer_item['is_active'] ?? true
                ]);
            }

            return redirect()->route('navbar-footer.edit')
                ->with('success', 'Navigation and footer updated successfully!');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Error updating data: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function deleteItem($id)
    {
        try {
            $item = Navigation::findOrFail($id);
            $item->delete();

            return response()->json([
                'success' => true,
                'message' => 'Navigation item deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting item: ' . $e->getMessage()
            ], 500);
        }
    }

    public function updateOrder(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
            'type' => 'required|in:navbar,footer'
        ]);

        try {
            foreach ($request->items as $item) {
                Navigation::where('id', $item['id'])
                    ->where('type', $request->type)
                    ->update(['order' => $item['order']]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Order updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating order: ' . $e->getMessage()
            ], 500);
        }
    }
}