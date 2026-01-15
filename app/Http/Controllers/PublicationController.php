<?php

namespace App\Http\Controllers;

use App\Models\Hero;
use App\Models\Publication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function adminIndex(Request $request)
    {
        $query = Publication::query();

        // Search by title or description
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        // Filter by type
        if ($request->has('type') && $request->type != '') {
            if ($request->type == 'external') {
                $query->where('is_external', true);
            } elseif ($request->type == 'pdf') {
                $query->where('is_external', false);
            }
        }

        // Filter by publication status (is_published)
        if ($request->has('published_status') && $request->published_status != '') {
            if ($request->published_status == 'published') {
                $query->where('is_published', true);
            } elseif ($request->published_status == 'draft') {
                $query->where('is_published', false);
            }
        }

        $publications = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('auth.publications.index', compact('publications'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('auth.publications.create');
    }

    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'is_external' => 'boolean',
        'external_url' => 'nullable|required_if:is_external,true|url',
        'pdf_file' => 'nullable|required_unless:is_external,true|file|mimes:pdf|max:10240',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'badge_text' => 'nullable|string|max:20',
        'is_published' => 'boolean',
    ]);

    // Generate slug from title
    $slug = \Illuminate\Support\Str::slug($validated['title']);
    
    // Cek jika slug sudah ada, tambahkan angka
    $count = Publication::where('slug', 'like', $slug . '%')->count();
    if ($count > 0) {
        $slug = $slug . '-' . ($count + 1);
    }

    $data = [
        'title' => $validated['title'],
        'slug' => $slug,
        'description' => $validated['description'] ?? null,
        'badge_text' => $validated['badge_text'] ?? null,
        'is_external' => $request->boolean('is_external'),
        'is_published' => $request->boolean('is_published'),
    ];

    // Handle PDF file upload - SIMPAN PATH RELATIF, BUKAN URL
    if ($request->hasFile('pdf_file') && !$request->boolean('is_external')) {
        $pdfPath = $request->file('pdf_file')->store('publications/pdfs', 'public');
        $data['pdf_file'] = $pdfPath; // Contoh: "publications/pdfs/filename.pdf"
    }

    // Handle image upload - SIMPAN PATH RELATIF, BUKAN URL
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('publications/images', 'public');
        $data['image_url'] = $imagePath; // Contoh: "publications/images/filename.jpg"
    }

    // Handle external link
    if ($request->boolean('is_external')) {
        $data['external_url'] = $validated['external_url'] ?? null;
        $data['pdf_file'] = null;
    }

    // Debug: Lihat data sebelum disimpan
    // dd($data);

    // Simpan ke database
    Publication::create($data);

    return redirect()->route('admin.publications.index')
        ->with('success', 'Publication created successfully.');
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication)
    {
        return view('auth.publications.edit', compact('publication'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Publication $publication)
{
    $validated = $request->validate([
        'title' => 'required|string|max:255',
        'description' => 'nullable|string',
        'is_external' => 'boolean',
        'external_url' => 'nullable|required_if:is_external,true|url',
        'pdf_file' => 'nullable|file|mimes:pdf|max:10240',
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
        'badge_text' => 'nullable|string|max:20',
        'is_published' => 'boolean',
    ]);

    $data = [
        'title' => $validated['title'],
        'description' => $validated['description'] ?? null,
        'badge_text' => $validated['badge_text'] ?? null,
        'is_external' => $request->boolean('is_external'),
        'is_published' => $request->boolean('is_published'),
    ];

    // Update slug jika title berubah
    if ($publication->title !== $validated['title']) {
        $slug = \Illuminate\Support\Str::slug($validated['title']);
        $count = Publication::where('slug', 'like', $slug . '%')
            ->where('id', '!=', $publication->id)
            ->count();
        if ($count > 0) {
            $slug = $slug . '-' . ($count + 1);
        }
        $data['slug'] = $slug;
    }

    // Handle PDF file update - SIMPAN PATH RELATIF
    if ($request->hasFile('pdf_file') && !$request->boolean('is_external')) {
        // Delete old PDF file if exists
        if ($publication->pdf_file && !$publication->is_external) {
            // Hapus URL dari path jika ada
            $oldPath = str_replace(url('/storage/'), '', $publication->pdf_file);
            $oldPath = str_replace('storage/', '', $oldPath);
            Storage::disk('public')->delete($oldPath);
        }
        $data['pdf_file'] = $request->file('pdf_file')->store('publications/pdfs', 'public');
        $data['external_url'] = null;
    }

    // Handle image update - SIMPAN PATH RELATIF
    if ($request->hasFile('image')) {
        // Delete old image if exists
        if ($publication->image_url) {
            // Hapus URL dari path jika ada
            $oldPath = str_replace(url('/storage/'), '', $publication->image_url);
            $oldPath = str_replace('storage/', '', $oldPath);
            Storage::disk('public')->delete($oldPath);
        }
        $data['image_url'] = $request->file('image')->store('publications/images', 'public');
    } elseif ($request->has('remove_image') && $request->remove_image) {
        // Handle image removal
        if ($publication->image_url) {
            // Hapus URL dari path jika ada
            $oldPath = str_replace(url('/storage/'), '', $publication->image_url);
            $oldPath = str_replace('storage/', '', $oldPath);
            Storage::disk('public')->delete($oldPath);
        }
        $data['image_url'] = null;
    }

    // Handle external link update
    if ($request->boolean('is_external')) {
        $data['external_url'] = $validated['external_url'] ?? null;
        $data['pdf_file'] = null;
        
        // If switching from PDF to external, delete old PDF
        if (!$publication->is_external && $publication->pdf_file) {
            // Hapus URL dari path jika ada
            $oldPath = str_replace(url('/storage/'), '', $publication->pdf_file);
            $oldPath = str_replace('storage/', '', $oldPath);
            Storage::disk('public')->delete($oldPath);
        }
    } else {
        // Jika tidak external, pastikan external_url null
        $data['external_url'] = null;
    }

    // Update database
    $publication->update($data);

    return redirect()->route('admin.publications.index')
        ->with('success', 'Publication updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
public function destroy(Publication $publication)
{
    // Delete image if exists - HAPUS URL DARI PATH
    if ($publication->image_url) {
        $imagePath = str_replace(url('/storage/'), '', $publication->image_url);
        $imagePath = str_replace('storage/', '', $imagePath);
        Storage::disk('public')->delete($imagePath);
    }

    // Delete PDF if exists and not external - HAPUS URL DARI PATH
    if (!$publication->is_external && $publication->pdf_file) {
        $pdfPath = str_replace(url('/storage/'), '', $publication->pdf_file);
        $pdfPath = str_replace('storage/', '', $pdfPath);
        Storage::disk('public')->delete($pdfPath);
    }

    $publication->delete();

    return redirect()->route('admin.publications.index')
        ->with('success', 'Publication deleted successfully.');
}

    /**
     * Display a listing of the resource for frontend.
     */
    public function index()
    {
        $publicationsHero = Hero::where('page', 'publications')->first();

        $publications = Publication::where('is_published', true)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('publications.index', compact('publicationsHero', 'publications'));
    }

    public function show($id, $slug = null)
    {
        $publication = Publication::findOrFail($id);
        
        // Optional: Validate slug for SEO
        if ($slug && $publication->slug !== $slug) {
            return redirect()->route('publications.show', [
                'id' => $publication->id,
                'slug' => $publication->slug
            ]);
        }
        
        return view('publications.show', compact('publication'));
    }
}
