<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('images/fav.png') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/dracula.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/addon/edit/matchbrackets.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-danger: #E53E3E;
            --color-success: #38A169;
            --color-warning: #D69E2E;
            --color-light: #F7FAFC;
            --color-dark: #2D3748;
            --color-sidebar: #0C2B4E;
            --color-bg: linear-gradient(135deg, #f8fafc 0%, #edf2f7 100%);
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--color-bg);
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ===== SIDEBAR ===== */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, var(--color-sidebar) 0%, #152A4A 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            box-shadow: 4px 0 25px rgba(0, 0, 0, 0.15);
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
        }

        .sidebar::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar::-webkit-scrollbar-track {
            background: rgba(255, 255, 255, 0.05);
        }

        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255, 255, 255, 0.2);
            border-radius: 3px;
        }

        .sidebar-header {
            padding: 1.75rem 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            background: rgba(255, 255, 255, 0.03);
        }

        .logo-wrapper {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .logo-wrapper img {
            width: 180px;
            height: auto;
            filter: brightness(0) invert(1);
        }

        .admin-info {
            text-align: center;
        }

        .admin-title {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.25rem;
            color: white;
            letter-spacing: 0.5px;
        }

        .admin-subtitle {
            font-size: 0.8rem;
            color: rgba(255, 255, 255, 0.6);
            font-weight: 400;
        }

        .nav {
            padding: 1.5rem 0;
            flex: 1;
        }

        .nav-section {
            margin-bottom: 1.5rem;
        }

        .nav-section:last-child {
            margin-bottom: 0;
        }

        .nav-section-title {
            padding: 0.5rem 1.5rem 0.25rem;
            font-size: 0.7rem;
            text-transform: uppercase;
            color: rgba(255, 255, 255, 0.4);
            letter-spacing: 1px;
            font-weight: 600;
        }

        .nav-link {
            display: flex;
            align-items: center;
            padding: 0.75rem 1.5rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
            font-weight: 500;
            position: relative;
            margin: 0.125rem 0;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.08);
            color: white;
            border-left-color: var(--color-accent);
            padding-left: 1.75rem;
        }

        .nav-link.active {
            background: linear-gradient(90deg, rgba(255, 255, 255, 0.12) 0%, rgba(255, 255, 255, 0.05) 100%);
            color: white;
            border-left-color: var(--color-accent);
            font-weight: 600;
        }

        .nav-link i, .nav-link svg {
            width: 20px;
            margin-right: 0.75rem;
            font-size: 1rem;
            text-align: center;
            color: inherit;
            opacity: 0.9;
        }

        .nav-divider {
            height: 1px;
            background: rgba(255, 255, 255, 0.1);
            margin: 1rem 1.5rem;
        }

        .sidebar-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .version {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.4);
        }

        /* Logout Button Styling */
        .logout-form {
            width: 100%;
        }

        .logout-button {
            background: none;
            border: none;
            color: inherit;
            font: inherit;
            cursor: pointer;
            padding: 0;
            margin: 0;
            text-align: left;
            width: 100%;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 2rem;
            transition: margin-left 0.3s ease, padding 0.3s ease;
            min-height: 100vh;
            background: var(--color-bg);
        }

        /* ===== MOBILE TOGGLE ===== */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1100;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            width: 44px;
            height: 44px;
            font-size: 1.2rem;
            cursor: pointer;
            box-shadow: 0 4px 15px rgba(29, 84, 108, 0.3);
            transition: all 0.3s ease;
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.4);
        }

        /* ===== MOBILE OVERLAY ===== */
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(3px);
            z-index: 999;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .sidebar {
                width: 260px;
            }
            
            .main-content {
                margin-left: 260px;
                padding: 1.75rem;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
                box-shadow: 0 0 30px rgba(0, 0, 0, 0.25);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
                padding: 1.5rem;
            }

            .sidebar-toggle {
                display: flex;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 1.25rem;
            }

            .sidebar-header {
                padding: 1.25rem;
            }

            .nav-link {
                padding: 0.75rem 1.25rem;
            }

            .logo-wrapper img {
                width: 150px;
            }
        }

        @media (max-width: 480px) {
            .sidebar {
                width: 100%;
            }

            .main-content {
                padding: 1rem;
            }

            .sidebar-toggle {
                width: 40px;
                height: 40px;
                top: 0.75rem;
                left: 0.75rem;
            }

            .admin-title {
                font-size: 1.125rem;
            }

            .admin-subtitle {
                font-size: 0.75rem;
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .text-left {
            text-align: left;
        }

        .w-full {
            width: 100%;
        }

        .inline {
            display: inline;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        /* ===== ANIMATIONS ===== */
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
</head>

<body>
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Mobile Overlay -->
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <header class="sidebar-header">
            <div class="logo-wrapper">
                <img src="{{ asset('images/logo.png') }}" alt="CitiesLab Logo">
            </div>
            <div class="admin-info">
                <p class="admin-subtitle">Management Dashboard</p>
            </div>
        </header>

        <nav class="nav">
            <div class="nav-section">
                <div class="nav-section-title">Main Navigation</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                <a class="nav-link {{ request()->routeIs('admin.navbar-footer.edit') ? 'active' : '' }}"
                    href="{{ route('admin.navbar-footer.edit') }}">
                    <i class="fas fa-sliders-h"></i>
                    Navigation & Footer
                </a>
                <a class="nav-link {{ request()->routeIs('admin.publications.index') ? 'active' : '' }}"
                    href="{{ route('admin.publications.index') }}">
                    <i class="fas fa-newspaper"></i>
                    Publications
                </a>
                <a class="nav-link {{ request()->routeIs('admin.news.index') ? 'active' : '' }}"
                    href="{{ route('admin.news.index') }}">
                    <i class="fas fa-calendar-alt"></i>
                    News
                </a>
                <a class="nav-link {{ request()->routeIs('admin.events.index') ? 'active' : '' }}"
                    href="{{ route('admin.events.index') }}">
                    <i class="fas fa-calendar-check"></i>
                    Events
                </a>
                <a class="nav-link {{ request()->routeIs('videos.index') ? 'active' : '' }}"
                    href="{{ route('videos.index') }}">
                    <i class="fas fa-video"></i>
                    Videos
                </a>
                <a class="nav-link {{ request()->routeIs('admin.gallery.index') ? 'active' : '' }}"
                    href="{{ route('admin.gallery.index') }}">
                    <i class="fas fa-images"></i>
                    Gallery
                </a>
            </div>

            <div class="nav-divider"></div>

            <div class="nav-section">
                <div class="nav-section-title">Content Management</div>
                <a class="nav-link {{ request()->routeIs('admin.home.edit') ? 'active' : '' }}"
                    href="{{ route('admin.home.edit') }}">
                    <i class="fas fa-home"></i>
                    Home Page
                </a>
                <a class="nav-link {{ request()->routeIs('admin.about.edit') ? 'active' : '' }}"
                    href="{{ route('admin.about.edit') }}">
                    <i class="fas fa-info-circle"></i>
                    About Us
                </a>
                <a class="nav-link {{ request()->routeIs('admin.contact.edit') ? 'active' : '' }}"
                    href="{{ route('admin.contact.edit') }}">
                    <i class="fas fa-address-book"></i>
                    Contact
                </a>
                <a class="nav-link {{ request()->routeIs('admin.hero.index') ? 'active' : '' }}"
                    href="{{ route('admin.hero.index') }}">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Manage Heroes
                </a>
            </div>

            <div class="nav-divider"></div>

            <div class="nav-link">
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf
                    <button type="submit" class="nav-link logout-button w-full text-left">
                        <i class="fas fa-sign-out-alt"></i>
                        Logout
                    </button>
                </form>
            </div>
        </nav>

        <footer class="sidebar-footer">
            <p class="version">v2.0.1 • CitiesLab Admin</p>
        </footer>
    </aside>

    <!-- Main Content -->
    <main class="main-content animate-fade-in" id="mainContent">
        @yield('content')
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            const navLinks = document.querySelectorAll('.nav-link');
            const logoutButton = document.querySelector('.logout-button');

            // Toggle sidebar
            function toggleSidebar() {
                const isActive = sidebar.classList.toggle('active');
                sidebarOverlay.classList.toggle('active', isActive);
                document.body.style.overflow = isActive ? 'hidden' : 'auto';
                sidebarToggle.setAttribute('aria-expanded', isActive);
                
                // Update toggle icon
                const icon = sidebarToggle.querySelector('i');
                if (isActive) {
                    icon.classList.remove('fa-bars');
                    icon.classList.add('fa-times');
                } else {
                    icon.classList.remove('fa-times');
                    icon.classList.add('fa-bars');
                }
            }

            // Close sidebar
            function closeSidebar() {
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                document.body.style.overflow = 'auto';
                sidebarToggle.setAttribute('aria-expanded', 'false');
                
                // Reset toggle icon
                const icon = sidebarToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }

            // Set active navigation link
            function setActiveNavLink() {
                const currentPath = window.location.pathname;
                
                navLinks.forEach(link => {
                    const href = link.getAttribute('href');
                    if (href && currentPath.includes(href) && href !== '/') {
                        navLinks.forEach(l => l.classList.remove('active'));
                        link.classList.add('active');
                    }
                });
            }

            // Initialize
            setActiveNavLink();

            // Add confirmation to logout
            if (logoutButton) {
                logoutButton.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to logout?')) {
                        e.preventDefault();
                    }
                });
            }

            // Event listeners
            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', closeSidebar);

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && sidebar.classList.contains('active')) {
                    closeSidebar();
                }
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 992 && 
                    sidebar.classList.contains('active') &&
                    !sidebar.contains(e.target) && 
                    !sidebarToggle.contains(e.target)) {
                    closeSidebar();
                }
            });

            // Handle window resize
            let resizeTimer;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimer);
                resizeTimer = setTimeout(function() {
                    if (window.innerWidth > 992) {
                        closeSidebar();
                    }
                }, 250);
            });

            // Prevent body scroll when sidebar is open on mobile
            sidebar.addEventListener('touchmove', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                }
            }, { passive: false });

            // Add smooth content transition
            mainContent.style.transition = 'margin-left 0.3s ease, opacity 0.3s ease';
        });
    </script>
</body>

</html>