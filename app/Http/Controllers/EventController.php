<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\EventRequest;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{

    public function showPublic($event_id)
    {
        $event = Event::published()->findOrFail($event_id);

        return view('events.show', compact('event'));
    }

    public function index(Request $request)
    {
        $query = Event::latest();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && in_array($request->status, ['draft', 'published'])) {
            $query->where('status', $request->status);
        }

        $events = $query->paginate(15);

        return view('auth.events.index', compact('events'));
    }

    public function create()
    {
        return view('auth.events.create');
    }

    public function store(EventRequest $request)
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'event_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

            // Simpan gambar di storage
            $path = Storage::disk('public')->put('event', $image);

            // Ambil nama file dari path
            $data['image_url'] = $path;
        }

        Event::create($data);

        return redirect()->route('admin.events.index')  // UBAH DI SINI
            ->with('success', 'Event berhasil ditambahkan');
    }

    public function edit(Event $event)
    {
        return view('auth.events.edit', compact('event'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'publish_date' => 'nullable|date',
            'register_link' => 'nullable|url',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'status' => 'required|in:draft,published,archived',
        ]);

        // Jika publish_date kosong, gunakan yang lama
        if (empty($validated['publish_date'])) {
            $validated['publish_date'] = $event->publish_date;
        }

        // Update event
        $event->update($validated);

        // Handle image upload jika ada
        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image_url) {
                Storage::disk('public')->delete($event->image_url);
            }

            // Upload new image
            $imagePath = $request->file('image')->store('events', 'public');
            $event->image_url = $imagePath;
            $event->save();
        }

        return redirect()->route('admin.events.index')  // UBAH DI SINI
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        // Delete image if exists
        if ($event->image_url) {
            Storage::delete('public/' . $event->image_url);
        }

        $event->delete();

        return redirect()->route('admin.events.index')  // UBAH DI SINI
            ->with('success', 'Event berhasil dihapus');
    }
}