<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\Category;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function showPublic($slug)
    {
        $event = Event::published()->where('slug', $slug)->firstOrFail();

        return view('events.show', compact('event'));
    }

    public function index(Request $request)
    {
        $query = Event::latest()->with('category');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('subtitle', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('event_keywords', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && in_array($request->status, ['draft', 'published', 'archived'])) {
            $query->where('status', $request->status);
        }

        // Filter by category
        if ($request->has('category_id')) {
            $query->where('category_id', $request->category_id);
        }

        $events = $query->paginate(15);
        $categories = Category::where('type', 'event')->get();

        return view('auth.events.index', compact('events', 'categories'));
    }

    public function create()
    {
        $categories = Category::where('type', 'event')->get();
        return view('auth.events.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'register_url' => 'nullable|url',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'event_keywords' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'nullable|date',
        ]);

        // Logika untuk publish_date berdasarkan status
        $currentDate = now();

        switch ($request->status) {
            case 'published':
                // Jika status published, set publish_date ke current date
                $validated['publish_date'] = $currentDate;
                break;

            case 'draft':
                // Jika draft, cek apakah start_date sudah lewat
                if ($request->filled('start_date')) {
                    $startDate = Carbon::parse($request->start_date);

                    // Jika start_date sudah lewat atau sama dengan hari ini
                    if ($startDate->lte($currentDate)) {
                        // Auto-publish karena event sudah dimulai
                        $validated['status'] = 'published';
                        $validated['publish_date'] = $currentDate;
                    } else {
                        // Event masih akan datang, tetap draft
                        $validated['publish_date'] = null;
                    }
                } else {
                    // Tidak ada start_date, tetap draft
                    $validated['publish_date'] = null;
                }
                break;

            case 'archived':
                // Archived tidak perlu publish_date
                $validated['publish_date'] = null;
                break;
        }

        // Upload gambar dengan nama custom
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            // Nama file custom atau default
            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : 'event-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('events', $customName, 'public');
            $validated['image_url'] = $imagePath;

            // Set image name jika kosong
            if (empty($validated['image_name'])) {
                $validated['image_name'] = $originalName;
            }
        }

        // Generate event keywords otomatis jika kosong
        if (empty($validated['event_keywords']) && $request->title) {
            $validated['event_keywords'] = $this->generateKeywords($request->title, $request->subtitle);
        }

        // Generate image keywords otomatis jika kosong
        if (empty($validated['image_keywords']) && $request->title) {
            $validated['image_keywords'] = $this->generateKeywords($request->title, $request->subtitle);
        }

        // Generate meta description otomatis jika kosong
        if (empty($validated['meta_description']) && $request->description) {
            $validated['meta_description'] = Str::limit(strip_tags($request->description), 160);
        }

        // Generate slug otomatis
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($request->title);

            // Cek jika slug sudah ada
            $count = Event::where('slug', $validated['slug'])->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . time();
            }
        }

        Event::create($validated);

        // Cek apakah ada auto-publish dari draft
        if ($request->status == 'draft' && isset($validated['status']) && $validated['status'] == 'published') {
            return redirect()->route('admin.events.index')
                ->with('success', 'Event created and auto-published (start date has passed).');
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Event created successfully.');
    }

    public function edit(Event $event)
    {
        $categories = Category::where('type', 'event')->get();
        return view('auth.events.edit', compact('event', 'categories'));
    }

    public function update(Request $request, Event $event)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'subtitle' => 'nullable|string|max:255',
            'description' => 'required|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'register_url' => 'nullable|url',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'event_keywords' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:draft,published,archived',
        ]);

        // Logika untuk publish_date berdasarkan status
        $currentDate = now();
        $autoPublished = false;

        switch ($request->status) {
            case 'published':
                // Jika status published, set publish_date ke current date
                $validated['publish_date'] = $currentDate;
                break;

            case 'draft':
                // Jika draft, cek apakah start_date sudah lewat
                if ($request->filled('start_date')) {
                    $startDate = Carbon::parse($request->start_date);

                    // Jika start_date sudah lewat atau sama dengan hari ini
                    if ($startDate->lte($currentDate)) {
                        // Auto-publish karena event sudah dimulai
                        $validated['status'] = 'published';
                        $validated['publish_date'] = $currentDate;
                        $autoPublished = true;
                    } else {
                        // Event masih akan datang, tetap draft
                        $validated['publish_date'] = null;
                    }
                } else {
                    // Tidak ada start_date, tetap draft
                    $validated['publish_date'] = null;
                }
                break;

            case 'archived':
                // Archived tidak perlu publish_date
                $validated['publish_date'] = null;

                // Jika sebelumnya published, hapus publish_date
                if ($event->status == 'published') {
                    $validated['publish_date'] = null;
                }
                break;
        }

        if ($request->hasFile('image')) {
            // Delete old image
            if ($event->image_url) {
                Storage::disk('public')->delete($event->image_url);
            }

            // Upload gambar baru dengan nama custom
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : 'event-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('events', $customName, 'public');
            $validated['image_url'] = $imagePath;
        }

        // Update image name jika changed
        if ($request->has('image_name') && $request->image_name !== $event->image_name) {
            $validated['image_name'] = $request->image_name;

            // Jika ada file gambar, rename file
            if ($event->image_url && $request->hasFile('image') === false) {
                $oldPath = $event->image_url;
                $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                $newFileName = Str::slug($request->image_name) . '.' . $extension;
                $newPath = 'events/' . $newFileName;

                Storage::disk('public')->move($oldPath, $newPath);
                $validated['image_url'] = $newPath;
            }
        }

        // Generate keywords otomatis jika kosong
        if (empty($validated['event_keywords']) && $request->title) {
            $validated['event_keywords'] = $this->generateKeywords($request->title, $request->subtitle);
        }

        if (empty($validated['image_keywords']) && $request->title) {
            $validated['image_keywords'] = $this->generateKeywords($request->title, $request->subtitle);
        }

        // Generate meta description otomatis jika kosong
        if (empty($validated['meta_description']) && $request->description) {
            $validated['meta_description'] = Str::limit(strip_tags($request->description), 160);
        }

        // Update slug jika title berubah
        if ($request->title !== $event->title) {
            $validated['slug'] = Str::slug($request->title);

            // Cek jika slug sudah ada (selain dirinya sendiri)
            $count = Event::where('slug', $validated['slug'])
                ->where('id', '!=', $event->id)
                ->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . time();
            }
        }

        $event->update($validated);

        // Cek apakah ada auto-publish dari draft
        if ($autoPublished) {
            return redirect()->route('admin.events.index')
                ->with('success', 'Event updated and auto-published (start date has passed).');
        }

        return redirect()->route('admin.events.index')
            ->with('success', 'Event updated successfully.');
    }

    public function destroy(Event $event)
    {
        // Delete image if exists
        if ($event->image_url) {
            Storage::disk('public')->delete($event->image_url);
        }

        $event->delete();

        return redirect()->route('admin.events.index')
            ->with('success', 'Event deleted successfully.');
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

        // Tambahkan kata umum untuk event
        $commonKeywords = ['event', 'seminar', 'workshop', 'conference', 'training', 'webinar'];
        $keywords = array_merge($keywords, $commonKeywords);

        // Hapus duplikat dan join dengan koma
        $keywords = array_unique($keywords);
        return implode(',', array_slice($keywords, 0, 10)); // Max 10 keywords
    }

    /**
     * Rename image file via AJAX
     */
    public function renameImage(Request $request, Event $event)
    {
        $request->validate([
            'new_name' => 'required|string|max:255'
        ]);

        if (!$event->image_url) {
            return response()->json([
                'success' => false,
                'message' => 'No image to rename'
            ]);
        }

        $oldPath = $event->image_url;
        $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
        $newFileName = Str::slug($request->new_name) . '.' . $extension;
        $newPath = 'events/' . $newFileName;

        try {
            Storage::disk('public')->move($oldPath, $newPath);

            $event->update([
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

    /**
     * Update status via AJAX
     */
    public function updateStatus(Request $request, Event $event)
    {
        $request->validate([
            'status' => 'required|in:draft,published,archived'
        ]);

        $event->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $event->status,
            'status_label' => $event->status_label
        ]);
    }
}
