{{-- resources/views/auth/hero/index.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Manage Hero Sections - CITIESLAB')

@section('content')
    <style>
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --accent-color: #2A9D8F;
            --success-color: #22543D;
            --success-bg: #C6F6D5;
            --danger-color: #742A2A;
            --danger-bg: #FED7D7;
            --info-color: #2A4365;
            --info-bg: #BEE3F8;
            --edit-color: #3182CE;
            --edit-hover: #2C6CB0;
            --delete-color: #F56565;
            --delete-hover: #E53E3E;
            --text-dark: #2D3748;
            --text-muted: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
            --light-bg: #F7FAFC;
            --dark-color: #2D3748;
            --medium-color: #4A5568;
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        /* Page Header */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-color);
        }

        .title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        /* Alert */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            border: 1px solid;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-color);
            border-color: rgba(34, 84, 61, 0.2);
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-color);
            border-color: rgba(116, 42, 42, 0.2);
        }

        .alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Cards Grid */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .hero-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            transition: all 0.3s ease;
            text-decoration: none;
            color: inherit;
            display: block;
            position: relative;
            overflow: hidden;
        }

        .hero-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            border-color: var(--primary-color);
        }

        .hero-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--primary-color);
            border-radius: 4px 0 0 4px;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1rem;
        }

        .page-name {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Image Container */
        .image-container {
            position: relative;
            width: 100%;
            height: 180px;
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 1rem;
            border: 1px solid var(--border-color);
            background: var(--light-bg);
        }

        .card-image {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .hero-card:hover .card-image {
            transform: scale(1.05);
        }

        .no-image {
            width: 100%;
            height: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            gap: 0.5rem;
        }

        .no-image svg {
            width: 48px;
            height: 48px;
            color: var(--border-color);
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            padding: 0.75rem;
            color: white;
            font-size: 0.75rem;
            font-weight: 500;
        }

        .card-content {
            padding: 0.5rem 0;
        }

        .card-title {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
            line-height: 1.4;
        }

        .card-subtitle {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.4;
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .edit-btn {
            width: 100%;
            padding: 0.75rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .edit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(29, 84, 108, 0.3);
        }

        .edit-btn svg {
            width: 16px;
            height: 16px;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .cards-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1.5rem auto;
            }

            .header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .title {
                font-size: 1.75rem;
            }

            .cards-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .hero-card {
                padding: 1.25rem;
            }

            .image-container {
                height: 160px;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.75rem;
            }

            .title {
                font-size: 1.5rem;
            }

            .hero-card {
                padding: 1rem;
            }

            .image-container {
                height: 140px;
            }
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            margin-top: 2rem;
        }

        .empty-icon {
            font-size: 3rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .empty-text {
            margin-bottom: 1.5rem;
        }

        /* Debug Panel (Temporary) */
        .debug-panel {
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 20px;
            font-family: monospace;
            font-size: 0.85rem;
        }

        .debug-item {
            margin-bottom: 10px;
            padding: 10px;
            background: white;
            border-radius: 5px;
            border-left: 4px solid var(--primary-color);
        }

        .debug-title {
            font-weight: bold;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .debug-content {
            color: var(--text-muted);
            font-size: 0.8rem;
        }
    </style>

    <div class="container">
        <div class="header">
            <h1 class="title">Hero Sections Management</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        {{-- <!-- Debug Panel (Comment out after fixing) -->
        <div class="debug-panel">
            <h4 style="color: #dc3545; margin-bottom: 15px;">Debug Information ({{ $heroes->count() }} hero sections)</h4>
            @foreach($heroes as $index => $hero)
                <div class="debug-item">
                    <div class="debug-title">{{ $index + 1 }}. {{ strtoupper($hero->page) }}</div>
                    <div class="debug-content">
                        Title: {{ $hero->title }}<br>
                        Image URL: {{ $hero->image_url ?? 'NULL' }}<br>
                        Attributes Image URL: {{ $hero->getAttributes()['image_url'] ?? 'NULL' }}<br>
                        Has Image: {{ $hero->hasImage() ? 'Yes' : 'No' }}<br>
                        Image Path: {{ $hero->getImagePath() ?? 'NULL' }}<br>
                        @if($hero->getAttributes()['image_url'])
                            File Exists: {{ file_exists(public_path('storage/' . $hero->getAttributes()['image_url'])) ? 'Yes' : 'No' }}<br>
                            <a href="{{ asset('storage/' . $hero->getAttributes()['image_url']) }}" target="_blank" style="color: #007bff;">
                                Test Link
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div> --}}

        @if($heroes->count() > 0)
            <div class="cards-grid">
                @foreach($heroes as $hero)
                    <a href="{{ route('admin.hero.edit', $hero->page) }}" class="hero-card">
                        <div class="card-header">
                            <span class="page-name">{{ strtoupper($hero->page) }}</span>
                            <span class="badge">Edit</span>
                        </div>
                        
                        <div class="image-container">
                            @php
                                $imageUrl = $hero->image_url;
                                $imagePath = $hero->getAttributes()['image_url'] ?? null;
                                $hasImage = $imageUrl && $imagePath;
                            @endphp
                            
                            @if($hasImage)
                                <img src="{{ $imageUrl }}" 
                                     alt="{{ $hero->title }}" 
                                     class="card-image"
                                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                
                                <div class="no-image" style="display: none;">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                    <span>Failed to load image</span>
                                </div>
                                
                                <div class="image-overlay">
                                    Current Image
                                </div>
                            @else
                                <div class="no-image">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <span>No Image Set</span>
                                </div>
                            @endif
                        </div>
                        
                        <div class="card-content">
                            <h3 class="card-title">{{ $hero->title }}</h3>
                            <p class="card-subtitle">{{ $hero->subtitle }}</p>
                        </div>
                        
                        <button class="edit-btn" type="button">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit Hero Section
                        </button>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">
                <div class="empty-icon">🏞️</div>
                <h3 class="empty-title">No Hero Sections Found</h3>
                <p class="empty-text">Hero sections will be automatically created when you visit the edit page for each section.</p>
                <div style="margin-top: 1.5rem;">
                    <a href="{{ route('admin.dashboard') }}" 
                       style="display: inline-flex; align-items: center; gap: 0.5rem; padding: 0.75rem 1.5rem; background: var(--primary-color); color: white; text-decoration: none; border-radius: 8px; font-weight: 600;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to Dashboard
                    </a>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Add loading state to cards
            const heroCards = document.querySelectorAll('.hero-card');
            
            heroCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    // Prevent default if clicking on button
                    if (e.target.tagName === 'BUTTON' || e.target.closest('button')) {
                        return;
                    }
                    
                    const button = this.querySelector('.edit-btn');
                    const originalHTML = button.innerHTML;
                    
                    button.innerHTML = `
                        <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Loading...
                    `;
                    button.disabled = true;
                    
                    // Navigate to edit page
                    window.location.href = this.getAttribute('href');
                });
            });

            // Add spinning animation style
            const style = document.createElement('style');
            style.textContent = `
                @keyframes spin {
                    from { transform: rotate(0deg); }
                    to { transform: rotate(360deg); }
                }
                .animate-spin {
                    animation: spin 1s linear infinite;
                }
            `;
            document.head.appendChild(style);

            // Log debug info
            console.log('Hero Management Loaded');
        });
    </script>
@endsection