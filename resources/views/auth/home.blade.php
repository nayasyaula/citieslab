@extends('auth.layouts.app')

@section('title', 'Edit Home Content')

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

        /* Section Cards */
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
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 5px 0 0 5px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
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
            width: 24px;
            height: 24px;
            color: var(--color-primary);
        }

        .section-badge {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: white;
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* Add Button */
        .add-btn {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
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
            font-size: 1rem;
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.3);
        }

        .add-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(29, 84, 108, 0.4);
        }

        /* Item Cards */
        .item-card {
            background: var(--color-light);
            border-radius: 14px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .item-card:hover {
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .item-card.new-item {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.05);
        }

        .item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .item-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .item-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-active {
            background: rgba(56, 161, 105, 0.15);
            color: var(--color-success);
        }

        .status-inactive {
            background: rgba(229, 62, 62, 0.15);
            color: var(--color-danger);
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toggle-btn {
            background: rgba(29, 84, 108, 0.1);
            color: var(--color-primary);
            border: 1px solid rgba(29, 84, 108, 0.2);
        }

        .toggle-btn:hover {
            background: var(--color-primary);
            color: white;
        }

        .delete-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--color-danger);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }

        .delete-btn:hover {
            background: var(--color-danger);
            color: white;
        }

        /* Drag Handle */
        .drag-handle {
            cursor: move;
            padding: 0.5rem;
            color: #718096;
            transition: all 0.2s ease;
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 10;
        }

        .drag-handle:hover {
            color: var(--color-primary);
            transform: scale(1.1);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--color-dark);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            color: var(--color-primary);
        }

        .required::after {
            content: '*';
            color: var(--color-danger);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #E2E8F0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
            background: white;
        }

        .form-control::placeholder {
            color: #A0AEC0;
        }

        .form-text {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-text svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        .textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

        /* File Input Styling */
        .file-input-container {
            position: relative;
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
            padding: 1.5rem;
            border: 2px dashed #CBD5E0;
            border-radius: 12px;
            text-align: center;
            background: var(--color-light);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .file-label:hover {
            border-color: var(--color-primary);
            background: rgba(29, 84, 108, 0.05);
        }

        .file-label.dragover {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.1);
        }

        .file-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-icon svg {
            width: 24px;
            height: 24px;
            color: white;
        }

        .file-text {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
        }

        .file-subtext {
            font-size: 0.875rem;
            color: #718096;
        }

        /* Image Preview */
        .image-preview-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .image-preview {
            width: 100%;
            height: 250px;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .image-preview:hover {
            transform: scale(1.05);
        }

        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .image-preview-container:hover .image-overlay {
            opacity: 1;
        }

        .image-text {
            color: white;
            font-weight: 600;
            padding: 0.5rem 1rem;
            background: rgba(0, 0, 0, 0.7);
            border-radius: 20px;
        }

        .no-image {
            height: 250px;
            background: linear-gradient(135deg, #f5f7fa 0%, #e4e8f0 100%);
            border-radius: 12px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #718096;
            border: 2px dashed #CBD5E0;
        }

        .no-image svg {
            width: 48px;
            height: 48px;
            margin-bottom: 1rem;
            color: #A0AEC0;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.25rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .badge-new {
            background: rgba(42, 157, 143, 0.15);
            color: var(--color-accent);
        }

        .badge-draft {
            background: rgba(214, 158, 46, 0.15);
            color: var(--color-warning);
        }

        /* Grid Layouts */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
        }

        /* Buttons */
        .btn-group {
            display: flex;
            gap: 1rem;
            justify-content: flex-end;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--color-light);
        }

        .btn {
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            min-width: 160px;
        }

        .btn-cancel {
            background: white;
            color: var(--color-dark);
            border: 2px solid #E2E8F0;
        }

        .btn-cancel:hover {
            background: #F7FAFC;
            border-color: var(--color-dark);
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(29, 84, 108, 0.4);
        }

        .btn-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Alert Messages */
        .alert {
            padding: 1.25rem 1.5rem;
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

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            border: 2px solid var(--color-danger);
            color: var(--color-danger);
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Sortable Styles */
        .sortable-list {
            position: relative;
        }

        .sortable-ghost {
            opacity: 0.4;
            background: rgba(29, 84, 108, 0.1);
        }

        .sortable-drag {
            opacity: 0.8;
            transform: rotate(2deg);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 9999 !important;
        }

        /* Loading State */
        .loading {
            position: relative;
            opacity: 0.7;
            pointer-events: none;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 20px;
            height: 20px;
            border: 2px solid #f3f3f3;
            border-top: 2px solid var(--color-primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% {
                transform: translate(-50%, -50%) rotate(0deg);
            }

            100% {
                transform: translate(-50%, -50%) rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .section-card {
                padding: 1.75rem;
            }

            .page-title {
                font-size: 2rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }

            .item-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .item-actions {
                width: 100%;
                justify-content: space-between;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .drag-handle {
                position: relative;
                top: auto;
                left: auto;
                margin-bottom: 1rem;
            }

            .pl-8 {
                padding-left: 0 !important;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .form-control {
                padding: 0.875rem 1rem;
            }

            .action-btn {
                padding: 0.4rem 0.75rem;
                font-size: 0.8rem;
            }
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Home Page Content</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

        <form action="{{ route('admin.home.update') }}" method="POST" enctype="multipart/form-data" id="home-content-form">
            @csrf
            @method('PUT')

            <!-- Hero Slider Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Hero Slider
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="section-badge">{{ count($heroSlides ?? []) }} Slides</span>
                        <button type="button" id="add-hero-slide" class="add-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add New Slide
                        </button>
                    </div>
                </div>

                <div id="hero-slides-container" class="sortable-list space-y-6">
                    @foreach ($heroSlides as $slide)
                        <div class="item-card sortable-item" data-id="{{ $slide->id }}">
                            <div class="drag-handle">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16" />
                                </svg>
                            </div>
                            <div class="pl-8">
                                <div class="item-header">
                                    <div class="item-title">
                                        <span
                                            class="bg-blue-100 text-blue-800 text-sm font-semibold px-3 py-1 rounded-full">
                                            Slide {{ $loop->iteration }}
                                        </span>
                                        <input type="hidden" name="hero_slides[{{ $slide->id }}][id]"
                                            value="{{ $slide->id }}">
                                        <input type="hidden" name="hero_slides[{{ $slide->id }}][order]"
                                            value="{{ $slide->order }}" class="order-input">
                                    </div>
                                    <div class="item-actions">
                                        <span
                                            class="status-badge {{ $slide->is_active ? 'status-active' : 'status-inactive' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $slide->is_active ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}" />
                                            </svg>
                                            {{ $slide->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                        <button type="button" class="action-btn toggle-btn toggle-status-btn"
                                            data-id="{{ $slide->id }}" data-section="hero_slider">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4" />
                                            </svg>
                                            Toggle
                                        </button>
                                        <button type="button" class="action-btn delete-btn delete-item-btn"
                                            data-id="{{ $slide->id }}" data-section="hero_slider">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Delete
                                        </button>
                                    </div>
                                </div>

                                <div class="grid-2 gap-6">
                                    <div class="space-y-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                </svg>
                                                Title
                                            </label>
                                            <input type="text" name="hero_slides[{{ $slide->id }}][title]"
                                                value="{{ old("hero_slides.{$slide->id}.title", $slide->title) }}"
                                                class="form-control" placeholder="Enter slide title">

                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 6h16M4 12h16M4 18h16" />
                                                </svg>
                                                Description
                                            </label>
                                            <textarea name="hero_slides[{{ $slide->id }}][description]" rows="4" class="form-control textarea"
                                                placeholder="Enter slide description">{{ old("hero_slides.{$slide->id}.description", $slide->description) }}</textarea>

                                        </div>
                                    </div>

                                    <div class="space-y-6">
                                        <div class="form-group">
                                            <label class="form-label">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                </svg>
                                                Current Image
                                            </label>
                                            @if ($slide->image_url)
                                                <div class="image-preview-container">
                                                    <img src="{{ asset('storage/' . $slide->image_url) }}"
                                                        alt="{{ $slide->title }}" class="image-preview">
                                                    <div class="image-overlay">
                                                        <span class="image-text">Current Image</span>
                                                    </div>
                                                </div>
                                            @else
                                                <div class="no-image">
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                                    </svg>
                                                    <span>No image uploaded</span>
                                                </div>
                                            @endif
                                        </div>

                                        <div class="form-group">
                                            <label class="form-label">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                                Change Image (Optional)
                                            </label>
                                            <div class="file-input-container">
                                                <input type="file" id="image-{{ $slide->id }}"
                                                    name="hero_slides[{{ $slide->id }}][image]" accept="image/*"
                                                    class="file-input">
                                                <label for="image-{{ $slide->id }}" class="file-label">
                                                    <div class="file-icon">
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                        </svg>
                                                    </div>
                                                    <div class="file-text">Click to upload or drag and drop</div>
                                                    <div class="file-subtext">PNG, JPG, WEBP up to 2MB</div>
                                                </label>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Template for new hero slide -->
                <template id="new-hero-slide-template">
                    <div class="item-card new-item">
                        <div class="drag-handle">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 8h16M4 16h16" />
                            </svg>
                        </div>
                        <div class="pl-8">
                            <div class="item-header">
                                <div class="item-title">
                                    <span class="badge badge-new">NEW</span>
                                    New Slide
                                </div>
                                <button type="button" class="action-btn delete-btn remove-new-item-btn">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                    Remove
                                </button>
                            </div>

                            <div class="grid-2 gap-6">
                                <div class="space-y-6">
                                    <div class="form-group">
                                        <label class="form-label required">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                            </svg>
                                            Title
                                        </label>
                                        <input type="text" name="hero_slides[new_{{ 'index' }}][title]"
                                            class="form-control" placeholder="Enter slide title" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label required">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 6h16M4 12h16M4 18h16" />
                                            </svg>
                                            Description
                                        </label>
                                        <textarea name="hero_slides[new_{{ 'index' }}][description]" rows="4" class="form-control textarea"
                                            placeholder="Enter slide description" required></textarea>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label class="form-label required">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                        Image
                                    </label>
                                    <div class="file-input-container">
                                        <input type="file" id="new-image-{{ 'index' }}"
                                            name="hero_slides[new_{{ 'index' }}][image]" accept="image/*"
                                            class="file-input" required>
                                        <label for="new-image-{{ 'index' }}" class="file-label">
                                            <div class="file-icon">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                                </svg>
                                            </div>
                                            <div class="file-text">Click to upload or drag and drop</div>
                                            <div class="file-subtext">PNG, JPG, WEBP up to 2MB</div>
                                        </label>
                                    </div>
                                    <p class="form-text">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Recommended size: 1920x600px, landscape orientation
                                    </p>
                                </div>
                            </div>

                            <input type="hidden" name="hero_slides[new_{{ 'index' }}][is_active]" value="1">
                            <input type="hidden" name="hero_slides[new_{{ 'index' }}][order]" value="0"
                                class="order-input">
                        </div>
                    </div>
                </template>
            </div>

            <!-- Features Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Features Section
                    </div>
                    <span class="section-badge">{{ count($features ?? []) }} Features</span>
                </div>

                <div id="features-container" class="grid-2">
                    @foreach ($features as $feature)
                        <div class="item-card">
                            <div class="item-header">
                                <div class="item-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-green-500" fill="none"
                                        viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M5 13l4 4L19 7" />
                                    </svg>
                                    {{ $feature->title ?: 'Feature ' . $loop->iteration }}
                                </div>
                                <div class="item-actions">
                                    <span
                                        class="status-badge {{ $feature->is_active ? 'status-active' : 'status-inactive' }}">
                                        {{ $feature->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    <button type="button" class="action-btn toggle-btn toggle-status-btn"
                                        data-id="{{ $feature->id }}" data-section="features">
                                        Toggle
                                    </button>
                                </div>
                            </div>

                            <input type="hidden" name="features[{{ $feature->id }}][id]" value="{{ $feature->id }}">

                            <div class="form-group">
                                <label class="form-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                    </svg>
                                    Title
                                </label>
                                <input type="text" name="features[{{ $feature->id }}][title]"
                                    value="{{ old("features.{$feature->id}.title", $feature->title) }}"
                                    class="form-control" placeholder="Enter feature title">

                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    Description
                                </label>
                                <textarea name="features[{{ $feature->id }}][description]" rows="4" class="form-control textarea"
                                    placeholder="Enter feature description">{{ old("features.{$feature->id}.description", $feature->description) }}</textarea>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn btn-submit" id="submit-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Save All Changes
                </button>
            </div>
        </form>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let newSlideIndex = 0;
            // File upload drag and drop
            initializeFileUploads();

            // Initialize Sortable for hero slides
            const heroSlidesContainer = document.getElementById('hero-slides-container');
            if (heroSlidesContainer) {
                new Sortable(heroSlidesContainer, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    handle: '.drag-handle',
                    onStart: function(evt) {
                        evt.item.classList.add('sortable-drag');
                    },
                    onEnd: function(evt) {
                        evt.item.classList.remove('sortable-drag');

                        // Update order numbers
                        const items = heroSlidesContainer.querySelectorAll('.sortable-item');
                        items.forEach((item, index) => {
                            const orderInput = item.querySelector('.order-input');
                            if (orderInput) {
                                orderInput.value = index + 1;
                            }
                        });

                        // Save order via AJAX
                        saveOrder('hero_slider');
                    }
                });
            }

            // Save order function
            function saveOrder(section) {
                const items = [];
                const container = document.querySelector(`#${section.replace('_', '-')}-container`);

                if (container) {
                    container.querySelectorAll('.sortable-item').forEach((item, index) => {
                        const id = item.getAttribute('data-id');
                        if (id) {
                            items.push({
                                id: id,
                                order: index + 1
                            });
                        }
                    });

                    if (items.length > 0) {
                        fetch('{{ route('admin.home.update-order') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    items: items
                                })
                            }).then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    console.error('Failed to update order:', data.message);
                                }
                            });
                    }
                }
            }

            // Toggle status functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.toggle-status-btn')) {
                    const button = e.target.closest('.toggle-status-btn');
                    const itemId = button.getAttribute('data-id');
                    const section = button.getAttribute('data-section');

                    if (!itemId || !section) return;

                    // Show loading state
                    button.classList.add('loading');
                    const originalText = button.innerHTML;

                    // Get the status badge
                    const statusBadge = button.closest('.item-actions').querySelector('.status-badge');

                    fetch(`/admin/home/${itemId}/toggle-status`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Content-Type': 'application/json',
                            }
                        })
                        .then(response => {
                            if (!response.ok) {
                                throw new Error('Network response was not ok');
                            }
                            return response.json();
                        })
                        .then(data => {
                            if (data.success) {
                                // Update status badge
                                if (data.is_active) {
                                    statusBadge.className = 'status-badge status-active';
                                    statusBadge.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Active
                            `;
                                } else {
                                    statusBadge.className = 'status-badge status-inactive';
                                    statusBadge.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Inactive
                            `;
                                }

                                // Show success message
                                showNotification('Status updated successfully!', 'success');
                            } else {
                                throw new Error(data.message || 'Failed to update status');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification(error.message ||
                                'Failed to update status. Please try again.', 'error');
                        })
                        .finally(() => {
                            button.classList.remove('loading');
                            button.innerHTML = originalText;
                        });
                }
            });

            // Delete item functionality
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-item-btn')) {
                    const button = e.target.closest('.delete-item-btn');
                    const itemId = button.getAttribute('data-id');
                    const section = button.getAttribute('data-section');
                    const itemCard = button.closest('.item-card');

                    if (!confirm(
                        'Are you sure you want to delete this item? This action cannot be undone.')) {
                        return;
                    }

                    // Show loading state
                    button.classList.add('loading');
                    const originalText = button.innerHTML;

                    fetch(`/admin/home/${itemId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Content-Type': 'application/json',
                            }
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                itemCard.style.opacity = '0.5';
                                itemCard.style.transform = 'translateX(-20px)';

                                setTimeout(() => {
                                    itemCard.remove();
                                    showNotification('Item deleted successfully!', 'success');

                                    // Update order for remaining items
                                    saveOrder(section);
                                }, 300);
                            } else {
                                throw new Error(data.message || 'Failed to delete item');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification(error.message ||
                                'Failed to delete item. Please try again.', 'error');
                        })
                        .finally(() => {
                            button.classList.remove('loading');
                            button.innerHTML = originalText;
                        });
                }
            });

            // Add new hero slide
            document.getElementById('add-hero-slide')?.addEventListener('click', function() {
                const template = document.getElementById('new-hero-slide-template');
                const container = document.getElementById('hero-slides-container');

                if (!template || !container) return;

                newSlideIndex++;

                const newSlide = template.content.cloneNode(true);
                const newSlideHTML = newSlide.querySelector('.new-item').outerHTML;

                // Replace placeholders with actual index
                const updatedHTML = newSlideHTML
                    .replace(/{{ 'index' }}/g, newSlideIndex)
                    .replace(/{{ 'index' }}/g, newSlideIndex)
                    .replace(/{{ 'index' }}/g, newSlideIndex);

                container.insertAdjacentHTML('beforeend', updatedHTML);

                // Update the new slide element
                const newElement = container.lastElementChild;

                // Add event listeners to the new slide
                initializeNewSlide(newElement, newSlideIndex);

                // Initialize file upload for new slide
                initializeFileUpload(newElement);

                // Show success message
                showNotification('New slide added! Fill in the details below.', 'success');
            });

            // Remove new slide (before saving)
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-new-item-btn')) {
                    const button = e.target.closest('.remove-new-item-btn');
                    const slideItem = button.closest('.item-card');

                    if (confirm('Are you sure you want to remove this new slide?')) {
                        slideItem.style.opacity = '0.5';
                        slideItem.style.transform = 'translateX(-20px)';

                        setTimeout(() => {
                            slideItem.remove();
                            showNotification('Slide removed!', 'success');
                        }, 300);
                    }
                }
            });

            // Form submission
            const form = document.getElementById('home-content-form');
            const submitBtn = document.getElementById('submit-btn');

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Validate form
                    if (!validateForm()) {
                        e.preventDefault();
                        return;
                    }

                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Saving...
                `;
                });
            }

            function initializeFileUploads() {
                document.querySelectorAll('.file-input-container').forEach(container => {
                    const fileInput = container.querySelector('.file-input');
                    const fileLabel = container.querySelector('.file-label');

                    if (!fileInput || !fileLabel) return;

                    fileLabel.addEventListener('dragover', function(e) {
                        e.preventDefault();
                        this.classList.add('dragover');
                    });

                    fileLabel.addEventListener('dragleave', function(e) {
                        e.preventDefault();
                        this.classList.remove('dragover');
                    });

                    fileLabel.addEventListener('drop', function(e) {
                        e.preventDefault();
                        this.classList.remove('dragover');
                        fileInput.files = e.dataTransfer.files;

                        // Show file name
                        if (fileInput.files.length > 0) {
                            const fileName = fileInput.files[0].name;
                            this.querySelector('.file-text').textContent = fileName;
                            this.querySelector('.file-subtext').textContent = 'File selected';
                        }
                    });

                    fileInput.addEventListener('change', function() {
                        if (this.files.length > 0) {
                            const fileName = this.files[0].name;
                            fileLabel.querySelector('.file-text').textContent = fileName;
                            fileLabel.querySelector('.file-subtext').textContent = 'File selected';
                        }
                    });
                });
            }

            function initializeFileUpload(element) {
                const container = element.querySelector('.file-input-container');
                if (!container) return;

                const fileInput = container.querySelector('.file-input');
                const fileLabel = container.querySelector('.file-label');

                if (!fileInput || !fileLabel) return;

                fileLabel.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.classList.add('dragover');
                });

                fileLabel.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.classList.remove('dragover');
                });

                fileLabel.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.classList.remove('dragover');
                    fileInput.files = e.dataTransfer.files;

                    if (fileInput.files.length > 0) {
                        const fileName = fileInput.files[0].name;
                        this.querySelector('.file-text').textContent = fileName;
                        this.querySelector('.file-subtext').textContent = 'File selected';
                    }
                });

                fileInput.addEventListener('change', function() {
                    if (this.files.length > 0) {
                        const fileName = this.files[0].name;
                        fileLabel.querySelector('.file-text').textContent = fileName;
                        fileLabel.querySelector('.file-subtext').textContent = 'File selected';
                    }
                });
            }

            function initializeNewSlide(element, index) {
                const titleInput = element.querySelector('input[name*="[title]"]');
                const descTextarea = element.querySelector('textarea[name*="[description]"]');

                // Add drag handle functionality
                const dragHandle = element.querySelector('.drag-handle');
                if (dragHandle) {
                    dragHandle.style.cursor = 'move';
                }
            }

            function validateForm() {
                let isValid = true;
                const requiredFields = form.querySelectorAll('[required]');

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.style.borderColor = 'var(--color-danger)';
                        isValid = false;

                        // Scroll to first error
                        if (isValid === false) {
                            field.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                            field.focus();
                        }
                    } else {
                        field.style.borderColor = '';
                    }
                });

                if (!isValid) {
                    showNotification('Please fill in all required fields.', 'error');
                }

                return isValid;
            }

            function showNotification(message, type = 'success') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.custom-notification');
                existingNotifications.forEach(n => n.remove());

                // Create notification
                const notification = document.createElement('div');
                notification.className = `custom-notification fixed top-4 right-4 z-50 px-6 py-4 rounded-lg shadow-lg transform transition-all duration-300 ${
                type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
            }`;
                notification.innerHTML = `
                <div class="flex items-center gap-3">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                            type === 'success' ? 'M5 13l4 4L19 7' : 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                        }" />
                    </svg>
                    <span>${message}</span>
                </div>
            `;

                document.body.appendChild(notification);

                // Animate in
                setTimeout(() => {
                    notification.style.transform = 'translateX(0)';
                }, 10);

                // Remove after 3 seconds
                setTimeout(() => {
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 3000);
            }
        });
    </script>

    <style>
        .custom-notification {
            transform: translateX(100%);
        }

        .pl-8 {
            padding-left: 2rem;
        }

        @media (max-width: 768px) {
            .pl-8 {
                padding-left: 0 !important;
            }
        }
    </style>
@endsection
