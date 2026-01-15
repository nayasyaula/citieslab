@extends('layouts.app')

@section('title', 'ABOUT - CITIESLAB')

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
        .about-hero {
            position: relative;
            overflow: hidden;
            padding: 6rem 0;
            min-height: 600px;
            height: 80vh;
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

        .about-hero:hover .hero-bg {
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

        .hero-content {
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
            font-size: 4rem;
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
            font-size: 1.4rem;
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
        .about-section {
            padding: 5rem 0;
            background: white;
        }

        .content-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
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

        .about-text {
            line-height: 1.8;
            font-size: 1.125rem;
            color: #4A5568;
            margin-bottom: 1.5rem;
            opacity: 0;
            transform: translateY(20px);
            animation: textFadeIn 0.8s ease-out 0.5s forwards;
        }

        @keyframes textFadeIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Core Activities */
        .core-activities {
            background: var(--color-light);
            border-radius: 16px;
            padding: 3rem;
            margin: 3rem 0;
            border-left: 5px solid var(--color-primary);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            opacity: 0;
            transform: translateY(30px);
            animation: cardSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 0.7s forwards;
        }

        @keyframes cardSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .activities-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
            position: relative;
        }

        .activities-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--color-primary);
            border-radius: 2px;
        }

        .activity-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        /* Animasi untuk semua activity items */
        .activity-item {
            display: flex;
            align-items: flex-start;
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            border: 1px solid #E2E8F0;
            opacity: 0;
            transform: translateX(-30px);
            /* HAPUS animasi default, gunakan inline style dari blade */
        }

        /* Animation keyframes tetap sama */
        @keyframes activitySlideIn {
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        /* HAPUS selector ini:
    .activity-item:nth-child(1) { ... }
    .activity-item:nth-child(2) { ... }
    .activity-item:nth-child(3) { ... }
    */

        .activity-item:hover {
            transform: translateY(-8px) scale(1.02);
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            border-color: var(--color-primary);
        }

        .activity-item:last-child {
            margin-bottom: 0;
        }

        .activity-icon {
            flex-shrink: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .activity-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.3), transparent);
            transition: left 0.5s ease;
        }

        .activity-item:hover .activity-icon {
            transform: scale(1.1) rotate(8deg);
        }

        .activity-item:hover .activity-icon::before {
            left: 100%;
        }

        .activity-icon svg {
            width: 24px;
            height: 24px;
            color: white;
            position: relative;
            z-index: 1;
        }

        .activity-text {
            flex: 1;
        }

        .activity-title {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.75rem;
            transition: color 0.3s ease;
        }

        .activity-item:hover .activity-title {
            color: var(--color-primary);
        }

        .activity-description {
            color: #718096;
            line-height: 1.6;
            font-size: 1.05rem;
            margin: 0;
            transition: color 0.3s ease;
        }

        .activity-item:hover .activity-description {
            color: #4A5568;
        }

        /* Foundation Info */
        .foundation-info {
            background: white;
            border-radius: 16px;
            padding: 3rem;
            margin: 3rem 0;
            border: 1px solid #E2E8F0;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
            animation: foundationSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.5s forwards;
        }

        @keyframes foundationSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .foundation-info::before {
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
            0% {
                background-position: 0% 50%;
            }

            50% {
                background-position: 100% 50%;
            }

            100% {
                background-position: 0% 50%;
            }
        }

        .foundation-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
            position: relative;
        }

        .foundation-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 60px;
            height: 3px;
            background: var(--color-primary);
            border-radius: 2px;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .about-hero {
                padding: 4rem 0;
                min-height: 500px;
                height: 60vh;
            }

            .hero-title {
                font-size: 2.8rem;
            }

            .hero-subtitle {
                font-size: 1.2rem;
            }

            .section-title {
                font-size: 2rem;
            }

            .core-activities {
                padding: 2rem;
                margin: 2rem 0;
            }

            .foundation-info {
                padding: 2rem;
                margin: 2rem 0;
            }

            .activity-item {
                flex-direction: column;
                text-align: center;
                padding: 1.5rem;
            }

            .activity-icon {
                margin-right: 0;
                margin-bottom: 1rem;
                width: 50px;
                height: 50px;
            }

            .activity-icon svg {
                width: 20px;
                height: 20px;
            }

            .activities-title,
            .foundation-title {
                font-size: 1.75rem;
            }

            .floating-element {
                display: none;
            }
        }

        @media (max-width: 480px) {
            .about-hero {
                min-height: 400px;
                height: 50vh;
            }

            .hero-title {
                font-size: 2.2rem;
            }

            .hero-subtitle {
                font-size: 1.1rem;
            }

            .section-title {
                font-size: 1.75rem;
            }

            .core-activities,
            .foundation-info {
                padding: 1.5rem;
            }

            .activity-item {
                padding: 1.25rem;
            }

            .hero-divider {
                width: 80px;
            }
        }
    </style>

    <section class="about-hero text-white">
        <!-- Background Image -->
        <div class="hero-bg"
            @if ($aboutHero && $aboutHero->hasImage()) style="background-image: url('{{ $aboutHero->image_url }}');"
             @else
                 style="background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);" @endif>
        </div>

        <!-- Floating Elements Animation -->
        <div class="floating-elements">
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
            <div class="floating-element"></div>
        </div>

        <!-- Hero Content -->
        <div class="container mx-auto px-6 text-center hero-content">
            <h1 class="hero-title">{{ $aboutHero->title ?? 'ABOUT CITIESLAB' }}</h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">
                {{ $aboutHero->subtitle ?? 'Critical Thinking for Urban Issues - Practical Solutions for Modern Cities' }}
            </p>
        </div>
    </section>

    <!-- Main Content -->
    <section class="about-section">
        <div class="container mx-auto px-6">
            <div class="content-container">
                <!-- Introduction -->
                @if (isset($introduction) && $introduction->content)
                    <div class="mb-12">
                        <h2 class="section-title">Who We Are</h2>
                        <div class="about-text">
                            {!! nl2br(e($introduction->content)) !!}
                        </div>
                    </div>
                @else
                    <!-- Fallback introduction jika tidak ada data -->
                    <div class="mb-12">
                        <h2 class="section-title">Who We Are</h2>
                        <div class="about-text">
                            <p>CitiesLab is an innovative urban planning and development think tank dedicated to addressing
                                the complex challenges facing modern cities. We bring together interdisciplinary expertise
                                to create sustainable, resilient, and equitable urban solutions.</p>
                            <p>Our approach combines rigorous academic research with practical, on-the-ground implementation
                                strategies. We believe that great cities are built through collaboration, innovation, and a
                                deep understanding of both global trends and local contexts.</p>
                        </div>
                    </div>
                @endif

                <!-- Core Activities -->
                @if (isset($activities) && $activities->count() > 0)
                    <div class="core-activities">
                        <h2 class="activities-title">Core Activities</h2>
                        <div class="activity-list">
                            @foreach ($activities as $index => $activity)
                                <div class="activity-item" style="animation: activitySlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) {{ 0.9 + $index * 0.2 }}s forwards;">
                                    <div class="activity-icon">
                                        @switch($activity->icon ?? 'shield-check')
                                            @case('building')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                    </path>
                                                </svg>
                                            @break

                                            @case('book-open')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                                                    </path>
                                                </svg>
                                            @break

                                            @case('academic-cap')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path d="M12 14l9-5-9-5-9 5 9 5z"></path>
                                                    <path
                                                        d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                                                    </path>
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222">
                                                    </path>
                                                </svg>
                                            @break

                                            @case('users')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 2.5l-2.5 2.5-2.5-2.5">
                                                    </path>
                                                </svg>
                                            @break

                                            @case('light-bulb')
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                                                    </path>
                                                </svg>
                                            @break

                                            @default
                                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z">
                                                    </path>
                                                </svg>
                                        @endswitch
                                    </div>
                                    <div class="activity-text">
                                        <h3 class="activity-title">{{ $activity->title }}</h3>
                                        <p class="activity-description">{{ $activity->content }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @else
                    <!-- Fallback activities jika tidak ada data -->
                    <div class="core-activities">
                        <h2 class="activities-title">Core Activities</h2>
                        <div class="activity-list">
                            <!-- Activity 1 -->
                            <div class="activity-item" style="animation-delay: 0.9s;">
                                <div class="activity-icon">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                        </path>
                                    </svg>
                                </div>
                                <div class="activity-text">
                                    <h3 class="activity-title">Urban Research & Analysis</h3>
                                    <p class="activity-description">Conducting in-depth research on urban trends,
                                        challenges, and opportunities to inform evidence-based policy and planning.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Collaboration & Foundation -->
                @if (isset($foundation) && $foundation->content)
                    <div class="foundation-info">
                        <h2 class="foundation-title">Collaboration & Foundation</h2>
                        <div class="about-text">
                            {!! nl2br(e($foundation->content)) !!}
                        </div>
                    </div>
                @else
                    <!-- Fallback foundation jika tidak ada data -->
                    <div class="foundation-info">
                        <h2 class="foundation-title">Collaboration & Foundation</h2>
                        <div class="about-text">
                            <p>CitiesLab was founded in 2020 as a response to the growing need for interdisciplinary
                                approaches to urban challenges. Our foundation brings together experts from urban planning,
                                architecture, environmental science, sociology, economics, and technology.</p>
                            <p>We collaborate with universities, government agencies, NGOs, private sector partners, and
                                community organizations to develop comprehensive solutions that address the multifaceted
                                nature of urban development.</p>
                            <p>Our work is guided by principles of sustainability, equity, resilience, and innovation. We
                                believe that by working together across sectors and disciplines, we can create cities that
                                are not only functional and efficient but also inclusive, vibrant, and sustainable.</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add scroll animation trigger
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -100px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animated');
                    }
                });
            }, observerOptions);

            // Observe elements for animations
            document.querySelectorAll('.section-title, .about-text, .activity-item').forEach(el => {
                observer.observe(el);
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

            // Add parallax effect on scroll
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.about-hero');
                if (heroSection) {
                    const rate = scrolled * -0.5;
                    const heroBg = heroSection.querySelector('.hero-bg');
                    if (heroBg) {
                        heroBg.style.transform = `scale(1.1) translateY(${rate}px)`;
                    }
                }
            });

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
        });
    </script>
@endsection
