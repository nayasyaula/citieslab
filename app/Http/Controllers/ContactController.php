<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Hero;
use App\Models\Navigation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ContactController extends Controller
{
    /**
     * Show the form for editing contact page.
     */
    public function edit()
    {
        // Get contact data from database or config
        $contactData = Contact::first();

        return view('auth.contact', compact('contactData'));
    }

    /**
     * Update the contact page.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'hero_title' => 'required|string|max:255',
            'hero_background' => 'nullable|image|max:5120',
            'address_line1' => 'required|string|max:255',
            'address_line2' => 'required|string|max:255',
            'email_primary' => 'required|email|max:255',
            'email_secondary' => 'nullable|email|max:255',
            'phone_number' => 'required|string|max:50',
            'social_media' => 'nullable|array',
            'social_media.*.platform' => 'required|string',
            'social_media.*.name' => 'required|string|max:100',
            'social_media.*.handle' => 'required|string|max:100',
            'social_media.*.url' => 'required|url|max:500',
        ]);

        $contactData = Contact::first();

        // Handle file upload
        if ($request->hasFile('hero_background')) {
            $path = $request->file('hero_background')->store('contact/hero', 'public');
            $validated['hero_background'] = $path;
        }

        $contactData->update($validated);

        return back()->with('success', 'Contact page updated successfully!');
    }
    public function show()
    {
        $contactHero = Hero::where('page', 'contact')->first();

        $contactData = Contact::first();

        return view('contact', compact('contactHero','contactData'));
    }
}
