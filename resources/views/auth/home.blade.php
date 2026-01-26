@extends('auth.layouts.app')

@section('title', 'Home Page Content Management')

@section('content')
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
        }

        /* Cards */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            transition: all 0.3s ease;
             position: relative;
            overflow: hidden;
        }

        .section-card:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
            transform: translateY(-3px);
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 5px;
            height: 100%;
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            border-radius: 5px 0 0 5px;
        }

        /* Hero Slider List */
        .hero-slider-list {
            display: grid;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .hero-slider-item {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            position: relative;
        }

        .hero-slider-item:hover {
            border-color: var(--primary-color);
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.1);
            transform: translateY(-2px);
        }

        .hero-slider-item.active {
            border-color: var(--success-color);
            background: rgba(56, 161, 105, 0.05);
        }

        .hero-slider-item.inactive {
            border-color: var(--danger-color);
            background: rgba(229, 62, 62, 0.05);
        }

        .slide-image-preview {
            width: 200px;
            height: 120px;
            border-radius: 8px;
            overflow: hidden;
            flex-shrink: 0;
        }

        .slide-image-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .slide-info {
            flex: 1;
        }

        .slide-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .slide-desc {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.5;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .slide-meta {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 0.75rem;
            font-size: 0.875rem;
        }

        .slide-order {
            color: var(--primary-color);
            font-weight: 600;
            padding: 0.25rem 0.75rem;
            background: rgba(29, 84, 108, 0.1);
            border-radius: 20px;
        }

        .slide-status {
            padding: 0.25rem 0.75rem;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.85rem;
        }

        .status-active {
            background: rgba(56, 161, 105, 0.15);
            color: var(--success-color);
        }

        .status-inactive {
            background: rgba(229, 62, 62, 0.15);
            color: var(--danger-color);
        }

        .slide-actions {
            display: flex;
            gap: 0.75rem;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 80px;
            justify-content: center;
        }

        .action-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .edit-btn {
            background: rgba(49, 130, 206, 0.1);
            color: var(--edit-color);
            border: 1px solid rgba(49, 130, 206, 0.2);
        }

        .edit-btn:hover:not(:disabled) {
            background: var(--edit-color);
            color: white;
        }

        .delete-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--delete-color);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }

        .delete-btn:hover:not(:disabled) {
            background: var(--delete-color);
            color: white;
        }

        .toggle-btn {
            background: rgba(29, 84, 108, 0.1);
            color: var(--primary-color);
            border: 1px solid rgba(29, 84, 108, 0.2);
        }

        .toggle-btn:hover:not(:disabled) {
            background: var(--primary-color);
            color: white;
        }

        /* Modal Styles */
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
            padding: 20px;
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

        .modal-content {
            background: white;
            border-radius: 16px;
            width: 100%;
            max-width: 800px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            padding: 1.5rem 2rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-close {
            background: none;
            border: none;
            color: var(--text-muted);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: var(--danger-color);
            background: rgba(229, 62, 62, 0.1);
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
        }

        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .image-preview-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            margin-top: 1rem;
            background: #f7fafc;
            min-height: 200px;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 2px dashed var(--border-color);
        }

        .image-preview {
            width: 100%;
            height: auto;
            max-height: 300px;
            object-fit: contain;
        }

        .file-input-container {
            position: relative;
            margin-top: 1rem;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 10;
        }

        .file-label {
            display: block;
            padding: 2rem;
            border: 2px dashed #CBD5E0;
            border-radius: 12px;
            text-align: center;
            background: var(--hover-bg);
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .file-label:hover {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.05);
        }

        /* Buttons */
        .add-btn {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            border: none;
            padding: 0.875rem 1.75rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
        }

        .btn {
            padding: 0.875rem 2rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            min-width: 120px;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid var(--border-color);
        }

        .btn-cancel:hover:not(:disabled) {
            background: var(--hover-bg);
        }

        .btn-save {
            background: var(--primary-color);
            color: white;
        }

        .btn-save:hover:not(:disabled) {
            background: var(--secondary-color);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-muted);
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 1.5rem;
            color: var(--border-color);
        }

        /* Alert */
        .alert {
            padding: 1rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .alert-success {
            background: var(--success-bg);
            color: var(--success-color);
            border: 2px solid var(--success-color);
        }

        .alert-error {
            background: var(--danger-bg);
            color: var(--danger-color);
            border: 2px solid var(--danger-color);
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            color: white;
            z-index: 99999;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            transform: translateX(120%);
            transition: transform 0.3s ease;
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification-success {
            background: var(--success-color);
        }

        .notification-error {
            background: var(--danger-color);
        }

        /* Loading */
        .loading {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-slider-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .slide-image-preview {
                width: 100%;
                height: 150px;
            }

            .slide-actions {
                width: 100%;
                justify-content: space-between;
            }

            .grid-2 {
                grid-template-columns: 1fr;
            }

            .modal-content {
                width: 95%;
                margin: 1rem;
            }

            .modal-body {
                padding: 1.5rem;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .modal-content {
                width: 100%;
                height: 100%;
                border-radius: 0;
                max-height: 100vh;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Home Page Content</h1>
            <button type="button" id="add-hero-slide-btn" class="add-btn">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Add New Slide
            </button>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                {{ session('error') }}
            </div>
        @endif

        <!-- Hero Slider Section -->
        <div class="section-card">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                Hero Slider
                <span class="text-sm font-normal text-gray-600 ml-2">({{ count($heroSlides ?? []) }} slides)</span>
            </h2>

            <div class="hero-slider-list" id="hero-slides-list">
                @forelse ($heroSlides as $slide)
                    <div class="hero-slider-item {{ $slide->is_active ? 'active' : 'inactive' }}"
                        data-id="{{ $slide->id }}">
                        <div class="slide-image-preview">
                            @if ($slide->image_url)
                                <img src="{{ asset('storage/' . $slide->image_url) }}" alt="{{ $slide->title }}">
                            @else
                                <div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                </div>
                            @endif
                        </div>

                        <div class="slide-info">
                            <div class="slide-title">{{ $slide->title ?: 'Untitled Slide' }}</div>
                            <div class="slide-desc">{{ $slide->description ?: 'No description' }}</div>
                            <div class="slide-meta">
                                <span class="slide-order">Slide {{ $slide->order }}</span>
                                <span class="slide-status {{ $slide->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $slide->is_active ? 'Active' : 'Inactive' }}
                                </span>
                                <span class="text-gray-500 text-sm">
                                    {{ $slide->created_at->format('M d, Y') }}
                                </span>
                            </div>
                        </div>

                        <div class="slide-actions">
                            <button type="button" class="action-btn edit-btn edit-slide-btn"
                                data-id="{{ $slide->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                Edit
                            </button>

                            <button type="button" class="action-btn toggle-btn toggle-slide-btn"
                                data-id="{{ $slide->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                Toggle
                            </button>

                            <button type="button" class="action-btn delete-btn delete-slide-btn"
                                data-id="{{ $slide->id }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                                Delete
                            </button>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">No slides yet</h3>
                        <p class="text-gray-600 mb-4">Add your first hero slider slide to get started.</p>
                        <button type="button" id="add-first-slide-btn" class="add-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v16m8-8H4" />
                            </svg>
                            Add First Slide
                        </button>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Features Section -->
        <div class="section-card">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                Features Section
                <span class="text-sm font-normal text-gray-600 ml-2">({{ count($features ?? []) }} features)</span>
            </h2>

            <form id="features-form" method="POST" action="{{ route('admin.home.update') }}">
                @csrf
                @method('PUT')

                <div class="grid-2">
                    @foreach ($features as $feature)
                        <div class="hero-slider-item feature-item" data-id="{{ $feature->id }}">
                            <div class="slide-info">
                                <input type="hidden" name="features[{{ $feature->id }}][id]"
                                    value="{{ $feature->id }}">

                                <div class="form-group">
                                    <label class="form-label">Title</label>
                                    <input type="text" name="features[{{ $feature->id }}][title]"
                                        value="{{ old('features.' . $feature->id . '.title', $feature->title) }}"
                                        class="form-control">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">Description</label>
                                    <textarea name="features[{{ $feature->id }}][description]" class="form-control textarea" rows="3">{{ old('features.' . $feature->id . '.description', $feature->description) }}</textarea>
                                </div>

                                <div class="slide-meta">
                                    <span
                                        class="slide-status {{ $feature->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $feature->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </div>
                            </div>

                            <div class="slide-actions">
                                <button type="button" class="action-btn toggle-btn toggle-slide-btn"
                                    data-id="{{ $feature->id }}">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                </svg>
                                    Toggle
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end mt-6">
                    <button type="submit" class="btn btn-save" id="save-features-btn">
                        Save Features
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Hero Slide Modal -->
    <div id="edit-slide-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">
                     <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span>Edit Hero Slide</span>
                </h3>
                <button type="button" class="modal-close close-edit-modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="edit-slide-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <input type="hidden" id="edit-slide-id" name="id">

                    <div class="grid-2">
                        <div class="space-y-4">
                            <div class="form-group">
                                <label class="form-label required" for="edit-title">Title</label>
                                <input type="text" id="edit-title" name="title" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="edit-description">Description</label>
                                <textarea id="edit-description" name="description" class="form-control textarea" rows="4" required></textarea>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="flex items-center space-x-4 mt-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="is_active" value="1" class="mr-2">
                                        <span>Active</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="is_active" value="0" class="mr-2">
                                        <span>Inactive</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="form-group">
                                <label class="form-label">Current Image</label>
                                <div class="image-preview-container" id="current-image-container">
                                    <div class="text-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p>Loading image...</p>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="edit-image">Change Image (Optional)</label>
                                <div class="file-input-container">
                                    <input type="file" id="edit-image" name="image" accept="image/*"
                                        class="file-input">
                                    <label for="edit-image" class="file-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        <span>Click to upload or drag and drop</span>
                                        <span class="text-sm text-gray-500 mt-1">PNG, JPG, WEBP up to 2MB</span>
                                    </label>
                                </div>
                                <p class="text-sm text-gray-600 mt-2">
                                    Recommended size: 1920x600px, landscape orientation
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel close-edit-modal">Cancel</button>
                    <button type="submit" class="btn btn-save" id="save-changes-btn">
                        Save Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Add Hero Slide Modal -->
    <div id="add-slide-modal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title">Add New Hero Slide</h3>
                <button type="button" class="modal-close close-add-modal">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="add-slide-form" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="grid-2">
                        <div class="space-y-4">
                            <div class="form-group">
                                <label class="form-label required" for="add-title">Title</label>
                                <input type="text" id="add-title" name="title" class="form-control" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label required" for="add-description">Description</label>
                                <textarea id="add-description" name="description" class="form-control textarea" rows="4" required></textarea>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Status</label>
                                <div class="flex items-center space-x-4 mt-2">
                                    <label class="flex items-center">
                                        <input type="radio" name="is_active" value="1" class="mr-2" checked>
                                        <span>Active</span>
                                    </label>
                                    <label class="flex items-center">
                                        <input type="radio" name="is_active" value="0" class="mr-2">
                                        <span>Inactive</span>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="form-group">
                                <label class="form-label required" for="add-image">Image</label>
                                <div class="file-input-container">
                                    <input type="file" id="add-image" name="image" accept="image/*"
                                        class="file-input" required>
                                    <label for="add-image" class="file-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 text-gray-400"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        <span>Click to upload or drag and drop</span>
                                        <span class="text-sm text-gray-500 mt-1">PNG, JPG, WEBP up to 2MB</span>
                                    </label>
                                </div>
                                <p class="text-sm text-gray-600 mt-2">
                                    Recommended size: 1920x600px, landscape orientation
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancel close-add-modal">Cancel</button>
                    <button type="submit" class="btn btn-save" id="save-new-slide-btn">
                        Add Slide
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Home page loaded');

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Modal Elements
            const editModal = document.getElementById('edit-slide-modal');
            const addModal = document.getElementById('add-slide-modal');
            const editForm = document.getElementById('edit-slide-form');
            const addForm = document.getElementById('add-slide-form');
            const featuresForm = document.getElementById('features-form');
            const heroSlidesList = document.getElementById('hero-slides-list');

            // Debug modal existence
            console.log('Edit modal:', editModal);
            console.log('Add modal:', addModal);

            // Show Modal Functions
            function showEditModal() {
                console.log('Showing edit modal');
                editModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            function showAddModal() {
                console.log('Showing add modal');
                addModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Close Modal Functions
            function closeEditModal() {
                editModal.classList.remove('active');
                editForm.reset();
                document.body.style.overflow = 'auto';
            }

            function closeAddModal() {
                addModal.classList.remove('active');
                addForm.reset();
                document.body.style.overflow = 'auto';
            }

            // Event Listeners for opening modals
            document.getElementById('add-hero-slide-btn')?.addEventListener('click', showAddModal);
            document.getElementById('add-first-slide-btn')?.addEventListener('click', showAddModal);

            // Event Listeners for closing modals
            document.querySelectorAll('.close-edit-modal').forEach(btn => {
                btn.addEventListener('click', closeEditModal);
            });

            document.querySelectorAll('.close-add-modal').forEach(btn => {
                btn.addEventListener('click', closeAddModal);
            });

            // Close modal when clicking outside
            editModal?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeEditModal();
                }
            });

            addModal?.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeAddModal();
                }
            });

            // Open Edit Modal for slide
            document.addEventListener('click', function(e) {
                if (e.target.closest('.edit-slide-btn')) {
                    const slideId = e.target.closest('.edit-slide-btn').getAttribute('data-id');
                    console.log('Opening edit modal for slide:', slideId);
                    loadSlideData(slideId);
                }
            });

            // Load slide data for edit
            function loadSlideData(slideId) {
                const imageContainer = document.getElementById('current-image-container');
                imageContainer.innerHTML = `
                    <div class="text-center text-gray-500">
                        <div class="loading mx-auto mb-2"></div>
                        <p>Loading slide data...</p>
                    </div>
                `;

                fetch(`/hero-slides/${slideId}`)
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`Failed to load slide: ${response.status}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            const slide = data.slide;

                            document.getElementById('edit-slide-id').value = slide.id;
                            document.getElementById('edit-title').value = slide.title || '';
                            document.getElementById('edit-description').value = slide.description || '';

                            // Set active status
                            document.querySelectorAll('#edit-slide-form input[name="is_active"]').forEach(
                                radio => {
                                    radio.checked = radio.value == slide.is_active;
                                });

                            // Set current image
                            if (slide.image_url) {
                                imageContainer.innerHTML = `
                                    <img src="/storage/${slide.image_url}" alt="${slide.title}" class="image-preview">
                                    <div class="absolute bottom-2 right-2 bg-black bg-opacity-50 text-white px-2 py-1 rounded text-sm">
                                        Current Image
                                    </div>
                                `;
                            } else {
                                imageContainer.innerHTML = `
                                    <div class="h-full flex flex-col items-center justify-center text-gray-500">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <p>No image uploaded</p>
                                    </div>
                                `;
                            }

                            showEditModal();
                        } else {
                            throw new Error(data.message || 'Failed to load slide');
                        }
                    })
                    .catch(error => {
                        console.error('Error loading slide:', error);
                        imageContainer.innerHTML = `
                            <div class="text-center text-red-500">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <p>Failed to load image</p>
                            </div>
                        `;
                        showNotification('Failed to load slide: ' + error.message, 'error');
                    });
            }

            // Save Slide Changes
            editForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const slideId = document.getElementById('edit-slide-id').value;
                const formData = new FormData(this);
                const saveBtn = document.getElementById('save-changes-btn');
                const originalText = saveBtn.innerHTML;

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<div class="loading"></div> Saving...';

                fetch(`/hero-slides/${slideId}/update`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            closeEditModal();
                            showNotification('Slide updated successfully!', 'success');
                            updateSlideInList(data.slide);
                        } else {
                            throw new Error(data.message || 'Failed to update slide');
                        }
                    })
                    .catch(error => {
                        console.error('Error updating slide:', error);
                        showNotification('Failed to update slide: ' + error.message, 'error');
                    })
                    .finally(() => {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = originalText;
                    });
            });

            // Add New Slide
            addForm.addEventListener('submit', function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const saveBtn = document.getElementById('save-new-slide-btn');
                const originalText = saveBtn.innerHTML;

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<div class="loading"></div> Adding...';

                fetch('/hero-slides', {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken
                        },
                        body: formData
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(`HTTP ${response.status}: ${response.statusText}`);
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            closeAddModal();
                            showNotification('Slide added successfully!', 'success');
                            addSlideToList(data.slide);
                        } else {
                            throw new Error(data.message || 'Failed to add slide');
                        }
                    })
                    .catch(error => {
                        console.error('Error adding slide:', error);
                        showNotification('Failed to add slide: ' + error.message, 'error');
                    })
                    .finally(() => {
                        saveBtn.disabled = false;
                        saveBtn.innerHTML = originalText;
                    });
            });

            // Toggle Slide Status
            document.addEventListener('click', function(e) {
                if (e.target.closest('.toggle-slide-btn')) {
                    const slideId = e.target.closest('.toggle-slide-btn').getAttribute('data-id');
                    const slideItem = e.target.closest('.hero-slider-item');
                    const statusBadge = slideItem.querySelector('.slide-status');
                    const button = e.target.closest('.toggle-slide-btn');
                    const originalText = button.innerHTML;

                    button.disabled = true;
                    button.innerHTML = '<div class="loading"></div>';

                    fetch(`/hero-slides/${slideId}/toggle`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                slideItem.classList.toggle('active');
                                slideItem.classList.toggle('inactive');

                                if (data.is_active) {
                                    statusBadge.className = 'slide-status status-active';
                                    statusBadge.textContent = 'Active';
                                } else {
                                    statusBadge.className = 'slide-status status-inactive';
                                    statusBadge.textContent = 'Inactive';
                                }

                                showNotification('Status updated successfully!', 'success');
                            } else {
                                throw new Error(data.message || 'Failed to update status');
                            }
                        })
                        .catch(error => {
                            console.error('Error toggling slide:', error);
                            showNotification('Failed to update status: ' + error.message, 'error');
                        })
                        .finally(() => {
                            button.disabled = false;
                            button.innerHTML = originalText;
                        });
                }

                // Toggle Feature Status
                if (e.target.closest('.toggle-feature-btn')) {
                    const featureId = e.target.closest('.toggle-feature-btn').getAttribute('data-id');
                    const featureItem = e.target.closest('.feature-item');
                    const statusBadge = featureItem.querySelector('.slide-status');
                    const button = e.target.closest('.toggle-feature-btn');
                    const originalText = button.innerHTML;

                    button.disabled = true;
                    button.innerHTML = 'Toggling...';

                    const formData = new FormData();
                    formData.append('_token', csrfToken);

                    fetch(`/features/${featureId}/toggle`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                if (data.is_active) {
                                    statusBadge.className = 'slide-status status-active';
                                    statusBadge.textContent = 'Active';
                                } else {
                                    statusBadge.className = 'slide-status status-inactive';
                                    statusBadge.textContent = 'Inactive';
                                }

                                showNotification('Feature status updated!', 'success');
                            } else {
                                throw new Error(data.message || 'Failed to update status');
                            }
                        })
                        .catch(error => {
                            console.error('Error toggling feature:', error);
                            showNotification('Failed to update feature: ' + error.message, 'error');
                        })
                        .finally(() => {
                            button.disabled = false;
                            button.innerHTML = originalText;
                        });
                }
            });

            // Delete Slide
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-slide-btn')) {
                    if (!confirm(
                            'Are you sure you want to delete this slide? This action cannot be undone.')) {
                        return;
                    }

                    const slideId = e.target.closest('.delete-slide-btn').getAttribute('data-id');
                    const slideItem = e.target.closest('.hero-slider-item');
                    const button = e.target.closest('.delete-slide-btn');
                    const originalText = button.innerHTML;

                    button.disabled = true;
                    button.innerHTML = '<div class="loading"></div>';

                    fetch(`/hero-slides/${slideId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'Content-Type': 'application/json'
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                slideItem.style.opacity = '0.5';
                                slideItem.style.transform = 'translateX(-20px)';

                                setTimeout(() => {
                                    slideItem.remove();
                                    updateEmptyState();
                                    showNotification('Slide deleted successfully!', 'success');
                                }, 300);
                            } else {
                                throw new Error(data.message || 'Failed to delete slide');
                            }
                        })
                        .catch(error => {
                            console.error('Error deleting slide:', error);
                            showNotification('Failed to delete slide: ' + error.message, 'error');
                        })
                        .finally(() => {
                            button.disabled = false;
                            button.innerHTML = originalText;
                        });
                }
            });

            // Features form submit
            if (featuresForm) {
                featuresForm.addEventListener('submit', function(e) {
                    e.preventDefault();

                    const formData = new FormData(this);
                    const saveBtn = document.getElementById('save-features-btn');
                    const originalText = saveBtn.innerHTML;

                    saveBtn.disabled = true;
                    saveBtn.innerHTML = 'Saving...';

                    fetch(this.action, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': csrfToken,
                                'X-HTTP-Method-Override': 'PUT',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: formData
                        })
                        .then(response => {
                            if (response.redirected) {
                                window.location.href = response.url;
                                return;
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data && data.success) {
                                showNotification('Features updated successfully!', 'success');
                            } else if (data && data.message) {
                                showNotification(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error saving features:', error);
                            showNotification('Failed to save features', 'error');
                        })
                        .finally(() => {
                            saveBtn.disabled = false;
                            saveBtn.innerHTML = originalText;
                        });
                });
            }

            // Helper Functions
            function updateSlideInList(slide) {
                const slideItem = document.querySelector(`.hero-slider-item[data-id="${slide.id}"]`);
                if (slideItem) {
                    slideItem.querySelector('.slide-title').textContent = slide.title || 'Untitled Slide';
                    slideItem.querySelector('.slide-desc').textContent = slide.description || 'No description';

                    const statusBadge = slideItem.querySelector('.slide-status');
                    if (slide.is_active) {
                        slideItem.classList.add('active');
                        slideItem.classList.remove('inactive');
                        statusBadge.className = 'slide-status status-active';
                        statusBadge.textContent = 'Active';
                    } else {
                        slideItem.classList.add('inactive');
                        slideItem.classList.remove('active');
                        statusBadge.className = 'slide-status status-inactive';
                        statusBadge.textContent = 'Inactive';
                    }

                    // Update image if changed
                    if (slide.image_url) {
                        const imgContainer = slideItem.querySelector('.slide-image-preview');
                        imgContainer.innerHTML = `<img src="/storage/${slide.image_url}" alt="${slide.title}">`;
                    }
                }
            }

            function addSlideToList(slide) {
                const emptyState = heroSlidesList.querySelector('.empty-state');
                if (emptyState) {
                    emptyState.remove();
                }

                const slideItem = document.createElement('div');
                slideItem.className = `hero-slider-item ${slide.is_active ? 'active' : 'inactive'}`;
                slideItem.setAttribute('data-id', slide.id);

                const imageUrl = slide.image_url ? `/storage/${slide.image_url}` : '';

                slideItem.innerHTML = `
                    <div class="slide-image-preview">
                        ${imageUrl ? 
                            `<img src="${imageUrl}" alt="${slide.title}">` : 
                            `<div class="w-full h-full bg-gray-200 flex items-center justify-center">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>`
                        }
                    </div>
                    
                    <div class="slide-info">
                        <div class="slide-title">${slide.title || 'Untitled Slide'}</div>
                        <div class="slide-desc">${slide.description || 'No description'}</div>
                        <div class="slide-meta">
                            <span class="slide-order">Slide ${slide.order}</span>
                            <span class="slide-status ${slide.is_active ? 'status-active' : 'status-inactive'}">
                                ${slide.is_active ? 'Active' : 'Inactive'}
                            </span>
                            <span class="text-gray-500 text-sm">
                                Just now
                            </span>
                        </div>
                    </div>
                    
                    <div class="slide-actions">
                        <button type="button" class="action-btn edit-btn edit-slide-btn" data-id="${slide.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Edit
                        </button>
                        
                        <button type="button" class="action-btn toggle-btn toggle-slide-btn" data-id="${slide.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                            </svg>
                            Toggle
                        </button>
                        
                        <button type="button" class="action-btn delete-btn delete-slide-btn" data-id="${slide.id}">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Delete
                        </button>
                    </div>
                `;

                heroSlidesList.appendChild(slideItem);
            }

            function updateEmptyState() {
                if (heroSlidesList.children.length === 0) {
                    heroSlidesList.innerHTML = `
                        <div class="empty-state">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mx-auto" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">No slides yet</h3>
                            <p class="text-gray-600 mb-4">Add your first hero slider slide to get started.</p>
                            <button type="button" id="add-first-slide-btn" class="add-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                </svg>
                                Add First Slide
                            </button>
                        </div>
                    `;

                    // Re-attach event listener
                    document.getElementById('add-first-slide-btn')?.addEventListener('click', showAddModal);
                }
            }

            function showNotification(message, type = 'success') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(n => n.remove());

                // Create notification
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                            type === 'success' ? 'M5 13l4 4L19 7' : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                        }" />
                    </svg>
                    <span>${message}</span>
                `;

                document.body.appendChild(notification);

                // Trigger animation
                setTimeout(() => {
                    notification.classList.add('show');
                }, 10);

                // Remove after 3 seconds
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 3000);
            }

            // Initialize file upload preview
            function initializeFileUpload() {
                document.querySelectorAll('.file-input').forEach(input => {
                    input.addEventListener('change', function(e) {
                        const label = this.closest('.file-input-container').querySelector(
                            '.file-label');
                        if (this.files.length > 0) {
                            const fileName = this.files[0].name;
                            label.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 mx-auto mb-2 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                <span class="font-medium">${fileName}</span>
                                <span class="text-sm text-green-500 mt-1 block">File selected</span>
                            `;
                        }
                    });
                });
            }

            // Add keyboard support for closing modals
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape') {
                    closeEditModal();
                    closeAddModal();
                }
            });

            // Initialize everything
            initializeFileUpload();

            // Debug info
            console.log('Initialization complete');
            console.log('Hero slides:', document.querySelectorAll('.hero-slider-item').length);
            console.log('Features:', document.querySelectorAll('.feature-item').length);
        });
    </script>
@endsection
