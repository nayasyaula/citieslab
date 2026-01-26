<?php

namespace App\Http\Controllers;

use App\Models\Publication;
use App\Models\Category;
use App\Models\Hero;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PublicationController extends Controller
{
    /**
     * Display a listing of the resource for admin.
     */
    public function index(Request $request)
    {
        $query = Publication::latest()->with('category');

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

        // Filter by type (external/internal)
        if ($request->has('type')) {
            if ($request->type == 'external') {
                $query->where('is_external', true);
            } elseif ($request->type == 'internal') {
                $query->where('is_external', false);
            }
        }

        $publications = $query->paginate(15);
        $categories = Category::where('type', 'publication')->get();

        return view('auth.publications.index', compact('publications', 'categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::where('type', 'publication')->get();
        return view('auth.publications.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'publication_date' => 'nullable|date',
            'pages' => 'nullable|integer|min:1',
            'category_id' => 'nullable|exists:categories,id',
            'is_external' => 'required|boolean',
            'external_url' => 'nullable|required_if:is_external,true|url',
            'pdf_file' => 'nullable|required_unless:is_external,true|file|mimes:pdf|max:10240',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
            'image_name' => 'nullable|string|max:255',
            'image_keywords' => 'nullable|string|max:500',
            'news_keywords' => 'nullable|string|max:500',
            'meta_description' => 'nullable|string|max:160',
            'status' => 'required|in:draft,published,archived',
        ]);

        // Upload PDF file dengan nama custom
        if ($request->hasFile('pdf_file') && !$request->is_external) {
            $file = $request->file('pdf_file');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            $customName = $validated['pdf_name'] ?? 'publication-' . Str::slug($request->title) . '-' . time() . '.' . $extension;
            $pdfPath = $file->storeAs('publications', $customName, 'public');
            $validated['pdf_file'] = $pdfPath;

            // Set pdf name jika kosong
            if (empty($validated['pdf_name'])) {
                $validated['pdf_name'] = $originalName;
            }
        }

        // Upload image dengan nama custom
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
            $extension = $file->getClientOriginalExtension();

            $customName = $request->image_name
                ? Str::slug($request->image_name) . '.' . $extension
                : 'publication-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

            $imagePath = $file->storeAs('publications/images', $customName, 'public');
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
        $count = Publication::where('slug', $validated['slug'])->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }

        Publication::create($validated);

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publication created successfully.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Publication $publication)
    {
        $categories = Category::where('type', 'publication')->get();
        return view('auth.publications.edit', compact('publication', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Publication $publication)
{
    // Pre-process is_external value
    $requestData = $request->all();
    
    // Convert checkbox value to proper format
    if (isset($requestData['is_external'])) {
        $requestData['is_external'] = $requestData['is_external'] === '1' || 
                                     $requestData['is_external'] === 'true' || 
                                     $requestData['is_external'] === true;
    } else {
        $requestData['is_external'] = false;
    }

    // Validation rules
    $validated = Validator::make($requestData, [
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'publisher' => 'nullable|string|max:255',
        'publication_date' => 'nullable|date',
        'pages' => 'nullable|integer|min:1',
        'category_id' => 'nullable|exists:categories,id',
        'is_external' => 'required|boolean',
        'external_url' => [
            'nullable',
            'url',
            'max:500',
            Rule::requiredIf(function () use ($requestData) {
                return $requestData['is_external'] === true;
            })
        ],
        'pdf_file' => [
            'nullable',
            'file',
            'mimes:pdf',
            'max:10240',
            Rule::requiredIf(function () use ($requestData, $publication) {
                return $requestData['is_external'] === false && !$publication->pdf_file;
            })
        ],
        'image' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:5120',
        'image_name' => 'nullable|string|max:255',
        'image_keywords' => 'nullable|string|max:500',
        'news_keywords' => 'nullable|string|max:500',
        'meta_description' => 'nullable|string|max:160',
        'status' => 'required|in:draft,published,archived',
        'remove_image' => 'nullable|boolean',
    ], [
        'external_url.required' => 'External URL is required when publication type is external.',
        'pdf_file.required' => 'PDF file is required when publication type is not external.',
    ])->validate();

    // Handle remove image
    if ($request->has('remove_image') && $request->remove_image == '1' && $publication->image_url) {
        Storage::disk('public')->delete($publication->image_url);
        $validated['image_url'] = null;
        $validated['image_name'] = null;
        $validated['image_keywords'] = null;
    }

    // Handle PDF file upload
    if ($request->hasFile('pdf_file') && !$validated['is_external']) {
        // Delete old PDF file
        if ($publication->pdf_file && !$publication->is_external) {
            Storage::disk('public')->delete($publication->pdf_file);
        }

        // Upload new PDF with custom name
        $file = $request->file('pdf_file');
        $extension = $file->getClientOriginalExtension();

        $customName = $request->pdf_name ?? 'publication-' . Str::slug($request->title) . '-' . time() . '.' . $extension;
        $pdfPath = $file->storeAs('publications', $customName, 'public');
        $validated['pdf_file'] = $pdfPath;
    }

    // Handle PDF removal if switching to external
    if ($validated['is_external'] && !$publication->is_external && $publication->pdf_file) {
        Storage::disk('public')->delete($publication->pdf_file);
        $validated['pdf_file'] = null;
        $validated['pdf_name'] = null;
    }

    // Handle image upload
    if ($request->hasFile('image')) {
        // Delete old image
        if ($publication->image_url) {
            Storage::disk('public')->delete($publication->image_url);
        }

        // Upload new image with custom name
        $file = $request->file('image');
        $extension = $file->getClientOriginalExtension();

        $customName = $request->image_name
            ? Str::slug($request->image_name) . '.' . $extension
            : 'publication-' . Str::slug($request->title) . '-' . time() . '.' . $extension;

        $imagePath = $file->storeAs('publications/images', $customName, 'public');
        $validated['image_url'] = $imagePath;
    }

    // Update image name if changed
    if ($request->has('image_name') && $request->image_name !== $publication->image_name && !$request->hasFile('image')) {
        $validated['image_name'] = $request->image_name;

        // Rename existing file if no new file uploaded
        if ($publication->image_url && !$request->hasFile('image') && !$request->has('remove_image')) {
            $oldPath = $publication->image_url;
            $extension = pathinfo($oldPath, PATHINFO_EXTENSION);
            $newFileName = Str::slug($request->image_name) . '.' . $extension;
            $newPath = 'publications/images/' . $newFileName;

            Storage::disk('public')->move($oldPath, $newPath);
            $validated['image_url'] = $newPath;
        }
    }

    // Generate auto keywords
    if (empty($validated['news_keywords']) && $request->title) {
        $validated['news_keywords'] = $this->generateKeywords($request->title);
    }

    if (empty($validated['image_keywords']) && $request->title) {
        $validated['image_keywords'] = $this->generateKeywords($request->title);
    }

    // Generate auto meta description
    if (empty($validated['meta_description']) && $request->description) {
        $validated['meta_description'] = Str::limit(strip_tags($request->description), 160);
    }

    // Update slug if title changed
    if ($request->title !== $publication->title) {
        $validated['slug'] = Str::slug($request->title);

        // Check if slug already exists (excluding current publication)
        $count = Publication::where('slug', $validated['slug'])
            ->where('id', '!=', $publication->id)
            ->count();
        if ($count > 0) {
            $validated['slug'] = $validated['slug'] . '-' . time();
        }
    }

    $publication->update($validated);

    return redirect()->route('admin.publications.index')
        ->with('success', 'Publication updated successfully.');
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Publication $publication)
    {
        // Delete image if exists
        if ($publication->image_url) {
            Storage::disk('public')->delete($publication->image_url);
        }

        // Delete PDF if exists and not external
        if (!$publication->is_external && $publication->pdf_file) {
            Storage::disk('public')->delete($publication->pdf_file);
        }

        $publication->delete();

        return redirect()->route('admin.publications.index')
            ->with('success', 'Publication deleted successfully.');
    }

    /**
     * Display publications for frontend.
     */
    public function indexPublic()
    {
        $publicationsHero = Hero::where('page', 'publications')->first();

        $publications = Publication::published()
            ->latest('publication_date')
            ->paginate(12);

        return view('publications.index', compact('publicationsHero', 'publications'));
    }

    /**
     * Show single publication for frontend.
     */
    public function showPublic($slug)
    {
        $publication = Publication::published()
            ->where('slug', $slug)
            ->firstOrFail();

        return view('publications.show', compact('publication'));
    }

    /**
     * Preview PDF for frontend.
     */
    public function preview($id)
    {
        $publication = Publication::findOrFail($id);

        if (!$publication->pdf_file || $publication->is_external) {
            abort(404);
        }

        $path = storage_path('app/public/' . $publication->pdf_file);

        if (!file_exists($path)) {
            abort(404);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"'
        ]);
    }

    /**
     * Download PDF.
     */
    public function download($id)
    {
        $publication = Publication::findOrFail($id);

        if (!$publication->pdf_file || $publication->is_external) {
            abort(404);
        }

        $path = storage_path('app/public/' . $publication->pdf_file);

        if (!file_exists($path)) {
            abort(404);
        }

        // Increment download count
        $publication->increment('download_count');

        return response()->download($path, $publication->pdf_name ?? basename($path));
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

        // Tambahkan kata umum untuk publications
        $commonKeywords = ['publication', 'research', 'paper', 'report', 'article', 'study'];
        $keywords = array_merge($keywords, $commonKeywords);

        // Hapus duplikat dan join dengan koma
        $keywords = array_unique($keywords);
        return implode(',', array_slice($keywords, 0, 10));
    }

    public function publish(Publication $publication)
    {
        $publication->update(['status' => 'published']);
        return redirect()->back()->with('success', 'Publication published successfully.');
    }

    public function unpublish(Publication $publication)
    {
        $publication->update(['status' => 'draft']);
        return redirect()->back()->with('success', 'Publication unpublished successfully.');
    }
}
