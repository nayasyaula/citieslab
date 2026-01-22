<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SiteSettingController extends Controller
{
    /**
     * Display site settings page
     */
    public function index()
    {
        $settings = SiteSetting::all()->groupBy('type');
        return view('auth.settings.index', compact('settings'));
    }

    /**
     * Update site settings
     */
public function update(Request $request)
{
    // Handle file uploads
    $fileFields = ['favicon', 'apple_touch_icon', 'site_logo'];
    
    foreach ($fileFields as $field) {
        if ($request->hasFile($field)) {
            $request->validate([
                $field => 'image|mimes:png,ico,jpg,jpeg|max:5120'
            ]);

            $file = $request->file($field);
            $setting = SiteSetting::where('key', $field)->first();

            if ($setting) {
                // Delete old file if exists
                if ($setting->value && Storage::disk('public')->exists($setting->value)) {
                    Storage::disk('public')->delete($setting->value);
                }

                // Generate unique filename
                $extension = $file->getClientOriginalExtension();
                $filename = '' . $field . '_' . time() . '.' . $extension;
                
                // Pastikan folder settings ada
                Storage::disk('public')->makeDirectory('settings');
                
                // Store file to storage/app/public/settings/
                $path = $file->storeAs('settings', $filename, 'public');
                
                // Update database - Simpan RELATIVE path dari storage/app/public/
                $setting->update(['value' => $path]);
                
                \Log::info('File uploaded successfully:', [
                    'field' => $field,
                    'filename' => $filename,
                    'path_in_storage' => $path,
                    'full_storage_path' => storage_path('app/public/' . $path),
                    'public_url' => asset('storage/' . $path),
                ]);
            }
        }
    }

    // Handle text settings
    if ($request->has('settings')) {
        foreach ($request->input('settings') as $key => $value) {
            SiteSetting::setValue($key, $value);
        }
    }

    return redirect()->back()->with('success', 'Settings updated successfully.');
}

    /**
     * Upload favicon with multiple sizes
     */
    public function uploadFavicon(Request $request)
    {
        $request->validate([
            'favicon' => 'required|image|mimes:png,ico|max:1024',
        ]);

        // Handle favicon upload
        if ($request->hasFile('favicon')) {
            $file = $request->file('favicon');
            
            // Generate unique filename
            $filename = 'favicon-' . time() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/images', $filename);
            
            // Update database
            SiteSetting::setValue('favicon', 'images/' . $filename);
            
            // Also update apple touch icon if it's a PNG
            if ($file->getClientOriginalExtension() === 'png') {
                SiteSetting::setValue('apple_touch_icon', 'images/' . $filename);
            }

            return redirect()->back()->with('success', 'Favicon uploaded successfully.');
        }

        return redirect()->back()->with('error', 'Failed to upload favicon.');
    }
}