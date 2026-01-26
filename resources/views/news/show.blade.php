@extends('layouts.app')

@section('title', $news->title . ' - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-accent: #2A9D8F;
        }

        /* Hero Section */
        .news-detail-hero {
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
        .news-detail-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        /* Navigation */
        .news-nav {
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

        .news-meta {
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

        /* Main Content - Split Layout */
        .news-main-content {
            display: grid;
            grid-template-columns: 1fr 1.2fr;
            gap: 4rem;
            margin-top: 2rem;
            align-items: start;
        }

        /* Left Column - Image Section */
        .news-image-column {
            position: sticky;
            top: 2rem;
            height: fit-content;
        }

        /* IMAGE LANDSCAPE */
        .image-wrapper {
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            position: relative;
            width: 100%;
            height: 0;
            padding-bottom: 56.25%; /* 16:9 Aspect Ratio untuk landscape */
        }

        .main-image {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
            background-color: #f4f4f4; /* Background jika gambar loading */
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

        .image-caption {
            font-size: 0.95rem;
            opacity: 0.9;
        }

        /* Right Column - Content dengan SCROLLING TERPISAH */
        .content-column {
            display: flex;
            flex-direction: column;
            gap: 2rem;
            max-height: calc(100vh - 200px); /* Batas tinggi */
            overflow-y: auto; /* Scroll vertikal */
            padding-right: 1rem; /* Space untuk scrollbar */
            position: sticky;
            top: 2rem;
        }

        /* Custom Scrollbar untuk content column */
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

        /* News Header */
        .news-header {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            padding: 3rem;
            border-radius: 20px;
            position: relative;
            overflow: hidden;
        }

        .news-badge {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            font-size: 0.9rem;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 1.5rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            transition: all 0.3s ease;
        }

        .news-badge:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .news-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .news-subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            line-height: 1.6;
            margin-bottom: 2rem;
        }

        /* Article Content */
        .article-content {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            padding: 3rem;
        }

        .content-section {
            margin-bottom: 3rem;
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

        .news-description {
            font-size: 1.125rem;
            line-height: 1.9;
            color: #4A5568;
        }

        .news-description p {
            margin-bottom: 1.75rem;
            text-align: justify;
        }

        .news-description p:last-child {
            margin-bottom: 0;
        }

        /* Share Section - DI LUAR MAIN CONTENT */
        .share-section {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 16px;
            padding: 3rem;
            text-align: center;
            border: 2px solid var(--color-primary);
            margin-top: 3rem;
            grid-column: 1 / -1; /* Span full width */
        }

        .share-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .share-btn {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 1rem 2rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            background: white;
            color: var(--color-dark);
            border: 2px solid #E2E8F0;
            min-width: 160px;
            justify-content: center;
            font-size: 1.05rem;
        }

        .share-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .share-btn.facebook:hover {
            background: #1877F2;
            color: white;
            border-color: #1877F2;
        }

        .share-btn.twitter:hover {
            background: #1DA1F2;
            color: white;
            border-color: #1DA1F2;
        }

        .share-btn.linkedin:hover {
            background: #0077B5;
            color: white;
            border-color: #0077B5;
        }

        .share-btn.whatsapp:hover {
            background: #25D366;
            color: white;
            border-color: #25D366;
        }

        /* Related News */
        .related-news {
            margin-top: 4rem;
            padding-top: 3rem;
            border-top: 2px solid var(--color-light);
            grid-column: 1 / -1; /* Span both columns */
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .section-title-main {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
        }

        .view-all {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .view-all:hover {
            gap: 1rem;
            color: var(--color-secondary);
        }

        .related-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
        }

        .related-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-decoration: none;
            color: inherit;
            display: block;
        }

        .related-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.15);
        }

        .card-image {
            height: 200px;
            overflow: hidden;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .related-card:hover .card-image img {
            transform: scale(1.1);
        }

        .card-content {
            padding: 1.5rem;
        }

        .card-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.75rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            color: #718096;
            font-size: 0.9rem;
            margin-top: 1rem;
        }

        .read-more {
            color: var(--color-primary);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .related-card:hover .read-more {
            color: var(--color-accent);
            transform: translateX(5px);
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
            .news-main-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }

            .news-image-column {
                position: static;
            }

            .image-wrapper {
                padding-bottom: 66.67%; /* 3:2 ratio untuk tablet */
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

            .share-section {
                margin-top: 2rem;
            }
        }

        @media (max-width: 768px) {
            .news-detail-hero {
                min-height: 300px;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .news-detail-container {
                padding: 0 1rem 3rem;
            }

            .news-nav {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }

            .news-meta {
                width: 100%;
                justify-content: space-between;
            }

            .news-header {
                padding: 2.5rem 2rem;
            }

            .news-title {
                font-size: 2.2rem;
            }

            .image-wrapper {
                padding-bottom: 75%; /* 4:3 ratio untuk mobile */
            }

            .article-content {
                padding: 2rem;
            }

            .share-buttons {
                flex-direction: column;
                align-items: center;
            }

            .share-btn {
                width: 100%;
                max-width: 300px;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .section-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .news-title {
                font-size: 1.8rem;
            }

            .share-section {
                padding: 2rem 1.5rem;
            }

            .share-btn {
                padding: 0.875rem 1.5rem;
                min-width: auto;
            }

            .image-wrapper {
                padding-bottom: 100%; /* 1:1 ratio untuk mobile kecil */
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="news-detail-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">News Article</h1>
                <p class="hero-subtitle">Stay updated with the latest insights and announcements</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="news-detail-container">
        <!-- Navigation -->
        <nav class="news-nav animate-fade-in">
            <a href="{{ route('news') }}" class="btn-back">
                <svg class="back-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to News
            </a>

            <div class="news-meta">
                <div class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span>Published: {{ $news->publish_date->format('F d, Y') }}</span>
                </div>
                @if ($news->read_time)
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>{{ $news->read_time }} min read</span>
                    </div>
                @endif
            </div>
        </nav>

        <!-- Main Content - Split Layout -->
        <div class="news-main-content">
            <!-- Left Column - Image (Landscape) -->
            @if ($news->image_url)
                @php
                    $imageUrl = null;
                    $imagePath = $news->image_url;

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
                    <div class="news-image-column animate-fade-in">
                        <div class="image-wrapper">
                            <img src="{{ $imageUrl }}" alt="{{ $news->title }}" class="main-image" loading="lazy"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                            <div class="image-overlay">
                                <h3 class="image-title">{{ $news->title }}</h3>
                                @if ($news->image_caption)
                                    <p class="image-caption">{{ $news->image_caption }}</p>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif
            @endif

            <!-- Right Column - Content dengan SCROLL TERPISAH -->
            <div class="content-column">
                <!-- News Header -->
                <div class="news-header animate-fade-in">
                    @if ($news->badge_text)
                        <div class="news-badge">{{ $news->badge_text }}</div>
                    @endif
                    <h1 class="news-title">{{ $news->title }}</h1>
                    @if ($news->subtitle)
                        <p class="news-subtitle">{{ $news->subtitle }}</p>
                    @endif
                </div>

                <!-- Article Content -->
                <article class="article-content animate-fade-in">
                    <div class="content-section">
                        <h2 class="section-title">Article</h2>
                        <div class="news-description">
                            {!! nl2br(e($news->description)) !!}
                        </div>
                    </div>
                </article>
            </div>
        </div>

        <!-- Share Section (di luar grid, span full width) -->
        <div class="share-section animate-fade-in">
            <h3 class="share-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                        d="M8.684 13.342C8.886 12.938 9 12.482 9 12c0-.482-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367 2.684zm0 9.316a3 3 0 105.368 2.684 3 3 0 00-5.368-2.684z" />
                </svg>
                Share This Article
            </h3>
            <div class="share-buttons">
                @php
                    $currentUrl = url()->current();
                    $title = urlencode($news->title);
                    $description = urlencode($news->subtitle ?? $news->title);
                @endphp

                <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}&quote={{ $description }}"
                    class="share-btn facebook" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                    </svg>
                    Facebook
                </a>

                <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $title }}&via=citieslab"
                    class="share-btn twitter" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                    </svg>
                    Twitter
                </a>

                <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $currentUrl }}&title={{ $title }}&summary={{ $description }}"
                    class="share-btn linkedin" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                    </svg>
                    LinkedIn
                </a>

                <a href="https://wa.me/?text={{ $title }}%20{{ $currentUrl }}"
                    class="share-btn whatsapp" target="_blank" rel="noopener noreferrer">
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                        viewBox="0 0 24 24">
                        <path
                            d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.76.982.998-3.668-.236-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.9 6.994c-.004 5.45-4.436 9.884-9.884 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.333.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.333 11.893-11.893 0-3.18-1.24-6.162-3.495-8.411" />
                    </svg>
                    WhatsApp
                </a>
            </div>
        </div>

        <!-- Related News Section -->
        @if ($relatedNews->count() > 0)
            <div class="related-news animate-fade-in">
                <div class="section-header">
                    <h2 class="section-title-main">Related News</h2>
                    <a href="{{ route('news') }}" class="view-all">
                        View All News
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>

                <div class="related-grid">
                    @foreach ($relatedNews as $related)
                        @php
                            $relatedImageUrl = null;
                            if ($related->image_url) {
                                $relatedPath = $related->image_url;
                                if (str_contains($relatedPath, 'http://') || str_contains($relatedPath, 'https://')) {
                                    $relatedPath = str_replace(url('/storage/'), '', $relatedPath);
                                    $relatedPath = str_replace('storage/', '', $relatedPath);
                                    $relatedFileExists = Storage::disk('public')->exists($relatedPath);
                                    $relatedImageUrl = $relatedFileExists ? Storage::url($relatedPath) : null;
                                } else {
                                    $relatedFileExists = Storage::disk('public')->exists($relatedPath);
                                    $relatedImageUrl = $relatedFileExists ? Storage::url($relatedPath) : null;
                                }
                            }
                        @endphp

                        <a href="{{ route('news.show', $related->id) }}" class="related-card">
                            <div class="card-image">
                                @if ($relatedImageUrl)
                                    <img src="{{ $relatedImageUrl }}" alt="{{ $related->title }}" loading="lazy"
                                        onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+TmV3cyBDb3ZlcjwvdGV4dD48L3N2Zz4=';">
                                @else
                                    <div
                                        style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--color-secondary) 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
                                        {{ $related->badge_text ?? 'NEWS' }}
                                    </div>
                                @endif
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $related->title }}</h3>
                                <div class="card-meta">
                                    <span>{{ $related->publish_date->format('M d, Y') }}</span>
                                    <span class="read-more">Read More →</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif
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