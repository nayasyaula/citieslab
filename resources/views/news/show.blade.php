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

        /* Main Content */
        .news-main-content {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
            margin-top: 2rem;
        }

        @media (max-width: 1024px) {
            .news-main-content {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        /* Left Column - Article Content */
        .news-article {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
        }

        /* News Header */
        .news-header {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            padding: 4rem 3rem;
            position: relative;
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

        /* News Image Section */
        .news-image-section {
            position: relative;
            height: 500px;
            overflow: hidden;
        }

        .news-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .news-image:hover {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(12, 43, 78, 0.9));
            padding: 2rem;
            color: white;
            transform: translateY(100%);
            transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .news-image-section:hover .image-overlay {
            transform: translateY(0);
        }

        .image-caption {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-top: 0.5rem;
        }

        /* Article Content */
        .article-content {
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

        /* Right Column - Sidebar */
        .news-sidebar {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            position: sticky;
            top: 2rem;
        }

        /* Meta Info Card */
        .meta-info-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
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
        }

        .info-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem;
            background: #F7FAFC;
            border-radius: 10px;
            border-left: 4px solid var(--color-primary);
            transition: all 0.3s ease;
        }

        .info-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .info-label {
            font-weight: 600;
            color: var(--color-dark);
        }

        .info-value {
            color: #4A5568;
            font-weight: 500;
        }

        /* Share Section */
        .share-section {
            background: linear-gradient(135deg, #F7FAFC 0%, #EDF2F7 100%);
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
        }

        .share-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
        }

        .share-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .share-btn {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.875rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            background: white;
            color: var(--color-dark);
            border: 2px solid #E2E8F0;
        }

        .share-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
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

        /* Related News */
        .related-news {
            margin-top: 4rem;
            padding-top: 3rem;
            border-top: 2px solid var(--color-light);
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
                padding: 3rem 2rem;
            }

            .news-title {
                font-size: 2.2rem;
            }

            .news-image-section {
                height: 350px;
            }

            .article-content {
                padding: 2rem;
            }

            .related-grid {
                grid-template-columns: 1fr;
            }

            .admin-buttons {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .news-image-section {
                height: 250px;
            }

            .share-buttons {
                flex-direction: column;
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

        <!-- Main Grid -->
        <div class="news-main-content">
            <!-- Left Column - Article Content -->
            <div class="news-article animate-fade-in">
                <!-- News Header -->
                <div class="news-header">
                    @if ($news->badge_text)
                        <div class="news-badge">{{ $news->badge_text }}</div>
                    @endif
                    <h1 class="news-title">{{ $news->title }}</h1>
                    @if ($news->subtitle)
                        <p class="news-subtitle">{{ $news->subtitle }}</p>
                    @endif
                </div>

                <!-- News Image -->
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
                        <div class="news-image-section">
                            <img src="{{ $imageUrl }}" alt="{{ $news->title }}" class="news-image" loading="lazy"
                                onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                            <div class="image-overlay">
                                <h3 class="image-title">{{ $news->title }}</h3>
                                @if ($news->image_caption)
                                    <p class="image-caption">{{ $news->image_caption }}</p>
                                @endif
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Article Content -->
                <div class="article-content">
                    <div class="content-section">
                        <h2 class="section-title">Article</h2>
                        <div class="news-description">
                            {!! nl2br(e($news->description)) !!}
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="news-sidebar">
                <!-- Meta Info Card -->
                <div class="meta-info-card animate-fade-in">
                    <h3 class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Article Information
                    </h3>

                    <div class="info-grid">
                        {{-- <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="info-value" style="color: var(--color-accent); font-weight: 700;">Published</span>
                        </div> --}}

                        <div class="info-item">
                            <span class="info-label">Published Date:</span>
                            <span class="info-value">{{ $news->publish_date->format('F d, Y') }}</span>
                        </div>

                        @if ($news->read_time)
                            <div class="info-item">
                                <span class="info-label">Reading Time:</span>
                                <span class="info-value">{{ $news->read_time }} minutes</span>
                            </div>
                        @endif

                        @if ($news->author)
                            <div class="info-item">
                                <span class="info-label">Author:</span>
                                <span class="info-value">{{ $news->author }}</span>
                            </div>
                        @endif

                        @if ($news->updated_at != $news->created_at)
                            <div class="info-item">
                                <span class="info-label">Last Updated:</span>
                                <span class="info-value">{{ $news->updated_at->format('F d, Y') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Share Section -->
                <div class="share-section animate-fade-in">
                    <h3 class="share-title">Share This Article</h3>
                    <div class="share-buttons">
                        @php
                            $currentUrl = url()->current();
                            $title = urlencode($news->title);
                        @endphp

                        <a href="https://www.facebook.com/sharer/sharer.php?u={{ $currentUrl }}"
                            class="share-btn facebook" target="_blank" rel="noopener noreferrer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                            </svg>
                            Facebook
                        </a>

                        <a href="https://twitter.com/intent/tweet?url={{ $currentUrl }}&text={{ $title }}"
                            class="share-btn twitter" target="_blank" rel="noopener noreferrer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                            </svg>
                            Twitter
                        </a>

                        <a href="https://www.linkedin.com/shareArticle?mini=true&url={{ $currentUrl }}&title={{ $title }}"
                            class="share-btn linkedin" target="_blank" rel="noopener noreferrer">
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor"
                                viewBox="0 0 24 24">
                                <path
                                    d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                            </svg>
                            LinkedIn
                        </a>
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
                            <a href="{{ route('news.edit', $news) }}" class="btn-action btn-edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>

                            <form action="{{ route('news.destroy', $news) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this news article? This action cannot be undone.')">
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
                                        style="width: 100%; height: 100%; background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600;">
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
