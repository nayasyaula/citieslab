<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'CITIESLAB - CRITICAL THINKING FOR URBAN ISSUES')</title>
    <!-- Favicon dari database -->
    @if ($favicon = \App\Models\SiteSetting::getValue('setting/favicon'))
        <link rel="icon" type="image/x-icon" href="{{ asset($favicon) }}">
    @else
        <!-- Fallback ke default -->
        <link rel="icon" type="image/x-icon" href="{{ asset('images/fav.png') }}">
    @endif

    <!-- Apple Touch Icon -->
    @if ($appleIcon = \App\Models\SiteSetting::getValue('setting/apple_touch_icon'))
        <link rel="apple-touch-icon" href="{{ asset($appleIcon) }}">
    @else
        <!-- Fallback ke default -->
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    @endif

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --color-light: #F4F4F4;
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-dark: #0C2B4E;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--color-light);
            color: var(--color-dark);
        }

        /* Header dengan transparansi */
        header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            transition: all 0.3s ease;
            background-color: transparent;
            box-shadow: none;
        }

        /* Scroll state */
        header.scrolled {
            background-color: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        header.scrolled .nav-link {
            color: var(--color-dark);
        }

        header.scrolled .nav-link:hover {
            color: var(--color-primary);
        }

        header.scrolled .mobile-menu-btn span {
            background-color: var(--color-dark);
        }

        /* Logo */
        .logo {
            height: 50px;
            transition: all 0.3s ease;
            filter: brightness(0) invert(1);
            -webkit-filter: brightness(0) invert(1);
        }

        header.scrolled .logo {
            filter: none;
            -webkit-filter: none;
        }

        /* Desktop Navigation */
        .nav-link {
            position: relative;
            color: white;
            font-weight: 600;
            padding: 8px 0;
            transition: color 0.3s ease;
        }

        header.scrolled .nav-link {
            color: #4B5563;
        }

        .nav-link:hover {
            color: var(--color-light);
        }

        header.scrolled .nav-link:hover {
            color: var(--color-primary);
        }

        .nav-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background-color: var(--color-light);
            transition: width 0.3s ease;
        }

        header.scrolled .nav-link::after {
            background-color: var(--color-primary);
        }

        .nav-link:hover::after {
            width: 100%;
        }

        /* Mobile Menu Button - DIPERBARUI */
        .mobile-menu-btn {
            width: 30px;
            height: 30px;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            background: transparent;
            border: none;
            cursor: pointer;
            padding: 0;
            z-index: 1002;
        }

        .mobile-menu-btn span {
            display: block;
            height: 3px;
            width: 100%;
            background-color: white;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        header.scrolled .mobile-menu-btn span {
            background-color: #4B5563;
        }

        /* Saat mobile menu aktif - Warna menu button */
        header.mobile-menu-open .mobile-menu-btn span,
        .mobile-menu-btn.active span {
            background-color: var(--color-dark) !important;
        }

        .mobile-menu-btn.active span:nth-child(1) {
            transform: rotate(45deg) translate(6px, 6px);
        }

        .mobile-menu-btn.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-btn.active span:nth-child(3) {
            transform: rotate(-45deg) translate(7px, -7px);
        }

        /* Saat mobile menu aktif - Header jadi putih solid */
        header.mobile-menu-open {
            background-color: white !important;
            backdrop-filter: none !important;
            -webkit-backdrop-filter: none !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1) !important;
        }

        header.mobile-menu-open .logo {
            filter: none !important;
            -webkit-filter: none !important;
        }

        header.mobile-menu-open .nav-link {
            color: var(--color-dark) !important;
        }

        /* Mobile Navigation Menu - DIPERBARUI */
        .mobile-menu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.5s ease;
            background-color: white;
            position: relative;
            z-index: 1001;
            margin-top: 1rem;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .mobile-menu.active {
            max-height: 400px;
            padding: 1rem 0;
        }

        .mobile-nav-link {
            display: block;
            padding: 12px 20px;
            color: var(--color-dark);
            font-weight: 600;
            border-bottom: 1px solid rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .mobile-nav-link:hover {
            color: var(--color-primary);
            background-color: rgba(29, 84, 108, 0.05);
            padding-left: 30px;
        }

        .mobile-nav-link:last-child {
            border-bottom: none;
        }

        /* Hero section untuk demo */
        .hero-section {
            height: 80vh;
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            text-align: center;
            padding-top: 80px;
        }

        /* Enhanced styling untuk footer */
        .footer-gradient {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
        }

        .footer-content {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 3rem;
            align-items: start;
        }

        .contact-info {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .contact-item {
            display: flex;
            align-items: flex-start;
        }

        .contact-icon {
            margin-right: 0.75rem;
            flex-shrink: 0;
            width: 20px;
            height: 20px;
            color: var(--color-light);
        }

        .footer-logo {
            height: 60px;
            margin-bottom: 1.5rem;
            filter: brightness(0) invert(1);
            -webkit-filter: brightness(0) invert(1);

        }

        .footer-divider {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin: 2rem 0;
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 0.75rem;
        }

        .footer-link {
            transition: color 0.3s ease;
            text-align: left;
            color: rgba(255, 255, 255, 0.8);
        }

        .footer-link:hover {
            color: var(--color-light);
        }

        .social-icons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
        }

        .social-icon:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        /* Utility classes */
        .text-primary {
            color: var(--color-primary);
        }

        .text-secondary {
            color: var(--color-secondary);
        }

        /* Hero Title Animation */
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
                    #0C2B4E 100%);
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

        /* Responsive */
        @media (max-width: 768px) {
            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
                text-align: center;
            }

            .contact-item {
                justify-content: center;
            }

            .footer-links {
                align-items: center;
            }

            .social-icons {
                justify-content: center;
            }

            .logo {
                height: 40px;
            }

            .hero-section h1 {
                font-size: 2rem;
            }

            .hero-title {
                font-size: 3rem;
            }
        }

        @media (max-width: 480px) {
            .hero-title {
                font-size: 2.5rem;
            }

            .mobile-menu {
                margin-top: 0.5rem;
            }
        }
    </style>
</head>

<body class="bg-gray-50">
    <header id="main-header">
        <nav class="container mx-auto px-6 py-4">
            <div class="flex justify-between items-center">
                <!-- Logo - diperbesar -->
                <div class="text-2xl font-bold">
                    <img src="{{ asset('images/logo.png') }}" alt="CitiesLab Logo" class="logo">
                </div>

                <!-- Desktop Navigation -->
                <div class="hidden md:flex space-x-8">
                    @php
                        $navbarItems = App\Models\Navigation::navbar()->active()->ordered()->get();
                    @endphp

                    @foreach ($navbarItems as $item)
                        <a href="{{ url($item->url) }}"
                            class="nav-link {{ request()->is(ltrim($item->url, '/')) ? 'active' : '' }}">
                            {{ $item->title }}
                        </a>
                    @endforeach
                </div>

                <!-- Mobile Menu Button -->
                <button class="mobile-menu-btn md:hidden" id="mobile-menu-btn">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>

            <!-- Mobile Navigation Menu -->
            <div class="mobile-menu md:hidden" id="mobile-menu">
                @foreach ($navbarItems as $item)
                    <a href="{{ url($item->url) }}" class="mobile-nav-link">
                        {{ $item->title }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        @yield('content')
    </main>

    <footer class="footer-gradient text-white py-12 mt-16">
        <div class="container mx-auto px-6">
            @php
                $footerData = App\Models\Footer::first();
                $footerMenuItems = App\Models\Navigation::footer()->active()->ordered()->get();
            @endphp

            <div class="footer-content">
                <div>
                    <!-- Logo dari database -->
                    @if ($footerData && $footerData->logo_path)
                        <img src="{{ asset('storage/' . $footerData->logo_path) }}" alt="CitiesLab Logo"
                            class="footer-logo">
                    @else
                        <img src="{{ asset('images/logo.png') }}" alt="CitiesLab Logo" class="footer-logo">
                    @endif

                    <!-- Deskripsi dari database -->
                    @if ($footerData && $footerData->description)
                        <p class="text-gray-300 leading-relaxed mb-4">
                            {{ $footerData->description }}
                        </p>
                    @else
                        <p class="text-gray-300 leading-relaxed mb-4">
                            Citieslab is a unique entity that evokes the critical thinking of urban planning to provide
                            practical
                            and creative solutions for the many urban challenges faced by today's cities.
                        </p>
                    @endif
                </div>

                <div>
                    <h3 class="text-xl font-semibold mb-4">Contact Information</h3>
                    <div class="contact-info">
                        <!-- Alamat dari database -->
                        @if ($footerData && $footerData->address)
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>{{ $footerData->address }}</span>
                            </div>
                        @else
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path fill-rule="evenodd"
                                        d="M5.05 4.05a7 7 0 119.9 9.9L10 18.9l-4.95-4.95a7 7 0 010-9.9zM10 11a2 2 0 100-4 2 2 0 000 4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                                <span>Jl. Achmad Adnawijaya No. 102<br>Bogor Utara Kota Bogor 16152</span>
                            </div>
                        @endif

                        <!-- Telepon dari database -->
                        @if ($footerData && $footerData->phone)
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z">
                                    </path>
                                </svg>
                                <span>{{ $footerData->phone }}</span>
                            </div>
                        @else
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M2 3a1 1 0 011-1h2.153a1 1 0 01.986.836l.74 4.435a1 1 0 01-.54 1.06l-1.548.773a11.037 11.037 0 006.105 6.105l.774-1.548a1 1 0 011.059-.54l4.435.74a1 1 0 01.836.986V17a1 1 0 01-1 1h-2C7.82 18 2 12.18 2 5V3z">
                                    </path>
                                </svg>
                                <span>+62 251 836 5701</span>
                            </div>
                        @endif

                        <!-- Email dari database -->
                        @if ($footerData && ($footerData->email1 || $footerData->email2))
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                    </path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                                <span>
                                    @if ($footerData->email1)
                                        {{ $footerData->email1 }}<br>
                                    @endif
                                    @if ($footerData->email2)
                                        {{ $footerData->email2 }}
                                    @endif
                                </span>
                            </div>
                        @else
                            <div class="contact-item">
                                <svg class="contact-icon" fill="currentColor" viewBox="0 0 20 20"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M2.003 5.884L10 9.882l7.997-3.998A2 2 0 0016 4H4a2 2 0 00-1.997 1.884z">
                                    </path>
                                    <path d="M18 8.118l-8 4-8-4V14a2 2 0 002 2h12a2 2 0 002-2V8.118z"></path>
                                </svg>
                                <span>
                                    citieslab@nuadvisory.id<br>
                                    nua.citieslab@gmail.com
                                </span>
                            </div>
                        @endif
                    </div>
                </div>

                <div>
                    <h3 class="text-xl font-semibold mt-6 mb-4">Follow Us</h3>
                    <div class="social-icons">
                        <!-- Facebook dari database -->
                        @if ($footerData && $footerData->facebook_url)
                            <a href="{{ $footerData->facebook_url }}" target="_blank" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @else
                            <a href="#" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M22 12c0-5.523-4.477-10-10-10S2 6.477 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.987h-2.54V12h2.54V9.797c0-2.506 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.243 0-1.63.771-1.63 1.562V12h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @endif

                        <!-- Twitter dari database -->
                        @if ($footerData && $footerData->twitter_url)
                            <a href="{{ $footerData->twitter_url }}" target="_blank" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                                    </path>
                                </svg>
                            </a>
                        @else
                            <a href="#" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path
                                        d="M8.29 20.251c7.547 0 11.675-6.253 11.675-11.675 0-.178 0-.355-.012-.53A8.348 8.348 0 0022 5.92a8.19 8.19 0 01-2.357.646 4.118 4.118 0 001.804-2.27 8.224 8.224 0 01-2.605.996 4.107 4.107 0 00-6.993 3.743 11.65 11.65 0 01-8.457-4.287 4.106 4.106 0 001.27 5.477A4.072 4.072 0 012.8 9.713v.052a4.105 4.105 0 003.292 4.022 4.095 4.095 0 01-1.853.07 4.108 4.108 0 003.834 2.85A8.233 8.233 0 012 18.407a11.616 11.616 0 006.29 1.84">
                                    </path>
                                </svg>
                            </a>
                        @endif

                        <!-- Instagram dari database -->
                        @if ($footerData && $footerData->instagram_url)
                            <a href="{{ $footerData->instagram_url }}" target="_blank" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @else
                            <a href="#" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M12.315 2c2.43 0 2.784.013 3.808.06 1.064.049 1.791.218 2.427.465a4.902 4.902 0 011.772 1.153 4.902 4.902 0 011.153 1.772c.247.636.416 1.363.465 2.427.048 1.067.06 1.407.06 4.123v.08c0 2.643-.012 2.987-.06 4.043-.049 1.064-.218 1.791-.465 2.427a4.902 4.902 0 01-1.153 1.772 4.902 4.902 0 01-1.772 1.153c-.636.247-1.363.416-2.427.465-1.067.048-1.407.06-4.123.06h-.08c-2.643 0-2.987-.012-4.043-.06-1.064-.049-1.791-.218-2.427-.465a4.902 4.902 0 01-1.772-1.153 4.902 4.902 0 01-1.153-1.772c-.247-.636-.416-1.363-.465-2.427-.047-1.024-.06-1.379-.06-3.808v-.63c0-2.43.013-2.784.06-3.808.049-1.064.218-1.791.465-2.427a4.902 4.902 0 011.153-1.772A4.902 4.902 0 015.45 2.525c.636-.247 1.363-.416 2.427-.465C8.901 2.013 9.256 2 11.685 2h.63zm-.081 1.802h-.468c-2.456 0-2.784.011-3.807.058-.975.045-1.504.207-1.857.344-.467.182-.8.398-1.15.748-.35.35-.566.683-.748 1.15-.137.353-.3.882-.344 1.857-.047 1.023-.058 1.351-.058 3.807v.468c0 2.456.011 2.784.058 3.807.045.975.207 1.504.344 1.857.182.466.399.8.748 1.15.35.35.683.566 1.15.748.353.137.882.3 1.857.344 1.054.048 1.37.058 4.041.058h.08c2.597 0 2.917-.01 3.96-.058.976-.045 1.505-.207 1.858-.344.466-.182.8-.398 1.15-.748.35-.35.566-.683.748-1.15.137-.353.3-.882.344-1.857.048-1.055.058-1.37.058-4.041v-.08c0-2.597-.01-2.917-.058-3.96-.045-.976-.207-1.505-.344-1.858a3.097 3.097 0 00-.748-1.15 3.098 3.098 0 00-1.15-.748c-.353-.137-.882-.3-1.857-.344-1.023-.047-1.351-.058-3.807-.058zM12 6.865a5.135 5.135 0 110 10.27 5.135 5.135 0 010-10.27zm0 1.802a3.333 3.333 0 100 6.666 3.333 3.333 0 000-6.666zm5.338-3.205a1.2 1.2 0 110 2.4 1.2 1.2 0 010-2.4z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @endif

                        <!-- LinkedIn dari database -->
                        @if ($footerData && $footerData->linkedin_url)
                            <a href="{{ $footerData->linkedin_url }}" target="_blank" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @else
                            <a href="#" class="social-icon">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path fill-rule="evenodd"
                                        d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"
                                        clip-rule="evenodd"></path>
                                </svg>
                            </a>
                        @endif
                    </div>
                </div>
            </div>

            <div class="footer-divider"></div>

            <div class="text-center text-gray-400 text-sm">
                <!-- Copyright text dari database -->
                @if ($footerData && $footerData->copyright_text)
                    <p>{{ $footerData->copyright_text }}</p>
                @else
                    <p>&copy; {{ date('Y') }} CitiesLab. All rights reserved.</p>
                @endif
            </div>
        </div>
    </footer>
    <script>
        // JavaScript untuk navbar transparan dan mobile menu
        document.addEventListener('DOMContentLoaded', function() {
            const header = document.getElementById('main-header');
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const mobileMenu = document.getElementById('mobile-menu');

            // Fungsi untuk mengubah navbar saat scroll
            function handleScroll() {
                if (window.scrollY > 50) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            }

            // Fungsi untuk toggle mobile menu
            function toggleMobileMenu() {
                const isActive = mobileMenuBtn.classList.toggle('active');
                mobileMenu.classList.toggle('active');

                // Toggle class mobile-menu-open di header
                if (isActive) {
                    header.classList.add('mobile-menu-open');
                } else {
                    header.classList.remove('mobile-menu-open');
                }

                // Jika menu terbuka, tambahkan event listener untuk menutup saat klik link
                if (mobileMenu.classList.contains('active')) {
                    const mobileLinks = mobileMenu.querySelectorAll('.mobile-nav-link');
                    mobileLinks.forEach(link => {
                        // Hapus event listener lama jika ada
                        link.removeEventListener('click', closeMobileMenu);
                        // Tambah event listener baru
                        link.addEventListener('click', closeMobileMenu);
                    });
                }
            }

            // Fungsi untuk menutup mobile menu
            function closeMobileMenu() {
                mobileMenuBtn.classList.remove('active');
                mobileMenu.classList.remove('active');
                header.classList.remove('mobile-menu-open');
            }

            // Event listeners
            window.addEventListener('scroll', handleScroll);
            mobileMenuBtn.addEventListener('click', toggleMobileMenu);

            // Tutup mobile menu saat klik di luar
            document.addEventListener('click', function(event) {
                const isClickInside = header.contains(event.target);
                if (!isClickInside && mobileMenu.classList.contains('active')) {
                    closeMobileMenu();
                }
            });

            // Inisialisasi state awal
            handleScroll();

            // Highlight menu aktif
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');

            navLinks.forEach(link => {
                const linkPath = link.getAttribute('href');
                if (linkPath === currentPath ||
                    (currentPath === '/' && linkPath === '/') ||
                    (currentPath.startsWith(linkPath) && linkPath !== '/')) {
                    link.classList.add('active');

                    // Tambah garis bawah untuk desktop
                    if (link.classList.contains('nav-link')) {
                        const afterStyle = document.createElement('style');
                        afterStyle.innerHTML = `
                        .nav-link.active::after {
                            width: 100% !important;
                        }
                    `;
                        document.head.appendChild(afterStyle);
                    }
                }
            });
        });
    </script>
</body>

</html>
