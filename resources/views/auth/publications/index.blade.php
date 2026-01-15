@extends('auth.layouts.app')

@section('title', 'Manage Publications - CITIESLAB')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp
    <style>
        :root {
            --primary-color: #1D546C;
            --secondary-color: #1A3D64;
            --success-color: #22543D;
            --success-bg: #C6F6D5;
            --danger-color: #742A2A;
            --danger-bg: #FED7D7;
            --info-color: #2A4365;
            --info-bg: #BEE3F8;
            --warning-color: #744210;
            --warning-bg: #FEEBC8;
            --edit-color: #3182CE;
            --edit-hover: #2C6CB0;
            --delete-color: #F56565;
            --delete-hover: #E53E3E;
            --text-dark: #2D3748;
            --text-muted: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
            --bg-light: #F8FAFC;
        }

        .admin-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
        }

        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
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
            border-radius: 8px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
            font-size: 0.95rem;
            white-space: nowrap;
        }

        .btn-create:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 12px rgba(29, 84, 108, 0.2);
            color: white;
        }

        .btn-create:active {
            transform: translateY(0);
        }

        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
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

        .publications-table {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
            width: 100%;
            border-collapse: collapse;
        }

        .publications-table thead {
            background: var(--primary-color);
        }

        .publications-table th {
            color: white;
            padding: 1rem 1.5rem;
            font-weight: 600;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            text-align: left;
            white-space: nowrap;
        }

        .publications-table td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            transition: background-color 0.2s ease;
        }

        .publications-table tbody tr:hover {
            background-color: var(--hover-bg);
        }

        .publications-table tbody tr:last-child td {
            border-bottom: none;
        }

        /* Thumbnail Image Styles */
        .thumbnail-cell {
            width: 120px;
        }

        .thumbnail {
            width: 100px;
            height: 70px;
            border-radius: 6px;
            overflow: hidden;
            border: 1px solid var(--border-color);
            background: var(--bg-light);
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
            flex-direction: column;
            align-items: center;
            justify-content: center;
            background: var(--bg-light);
            border: 1px dashed var(--border-color);
            border-radius: 6px;
            color: var(--text-muted);
            font-size: 0.75rem;
            text-align: center;
            padding: 0.5rem;
        }

        .no-image div {
            font-size: 1.5rem;
            margin-bottom: 0.25rem;
        }

        .no-image small {
            font-size: 0.7rem;
            color: var(--text-muted);
        }

        .publication-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.375rem;
            line-height: 1.4;
            font-size: 1.05rem;
        }

        .publication-description {
            color: var(--text-muted);
            font-size: 0.875rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            margin: 0;
        }

        .badge-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
            align-items: center;
        }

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
        }

        .badge-pdf {
            background: var(--success-bg);
            color: var(--success-color);
            border-color: rgba(34, 84, 61, 0.2);
        }

        .badge-external {
            background: var(--info-bg);
            color: var(--info-color);
            border-color: rgba(42, 67, 101, 0.2);
        }

        .badge-featured {
            background: var(--warning-bg);
            color: var(--warning-color);
            border-color: rgba(116, 66, 16, 0.2);
        }

        .status-badge {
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
        }

        .status-badge.published {
            background: var(--success-bg);
            color: var(--success-color);
            border-color: rgba(34, 84, 61, 0.2);
        }

        .status-badge.draft {
            background: var(--warning-bg);
            color: var(--warning-color);
            border-color: rgba(116, 66, 16, 0.2);
        }

        .date-cell {
            color: var(--text-muted);
            font-size: 0.875rem;
            font-weight: 500;
            white-space: nowrap;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: flex-start;
        }

        .btn-action {
            width: 40px;
            height: 40px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            padding: 0;
            position: relative;
        }

        .btn-action::after {
            content: attr(title);
            position: absolute;
            bottom: -30px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--text-dark);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            white-space: nowrap;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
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
            width: 18px;
            height: 18px;
            stroke-width: 2;
        }

        .delete-form {
            display: inline;
            margin: 0;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-muted);
            background: var(--bg-light);
            border-radius: 0 0 12px 12px;
        }

        .empty-icon {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            opacity: 0.7;
            display: inline-block;
        }

        .empty-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }

        .empty-text {
            font-size: 1rem;
            max-width: 400px;
            margin: 0 auto;
            line-height: 1.6;
        }

        /* Search and Filters Styles */
        .search-filter-container {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--border-color);
        }

        .search-wrapper {
            flex: 1;
            min-width: 300px;
            position: relative;
        }

        .search-input {
            width: 100%;
            padding: 0.75rem 1rem 0.75rem 2.75rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background-color: white;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            width: 16px;
            height: 16px;
            color: var(--text-muted);
            pointer-events: none;
        }

        .clear-search {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.25rem;
            font-size: 1.25rem;
            line-height: 1;
            transition: all 0.3s ease;
            display: none;
        }

        .clear-search.show {
            display: block;
        }

        .clear-search:hover {
            color: var(--text-dark);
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
            transition: all 0.3s ease;
        }

        .filter-select:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        /* Pagination Styles */
        .pagination-container {
            display: flex;
            justify-content: center;
            padding: 1.5rem;
            border-top: 1px solid var(--border-color);
            background: white;
            border-radius: 0 0 12px 12px;
        }

        .pagination {
            display: flex;
            gap: 0.375rem;
            align-items: center;
        }

        .page-link {
            padding: 0.5rem 0.75rem;
            border-radius: 6px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            border: 1px solid var(--border-color);
            background: white;
            min-width: 40px;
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
            background: var(--bg-light);
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .admin-container {
                max-width: 95%;
            }

            .publications-table {
                display: block;
                overflow-x: auto;
            }
        }

        @media (max-width: 992px) {
            .publications-table {
                display: block;
            }

            .publications-table thead {
                display: none;
            }

            .publications-table tbody {
                display: block;
            }

            .publications-table tr {
                display: block;
                margin-bottom: 1rem;
                padding: 1.25rem;
                border: 1px solid var(--border-color);
                border-radius: 8px;
                background: white;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            }

            .publications-table td {
                display: block;
                padding: 0.75rem 0;
                border-bottom: 1px solid var(--border-color);
                text-align: left;
            }

            .publications-table td:last-child {
                border-bottom: none;
                padding-top: 1rem;
            }

            .publications-table td:before {
                content: attr(data-label);
                display: block;
                font-weight: 600;
                color: var(--text-dark);
                margin-bottom: 0.25rem;
                font-size: 0.85rem;
                text-transform: uppercase;
            }

            .thumbnail-cell {
                width: 100%;
                display: flex;
                justify-content: center;
                margin-bottom: 1rem;
            }

            .thumbnail,
            .no-image {
                width: 200px;
                height: 140px;
            }

            .badge-container:before {
                content: "Type";
            }

            .status-cell:before {
                content: "Status";
            }

            .date-cell:before {
                content: "Created";
            }

            .action-buttons:before {
                content: "Actions";
            }

            .action-buttons {
                justify-content: flex-start;
            }

            .badge-container {
                justify-content: flex-start;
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
                margin-bottom: 1.5rem;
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
            .filter-form {
                min-width: 100%;
                width: 100%;
            }

            .filter-select {
                width: 100%;
            }

            .publication-title {
                font-size: 1.15rem;
                margin-bottom: 0.5rem;
            }

            .publications-table tr {
                padding: 1rem;
            }

            .thumbnail,
            .no-image {
                width: 150px;
                height: 100px;
            }

            .empty-state {
                padding: 3rem 1.5rem;
            }

            .empty-title {
                font-size: 1.35rem;
            }
        }

        @media (max-width: 480px) {
            .admin-title {
                font-size: 1.5rem;
            }

            .publications-table tr {
                padding: 0.875rem;
            }

            .publication-title {
                font-size: 1.1rem;
            }

            .badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.65rem;
            }

            .status-badge {
                font-size: 0.7rem;
                padding: 0.3rem 0.65rem;
            }

            .btn-action {
                width: 44px;
                height: 44px;
                min-width: 44px;
                min-height: 44px;
            }

            .btn-create {
                min-height: 48px;
            }

            .btn-action::after {
                display: none;
            }

            .thumbnail,
            .no-image {
                width: 120px;
                height: 80px;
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

        /* Touch device optimizations */
        @media (hover: none) {

            .btn-create:hover,
            .btn-action:hover {
                transform: none;
                box-shadow: none;
            }

            .publications-table tbody tr:hover {
                background-color: transparent;
            }

            .publications-table tbody tr:active {
                background-color: var(--hover-bg);
            }
        }

        /* Print styles */
        @media print {

            .admin-header,
            .alert,
            .action-buttons,
            .btn-create,
            .search-filter-container,
            .pagination-container {
                display: none;
            }

            .publications-table {
                box-shadow: none;
                border: 1px solid #ddd;
            }

            .publications-table thead {
                background: #f5f5f5 !important;
                color: #000 !important;
            }
        }
    </style>

    <div class="admin-container">
        <!-- Header -->
        <div class="admin-header">
            <h1 class="admin-title">Publications Management</h1>
            <a href="{{ route('admin.publications.create') }}" class="btn-create">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Create New Publication
            </a>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Error Alert -->
        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Search and Filters -->
        <div class="search-filter-container">
            <!-- Single form untuk semua filter -->
            <form method="GET" action="{{ route('admin.publications.index') }}" id="filterForm"
                class="flex gap-2 w-full flex-wrap">
                <div class="search-wrapper">
                    <svg xmlns="http://www.w3.org/2000/svg" class="search-icon" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                    <input type="text" name="search" placeholder="Search publications by title..."
                        value="{{ request('search') }}" class="search-input" id="searchInput">
                    @if (request('search'))
                        <button type="button" class="clear-search show" id="clearSearchBtn">
                            ✕
                        </button>
                    @endif
                </div>

                <select name="type" class="filter-select" onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Types</option>
                    <option value="pdf" {{ request('type') == 'pdf' ? 'selected' : '' }}>PDF</option>
                    <option value="external" {{ request('type') == 'external' ? 'selected' : '' }}>External Link</option>
                </select>

                <select name="published_status" class="filter-select"
                    onchange="document.getElementById('filterForm').submit()">
                    <option value="">All Status</option>
                    <option value="published" {{ request('published_status') == 'published' ? 'selected' : '' }}>Published
                    </option>
                    <option value="draft" {{ request('published_status') == 'draft' ? 'selected' : '' }}>Draft</option>
                </select>

                <!-- Hidden submit button untuk form submission -->
                <button type="submit" style="display: none;"></button>
            </form>
        </div>

        <!-- Publications Table -->
        @if ($publications->count() > 0)
            <div class="table-responsive">
                <table class="publications-table">
                    <thead>
                        <tr>
                            <th width="120">Image</th>
                            <th>Publication</th>
                            <th width="150">Type</th>
                            <th width="120">Status</th>
                            <th width="150">Created</th>
                            <th width="140">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- <!-- Debug Section -->
                        <div style="background: #f8f9fa; padding: 10px; margin: 10px 0; border-left: 4px solid #dc3545;">
                            <strong>Debug Info:</strong><br>
                            @foreach ($publications as $pub)
                                @if ($pub->image_url)
                                    <div style="margin: 5px 0;">
                                        ID: {{ $pub->id }}<br>
                                        Image URL in DB: <code>{{ $pub->image_url }}</code><br>
                                        Storage URL: <code>{{ Storage::url($pub->image_url) }}</code><br>
                                        Full Path: <code>{{ storage_path('app/public/' . $pub->image_url) }}</code><br>
                                        File Exists:
                                        {{ file_exists(storage_path('app/public/' . $pub->image_url)) ? '✅ Yes' : '❌ No' }}<br>
                                        URL: <a href="{{ Storage::url($pub->image_url) }}" target="_blank">Open
                                            Image</a><br>
                                        <hr style="margin: 5px 0;">
                                    </div>
                                @endif
                            @endforeach
                        </div> --}}
                        @foreach ($publications as $publication)
                            <tr>
                                <!-- Kolom 1: Image -->
                                <td class="thumbnail-cell" data-label="Image">
                                    @if ($publication->image_url)
                                        @php
                                            // Clean up the URL - remove domain and 'storage/'
                                            $imagePath = $publication->image_url;

                                            // Jika mengandung URL lengkap, ekstrak path-nya
                                            if (
                                                str_contains($imagePath, 'http://') ||
                                                str_contains($imagePath, 'https://')
                                            ) {
                                                // Hapus domain dan 'storage/'
                                                $imagePath = str_replace(url('/storage/'), '', $imagePath);
                                                $imagePath = str_replace('storage/', '', $imagePath);

                                                // Cek apakah file ada di storage
                                                $fileExists = Storage::disk('public')->exists($imagePath);

                                                if ($fileExists) {
                                                    $imageUrl = Storage::url($imagePath);
                                                } else {
                                                    // Coba ekstrak hanya filename jika path kompleks
                                                    $filename = basename($imagePath);
                                                    $newPath = 'publications/images/' . $filename;
                                                    $fileExists = Storage::disk('public')->exists($newPath);
                                                    $imageUrl = $fileExists ? Storage::url($newPath) : null;
                                                }
                                            } else {
                                                // Jika sudah path relatif
                                                $fileExists = Storage::disk('public')->exists($imagePath);
                                                $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                                            }
                                        @endphp

                                        @if ($imageUrl)
                                            <div class="thumbnail">
                                                <img src="{{ $imageUrl }}" alt="{{ $publication->title }}"
                                                    loading="lazy"
                                                    onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjcwIiB2aWV3Qm94PSIwIDAgMTAwIDcwIiBmaWxsPSJub25lIiB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciPjxyZWN0IHdpZHRoPSIxMDAiIGhlaWdodD0iNzAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                                            </div>
                                        @else
                                            <div class="no-image">
                                                <div>⚠️</div>
                                                <small>Image Error</small>
                                            </div>
                                        @endif
                                    @else
                                        <div class="no-image">
                                            <div>
                                                @if ($publication->is_external)
                                                    🔗
                                                @else
                                                    📄
                                                @endif
                                            </div>
                                            <small>
                                                {{ $publication->is_external ? 'External' : 'PDF' }}
                                            </small>
                                        </div>
                                    @endif
                                </td>
                                <!-- Kolom 2: Publication Title & Description -->
                                <td data-label="Publication">
                                    <div class="publication-title">{{ $publication->title }}</div>
                                    @if ($publication->description)
                                        <div class="publication-description">
                                            {{ Str::limit($publication->description, 100) }}
                                        </div>
                                    @endif
                                </td>

                                <!-- Kolom 3: Publication Type Badges -->
                                <td class="badge-container" data-label="Type">
                                    @if ($publication->is_external)
                                        <span class="badge badge-external">External</span>
                                    @else
                                        <span class="badge badge-pdf">PDF</span>
                                    @endif
                                    @if ($publication->badge_text)
                                        <span class="badge badge-featured">{{ $publication->badge_text }}</span>
                                    @endif
                                </td>

                                <!-- Kolom 4: Status -->
                                <td class="status-cell" data-label="Status">
                                    <span class="status-badge {{ $publication->is_published ? 'published' : 'draft' }}">
                                        {{ $publication->is_published ? 'Published' : 'Draft' }}
                                    </span>
                                </td>

                                <!-- Kolom 5: Creation Date -->
                                <td class="date-cell" data-label="Created">
                                    {{ $publication->created_at->format('M d, Y') }}
                                </td>

                                <!-- Kolom 6: Action Buttons -->
                                <td data-label="Actions">
                                    <div class="action-buttons">
                                        <!-- Edit Button -->
                                        <a href="{{ route('admin.publications.edit', $publication) }}"
                                            class="btn-action btn-edit" title="Edit Publication">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                            </svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('admin.publications.destroy', $publication) }}"
                                            method="POST" class="delete-form" onsubmit="return confirmDelete()">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-action btn-delete"
                                                title="Delete Publication">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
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
            @if ($publications->hasPages())
                <div class="pagination-container">
                    <div class="pagination">
                        {{ $publications->appends(request()->query())->links() }}
                    </div>
                </div>
            @endif
        @else
            <!-- Empty State -->
            <div class="empty-state">
                <div class="empty-icon">📚</div>
                <h3 class="empty-title">No Publications Found</h3>
                @if (request()->has('search') || request()->has('type') || request()->has('status'))
                    <p class="empty-text">No publications match your search criteria. Try adjusting your filters.</p>
                    <a href="{{ route('admin.publications.index') }}" class="btn-create"
                        style="max-width: 200px; margin: 0 auto; background: var(--gray-600);">
                        Clear Filters
                    </a>
                @else
                    <p class="empty-text">Create your first publication to get started.</p>
                    <a href="{{ route('admin.publications.create') }}" class="btn-create"
                        style="max-width: 200px; margin: 0 auto;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none"
                            viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Create Publication
                    </a>
                @endif
            </div>
        @endif
    </div>

    <script>
        // Delete confirmation
        function confirmDelete() {
            return confirm('Are you sure you want to delete this publication?\nThis action cannot be undone.');
        }

        // Form submission dengan debounce untuk search
        document.addEventListener('DOMContentLoaded', function() {
            const filterForm = document.getElementById('filterForm');
            const searchInput = document.getElementById('searchInput');
            const clearSearchBtn = document.getElementById('clearSearchBtn');

            // Update clear button visibility
            function updateClearButton() {
                if (clearSearchBtn) {
                    if (searchInput.value.trim() !== '') {
                        clearSearchBtn.classList.add('show');
                    } else {
                        clearSearchBtn.classList.remove('show');
                    }
                }
            }

            // Auto-submit search on typing with debounce
            let searchTimeout;
            if (searchInput) {
                searchInput.addEventListener('input', function() {
                    clearTimeout(searchTimeout);
                    updateClearButton();

                    // Only auto-submit after 500ms of no typing
                    searchTimeout = setTimeout(() => {
                        filterForm.submit();
                    }, 500);
                });

                // Initial update of clear button
                updateClearButton();
            }

            // Clear search button functionality
            if (clearSearchBtn) {
                clearSearchBtn.addEventListener('click', function() {
                    searchInput.value = '';
                    updateClearButton();
                    filterForm.submit();
                });
            }

            // Loading state for delete buttons
            const deleteForms = document.querySelectorAll('.delete-form');
            deleteForms.forEach(form => {
                form.addEventListener('submit', function(e) {
                    const button = this.querySelector('.btn-delete');
                    const originalHTML = button.innerHTML;

                    // Show loading state
                    button.innerHTML = `
                        <svg class="animate-spin" width="16" height="16" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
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
                    }, 3000);
                });
            });

            // Add touch event support
            document.addEventListener('touchstart', function() {}, {
                passive: true
            });

            // Submit form on Enter key in search
            if (searchInput) {
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        filterForm.submit();
                    }
                });
            }
        });
    </script>

    <style>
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

        @media (max-width: 768px) {
            .btn-action {
                min-width: 44px;
                min-height: 44px;
            }

            .btn-create {
                min-height: 44px;
            }
        }
    </style>
@endsection
