<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\VideoRequest;
use App\Models\Video;
use Illuminate\Http\Request;

class VideoController extends Controller
{
    public function indexPublic(Request $request)
    {
        $videos = Video::latest()->paginate(9);

        return view('videos.index', compact('videos'));
    }

    public function index(Request $request)
    {
        $query = Video::latest();

        // Search
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $videos = $query->paginate(15);

        return view('auth.videos.index', compact('videos'));
    }

    public function create()
    {
        return view('auth.videos.create');
    }

    public function store(VideoRequest $request)
    {
        Video::create($request->validated());
        return redirect()->route('videos.index')
            ->with('success', 'Video berhasil ditambahkan');
    }

    public function show(Video $video)
    {
        return view('auth.videos.show', compact('video'));
    }

    public function edit(Video $video)
    {
        return view('auth.videos.edit', compact('video'));
    }

    public function update(VideoRequest $request, Video $video)
    {
        $video->update($request->validated());
        return redirect()->route('videos.index')
            ->with('success', 'Video berhasil diperbarui');
    }

    public function destroy(Video $video)
    {
        $video->delete();

        return redirect()->route('videos.index')
            ->with('success', 'Video berhasil dihapus');
    }
}
