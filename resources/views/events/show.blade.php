@extends('layouts.app')

@section('title', $event->title . ' - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-accent: #2A9D8F;
            --color-success: #38A169;
            --color-warning: #D69E2E;
            --color-danger: #E53E3E;
        }

        /* Hero Section */
        .event-detail-hero {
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
        .event-detail-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem 4rem;
        }

        /* Navigation */
        .event-nav {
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

        .event-meta-nav {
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

        /* Main Content Grid */
        .event-detail-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 4rem;
            margin-top: 2rem;
        }

        @media (max-width: 1024px) {
            .event-detail-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        /* Left Column - Event Content */
        .event-main-content {
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        /* Event Header */
        .event-header-card {
            background: white;
            border-radius: 20px;
            padding: 3rem;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
        }

        .event-header-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 8px;
            background: linear-gradient(90deg, var(--color-primary), var(--color-accent));
        }

        .event-badge {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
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

        .event-title {
            font-size: 2.8rem;
            font-weight: 700;
            margin-bottom: 1rem;
            line-height: 1.2;
            color: var(--color-dark);
        }

        .event-subtitle {
            font-size: 1.4rem;
            color: #4A5568;
            margin-bottom: 2rem;
            line-height: 1.6;
            font-style: italic;
        }

        /* Event Image Section */
        .event-image-section {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            background: var(--color-light);
            height: 450px;
        }

        .event-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.7s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .event-image:hover {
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

        .event-image-section:hover .image-overlay {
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

        /* Event Details Section */
        .event-details-section {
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
            display: flex;
            align-items: center;
            gap: 1rem;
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

        .section-title svg {
            color: var(--color-primary);
            width: 24px;
            height: 24px;
        }

        /* Event Meta Grid */
        .event-meta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-bottom: 3rem;
        }

        .meta-card {
            background: #F7FAFC;
            border-radius: 16px;
            padding: 1.5rem;
            border-left: 4px solid var(--color-primary);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: flex-start;
            gap: 1rem;
        }

        .meta-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            background: white;
        }

        .meta-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .meta-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .meta-content h4 {
            font-size: 0.95rem;
            color: #718096;
            margin-bottom: 0.5rem;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .meta-content p {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--color-dark);
            line-height: 1.4;
        }

        /* Event Description */
        .event-description {
            font-size: 1.125rem;
            line-height: 1.9;
            color: #4A5568;
        }

        .event-description p {
            margin-bottom: 1.75rem;
            text-align: justify;
        }

        .event-description p:last-child {
            margin-bottom: 0;
        }

        .event-description h3 {
            color: var(--color-primary);
            margin: 2.5rem 0 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .event-description ul,
        .event-description ol {
            margin: 1rem 0 2rem 2rem;
        }

        .event-description li {
            margin-bottom: 0.75rem;
        }

        /* Right Column - Sidebar */
        .event-sidebar {
            display: flex;
            flex-direction: column;
            gap: 2.5rem;
            position: sticky;
            top: 2rem;
        }

        /* Event Status Card */
        .event-status-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
            text-align: center;
        }

        .status-header {
            margin-bottom: 1.5rem;
        }

        .status-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }

        .status-icon svg {
            width: 36px;
            height: 36px;
            color: white;
        }

        .status-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            font-size: 1rem;
            font-weight: 600;
            margin: 1rem 0;
        }

        .status-upcoming {
            background: linear-gradient(135deg, var(--color-success) 0%, #68D391 100%);
            color: white;
        }

        .status-ongoing {
            background: linear-gradient(135deg, var(--color-warning) 0%, #F6AD55 100%);
            color: white;
        }

        .status-completed {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
        }

        .status-cancelled {
            background: linear-gradient(135deg, var(--color-danger) 0%, #FC8181 100%);
            color: white;
        }

        .countdown-timer {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            margin: 1.5rem 0;
            font-family: 'Courier New', monospace;
        }

        /* Registration Card */
        .registration-card {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            border-radius: 16px;
            padding: 2.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .registration-card::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        }

        .registration-icon {
            font-size: 3rem;
            margin-bottom: 1.5rem;
            position: relative;
            z-index: 1;
        }

        .registration-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
            position: relative;
            z-index: 1;
        }

        .registration-description {
            font-size: 1rem;
            opacity: 0.9;
            margin-bottom: 2rem;
            line-height: 1.6;
            position: relative;
            z-index: 1;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            position: relative;
            z-index: 1;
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

        .btn-register {
            background: white;
            color: var(--color-primary);
        }

        .btn-register:hover {
            background: var(--color-accent);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .btn-calendar {
            background: rgba(255, 255, 255, 0.15);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
        }

        .btn-calendar:hover {
            background: rgba(255, 255, 255, 0.25);
            border-color: white;
            transform: translateY(-3px);
        }

        /* Contact Card */
        .event-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.08);
            border: 1px solid #E2E8F0;
        }

        .event-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .event-title svg {
            color: var(--color-primary);
        }

        .event-info {
            font-size: 1.1rem;
            line-height: 1.6;
            color: #4A5568;
            padding: 1rem;
            background: #F7FAFC;
            border-radius: 10px;
            border-left: 4px solid var(--color-accent);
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
            .event-detail-hero {
                min-height: 300px;
                margin-bottom: 2rem;
            }

            .hero-title {
                font-size: 2.5rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .event-detail-container {
                padding: 0 1rem 3rem;
            }

            .event-nav {
                flex-direction: column;
                gap: 1.5rem;
                align-items: flex-start;
            }

            .event-meta-nav {
                width: 100%;
                justify-content: space-between;
            }

            .event-header-card {
                padding: 2rem;
            }

            .event-title {
                font-size: 2.2rem;
            }

            .event-subtitle {
                font-size: 1.2rem;
            }

            .event-image-section {
                height: 350px;
            }

            .event-details-section {
                padding: 2rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .event-meta-grid {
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

            .event-image-section {
                height: 250px;
            }

            .countdown-timer {
                font-size: 1.5rem;
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="event-detail-hero">
        <div class="hero-overlay">
            <div class="hero-content">
                <h1 class="hero-title">Event Details</h1>
                <p class="hero-subtitle">Join us for an unforgettable experience at {{ $event->title }}</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <div class="event-detail-container">
        <!-- Navigation -->
        <nav class="event-nav animate-fade-in">
            <a href="{{ route('news') }}" class="btn-back">
                <svg class="back-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Events
            </a>

            <div class="event-meta-nav">
                @if($event->publish_date)
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <span>
                            @if($event->publish_date instanceof \Carbon\Carbon)
                                {{ $event->publish_date->format('F d, Y') }}
                            @else
                                {{ \Carbon\Carbon::parse($event->publish_date)->format('F d, Y') }}
                            @endif
                        </span>
                    </div>
                @endif
                
                @if($event->location)
                    <div class="meta-item">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>{{ $event->location }}</span>
                    </div>
                @endif
            </div>
        </nav>

        <!-- Main Grid -->
        <div class="event-detail-grid">
            <!-- Left Column - Event Content -->
            <div class="event-main-content">
                <!-- Event Header -->
                <div class="event-header-card animate-fade-in">
                    @if($event->badge_text)
                        <div class="event-badge">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" />
                            </svg>
                            {{ $event->badge_text }}
                        </div>
                    @endif
                    
                    <h1 class="event-title">{{ $event->title }}</h1>
                    
                    @if($event->subtitle)
                        <p class="event-subtitle">{{ $event->subtitle }}</p>
                    @endif
                </div>

                <!-- Event Image -->
                @if($event->image_url)
                    @php
                        $imageUrl = null;
                        $imagePath = $event->image_url;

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

                    @if($imageUrl)
                        <div class="event-image-section animate-fade-in">
                            <img src="{{ $imageUrl }}" 
                                 alt="{{ $event->title }}" 
                                 class="event-image"
                                 loading="lazy"
                                 onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+RXZlbnQgQ292ZXI8L3RleHQ+PC9zdmc+';">
                            <div class="image-overlay">
                                @if($event->badge_text)
                                    <div class="image-badge">{{ $event->badge_text }}</div>
                                @endif
                                <h3 class="image-title">{{ $event->title }}</h3>
                            </div>
                        </div>
                    @endif
                @endif

                <!-- Event Details -->
                <div class="event-details-section animate-fade-in">
                    <!-- Event Meta Information -->
                    <div class="event-meta-grid">
                        @if($event->publish_date || $event->event_time)
                            <div class="meta-card">
                                <div class="meta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="meta-content">
                                    <h4>Date & Time</h4>
                                    <p>
                                        @if($event->publish_date)
                                            @if($event->publish_date instanceof \Carbon\Carbon)
                                                {{ $event->publish_date->format('l, F d, Y') }}
                                            @else
                                                {{ \Carbon\Carbon::parse($event->publish_date)->format('l, F d, Y') }}
                                            @endif
                                        @endif
                                        @if($event->event_time)
                                            <br>
                                            <span style="font-size: 1rem; font-weight: 500;">
                                                {{ $event->event_time }}
                                            </span>
                                        @endif
                                    </p>
                                </div>
                            </div>
                        @endif

                        @if($event->location)
                            <div class="meta-card">
                                <div class="meta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                </div>
                                <div class="meta-content">
                                    <h4>Location</h4>
                                    <p>{{ $event->location }}</p>
                                </div>
                            </div>
                        @endif

                        @if($event->organizer)
                            <div class="meta-card">
                                <div class="meta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="meta-content">
                                    <h4>Organizer</h4>
                                    <p>{{ $event->organizer }}</p>
                                </div>
                            </div>
                        @endif

                        @if($event->contact_info)
                            <div class="meta-card">
                                <div class="meta-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                    </svg>
                                </div>
                                <div class="meta-content">
                                    <h4>Contact</h4>
                                    <p>{{ Str::limit($event->contact_info, 50) }}</p>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- Event Description -->
                    <h2 class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h1m0 0h-1m1 0v4m0 0v4h-1m2-8h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Event Details
                    </h2>
                    
                    <div class="event-description">
                        {!! $event->description !!}
                    </div>
                </div>
            </div>

            <!-- Right Column - Sidebar -->
            <div class="event-sidebar">
                <!-- Event Status Card -->
                <div class="event-status-card animate-fade-in">
                    <div class="status-header">
                        <div class="status-icon">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="status-title">Event Status</h3>
                    </div>

                    @php
                        $eventDate = $event->publish_date instanceof \Carbon\Carbon 
                            ? $event->publish_date 
                            : \Carbon\Carbon::parse($event->publish_date);
                        $isPast = $eventDate->isPast();
                        $daysUntil = $eventDate->diffInDays(\Carbon\Carbon::now());
                        
                        // Determine status
                        if ($isPast) {
                            $status = 'completed';
                            $statusClass = 'status-completed';
                            $statusText = 'Completed';
                        } elseif ($daysUntil <= 7) {
                            $status = 'ongoing';
                            $statusClass = 'status-ongoing';
                            $statusText = 'Upcoming Soon';
                        } else {
                            $status = 'upcoming';
                            $statusClass = 'status-upcoming';
                            $statusText = 'Upcoming';
                        }
                    @endphp

                    <div class="status-badge {{ $statusClass }}">
                        {{ $statusText }}
                    </div>
                    
                    <div class="countdown-timer">
                        {{ $eventDate->format('M d, Y') }}
                    </div>
                </div>

                <!-- Registration Card -->
                @if($event->registration_link)
                    <div class="registration-card animate-fade-in">
                        <div class="registration-icon">🎟️</div>
                        <h3 class="registration-title">Register Now</h3>
                        <p class="registration-description">
                            Secure your spot for this exclusive event. Limited seats available.
                        </p>
                        
                        <div class="action-buttons">
                            <a href="{{ $event->registration_link }}" 
                               target="_blank" 
                               rel="noopener noreferrer"
                               class="btn-action btn-register">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                </svg>
                                Register for Event
                            </a>
                            
                            <button onclick="addToCalendar()" class="btn-action btn-calendar">
                                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Add to Calendar
                            </button>
                        </div>
                    </div>
                @endif

                <!-- Contact Card -->
                @if($event->contact_info)
                    <div class="event-card animate-fade-in">
                        <h3 class="event-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Contact Information
                        </h3>
                        <div class="event-info">
                            {{ $event->contact_info }}
                        </div>
                    </div>
                @endif

                <!-- Admin Actions -->
                @if(auth()->check() && auth()->user()->is_admin)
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
                            <a href="{{ route('events.edit', $event) }}" class="btn-action btn-edit">
                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </a>

                            <form action="{{ route('events.destroy', $event) }}" method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this event? This action cannot be undone.')">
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

        function addToCalendar() {
            const eventDate = new Date('{{ $eventDate->toIso8601String() }}');
            const endDate = new Date(eventDate.getTime() + 2 * 60 * 60 * 1000); // 2 hours later
            
            const calendarEvent = {
                title: '{{ $event->title }}',
                description: '{{ strip_tags(Str::limit($event->description, 100)) }}',
                location: '{{ $event->location }}',
                startTime: eventDate.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z',
                endTime: endDate.toISOString().replace(/[-:]/g, '').split('.')[0] + 'Z'
            };

            // Create .ics file for download
            const icsContent = [
                'BEGIN:VCALENDAR',
                'VERSION:2.0',
                'PRODID:-//CITIESLAB//Event Calendar//EN',
                'BEGIN:VEVENT',
                `DTSTART:${calendarEvent.startTime}`,
                `DTEND:${calendarEvent.endTime}`,
                `SUMMARY:${calendarEvent.title}`,
                `DESCRIPTION:${calendarEvent.description}`,
                `LOCATION:${calendarEvent.location}`,
                'END:VEVENT',
                'END:VCALENDAR'
            ].join('\r\n');

            const blob = new Blob([icsContent], { type: 'text/calendar' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = '{{ Str::slug($event->title) }}-event.ics';
            document.body.appendChild(a);
            a.click();
            document.body.removeChild(a);
            window.URL.revokeObjectURL(url);

            alert('Event added to your calendar as a downloadable .ics file!');
        }
    </script>
@endsection