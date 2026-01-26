@extends('auth.layouts.app')

@section('title', 'Category Management')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-success: #22543D;
            --color-success-bg: #C6F6D5;
            --color-danger: #742A2A;
            --color-danger-bg: #FED7D7;
            --color-warning: #7C2D12;
            --color-warning-bg: #FEEBC8;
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
            background: linear-gradient(135deg, var(--color-primary) 100%);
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
            border: 2px solid #38A169;
            color: #22543D;
        }

        .alert-info {
            background: rgba(66, 153, 225, 0.15);
            border: 2px solid #4299E1;
            color: #2A4365;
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

        /* ===== STATS CARDS ===== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 1.5rem;
            margin-bottom: 2rem;
        }

        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            border: 1px solid var(--color-border);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: var(--stat-color);
            border-radius: 5px 0 0 5px;
        }

        .stat-primary {
            --stat-color: var(--color-primary);
        }

        .stat-success {
            --stat-color: #38A169;
        }

        .stat-info {
            --stat-color: #4299E1;
        }

        .stat-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .stat-text h6 {
            font-size: 0.875rem;
            color: var(--color-medium);
            margin-bottom: 0.5rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .stat-text h3 {
            font-size: 2rem;
            font-weight: 700;
            color: var(--color-dark);
            margin: 0;
        }

        .stat-icon {
            width: 56px;
            height: 56px;
            border-radius: 12px;
            background: var(--stat-color);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        /* ===== TABLE STYLES ===== */
        .table-container {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 6px 25px var(--color-card-shadow);
        }

        .category-table {
            width: 100%;
            border-collapse: collapse;
        }

        .category-table thead {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        }

        .category-table th {
            padding: 1rem 1.5rem;
            text-align: left;
            color: white;
            font-weight: 600;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .category-table tbody tr {
            border-bottom: 1px solid var(--color-border);
            transition: background-color 0.2s ease;
        }

        .category-table tbody tr:hover {
            background-color: var(--color-hover-bg);
        }

        .category-table td {
            padding: 1.25rem 1.5rem;
            color: var(--color-medium);
            vertical-align: middle;
        }

        .category-table td:first-child {
            font-weight: 600;
            color: var(--color-dark);
        }

        /* ===== CATEGORY TREE STYLES ===== */
        .category-tree {
            background-color: var(--color-hover-bg);
        }

        .category-tree td:first-child {
            font-weight: normal;
            padding-left: 3rem;
        }

        /* ===== BADGES ===== */
        .type-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            background: var(--color-info-bg);
            color: var(--color-info);
            border: 1px solid rgba(66, 153, 225, 0.3);
            margin-left: 0.5rem;
        }

        .subcategory-badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 600;
            gap: 0.375rem;
            background: rgba(56, 161, 105, 0.15);
            color: #38A169;
            border: 1px solid rgba(56, 161, 105, 0.3);
        }

        .parent-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 8px;
            font-size: 0.75rem;
            font-weight: 600;
            background: var(--color-light);
            color: var(--color-dark);
            border: 1px solid var(--color-border);
        }

        /* ===== ACTION BUTTONS ===== */
        .header-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .add-new-btn {
            background: linear-gradient(135deg, var(--color-primary) 100%);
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

        .btn-group {
            display: flex;
            gap: 0.5rem;
        }

        /* ===== MODAL STYLES ===== */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.7);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 1rem;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--color-light);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-dark);
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--color-medium);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .modal-close:hover {
            background: var(--color-light);
            color: var(--color-dark);
        }

        .modal-body {
            margin-bottom: 1.5rem;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding-top: 1.5rem;
            border-top: 2px solid var(--color-light);
        }

        /* ===== BUTTONS ===== */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 0.875rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            min-width: 100px;
        }

        .btn-secondary {
            background: white;
            color: var(--color-dark);
            border: 2px solid var(--color-border);
        }

        .btn-secondary:hover {
            background: var(--color-light);
            border-color: var(--color-dark);
            transform: translateY(-2px);
        }

        .btn-danger {
            background: linear-gradient(135deg, #F56565 0%, #E53E3E 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(245, 101, 101, 0.3);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(245, 101, 101, 0.4);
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
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--color-dark);
        }

        .empty-text {
            font-size: 1rem;
            margin-bottom: 1.5rem;
            line-height: 1.5;
        }

        /* ===== CATEGORY ICONS ===== */
        .category-icon {
            color: var(--color-primary);
            margin-right: 0.75rem;
        }

        /* ===== RESPONSIVE DESIGN ===== */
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

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .header-actions {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .category-table {
                display: block;
                overflow-x: auto;
            }

            .category-table th,
            .category-table td {
                white-space: nowrap;
                padding: 0.75rem 1rem;
            }

            .modal-container {
                padding: 1.5rem;
                margin: 1rem;
            }

            .action-buttons {
                flex-direction: column;
            }

            .btn-group {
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

            .stat-card {
                padding: 1.25rem;
            }

            .stat-text h3 {
                font-size: 1.75rem;
            }

            .stat-icon {
                width: 48px;
                height: 48px;
            }

            .modal-footer {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }

        /* ===== ANIMATIONS ===== */
        .category-item {
            transition: all 0.3s ease;
        }

        .category-item:hover {
            transform: translateX(5px);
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
            <h1 class="page-title">Category Management</h1>
            <a href="{{ route('categories.create') }}" class="add-new-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Category
            </a>
        </div>

        <!-- Success Alert -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Categories Section -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    All Categories
                </h2>
            </div>

            <!-- Categories Table -->
            <div class="table-container">
                @if ($categories->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">📂</div>
                        <h3 class="empty-title">No Categories Found</h3>
                        <p class="empty-text">Get started by creating your first category</p>
                        <a href="{{ route('categories.create') }}" class="add-new-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Create First Category
                        </a>
                    </div>
                @else
                    <table class="category-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Category Name</th>
                                <th>Type</th>
                                <th>Parent</th>
                                <th>Sub Categories</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $mainCategoryIndex = 0;
                            @endphp
                            @foreach ($categories->where('parent_id', null) as $category)
                                @php $mainCategoryIndex++; @endphp
                                <!-- Main Category -->
                                <tr class="category-item fade-in" data-id="{{ $category->id }}" data-type="main">
                                    <td>{{ $mainCategoryIndex }}</td>
                                    <td>
                                        <strong>
                                            <svg xmlns="http://www.w3.org/2000/svg" class="category-icon h-5 w-5"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                                            </svg>
                                            {{ $category->name }}
                                        </strong>
                                    </td>
                                    <td>
                                        <span class="type-badge">{{ $category->type }}</span>
                                    </td>
                                    <td>
                                        <span class="text-muted">-</span>
                                    </td>
                                    <td>
                                        @if ($category->children->count() > 0)
                                            <span class="subcategory-badge" data-count="{{ $category->children->count() }}">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M5 13l4 4L19 7" />
                                                </svg>
                                                {{ $category->children->count() }} sub
                                            </span>
                                        @else
                                            <span class="text-muted" style="font-size: 0.875rem;">None</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group">
                                            <a href="{{ route('categories.edit', ['type' => $category->type, 'category' => $category->id]) }}"
                                                class="action-btn edit-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </a>
                                            @if (
                                                $category->news->count() == 0 &&
                                                    $category->events->count() == 0 &&
                                                    $category->publications->count() == 0 &&
                                                    $category->galleries->count() == 0)
                                                <form
                                                    action="{{ route('categories.destroy', ['type' => $category->type, 'category' => $category->id]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn delete-btn">
                                                        Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-danger small">
                                                    In use
                                                    @php
                                                        $total =
                                                            $category->news->count() +
                                                            $category->events->count() +
                                                            $category->publications->count() +
                                                            $category->galleries->count();
                                                    @endphp
                                                    ({{ $total }})
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>

                                <!-- Sub Categories -->
                                @foreach ($category->children as $child)
                                    <tr class="category-tree category-item fade-in" data-id="{{ $child->id }}"
                                        data-type="sub" data-parent-id="{{ $category->id }}">
                                        <td></td>
                                        <td>
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                class="h-4 w-4 inline mr-2 text-gray-400" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M9 5l7 7-7 7" />
                                            </svg>
                                            {{ $child->name }}
                                        </td>
                                        <td>
                                            <span class="type-badge">{{ $child->type }}</span>
                                        </td>
                                        <td>
                                            <span class="parent-badge">{{ $category->name }}</span>
                                        </td>
                                        <td>
                                            <span class="text-muted" style="font-size: 0.875rem;">-</span>
                                        </td>
                                        <td>
                                            <div class="btn-group">
                                                <a href="{{ route('categories.edit', ['type' => $child->type, 'category' => $child->id]) }}"
                                                    class="action-btn edit-btn">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    Edit
                                                </a>
                                            @if (
                                                $category->news->count() == 0 &&
                                                    $category->events->count() == 0 &&
                                                    $category->publications->count() == 0 &&
                                                    $category->galleries->count() == 0)
                                                <form
                                                    action="{{ route('categories.destroy', ['type' => $child->type, 'category' => $child->id]) }}"
                                                    method="POST"
                                                    onsubmit="return confirm('Are you sure you want to delete this category?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="action-btn delete-btn">
                                                        Delete
                                                    </button>
                                                </form>
                                            @else
                                                <span class="text-danger small">
                                                    In use
                                                    @php
                                                        $total =
                                                            $category->news->count() +
                                                            $category->events->count() +
                                                            $category->publications->count() +
                                                            $category->galleries->count();
                                                    @endphp
                                                    ({{ $total }})
                                                </span>
                                            @endif
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

        <!-- Info Card -->
        <div class="alert alert-info" style="margin-top: 2rem;">
            <div style="display: flex; align-items: flex-start; gap: 1rem;">
                <div style="flex-shrink: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <div>
                    <h5 style="font-size: 1.125rem; font-weight: 600; color: var(--color-info); margin-bottom: 0.5rem;">
                        About Categories
                    </h5>
                    <p style="margin: 0; color: var(--color-info); line-height: 1.6;">
                        Categories help organize your content by topics and types. Main categories can have sub-categories
                        for better organization. Each category can be assigned to specific content types like News,
                        Publications, Events, etc.
                    </p>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal (Satu modal untuk semua) -->
    <div class="modal-overlay" id="deleteModal">
        <div class="modal-container">
            <div class="modal-header">
                <h5 class="modal-title" id="deleteModalTitle">Delete Category</h5>
                <button type="button" class="modal-close" onclick="closeModal()">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
            <div class="modal-body">
                <p id="deleteModalText">Are you sure you want to delete <strong id="categoryName"></strong>?</p>
                <p id="parentInfo" class="text-muted" style="display: none;"></p>
                <div id="warningSection" style="display: none;">
                    <div
                        style="background: rgba(245, 158, 11, 0.1); padding: 1rem; border-radius: 8px; border: 1px solid rgba(245, 158, 11, 0.3); margin-top: 1rem;">
                        <div
                            style="display: flex; align-items: center; gap: 0.5rem; color: #D97706; font-weight: 600; margin-bottom: 0.5rem;">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            Warning
                        </div>
                        <p style="margin: 0; font-size: 0.875rem; color: #7C2D12;" id="warningText"></p>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeModal()">
                    Cancel
                </button>
                <form id="deleteForm" method="POST" action="">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        Delete
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        // Variable untuk menyimpan data modal
        let currentCategoryId = null;
        let currentCategoryName = '';
        let isMainCategory = false;
        let hasChildren = false;
        let parentName = '';

        // Function to show delete modal
        function showDeleteModal(id, name, isMain = false, childCount = 0, parent = '') {
            currentCategoryId = id;
            currentCategoryName = name;
            isMainCategory = isMain;
            hasChildren = childCount > 0;
            parentName = parent;

            // Update modal content
            document.getElementById('categoryName').textContent = name;
            document.getElementById('deleteModalTitle').textContent = isMain ? 'Delete Main Category' :
                'Delete Sub Category';

            // Show/hide parent info
            const parentInfo = document.getElementById('parentInfo');
            if (parent && !isMain) {
                parentInfo.textContent = `Parent: ${parent}`;
                parentInfo.style.display = 'block';
            } else {
                parentInfo.style.display = 'none';
            }

            // Show/hide warning section
            const warningSection = document.getElementById('warningSection');
            const warningText = document.getElementById('warningText');

            if (isMain && hasChildren) {
                warningText.textContent = `This category has ${childCount} sub-categories. They will also be deleted.`;
                warningSection.style.display = 'block';
            } else {
                warningSection.style.display = 'none';
            }

            // Update form action
            document.getElementById('deleteForm').action = `/categories/${id}`;

            // Show modal
            document.getElementById('deleteModal').classList.add('active');
            document.body.style.overflow = 'hidden';

            // Add event listener untuk klik di luar modal
            const modal = document.getElementById('deleteModal');
            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });

            // Add escape key listener
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeModal();
                }
            });
        }

        // Function to close modal
        function closeModal() {
            document.getElementById('deleteModal').classList.remove('active');
            document.body.style.overflow = 'auto';

            // Reset variables
            currentCategoryId = null;
            currentCategoryName = '';
            isMainCategory = false;
            hasChildren = false;
            parentName = '';

            // Remove event listeners
            const modal = document.getElementById('deleteModal');
            const newModal = modal.cloneNode(true);
            modal.parentNode.replaceChild(newModal, modal);
        }

        // Confirm form submission
        document.getElementById('deleteForm').addEventListener('submit', function(e) {
            if (!confirm(`Are you sure you want to permanently delete "${currentCategoryName}"?`)) {
                e.preventDefault();
                return false;
            }

            // Show loading state
            const submitBtn = this.querySelector('button[type="submit"]');
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<div class="loading"></div> Deleting...';
            submitBtn.disabled = true;

            // Reset button after 5 seconds (fallback)
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 5000);

            return true;
        });

        // Initialize animations
        document.addEventListener('DOMContentLoaded', function() {
            // Fade in animation for table rows
            const rows = document.querySelectorAll('.fade-in');
            rows.forEach((row, index) => {
                row.style.animationDelay = `${index * 0.05}s`;
            });

            // Add animation for modal
            const modal = document.getElementById('deleteModal');
            modal.style.display = 'none';
        });

        // Fallback delete confirmation untuk form yang tidak menggunakan modal
        document.querySelectorAll('form[method="POST"]').forEach(form => {
            const deleteInput = form.querySelector('input[name="_method"][value="DELETE"]');
            if (deleteInput && !form.id === 'deleteForm') {
                form.addEventListener('submit', function(e) {
                    const row = this.closest('tr');
                    const categoryName = row?.querySelector('td:nth-child(2) strong, td:nth-child(2)')
                        ?.textContent?.trim() || 'this category';
                    if (!confirm(
                            `Are you sure you want to delete ${categoryName}?\nThis action cannot be undone.`
                        )) {
                        e.preventDefault();
                    }
                });
            }
        });
    </script>
@endsection
