@extends('auth.layouts.app')

@section('title', 'Publications Management')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp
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
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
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
            flex-wrap: wrap;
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

        /* Table Container - FIXED SCROLLABLE */
        .table-wrapper {
            width: 100%;
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: white;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
        }

        .table-wrapper::-webkit-scrollbar {
            height: 8px;
        }

        .table-wrapper::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        .table-wrapper::-webkit-scrollbar-thumb {
            background: #c1c1c1;
            border-radius: 4px;
        }

        .table-wrapper::-webkit-scrollbar-thumb:hover {
            background: #a8a8a8;
        }

        .publications-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.95rem;
            min-width: 1200px;
            /* Minimum width for table */
        }

        .publications-table thead {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        .publications-table th {
            padding: 1.25rem 1rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border: none;
            white-space: nowrap;
        }

        .publications-table th:first-child {
            border-top-left-radius: 12px;
            padding-left: 1.5rem;
        }

        .publications-table th:last-child {
            border-top-right-radius: 12px;
            padding-right: 1.5rem;
        }

        .publications-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: background-color 0.2s ease;
        }

        .publications-table tbody tr:last-child {
            border-bottom: none;
        }

        .publications-table tbody tr:hover {
            background-color: var(--hover-bg);
        }

        .publications-table td {
            padding: 1rem;
            color: #475569;
            vertical-align: middle;
            border: none;
            white-space: nowrap;
        }

        .publications-table td:first-child {
            padding-left: 1.5rem;
        }

        .publications-table td:last-child {
            padding-right: 1.5rem;
        }

        /* Fixed Column Widths for Better Layout */
        .publications-table th:nth-child(1),
        .publications-table td:nth-child(1) {
            width: 50px;
            /* No. */
            text-align: center;
        }

        .publications-table th:nth-child(2),
        .publications-table td:nth-child(2) {
            width: 100px;
            /* Image */
        }

        .publications-table th:nth-child(3),
        .publications-table td:nth-child(3) {
            width: 300px;
            /* Title */
            white-space: normal;
            /* Allow text wrap for title */
            min-width: 250px;
            max-width: 350px;
        }

        .publications-table th:nth-child(4),
        .publications-table td:nth-child(4) {
            width: 120px;
            /* Type */
        }

        .publications-table th:nth-child(5),
        .publications-table td:nth-child(5) {
            width: 150px;
            /* Category */
        }

        .publications-table th:nth-child(6),
        .publications-table td:nth-child(6) {
            width: 120px;
            /* Status */
        }

        .publications-table th:nth-child(7),
        .publications-table td:nth-child(7) {
            width: 120px;
            /* Date */
        }

        .publications-table th:nth-child(8),
        .publications-table td:nth-child(8) {
            width: 150px;
            /* Actions */
            text-align: center;
        }

        /* Image Cell */
        .image-cell {
            text-align: center;
        }

        .thumbnail {
            width: 80px;
            height: 50px;
            object-fit: cover;
            border-radius: 6px;
            border: 2px solid var(--border-color);
            background: var(--hover-bg);
            transition: transform 0.3s ease;
        }

        .thumbnail:hover {
            transform: scale(1.05);
        }

        .thumbnail-placeholder {
            width: 80px;
            height: 50px;
            margin: 0 auto;
            border-radius: 6px;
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
        .title-text {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
            line-height: 1.4;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .description-text {
            font-size: 0.875rem;
            color: var(--text-muted);
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .date-cell {
            font-size: 0.875rem;
            color: var(--text-dark);
        }

        /* Type Badges */
        .type-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
            white-space: nowrap;
        }

        .type-internal {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .type-external {
            background: rgba(59, 130, 246, 0.15);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.3);
        }

        /* Status Badges */
        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.4rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
            white-space: nowrap;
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

        .status-archived {
            background: rgba(107, 114, 128, 0.15);
            color: #6b7280;
            border: 1px solid rgba(107, 114, 128, 0.3);
        }

        /* Actions Cell */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        /* Header Actions */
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

        /* Action Buttons */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
            white-space: nowrap;
            border: 1px solid transparent;
        }

        .action-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        .add-new-btn {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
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
            white-space: nowrap;
        }

        .add-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(29, 84, 108, 0.3);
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

        /* Pagination */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 0.5rem;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
            flex-wrap: wrap;
        }

        .pagination-link {
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            text-decoration: none;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
            transition: all 0.2s ease;
            font-size: 0.875rem;
            min-width: 36px;
            text-align: center;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .pagination-link:hover:not(.disabled) {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination-link.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .pagination-link.disabled {
            opacity: 0.5;
            cursor: not-allowed;
            pointer-events: none;
        }

        .pagination-info {
            text-align: center;
            color: var(--text-muted);
            font-size: 0.875rem;
            margin-top: 1rem;
        }

        /* Scroll Hint */
        .scroll-hint {
            text-align: center;
            padding: 0.5rem;
            background: #F8FAFC;
            color: #64748B;
            font-size: 0.875rem;
            border-top: 1px solid var(--border-color);
            display: none;
        }

        .scroll-hint svg {
            width: 16px;
            height: 16px;
            margin-right: 0.5rem;
            vertical-align: middle;
        }

        /* Responsive */
        @media (max-width: 1200px) {
            .publications-table {
                min-width: 1100px;
            }

            .scroll-hint {
                display: block;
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

            .publications-table {
                min-width: 1000px;
            }

            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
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

            .publications-table th,
            .publications-table td {
                padding: 0.75rem;
            }

            .publications-table th:first-child,
            .publications-table td:first-child {
                padding-left: 1rem;
            }

            .publications-table th:last-child,
            .publications-table td:last-child {
                padding-right: 1rem;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Publications Management</h1>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="20"
                    height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor"
                    width="20" height="20">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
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
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Publications List
                </h2>
            </div>

            <div class="header-actions">
                <div class="count-info">
                    <h3>All Publications</h3>
                    <p>Showing {{ $publications->count() }} of {{ $publications->total() }} publications</p>
                </div>
                <a href="{{ route('admin.publications.create') }}" class="add-new-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Publication
                </a>
            </div>

            <!-- Search and Filter -->
            <div class="filter-section">
                <form method="GET" action="{{ route('admin.publications.index') }}" class="w-full">
                    <div class="search-box">
                        <svg class="search-icon" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <input type="text" name="search" class="search-input"
                            placeholder="Search by title, description, keywords..." value="{{ request('search') }}"
                            id="searchInput">
                    </div>

                    <div class="filter-group">
                        <select name="category_id" class="filter-select" id="categoryFilter">
                            <option value="">All Categories</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>

                        <select name="status" class="filter-select" id="statusFilter">
                            <option value="">All Status</option>
                            <option value="draft" {{ request('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ request('status') == 'published' ? 'selected' : '' }}>Published
                            </option>
                            <option value="archived" {{ request('status') == 'archived' ? 'selected' : '' }}>Archived
                            </option>
                        </select>

                        <select name="type" class="filter-select" id="typeFilter">
                            <option value="">All Types</option>
                            <option value="internal" {{ request('type') == 'internal' ? 'selected' : '' }}>Internal (PDF)
                            </option>
                            <option value="external" {{ request('type') == 'external' ? 'selected' : '' }}>External (Link)
                            </option>
                        </select>

                        <button type="button" class="action-btn edit-btn" onclick="resetFilters()">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                            </svg>
                            Reset
                        </button>
                    </div>
                </form>
            </div>

            <!-- Scroll Hint -->
            <div class="scroll-hint">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4" />
                </svg>
                Scroll horizontally to view more columns
            </div>

            <!-- Publications Table -->
            <div class="table-wrapper">
                @if ($publications->count() > 0)
                    <table class="publications-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Publication Details</th>
                                <th>Type</th>
                                <th>Category</th>
                                <th>Status</th>
                                <th>Date</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="publicationsTableBody">
                            @foreach ($publications as $publication)
                                <tr data-title="{{ strtolower($publication->title) }}"
                                    data-description="{{ strtolower($publication->description) }}"
                                    data-keywords="{{ strtolower($publication->news_keywords ?? '') }}"
                                    data-type="{{ $publication->is_external ? 'external' : 'internal' }}"
                                    data-category="{{ strtolower($publication->category?->name ?? '') }}"
                                    data-status="{{ strtolower($publication->status ?? '') }}">
                                    <td>{{ ($publications->currentPage() - 1) * $publications->perPage() + $loop->iteration }}
                                    </td>
                                    <td class="image-cell">
                                        @if ($publication->image_url)
                                            @php
                                                // Get image URL properly
                                                $imagePath = $publication->image_url;
                                                $imageUrl = null;

                                                if (filter_var($imagePath, FILTER_VALIDATE_URL)) {
                                                    $imageUrl = $imagePath;
                                                } else {
                                                    $imagePath = str_replace('storage/', '', $imagePath);
                                                    $fileExists = Storage::disk('public')->exists($imagePath);
                                                    $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                                                }
                                            @endphp

                                            @if ($imageUrl)
                                                <img src="{{ $imageUrl }}" alt="{{ $publication->title }}"
                                                    class="thumbnail" loading="lazy"
                                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                                                <div class="thumbnail-placeholder" style="display: none;">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @else
                                                <div class="thumbnail-placeholder">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="1"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                </div>
                                            @endif
                                        @else
                                            <div class="thumbnail-placeholder">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="title-text">{{ $publication->title }}</div>
                                        @if ($publication->description)
                                            <div class="description-text">{{ Str::limit($publication->description, 80) }}
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <span
                                            class="type-badge {{ $publication->is_external ? 'type-external' : 'type-internal' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $publication->is_external ? 'M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14' : 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z' }}" />
                                            </svg>
                                            {{ $publication->is_external ? 'External' : 'Internal' }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($publication->category)
                                            <span style="font-size: 0.875rem; color: var(--text-dark);">
                                                {{ $publication->category->name }}
                                            </span>
                                        @else
                                            <span
                                                style="font-size: 0.875rem; color: var(--text-muted);">Uncategorized</span>
                                        @endif
                                    </td>
                                    <td>
                                        <span class="status-badge status-{{ $publication->status }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                @switch($publication->status)
                                                    @case('published')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M5 13l4 4L19 7" />
                                                    @break

                                                    @case('draft')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M6 18L18 6M6 6l12 12" />
                                                    @break

                                                    @case('archived')
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                                    @break

                                                    @default
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                                @endswitch
                                            </svg>
                                            {{ ucfirst($publication->status) }}
                                        </span>
                                    </td>
                                    <td class="date-cell">
                                        @if ($publication->publication_date)
                                            {{ \Carbon\Carbon::parse($publication->publication_date)->format('M d, Y') }}
                                        @else
                                            {{ $publication->created_at->format('M d, Y') }}
                                        @endif
                                    </td>
                                    <td>
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.publications.edit', $publication) }}"
                                                class="action-btn edit-btn" title="Edit Publication">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.publications.destroy', $publication) }}"
                                                method="POST"
                                                onsubmit="return confirmDelete('{{ addslashes($publication->title) }}')"
                                                style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="action-btn delete-btn"
                                                    title="Delete Publication">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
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
                        <div class="empty-icon">📚</div>
                        <h3 class="empty-title">No Publications Found</h3>
                        <p class="empty-text">Get started by adding your first publication.</p>
                        <a href="{{ route('admin.publications.create') }}" class="add-new-btn"
                            style="display: inline-flex; width: auto;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add First Publication
                        </a>
                    </div>
                @endif
            </div>

            <!-- Pagination -->
            @if ($publications->hasPages())
                <div class="pagination">
                    {{-- Previous Page Link --}}
                    @if ($publications->onFirstPage())
                        <span class="pagination-link disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $publications->previousPageUrl() }}" class="pagination-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 19l-7-7 7-7" />
                            </svg>
                        </a>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($publications->getUrlRange(1, $publications->lastPage()) as $page => $url)
                        @if ($page == $publications->currentPage())
                            <span class="pagination-link active">{{ $page }}</span>
                        @elseif (
                            $page == 1 ||
                                $page == $publications->lastPage() ||
                                ($page >= $publications->currentPage() - 2 && $page <= $publications->currentPage() + 2))
                            <a href="{{ $url }}" class="pagination-link">{{ $page }}</a>
                        @elseif ($page == $publications->currentPage() - 3 || $page == $publications->currentPage() + 3)
                            <span class="pagination-link disabled">...</span>
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($publications->hasMorePages())
                        <a href="{{ $publications->nextPageUrl() }}" class="pagination-link">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    @else
                        <span class="pagination-link disabled">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </span>
                    @endif
                </div>

                <div class="pagination-info">
                    Showing {{ $publications->firstItem() }} to {{ $publications->lastItem() }} of
                    {{ $publications->total() }} publications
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
            const categoryFilter = document.getElementById('categoryFilter');
            const statusFilter = document.getElementById('statusFilter');
            const typeFilter = document.getElementById('typeFilter');
            const publicationRows = document.querySelectorAll('#publicationsTableBody tr');

            function filterPublicationRows() {
                const searchTerm = searchInput.value.toLowerCase();
                const categoryValue = categoryFilter.value;
                const statusValue = statusFilter.value;
                const typeValue = typeFilter.value;
                let visibleRows = 0;

                publicationRows.forEach(row => {
                    const title = row.getAttribute('data-title');
                    const description = row.getAttribute('data-description');
                    const keywords = row.getAttribute('data-keywords');
                    const category = row.getAttribute('data-category');
                    const type = row.getAttribute('data-type');
                    const status = row.getAttribute('data-status');

                    const matchesSearch = searchTerm === '' ||
                        title.includes(searchTerm) ||
                        (description && description.includes(searchTerm)) ||
                        (keywords && keywords.includes(searchTerm));

                    const matchesCategory = categoryValue === '' ||
                        category.includes(categoryValue.toLowerCase());

                    const matchesType = typeValue === '' || type === typeValue;
                    const matchesStatus = statusValue === '' || status === statusValue;

                    if (matchesSearch && matchesCategory && matchesType && matchesStatus) {
                        row.style.display = '';
                        visibleRows++;
                    } else {
                        row.style.display = 'none';
                    }
                });

                // Update row numbers
                let counter = 1;
                publicationRows.forEach(row => {
                    if (row.style.display !== 'none') {
                        const numberCell = row.querySelector('td:first-child');
                        if (numberCell) {
                            numberCell.textContent = counter++;
                        }
                    }
                });

                // Update counter in header
                const countInfo = document.querySelector('.count-info p');
                if (countInfo && publicationRows.length > 0) {
                    if (searchTerm || categoryValue || statusValue || typeValue) {
                        countInfo.textContent = `Showing ${visibleRows} filtered publications`;
                    } else {
                        countInfo.textContent = `Showing ${visibleRows} of ${publicationRows.length} publications`;
                    }
                }
            }

            // Reset filters function
            window.resetFilters = function() {
                searchInput.value = '';
                categoryFilter.value = '';
                statusFilter.value = '';
                typeFilter.value = '';
                filterPublicationRows();

                // Clear URL parameters
                const url = new URL(window.location);
                url.search = '';
                window.history.replaceState({}, '', url);
            };

            // Event listeners for filters
            searchInput.addEventListener('input', debounce(function() {
                filterPublicationRows();
            }, 300));

            categoryFilter.addEventListener('change', function() {
                filterPublicationRows();
                this.closest('form').submit();
            });

            statusFilter.addEventListener('change', function() {
                filterPublicationRows();
                this.closest('form').submit();
            });

            typeFilter.addEventListener('change', function() {
                filterPublicationRows();
                this.closest('form').submit();
            });

            // Initialize filter
            filterPublicationRows();

            // Debounce function for search input
            function debounce(func, wait) {
                let timeout;
                return function executedFunction(...args) {
                    const later = () => {
                        clearTimeout(timeout);
                        func(...args);
                    };
                    clearTimeout(timeout);
                    timeout = setTimeout(later, wait);
                };
            }

            // Auto-scroll hint visibility
            const tableWrapper = document.querySelector('.table-wrapper');
            const scrollHint = document.querySelector('.scroll-hint');

            if (tableWrapper && scrollHint) {
                function checkScrollable() {
                    if (tableWrapper.scrollWidth > tableWrapper.clientWidth) {
                        scrollHint.style.display = 'block';
                    } else {
                        scrollHint.style.display = 'none';
                    }
                }

                checkScrollable();
                window.addEventListener('resize', checkScrollable);
            }
        });
    </script>
@endsection
