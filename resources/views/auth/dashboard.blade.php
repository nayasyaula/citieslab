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
            --color-warning: #F59E0B;
            --color-border: #E5E7EB;
            --color-hover: #F8FAFC;
            --color-chart-1: #3498DB;
            --color-chart-2: #2ECC71;
            --color-chart-3: #E74C3C;
            --color-chart-4: #F39C12;
            --color-chart-5: #9B59B6;
            --color-chart-6: #1ABC9C;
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
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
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

        .trend-neutral {
            background: var(--color-light-gray);
            color: var(--color-gray);
            border: 1px solid var(--color-border);
        }

        /* Charts Section */
        .charts-section {
            margin-bottom: 2rem;
        }

        .charts-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .chart-card {
            background: white;
            border-radius: 0.75rem;
            padding: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--color-border);
            transition: all 0.2s ease;
        }

        .chart-card:hover {
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border-color: var(--color-border);
        }

        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--color-border);
        }

        .chart-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .chart-title svg {
            width: 1.25rem;
            height: 1.25rem;
            color: var(--color-primary);
        }

        .chart-container {
            position: relative;
            height: 280px;
            width: 100%;
        }

        /* Content Cards */
        .content-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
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
            max-height: 350px;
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
            padding: 0.875rem 0;
            border-bottom: 1px solid var(--color-border);
        }

        .activity-item:last-child {
            border-bottom: none;
        }

        .activity-icon {
            width: 2.5rem;
            height: 2.5rem;
            border-radius: 0.5rem;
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

        .activity-desc {
            font-size: 0.75rem;
            color: var(--color-gray);
            margin-bottom: 0.25rem;
        }

        .activity-time {
            font-size: 0.75rem;
            color: var(--color-gray);
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Recent Publications */
        .publications-list {
            margin-top: 1rem;
        }

        .publication-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.875rem;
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

        .publication-meta {
            font-size: 0.75rem;
            color: var(--color-gray);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .publication-meta span {
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        /* Chart Controls */
        .chart-controls {
            display: flex;
            gap: 0.5rem;
            align-items: center;
        }

        .time-filter {
            display: flex;
            background: var(--color-light-gray);
            padding: 0.25rem;
            border-radius: 0.5rem;
        }

        .time-filter-btn {
            padding: 0.375rem 0.875rem;
            font-size: 0.875rem;
            border: none;
            background: none;
            border-radius: 0.375rem;
            cursor: pointer;
            color: var(--color-gray);
            transition: all 0.2s ease;
            font-weight: 500;
        }

        .time-filter-btn:hover {
            background: var(--color-hover);
        }

        .time-filter-btn.active {
            background: var(--color-primary);
            color: white;
        }

        /* Chart Info */
        .chart-info {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--color-border);
        }

        .chart-total {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
        }

        .chart-total-label {
            font-size: 0.875rem;
            color: var(--color-gray);
        }

        /* Legend */
        .chart-legend {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-top: 1rem;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.875rem;
            color: var(--color-dark);
        }

        .legend-color {
            width: 12px;
            height: 12px;
            border-radius: 2px;
        }

        .legend-value {
            font-weight: 600;
            margin-left: 0.25rem;
        }

        /* Data Points */
        .data-points {
            display: flex;
            justify-content: space-between;
            margin-top: 1rem;
            padding: 1rem;
            background: var(--color-light-gray);
            border-radius: 0.5rem;
        }

        .data-point {
            text-align: center;
        }

        .data-value {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
        }

        .data-label {
            font-size: 0.75rem;
            color: var(--color-gray);
            text-transform: uppercase;
            letter-spacing: 0.5px;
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

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--color-gray);
        }

        .empty-state svg {
            width: 3rem;
            height: 3rem;
            margin-bottom: 1rem;
            color: var(--color-light-gray);
        }

        /* Links */
        a.text-link {
            color: var(--color-primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        a.text-link:hover {
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 1200px) {
            .charts-grid {
                grid-template-columns: 1fr;
            }
            
            .content-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }
            
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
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
            
            .chart-container {
                height: 240px;
            }
            
            .chart-card,
            .card {
                padding: 1.25rem;
            }
            
            .data-points {
                flex-wrap: wrap;
                gap: 1rem;
            }
            
            .data-point {
                flex: 1;
                min-width: calc(50% - 0.5rem);
            }
        }

        @media (max-width: 640px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .chart-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }
            
            .chart-controls {
                width: 100%;
                justify-content: space-between;
            }
            
            .activity-item {
                padding: 0.75rem 0;
            }
            
            .publication-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 0.75rem;
            }
            
            .publication-image {
                width: 100%;
                height: 100px;
                border-radius: 0.5rem;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Dashboard Analytics</h1>
            <p class="page-subtitle">Welcome back, {{ auth()->user()->name ?? 'Admin' }}. Here's your content overview and analytics.</p>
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
            <!-- Total Publications -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <div class="stat-value" data-stat="publications">{{ $stats['publicationsCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Total Publications
                    @php
                        $pubChange = $stats['publicationsWeeklyChange'] ?? 0;
                    @endphp
                    @if($pubChange > 0)
                        <span class="stat-trend trend-up">↑ {{ abs($pubChange) }}%</span>
                    @elseif($pubChange < 0)
                        <span class="stat-trend trend-down">↓ {{ abs($pubChange) }}%</span>
                    @else
                        <span class="stat-trend trend-neutral">→ 0%</span>
                    @endif
                </div>
            </div>

            <!-- Total News -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                    </svg>
                </div>
                <div class="stat-value" data-stat="news">{{ $stats['newsCount'] ?? 0 }}</div>
                <div class="stat-label">
                    News Articles
                    @php
                        $newsChange = $stats['newsWeeklyChange'] ?? 0;
                    @endphp
                    @if($newsChange > 0)
                        <span class="stat-trend trend-up">↑ {{ abs($newsChange) }}%</span>
                    @elseif($newsChange < 0)
                        <span class="stat-trend trend-down">↓ {{ abs($newsChange) }}%</span>
                    @else
                        <span class="stat-trend trend-neutral">→ 0%</span>
                    @endif
                </div>
            </div>

            <!-- Total Events -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="stat-value" data-stat="events">{{ $stats['eventsCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Upcoming Events
                    @php
                        $eventsChange = $stats['eventsWeeklyChange'] ?? 0;
                    @endphp
                    @if($eventsChange > 0)
                        <span class="stat-trend trend-up">↑ {{ abs($eventsChange) }}%</span>
                    @elseif($eventsChange < 0)
                        <span class="stat-trend trend-down">↓ {{ abs($eventsChange) }}%</span>
                    @else
                        <span class="stat-trend trend-neutral">→ 0%</span>
                    @endif
                </div>
            </div>

            <!-- Total Videos -->
            <div class="stat-card">
                <div class="stat-icon">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z" />
                    </svg>
                </div>
                <div class="stat-value" data-stat="videos">{{ $stats['videosCount'] ?? 0 }}</div>
                <div class="stat-label">
                    Video Uploads
                    @php
                        $videosChange = $stats['videosWeeklyChange'] ?? 0;
                    @endphp
                    @if($videosChange > 0)
                        <span class="stat-trend trend-up">↑ {{ abs($videosChange) }}%</span>
                    @elseif($videosChange < 0)
                        <span class="stat-trend trend-down">↓ {{ abs($videosChange) }}%</span>
                    @else
                        <span class="stat-trend trend-neutral">→ 0%</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="charts-section">
            <div class="charts-grid">
                <!-- Content Growth Chart -->
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                            Content Growth Trend
                        </div>
                        <div class="chart-controls">
                            <div class="time-filter">
                                <button class="time-filter-btn active" data-period="week">7D</button>
                                <button class="time-filter-btn" data-period="month">30D</button>
                                <button class="time-filter-btn" data-period="quarter">90D</button>
                                <button class="time-filter-btn" data-period="year">1Y</button>
                            </div>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="contentGrowthChart"></canvas>
                    </div>
                    <div class="chart-info">
                        <div>
                            <div class="chart-total">{{ array_sum($stats['contentGrowth'] ?? [0,0,0,0]) }}</div>
                            <div class="chart-total-label">Total New Content</div>
                        </div>
                        <div class="chart-legend">
                            <div class="legend-item">
                                <span class="legend-color" style="background-color: var(--color-chart-1);"></span>
                                Publications
                                <span class="legend-value">{{ $stats['contentGrowth'][0] ?? 0 }}</span>
                            </div>
                            <div class="legend-item">
                                <span class="legend-color" style="background-color: var(--color-chart-2);"></span>
                                News
                                <span class="legend-value">{{ $stats['contentGrowth'][1] ?? 0 }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Content Distribution Chart -->
                <div class="chart-card">
                    <div class="chart-header">
                        <div class="chart-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z" />
                            </svg>
                            Content Distribution
                        </div>
                        <div class="chart-controls">
                            <span class="text-sm text-gray-500">By Category</span>
                        </div>
                    </div>
                    <div class="chart-container">
                        <canvas id="contentDistributionChart"></canvas>
                    </div>
                    <div class="data-points">
                        <div class="data-point">
                            <div class="data-value">{{ $stats['publicationsCount'] ?? 0 }}</div>
                            <div class="data-label">Publications</div>
                        </div>
                        <div class="data-point">
                            <div class="data-value">{{ $stats['newsCount'] ?? 0 }}</div>
                            <div class="data-label">News</div>
                        </div>
                        <div class="data-point">
                            <div class="data-value">{{ $stats['eventsCount'] ?? 0 }}</div>
                            <div class="data-label">Events</div>
                        </div>
                        <div class="data-point">
                            <div class="data-value">{{ $stats['videosCount'] ?? 0 }}</div>
                            <div class="data-label">Videos</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Content Section -->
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
                                @switch($activity['type'] ?? 'default')
                                    @case('publication')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                        </svg>
                                        @break
                                    @case('news')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                                        </svg>
                                        @break
                                    @case('event')
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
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
                                @if(!empty($activity['description']))
                                    <div class="activity-desc">{{ $activity['description'] }}</div>
                                @endif
                                <div class="activity-time">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $activity['time'] }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p>No recent activity</p>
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
                    <a href="{{ route('admin.publications.index') }}" class="text-link">
                        View All
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="publications-list">
                    @forelse($recentPublications as $publication)
                        <a href="{{ route('admin.publications.edit', $publication) }}" class="publication-item">
                            <div class="publication-image">
                                {{ strtoupper(substr($publication->title, 0, 2)) }}
                            </div>
                            <div class="publication-content">
                                <div class="publication-title">{{ Str::limit($publication->title, 60) }}</div>
                                <div class="publication-meta">
                                    <span>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        {{ $publication->created_at->format('M d, Y') }}
                                    </span>
                                    @if($publication->views)
                                        <span>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            {{ $publication->views }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </a>
                    @empty
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            <p>No publications yet</p>
                            <a href="{{ route('admin.publications.create') }}" class="text-link mt-2">
                                Create your first publication
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

<!-- Chart.js Library -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    console.log('Dashboard loaded');
    
    // Data dari backend (gunakan data sebenarnya dari controller)
    const dashboardData = {!! json_encode([
        'chartData' => [
            'week' => [
                'labels' => $stats['weeklyData']['labels'] ?? ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
                'publications' => $stats['weeklyData']['publications'] ?? [12, 19, 8, 15, 22, 18, 25],
                'news' => $stats['weeklyData']['news'] ?? [8, 12, 6, 10, 15, 12, 18]
            ],
            'month' => [
                'labels' => $stats['monthlyData']['labels'] ?? ['Week 1', 'Week 2', 'Week 3', 'Week 4'],
                'publications' => $stats['monthlyData']['publications'] ?? [85, 92, 78, 105],
                'news' => $stats['monthlyData']['news'] ?? [45, 52, 38, 65]
            ],
            'quarter' => [
                'labels' => $stats['quarterlyData']['labels'] ?? ['Jan-Mar', 'Apr-Jun', 'Jul-Sep', 'Oct-Dec'],
                'publications' => $stats['quarterlyData']['publications'] ?? [320, 385, 410, 380],
                'news' => $stats['quarterlyData']['news'] ?? [180, 220, 240, 210]
            ],
            'year' => [
                'labels' => $stats['yearlyData']['labels'] ?? ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                'publications' => $stats['yearlyData']['publications'] ?? [45, 52, 60, 55, 65, 70, 68, 72, 80, 75, 85, 90],
                'news' => $stats['yearlyData']['news'] ?? [25, 30, 35, 32, 38, 40, 42, 45, 48, 50, 55, 60]
            ]
        ]
    ]) !!};

    console.log('Chart data:', dashboardData);

    // Initialize Charts
    let growthChart = null;
    let distributionChart = null;

    // Content Growth Chart (Line Chart)
    function initGrowthChart(period = 'week') {
        const ctx = document.getElementById('contentGrowthChart');
        
        if (!ctx) {
            console.error('contentGrowthChart element not found!');
            return;
        }
        
        // Destroy existing chart
        if (growthChart) {
            growthChart.destroy();
        }
        
        const data = dashboardData.chartData[period];
        console.log(`Loading ${period} data:`, data);
        
        // Calculate total
        const publicationsTotal = data.publications.reduce((a, b) => a + b, 0);
        const newsTotal = data.news.reduce((a, b) => a + b, 0);
        const totalNew = publicationsTotal + newsTotal;
        
        // Update total display
        const totalElement = document.querySelector('.chart-total');
        if (totalElement) {
            totalElement.textContent = totalNew;
        }
        
        // Update legend values
        const publicationLegend = document.querySelector('.legend-item:nth-child(1) .legend-value');
        const newsLegend = document.querySelector('.legend-item:nth-child(2) .legend-value');
        
        if (publicationLegend) publicationLegend.textContent = publicationsTotal;
        if (newsLegend) newsLegend.textContent = newsTotal;
        
        try {
            growthChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: data.labels,
                    datasets: [
                        {
                            label: 'Publications',
                            data: data.publications,
                            borderColor: '#3498DB',
                            backgroundColor: 'rgba(52, 152, 219, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: '#3498DB',
                            pointBorderColor: 'white',
                            pointBorderWidth: 2,
                            pointHoverRadius: 6
                        },
                        {
                            label: 'News',
                            data: data.news,
                            borderColor: '#2ECC71',
                            backgroundColor: 'rgba(46, 204, 113, 0.1)',
                            borderWidth: 3,
                            fill: true,
                            tension: 0.3,
                            pointRadius: 4,
                            pointBackgroundColor: '#2ECC71',
                            pointBorderColor: 'white',
                            pointBorderWidth: 2,
                            pointHoverRadius: 6
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1F2937',
                            bodyColor: '#1F2937',
                            borderColor: '#E5E7EB',
                            borderWidth: 1,
                            padding: 12,
                            boxPadding: 6,
                            usePointStyle: true,
                            callbacks: {
                                label: function(context) {
                                    return `${context.dataset.label}: ${context.parsed.y}`;
                                }
                            }
                        }
                    },
                    interaction: {
                        intersect: false,
                        mode: 'nearest'
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#6B7280',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            grid: {
                                color: '#F1F5F9',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#6B7280',
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    return value;
                                }
                            }
                        }
                    }
                }
            });
            
            console.log(`Growth chart initialized for period: ${period}`);
        } catch (error) {
            console.error('Error initializing growth chart:', error);
        }
    }

    // Content Distribution Chart (Doughnut Chart)
    function initDistributionChart() {
        const ctx = document.getElementById('contentDistributionChart');
        
        if (!ctx) {
            console.error('contentDistributionChart element not found!');
            return;
        }
        
        // Get counts from data attributes
        const publicationsCount = {{ $stats['publicationsCount'] ?? 0 }};
        const newsCount = {{ $stats['newsCount'] ?? 0 }};
        const eventsCount = {{ $stats['eventsCount'] ?? 0 }};
        const videosCount = {{ $stats['videosCount'] ?? 0 }};
        
        console.log('Distribution counts:', { publicationsCount, newsCount, eventsCount, videosCount });
        
        const total = publicationsCount + newsCount + eventsCount + videosCount;
        const percentages = [
            total > 0 ? Math.round((publicationsCount / total) * 100) : 0,
            total > 0 ? Math.round((newsCount / total) * 100) : 0,
            total > 0 ? Math.round((eventsCount / total) * 100) : 0,
            total > 0 ? Math.round((videosCount / total) * 100) : 0
        ];
        
        try {
            distributionChart = new Chart(ctx, {
                type: 'doughnut',
                data: {
                    labels: ['Publications', 'News', 'Events', 'Videos'],
                    datasets: [{
                        data: [publicationsCount, newsCount, eventsCount, videosCount],
                        backgroundColor: [
                            '#3498DB',
                            '#2ECC71',
                            '#E74C3C',
                            '#F39C12'
                        ],
                        borderColor: 'white',
                        borderWidth: 2,
                        hoverOffset: 20,
                        hoverBorderWidth: 3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '75%',
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            backgroundColor: 'rgba(255, 255, 255, 0.95)',
                            titleColor: '#1F2937',
                            bodyColor: '#1F2937',
                            borderColor: '#E5E7EB',
                            borderWidth: 1,
                            padding: 12,
                            callbacks: {
                                label: function(context) {
                                    const label = context.label || '';
                                    const value = context.raw || 0;
                                    const percentage = percentages[context.dataIndex];
                                    return `${label}: ${value} (${percentage}%)`;
                                }
                            }
                        }
                    },
                    animation: {
                        animateScale: true,
                        animateRotate: true
                    }
                }
            });
            
            console.log('Distribution chart initialized');
        } catch (error) {
            console.error('Error initializing distribution chart:', error);
        }
    }

    // Initialize charts
    try {
        initGrowthChart('week');
        initDistributionChart();
    } catch (error) {
        console.error('Error initializing charts:', error);
    }

    // Time filter buttons
    document.querySelectorAll('.time-filter-btn').forEach(button => {
        button.addEventListener('click', function() {
            // Remove active class from all buttons
            document.querySelectorAll('.time-filter-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Add active class to clicked button
            this.classList.add('active');
            
            // Update chart with selected period
            const period = this.dataset.period;
            initGrowthChart(period);
        });
    });

    // Check if charts are working
    console.log('Charts initialized successfully');
});
</script>
@endsection