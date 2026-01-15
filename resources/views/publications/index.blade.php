@extends('layouts.app')

@section('title', 'PUBLICATIONS - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-accent: #2A9D8F;
            --color-gray: #718096;
            --shadow-light: 0 8px 25px rgba(0, 0, 0, 0.08);
            --shadow-heavy: 0 20px 40px rgba(0, 0, 0, 0.15);
        }

        /* Hero Section - Updated with animations */
        .publications-hero {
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

        .publications-hero:hover .hero-bg {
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

        .publications-content {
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
        .publications-section {
            padding: 5rem 0;
            background: var(--color-light);
        }

        .content-container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.5rem);
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 3rem;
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
            left: 0;
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border-radius: 2px;
        }

        /* Publications Grid with animations */
        .publication-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(380px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .publication-card {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            height: 100%;
            display: flex;
            flex-direction: column;
            opacity: 0;
            transform: translateY(30px);
        }

        .publication-card:nth-child(1) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 0.9s forwards;
        }

        .publication-card:nth-child(2) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.1s forwards;
        }

        .publication-card:nth-child(3) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.3s forwards;
        }

        .publication-card:nth-child(4) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.5s forwards;
        }

        .publication-card:nth-child(5) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.7s forwards;
        }

        .publication-card:nth-child(6) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.9s forwards;
        }

        @keyframes cardSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .publication-card:hover {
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

        .publication-card:hover .card-image img {
            transform: scale(1.1);
        }

        .card-badge {
            position: absolute;
            top: 1rem;
            left: 1rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            z-index: 2;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .publication-card:hover .card-badge {
            transform: scale(1.05);
            background: linear-gradient(135deg, var(--color-secondary) 0%, var(--color-accent) 100%);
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
            transition: color 0.3s ease;
        }

        .publication-card:hover .card-title {
            color: var(--color-primary);
        }

        .card-description {
            color: var(--color-gray);
            line-height: 1.6;
            margin-bottom: 1.5rem;
            flex: 1;
            font-size: 1.05rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
            transition: color 0.3s ease;
        }

        .publication-card:hover .card-description {
            color: #4A5568;
        }

        .card-link {
            display: inline-flex;
            align-items: center;
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            padding: 0.5rem 0;
            font-size: 1.05rem;
            width: fit-content;
            position: relative;
        }

        .card-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-primary);
            transition: width 0.3s ease;
        }

        .card-link:hover {
            color: var(--color-secondary);
            transform: translateX(8px);
        }

        .card-link:hover::after {
            width: 100%;
        }

        .card-link svg {
            width: 18px;
            height: 18px;
            margin-left: 0.75rem;
            transition: all 0.3s ease;
        }

        .card-link:hover svg {
            transform: translateX(8px);
            color: var(--color-secondary);
        }

        /* External Link Section with animation */
        .external-link-section {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin-top: 4rem;
            border-left: 5px solid var(--color-primary);
            box-shadow: var(--shadow-light);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: externalSectionIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2s forwards;
        }

        @keyframes externalSectionIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .external-link-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, 
                var(--color-primary) 0%,
                var(--color-accent) 50%,
                var(--color-secondary) 100%);
            background-size: 200% 100%;
            animation: gradientFlow 3s ease infinite;
        }

        @keyframes gradientFlow {
            0% { background-position: 0% 50%; }
            50% { background-position: 100% 50%; }
            100% { background-position: 0% 50%; }
        }

        .external-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
        }

        .external-link {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 600;
            word-break: break-all;
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: inline-block;
            padding: 0.5rem 0;
            position: relative;
        }

        .external-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-primary);
            transition: width 0.3s ease;
        }

        .external-link:hover {
            color: var(--color-secondary);
            transform: translateX(5px);
        }

        .external-link:hover::after {
            width: 100%;
        }

        .external-description {
            color: var(--color-gray);
            font-style: italic;
            margin-top: 1rem;
            font-size: 1rem;
            line-height: 1.6;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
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
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.5rem;
            color: var(--color-dark);
            margin-bottom: 1rem;
        }

        .empty-description {
            color: var(--color-gray);
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .publication-grid {
                grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
                gap: 2rem;
            }
        }

        @media (max-width: 768px) {
            .publications-hero {
                padding: 4rem 0;
                min-height: 400px;
                height: 60vh;
            }

            .publications-section {
                padding: 3rem 0;
            }

            .publication-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .card-content {
                padding: 1.5rem;
            }

            .external-link-section {
                padding: 2rem;
                margin-top: 2rem;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .publications-hero {
                padding: 3rem 0;
                min-height: 350px;
            }

            .hero-divider {
                width: 80px;
            }

            .card-image {
                height: 180px;
            }

            .external-link-section {
                padding: 1.5rem;
            }
        }
    </style>

    <!-- Hero Section -->
    @php
        // Ambil hero dari Hero model untuk page 'publications'
        $publicationsHero = \App\Models\Hero::where('page', 'publications')->first();
    @endphp

    <section class="publications-hero text-white">
        <!-- Background Image -->
        <div class="hero-bg"
             @if($publicationsHero && $publicationsHero->hasImage())
                 style="background-image: url('{{ $publicationsHero->image_url }}');"
             @else
                 style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);"
             @endif>
        </div>
        
        <!-- Floating Elements Animation -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <!-- Hero Content -->
        <div class="container mx-auto px-6 text-center publications-content">
            <h1 class="hero-title">{{ $publicationsHero->title ?? 'PUBLICATIONS' }}</h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">
                {{ $publicationsHero->subtitle ?? 'Research, Insights, and Thought Leadership in Urban Planning' }}
            </p>
        </div>
    </section>

<!-- Publications Content -->
<section class="publications-section">
    <div class="container mx-auto px-6">
        <div class="content-container">
            @if ($publications && $publications->count() > 0)
                <!-- Publications Grid -->
                <div class="publication-grid">
                    @foreach ($publications as $index => $publication)
                        <div class="publication-card" style="animation-delay: {{ 0.9 + ($index * 0.2) }}s;">
                            <div class="card-image">
                                @if ($publication->image_url)
                                    @php
                                        // Clean up the URL - remove domain and 'storage/'
                                        $imagePath = $publication->image_url;
                                        $imageUrl = null;

                                        // Jika mengandung URL lengkap, ekstrak path-nya
                                        if (
                                            str_contains($imagePath, 'http://') ||
                                            str_contains($imagePath, 'https://')
                                        ) {
                                            // Hapus domain dan 'storage/'
                                            $imagePath = str_replace(url('/storage/'), '', $imagePath);
                                            $imagePath = str_replace('storage/', '', $imagePath);

                                            // Cek apakah file ada di storage
                                            if (Storage::disk('public')->exists($imagePath)) {
                                                $imageUrl = Storage::url($imagePath);
                                            } else {
                                                // Coba ekstrak hanya filename jika path kompleks
                                                $filename = basename($imagePath);
                                                $newPath = 'publications/images/' . $filename;
                                                if (Storage::disk('public')->exists($newPath)) {
                                                    $imageUrl = Storage::url($newPath);
                                                } elseif (Storage::disk('public')->exists($imagePath)) {
                                                    $imageUrl = Storage::url($imagePath);
                                                }
                                            }
                                        } else {
                                            // Jika sudah path relatif
                                            if (Storage::disk('public')->exists($imagePath)) {
                                                $imageUrl = Storage::url($imagePath);
                                            } else {
                                                // Coba dengan menambahkan 'storage/'
                                                $newPath = 'storage/' . $imagePath;
                                                if (Storage::disk('public')->exists($newPath)) {
                                                    $imageUrl = Storage::url($newPath);
                                                } else {
                                                    // Coba hanya dengan nama file
                                                    $filename = basename($imagePath);
                                                    $newPath = 'publications/images/' . $filename;
                                                    if (Storage::disk('public')->exists($newPath)) {
                                                        $imageUrl = Storage::url($newPath);
                                                    }
                                                }
                                            }
                                        }
                                    @endphp

                                    @if ($imageUrl)
                                        <img src="{{ $imageUrl }}" alt="{{ $publication->title }}"
                                            loading="lazy"
                                            onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80';">
                                    @else
                                        <!-- Fallback ke gambar placeholder -->
                                        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                            alt="{{ $publication->title }}" loading="lazy">
                                    @endif
                                @else
                                    <!-- Jika tidak ada image_url -->
                                    <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80"
                                        alt="{{ $publication->title }}" loading="lazy">
                                @endif

                                @if ($publication->badge_text)
                                    <div class="card-badge">{{ $publication->badge_text }}</div>
                                @endif
                            </div>
                            <div class="card-content">
                                <h3 class="card-title">{{ $publication->title }}</h3>
                                <p class="card-description">{{ $publication->description }}</p>
                                <a href="{{ route('publications.show', ['id' => $publication->id, 'slug' => $publication->slug]) }}"
                                    class="card-link"
                                    {{ $publication->is_external ? 'target="_blank" rel="noopener noreferrer"' : '' }}>
                                    Read More
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                    </svg>
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">📚</div>
                    <h3 class="empty-title">No Publications Available</h3>
                    <p class="empty-description">
                        There are currently no publications to display. Please check back later for updates.
                    </p>
                </div>
            @endif

            <!-- External Link Section (Optional) -->
            @if (isset($external_links) && $external_links->count() > 0)
                @foreach ($external_links as $link)
                    <div class="external-link-section">
                        <h3 class="external-title">Additional Resources</h3>
                        <a href="{{ $link->url }}" class="external-link" target="_blank" rel="noopener noreferrer">
                            {{ $link->url }}
                        </a>
                        @if ($link->description)
                            <p class="external-description">{{ $link->description }}</p>
                        @endif
                    </div>
                @endforeach
            @endif
        </div>
    </div>
</section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add scroll animation trigger
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.opacity = '1';
                        entry.target.style.transform = 'translateY(0)';
                    }
                });
            }, observerOptions);

            // Add parallax effect on scroll for hero
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.publications-hero');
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

            // Smooth scroll for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href');
                    if (targetId === '#') return;
                    
                    const targetElement = document.querySelector(targetId);
                    if (targetElement) {
                        window.scrollTo({
                            top: targetElement.offsetTop - 100,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Add random animation delay for cards if more than 6
            const cards = document.querySelectorAll('.publication-card');
            if (cards.length > 6) {
                cards.forEach((card, index) => {
                    if (index >= 6) {
                        const randomDelay = 0.9 + (Math.random() * 0.5);
                        card.style.animationDelay = `${randomDelay}s`;
                    }
                });
            }
        });
    </script>
@endsection