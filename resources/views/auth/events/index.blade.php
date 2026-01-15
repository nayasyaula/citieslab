@extends('auth.layouts.app')

@section('title', 'Manage Events - CITIESLAB')

@section('content')
    <style>
        /* Reuse news admin styles with adjustments */
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --success-color: #22543D;
            --success-bg: #C6F6D5;
            --danger-color: #742A2A;
            --danger-bg: #FED7D7;
            --warning-color: #744210;
            --warning-bg: #FEF3C7;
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

        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary-color);
        }

        .admin-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
        }

        .btn-create {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(29, 84, 108, 0.2);
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-color);
            border: 1px solid rgba(34, 84, 61, 0.2);
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-color);
            border: 1px solid rgba(116, 42, 42, 0.2);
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

        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid var(--border-color);
        }

        .search-input {
            flex: 1;
            min-width: 300px;
            padding: 0.75rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            min-width: 150px;
            cursor: pointer;
            background: white;
            color: var(--text-dark);
        }

        /* Events Table Responsive */
        .events-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .events-table table {
            width: 100%;
            border-collapse: collapse;
            min-width: 900px; /* Reduced for better mobile */
        }

        .events-table thead {
            background: var(--primary-color);
            color: white;
        }

        .events-table th {
            padding: 1rem 1rem;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            white-space: nowrap;
        }

        .events-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease;
        }

        .events-table tbody tr:hover {
            background-color: var(--hover-bg);
        }

        .events-table tbody tr:last-child {
            border-bottom: none;
        }

        .events-table td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
        }

        /* Column Width Adjustments */
        .events-table th:nth-child(1), /* Image */
        .events-table td:nth-child(1) {
            width: 60px;
            min-width: 60px;
        }

        .events-table th:nth-child(2), /* Event Details */
        .events-table td:nth-child(2) {
            min-width: 250px;
            max-width: 350px;
        }

        .events-table th:nth-child(3), /* Date */
        .events-table td:nth-child(3) {
            width: 100px;
            min-width: 100px;
        }

        .events-table th:nth-child(4), /* Status */
        .events-table td:nth-child(4),
        .events-table th:nth-child(5), /* Date Status */
        .events-table td:nth-child(5) {
            width: 100px;
            min-width: 100px;
        }

        .events-table th:nth-child(6), /* Registration */
        .events-table td:nth-child(6) {
            width: 120px;
            min-width: 120px;
        }

        .events-table th:nth-child(7), /* Actions */
        .events-table td:nth-child(7) {
            width: 100px;
            min-width: 100px;
        }

        /* Status Badges */
        .status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            line-height: 1;
        }

        .status-badge.draft {
            background: var(--warning-bg);
            color: var(--warning-color);
        }

        .status-badge.published {
            background: var(--success-bg);
            color: var(--success-color);
        }

        .status-badge.archived {
            background: #F3F4F6;
            color: #374151;
        }

        /* Date Status */
        .date-status {
            display: inline-block;
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
            border-radius: 6px;
            font-weight: 500;
        }

        .date-status.upcoming {
            background: #EBF8FF;
            color: #2B6CB0;
        }

        .date-status.ongoing {
            background: #FEFCBF;
            color: #744210;
        }

        .date-status.past {
            background: #FED7D7;
            color: #742A2A;
        }

        /* Thumbnail */
        .thumbnail-cell {
            width: 60px;
        }

        .thumbnail {
            width: 50px;
            height: 35px;
            border-radius: 4px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            background: var(--hover-bg);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .no-thumbnail {
            color: var(--text-muted);
            font-size: 0.65rem;
            text-align: center;
            padding: 0.25rem;
        }

        /* Title styling */
        .event-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            line-height: 1.4;
            font-size: 0.9rem;
        }

        .event-subtitle {
            font-size: 0.8rem;
            color: var(--text-muted);
            line-height: 1.3;
        }

        .event-description {
            font-size: 0.75rem;
            color: var(--text-muted);
            margin-top: 0.25rem;
            line-height: 1.3;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        /* Date cell */
        .date-cell {
            font-size: 0.85rem;
            color: var(--text-dark);
            white-space: nowrap;
        }

        /* Registration Link */
        .registration-link {
            font-size: 0.75rem;
            color: var(--primary-color);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
            padding: 0.25rem 0.5rem;
            background: var(--hover-bg);
            border-radius: 4px;
            border: 1px solid var(--border-color);
        }

        .registration-link:hover {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-start;
        }

        .btn-action {
            width: 30px;
            height: 30px;
            border-radius: 6px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-view {
            background: var(--info-bg);
            color: var(--info-color);
        }

        .btn-view:hover {
            background: var(--info-color);
            color: white;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(42, 67, 101, 0.2);
        }

        .btn-edit {
            background: var(--edit-color);
            color: white;
        }

        .btn-edit:hover {
            background: var(--edit-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(49, 130, 206, 0.2);
        }

        .btn-delete {
            background: var(--delete-color);
            color: white;
        }

        .btn-delete:hover {
            background: var(--delete-hover);
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(245, 101, 101, 0.2);
        }

        .btn-action svg {
            width: 14px;
            height: 14px;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
            min-width: 900px;
        }

        .empty-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
            opacity: 0.7;
        }

        .empty-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--text-dark);
        }

        .empty-text {
            color: var(--text-muted);
            margin-bottom: 1.5rem;
            font-size: 0.9rem;
        }

        /* Pagination */
        .pagination-container {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .pagination {
            display: flex;
            gap: 0.375rem;
            align-items: center;
            flex-wrap: wrap;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            background: white;
            min-width: 36px;
            text-align: center;
        }

        .page-link:hover {
            background: var(--hover-bg);
            border-color: var(--primary-color);
        }

        .page-link.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: var(--hover-bg);
        }

        /* Mobile Card View */
        @media (max-width: 768px) {
            .admin-container {
                padding: 0 0.5rem;
                margin: 1rem auto;
            }

            .admin-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
                padding-bottom: 1rem;
                margin-bottom: 1.5rem;
            }

            .admin-title {
                font-size: 1.5rem;
            }

            .btn-create {
                width: 100%;
                justify-content: center;
                padding: 0.6rem 1rem;
            }

            .search-filter-container {
                padding: 1rem;
                margin-bottom: 1.5rem;
            }

            .search-input,
            .filter-select {
                min-width: auto;
                width: 100%;
            }

            .events-table {
                border-radius: 8px;
                margin: 0 -0.5rem;
                border-left: none;
                border-right: none;
            }
            
            /* Hide subtitle and description on mobile to save space */
            .event-subtitle,
            .event-description {
                display: none;
            }
            
            .event-title {
                font-size: 0.85rem;
            }
            
            .date-cell {
                font-size: 0.8rem;
            }
            
            .events-table th,
            .events-table td {
                padding: 0.5rem 0.75rem;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .admin-title {
                font-size: 1.35rem;
            }
            
            .events-table table {
                min-width: 800px;
            }
            
            .thumbnail {
                width: 40px;
                height: 30px;
            }
            
            .status-badge,
            .date-status {
                font-size: 0.7rem;
                padding: 0.15rem 0.5rem;
            }
            
            .action-buttons {
                gap: 0.25rem;
            }
            
            .btn-action {
                width: 28px;
                height: 28px;
            }
            
            .btn-action svg {
                width: 12px;
                height: 12px;
            }
        }

        /* Tablet */
        @media (min-width: 769px) and (max-width: 1024px) {
            .events-table table {
                min-width: 850px;
            }
            
            .admin-container {
                padding: 0 1.5rem;
            }
        }

        /* Animation for loading spinner */
        .animate-spin {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }
    </style>

    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1 class="admin-title">Events Management</h1>
            <a href="{{ route('admin.events.create') }}" class="btn-create">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create Event
            </a>
        </div>

        <!-- Alerts -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Search and Filters -->
        <div class="search-filter-container">
            <form method="GET" action="{{ route('admin.events.index') }}" class="flex gap-2 flex-wrap w-full">
                <input type="text" name="search" placeholder="Search events by title or description..."
                    value="{{ request('search') }}" class="search-input">

                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                </select>

                <button type="submit" style="display: none;">Search</button>
            </form>
        </div>

        <!-- Events Table -->
        <div class="events-table">
            <table>
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Event Details</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th>Date Status</th>
                        <th>Registration</th>
                        <th style="text-align: center;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($events as $event)
                        @php
                            $eventDate = \Carbon\Carbon::parse($event->publish_date);
                            $now = \Carbon\Carbon::now();
                            $isPast = $eventDate->isPast();
                            $isToday = $eventDate->isToday();
                            $isUpcoming = $eventDate->isFuture();
                        @endphp

                        <tr>
                            <!-- Image -->
                            <td class="thumbnail-cell">
                                @if ($event->image_url)
                                    <div class="thumbnail">
                                        <img src="{{ Storage::url($event->image_url) }}" alt="{{ $event->title }}"
                                            loading="lazy">
                                    </div>
                                @else
                                    <div class="thumbnail">
                                        <div class="no-thumbnail">No Image</div>
                                    </div>
                                @endif
                            </td>

                            <!-- Event Details -->
                            <td>
                                <div class="event-title">{{ Str::limit($event->title, 50) }}</div>
                                @if ($event->subtitle)
                                    <div class="event-subtitle">{{ Str::limit($event->subtitle, 60) }}</div>
                                @endif
                                @if ($event->description)
                                    <div class="event-description">{{ Str::limit(strip_tags($event->description), 80) }}
                                    </div>
                                @endif
                            </td>

                            <!-- Date -->
                            <td class="date-cell">
                                {{ $eventDate->format('M d, Y') }}
                            </td>

                            <!-- Status -->
                            <td>
                                <span class="status-badge {{ $event->status }}">
                                    {{ ucfirst($event->status) }}
                                </span>
                            </td>

                            <!-- Date Status -->
                            <td>
                                @if ($isToday)
                                    <span class="date-status ongoing">Today</span>
                                @elseif($isPast)
                                    <span class="date-status past">Past</span>
                                @elseif($isUpcoming)
                                    <span class="date-status upcoming">Upcoming</span>
                                @endif
                            </td>

                            <!-- Registration Link -->
                            <td>
                                @if ($event->register_link)
                                    <a href="{{ $event->register_link }}" target="_blank" class="registration-link"
                                        title="Registration Link">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                                        </svg>
                                        Register
                                    </a>
                                @else
                                    <span style="font-size: 0.75rem; color: var(--text-muted);">No link</span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td>
                                <div class="action-buttons">
                                    <!-- Edit Button -->
                                    <a href="{{ route('admin.events.edit', $event) }}" class="btn-action btn-edit"
                                        title="Edit Event">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                        </svg>
                                    </a>

                                    <!-- Delete Button -->
                                    <form action="{{ route('admin.events.destroy', $event) }}" method="POST"
                                        onsubmit="return confirmDelete('event')" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-action btn-delete" title="Delete Event">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7">
                                <div class="empty-state">
                                    <div class="empty-icon">📅</div>
                                    <h3 class="empty-title">No Events Found</h3>
                                    <p class="empty-text">
                                        @if (request()->has('search') || request()->has('status') || request()->has('date_filter'))
                                            Try adjusting your search criteria.
                                        @else
                                            Get started by creating your first event.
                                        @endif
                                    </p>
                                    <a href="{{ route('admin.events.create') }}" class="btn-create" style="display: inline-flex; width: auto;">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                        </svg>
                                        Create Your First Event
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($events->hasPages())
            <div class="pagination-container">
                <div class="pagination">
                    {{ $events->appends(request()->query())->links() }}
                </div>
            </div>
        @endif
    </div>

    <script>
        function confirmDelete(type) {
            return confirm(`Are you sure you want to delete this ${type}? This action cannot be undone.`);
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Loading state for delete buttons
            const deleteForms = document.querySelectorAll('form[onsubmit*="confirmDelete"]');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.btn-delete');
                    const originalHTML = button.innerHTML;

                    button.innerHTML = `
                    <svg class="animate-spin" width="14" height="14" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                `;
                    button.disabled = true;
                    button.style.opacity = '0.7';
                    button.style.cursor = 'wait';
                });
            });

            // Auto-submit form when search input changes (with debounce)
            const searchInput = document.querySelector('input[name="search"]');
            let searchTimeout;

            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    searchTimeout = setTimeout(() => {
                        this.form.submit();
                    }, 500);
                });
            }
        });
    </script>
@endsection