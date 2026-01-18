@extends('auth.layouts.app')

@section('title', 'Manage Events - CITIESLAB')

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
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-color);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        /* Alert */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.15);
            border: 2px solid #16a34a;
            color: #16a34a;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.15);
            border: 2px solid #dc2626;
            color: #dc2626;
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Main Card */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            position: relative;
            overflow: hidden;
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            border-radius: 5px 0 0 5px;
        }

        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--border-color);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 28px;
            height: 28px;
            color: var(--primary-color);
        }

        /* Search and Filter Section */
        .filter-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: white;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #94A3B8;
            width: 18px;
            height: 18px;
        }

        .filter-group {
            display: flex;
            gap: 1rem;
            align-items: center;
        }

        .filter-select {
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 12px;
            font-size: 0.95rem;
            background: white;
            color: var(--text-dark);
            min-width: 150px;
            cursor: pointer;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
        }

        /* Table Container */
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .events-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
        }

        .events-table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        .events-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
        }

        .events-table th:first-child {
            border-top-left-radius: 16px;
        }

        .events-table th:last-child {
            border-top-right-radius: 16px;
        }

        .events-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease;
        }

        .events-table tbody tr:last-child {
            border-bottom: none;
        }

        .events-table tbody tr:hover {
            background-color: var(--hover-bg);
        }

        .events-table td {
            padding: 1.5rem 1.5rem;
            color: #475569;
            vertical-align: middle;
            border: none;
        }

        /* Image Cell - LANDSCAPE */
        .image-cell {
            width: 120px;
        }

        .thumbnail {
            width: 100px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--border-color);
            background: var(--hover-bg);
            transition: transform 0.3s ease;
        }

        .thumbnail:hover {
            transform: scale(1.05);
        }

        .thumbnail-placeholder {
            width: 100px;
            height: 60px;
            border-radius: 8px;
            border: 2px dashed #CBD5E0;
            background: var(--hover-bg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .thumbnail-placeholder svg {
            width: 20px;
            height: 20px;
            color: #94A3B8;
        }

        /* Content Cells */
        .title-cell {
            min-width: 250px;
            max-width: 350px;
        }

        .title-text {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            line-height: 1.4;
        }

        .subtitle-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.5;
            margin-bottom: 0.5rem;
        }

        .description-text {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .date-cell {
            width: 120px;
            font-size: 0.875rem;
            color: var(--text-dark);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
        }

        .status-published {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-draft {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        /* Date Status */
        .date-status {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.875rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
        }

        .date-upcoming {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        .date-ongoing {
            background: rgba(245, 158, 11, 0.15);
            color: #f59e0b;
            border: 1px solid rgba(245, 158, 11, 0.3);
        }

        .date-past {
            background: rgba(107, 114, 128, 0.15);
            color: #6b7280;
            border: 1px solid rgba(107, 114, 128, 0.3);
        }

        /* Actions Cell */
        .actions-cell {
            width: 180px;
        }

        /* Action Buttons */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            background: #F8FAFC;
            padding: 1.5rem;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .count-info h3 {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .count-info p {
            font-size: 0.875rem;
            color: var(--text-muted);
        }

        .add-new-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--accent-color) 100%);
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .add-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(29, 84, 108, 0.3);
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            text-decoration: none;
            min-width: 80px;
            justify-content: center;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background: #3b82f6;
            color: white;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
        }

        .empty-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .empty-text {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
            line-height: 1.6;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .table-container {
                overflow-x: auto;
            }
            
            .events-table {
                min-width: 900px;
            }
        }

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1.5rem auto;
            }

            .section-card {
                padding: 1.5rem;
            }

            .page-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .header-actions {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }

            .add-new-btn {
                width: 100%;
                justify-content: center;
            }

            .filter-section {
                flex-direction: column;
            }

            .search-box,
            .filter-select {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 0 0.75rem;
            }

            .section-card {
                padding: 1.25rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.25rem;
            }

            .events-table td,
            .events-table th {
                padding: 1rem;
            }

            .action-buttons {
                flex-direction: column;
                width: 100%;
            }

            .action-btn {
                width: 100%;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Events Management</h1>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Main Content Card -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Events List
                </h2>
            </div>

            <div class="header-actions">
                <div class="count-info">
                    <h3>All Events</h3>
                    <p>Total {{ $events->count() }} events</p>
                </div>
                <a href="{{ route('admin.events.create') }}" class="add-new-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Event
                </a>
            </div>

            <!-- Search and Filter -->
            <div class="filter-section">
                <form method="GET" action="{{ route('admin.events.index') }}" class="w-full">
                    <div class="search-box">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" 
                               name="search" 
                               class="search-input" 
                               placeholder="Search events by title or description..." 
                               value="{{ request('search') }}"
                               id="searchInput">
                    </div>
                    
                    <div class="filter-group">
                        <select name="status" class="filter-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                        </select>
                        
                        <select name="date_filter" class="filter-select" id="dateFilter">
                            <option value="">All Dates</option>
                            <option value="upcoming" {{ request('date_filter') == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                            <option value="ongoing" {{ request('date_filter') == 'ongoing' ? 'selected' : '' }}>Ongoing</option>
                            <option value="past" {{ request('date_filter') == 'past' ? 'selected' : '' }}>Past</option>
                        </select>
                        
                        <button type="button" class="action-btn edit-btn" onclick="resetFilters()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Events Table -->
            <div class="table-container">
                @if($events->count() > 0)
                    <table class="events-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Event Details</th>
                                <th>Date</th>
                                <th>Status</th>
                                <th>Date Status</th>
                                <th style="text-align: center;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="eventsTableBody">
                            @foreach($events as $event)
                                @php
                                    $eventDate = \Carbon\Carbon::parse($event->publish_date ?? $event->created_at);
                                    $now = \Carbon\Carbon::now();
                                    $isPast = $eventDate->isPast();
                                    $isToday = $eventDate->isToday();
                                    $isUpcoming = $eventDate->isFuture();
                                @endphp
                                
                                <tr data-title="{{ strtolower($event->title) }}" 
                                    data-description="{{ strtolower($event->description) }}"
                                    data-status="{{ $event->status }}"
                                    data-date-status="{{ $isPast ? 'past' : ($isToday ? 'ongoing' : 'upcoming') }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="image-cell">
                                        @if ($event->image_url)
                                            <img src="{{ Storage::url($event->image_url) }}" 
                                                 alt="{{ $event->title }}" 
                                                 class="thumbnail"
                                                 loading="lazy"
                                                 onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                                            
                                            <div class="thumbnail-placeholder" style="display: none;">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @else
                                            <div class="thumbnail-placeholder">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td class="title-cell">
                                        <div class="title-text">{{ $event->title }}</div>
                                        @if ($event->subtitle)
                                            <div class="subtitle-text">{{ Str::limit($event->subtitle, 80) }}</div>
                                        @endif
                                        @if ($event->description)
                                            <div class="description-text">{{ Str::limit(strip_tags($event->description), 100) }}</div>
                                        @endif
                                    </td>
                                    <td class="date-cell">
                                        {{ $eventDate->format('M d, Y') }}
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $event->status }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $event->status == 'published' ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}" />
                                            </svg>
                                            {{ ucfirst($event->status) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($isToday)
                                            <span class="date-status date-ongoing">Today</span>
                                        @elseif($isPast)
                                            <span class="date-status date-past">Past</span>
                                        @elseif($isUpcoming)
                                            <span class="date-status date-upcoming">Upcoming</span>
                                        @endif
                                    </td>
                                    <td class="actions-cell">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.events.edit', $event) }}" 
                                               class="action-btn edit-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            
                                            <form action="{{ route('admin.events.destroy', $event) }}" 
                                                  method="POST" 
                                                  onsubmit="return confirmDelete('{{ addslashes($event->title) }}')"
                                                  style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📅</div>
                        <h3 class="empty-title">No Events Found</h3>
                        <p class="empty-text">Get started by adding your first event.</p>
                        <a href="{{ route('admin.events.create') }}" class="add-new-btn" style="display: inline-flex; width: auto;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add First Event
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination Info -->
            @if($events->count() > 0)
                <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border-color); text-align: center;">
                    <p style="color: var(--text-muted); font-size: 0.875rem;">
                        Showing {{ $events->count() }} of {{ $events->total() }} events
                    </p>
                </div>
            @endif
        </div>
    </div>

    <script>
        // Delete confirmation
        function confirmDelete(title) {
            return confirm(`Are you sure you want to delete "${title}"?\nThis action cannot be undone.`);
        }

        // Search and Filter functionality
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            const statusFilter = document.getElementById('statusFilter');
            const dateFilter = document.getElementById('dateFilter');
            const eventRows = document.querySelectorAll('#eventsTableBody tr');
            const emptyState = document.querySelector('.empty-state');

            function filterEventRows() {
                const searchTerm = searchInput.value.toLowerCase();
                const statusValue = statusFilter.value;
                const dateValue = dateFilter.value;
                let visibleRows = 0;

                eventRows.forEach(row => {
                    const title = row.getAttribute('data-title');
                    const description = row.getAttribute('data-description');
                    const status = row.getAttribute('data-status');
                    const dateStatus = row.getAttribute('data-date-status');
                    
                    const matchesSearch = searchTerm === '' || 
                        title.includes(searchTerm) || 
                        (description && description.includes(searchTerm));
                    const matchesStatus = statusValue === '' || status === statusValue;
                    const matchesDate = dateValue === '' || dateStatus === dateValue;
                    
                    if (matchesSearch && matchesStatus && matchesDate) {
                        row.style.display = '';
                        visibleRows++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Update row numbers
                let counter = 1;
                eventRows.forEach(row => {
                    if (row.style.display !== 'none') {
                        const numberCell = row.querySelector('td:first-child');
                        if (numberCell) {
                            numberCell.textContent = counter++;
                        }
                    }
                });

                // Update counter in header
                const countInfo = document.querySelector('.count-info p');
                if (countInfo && eventRows.length > 0) {
                    if (searchTerm || statusValue || dateValue) {
                        countInfo.textContent = `Showing ${visibleRows} of ${eventRows.length} events`;
                    } else {
                        countInfo.textContent = `Total ${eventRows.length} events`;
                    }
                }
            }

            // Reset filters function
            window.resetFilters = function() {
                searchInput.value = '';
                statusFilter.value = '';
                dateFilter.value = '';
                filterEventRows();
                
                // Clear URL parameters
                const url = new URL(window.location);
                url.search = '';
                window.history.replaceState({}, '', url);
            };

            // Event listeners for filters
            searchInput.addEventListener('input', function() {
                filterEventRows();
            });

            statusFilter.addEventListener('change', function() {
                filterEventRows();
                // Submit form for server-side filtering
                this.closest('form').submit();
            });

            dateFilter.addEventListener('change', function() {
                filterEventRows();
                // Submit form for server-side filtering
                this.closest('form').submit();
            });

            // Initialize filter
            filterEventRows();

            // Loading state for edit buttons
            const editButtons = document.querySelectorAll('.edit-btn');
            editButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    const originalHTML = this.innerHTML;
                    
                    this.innerHTML = `
                        <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Loading...
                    `;
                    this.disabled = true;
                });
            });

            // Loading state for delete buttons
            const deleteForms = document.querySelectorAll('form[onsubmit^="return confirmDelete"]');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.delete-btn');
                    if (button) {
                        const originalHTML = button.innerHTML;
                        
                        button.innerHTML = `
                            <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        `;
                        button.disabled = true;
                    }
                });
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
    </script>
@endsection