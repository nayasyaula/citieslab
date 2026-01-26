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
            --color-gray: #718096;
        }

        /* Hero Section */
        .publication-detail-hero {
            position: relative;
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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

        /* Main Content - Split Layout (SAMA SEPERTI NEWS & EVENTS) */
        .publication-main-content {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 4rem;
            margin-top: 2rem;
            align-items: start;
        }

        @media (max-width: 1024px) {
            .publication-main-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        /* Left Column - Image Section (LANDSCAPE) */
        .publication-image-column {
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        /* IMAGE LANDSCAPE 16:9 */
        .image-wrapper {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%;
            /* 16:9 Aspect Ratio */
        }

        .main-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #f4f4f4;
        }

        .main-image:hover {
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

        .image-wrapper:hover .image-overlay {
            transform: translateY(0);
        }

        .image-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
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

        /* Right Column - Content dengan SCROLL TERPISAH */
        .content-column {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-height: calc(100vh - 200px);
            overflow-y: auto;
            padding-right: 1rem;
            position: sticky;
            top: 2rem;
        }

        /* Custom Scrollbar */
        .content-column::-webkit-scrollbar {
            width: 6px;
        }

        .content-column::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 10px;
        }

        .content-column::-webkit-scrollbar-thumb {
            background: var(--color-primary);
            border-radius: 10px;
        }

        .content-column::-webkit-scrollbar-thumb:hover {
            background: var(--color-secondary);
        }

        /* Publication Header */
        .publication-header {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .publication-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .publication-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .publication-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Publication Type Badge */
        .publication-type {
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.2);
        }

        .type-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
        }

        .type-external {
            background: linear-gradient(135deg, var(--color-accent) 0%, #2a8c7f 100%);
            color: white;
        }

        .type-pdf {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
        }

        /* Publication Details Section */
        .publication-details-section {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            padding: 3rem;
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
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

        /* Publication Description */
        .publication-description {
            font-size: 1.125rem;
            line-height: 1.9;
            color: #4A5568;
            width: 100%;
        }

        .publication-description>* {
            margin-bottom: 1.75rem;
            text-align: justify;
        }

        .publication-description>*:last-child {
            margin-bottom: 0;
        }

        /* Untuk konten dari WYSIWYG editor */
        .publication-description img {
            max-width: 100%;
            height: auto;
            border-radius: 10px;
            margin: 1.5rem 0;
        }

        .publication-description h2,
        .publication-description h3,
        .publication-description h4 {
            color: var(--color-dark);
            margin-top: 2rem;
            margin-bottom: 1rem;
        }

        .publication-description ul,
        .publication-description ol {
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .publication-description li {
            margin-bottom: 0.5rem;
        }

        .publication-description blockquote {
            border-left: 4px solid var(--color-primary);
            padding-left: 1.5rem;
            margin: 1.5rem 0;
            font-style: italic;
            color: #4A5568;
        }

        /* Description Content */
        .description-content {
            width: 100%;
        }

        .description-content p {
            margin-bottom: 1.5rem;
            line-height: 1.8;
        }

        .description-content p:last-child {
            margin-bottom: 0;
        }

        .description-content img {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            margin: 1rem 0;
        }

        /* No Description State */
        .no-description {
            text-align: center;
            padding: 3rem 2rem;
            background: #F7FAFC;
            border-radius: 12px;
            color: #718096;
        }

        .no-description svg {
            margin-bottom: 1rem;
            opacity: 0.6;
        }

        .no-description p {
            font-style: italic;
            margin: 0;
        }

        /* File Info Container */
.file-info {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 3rem;
    margin-top: 4rem;
}

/* File Information Section */
.file-info-section {
    background: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    padding: 2.5rem;
    height: fit-content;
}

.file-info-section .section-title {
    font-size: 1.75rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 2rem;
    padding-bottom: 0.75rem;
    border-bottom: 3px solid var(--color-primary);
    position: relative;
}

.file-info-section .section-title::after {
    content: '';
    position: absolute;
    bottom: -3px;
    left: 0;
    width: 80px;
    height: 3px;
    background: var(--color-accent);
}

/* Info Grid */
.info-grid {
    display: grid;
    gap: 1.5rem;
}

.info-card {
    background: #F7FAFC;
    border-radius: 16px;
    padding: 1.5rem;
    border-left: 4px solid var(--color-primary);
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    display: flex;
    align-items: flex-start;
    gap: 1rem;
}

.info-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    background: white;
}

.info-icon {
    width: 50px;
    height: 50px;
    background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-primary) 100%);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
}

.info-icon svg {
    width: 24px;
    height: 24px;
    color: white;
}

.info-content h4 {
    font-size: 0.95rem;
    color: #718096;
    margin-bottom: 0.5rem;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.info-content p {
    font-size: 1.2rem;
    font-weight: 600;
    color: var(--color-dark);
    line-height: 1.4;
}

/* Right Side Content */
.file-info-right {
    display: flex;
    flex-direction: column;
    gap: 3rem;
}

/* PDF Preview Section */
.pdf-preview-section {
    background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
    border-radius: 20px;
    padding: 2.5rem;
    border: 2px dashed #CBD5E0;
    text-align: center;
    transition: all 0.3s ease;
    height: fit-content;
}

.pdf-preview-section:hover {
    border-color: var(--color-primary);
    transform: translateY(-3px);
    box-shadow: 0 15px 35px rgba(29, 84, 108, 0.1);
}

.pdf-icon {
    font-size: 3.5rem;
    margin-bottom: 1.5rem;
    color: var(--color-primary);
}

.pdf-title {
    font-size: 1.5rem;
    font-weight: 700;
    color: var(--color-dark);
    margin-bottom: 0.5rem;
}

.pdf-subtitle {
    color: #718096;
    font-size: 1rem;
    margin-bottom: 2rem;
}

/* External Link Section */
.external-link-section {
    background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-primary) 100%);
    color: white;
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
    padding: 2.5rem;
    text-align: center;
    height: fit-content;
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
    text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.3);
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
    width: 100%;
    max-width: 100%;
    box-sizing: border-box;
}

.external-link:hover {
    background: rgba(255, 255, 255, 0.25);
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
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
    background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-primary) 100%);
    color: white;
}

.btn-download:hover {
    transform: translateY(-3px);
    box-shadow: 0 15px 30px rgba(29, 84, 108, 0.4);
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
    box-shadow: 0 10px 25px rgba(29, 84, 108, 0.3);
}

/* Error State */
.pdf-preview-section.error-state {
    background: #fee;
    border-color: #f56565;
}

.pdf-preview-section.error-state .pdf-icon {
    color: #f56565;
}

.pdf-preview-section.error-state .pdf-title {
    color: #f56565;
}

.pdf-preview-section.error-state .pdf-subtitle {
    color: #f56565;
}

/* Responsive Design */
@media (max-width: 1024px) {
    .file-info {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    
    .file-info-right {
        gap: 2rem;
    }
}

@media (max-width: 768px) {
    .file-info {
        margin-top: 3rem;
    }
    
    .file-info-section,
    .pdf-preview-section,
    .external-link-section {
        padding: 2rem;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: row;
        flex-wrap: wrap;
    }
    
    .btn-action {
        flex: 1;
        min-width: 200px;
    }
}

@media (max-width: 480px) {
    .file-info-section,
    .pdf-preview-section,
    .external-link-section {
        padding: 1.5rem;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn-action {
        width: 100%;
    }
    
    .external-link {
        font-size: 0.9rem;
        padding: 0.75rem 1rem;
    }
}

        /* Admin Actions */
        .admin-actions {
            background: linear-gradient(135deg, #F0FFF4 0%, #E6FFFA 100%);
            border-radius: 16px;
            padding: 2rem;
            border: 2px solid var(--color-accent);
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

        /* Animation */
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

        /* Responsive Design */
        @media (max-width: 1024px) {
            .publication-main-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .publication-image-column {
                position: static;
            }

            /* HAPUS scrolling untuk mobile */
            .content-column {
                max-height: none;
                overflow-y: visible;
                position: static;
                padding-right: 0;
            }

            .content-column::-webkit-scrollbar {
                display: none;
            }

            .image-wrapper {
                padding-bottom: 66.67%;
                /* 3:2 ratio untuk tablet */
            }

            .info-grid {
                grid-template-columns: 1fr;
            }

            .admin-buttons {
                grid-template-columns: 1fr;
            }
        }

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

            .publication-header {
                padding: 2.5rem 2rem;
            }

            .publication-title {
                font-size: 2.2rem;
            }

            .publication-subtitle {
                font-size: 1.2rem;
            }

            .image-wrapper {
                padding-bottom: 75%;
                /* 4:3 ratio untuk mobile */
            }

            .publication-details-section,
            .file-info-section,
            .pdf-preview-section,
            .external-link-section {
                padding: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .publication-title {
                font-size: 1.8rem;
            }

            .image-wrapper {
                padding-bottom: 100%;
                /* 1:1 ratio untuk mobile kecil */
            }
        }
    </style>

    <!-- Hero Section -->
    @php
        // Ambil hero dari Hero model untuk page 'publications'
        $publicationsHero = \App\Models\Hero::where('page', 'publications')->first();
    @endphp

    <section class="publication-detail-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">Publication Details</h1>
                <p class="hero-subtitle">Explore comprehensive information about our research</p>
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

        <!-- Main Content - Split Layout (SAMA SEPERTI NEWS & EVENTS) -->
        <div class="publication-main-content">
            <!-- Left Column - Image (Landscape) -->
            @if ($publication->image_url)
                @php
                    $imageUrl = null;
                    $imagePath = $publication->image_url;

                    // Handle image path
                    if (str_contains($imagePath, 'http://') || str_contains($imagePath, 'https://')) {
                        $imagePath = str_replace(url('/storage/'), '', $imagePath);
                        $imagePath = str_replace('storage/', '', $imagePath);
                        $fileExists = Storage::disk('public')->exists($imagePath);
                        $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                    } else {
                        $fileExists = Storage::disk('public')->exists($imagePath);
                        $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                    }
                @endphp

                @if ($imageUrl)
                    <div class="publication-image-column animate-fade-in">
                        <div class="image-wrapper">
                            <img src="{{ $imageUrl }}" alt="{{ $publication->title }}" class="main-image" loading="lazy"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                            <div class="image-overlay">
                                @if ($publication->badge_text)
                                    <div class="image-badge">{{ $publication->badge_text }}</div>
                                @endif
                                <h3 class="image-title">{{ $publication->title }}</h3>
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Right Column - Content dengan SCROLL TERPISAH -->
            <div class="content-column">
                <!-- Publication Header -->
                <div class="publication-header animate-fade-in">
                    @if ($publication->badge_text)
                        <div class="publication-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                            {{ $publication->badge_text }}
                        </div>
                    @endif

                    <h1 class="publication-title">{{ $publication->title }}</h1>

                    <!-- Publication Type -->
                    <div class="publication-type">
                        @php
                            $typeClass = $publication->is_external ? 'type-external' : 'type-pdf';
                            $typeText = $publication->is_external ? 'External Link' : 'PDF Document';
                        @endphp

                        <div class="type-badge {{ $typeClass }}">
                            {{ $typeText }}
                        </div>
                    </div>
                </div>

                <!-- Publication Details -->
                <div class="publication-details-section animate-fade-in">
                    <h2 class="section-title">Description</h2>

                    <div class="publication-description">
                        @if ($publication->description && trim($publication->description) !== '')
                            <div class="description-content">
                                {!! $publication->description !!}
                            </div>
                        @else
                            <div class="no-description">
                                <svg xmlns="http://www.w3.org/2000/svg" width="48" height="48" fill="none"
                                    viewBox="0 0 24 24" stroke="#718096">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p>No description available for this publication.</p>
                            </div>
                        @endif
                    </div>
                </div>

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
        <div class="file-info">
            <!-- Left Column - Publication Details -->
            <div class="file-info-section animate-fade-in">
                <h2 class="section-title">Publication Details</h2>
                <div class="info-grid">
                    <div class="info-card">
                        <div class="info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="info-content">
                            <h4>Publication Date</h4>
                            <p>{{ $publication->created_at->format('F d, Y') }}</p>
                        </div>
                    </div>
                    <div class="info-card">
                        <div class="info-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div class="info-content">
                            <h4>Document Type</h4>
                            <p>{{ $publication->is_external ? 'External Link' : 'PDF Document' }}</p>
                        </div>
                    </div>
                </div>
            </div>
        
            <!-- Right Column - PDF/External Link -->
            <div class="file-info-right">
                @if ($publication->is_external)
                    <!-- External Link Section -->
                    <div class="external-link-section animate-fade-in">
                        <div class="external-icon">🔗</div>
                        <h3 class="external-title">External Publication</h3>
                        <p>This publication is hosted on an external website.</p>
                        <a href="{{ $publication->external_url }}" class="external-link" target="_blank" rel="noopener noreferrer">
                            {{ $publication->external_url }}
                        </a>
                        <p>Click the link above to access the full content.</p>
                    </div>
                @else
                    <!-- PDF Preview Section -->
                    @if ($publication->pdf_file)
                        @php
                            // Cek file PDF
                            $pdfPath = $publication->pdf_file;
                            $fileExists = false;
                            $fileSize = 0;
                            $storageUrl = null;
        
                            $possiblePaths = [
                                $pdfPath,
                                'public/' . $pdfPath,
                                ltrim($pdfPath, '/'),
                                str_replace('storage/', '', $pdfPath),
                                str_replace('public/', '', $pdfPath),
                                basename($pdfPath),
                                'publications/pdfs/' . basename($pdfPath),
                            ];
        
                            foreach ($possiblePaths as $path) {
                                $cleanPath = trim($path, '/');
                                if (Storage::disk('public')->exists($cleanPath)) {
                                    $fileExists = true;
                                    $fileSize = Storage::disk('public')->size($cleanPath);
                                    $storageUrl = Storage::url($cleanPath);
                                    break;
                                }
                                if (Storage::disk('local')->exists($cleanPath)) {
                                    $fileExists = true;
                                    $fileSize = Storage::disk('local')->size($cleanPath);
                                    $storageUrl = Storage::url($cleanPath);
                                    break;
                                }
                            }
                        @endphp
        
                        @if ($fileExists && $storageUrl)
                            <div class="pdf-preview-section animate-fade-in">
                                <div class="pdf-icon">📄</div>
                                <h4 class="pdf-title">PDF Preview Available</h4>
                                <p class="pdf-subtitle">File Size: {{ round($fileSize / 1024 / 1024, 2) }} MB</p>
                                <div class="action-buttons">
                                    @if (auth()->check() && auth()->user()->is_admin)
                                        <a href="{{ route('publications.download', $publication) }}" class="btn-action btn-download">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                            </svg>
                                            Download PDF
                                        </a>
                                    @endif
                                    <a href="{{ $storageUrl }}" class="btn-action btn-view" target="_blank" rel="noopener noreferrer">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        View Online
                                    </a>
                                </div>
                            </div>
                        @else
                            <div class="pdf-preview-section animate-fade-in error-state">
                                <div class="pdf-icon">⚠️</div>
                                <h4 class="pdf-title">File Not Found</h4>
                                <p class="pdf-subtitle">
                                    The PDF file could not be located.
                                </p>
                            </div>
                        @endif
                    @endif
                @endif
            </div>
        </div>
    </div>


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add animation delay
            const animatedElements = document.querySelectorAll('.animate-fade-in');
            animatedElements.forEach((element, index) => {
                element.style.animationDelay = `${index * 0.1}s`;
            });

            // Smooth scroll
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
