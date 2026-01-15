@extends('layouts.app')

@section('title', 'CITIESLAB - CRITICAL THINKING FOR URBAN ISSUES')

@section('content')
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
            --color-accent: #2A9D8F;
            --color-gradient: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        }

        /* Fix untuk gambar tidak blur */
        * {
            image-rendering: -webkit-optimize-contrast;
            image-rendering: crisp-edges;
        }

        /* Hero Slider tanpa zoom dan tidak blur */
        .hero-slider {
            position: relative;
            height: 700px;
            overflow: hidden;
            border-radius: 0 0 40px 40px;
            box-shadow: 0 20px 60px rgba(12, 43, 78, 0.2);
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            backface-visibility: hidden;
            transform: translateZ(0);
            will-change: transform;
        }

        /* Perbaikan utama untuk gambar */
        .slide {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-size: cover !important;
            background-position: center center !important;
            background-repeat: no-repeat !important;
            opacity: 0;
            transition: opacity 1.2s cubic-bezier(0.4, 0, 0.2, 1);
            transform: translate3d(0, 0, 0);
            will-change: opacity;
            z-index: 1;
        }

        .slide.active {
            opacity: 1;
            z-index: 2;
        }

        /* Loading state untuk gambar */
        .slide::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #0C2B4E 0%, #1D546C 100%);
            z-index: -1;
            opacity: 1;
            transition: opacity 0.8s ease;
        }

        .slide.loaded::before {
            opacity: 0;
        }

        /* Overlay dengan opacity yang tepat */
        .slide-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg,
                    rgba(12, 43, 78, 0.7) 0%,
                    rgba(29, 84, 108, 0.5) 100%);
            z-index: 1;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            text-align: center;
            color: white;
            max-width: 1000px;
            padding: 0 40px;
            opacity: 0;
            transform: translateY(40px);
            animation: heroFadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.5s forwards;
        }

        @keyframes heroFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title {
            font-size: 4.5rem;
            font-weight: 800;
            margin-bottom: 2rem;
            line-height: 1.1;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg,
                    #ADD8E6 0%,
                        #6BB8D8 25%,
                        #4094B9 50%,
                        #1A3D64 75%,
                        #0C2B4E 100%
                );
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            background-size: 200% 200%;

            opacity: 0;
            transform: translateY(50px);
            animation:
                titleSlideIn 1s cubic-bezier(0.4, 0, 0.2, 1) 0.8s forwards,
                gradientShift 8s ease infinite 2s;
        }

        @keyframes gradientShift {

            0%,
            100% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }
        }

        @keyframes titleSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-description {
            font-size: 1.4rem;
            margin-bottom: 2.5rem;
            line-height: 1.7;
            opacity: 0.95;
            max-width: 800px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 300;
            letter-spacing: 0.3px;
            opacity: 0;
            transform: translateY(40px);
            animation: subtitleFadeIn 1s cubic-bezier(0.4, 0, 0.2, 1) 1.2s forwards;
        }

        @keyframes subtitleFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-divider {
            width: 150px;
            height: 5px;
            background: linear-gradient(90deg,
                    transparent 0%,
                    var(--color-accent) 50%,
                    transparent 100%);
            margin: 0 auto 4rem;
            border-radius: 2px;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: scaleX(0);
            animation: dividerExpand 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.8s forwards;
        }

        @keyframes dividerExpand {
            to {
                opacity: 1;
                transform: scaleX(1);
            }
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
            animation: shine 3s ease-in-out 2s infinite;
        }

        @keyframes shine {
            to {
                left: 100%;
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
            z-index: 5;
            overflow: hidden;
        }

        .floating-element {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
            animation: float 20s infinite linear;
            backdrop-filter: blur(2px);
        }

        .floating-element:nth-child(1) {
            width: 50px;
            height: 50px;
            top: 20%;
            left: 10%;
            animation-delay: 0s;
            animation-duration: 25s;
        }

        .floating-element:nth-child(2) {
            width: 30px;
            height: 30px;
            top: 65%;
            left: 85%;
            animation-delay: 5s;
            animation-duration: 20s;
        }

        .floating-element:nth-child(3) {
            width: 25px;
            height: 25px;
            top: 85%;
            left: 15%;
            animation-delay: 10s;
            animation-duration: 30s;
        }

        .floating-element:nth-child(4) {
            width: 40px;
            height: 40px;
            top: 30%;
            left: 75%;
            animation-delay: 15s;
            animation-duration: 22s;
        }

        .floating-element:nth-child(5) {
            width: 35px;
            height: 35px;
            top: 70%;
            left: 25%;
            animation-delay: 8s;
            animation-duration: 28s;
        }

        @keyframes float {
            0% {
                transform: translateY(0) rotate(0deg);
                opacity: 0.1;
            }

            25% {
                transform: translateY(-30px) rotate(90deg);
                opacity: 0.3;
            }

            50% {
                transform: translateY(-60px) rotate(180deg);
                opacity: 0.1;
            }

            75% {
                transform: translateY(-30px) rotate(270deg);
                opacity: 0.3;
            }

            100% {
                transform: translateY(0) rotate(360deg);
                opacity: 0.1;
            }
        }

        /* Slider Navigation */
        .slider-dots {
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 15px;
            z-index: 20;
        }

        .dot {
            width: 14px;
            height: 14px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            backdrop-filter: blur(5px);
        }

        .dot.active {
            background: var(--color-accent);
            transform: scale(1.4);
            border-color: rgba(255, 255, 255, 0.5);
            box-shadow: 0 0 20px var(--color-accent);
        }

        .dot:hover:not(.active) {
            background: rgba(255, 255, 255, 0.6);
            transform: scale(1.2);
        }

        .slide-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255, 255, 255, 0.15);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            width: 70px;
            height: 70px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 20;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(10px);
            opacity: 0.7;
        }

        .slide-nav:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-50%) scale(1.1);
            border-color: var(--color-accent);
            opacity: 1;
            box-shadow: 0 0 30px rgba(42, 157, 143, 0.4);
        }

        .slide-nav svg {
            width: 28px;
            height: 28px;
            stroke-width: 2.5;
        }

        .prev {
            left: 40px;
        }

        .next {
            right: 40px;
        }

        /* Features Section */
        .features-section {
            padding: 8rem 0;
            background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
            position: relative;
            overflow: hidden;
        }

        .features-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg,
                    transparent 0%,
                    rgba(29, 84, 108, 0.2) 50%,
                    transparent 100%);
        }

        .section-title {
            font-size: 3.5rem;
            font-weight: 800;
            color: var(--color-dark);
            text-align: center;
            margin-bottom: 1rem;
            position: relative;
            background: linear-gradient(135deg, var(--color-dark) 0%, var(--color-primary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            letter-spacing: -1px;
            opacity: 0;
            transform: translateY(30px);
            animation: sectionTitleIn 1s cubic-bezier(0.4, 0, 0.2, 1) 2.8s forwards;
        }

        @keyframes sectionTitleIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-description {
            font-size: 1.3rem;
            color: #64748b;
            text-align: center;
            max-width: 900px;
            margin: 2rem auto 4rem;
            line-height: 1.8;
            font-weight: 300;
            position: relative;
            padding: 0 20px;
            opacity: 0;
            transform: translateY(30px);
            animation: sectionDescriptionIn 1s cubic-bezier(0.4, 0, 0.2, 1) 3.1s forwards;
        }

        @keyframes sectionDescriptionIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-description::before,
        .section-description::after {
            content: '"';
            font-size: 4rem;
            color: var(--color-accent);
            opacity: 0.3;
            position: absolute;
            font-family: serif;
        }

        .section-description::before {
            top: -20px;
            left: 0;
        }

        .section-description::after {
            bottom: -40px;
            right: 0;
        }

        .see-more-btn {
            background: var(--color-gradient);
            color: white;
            border: none;
            padding: 1.2rem 3rem;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: block;
            margin: 3rem auto;
            font-size: 1rem;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            position: relative;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(29, 84, 108, 0.2);
            opacity: 0;
            transform: translateY(30px);
            animation: buttonFadeIn 1s cubic-bezier(0.4, 0, 0.2, 1) 3.4s forwards;
            text-align: center;
        }

        @keyframes buttonFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .see-more-btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.7s;
        }

        .see-more-btn:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(29, 84, 108, 0.4);
        }

        .see-more-btn:hover::before {
            left: 100%;
        }

        .see-more-btn svg {
            margin-left: 10px;
            transition: transform 0.3s ease;
        }

        .see-more-btn:hover svg {
            transform: translateX(5px);
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .hero-title {
                font-size: 3.8rem;
            }
        }

        @media (max-width: 992px) {
            .hero-slider {
                height: 600px;
            }

            .hero-title {
                font-size: 3.2rem;
            }

            .hero-description {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2.8rem;
            }

            .section-description {
                font-size: 1.2rem;
            }

            .floating-element:nth-child(4),
            .floating-element:nth-child(5) {
                display: none;
            }
        }

        @media (max-width: 768px) {
            .hero-slider {
                height: 500px;
                border-radius: 0 0 30px 30px;
            }

            .hero-title {
                font-size: 2.6rem;
            }

            .hero-description {
                font-size: 1.1rem;
                padding: 0 20px;
            }

            .slide-nav {
                width: 55px;
                height: 55px;
                opacity: 0.9;
            }

            .prev {
                left: 20px;
            }

            .next {
                right: 20px;
            }

            .features-section {
                padding: 6rem 0;
            }

            .section-title {
                font-size: 2.3rem;
            }

            .section-description {
                font-size: 1.1rem;
                margin-bottom: 3rem;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 576px) {
            .hero-slider {
                height: 450px;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-description {
                font-size: 1rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .see-more-btn {
                padding: 1rem 2rem;
                font-size: 1rem;
            }

            .hero-divider {
                width: 100px;
                margin-bottom: 3rem;
            }
        }

        @media (max-width: 400px) {
            .hero-slider {
                height: 400px;
            }

            .hero-title {
                font-size: 1.8rem;
            }

            .hero-content {
                padding: 0 20px;
            }

            .section-title {
                font-size: 1.8rem;
            }
        }

        /* Fix untuk gambar dari Unsplash */
        img[src*="unsplash.com"] {
            image-rendering: auto;
        }
    </style>

    <!-- Hero Section dengan optimasi gambar -->
    <section class="hero-slider">
        <!-- Floating Elements Animation -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        @if (isset($heroSlides) && $heroSlides->where('is_active', true)->count() > 0)
            @foreach ($heroSlides->where('is_active', true) as $slide)
                <div class="slide {{ $loop->first ? 'active loaded' : '' }}"
                    data-image="{{ $slide->image_url ? asset('storage/' . $slide->image_url) . '?v=' . time() : 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80&fit=max' }}"
                    style="background-image: url('{{ $slide->image_url ? asset('storage/' . $slide->image_url) . '?v=' . time() : 'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80&fit=max' }}')">
                    <div class="slide-overlay">
                        <div class="hero-content">
                            <h1 class="hero-title">{{ $slide->title }}</h1>
                            <p class="hero-description">
                                {{ $slide->description }}
                            </p>
                            <div class="hero-divider"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <!-- Default slides dengan gambar HD -->
            <div class="slide active loaded"
                data-image="https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=1080&q=80&fit=max"
                style="background-image: url('https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=1080&q=80&fit=max')">
                <div class="slide-overlay">
                    <div class="hero-content">
                        <h1 class="hero-title">CITIESLAB - Critical Thinking for Urban Issues</h1>
                        <p class="hero-description">
                            Innovative solutions and critical thinking for modern urban challenges. We provide practical
                            approaches to urban planning and development.
                        </p>
                        <div class="hero-divider"></div>
                    </div>
                </div>
            </div>

            <div class="slide loaded"
                data-image="https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=1080&q=80&fit=max"
                style="background-image: url('https://images.unsplash.com/photo-1477959858617-67f85cf4f1df?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&h=1080&q=80&fit=max')">
                <div class="slide-overlay">
                    <div class="hero-content">
                        <h1 class="hero-title">Urban Planning & Sustainable Development</h1>
                        <p class="hero-description">
                            Creating sustainable cities through innovative planning, research, and community engagement.
                        </p>
                        <div class="hero-divider"></div>
                    </div>
                </div>
            </div>
        @endif

        <!-- Navigation Buttons -->
        <button class="slide-nav prev">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
            </svg>
        </button>
        <button class="slide-nav next">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
            </svg>
        </button>

        <!-- Dots Indicator -->
        <div class="slider-dots">
            @if (isset($heroSlides) && $heroSlides->where('is_active', true)->count() > 0)
                @foreach ($heroSlides->where('is_active', true) as $slide)
                    <div class="dot {{ $loop->first ? 'active' : '' }}" data-slide="{{ $loop->index }}"></div>
                @endforeach
            @else
                <!-- Default dots -->
                <div class="dot active" data-slide="0"></div>
                <div class="dot" data-slide="1"></div>
            @endif
        </div>
    </section>

    <!-- Features Section -->
    <section class="features-section">
        <div class="container mx-auto px-6">
            @if (isset($features) && $features->count() > 0)
                <h2 class="section-title">{{ $features->first()->title ?? 'Our Mission & Vision' }}</h2>
                <p class="section-description">
                    {{ $features->first()->description ?? 'CitiesLab is dedicated to providing innovative solutions for urban challenges through critical thinking and practical approaches.' }}
                </p>
            @else
                <!-- Default feature jika data tidak ada -->
                <h2 class="section-title">Our Mission & Vision</h2>
                <p class="section-description">
                    CitiesLab is dedicated to providing innovative solutions for urban challenges through critical thinking
                    and practical approaches. We combine research, planning, and community engagement to create sustainable
                    and livable cities for the future.
                </p>
            @endif

            <button class="see-more-btn" type="button" onclick="window.location.href='{{ route('about') }}'">
                Learn More About Us
            </button>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const slides = document.querySelectorAll('.slide');
            const dots = document.querySelectorAll('.dot');
            const prevBtn = document.querySelector('.prev');
            const nextBtn = document.querySelector('.next');
            let currentSlide = 0;
            let slideInterval;

            // Fungsi untuk preload gambar dengan benar
            function preloadImages() {
                slides.forEach((slide, index) => {
                    const imageUrl = slide.getAttribute('data-image') ||
                        slide.style.backgroundImage.replace(/url\(['"]?(.*?)['"]?\)/i, '$1');

                    if (imageUrl && imageUrl !== 'none') {
                        const img = new Image();
                        img.src = imageUrl;

                        img.onload = function() {
                            slide.classList.add('loaded');
                            console.log(`✅ Gambar ${index + 1} loaded: ${imageUrl}`);

                            // Setelah gambar loaded, update background dengan benar
                            slide.style.backgroundImage = `url('${imageUrl}')`;
                            slide.style.backgroundSize = 'cover';
                            slide.style.backgroundPosition = 'center';
                            slide.style.backgroundRepeat = 'no-repeat';

                            // Force GPU acceleration
                            slide.style.transform = 'translate3d(0, 0, 0)';
                        };

                        img.onerror = function() {
                            console.error(`❌ Gagal load gambar ${index + 1}: ${imageUrl}`);
                            // Fallback ke gambar default HD
                            const fallbackUrl =
                                'https://images.unsplash.com/photo-1449824913935-59a10b8d2000?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80&fit=max';
                            slide.style.backgroundImage = `url('${fallbackUrl}')`;
                            slide.classList.add('loaded');
                        };
                    }
                });
            }

            // Preload semua gambar saat halaman dimuat
            preloadImages();

            // Optimasi gambar untuk slides berikutnya
            function optimizeNextSlideImage() {
                const nextIndex = (currentSlide + 1) % slides.length;
                const nextSlide = slides[nextIndex];

                if (!nextSlide.classList.contains('loaded')) {
                    const imageUrl = nextSlide.getAttribute('data-image') ||
                        nextSlide.style.backgroundImage.replace(/url\(['"]?(.*?)['"]?\)/i, '$1');

                    if (imageUrl && imageUrl !== 'none') {
                        const img = new Image();
                        img.src = imageUrl;
                        img.onload = function() {
                            nextSlide.classList.add('loaded');
                        };
                    }
                }
            }

            // Function to show specific slide dengan smooth transition
            function showSlide(n) {
                // Matikan semua slide
                slides.forEach(slide => {
                    slide.classList.remove('active');
                    // Reset transform untuk mencegah blur
                    slide.style.transform = 'translate3d(0, 0, 0)';
                });

                dots.forEach(dot => dot.classList.remove('active'));

                // Update current slide
                currentSlide = (n + slides.length) % slides.length;

                // Reset dan start animations untuk slide baru
                const activeSlide = slides[currentSlide];
                const heroContent = activeSlide.querySelector('.hero-content');
                const heroTitle = activeSlide.querySelector('.hero-title');
                const heroDescription = activeSlide.querySelector('.hero-description');
                const heroDivider = activeSlide.querySelector('.hero-divider');

                // Reset animations jika ada
                if (heroContent) heroContent.style.animation = 'none';
                if (heroTitle) heroTitle.style.animation = 'none';
                if (heroDescription) heroDescription.style.animation = 'none';
                if (heroDivider) heroDivider.style.animation = 'none';

                // Force reflow untuk restart animations
                void(heroContent && heroContent.offsetWidth);
                void(heroTitle && heroTitle.offsetWidth);
                void(heroDescription && heroDescription.offsetWidth);
                void(heroDivider && heroDivider.offsetWidth);

                // Apply active class dengan delay kecil untuk mencegah flash
                setTimeout(() => {
                    activeSlide.classList.add('active');
                    dots[currentSlide].classList.add('active');

                    // Restart animations dengan delays
                    setTimeout(() => {
                        if (heroContent) {
                            heroContent.style.animation =
                                'heroFadeIn 1.2s cubic-bezier(0.4, 0, 0.2, 1) 0.5s forwards';
                        }
                        if (heroTitle) {
                            heroTitle.style.animation =
                                'titleSlideIn 1s cubic-bezier(0.4, 0, 0.2, 1) 0.8s forwards';
                        }
                        if (heroDescription) {
                            heroDescription.style.animation =
                                'subtitleFadeIn 1s cubic-bezier(0.4, 0, 0.2, 1) 1.2s forwards';

                            // Typing effect untuk deskripsi
                            if (!heroDescription.hasAttribute('data-typed')) {
                                const originalText = heroDescription.textContent;
                                heroDescription.textContent = '';
                                heroDescription.setAttribute('data-typed', 'true');

                                let i = 0;

                                function typeWriter() {
                                    if (i < originalText.length) {
                                        heroDescription.textContent += originalText.charAt(i);
                                        i++;
                                        setTimeout(typeWriter, 30);
                                    }
                                }
                                setTimeout(typeWriter, 500);
                            }
                        }
                        if (heroDivider) {
                            heroDivider.style.animation =
                                'dividerExpand 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.8s forwards';
                        }
                    }, 50);

                    // Optimasi gambar untuk slide berikutnya
                    optimizeNextSlideImage();

                    // Force GPU acceleration untuk mencegah blur
                    activeSlide.style.transform = 'translate3d(0, 0, 0)';
                    activeSlide.style.willChange = 'opacity';

                }, 10);
            }

            // Next slide function
            function nextSlide() {
                showSlide(currentSlide + 1);
            }

            // Previous slide function
            function prevSlide() {
                showSlide(currentSlide - 1);
            }

            // Start auto slide
            function startSlideShow() {
                clearInterval(slideInterval); // Clear existing interval
                slideInterval = setInterval(nextSlide, 6000);
            }

            // Stop auto slide
            function stopSlideShow() {
                clearInterval(slideInterval);
            }

            // Event listeners untuk navigation
            nextBtn.addEventListener('click', function() {
                stopSlideShow();
                nextSlide();
                startSlideShow();
            });

            prevBtn.addEventListener('click', function() {
                stopSlideShow();
                prevSlide();
                startSlideShow();
            });

            // Dot click events
            dots.forEach((dot, index) => {
                dot.addEventListener('click', function() {
                    stopSlideShow();
                    showSlide(index);
                    startSlideShow();
                });
            });

            // Pause on hover
            const slider = document.querySelector('.hero-slider');
            slider.addEventListener('mouseenter', stopSlideShow);
            slider.addEventListener('mouseleave', startSlideShow);

            // Initialize slider setelah semua gambar preloaded
            setTimeout(() => {
                showSlide(0);
                startSlideShow();

                // Force repaint untuk mencegah blur
                slides.forEach(slide => {
                    slide.style.transform = 'translateZ(0)';
                });
            }, 300);

            // Floating elements interaction
            const floatingElements = document.querySelectorAll('.floating-element');
            floatingElements.forEach((element) => {
                element.addEventListener('mouseenter', function() {
                    this.style.animationPlayState = 'paused';
                    this.style.transform = 'scale(1.3)';
                    this.style.background = 'rgba(255, 255, 255, 0.2)';
                    this.style.boxShadow = '0 0 30px rgba(255, 255, 255, 0.3)';
                });

                element.addEventListener('mouseleave', function() {
                    this.style.animationPlayState = 'running';
                    this.style.transform = '';
                    this.style.background = 'rgba(255, 255, 255, 0.1)';
                    this.style.boxShadow = 'none';
                });
            });

            // Mouse move particle effect (optional)
            slider.addEventListener('mousemove', function(e) {
                if (Math.random() > 0.7) { // 30% chance untuk efek
                    const floatingContainer = document.querySelector('.floating-elements');
                    const particle = document.createElement('div');
                    particle.style.position = 'absolute';
                    particle.style.width = '3px';
                    particle.style.height = '3px';
                    particle.style.background = 'rgba(255, 255, 255, 0.5)';
                    particle.style.borderRadius = '50%';
                    particle.style.left = e.clientX + 'px';
                    particle.style.top = e.clientY + 'px';
                    particle.style.pointerEvents = 'none';
                    particle.style.zIndex = '6';

                    // Add random movement
                    const randomX = Math.random() * 40 - 20;
                    const randomY = Math.random() * 40 - 20;

                    particle.animate([{
                            transform: 'translate(0, 0) scale(1)',
                            opacity: 1
                        },
                        {
                            transform: `translate(${randomX}px, ${randomY}px) scale(0)`,
                            opacity: 0
                        }
                    ], {
                        duration: 1000,
                        easing: 'ease-out'
                    });

                    floatingContainer.appendChild(particle);

                    setTimeout(() => {
                        particle.remove();
                    }, 1000);
                }
            });

            // Window resize handler untuk mencegah blur
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(function() {
                    // Force re-render slider
                    slides.forEach(slide => {
                        if (slide.classList.contains('active')) {
                            slide.style.backgroundSize = 'cover';
                            slide.style.backgroundPosition = 'center';
                        }
                    });
                }, 250);
            });
        });
    </script>
@endsection
