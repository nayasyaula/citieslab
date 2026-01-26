<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard')</title>
    
    <!-- Favicon -->
    @if ($favicon = \App\Models\SiteSetting::getValue('setting/favicon'))
        <link rel="icon" type="image/x-icon" href="{{ asset($favicon) }}">
    @else
        <link rel="icon" type="image/x-icon" href="{{ asset('images/fav.png') }}">
    @endif

    <!-- Apple Touch Icon -->
    @if ($appleIcon = \App\Models\SiteSetting::getValue('setting/apple_touch_icon'))
        <link rel="apple-touch-icon" href="{{ asset($appleIcon) }}">
    @else
        <link rel="apple-touch-icon" href="{{ asset('images/apple-touch-icon.png') }}">
    @endif

    <!-- External CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/theme/dracula.min.css">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/persist@3.x.x/dist/cdn.min.js"></script>

    <style>
        /* ===== CSS VARIABLES ===== */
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
            --transition-default: 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --sidebar-width: 280px;
            --sidebar-width-md: 260px;
            --header-height: 64px;
            --shadow-default: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-sidebar: 4px 0 25px rgba(0, 0, 0, 0.15);
        }

        /* ===== BASE STYLES ===== */
        *,
        *::before,
        *::after {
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
            line-height: 1.5;
            color: var(--color-dark);
        }

        /* ===== SIDEBAR STYLES ===== */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, var(--color-sidebar) 0%, #152A4A 100%);
            color: white;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            transition: transform var(--transition-default);
            box-shadow: var(--shadow-sidebar);
            z-index: 1000;
            overflow-y: auto;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
            display: flex;
            flex-direction: column;
        }

        /* Sidebar Scrollbar */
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

        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(255, 255, 255, 0.3);
        }

        /* Sidebar Header */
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
            transition: opacity 0.3s ease;
        }

        .logo-wrapper img:hover {
            opacity: 0.9;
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

        /* Navigation */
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
            transition: all var(--transition-default);
            border-left: 4px solid transparent;
            font-weight: 500;
            position: relative;
            margin: 0.125rem 0;
            outline: none;
        }

        .nav-link:hover,
        .nav-link:focus {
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

        .nav-link i,
        .nav-link svg {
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

        /* Sidebar Footer */
        .sidebar-footer {
            padding: 1.25rem 1.5rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            text-align: center;
        }

        .version {
            font-size: 0.7rem;
            color: rgba(255, 255, 255, 0.4);
        }

        /* Logout & Form Styles */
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
            display: flex;
            align-items: center;
        }

        /* ===== MAIN CONTENT ===== */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 2rem;
            transition: margin-left var(--transition-default), padding var(--transition-default);
            min-height: 100vh;
            background: var(--color-bg);
        }

        /* ===== MOBILE CONTROLS ===== */
        .sidebar-toggle {
            display: none;
            position: fixed;
            top: 1rem;
            right: 1rem !important; 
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
            transition: all var(--transition-default);
            align-items: center;
            justify-content: center;
        }

        .sidebar-toggle:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.4);
        }

        .sidebar-toggle:active {
            transform: translateY(0);
        }

        /* Mobile Overlay */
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
            transition: opacity var(--transition-default);
        }

        .sidebar-overlay.active {
            display: block;
            opacity: 1;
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

        @keyframes slideInLeft {
            from {
                transform: translateX(-20px);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }

        .animate-slide-in {
            animation: slideInLeft 0.3s ease-out;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1200px) {
            .sidebar {
                width: var(--sidebar-width-md);
            }
            
            .main-content {
                margin-left: var(--sidebar-width-md);
                padding: 1.75rem;
            }
        }

        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-width);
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

            .nav-link:hover {
                padding-left: 1.5rem;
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
                right: 0.75rem; /* GANTI DARI left KE right */
        left: auto; /* RESET left ke auto */
            }

            .admin-title {
                font-size: 1.125rem;
            }

            .admin-subtitle {
                font-size: 0.75rem;
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .text-left { text-align: left; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .w-full { width: 100%; }
        .h-full { height: 100%; }
        .inline { display: inline; }
        .block { display: block; }
        .flex { display: flex; }
        .hidden { display: none; }
        .cursor-pointer { cursor: pointer; }
        .transition-all { transition: all var(--transition-default); }
        .opacity-0 { opacity: 0; }
        .opacity-100 { opacity: 1; }

        /* ===== PERMISSION BASED STYLES ===== */
        .permission-hidden {
            display: none !important;
        }

        /* Focus styles for accessibility */
        :focus-visible {
            outline: 2px solid var(--color-accent);
            outline-offset: 2px;
        }

        /* Selection color */
        ::selection {
            background-color: rgba(29, 84, 108, 0.3);
            color: white;
        }

        /* Smooth scrolling */
        html {
            scroll-behavior: smooth;
        }

        /* Print styles */
        @media print {
            .sidebar,
            .sidebar-toggle,
            .sidebar-overlay {
                display: none !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                padding: 0 !important;
            }
        }
    </style>
</head>

<body>
    <!-- Mobile Toggle Button -->
    <button class="sidebar-toggle" id="sidebarToggle" aria-label="Toggle sidebar" aria-expanded="false">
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

        <nav class="nav" aria-label="Main navigation">
            <!-- Dashboard Section - TAMPILKAN UNTUK SEMUA ROLE -->
            <div class="nav-section">
                <div class="nav-section-title">Dashboard</div>
                <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                    href="{{ route('admin.dashboard') }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
            </div>

            <!-- User Management Section - HANYA SUPER ADMIN & ADMIN -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'admin']))
                <div class="nav-section">
                    <div class="nav-section-title">User Management</div>
                    
                    <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}"
                        href="{{ route('users.index') }}">
                        <i class="fas fa-users"></i>
                        Users
                    </a>
                </div>
            @endif

            <!-- Content Management Section - UNTUK SUPER ADMIN, ADMIN, AUTHOR -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'author']))
                <div class="nav-section">
                    <div class="nav-section-title">Content Management</div>
                    
                    <!-- Publications -->
                    <a class="nav-link {{ request()->routeIs('admin.publications.*') ? 'active' : '' }}"
                        href="{{ route('admin.publications.index') }}">
                        <i class="fas fa-newspaper"></i>
                        Publications
                    </a>
                    
                    <!-- News -->
                    <a class="nav-link {{ request()->routeIs('admin.news.*') ? 'active' : '' }}"
                        href="{{ route('admin.news.index') }}">
                        <i class="fas fa-calendar-alt"></i>
                        News
                    </a>
                    
                    <!-- Events -->
                    <a class="nav-link {{ request()->routeIs('admin.events.*') ? 'active' : '' }}"
                        href="{{ route('admin.events.index') }}">
                        <i class="fas fa-calendar-check"></i>
                        Events
                    </a>
                    
                    <!-- Videos -->
                    <a class="nav-link {{ request()->routeIs('videos.*') ? 'active' : '' }}"
                        href="{{ route('videos.index') }}">
                        <i class="fas fa-video"></i>
                        Videos
                    </a>
                    
                    <!-- Gallery -->
                    <a class="nav-link {{ request()->routeIs('admin.gallery.*') ? 'active' : '' }}"
                        href="{{ route('admin.gallery.index') }}">
                        <i class="fas fa-images"></i>
                        Gallery
                    </a>
                    
                    <!-- Categories -->
                    <a class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}"
                        href="{{ route('categories.index') }}">
                        <i class="fas fa-tags"></i>
                        Categories
                    </a>
                </div>
            @endif

            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'author', 'editor']))
                <div class="nav-divider"></div>
            @endif

            <!-- Page Management Section - UNTUK SUPER ADMIN, ADMIN, EDITOR -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'editor']))
                <div class="nav-section">
                    <div class="nav-section-title">Page Management</div>
                    
                    <!-- Navigation & Footer -->
                    <a class="nav-link {{ request()->routeIs('admin.navbar-footer.edit') ? 'active' : '' }}"
                        href="{{ route('admin.navbar-footer.edit') }}">
                        <i class="fas fa-sliders-h"></i>
                        Navigation & Footer
                    </a>
                    
                    <!-- Home Page -->
                    <a class="nav-link {{ request()->routeIs('admin.home.edit') ? 'active' : '' }}"
                        href="{{ route('admin.home.edit') }}">
                        <i class="fas fa-home"></i>
                        Home Page
                    </a>
                    
                    <!-- About Us -->
                    <a class="nav-link {{ request()->routeIs('admin.about.edit') ? 'active' : '' }}"
                        href="{{ route('admin.about.edit') }}">
                        <i class="fas fa-info-circle"></i>
                        About Us
                    </a>
                    
                    <!-- Contact -->
                    <a class="nav-link {{ request()->routeIs('admin.contact.edit') ? 'active' : '' }}"
                        href="{{ route('admin.contact.edit') }}">
                        <i class="fas fa-address-book"></i>
                        Contact
                    </a>
                    
                    <!-- Hero Sections -->
                    <a class="nav-link {{ request()->routeIs('admin.hero.*') ? 'active' : '' }}"
                        href="{{ route('admin.hero.index') }}">
                        <i class="fas fa-image"></i>
                        Hero Sections
                    </a>
                </div>
            @endif

            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'editor']))
                <div class="nav-divider"></div>
            @endif

            <!-- System Section - UNTUK SUPER ADMIN, ADMIN, EDITOR -->
            @if(auth()->user()->hasAnyRole(['super_admin', 'admin', 'editor']))
                <div class="nav-section">
                    <div class="nav-section-title">System</div>
                    
                    <!-- Settings -->
                    <a class="nav-link {{ request()->routeIs('settings.*') ? 'active' : '' }}"
                        href="{{ route('settings.index') }}">
                        <i class="fas fa-cog"></i>
                        Settings
                    </a>

                    <!-- Impersonation Stop Button -->
                    @if (session()->has('impersonator_id'))
                        <form action="{{ route('admin.users.stop-impersonating') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="nav-link logout-button w-full text-left"
                                style="color: #ffb347;">
                                <i class="fas fa-user-secret"></i>
                                Stop Impersonating
                            </button>
                        </form>
                    @endif

                    <!-- Regular Logout -->
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-link logout-button w-full text-left">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @else
                <!-- Jika user bukan super_admin, admin, atau editor, hanya tampilkan logout -->
                <div class="nav-section">
                    <div class="nav-section-title">Account</div>
                    <form action="{{ route('logout') }}" method="POST" class="logout-form">
                        @csrf
                        <button type="submit" class="nav-link logout-button w-full text-left">
                            <i class="fas fa-sign-out-alt"></i>
                            Logout
                        </button>
                    </form>
                </div>
            @endif
        </nav>

        <footer class="sidebar-footer">
            <p class="version">v2.0.1 • CitiesLab Admin</p>
        </footer>
    </aside>

    <!-- Main Content -->
    <main class="main-content animate-fade-in" id="mainContent">
        @yield('content')
    </main>

    <!-- External JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/codemirror.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/xml/xml.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/javascript/javascript.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.2/addon/edit/matchbrackets.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const mainContent = document.getElementById('mainContent');
            const navLinks = document.querySelectorAll('.nav-link');
            const logoutButtons = document.querySelectorAll('.logout-button');
            const impersonateButton = document.querySelector('.logout-button[style*="color: #ffb347"]');

            // Initialize sidebar state
            let isSidebarOpen = false;

            // Toggle sidebar
            function toggleSidebar() {
                isSidebarOpen = !isSidebarOpen;
                sidebar.classList.toggle('active', isSidebarOpen);
                sidebarOverlay.classList.toggle('active', isSidebarOpen);
                sidebarToggle.setAttribute('aria-expanded', isSidebarOpen);
                document.body.style.overflow = isSidebarOpen ? 'hidden' : 'auto';
                
                // Update toggle icon
                const icon = sidebarToggle.querySelector('i');
                icon.classList.toggle('fa-bars', !isSidebarOpen);
                icon.classList.toggle('fa-times', isSidebarOpen);
            }

            // Close sidebar
            function closeSidebar() {
                isSidebarOpen = false;
                sidebar.classList.remove('active');
                sidebarOverlay.classList.remove('active');
                sidebarToggle.setAttribute('aria-expanded', 'false');
                document.body.style.overflow = 'auto';
                
                // Reset toggle icon
                const icon = sidebarToggle.querySelector('i');
                icon.classList.remove('fa-times');
                icon.classList.add('fa-bars');
            }

            // Set active navigation link
            function setActiveNavLink() {
                const currentPath = window.location.pathname;
                let activeLink = null;
                let maxMatchLength = 0;

                navLinks.forEach(link => {
                    const href = link.getAttribute('href');
                    
                    // Remove active class first
                    link.classList.remove('active');
                    
                    // Check for exact match
                    if (href === currentPath) {
                        activeLink = link;
                        maxMatchLength = href.length;
                    }
                    
                    // Check for partial match (for nested routes)
                    if (href && href !== '/' && currentPath.startsWith(href)) {
                        if (href.length > maxMatchLength) {
                            activeLink = link;
                            maxMatchLength = href.length;
                        }
                    }
                });

                // Apply active class to best match
                if (activeLink) {
                    activeLink.classList.add('active');
                    
                    // Scroll to active link if sidebar is scrollable
                    if (sidebar.scrollHeight > sidebar.clientHeight) {
                        const sidebarRect = sidebar.getBoundingClientRect();
                        const linkRect = activeLink.getBoundingClientRect();
                        
                        if (linkRect.top < sidebarRect.top || linkRect.bottom > sidebarRect.bottom) {
                            activeLink.scrollIntoView({ behavior: 'smooth', block: 'center' });
                        }
                    }
                }
            }

            // Add confirmation to logout buttons
            logoutButtons.forEach(button => {
                if (button !== impersonateButton) {
                    button.addEventListener('click', function(e) {
                        if (!confirm('Are you sure you want to logout?')) {
                            e.preventDefault();
                        }
                    });
                }
            });

            // Event listeners
            sidebarToggle.addEventListener('click', toggleSidebar);
            sidebarOverlay.addEventListener('click', closeSidebar);

            // Close sidebar on escape key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && isSidebarOpen) {
                    closeSidebar();
                }
            });

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 992 && 
                    isSidebarOpen && 
                    !sidebar.contains(e.target) && 
                    !sidebarToggle.contains(e.target)) {
                    closeSidebar();
                }
            });

            // Handle window resize
            let resizeTimeout;
            window.addEventListener('resize', function() {
                clearTimeout(resizeTimeout);
                resizeTimeout = setTimeout(function() {
                    if (window.innerWidth > 992) {
                        closeSidebar();
                    }
                }, 250);
            });

            // Initialize
            setActiveNavLink();

            // Add current user highlight in user management
            if (window.location.pathname.includes('/admin/users')) {
                const currentUserId = "{{ Auth::id() }}";
                const userRows = document.querySelectorAll('tr[data-user-id]');
                
                userRows.forEach(row => {
                    if (row.getAttribute('data-user-id') === currentUserId) {
                        row.style.backgroundColor = 'rgba(29, 84, 108, 0.1)';
                        row.classList.add('current-user');
                    }
                });
            }

            // Set active parent section
            function highlightActiveSection() {
                const activeLink = document.querySelector('.nav-link.active');
                if (activeLink) {
                    const parentSection = activeLink.closest('.nav-section');
                    if (parentSection) {
                        const sectionTitle = parentSection.querySelector('.nav-section-title');
                        if (sectionTitle) {
                            sectionTitle.style.color = 'rgba(255, 255, 255, 0.8)';
                            sectionTitle.style.fontWeight = '700';
                        }
                    }
                }
            }

            highlightActiveSection();

            // Prevent body scroll when sidebar is open on mobile
            sidebar.addEventListener('touchmove', function(e) {
                if (window.innerWidth <= 992) {
                    e.preventDefault();
                }
            }, { passive: false });

            // Smooth content transition
            mainContent.style.transition = 'margin-left var(--transition-default), opacity var(--transition-default)';

            // Hide empty sections
            hideEmptySections();
        });

        // Function to hide empty sections
        function hideEmptySections() {
            const sections = document.querySelectorAll('.nav-section');
            sections.forEach(section => {
                const links = section.querySelectorAll('.nav-link:not(.logout-button)');
                if (links.length === 0) {
                    section.style.display = 'none';
                }
            });
        }
    </script>
</body>
</html>