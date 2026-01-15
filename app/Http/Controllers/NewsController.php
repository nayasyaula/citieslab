<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\Event;
use App\Models\Hero;
use App\Models\News;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function indexPublic(Request $request)
    {
        $newsHero = Hero::where('page', 'news')->first();

        $news = News::where('status', 'published')
            ->latest('publish_date')
            ->get();

        $events = Event::where('status', 'published')
            ->latest('publish_date')
            ->get();

        $videos = Video::latest()->paginate(9);

        return view('news.index', compact('newsHero', 'news', 'events', 'videos'));
    }

    public function showPublic($id)
    {
        $news = News::published()->findOrFail($id);

        $relatedNews = News::published()
            ->where('id', '!=', $news->id)
            ->latest('publish_date')
            ->limit(3)
            ->get();

        return view('news.show', compact('news', 'relatedNews'));
    }

    public function index(Request $request)
    {
        $query = News::latest();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && in_array($request->status, ['draft', 'published', 'archived'])) {
            $query->where('status', $request->status);
        }

        $news = $query->paginate(15);

        return view('auth.news.index', compact('news'));
    }

    public function create()
    {
        return view('auth.news.create');
    }

    public function store(NewsRequest $request)
    {
        $data = $request->validated();

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = 'news_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

            // Simpan gambar di storage
            $path = Storage::disk('public')->put('news', $image);

            // Ambil nama file dari path
            $data['image_url'] = $path;
        }

        News::create($data);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil ditambahkan');
    }

    public function edit(News $news)
    {
        return view('auth.news.edit', compact('news'));
    }

    public function update(NewsRequest $request, News $news)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'status' => 'required|in:draft,published,archived',
            'publish_date' => 'nullable|date',
            'image_url' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        ]);

        if (!$request->filled('publish_date')) {
            $validated['publish_date'] = $news->publish_date;
        }

        // Handle remove image
        if ($request->has('remove_image') && $request->remove_image == '1') {
            // Delete old image
            if ($news->image_url && Storage::disk('public')->exists($news->image_url)) {
                Storage::disk('public')->delete($news->image_url);
            }
            $validated['image_url'] = null;
        }

        // Handle new image upload
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($news->image_url && Storage::disk('public')->exists($news->image_url)) {
                Storage::disk('public')->delete($news->image_url);
            }

            $image = $request->file('image');
            $imageName = 'news_' . time() . '_' . Str::random(10) . '.' . $image->getClientOriginalExtension();

            // Store new image
            $path = $image->storeAs('news', $imageName, 'public');

            // Save path to database
            $validated['image_url'] = $path;
        }

        $news->update($validated);

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil diperbarui');
    }

    public function destroy(News $news)
    {
        // Delete image if exists
        if ($news->image_url) {
            Storage::delete('public/' . $news->image_url);
        }

        $news->delete();

        return redirect()->route('admin.news.index')
            ->with('success', 'Berita berhasil dihapus');
    }
}
