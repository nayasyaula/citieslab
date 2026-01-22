<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Hero;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function edit()
    {
        $contactData = Contact::first();

        return view('auth.contact', compact('contactData'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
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
            'map_embed_url' => 'nullable|url',
            'latitude' => 'nullable|string',
            'longitude' => 'nullable|string',
        ]);

        // Get or create contact data
        $contactData = Contact::first();
        if (!$contactData) {
            $contactData = new Contact();
        }

        // Convert social media array to JSON for storage
        if (isset($validated['social_media'])) {
            $validated['social_media'] = json_encode($validated['social_media']);
        }

        $contactData->fill($validated);
        $contactData->save();

        return back()->with('success', 'Contact page updated successfully!');
    }
    public function show()
    {
        $contactHero = Hero::where('page', 'contact')->first();

        $contactData = Contact::first();

        return view('contact', compact('contactHero', 'contactData'));
    }
}
