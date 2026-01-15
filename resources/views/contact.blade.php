@extends('layouts.app')

@section('title', 'CONTACT - CITIESLAB')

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
        .contact-hero {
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

        .contact-hero:hover .hero-bg {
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

        .contact-content {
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

        /* Contact Section */
        .contact-section {
            padding: 5rem 0;
            background: var(--color-light);
        }

        .contact-container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 3rem;
            text-align: center;
            position: relative;
            opacity: 0;
            transform: translateY(20px);
            animation: sectionTitleIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 1.5s forwards;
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

        /* Contact Grid with animations */
        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
            margin-bottom: 4rem;
        }

        .contact-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
        }

        .contact-card:nth-child(1) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 1.8s forwards;
        }

        .contact-card:nth-child(2) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 2.0s forwards;
        }

        .contact-card:nth-child(3) {
            animation: cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 2.2s forwards;
        }

        @keyframes cardSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .contact-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            transition: all 0.3s ease;
        }

        .contact-card:hover {
            transform: translateY(-12px);
            box-shadow: var(--shadow-heavy);
        }

        .contact-card:hover::before {
            height: 8px;
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-primary) 100%);
        }

        .card-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            overflow: hidden;
        }

        .card-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--color-accent) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .contact-card:hover .card-icon {
            transform: scale(1.15) rotate(360deg);
        }

        .contact-card:hover .card-icon::before {
            opacity: 1;
        }

        .card-icon svg {
            width: 36px;
            height: 36px;
            color: white;
            position: relative;
            z-index: 1;
            transition: transform 0.3s ease;
        }

        .contact-card:hover .card-icon svg {
            transform: scale(1.1);
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 1.5rem;
            transition: color 0.3s ease;
        }

        .contact-card:hover .card-title {
            color: var(--color-primary);
        }

        .card-content {
            font-size: 1.1rem;
            color: var(--color-gray);
            line-height: 1.7;
            transition: color 0.3s ease;
        }

        .contact-card:hover .card-content {
            color: #4A5568;
        }

        .contact-link {
            color: var(--color-primary);
            text-decoration: none;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            font-weight: 600;
            display: inline-block;
            padding: 0.25rem 0;
            position: relative;
        }

        .contact-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--color-primary);
            transition: width 0.3s ease;
        }

        .contact-link:hover {
            color: var(--color-accent);
            transform: translateY(-3px);
        }

        .contact-link:hover::after {
            width: 100%;
        }

        /* Social Section */
        .social-section {
            margin-top: 4rem;
            padding-top: 4rem;
            border-top: 2px solid #E2E8F0;
            text-align: center;
            opacity: 0;
            transform: translateY(30px);
            animation: sectionSlideIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 2.4s forwards;
        }

        @keyframes sectionSlideIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .social-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 3rem;
            position: relative;
            display: inline-block;
            opacity: 0;
            transform: translateY(20px);
            animation: titleSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 2.6s forwards;
        }

        .social-title::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--color-primary);
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .social-title:hover::after {
            width: 100px;
        }

        .social-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            max-width: 800px;
            margin: 0 auto;
        }

        .social-card {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-align: center;
            text-decoration: none;
            color: inherit;
            position: relative;
            overflow: hidden;
            opacity: 0;
            transform: translateY(30px);
        }

        .social-card:nth-child(1) {
            animation: socialCardIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 2.8s forwards;
        }

        .social-card:nth-child(2) {
            animation: socialCardIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 3.0s forwards;
        }

        .social-card:nth-child(3) {
            animation: socialCardIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) 3.2s forwards;
        }

        @keyframes socialCardIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .social-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            transition: all 0.3s ease;
        }

        .social-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: var(--shadow-heavy);
            border-color: var(--color-primary);
        }

        .social-card:hover::before {
            height: 6px;
            background: linear-gradient(135deg, var(--color-accent) 0%, var(--color-primary) 100%);
        }

        .social-icon {
            width: 70px;
            height: 70px;
            background: var(--color-light);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .social-icon::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--color-primary) 0%, transparent 100%);
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .social-card:hover .social-icon {
            background: var(--color-primary);
            transform: scale(1.15) rotate(360deg);
            border-color: rgba(255, 255, 255, 0.3);
        }

        .social-card:hover .social-icon::before {
            opacity: 1;
        }

        .social-icon svg {
            width: 32px;
            height: 32px;
            color: var(--color-primary);
            transition: all 0.5s cubic-bezier(0.4, 0, 0.2, 1);
            position: relative;
            z-index: 1;
        }

        .social-card:hover .social-icon svg {
            color: white;
            transform: scale(1.1);
        }

        .social-name {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
            transition: color 0.3s ease;
        }

        .social-card:hover .social-name {
            color: var(--color-primary);
        }

        .social-handle {
            font-size: 1rem;
            color: var(--color-gray);
            font-weight: 500;
            transition: color 0.3s ease;
        }

        .social-card:hover .social-handle {
            color: #4A5568;
        }

        /* Map Section */
        .map-section {
            margin-top: 4rem;
            padding: 3rem;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            opacity: 0;
            transform: translateY(30px);
            animation: mapSectionIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 3.4s forwards;
        }

        @keyframes mapSectionIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .map-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
            margin-bottom: 2rem;
            text-align: center;
        }

        .map-container {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            height: 300px;
            background: var(--color-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-dark);
            font-weight: 600;
            position: relative;
            overflow: hidden;
        }

        .map-container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg,
                    rgba(29, 84, 108, 0.1) 0%,
                    rgba(26, 61, 100, 0.1) 100%);
        }

        /* Styling untuk iframe map */
        .map-container iframe {
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(226, 232, 240, 0.8);
            filter: saturate(1.1) contrast(1.05);
            transition: all 0.3s ease;
        }

        .map-container iframe:hover {
            box-shadow: 0 8px 30px rgba(0, 0, 0, 0.15);
            filter: saturate(1.2) contrast(1.1);
        }

        /* Animation untuk map section */
        @keyframes mapSectionIn {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .map-section {
            margin-top: 4rem;
            padding: 3rem;
            background: white;
            border-radius: 16px;
            box-shadow: var(--shadow-light);
            border: 1px solid #E2E8F0;
            opacity: 0;
            transform: translateY(30px);
            animation: mapSectionIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) 3.4s forwards;
        }

        /* Responsive untuk mobile */
        @media (max-width: 768px) {
            .map-container iframe {
                height: 250px;
            }

            .map-section {
                padding: 2rem;
                margin-top: 3rem;
            }
        }

        @media (max-width: 480px) {
            .map-section {
                padding: 1.5rem;
            }
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .contact-hero {
                padding: 4rem 0;
                min-height: 400px;
                height: 60vh;
            }

            .section-title {
                font-size: 2rem;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .contact-card {
                padding: 2rem;
            }

            .social-row {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .social-card {
                padding: 1.5rem;
            }

            .map-section {
                padding: 2rem;
                margin-top: 3rem;
            }

            .map-container {
                height: 250px;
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

            .social-title {
                font-size: 1.75rem;
            }

            .contact-card {
                padding: 1.5rem;
            }

            .map-section {
                padding: 1.5rem;
            }
        }
    </style>

    @php
        // Pastikan $contactData adalah objek model atau null
        if ($contactData instanceof \Illuminate\Support\Collection) {
            $contactData = $contactData->first();
        }

        // Parse social media dari JSON
        $socialMedia = [];
        if ($contactData && $contactData->social_media) {
            if (is_string($contactData->social_media)) {
                $socialMedia = json_decode($contactData->social_media, true) ?? [];
            } elseif (is_array($contactData->social_media)) {
                $socialMedia = $contactData->social_media;
            }
        }

        // Default data jika tidak ada di database
        $defaultData = [
            'hero_title' => 'CONTACT',
            'address_line1' => 'Jalan Guntur No 9, Bogor Tengah',
            'address_line2' => 'Kota Bogor. 16128',
            'email_primary' => 'citieslab@nuadvisory.id',
            'email_secondary' => 'nua.citieslab@gmail.com',
            'phone_number' => '+62 51 8365701',
            'social_media' => [
                [
                    'platform' => 'instagram',
                    'name' => 'Instagram',
                    'handle' => '@citieslab',
                    'url' => 'https://instagram.com/citieslab',
                ],
                [
                    'platform' => 'linkedin',
                    'name' => 'LinkedIn',
                    'handle' => 'CitiesLab',
                    'url' => 'https://linkedin.com/company/citieslab',
                ],
                [
                    'platform' => 'youtube',
                    'name' => 'YouTube',
                    'handle' => 'CitiesLab Channel',
                    'url' => 'https://youtube.com/@citieslab',
                ],
            ],
        ];
    @endphp

    <!-- Hero Section -->
    <section class="contact-hero text-white">
        <!-- Background Image -->
        <div class="hero-bg"
            @if ($contactHero && $contactHero->hasImage()) style="background-image: url('{{ $contactHero->image_url }}');"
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
        <div class="container mx-auto px-6 text-center contact-content">
            <h1 class="hero-title">
                {{ optional($contactData)->hero_title ?? $defaultData['hero_title'] }}
            </h1>
            <div class="hero-divider"></div>
            <p class="hero-subtitle">
                {{ $contactHero->subtitle ?? 'Stay Updated with the Latest Urban Planning Insights, Research, and Activities from CitiesLab' }}
            </p>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-section">
        <div class="container mx-auto px-6">
            <div class="contact-container">
                <h2 class="section-title">Get In Touch</h2>

                <!-- Contact Information Cards -->
                <div class="contact-grid">

                    <!-- Address Card -->
                    <div class="contact-card">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                </path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                        </div>
                        <h3 class="card-title">Address</h3>
                        <div class="card-content">
                            {{ optional($contactData)->address_line1 ?? $defaultData['address_line1'] }}<br>
                            {{ optional($contactData)->address_line2 ?? $defaultData['address_line2'] }}
                        </div>
                    </div>

                    <!-- Email Card -->
                    <div class="contact-card">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="card-title">Email</h3>
                        <div class="card-content">
                            @if (optional($contactData)->email_primary ?? $defaultData['email_primary'])
                                <a href="mailto:{{ optional($contactData)->email_primary ?? $defaultData['email_primary'] }}"
                                    class="contact-link">
                                    {{ optional($contactData)->email_primary ?? $defaultData['email_primary'] }}
                                </a><br>
                            @endif

                            @if (optional($contactData)->email_secondary ?? $defaultData['email_secondary'])
                                <a href="mailto:{{ optional($contactData)->email_secondary ?? $defaultData['email_secondary'] }}"
                                    class="contact-link">
                                    {{ optional($contactData)->email_secondary ?? $defaultData['email_secondary'] }}
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Phone Card -->
                    <div class="contact-card">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="card-title">Phone</h3>
                        <div class="card-content">
                            @if (optional($contactData)->phone_number ?? $defaultData['phone_number'])
                                <a href="tel:{{ str_replace(' ', '', optional($contactData)->phone_number ?? $defaultData['phone_number']) }}"
                                    class="contact-link">
                                    {{ optional($contactData)->phone_number ?? $defaultData['phone_number'] }}
                                </a>
                            @endif
                        </div>
                    </div>

                </div>

                <!-- Social Media Section -->
                @if (count($socialMedia) > 0)
                    <div class="social-section">
                        <h3 class="social-title">Follow Us</h3>
                        <div class="social-row">

                            @foreach ($socialMedia as $index => $social)
                                @php
                                    $platform = $social['platform'] ?? '';
                                    $name = $social['name'] ?? '';
                                    $handle = $social['handle'] ?? '';
                                    $url = $social['url'] ?? '#';

                                    // Icon berdasarkan platform
                                    $iconSvg = '';
                                    switch ($platform) {
                                        case 'instagram':
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z"/>
                                </svg>';
                                            break;
                                        case 'linkedin':
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                                </svg>';
                                            break;
                                        case 'youtube':
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.498 6.186a3.016 3.016 0 0 0-2.122-2.136C19.505 3.545 12 3.545 12 3.545s-7.505 0-9.377.505A3.017 3.017 0 0 0 .502 6.186C0 8.07 0 12 0 12s0 3.93.502 5.814a3.016 3.016 0 0 0 2.122 2.136c1.871.505 9.376.505 9.376.505s7.505 0 9.377-.505a3.015 3.015 0 0 0 2.122-2.136C24 15.93 24 12 24 12s0-3.93-.502-5.814zM9.545 15.568V8.432L15.818 12l-6.273 3.568z"/>
                                </svg>';
                                            break;
                                        case 'facebook':
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/>
                                </svg>';
                                            break;
                                        case 'twitter':
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z"/>
                                </svg>';
                                            break;
                                        default:
                                            $iconSvg = '<svg fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 15l-5-5 1.41-1.41L10 14.17l7.59-7.59L19 8l-9 9z"/>
                                </svg>';
                                    }
                                @endphp

                                <a href="{{ $url }}" target="_blank" class="social-card"
                                    style="animation-delay: {{ 2.8 + $index * 0.2 }}s;">
                                    <div class="social-icon">
                                        {!! $iconSvg !!}
                                    </div>
                                    <div class="social-name">{{ $name }}</div>
                                    <div class="social-handle">{{ $handle }}</div>
                                </a>
                            @endforeach

                        </div>
                    </div>
                @endif

                <!-- Map Section -->
                <div class="map-section">
                    <h3 class="map-title">Our Location</h3>
                    <div class="map-container">
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3963.501090286544!2d106.8022662160406!3d-6.584460073432261!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c5087e52ef0d%3A0x5ce15d4e8478b524!2sNusantara%20Urban%20Advisory!5e0!3m2!1sid!2sid!4v1766561454605!5m2!1sid!2sid"
                            width="100%" height="100%" style="border:0; border-radius: 12px;" allowfullscreen
                            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add parallax effect on scroll for hero
            window.addEventListener('scroll', function() {
                const scrolled = window.pageYOffset;
                const heroSection = document.querySelector('.contact-hero');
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

            // Add ripple effect to contact cards on click
            const contactCards = document.querySelectorAll('.contact-card');
            contactCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    const rect = this.getBoundingClientRect();
                    const ripple = document.createElement('div');
                    ripple.style.position = 'absolute';
                    ripple.style.width = '20px';
                    ripple.style.height = '20px';
                    ripple.style.borderRadius = '50%';
                    ripple.style.backgroundColor = 'rgba(29, 84, 108, 0.2)';
                    ripple.style.left = (e.clientX - rect.left - 10) + 'px';
                    ripple.style.top = (e.clientY - rect.top - 10) + 'px';
                    ripple.style.transform = 'scale(0)';
                    ripple.style.transition = 'transform 0.6s ease, opacity 0.6s ease';

                    this.appendChild(ripple);

                    setTimeout(() => {
                        ripple.style.transform = 'scale(20)';
                        ripple.style.opacity = '0';
                    }, 10);

                    setTimeout(() => {
                        ripple.remove();
                    }, 600);
                });
            });

            // Add smooth scroll for anchor links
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

            // Add animation for cards on scroll
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const cards = entry.target.querySelectorAll('.contact-card, .social-card');
                        cards.forEach((card, index) => {
                            if (!card.style.opacity || card.style.opacity === '0') {
                                setTimeout(() => {
                                    card.style.animation =
                                        `cardSlideIn 0.6s cubic-bezier(0.4, 0, 0.2, 1) ${0.3 + (index * 0.1)}s forwards`;
                                }, 50);
                            }
                        });

                        // For map section
                        const mapSection = entry.target.querySelector('.map-section');
                        if (mapSection && (!mapSection.style.opacity || mapSection.style.opacity ===
                                '0')) {
                            mapSection.style.animation =
                                'mapSectionIn 0.8s cubic-bezier(0.4, 0, 0.2, 1) forwards';
                        }
                    }
                });
            }, observerOptions);

            // Observe contact container
            const contactContainer = document.querySelector('.contact-container');
            if (contactContainer) {
                observer.observe(contactContainer);
            }
        });
    </script>
@endsection
