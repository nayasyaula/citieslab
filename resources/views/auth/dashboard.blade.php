@extends('auth.layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #2C3E50;
            --color-accent: #3498DB;
            --color-dark: #1F2937;
            --color-gray: #6B7280;
            --color-light-gray: #F1F5F9;
            --color-light: #FFFFFF;
            --color-success: #10B981;
            --color-danger: #EF4444;
            --color-border: #E5E7EB;
            --color-hover: #F8FAFC;
        }

        .container {
            max-width: 1400px;
            margin: 1.5rem auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 2rem;
        }

        .page-title {
            font-size: 1.875rem;
            font-weight: 700;
            color: var(--color-primary);
            margin-bottom: 0.5rem;
        }

        .page-subtitle {
            color: var(--color-gray);
            font-size: 1.125rem;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--color-border);
            transition: all 0.2s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-color: var(--color-accent);
            background: var(--color-hover);
        }

        .stat-icon {
            width: 3rem;
            height: 3rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1rem;
            background: var(--color-light-gray);
            color: var(--color-primary);
        }

        .stat-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            line-height: 1;
            margin-bottom: 0.25rem;
        }

        .stat-label {
            font-size: 0.875rem;
            color: var(--color-gray);
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .stat-trend {
            font-size: 0.75rem;
            padding: 0.125rem 0.5rem;
            border-radius: 1rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .trend-up {
            background: #ECFDF5;
            color: var(--color-success);
            border: 1px solid #D1FAE5;
        }

        .trend-down {
            background: #FEF2F2;
            color: var(--color-danger);
            border: 1px solid #FEE2E2;
        }

        /* Content Cards */
        .content-cards {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--color-border);
            transition: all 0.2s ease;
        }

        .card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-color: var(--color-border);
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.25rem;
            padding-bottom: 0.75rem;
            border-bottom: 1px solid var(--color-border);
        }

        .card-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .card-title svg {
            width: 1.25rem;
            height: 1.25rem;
            color: var(--color-primary);
        }

        .card-badge {
            background: var(--color-primary);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.75rem;
            font-weight: 600;
        }

        /* Activity List */
        .activity-list {
            max-height: 300px;
            overflow-y: auto;
            padding-right: 0.5rem;
        }

        .activity-list::-webkit-scrollbar {
            width: 4px;
        }

        .activity-list::-webkit-scrollbar-track {
            background: var(--color-light-gray);
            border-radius: 0.5rem;
        }

        .activity-list::-webkit-scrollbar-thumb {
            background: var(--color-gray);
            border-radius: 0.5rem;
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 1rem 0;
            border-bottom: 1px solid var(--color-border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 2rem;
            height: 2rem;
            border-radius: 0.375rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--color-primary);
            flex-shrink: 0;
            background: var(--color-light-gray);
        }

        .activity-content {
            flex: 1;
        }

        .activity-title {
            font-weight: 500;
            color: var(--color-dark);
            margin-bottom: 0.125rem;
            font-size: 0.875rem;
            line-height: 1.4;
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--color-gray);
        }

        /* Recent Publications */
        .publications-list {
            margin-top: 1rem;
        }

        .publication-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem;
            background: var(--color-light-gray);
            border-radius: 0.5rem;
            margin-bottom: 0.75rem;
            transition: all 0.2s ease;
            border: 1px solid transparent;
        }

        .publication-item:hover {
            background: white;
            border-color: var(--color-border);
            transform: translateY(-1px);
        }

        .publication-image {
            width: 3rem;
            height: 3rem;
            border-radius: 0.375rem;
            background: var(--color-primary);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .publication-content {
            flex: 1;
            min-width: 0;
        }

        .publication-title {
            font-weight: 500;
            color: var(--color-dark);
            font-size: 0.875rem;
            margin-bottom: 0.125rem;
            line-height: 1.4;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .publication-date {
            font-size: 0.75rem;
            color: var(--color-gray);
        }

        /* Success Alert */
        .alert-success {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 1rem;
            background: #ECFDF5;
            border: 1px solid #D1FAE5;
            border-radius: 0.5rem;
            color: #065F46;
            margin-bottom: 1.5rem;
            animation: slideIn 0.3s ease;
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

        /* Quick Stats */
        .grid-cols-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* Links */
        a.text-blue-600 {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
        }

        a.text-blue-600:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
            
            .page-title {
                font-size: 1.5rem;
            }
            
            .page-subtitle {
                font-size: 1rem;
            }
            
            .stat-value {
                font-size: 1.75rem;
            }
            
            .card {
                padding: 1.25rem;
            }
            
            .grid-cols-2 {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        @media (max-width: 480px) {
            .card-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .stat-card,
            .card {
                padding: 1rem;
            }
            
            .publication-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.5rem;
            }
            
            .publication-image {
                width: 2.5rem;
                height: 2.5rem;
                font-size: 0.75rem;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Welcome back, {{ auth()->user()->name ?? 'Admin' }}. Here's what's happening today.</p>
        </div>

        @if (session('success'))
            <div class="alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Publications Stat -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <div class="stat-value">{{ $stats['publicationsCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Publications
                    @php
                        $pubTrend = $stats['publicationsCount'] > 0 ? 'up' : 'neutral';
                    @endphp
                    @if($pubTrend === 'up')
                        <span class="stat-trend trend-up">↑</span>
                    @elseif($pubTrend === 'down')
                        <span class="stat-trend trend-down">↓</span>
                    @endif
                </div>
            </div>

            <!-- Events Stat -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="stat-value">{{ $stats['eventsCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Events
                    @php
                        $eventsTrend = $stats['eventsCount'] > 0 ? 'up' : 'neutral';
                    @endphp
                    @if($eventsTrend === 'up')
                        <span class="stat-trend trend-up">↑</span>
                    @endif
                </div>
            </div>

            <!-- Gallery Stat -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="stat-value">{{ $stats['galleryCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Gallery Items
                </div>
            </div>
        </div>

        <!-- Content Cards -->
        <div class="content-cards">
            <!-- Recent Activity -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Recent Activity
                    </div>
                    <span class="card-badge">Live</span>
                </div>
                <div class="activity-list">
                    @forelse($activityLog as $activity)
                        <div class="activity-item">
                            <div class="activity-icon">
                                @switch($activity['icon'] ?? 'default')
                                    @case('book')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        @break
                                    @case('newspaper')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                        @break
                                    @case('user')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                                        </svg>
                                        @break
                                    @default
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                @endswitch
                            </div>
                            <div class="activity-content">
                                <div class="activity-title">{{ $activity['title'] }}</div>
                                <div class="activity-time">{{ $activity['time'] }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            No recent activity
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Recent Publications -->
            <div class="card">
                <div class="card-header">
                    <div class="card-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        Recent Publications
                    </div>
                    <a href="{{ route('admin.publications.index') }}" class="text-sm font-medium text-blue-600">
                        View All ({{ $stats['publicationsCount'] ?? 0 }})
                    </a>
                </div>
                <div class="publications-list">
                    @forelse($recentPublications as $publication)
                        @php
                            $initials = implode('', array_map(function($word) {
                                return strtoupper(substr($word, 0, 1));
                            }, explode(' ', substr($publication->title, 0, 2))));
                        @endphp
                        
                        <a href="{{ route('admin.publications.edit', $publication) }}" class="publication-item">
                            <div class="publication-image">
                                {{ $initials }}
                            </div>
                            <div class="publication-content">
                                <div class="publication-title">{{ Str::limit($publication->title, 50) }}</div>
                                <div class="publication-date">
                                    Published: {{ $publication->created_at->format('M d, Y') }}
                                    @if($publication->views)
                                        • {{ $publication->views }} views
                                    @endif
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="text-center py-8 text-gray-500">
                            No publications yet
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid-cols-2">
                <!-- News Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            News
                        </div>
                        <span class="text-sm font-medium text-blue-600">
                            {{ $stats['newsCount'] ?? 0 }} total
                        </span>
                    </div>
                    <div class="mt-2">
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['newsCount'] ?? 0 }}</div>
                        <div class="text-sm text-gray-500">News articles</div>
                        <a href="{{ route('admin.news.index') }}" class="inline-block mt-3 text-sm text-blue-600">
                            Manage News →
                        </a>
                    </div>
                </div>

                <!-- Videos Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                            </svg>
                            Videos
                        </div>
                        <span class="text-sm font-medium text-blue-600">
                            {{ $stats['videosCount'] ?? 0 }} total
                        </span>
                    </div>
                    <div class="mt-2">
                        <div class="text-2xl font-bold text-gray-800">{{ $stats['videosCount'] ?? 0 }}</div>
                        <div class="text-sm text-gray-500">Video uploads</div>
                        <a href="{{ route('videos.index') }}" class="inline-block mt-3 text-sm text-blue-600">
                            Manage Videos →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Refresh stats every 60 seconds
            function refreshStats() {
                fetch('{{ route("admin.dashboard.stats") }}')
                    .then(response => response.json())
                    .then(data => {
                        // Update stats
                        updateStat('publications', data.publications.total);
                        updateStat('events', data.events.total);
                        updateStat('news', data.news.total);
                        updateStat('videos', data.videos.total);
                    })
                    .catch(error => console.error('Error refreshing stats:', error));
            }

            function updateStat(statName, value) {
                const statElements = document.querySelectorAll(`[data-stat="${statName}"]`);
                statElements.forEach(statElement => {
                    if (statElement) {
                        const currentValue = parseInt(statElement.textContent) || 0;
                        if (currentValue !== value) {
                            animateValue(statElement, currentValue, value, 500);
                        }
                    }
                });
            }

            function animateValue(element, start, end, duration) {
                let startTimestamp = null;
                const step = (timestamp) => {
                    if (!startTimestamp) startTimestamp = timestamp;
                    const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                    const value = Math.floor(progress * (end - start) + start);
                    element.textContent = value.toLocaleString();
                    if (progress < 1) {
                        window.requestAnimationFrame(step);
                    }
                };
                window.requestAnimationFrame(step);
            }

            // Auto-refresh every 60 seconds
            setInterval(refreshStats, 60000);

            // Add click animations to cards
            const cards = document.querySelectorAll('.card, .stat-card');
            cards.forEach(card => {
                card.style.cursor = 'pointer';
                card.addEventListener('click', function() {
                    const links = this.querySelectorAll('a');
                    if (links.length > 0) {
                        links[0].click();
                    }
                });
            });
        });
    </script>
@endsection