@extends('layouts.app')

@section('title', 'NEWS & EVENTS - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-success: #38A169;
            --color-warning: #D69E2E;
            --color-info: #3182CE;
            --color-accent: #2A9D8F;
            --color-gray: #718096;
            --shadow-light: 0 8px 25px rgba(0, 0, 0, 0.08);
            --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Hero Section - Updated with animations */
        .news-hero {
            position: relative;
            overflow: hidden;
            padding: 6rem 0;
            min-height: 500px;
            height: 70vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .hero-bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            z-index: 1;
            transition: transform 0.8s cubic-bezier(0.4, 0, 0.2, 1);
            transform: scale(1.1);
        }

        .news-hero:hover .hero-bg {
            transform: scale(1.15);
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom,
                    rgba(12, 43, 78, 0.9) 0%,
                    rgba(12, 43, 78, 0.85) 50%,
                    rgba(12, 43, 78, 0.95) 100%);
            z-index: 2;
        }

        .news-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            padding: 0 2rem;
            max-width: 900px;
            width: 100%;
            opacity: 0;
            transform: translateY(30px);
            animation: heroFadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.3s forwards;
        }

        @keyframes heroFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            margin-bottom: 1.5rem;
            line-height: 1.1;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-shadow: 2px 2px 10px rgba(0, 0, 0, 0.4);
            opacity: 0;
            transform: translateY(40px);
            animation: titleSlideIn 1s cubic-bezier(0.4, 0, 0.2, 1) 0.6s forwards;
        }

        @keyframes titleSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-divider {
            width: 100px;
            height: 4px;
            background: linear-gradient(90deg,
                    var(--color-accent) 0%,
                    rgba(255, 255, 255, 0.8) 50%,
                    var(--color-accent) 100%);
            margin: 0 auto 2.5rem;
            border-radius: 2px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: scaleX(0);
            animation: dividerExpand 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1s forwards;
        }

        .hero-divider::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg,
                    transparent 0%,
                    rgba(255, 255, 255, 0.6) 50%,
                    transparent 100%);
            animation: shine 2s ease-in-out 1.5s infinite;
        }

        @keyframes dividerExpand {
            to {
                opacity: 1;
                transform: scaleX(1);
            }
        }

        @keyframes shine {
            to {
                left: 100%;
            }
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2vw, 1.4rem);
            line-height: 1.6;
            opacity: 0.95;
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            text-shadow: 1px 1px 6px rgba(0, 0, 0, 0.3);
            opacity: 0;
            transform: translateY(30px);
            animation: subtitleFadeIn 1s cubic-bezier(0.4, 0, 0.2, 1) 1.2s forwards;
        }

        @keyframes subtitleFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Floating elements animation */
        .floating-elements {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
            z-index: 2;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
        }

        .floating-element:nth-child(1) {
            width: 40px;
            height: 40px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 25s;
        }

        .floating-element:nth-child(2) {
            width: 30px;
            height: 30px;
            top: 60%;
            left: 85%;
            animation-delay: 5s;
            animation-duration: 20s;
        }

        .floating-element:nth-child(3) {
            width: 25px;
            height: 25px;
            top: 80%;
            left: 15%;
            animation-delay: 10s;
            animation-duration: 30s;
        }

        .floating-element:nth-child(4) {
            width: 35px;
            height: 35px;
            top: 30%;
            left: 75%;
            animation-delay: 15s;
            animation-duration: 22s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.1;
            }

            25% {
                transform: translateY(-20px) rotate(90deg);
                opacity: 0.3;
            }

            50% {
                transform: translateY(-40px) rotate(180deg);
                opacity: 0.1;
            }

            75% {
                transform: translateY(-20px) rotate(270deg);
                opacity: 0.3;
            }

            100% {
                transform: translateY(0) rotate(360deg);
                opacity: 0.1;
            }
        }

        /* Main Content */
        .news-section {
            padding: 5rem 0;
            background: var(--color-light);
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
            opacity: 0;
            transform: translateY(20px);
            animation: sectionTitleIn 0.8s ease-out 0.3s forwards;
        }

        @keyframes sectionTitleIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border-radius: 2px;
        }

        .section-description {
            font-size: 1.125rem;
            color: var(--color-gray);
            max-width: 600px;
            margin: 0 auto;
            line-height: 1.6;
            opacity: 0;
            transform: translateY(20px);
            animation: sectionDescriptionIn 0.8s ease-out 0.5s forwards;
        }

        @keyframes sectionDescriptionIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* News & Events Grid with animations */
        .news-grid,
        .events-grid,
        .videos-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .news-card,
        .event-card,
        .video-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            cursor: pointer;
            text-decoration: none;
            color: inherit;
            opacity: 0;
            transform: translateY(30px);
        }

        /* Staggered animations for cards */
        .news-card:nth-child(1),
        .event-card:nth-child(1),
        .video-card:nth-child(1) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 0.9s forwards;
        }

        .news-card:nth-child(2),
        .event-card:nth-child(2),
        .video-card:nth-child(2) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.1s forwards;
        }

        .news-card:nth-child(3),
        .event-card:nth-child(3),
        .video-card:nth-child(3) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.3s forwards;
        }

        .news-card:nth-child(4),
        .event-card:nth-child(4),
        .video-card:nth-child(4) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.5s forwards;
        }

        @keyframes cardSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .news-card:hover,
        .event-card:hover,
        .video-card:hover {
            transform: translateY(-15px);
            box-shadow: var(--shadow-heavy);
        }

        .card-image {
            height: 220px;
            overflow: hidden;
            position: relative;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .news-card:hover .card-image img,
        .event-card:hover .card-image img,
        .video-card:hover .card-image img {
            transform: scale(1.1);
        }

        .card-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            transition: all 0.3s ease;
        }

        .badge-research {
            background: linear-gradient(135deg, var(--color-primary) 0%, #2A9D8F 100%);
        }

        .badge-announcement {
            background: linear-gradient(135deg, #4299E1 0%, #3182CE 100%);
        }

        .badge-workshop {
            background: linear-gradient(135deg, #ED8936 0%, #DD6B20 100%);
        }

        .badge-conference {
            background: linear-gradient(135deg, #9F7AEA 0%, #805AD5 100%);
        }

        .badge-community {
            background: linear-gradient(135deg, #38A169 0%, #2F855A 100%);
        }

        .news-card:hover .card-badge,
        .event-card:hover .card-badge,
        .video-card:hover .card-badge {
            transform: scale(1.05);
        }

        .date-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.95);
            color: var(--color-dark);
            padding: 0.75rem 1rem;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            backdrop-filter: blur(10px);
            border: 1px solid #E2E8F0;
            transition: all 0.3s ease;
        }

        .event-card:hover .date-badge {
            background: rgba(29, 84, 108, 0.95);
            color: white;
            transform: scale(1.05);
        }

        .play-button {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: rgba(255, 255, 255, 0.95);
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            border: 2px solid rgba(29, 84, 108, 0.1);
        }

        .play-button svg {
            width: 28px;
            height: 28px;
            color: var(--color-primary);
            margin-left: 4px;
            transition: all 0.3s ease;
        }

        .video-card:hover .play-button {
            background: rgba(29, 84, 108, 0.95);
            transform: translate(-50%, -50%) scale(1.1);
            border-color: rgba(255, 255, 255, 0.2);
        }

        .video-card:hover .play-button svg {
            color: white;
        }

        .card-content {
            padding: 2rem;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        .card-title {
            font-size: 1.375rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        .news-card:hover .card-title,
        .event-card:hover .card-title,
        .video-card:hover .card-title {
            color: var(--color-primary);
        }

        .card-description {
            color: var(--color-gray);
            font-size: 0.95rem;
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        .news-card:hover .card-description,
        .event-card:hover .card-description,
        .video-card:hover .card-description {
            color: #4A5568;
        }

        .card-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #E2E8F0;
            font-size: 0.875rem;
            color: var(--color-gray);
        }

        .read-more {
            color: var(--color-primary);
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            position: relative;
        }

        .read-more::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-primary);
            transition: width 0.3s ease;
        }

        .news-card:hover .read-more,
        .event-card:hover .read-more,
        .video-card:hover .read-more {
            color: var(--color-secondary);
            transform: translateX(5px);
        }

        .news-card:hover .read-more::after,
        .event-card:hover .read-more::after,
        .video-card:hover .read-more::after {
            width: 100%;
        }

        /* Video Modal */
        .video-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.95);
            z-index: 1000;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            animation: modalFadeIn 0.3s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .video-modal.active {
            display: flex;
        }

        .modal-content {
            position: relative;
            width: 90%;
            max-width: 900px;
            background: black;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.3);
            animation: modalSlideIn 0.4s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(30px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: white;
            width: 45px;
            height: 45px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 1001;
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: scale(1.1) rotate(90deg);
        }

        .video-container {
            position: relative;
            padding-bottom: 56.25%;
            /* 16:9 aspect ratio */
            height: 0;
            overflow: hidden;
        }

        .video-container iframe {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            border: none;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            border: 2px dashed #E2E8F0;
            margin: 2rem 0;
            opacity: 0;
            transform: translateY(30px);
            animation: emptyStateIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.9s forwards;
        }

        @keyframes emptyStateIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .empty-icon {
            font-size: 4rem;
            color: #CBD5E0;
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: scale(0.8);
            animation: iconBounce 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.2s forwards;
        }

        @keyframes iconBounce {
            0% {
                opacity: 0;
                transform: scale(0.8);
            }

            50% {
                transform: scale(1.1);
            }

            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .empty-title {
            font-size: 1.5rem;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .empty-description {
            color: var(--color-gray);
            max-width: 400px;
            margin: 0 auto;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 4rem;
        }

        .pagination {
            display: flex;
            gap: 0.5rem;
        }

        .page-link {
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            background: white;
            color: var(--color-dark);
            text-decoration: none;
            border: 1px solid #E2E8F0;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 500;
        }

        .page-link:hover {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            transform: translateY(-2px);
        }

        .page-link.active {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            transform: scale(1.05);
        }

        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .badge-upcoming {
            background: linear-gradient(135deg, #38A169 0%, #68D391 100%);
            color: white;
        }

        .status-upcoming {
            color: #38A169;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .status-past {
            color: #718096;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .event-status {
            margin-top: 0.5rem;
            margin-bottom: 0.5rem;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {

            .news-grid,
            .events-grid,
            .videos-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .news-hero {
                padding: 4rem 0;
                min-height: 400px;
                height: 60vh;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .news-grid,
            .events-grid,
            .videos-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .modal-content {
                width: 95%;
            }

            .card-content {
                padding: 1.5rem;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2rem;
            }

            .section-title {
                font-size: 1.75rem;
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="news-hero text-white">
        <!-- Background Image -->
        <div class="hero-bg"
            @if ($newsHero && $newsHero->hasImage()) style="background-image: url('{{ $newsHero->image_url }}');"
             @else
                 style="background-image: url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');" @endif>
        </div>

        <!-- Floating Elements Animation -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <!-- Hero Content -->
        <div class="container mx-auto px-6 text-center news-content">
            <h1 class="hero-title">{{ $newsHero->title ?? 'NEWS & EVENTS' }}</h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">
                {{ $newsHero->subtitle ?? 'Stay Updated with the Latest Urban Planning Insights, Research, and Activities from CitiesLab' }}
            </p>
        </div>
    </section>

    <!-- News & Events Content -->
    <section class="news-section">
        <div class="container mx-auto px-6">
            <div class="content-container">

                <!-- News Section -->
                <div class="mb-12">
                    <div class="section-header">
                        <h2 class="section-title">NEWS</h2>
                        <p class="section-description">Latest updates, research findings, and urban planning insights from
                            CitiesLab</p>
                    </div>

                    @if ($news->count() > 0)
                        <!-- News Grid -->
                        <div class="news-grid">
                            @foreach ($news as $item)
                                <a href="{{ route('news.show', ['id' => $item->id, 'slug' => Str::slug($item->title)]) }}"
                                    class="news-card" style="animation-delay: {{ 0.9 + $loop->index * 0.2 }}s;">
                                    <div class="card-image">
                                        @if ($item->image_url)
                                            <img src="{{ asset('storage/' . $item->image_url) }}" alt="{{ $item->title }}"
                                                loading="lazy">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                                alt="{{ $item->title }}" loading="lazy">
                                        @endif
                                        @if ($item->badge_text)
                                            <div class="card-badge badge-{{ $item->badge_type ?? 'research' }}">
                                                {{ $item->badge_text }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">{{ $item->title }}</h3>
                                        <div class="card-meta">
                                            <span>{{ $item->publish_date->format('M d, Y') }}</span>
                                            <span class="read-more">Read More →</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📰</div>
                            <h3 class="empty-title">No News Available</h3>
                            <p class="empty-description">Check back later for the latest updates from CitiesLab.</p>
                        </div>
                    @endif
                </div>

                <!-- Events Section -->
                <div class="mb-12">
                    <div class="section-header">
                        <h2 class="section-title">UPCOMING EVENTS</h2>
                        <p class="section-description">Join our workshops, conferences, and community activities</p>
                    </div>

                    @if ($events->count() > 0)
                        <!-- Events Grid -->
                        <div class="events-grid">
                            @foreach ($events as $item)
                                @php
                                    $isUpcoming =
                                        $item->publish_date && \Carbon\Carbon::parse($item->publish_date)->isFuture();
                                @endphp

                                <a href="{{ route('events.detail', $item->id) }}" class="event-card"
                                    style="animation-delay: {{ 0.9 + $loop->index * 0.2 }}s;">
                                    <div class="card-image">
                                        @if ($item->image_url)
                                            <img src="{{ Storage::url($item->image_url) }}" alt="{{ $item->title }}"
                                                loading="lazy">
                                        @else
                                            <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                                alt="{{ $item->title }}" loading="lazy">
                                        @endif

                                        @if ($item->publish_date)
                                            <div class="date-badge">
                                                {{ \Carbon\Carbon::parse($item->publish_date)->format('M d') }}
                                            </div>
                                        @endif

                                        @if ($isUpcoming)
                                            <div class="card-badge badge-upcoming">
                                                UPCOMING
                                            </div>
                                        @elseif($item->badge_text)
                                            <div class="card-badge badge-{{ $item->badge_type ?? 'workshop' }}">
                                                {{ $item->badge_text }}
                                            </div>
                                        @endif
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">{{ $item->title }}</h3>
                                        <p>{{ $item->subtitle }}</p>

                                        <div class="event-status">
                                            @if ($isUpcoming)
                                                <span class="status-upcoming">● Upcoming</span>
                                            @elseif($item->publish_date && \Carbon\Carbon::parse($item->publish_date)->isPast())
                                                <span class="status-past">● Past Event</span>
                                            @endif
                                        </div>

                                        <div class="card-meta">
                                            <span class="read-more">View Details →</span>
                                        </div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">📅</div>
                            <h3 class="empty-title">No Upcoming Events</h3>
                            <p class="section-description">Stay tuned for upcoming workshops, conferences, and activities.
                            </p>
                        </div>
                    @endif
                </div>

                <!-- Videos Section -->
                <div class="mb-12">
                    <div class="section-header">
                        <h2 class="section-title">VIDEOS</h2>
                        <p class="section-description">Watch our latest urban planning discussions and insights</p>
                    </div>

                    @if ($videos->count() > 0)
                        <!-- Videos Grid -->
                        <div class="videos-grid">
                            @foreach ($videos as $item)
                                @php
                                    // Get YouTube thumbnail
                                    $youtubeId = null;
                                    $thumbnailUrl =
                                        'https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';

                                    if ($item->url) {
                                        // Extract YouTube ID
                                        preg_match(
                                            '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                                            $item->url,
                                            $matches,
                                        );
                                        if (isset($matches[1])) {
                                            $youtubeId = $matches[1];
                                            // Gunakan hqdefault untuk kualitas bagus
                                            $thumbnailUrl = "https://img.youtube.com/vi/{$youtubeId}/hqdefault.jpg";
                                        }
                                    }
                                @endphp

                                <div class="video-card" data-video-id="{{ $youtubeId }}"
                                    data-title="{{ $item->title }}"
                                    style="animation-delay: {{ 0.9 + $loop->index * 0.2 }}s;">
                                    <div class="card-image">
                                        <img src="{{ $thumbnailUrl }}" alt="{{ $item->title }}" loading="lazy"
                                            onerror="this.src='https://images.unsplash.com/photo-1493711662062-fa541adb3fc8?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80'">
                                        <div class="play-button">
                                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z">
                                                </path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                    </div>
                                    <div class="card-content">
                                        <h3 class="card-title">{{ $item->title }}  - {{ $item->description }}</h3>
                                        <div class="card-meta">
                                            <span class="read-more">Watch Now →</span>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="empty-state">
                            <div class="empty-icon">🎬</div>
                            <h3 class="empty-title">No Videos Available</h3>
                            <p class="empty-description">Check back later for our latest video content.</p>
                        </div>
                    @endif
                </div>

                <!-- Video Modal -->
                <div class="video-modal" id="videoModal">
                    <div class="modal-content">
                        <button class="close-modal" id="closeModal">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24"
                                height="24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12">
                                </path>
                            </svg>
                        </button>
                        <div class="video-container" id="videoContainer">
                            <!-- YouTube iframe will be inserted here -->
                        </div>
                        <div class="modal-title text-white p-4" id="videoTitle"></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const videoCards = document.querySelectorAll('.video-card');
            const videoModal = document.getElementById('videoModal');
            const closeModal = document.getElementById('closeModal');
            const videoContainer = document.getElementById('videoContainer');
            const videoTitle = document.getElementById('videoTitle');

            // Open video modal
            videoCards.forEach(card => {
                card.addEventListener('click', function() {
                    const videoId = this.getAttribute('data-video-id');
                    const title = this.getAttribute('data-title');

                    if (videoId) {
                        videoContainer.innerHTML = `
                        <iframe src="https://www.youtube.com/embed/${videoId}?autoplay=1&rel=0&modestbranding=1" 
                                allow="autoplay; encrypted-media; picture-in-picture" 
                                allowfullscreen>
                        </iframe>
                    `;
                        videoTitle.textContent = title;
                        videoModal.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        // If no video URL, redirect to news page
                        window.location.href = this.querySelector('a')?.href || '#';
                    }
                });
            });

            // Close video modal
            closeModal.addEventListener('click', function() {
                videoModal.classList.remove('active');
                videoContainer.innerHTML = '';
                videoTitle.textContent = '';
                document.body.style.overflow = 'auto';
            });

            // Close modal when clicking outside
            videoModal.addEventListener('click', function(e) {
                if (e.target === videoModal) {
                    videoModal.classList.remove('active');
                    videoContainer.innerHTML = '';
                    videoTitle.textContent = '';
                    document.body.style.overflow = 'auto';
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && videoModal.classList.contains('active')) {
                    videoModal.classList.remove('active');
                    videoContainer.innerHTML = '';
                    videoTitle.textContent = '';
                    document.body.style.overflow = 'auto';
                }
            });

            // Pause video when modal closes
            videoModal.addEventListener('transitionend', function() {
                if (!videoModal.classList.contains('active')) {
                    const iframe = videoContainer.querySelector('iframe');
                    if (iframe) {
                        iframe.src = iframe.src.replace('autoplay=1', 'autoplay=0');
                    }
                }
            });

            // Add scroll animation trigger for sections
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const cards = entry.target.querySelectorAll(
                            '.news-card, .event-card, .video-card');
                        cards.forEach((card, index) => {
                            if (!card.style.opacity || card.style.opacity === '0') {
                                setTimeout(() => {
                                    card.style.animation =
                                        `cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${0.3 + (index * 0.1)}s forwards`;
                                }, 50);
                            }
                        });
                    }
                });
            }, observerOptions);

            // Observe each section
            document.querySelectorAll('.mb-12').forEach(section => {
                observer.observe(section);
            });

            // Add parallax effect on scroll for hero
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.news-hero');
                if (heroSection) {
                    const rate = scrolled * -0.5;
                    const heroBg = heroSection.querySelector('.hero-bg');
                    if (heroBg) {
                        heroBg.style.transform = `scale(1.1) translateY(${rate}px)`;
                    }
                }
            });

            // Add hover effect for hero background
            const heroBg = document.querySelector('.hero-bg');
            if (heroBg) {
                heroBg.addEventListener('mouseenter', function() {
                    this.style.transition = 'transform 0.8s cubic-bezier(0.4, 0, 0.2, 1)';
                });

                heroBg.addEventListener('mouseleave', function() {
                    this.style.transition = 'transform 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
                });
            }

            // Add random animation delay for cards if more than 4
            const newsCards = document.querySelectorAll('.news-card');
            const eventCards = document.querySelectorAll('.event-card');
            const videoCardsAll = document.querySelectorAll('.video-card');

            [newsCards, eventCards, videoCardsAll].forEach(cardSet => {
                if (cardSet.length > 4) {
                    cardSet.forEach((card, index) => {
                        if (index >= 4) {
                            const randomDelay = 0.9 + (Math.random() * 0.5);
                            card.style.animationDelay = `${randomDelay}s`;
                        }
                    });
                }
            });
        });
    </script>

    @php
        // Helper function to extract YouTube ID from URL
        function getYouTubeId($url)
        {
            if (str_contains($url, 'youtube.com') || str_contains($url, 'youtu.be')) {
                preg_match(
                    '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                    $url,
                    $matches,
                );
                return $matches[1] ?? null;
            }
            return null;
        }

        // Di controller atau buat helper function
        function getYouTubeThumbnail($url, $quality = 'hqdefault')
        {
            // Extract YouTube ID
            preg_match(
                '/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/',
                $url,
                $matches,
            );

            if (isset($matches[1])) {
                $videoId = $matches[1];

                // Quality options:
                // 'default' (120x90), 'mqdefault' (320x180),
                // 'hqdefault' (480x360), 'sddefault' (640x480),
                // 'maxresdefault' (highest resolution)

                return "https://img.youtube.com/vi/{$videoId}/{$quality}.jpg";
            }

            return null;
        }
    @endphp
@endsection
