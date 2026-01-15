@extends('layouts.app')

@section('title', $publication->title . ' - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-accent: #2A9D8F;
        }

        /* Hero Section for Publication Detail */
        .publication-detail-hero {
            position: relative;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            min-height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 3rem;
            overflow: hidden;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(12, 43, 78, 0.85);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            text-align: center;
            color: white;
            max-width: 900px;
            padding: 0 2rem;
        }

        .hero-title {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.2;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.3);
        }

        .hero-subtitle {
            font-size: 1.3rem;
            line-height: 1.6;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.3);
        }

        /* Main Container */
        .publication-detail-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        /* Navigation */
        .publication-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--color-light);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            color: var(--color-dark);
            text-decoration: none;
            font-weight: 600;
            padding: 0.875rem 1.75rem;
            background: white;
            border-radius: 10px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
        }

        .btn-back:hover {
            transform: translateX(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
            color: var(--color-primary);
            border-color: var(--color-primary);
        }

        .back-icon {
            width: 20px;
            height: 20px;
            transition: transform 0.3s ease;
        }

        .btn-back:hover .back-icon {
            transform: translateX(-3px);
        }

        .publication-meta {
            display: flex;
            gap: 2rem;
            color: #718096;
            font-size: 0.95rem;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        /* Publication Detail Grid */
        .publication-detail-grid {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 4rem;
            margin-top: 2rem;
        }

        @media (max-width: 1024px) {
            .publication-detail-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        /* Left Column - Main Content */
        .publication-main-content {
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        /* Publication Image Section */
        .publication-image-section {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            background: var(--color-light);
            height: 450px;
        }

        .publication-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .publication-image:hover {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(12, 43, 78, 0.95));
            padding: 2rem;
            color: white;
            transform: translateY(100%);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .publication-image-section:hover .image-overlay {
            transform: translateY(0);
        }

        .image-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Description Section */
        .publication-description-section {
            background: white;
            padding: 3rem;
            border-radius: 20px;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 3px solid var(--color-primary);
            position: relative;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -3px;
            left: 0;
            width: 80px;
            height: 3px;
            background: var(--color-accent);
        }

        .description-content {
            font-size: 1.125rem;
            line-height: 1.9;
            color: #4A5568;
        }

        .description-content p {
            margin-bottom: 1.75rem;
            text-align: justify;
        }

        .description-content p:last-child {
            margin-bottom: 0;
        }

        /* Right Column - Sidebar */
        .publication-sidebar {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            position: sticky;
            top: 2rem;
        }

        /* File Info Card */
        .file-info-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .file-info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.12);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .card-title svg {
            color: var(--color-primary);
        }

        .info-grid {
            display: grid;
            gap: 1rem;
            margin-bottom: 2rem;
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: #F7FAFC;
            border-radius: 10px;
            border-left: 4px solid var(--color-primary);
        }

        .info-label {
            font-weight: 600;
            color: var(--color-dark);
        }

        .info-value {
            color: #4A5568;
            font-weight: 500;
        }

        /* PDF Preview Section */
        .pdf-preview-section {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 16px;
            padding: 2rem;
            border: 2px dashed #CBD5E0;
            text-align: center;
            transition: all 0.3s ease;
        }

        .pdf-preview-section:hover {
            border-color: var(--color-primary);
            transform: translateY(-3px);
        }

        .pdf-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            color: var(--color-primary);
        }

        .pdf-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .pdf-subtitle {
            color: #718096;
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn-action {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            cursor: pointer;
        }

        .btn-download {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
        }

        .btn-download:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(29, 84, 108, 0.25);
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-primary) 100%);
        }

        .btn-view {
            background: white;
            color: var(--color-primary);
            border: 2px solid var(--color-primary);
        }

        .btn-view:hover {
            background: var(--color-primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(29, 84, 108, 0.2);
        }

        /* Admin Actions */
        .admin-actions {
            background: linear-gradient(135deg, #F0FFF4 0%, #E6FFFA 100%);
            border-radius: 16px;
            padding: 2rem;
            border: 2px solid var(--color-accent);
            margin-top: 2rem;
        }

        .admin-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .admin-buttons {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .btn-edit {
            background: var(--color-accent);
            color: white;
        }

        .btn-edit:hover {
            background: #2a8c7f;
            transform: translateY(-2px);
        }

        .btn-delete {
            background: #FC8181;
            color: white;
        }

        .btn-delete:hover {
            background: #F56565;
            transform: translateY(-2px);
        }

        /* External Link Section */
        .external-link-section {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
        }

        .external-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            filter: drop-shadow(0 4px 6px rgba(0, 0, 0, 0.2));
        }

        .external-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .external-link {
            display: inline-block;
            background: rgba(255, 255, 255, 0.15);
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            margin: 1.5rem 0;
            word-break: break-word;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.3s ease;
        }

        .external-link:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .publication-detail-hero {
                min-height: 300px;
                margin-bottom: 2rem;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .publication-detail-container {
                padding: 0 1rem 3rem;
            }

            .publication-nav {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }

            .publication-meta {
                width: 100%;
                justify-content: space-between;
            }

            .publication-image-section {
                height: 350px;
            }

            .publication-description-section {
                padding: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .admin-buttons {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .publication-image-section {
                height: 250px;
            }

            .info-item {
                flex-direction: column;
                gap: 0.5rem;
            }

            .btn-action {
                padding: 0.875rem 1rem;
            }
        }

        /* Animation for content */
        .animate-fade-in {
            animation: fadeIn 0.8s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="publication-detail-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">Publication Details</h1>
                <p class="hero-subtitle">Explore comprehensive information about {{ $publication->title }}</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="publication-detail-container">
        <!-- Navigation -->
        <nav class="publication-nav animate-fade-in">
            <a href="{{ route('publications.index') }}" class="btn-back">
                <svg class="back-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Publications
            </a>

            <div class="publication-meta">
                <div class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Published: {{ $publication->created_at->format('F d, Y') }}</span>
                </div>
                @if ($publication->updated_at != $publication->created_at)
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                        </svg>
                        <span>Updated: {{ $publication->updated_at->format('F d, Y') }}</span>
                    </div>
                @endif
            </div>
        </nav>

        <!-- Main Grid -->
        <div class="publication-detail-grid">
            <!-- Left Column - Main Content -->
            <div class="publication-main-content">
                <!-- Image Section -->
                <div class="publication-image-section animate-fade-in">
                    @php
                        $imageUrl = null;
                        if ($publication->image_url) {
                            $imagePath = $publication->image_url;

                            // Jika mengandung URL lengkap, ekstrak path-nya
                            if (str_contains($imagePath, 'http://') || str_contains($imagePath, 'https://')) {
                                // Hapus domain dan 'storage/'
                                $imagePath = str_replace(url('/storage/'), '', $imagePath);
                                $imagePath = str_replace('storage/', '', $imagePath);

                                // Cek apakah file ada di storage
                                $fileExists = Storage::disk('public')->exists($imagePath);

                                if ($fileExists) {
                                    $imageUrl = Storage::url($imagePath);
                                } else {
                                    // Coba ekstrak hanya filename jika path kompleks
                                    $filename = basename($imagePath);
                                    $newPath = 'publications/images/' . $filename;
                                    $fileExists = Storage::disk('public')->exists($newPath);
                                    $imageUrl = $fileExists ? Storage::url($newPath) : null;
                                }
                            } else {
                                // Jika sudah path relatif
                                $fileExists = Storage::disk('public')->exists($imagePath);
                                $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                            }
                        }
                    @endphp

                    @if ($imageUrl)
                        <img src="{{ $imageUrl }}" alt="{{ $publication->title }}" class="publication-image"
                            loading="lazy"
                            onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                        <div class="image-overlay">
                            @if ($publication->badge_text)
                                <div class="image-badge">{{ $publication->badge_text }}</div>
                            @endif
                            <h3 class="image-title">{{ $publication->title }}</h3>
                        </div>
                    @else
                        <div class="image-placeholder"
                            style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; flex-direction: column; gap: 1rem; color: var(--color-dark);">
                            <div style="font-size: 4rem; opacity: 0.5;">
                                @if ($publication->is_external)
                                    🔗
                                @else
                                    📄
                                @endif
                            </div>
                            <div style="font-size: 1.1rem; font-weight: 500; color: #718096;">
                                {{ $publication->is_external ? 'External Publication' : 'PDF Publication' }}
                            </div>
                            @if ($publication->badge_text)
                                <div class="image-badge" style="margin-top: 1rem;">{{ $publication->badge_text }}</div>
                            @endif
                        </div>
                    @endif
                </div>

                <!-- Description Section -->
                <div class="publication-description-section animate-fade-in">
                    <h2 class="section-title">Description</h2>
                    <div class="description-content">
                        {!! nl2br(e($publication->description)) !!}
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="publication-sidebar">
                @if ($publication->is_external)
                    <!-- External Link Section -->
                    <div class="external-link-section animate-fade-in">
                        <div class="external-icon">🔗</div>
                        <h3 class="external-title">External Publication</h3>
                        <p>This publication is hosted on an external website.</p>
                        <a href="{{ $publication->external_url }}" class="external-link" target="_blank"
                            rel="noopener noreferrer">
                            {{ $publication->external_url }}
                        </a>
                        <p>Click the link above to access the full content.</p>
                    </div>
                @else
                   <!-- PDF File Section -->
<div class="file-info-card animate-fade-in">
    <h3 class="card-title">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
        </svg>
        Publication Details
    </h3>

    <div class="info-grid">
        <div class="info-item">
            <span class="info-label">Type:</span>
            <span class="info-value">PDF Document</span>
        </div>
        @if ($publication->badge_text)
            <div class="info-item">
                <span class="info-label">Category:</span>
                <span class="info-value">{{ $publication->badge_text }}</span>
            </div>
        @endif
        
        @if ($publication->pdf_file)
            @php
                // Debug: Tampilkan path untuk debugging
                // echo "PDF File Path: " . $publication->pdf_file . "<br>";
                
                // Coba beberapa kemungkinan path
                $pdfPath = $publication->pdf_file;
                $fileExists = false;
                $fileSize = 0;
                $storageUrl = null;
                
                // Cek berbagai kemungkinan path
                $possiblePaths = [
                    $pdfPath, // Original path
                    'public/' . $pdfPath, // Dengan prefix public/
                    ltrim($pdfPath, '/'), // Tanpa slash depan
                    str_replace('storage/', '', $pdfPath), // Tanpa storage prefix
                    str_replace('public/', '', $pdfPath), // Tanpa public prefix
                    basename($pdfPath), // Hanya filename
                    'publications/pdfs/' . basename($pdfPath), // Standard path
                ];
                
                // Coba setiap path
                foreach ($possiblePaths as $path) {
                    // Bersihkan path dari karakter yang tidak perlu
                    $cleanPath = trim($path, '/');
                    
                    if (Storage::disk('public')->exists($cleanPath)) {
                        $fileExists = true;
                        $fileSize = Storage::disk('public')->size($cleanPath);
                        $storageUrl = Storage::url($cleanPath);
                        // echo "Found at: " . $cleanPath . "<br>";
                        break;
                    }
                    
                    // Coba juga di local storage
                    if (Storage::disk('local')->exists($cleanPath)) {
                        $fileExists = true;
                        $fileSize = Storage::disk('local')->size($cleanPath);
                        $storageUrl = Storage::url($cleanPath);
                        // echo "Found in local: " . $cleanPath . "<br>";
                        break;
                    }
                }
            @endphp

            {{-- <div class="info-item">
                <span class="info-label">Status:</span>
                <span class="info-value" style="color: {{ $fileExists ? 'var(--color-accent)' : '#F56565' }}; font-weight: 700;">
                    {{ $fileExists ? 'Available' : 'File Not Found' }}
                </span>
            </div> --}}
            
            @if ($fileExists)
                <div class="info-item">
                    <span class="info-label">File Size:</span>
                    <span class="info-value">{{ round($fileSize / 1024 / 1024, 2) }} MB</span>
                </div>
            @endif
        @else
            <div class="info-item">
                <span class="info-label">Status:</span>
                <span class="info-value" style="color: #718096;">No PDF file attached</span>
            </div>
        @endif
    </div>

    @if ($publication->pdf_file && $fileExists && $storageUrl)
        <!-- PDF Preview -->
        <div class="pdf-preview-section">
            <div class="pdf-icon">📄</div>
            <h4 class="pdf-title">PDF Preview Available</h4>
            <p class="pdf-subtitle">Click below to view or download the document</p>

            <div class="action-buttons">
                <!-- Download Button -->
                @if(auth()->check() && auth()->user()->is_admin)
                    <a href="{{ route('publications.download', $publication) }}"
                        class="btn-action btn-download">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Download PDF
                    </a>
                @endif

                <!-- View Online Button -->
                <a href="{{ $storageUrl }}" 
                   class="btn-action btn-view"
                   target="_blank"
                   rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    View Online
                </a>
            </div>
        </div>
        
        <!-- Debug info for admin -->
        @if(auth()->check() && auth()->user()->is_admin)
            <div style="margin-top: 1rem; padding: 0.75rem; background: #f8fafc; border-radius: 8px; font-size: 0.8rem; color: #718096;">
                <strong>Debug Info:</strong><br>
                Original Path: {{ $publication->pdf_file }}<br>
                Storage URL: {{ $storageUrl }}<br>
                File Exists: {{ $fileExists ? 'Yes' : 'No' }}<br>
                File Size: {{ $fileSize }} bytes
            </div>
        @endif
    @elseif($publication->pdf_file && !$fileExists)
        <!-- File Not Found Message -->
        <div class="pdf-preview-section" style="background: #fee; border-color: #f56565;">
            <div class="pdf-icon" style="color: #f56565;">⚠️</div>
            <h4 class="pdf-title" style="color: #f56565;">File Not Found</h4>
            <p class="pdf-subtitle" style="color: #f56565;">
                The PDF file could not be located at: {{ $publication->pdf_file }}
            </p>
            
            @if(auth()->check() && auth()->user()->is_admin)
                <div style="margin-top: 1rem; padding: 0.75rem; background: rgba(245, 101, 101, 0.1); border-radius: 8px; font-size: 0.8rem;">
                    <strong>Admin Note:</strong> Please check the file path in the database or re-upload the PDF.
                </div>
            @endif
        </div>
    @endif
</div>
                @endif

                <!-- Admin Actions -->
                @if (auth()->check() && auth()->user()->is_admin)
                    <div class="admin-actions animate-fade-in">
                        <h4 class="admin-title">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Admin Actions
                        </h4>

                        <div class="admin-buttons">
                            <a href="{{ route('publications.edit', $publication) }}" class="btn-action btn-edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>

                            <form action="{{ route('publications.destroy', $publication) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this publication? This action cannot be undone.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-action btn-delete">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation delay for elements
            const animatedElements = document.querySelectorAll('.animate-fade-in');
            animatedElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.1}s`;
            });

            // Smooth scroll for better UX
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const target = document.querySelector(this.getAttribute('href'));
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });
        });
    </script>
@endsection
