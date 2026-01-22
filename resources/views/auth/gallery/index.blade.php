@extends('auth.layouts.app')

@section('title', 'Gallery Management')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-success: #38a169;
            --color-success-bg: #C6F6D5;
            --color-danger: #e53e3e;
            --color-danger-bg: #FED7D7;
            --color-info: #2A4365;
            --color-info-bg: #BEE3F8;
            --color-edit: #3182CE;
            --color-edit-hover: #2C6CB0;
            --color-delete: #F56565;
            --color-delete-hover: #E53E3E;
            --color-dark: #2D3748;
            --color-medium: #4A5568;
            --color-light: #F7FAFC;
            --color-border: #E2E8F0;
            --color-hover-bg: #F7FAFC;
            --color-card-shadow: rgba(0, 0, 0, 0.08);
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
            border-bottom: 2px solid var(--color-primary);
        }

        .page-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-primary);
        }

        /* ===== CARD STYLES ===== */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 6px 25px var(--color-card-shadow);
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
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 5px 0 0 5px;
        }

        .section-header {
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--color-light);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 28px;
            height: 28px;
            color: var(--color-primary);
        }

        /* ===== ALERTS ===== */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.15);
            border: 2px solid var(--color-success);
            color: var(--color-success);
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

        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 25px var(--color-card-shadow);
        }

        .gallery-table {
            width: 100%;
            border-collapse: collapse;
        }

        .gallery-table thead {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        }

        .gallery-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .gallery-table tbody tr {
            border-bottom: 1px solid var(--color-border);
            transition: background-color 0.2s ease;
        }

        .gallery-table tbody tr:hover {
            background-color: var(--color-hover-bg);
        }

        .gallery-table td {
            padding: 1.25rem 1.5rem;
            color: var(--color-medium);
            vertical-align: middle;
        }

        .gallery-table td:first-child {
            font-weight: 600;
            color: var(--color-dark);
        }

        /* ===== TABLE CELLS ===== */
        .image-cell {
            width: 80px;
        }

        .thumbnail {
            width: 60px;
            height: 60px;
            object-fit: cover;
            border-radius: 8px;
            border: 2px solid var(--color-border);
            background: var(--color-light);
        }

        .category-cell {
            width: 150px;
        }

        .category-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
            background: rgba(66, 153, 225, 0.15);
            color: var(--color-info);
            border: 1px solid rgba(66, 153, 225, 0.3);
        }

        .no-category {
            color: var(--color-medium);
            font-size: 0.875rem;
            font-style: italic;
        }

        .keywords-cell {
            max-width: 200px;
        }

        .keywords-container {
            display: flex;
            flex-wrap: wrap;
            gap: 0.25rem;
        }

        .keyword-badge {
            display: inline-block;
            padding: 0.125rem 0.5rem;
            border-radius: 12px;
            font-size: 0.7rem;
            background: var(--color-light);
            color: var(--color-medium);
            border: 1px solid var(--color-border);
        }

        .status-cell {
            width: 120px;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
        }

        .status-active {
            background: rgba(34, 197, 94, 0.15);
            color: #16a34a;
            border: 1px solid rgba(34, 197, 94, 0.3);
        }

        .status-inactive {
            background: rgba(239, 68, 68, 0.15);
            color: #dc2626;
            border: 1px solid rgba(239, 68, 68, 0.3);
        }

        .actions-cell {
            width: 180px;
        }

        /* ===== ACTION BUTTONS ===== */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .add-new-btn {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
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
            color: white;
            text-decoration: none;
        }

        .action-buttons {
            display: flex;
            gap: 0.5rem;
        }

        .action-btn {
            padding: 0.5rem 0.75rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
            text-decoration: none;
        }

        .edit-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border: 1px solid rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background: #3b82f6;
            color: white;
            text-decoration: none;
        }

        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
            text-decoration: none;
        }

        /* ===== EMPTY STATE ===== */
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--color-medium);
        }

        .empty-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            opacity: 0.5;
        }

        .empty-title {
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--color-dark);
        }

        .empty-text {
            font-size: 0.95rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        /* ===== FILTER SECTION ===== */
        .filter-section {
            display: flex;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding: 1rem;
            background: var(--color-light);
            border-radius: 12px;
            border: 1px solid var(--color-border);
        }

        .filter-group {
            flex: 1;
        }

        .filter-label {
            display: block;
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-dark);
        }

        .filter-select {
            width: 100%;
            padding: 0.5rem 1rem;
            border: 2px solid var(--color-border);
            border-radius: 8px;
            font-size: 0.875rem;
            background: white;
        }

        /* ===== FILE INFO ===== */
        .file-info {
            font-size: 0.75rem;
            color: var(--color-medium);
            margin-top: 0.25rem;
        }

        /* ===== RESPONSIVE ===== */
        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .header-actions {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .filter-section {
                flex-direction: column;
            }

            .gallery-table {
                display: block;
                overflow-x: auto;
            }

            .gallery-table th,
            .gallery-table td {
                white-space: nowrap;
                padding: 0.75rem 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.25rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .section-title {
                font-size: 1.25rem;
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

        .fade-in {
            animation: fadeIn 0.5s ease;
        }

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
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Gallery Management</h1>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success fade-in">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Gallery Items Section -->
        <div class="section-card fade-in">
            <div class="section-header">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Gallery Items
                </h2>
            </div>

            <!-- Filter Section -->
            <div class="filter-section">
                <div class="filter-group">
                    <label class="filter-label">Filter by Category</label>
                    <select class="filter-select" id="categoryFilter">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Filter by Status</label>
                    <select class="filter-select" id="statusFilter">
                        <option value="">All Status</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>
            </div>

            <div class="header-actions">
                <div>
                    <h3 style="font-size: 1.25rem; font-weight: 600; color: var(--color-dark); margin-bottom: 0.5rem;">
                        Gallery Items
                    </h3>
                    <p style="color: var(--color-medium); margin: 0;">
                        {{ count($galleryItems) }} items total
                        • {{ $galleryItems->where('is_active', true)->count() }} active
                        • {{ $galleryItems->where('is_active', false)->count() }} inactive
                    </p>
                </div>
                <a href="{{ route('admin.gallery.create') }}" class="add-new-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add New Item
                </a>
            </div>

            <!-- Gallery Table -->
            <div class="table-container">
                @if (count($galleryItems) > 0)
                    <table class="gallery-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Image</th>
                                <th>Title & Subtitle</th>
                                <th>Category</th>
                                <th>Keywords</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($galleryItems as $item)
                                <tr class="gallery-item fade-in" 
                                    data-category="{{ $item->category_id }}" 
                                    data-status="{{ $item->is_active ? 'active' : 'inactive' }}">
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="image-cell">
                                        @if ($item->image_url)
                                            <img src="{{ asset('storage/' . $item->image_url) }}" 
                                                 alt="{{ $item->alt_text ?? $item->title }}"
                                                 class="thumbnail"
                                                 title="{{ $item->description ?? $item->title }}">
                                        @else
                                            <div class="thumbnail flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-gray-400"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                            </div>
                                        @endif
                                    </td>
                                    <td>
                                        <div style="font-weight: 600; color: var(--color-dark); margin-bottom: 0.25rem;">
                                            {{ $item->title }}
                                        </div>
                                        @if($item->subtitle)
                                            <div style="font-size: 0.875rem; color: var(--color-medium);">
                                                {{ Str::limit($item->subtitle, 50) }}
                                            </div>
                                        @endif
                                        @if($item->image_name)
                                            <div class="file-info">
                                                File: {{ $item->image_name }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="category-cell">
                                        @if ($item->category)
                                            <span class="category-badge">
                                                {{ $item->category->name }}
                                            </span>
                                        @else
                                            <span class="no-category">No category</span>
                                        @endif
                                    </td>
                                    <td class="keywords-cell">
                                        @if($item->image_keywords)
                                            <div class="keywords-container">
                                                @foreach(explode(',', $item->image_keywords) as $keyword)
                                                    @if(trim($keyword))
                                                        <span class="keyword-badge">{{ trim($keyword) }}</span>
                                                    @endif
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="no-category">No keywords</span>
                                        @endif
                                    </td>
                                    <td class="status-cell">
                                        <span class="status-badge {{ $item->is_active ? 'status-active' : 'status-inactive' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $item->is_active ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}" />
                                            </svg>
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="actions-cell">
                                        <div class="action-buttons">
                                            <a href="{{ route('admin.gallery.edit', $item->id) }}"
                                                class="action-btn edit-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.gallery.destroy', $item->id) }}" method="POST"
                                                class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        class="action-btn delete-btn"
                                                        onclick="return confirm('Are you sure you want to delete {{ $item->title }}?')">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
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
                        <div class="empty-icon">🖼️</div>
                        <h3 class="empty-title">No Gallery Items Yet</h3>
                        <p class="empty-text">Start by adding your first gallery item</p>
                        <a href="{{ route('admin.gallery.create') }}" class="add-new-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add First Item
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Filter functionality
            const categoryFilter = document.getElementById('categoryFilter');
            const statusFilter = document.getElementById('statusFilter');
            const galleryItems = document.querySelectorAll('.gallery-item');
            
            function applyFilters() {
                const selectedCategory = categoryFilter.value;
                const selectedStatus = statusFilter.value;
                
                galleryItems.forEach(item => {
                    const itemCategory = item.getAttribute('data-category');
                    const itemStatus = item.getAttribute('data-status');
                    
                    let showItem = true;
                    
                    // Apply category filter
                    if (selectedCategory && itemCategory !== selectedCategory) {
                        showItem = false;
                    }
                    
                    // Apply status filter
                    if (selectedStatus && itemStatus !== selectedStatus) {
                        showItem = false;
                    }
                    
                    // Show/hide item
                    if (showItem) {
                        item.style.display = '';
                        item.classList.add('fade-in');
                    } else {
                        item.style.display = 'none';
                        item.classList.remove('fade-in');
                    }
                });
            }
            
            // Add event listeners to filters
            categoryFilter.addEventListener('change', applyFilters);
            statusFilter.addEventListener('change', applyFilters);
            
            // Delete confirmation
            document.querySelectorAll('.delete-btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (!confirm('Are you sure you want to delete this item?')) {
                        e.preventDefault();
                    }
                });
            });
            
            // Animate rows on load
            galleryItems.forEach((item, index) => {
                item.style.animationDelay = `${index * 0.05}s`;
            });
        });
    </script>
@endsection