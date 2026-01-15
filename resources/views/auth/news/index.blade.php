@extends('auth.layouts.app')

@section('title', 'Manage News - CITIESLAB')

@section('content')
    <style>
        /* ===== VARIABLES ===== */
        :root {
            --primary-color: #1D546C;
            --primary-light: rgba(29, 84, 108, 0.1);
            --secondary-color: #1A3D64;
            --success-color: #22543D;
            --success-bg: #C6F6D5;
            --danger-color: #742A2A;
            --danger-bg: #FED7D7;
            --warning-color: #744210;
            --warning-bg: #FEF3C7;
            --info-color: #2A4365;
            --info-bg: #BEE3F8;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-300: #D1D5DB;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --gray-600: #4B5563;
            --gray-700: #374151;
            --gray-800: #1F2937;
            --edit-color: #3182CE;
            --edit-hover: #2C6CB0;
            --delete-color: #F56565;
            --delete-hover: #E53E3E;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-md: 0 6px 12px rgba(0, 0, 0, 0.08);
            --radius-sm: 6px;
            --radius: 8px;
            --radius-lg: 12px;
            --transition: all 0.2s ease;
        }

        /* ===== BASE CONTAINER ===== */
        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1.25rem;
        }

        /* ===== HEADER ===== */
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--primary-color);
            flex-wrap: wrap;
            gap: 1rem;
        }

        .admin-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-color);
            margin: 0;
            line-height: 1.2;
        }

        .btn-create {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            text-decoration: none;
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius);
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            white-space: nowrap;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
            color: white;
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            line-height: 1.5;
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

        .alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
            margin-top: 0.125rem;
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

        /* ===== SEARCH AND FILTERS ===== */
        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
        }

        .search-wrapper {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius);
            font-size: 0.95rem;
            transition: var(--transition);
            background-color: white;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--gray-400);
            pointer-events: none;
        }

        .clear-search {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--gray-400);
            cursor: pointer;
            padding: 0.25rem;
            font-size: 1.25rem;
            line-height: 1;
            transition: var(--transition);
        }

        .clear-search:hover {
            color: var(--gray-600);
        }

        .filter-select {
            padding: 0.75rem 1rem;
            border: 2px solid var(--gray-300);
            border-radius: var(--radius);
            font-size: 0.95rem;
            min-width: 150px;
            cursor: pointer;
            background: white;
            color: var(--gray-700);
            transition: var(--transition);
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px var(--primary-light);
        }

        /* ===== TABLE STYLES ===== */
        .news-table {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--gray-200);
            width: 100%;
            border-collapse: collapse;
        }

        .news-table thead {
            background: var(--primary-color);
        }

        .news-table th {
            color: white;
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            white-space: nowrap;
        }

        .news-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--gray-200);
            vertical-align: middle;
            transition: var(--transition);
        }

        .news-table tbody tr {
            transition: var(--transition);
        }

        .news-table tbody tr:hover {
            background-color: var(--gray-50);
        }

        .news-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* ===== TABLE CELL CONTENT ===== */
        .news-content {
            min-width: 0;
            max-width: 400px;
        }

        .news-title {
            font-weight: 600;
            color: var(--gray-800);
            margin-bottom: 0.375rem;
            line-height: 1.4;
            font-size: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 1;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .news-description {
            color: var(--gray-600);
            font-size: 0.875rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }

        /* ===== IMAGE THUMBNAIL ===== */
        .thumbnail-cell {
            width: 120px;
        }

        .thumbnail {
            width: 100px;
            height: 70px;
            border-radius: var(--radius-sm);
            overflow: hidden;
            border: 1px solid var(--gray-300);
            background: var(--gray-100);
        }

        .thumbnail img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .thumbnail:hover img {
            transform: scale(1.05);
        }

        .no-image {
            width: 100px;
            height: 70px;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gray-100);
            border: 1px dashed var(--gray-300);
            border-radius: var(--radius-sm);
            color: var(--gray-400);
            font-size: 0.75rem;
        }

        /* ===== STATUS BADGES ===== */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.35rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            line-height: 1;
            letter-spacing: 0.3px;
            border: 1px solid transparent;
            white-space: nowrap;
        }

        .badge-draft {
            background: var(--warning-bg);
            color: var(--warning-color);
            border-color: rgba(116, 66, 16, 0.2);
        }

        .badge-published {
            background: var(--success-bg);
            color: var(--success-color);
            border-color: rgba(34, 84, 61, 0.2);
        }

        .badge-archived {
            background: var(--gray-100);
            color: var(--gray-700);
            border-color: var(--gray-300);
        }

        /* ===== DATE CELL ===== */
        .date-cell {
            color: var(--gray-600);
            font-size: 0.875rem;
            line-height: 1.4;
            font-weight: 500;
            white-space: nowrap;
        }

        /* ===== ACTION BUTTONS ===== */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-start;
        }

        .btn-action {
            width: 36px;
            height: 36px;
            border-radius: var(--radius-sm);
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: var(--transition);
            padding: 0;
            position: relative;
        }

        .btn-action::after {
            content: attr(title);
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--gray-800);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: var(--transition);
            z-index: 10;
            pointer-events: none;
        }

        .btn-action:hover::after {
            opacity: 1;
            visibility: visible;
            bottom: -35px;
        }

        .btn-edit {
            background: var(--edit-color);
            color: white;
        }

        .btn-edit:hover {
            background: var(--edit-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(49, 130, 206, 0.3);
        }

        .btn-delete {
            background: var(--delete-color);
            color: white;
        }

        .btn-delete:hover {
            background: var(--delete-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(245, 101, 101, 0.3);
        }

        .btn-action svg {
            width: 16px;
            height: 16px;
            stroke-width: 2;
        }

        .delete-form {
            display: inline;
            margin: 0;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--gray-500);
            background: var(--gray-50);
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }

        .empty-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            opacity: 0.6;
            display: inline-block;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--gray-700);
        }

        .empty-text {
            font-size: 1rem;
            max-width: 400px;
            margin: 0 auto 1.5rem;
            line-height: 1.6;
        }

        /* ===== PAGINATION ===== */
        .pagination-container {
            display: flex;
            justify-content: center;
            padding: 1.5rem;
            border-top: 1px solid var(--gray-200);
            background: white;
            border-radius: 0 0 var(--radius-lg) var(--radius-lg);
        }

        .pagination {
            display: flex;
            gap: 0.375rem;
            align-items: center;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            border-radius: var(--radius-sm);
            color: var(--gray-700);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
            border: 1px solid var(--gray-300);
            background: white;
            min-width: 40px;
            text-align: center;
        }

        .page-link:hover {
            background: var(--gray-50);
            border-color: var(--gray-400);
        }

        .page-link.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .page-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            background: var(--gray-100);
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 1024px) {
            .news-table th,
            .news-table td {
                padding: 1rem;
            }

            .thumbnail {
                width: 80px;
                height: 60px;
            }

            .no-image {
                width: 80px;
                height: 60px;
            }
        }

        @media (max-width: 768px) {
            .admin-container {
                margin: 1.5rem auto;
                padding: 0 1rem;
            }

            .admin-header {
                flex-direction: column;
                align-items: stretch;
                gap: 1.5rem;
            }

            .admin-title {
                font-size: 1.75rem;
                text-align: center;
            }

            .btn-create {
                width: 100%;
                justify-content: center;
                padding: 0.875rem 1.5rem;
            }

            .search-filter-container {
                padding: 1.25rem;
            }

            .search-wrapper,
            .filter-select {
                min-width: 100%;
                width: 100%;
            }

            /* Responsive table */
            .news-table {
                display: block;
                overflow-x: auto;
            }

            .news-table thead {
                display: none;
            }

            .news-table tbody {
                display: block;
            }

            .news-table tr {
                display: block;
                margin-bottom: 1rem;
                padding: 1.25rem;
                border: 1px solid var(--gray-200);
                border-radius: var(--radius);
                background: white;
                box-shadow: var(--shadow-sm);
            }

            .news-table td {
                display: block;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--gray-200);
                text-align: center;
            }

            .news-table td:last-child {
                border-bottom: none;
                padding-top: 1rem;
            }

            .news-table td:before {
                content: attr(data-label);
                display: block;
                font-weight: 600;
                color: var(--gray-700);
                margin-bottom: 0.25rem;
                font-size: 0.85rem;
                text-transform: uppercase;
            }

            .thumbnail-cell:before {
                content: "Thumbnail";
            }

            .thumbnail-cell {
                width: 100%;
                margin-bottom: 1rem;
            }

            .thumbnail,
            .no-image {
                width: 200px;
                height: 140px;
                margin: 0 auto;
            }

            .news-content {
                max-width: none;
                text-align: center;
            }

            .action-buttons {
                justify-content: center;
            }

            .empty-state {
                padding: 3rem 1.5rem;
            }

            .empty-title {
                font-size: 1.35rem;
            }
        }

        @media (max-width: 640px) {
            .thumbnail,
            .no-image {
                width: 150px;
                height: 100px;
            }

            .news-table tr {
                padding: 1rem;
            }
        }

        @media (max-width: 480px) {
            .admin-container {
                padding: 0 0.75rem;
            }

            .admin-title {
                font-size: 1.5rem;
            }

            .news-title {
                font-size: 1.05rem;
            }

            .badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.65rem;
            }

            .btn-action {
                width: 40px;
                height: 40px;
            }

            .btn-action::after {
                display: none;
            }

            .empty-icon {
                font-size: 3rem;
            }

            .empty-title {
                font-size: 1.25rem;
            }

            .pagination {
                flex-wrap: wrap;
                justify-content: center;
            }
        }

        /* ===== ANIMATIONS ===== */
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

        /* ===== UTILITIES ===== */
        .sr-only {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border: 0;
        }

        .text-truncate {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1 class="admin-title">News Management</h1>
            <a href="{{ route('admin.news.create') }}" class="btn-create">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create News
            </a>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Search and Filters -->
        <div class="search-filter-container">
            <div class="search-wrapper">
                <form method="GET" class="search-form">
                    <div class="relative">
                        <svg xmlns="http://www.w3.org/2000/svg" class="search-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input 
                            type="text" 
                            name="search" 
                            placeholder="Search news by title or description..." 
                            value="{{ request('search') }}" 
                            class="search-input"
                        >
                        @if(request('search'))
                            <button type="button" class="clear-search" onclick="clearSearch()">
                                ✕
                            </button>
                        @endif
                    </div>
                </form>
            </div>

            <form method="GET" class="filter-form">
                <select name="status" class="filter-select" onchange="this.form.submit()">
                    <option value="">All Status</option>
                    <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                    <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published</option>
                    <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </form>
        </div>

        <!-- News Table -->
        @if($news->count() > 0)
            <div class="table-responsive">
                <table class="news-table">
                    <thead>
                        <tr>
                            <th>Thumbnail</th>
                            <th>Title & Description</th>
                            <th>Status</th>
                            <th>Publish Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($news as $item)
                            <tr>
                                <!-- Kolom 1: Thumbnail -->
                                <td class="thumbnail-cell" data-label="Thumbnail">
                                    @if ($item->image_url)
                                        <div class="thumbnail">
                                            <img src="{{ Storage::url($item->image_url) }}" alt="{{ $item->title }}">
                                        </div>
                                    @else
                                        <div class="no-image">No Image</div>
                                    @endif
                                </td>

                                <!-- Kolom 2: Title & Description -->
                                <td data-label="Content">
                                    <div class="news-content">
                                        <div class="news-title">{{ $item->title }}</div>
                                        <div class="news-description">{{ $item->description }}</div>
                                    </div>
                                </td>

                                <!-- Kolom 3: Status -->
                                <td data-label="Status">
                                    <span class="badge badge-{{ $item->status }}">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </td>

                                <!-- Kolom 4: Publish Date -->
                                <td class="date-cell" data-label="Publish Date">
                                    {{ $item->publish_date->format('M d, Y') }}
                                </td>

                                <!-- Kolom 5: Actions -->
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <!-- Edit Button -->
                                        <a href="{{ route('admin.news.edit', $item) }}" class="btn-action btn-edit" title="Edit">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.news.destroy', $item) }}" method="POST" onsubmit="return confirmDelete()" class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete" title="Delete">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if ($news->hasPages())
                <div class="pagination-container">
                    <div class="pagination">
                        {{ $news->links() }}
                    </div>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">📰</div>
                <h3 class="empty-title">No News Found</h3>
                <p class="empty-text">Get started by creating your first news article.</p>
                <a href="{{ route('admin.news.create') }}" class="btn-create" style="max-width: 200px; margin: 0 auto;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create News
                </a>
            </div>
        @endif
    </div>

    <script>
        // Delete confirmation
        function confirmDelete() {
            return confirm('Are you sure you want to delete this news? This action cannot be undone.');
        }

        // Clear search function
        function clearSearch() {
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                searchInput.value = '';
                searchInput.closest('form').submit();
            }
        }

        // Loading state for delete buttons
        document.addEventListener('DOMContentLoaded', function() {
            const deleteForms = document.querySelectorAll('.delete-form');

            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.btn-delete');
                    const originalHTML = button.innerHTML;

                    // Show loading state
                    button.innerHTML = `
                        <svg class="animate-spin" width="14" height="14" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    `;
                    button.disabled = true;
                    button.style.opacity = '0.7';
                    button.style.cursor = 'wait';
                    
                    // Reset button after form submission completes
                    setTimeout(() => {
                        button.innerHTML = originalHTML;
                        button.disabled = false;
                        button.style.opacity = '';
                        button.style.cursor = '';
                    }, 3000); // Fallback timeout
                });
            });

            // Auto-submit search on typing with debounce
            const searchInput = document.querySelector('input[name="search"]');
            if (searchInput) {
                let timeout = null;
                searchInput.addEventListener('input', function() {
                    clearTimeout(timeout);
                    timeout = setTimeout(() => {
                        this.form.submit();
                    }, 500);
                });
            }
        });
    </script>
@endsection