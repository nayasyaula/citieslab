@extends('layouts.app')

@section('title', 'GALLERY - CITIESLAB')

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

        /* Hero Section - Updated with animations */
        .gallery-hero {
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
            animation: zoomIn 20s infinite alternate;
        }

        @keyframes zoomIn {
            0% {
                transform: scale(1.1);
            }
            100% {
                transform: scale(1.15);
            }
        }

        .gallery-hero:hover .hero-bg {
            transform: scale(1.18);
            animation-play-state: paused;
        }

        .hero-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(to bottom, 
                rgba(12, 43, 78, 0.85) 0%,
                rgba(12, 43, 78, 0.82) 50%,
                rgba(12, 43, 78, 0.95) 100%);
            z-index: 2;
        }

        .hero-content {
            position: relative;
            z-index: 3;
            text-align: center;
            color: white;
            padding: 0 2rem;
            max-width: 900px;
            width: 100%;
            opacity: 0;
            transform: translateY(40px);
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
            background: linear-gradient(135deg, #ffffff 0%, #e0f7ff 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            opacity: 0;
            transform: translateY(50px);
            animation: titleSlideIn 1s cubic-bezier(0.4, 0, 0.2, 1) 0.6s forwards;
        }

        @keyframes titleSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-divider {
            width: 120px;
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
            animation: shine 2s ease-in-out 1.5s infinite;
        }

        @keyframes shine {
            to {
                left: 100%;
            }
        }

        .hero-subtitle {
            font-size: clamp(1rem, 2.5vw, 1.4rem);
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

        /* Gallery Content */
        .gallery-section {
            padding: 5rem 0;
            background: var(--color-light);
        }

        .content-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-header {
            text-align: center;
            margin-bottom: 4rem;
            opacity: 0;
            transform: translateY(30px);
            animation: sectionHeaderIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.8s forwards;
        }

        @keyframes sectionHeaderIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: clamp(1.75rem, 4vw, 2.8rem);
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            position: relative;
            display: inline-block;
        }

        .section-title::after {
            content: '';
            position: absolute;
            bottom: -15px;
            left: 50%;
            transform: translateX(-50%);
            width: 100px;
            height: 5px;
            background: linear-gradient(90deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 3px;
            transition: width 0.3s ease;
        }

        .section-title:hover::after {
            width: 150px;
        }

        .section-description {
            font-size: clamp(1rem, 1.5vw, 1.2rem);
            color: #718096;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* Gallery Grid with animations */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .gallery-item {
            position: relative;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            aspect-ratio: 4/3;
            background: white;
            border: 1px solid #E2E8F0;
            opacity: 0;
            transform: translateY(40px) scale(0.95);
            animation-timing-function: cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Staggered animations for gallery items */
        .gallery-item:nth-child(1) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.2s forwards;
        }
        .gallery-item:nth-child(2) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.4s forwards;
        }
        .gallery-item:nth-child(3) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.6s forwards;
        }
        .gallery-item:nth-child(4) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.8s forwards;
        }
        .gallery-item:nth-child(5) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 3.0s forwards;
        }
        .gallery-item:nth-child(6) {
            animation: galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 3.2s forwards;
        }

        @keyframes galleryItemIn {
            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .gallery-item:hover {
            transform: translateY(-20px) scale(1.02);
            box-shadow: 0 30px 60px rgba(0, 0, 0, 0.2);
            border-color: var(--color-primary);
            z-index: 10;
        }

        .gallery-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 1s cubic-bezier(0.4, 0, 0.2, 1);
        }

        .gallery-item:hover .gallery-image {
            transform: scale(1.15);
        }

        .gallery-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(12, 43, 78, 0.95));
            padding: 2.5rem 1.5rem 1.5rem;
            color: white;
            transform: translateY(100%);
            transition: transform 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            backdrop-filter: blur(5px);
        }

        .gallery-item:hover .gallery-overlay {
            transform: translateY(0);
        }

        .gallery-title {
            font-size: clamp(1rem, 1.3vw, 1.3rem);
            font-weight: 700;
            margin-bottom: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.4s ease 0.2s;
        }

        .gallery-item:hover .gallery-title {
            transform: translateY(0);
            opacity: 1;
        }

        .gallery-subtitle {
            font-size: 0.95rem;
            opacity: 0.9;
            line-height: 1.5;
            transform: translateY(20px);
            opacity: 0;
            transition: all 0.4s ease 0.3s;
        }

        .gallery-item:hover .gallery-subtitle {
            transform: translateY(0);
            opacity: 1;
        }

        /* Image Modal */
        .image-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.98);
            z-index: 2000;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            opacity: 0;
            transition: opacity 0.3s ease;
            animation: modalFadeIn 0.4s ease-out;
        }

        @keyframes modalFadeIn {
            from {
                opacity: 0;
            }
            to {
                opacity: 1;
            }
        }

        .image-modal.active {
            display: flex;
            opacity: 1;
        }

        .modal-content {
            position: relative;
            max-width: 90%;
            max-height: 90%;
            background: transparent;
            animation: modalSlideIn 0.5s cubic-bezier(0.4, 0, 0.2, 1);
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: scale(0.8) translateY(20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }

        .modal-image {
            max-width: 100%;
            max-height: 80vh;
            object-fit: contain;
            border-radius: 12px;
            box-shadow: 0 30px 80px rgba(0, 0, 0, 0.7);
            opacity: 0;
            transform: scale(0.9);
            transition: all 0.4s ease 0.1s;
        }

        .image-modal.active .modal-image {
            opacity: 1;
            transform: scale(1);
        }

        .close-modal {
            position: absolute;
            top: -60px;
            right: 0;
            background: rgba(255, 255, 255, 0.15);
            border: none;
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            z-index: 2001;
            backdrop-filter: blur(10px);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .close-modal:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: rotate(90deg) scale(1.1);
            border-color: var(--color-accent);
        }

        .modal-caption {
            position: absolute;
            bottom: -80px;
            left: 0;
            right: 0;
            text-align: center;
            color: white;
            padding: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
            transition: all 0.4s ease 0.2s;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 12px;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .image-modal.active .modal-caption {
            opacity: 1;
            transform: translateY(0);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.75rem;
            color: white;
        }

        .modal-subtitle {
            font-size: 1.1rem;
            opacity: 0.85;
            line-height: 1.5;
            color: rgba(255, 255, 255, 0.9);
        }

        /* Empty State with animation */
        .empty-state {
            text-align: center;
            padding: 6rem 2rem;
            background: white;
            border-radius: 20px;
            border: 2px dashed #E2E8F0;
            margin: 3rem auto;
            max-width: 600px;
            opacity: 0;
            transform: translateY(30px);
            animation: emptyStateIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.2s forwards;
        }

        @keyframes emptyStateIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .empty-icon {
            width: 100px;
            height: 100px;
            background: linear-gradient(135deg, #f0f4f8 0%, #e4e8f0 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            border: 3px solid white;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            animation: iconFloat 3s ease-in-out infinite;
        }

        @keyframes iconFloat {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-10px);
            }
        }

        .empty-icon svg {
            width: 50px;
            height: 50px;
            color: var(--color-primary);
            transition: transform 0.3s ease;
        }

        .empty-state:hover .empty-icon svg {
            transform: scale(1.1);
        }

        .empty-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1rem;
        }

        .empty-message {
            color: #718096;
            max-width: 500px;
            margin: 0 auto;
            line-height: 1.7;
            font-size: 1.1rem;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .gallery-grid {
                grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            }
        }

        @media (max-width: 768px) {
            .gallery-hero {
                min-height: 400px;
                height: 60vh;
            }

            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 2.3rem;
            }

            .gallery-section {
                padding: 4rem 0;
            }

            .content-container {
                padding: 0 1.5rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .gallery-item {
                aspect-ratio: 16/9;
            }

            .gallery-overlay {
                padding: 2rem 1.25rem 1.25rem;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .gallery-hero {
                min-height: 350px;
                height: 50vh;
            }

            .hero-title {
                font-size: 2.2rem;
                margin-bottom: 1rem;
            }

            .hero-subtitle {
                font-size: 1rem;
                margin-bottom: 1.5rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .empty-state {
                padding: 4rem 1.5rem;
            }

            .empty-title {
                font-size: 1.6rem;
            }
        }
    </style>

    <!-- Hero Section -->
    <section class="gallery-hero text-white">
        <!-- Background Image -->
        @if ($galleryHero && $galleryHero->hasImage())
            <div class="hero-bg" style="background-image: url('{{ $galleryHero->image_url }}');"></div>
        @else
            <div class="hero-bg"
                style="background-image: url('https://images.unsplash.com/photo-1487958449943-2429e8be8625?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80');">
            </div>
        @endif

        <!-- Floating Elements Animation -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <!-- Hero Content -->
        <div class="container mx-auto px-6 text-center hero-content">
            <h1 class="hero-title">
                {{ $galleryHero->title ?? 'GALLERY' }}
            </h1>

            <div class="hero-divider"></div>

            <p class="hero-subtitle">
                {{ $galleryHero->subtitle ?? 'Visual Stories of Urban Innovation and Community Engagement' }}
            </p>
        </div>
    </section>

    <!-- Gallery Content -->
    <section class="gallery-section">
        <div class="content-container">
            <!-- Section Header -->
            <div class="section-header">
                <h2 class="section-title">Our Gallery Collection</h2>
                <p class="section-description">
                    Discover our curated collection of images showcasing urban planning projects,
                    community events, and sustainable development initiatives.
                </p>
            </div>

            <!-- Gallery Grid -->
            @if ($galleryItems->count() > 0)
                <div class="gallery-grid">
                    @foreach ($galleryItems as $item)
                        <div class="gallery-item"
                            data-image="{{ $item->image_url ? asset('storage/' . $item->image_url) : 'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80' }}"
                            data-title="{{ $item->title }}" 
                            data-subtitle="{{ $item->subtitle }}"
                            style="animation-delay: {{ 2.2 + ($loop->index * 0.2) }}s;">

                            @if ($item->image_url)
                                <img src="{{ asset('storage/' . $item->image_url) }}" alt="{{ $item->title }}"
                                    class="gallery-image"
                                    loading="lazy"
                                    onerror="this.onerror=null; this.src='https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80'">
                            @else
                                <div
                                    class="w-full h-full bg-gradient-to-r from-blue-50 to-blue-100 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 text-blue-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif

                            <div class="gallery-overlay">
                                <h3 class="gallery-title">{{ $item->title }}</h3>
                                <p class="gallery-subtitle">{{ $item->subtitle }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="empty-title">No Gallery Items Yet</h3>
                    <p class="empty-message">
                        Our gallery is currently being updated with visual stories of our urban planning
                        projects and community engagements. Please check back soon!
                    </p>
                </div>
            @endif

            <!-- Image Modal -->
            <div class="image-modal" id="imageModal">
                <div class="modal-content">
                    <button class="close-modal" id="closeModal">
                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" width="24" height="24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                            </path>
                        </svg>
                    </button>
                    <img src="" alt="" class="modal-image" id="modalImage">
                    <div class="modal-caption">
                        <h3 class="modal-title" id="modalTitle"></h3>
                        <p class="modal-subtitle" id="modalSubtitle"></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const galleryItems = document.querySelectorAll('.gallery-item');
            const imageModal = document.getElementById('imageModal');
            const closeModal = document.getElementById('closeModal');
            const modalImage = document.getElementById('modalImage');
            const modalTitle = document.getElementById('modalTitle');
            const modalSubtitle = document.getElementById('modalSubtitle');

            // Add parallax effect on scroll for hero
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.gallery-hero');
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
                    this.style.animationPlayState = 'running';
                });
            }

            // Open image modal
            galleryItems.forEach(item => {
                item.addEventListener('click', function() {
                    const imageUrl = this.getAttribute('data-image');
                    const title = this.getAttribute('data-title');
                    const subtitle = this.getAttribute('data-subtitle');

                    modalImage.src = imageUrl;
                    modalTitle.textContent = title;
                    modalSubtitle.textContent = subtitle;

                    imageModal.classList.add('active');
                    document.body.style.overflow = 'hidden';

                    // Add loading state
                    modalImage.style.opacity = '0';
                    modalImage.onload = function() {
                        modalImage.style.opacity = '1';
                    };
                });
            });

            // Close image modal
            closeModal.addEventListener('click', function() {
                imageModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            });

            // Close modal when clicking outside
            imageModal.addEventListener('click', function(e) {
                if (e.target === imageModal) {
                    imageModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });

            // Close modal with Escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && imageModal.classList.contains('active')) {
                    imageModal.classList.remove('active');
                    document.body.style.overflow = 'auto';
                }
            });

            // Smooth scroll for page load
            window.addEventListener('load', function() {
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // Handle image errors
            document.querySelectorAll('.gallery-image').forEach(img => {
                img.addEventListener('error', function() {
                    this.src =
                        'https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80';
                });
            });

            // Add animation observer for gallery items
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const items = entry.target.querySelectorAll('.gallery-item');
                        items.forEach((item, index) => {
                            if (!item.style.opacity || item.style.opacity === '0') {
                                setTimeout(() => {
                                    item.style.animation = `galleryItemIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) ${0.3 + (index * 0.1)}s forwards`;
                                }, 50);
                            }
                        });
                    }
                });
            }, observerOptions);

            // Observe gallery grid
            const galleryGrid = document.querySelector('.gallery-grid');
            if (galleryGrid) {
                observer.observe(galleryGrid);
            }

            // Preload images on hover
            galleryItems.forEach(item => {
                item.addEventListener('mouseenter', function() {
                    const img = this.querySelector('img');
                    if (img) {
                        const src = img.getAttribute('src');
                        if (src) {
                            const preloadImg = new Image();
                            preloadImg.src = src;
                        }
                    }
                });
            });

            // Add keyboard navigation for gallery
            let currentGalleryIndex = 0;
            
            document.addEventListener('keydown', function(e) {
                if (imageModal.classList.contains('active')) {
                    if (e.key === 'ArrowRight') {
                        navigateGallery(1);
                    } else if (e.key === 'ArrowLeft') {
                        navigateGallery(-1);
                    }
                }
            });

            function navigateGallery(direction) {
                currentGalleryIndex = (currentGalleryIndex + direction + galleryItems.length) % galleryItems.length;
                const nextItem = galleryItems[currentGalleryIndex];
                
                const imageUrl = nextItem.getAttribute('data-image');
                const title = nextItem.getAttribute('data-title');
                const subtitle = nextItem.getAttribute('data-subtitle');

                modalImage.style.opacity = '0';
                setTimeout(() => {
                    modalImage.src = imageUrl;
                    modalTitle.textContent = title;
                    modalSubtitle.textContent = subtitle;
                    modalImage.style.opacity = '1';
                }, 200);
            }

            // Set current index when opening modal
            galleryItems.forEach((item, index) => {
                item.addEventListener('click', function() {
                    currentGalleryIndex = index;
                });
            });
        });
    </script>
@endsection