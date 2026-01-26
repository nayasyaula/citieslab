<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\Category;
use App\Models\Event;
use App\Models\Video;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    /**
     * Display news list for public website
     */
    public function indexPublic(Request $request)
    {
        $newsHero = Hero::where('page', 'news')->first();

        $news = News::published()
            ->latest('publish_date')
            ->paginate(12);

        // Get upcoming events first, then past events
        $upcomingEvents = Event::published()
            ->where('publish_date', '>=', now())
            ->orderBy('publish_date')
            ->get();

        $pastEvents = Event::published()
            ->where('publish_date', '<', now())
            ->orderByDesc('publish_date')
            ->get();

        // Combine and limit total
        $events = $upcomingEvents->merge($pastEvents)->take(6);

        $videos = Video::latest()
            ->limit(4)
            ->get();

        return view('news.index', compact('newsHero', 'news', 'events', 'videos'));
    }

    /**
     * Display single news for public website
     */
    public function showPublic($slug)
    {
        $news = News::published()
            ->where('slug', $slug)
            ->firstOrFail();

        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->where('category_id', $news->category_id)
            ->latest('publish_date')
            ->limit(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }

    /**
     * Display admin news list
     */
    public function index(Request $request)
    {
        $query = News::latest()->with('category');

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('news_keywords', 'like', "%{$search}%");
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

        $news = $query->paginate(15);
        $categories = Category::where('type', 'news')->get();

        return view('auth.news.index', compact('news', 'categories'));
    }

    /**
     * Show form to create new news
     */
    public function create()
    {
        $categories = Category::where('type', 'news')->get();
        return view('auth.news.create', compact('categories'));
    }

    /**
     * Store new news
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'news_keywords' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'required|date',
        ]);

        // Upload gambar dengan nama custom
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            // Nama file custom atau default
            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : 'news-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('news', $customName, 'public');
            $validated['image_url'] = $imagePath;

            // Set image name jika kosong
            if (empty($validated['image_name'])) {
                $validated['image_name'] = $originalName;
            }
        }

        // Generate news keywords otomatis jika kosong
        if (empty($validated['news_keywords']) && $request->title) {
            $validated['news_keywords'] = $this->generateKeywords($request->title);
        }

        // Generate image keywords otomatis jika kosong
        if (empty($validated['image_keywords']) && $request->title) {
            $validated['image_keywords'] = $this->generateKeywords($request->title);
        }

        // Generate meta description otomatis jika kosong
        if (empty($validated['meta_description']) && $request->description) {
            $validated['meta_description'] = Str::limit(strip_tags($request->description), 160);
        }

        // Generate slug otomatis
        $validated['slug'] = Str::slug($request->title);

        // Cek jika slug sudah ada
        $count = News::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }

        News::create($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News created successfully.');
    }

    /**
     * Show form to edit news
     */
    public function edit(News $news)
    {
        $categories = Category::where('type', 'news')->get();
        return view('auth.news.edit', compact('news', 'categories'));
    }

    /**
     * Update existing news
     */
    public function update(Request $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'category_id' => 'nullable|exists:categories,id',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'news_keywords' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'required|date',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($news->image_url) {
                Storage::disk('public')->delete($news->image_url);
            }

            // Upload gambar baru dengan nama custom
            $file = $request->file('image');
            $extension = $file->getClientOriginalExtension();

            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : 'news-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('news', $customName, 'public');
            $validated['image_url'] = $imagePath;
        }

        // Update image name jika changed
        if ($request->has('image_name') && $request->image_name !== $news->image_name) {
            $validated['image_name'] = $request->image_name;

            // Jika ada file gambar, rename file
            if ($news->image_url && $request->hasFile('image') === false) {
                $oldPath = $news->image_url;
                $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
                $newFileName = Str::slug($request->image_name) . '.' . $extension;
                $newPath = 'news/' . $newFileName;

                Storage::disk('public')->move($oldPath, $newPath);
                $validated['image_url'] = $newPath;
            }
        }

        // Generate keywords otomatis jika kosong
        if (empty($validated['news_keywords']) && $request->title) {
            $validated['news_keywords'] = $this->generateKeywords($request->title);
        }

        if (empty($validated['image_keywords']) && $request->title) {
            $validated['image_keywords'] = $this->generateKeywords($request->title);
        }

        // Generate meta description otomatis jika kosong
        if (empty($validated['meta_description']) && $request->description) {
            $validated['meta_description'] = Str::limit(strip_tags($request->description), 160);
        }

        // Update slug jika title berubah
        if ($request->title !== $news->title) {
            $validated['slug'] = Str::slug($request->title);

            // Cek jika slug sudah ada (selain dirinya sendiri)
            $count = News::where('slug', $validated['slug'])
                ->where('id', '!=', $news->id)
                ->count();
            if ($count > 0) {
                $validated['slug'] = $validated['slug'] . '-' . time();
            }
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'News updated successfully.');
    }

    /**
     * Delete news
     */
    public function destroy(News $news)
    {
        // Delete image if exists
        if ($news->image_url) {
            Storage::disk('public')->delete($news->image_url);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'News deleted successfully.');
    }

    /**
     * Generate keywords from title
     */
    private function generateKeywords($title, $content = null)
    {
        $keywords = [];

        // Tambahkan kata dari judul
        $titleWords = preg_split('/\s+/', strtolower($title));
        $keywords = array_merge($keywords, array_slice($titleWords, 0, 5));

        // Tambahkan kata umum untuk news
        $commonKeywords = ['news', 'update', 'information', 'latest', 'report', 'article'];
        $keywords = array_merge($keywords, $commonKeywords);

        // Hapus duplikat dan join dengan koma
        $keywords = array_unique($keywords);
        return implode(',', array_slice($keywords, 0, 10)); // Max 10 keywords
    }

    /**
     * Update status via AJAX
     */
    public function updateStatus(Request $request, News $news)
    {
        $request->validate([
            'status' => 'required|in:draft,published,archived'
        ]);

        $news->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully',
            'status' => $news->status
        ]);
    }
}
