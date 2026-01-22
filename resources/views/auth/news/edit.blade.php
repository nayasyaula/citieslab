@extends('auth.layouts.app')

@section('title', 'Edit News - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-success: #38a169;
            --color-danger: #e53e3e;
            --color-warning: #d69e2e;
            --color-dark: #2d3748;
            --color-medium: #4a5568;
            --color-light: #f7fafc;
            --color-border: #e2e8f0;
            --color-background: #ffffff;
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2rem;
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

        .section-subtitle {
            color: var(--color-medium);
            font-size: 1rem;
            margin-top: 0.5rem;
        }

        /* ===== STATUS BADGES ===== */
        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .status-published {
            background: rgba(56, 161, 105, 0.15);
            color: var(--color-success);
            border: 2px solid rgba(56, 161, 105, 0.3);
        }

        .status-draft {
            background: rgba(214, 158, 46, 0.15);
            color: var(--color-warning);
            border: 2px solid rgba(214, 158, 46, 0.3);
        }

        .status-archived {
            background: rgba(107, 114, 128, 0.15);
            color: var(--color-medium);
            border: 2px solid rgba(107, 114, 128, 0.3);
        }

        /* ===== ALERT STYLES ===== */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            animation: slideIn 0.3s ease;
            border: 2px solid transparent;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            border-color: var(--color-success);
            color: var(--color-success);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            border-color: var(--color-danger);
            color: var(--color-danger);
        }

        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* ===== FORM ELEMENTS ===== */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--color-dark);
            font-size: 1.05rem;
        }

        .form-label svg {
            width: 20px;
            height: 20px;
            color: var(--color-primary);
        }

        .required::after {
            content: '*';
            color: var(--color-danger);
            margin-left: 0.25rem;
            font-weight: bold;
        }

        .form-control {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid var(--color-border);
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: var(--color-background);
            font-family: inherit;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .form-control.error {
            border-color: var(--color-danger);
            background: rgba(229, 62, 62, 0.02);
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
            width: 16px;
            height: 16px;
        }

        .textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

        /* ===== RADIO BUTTONS ===== */
        .radio-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: var(--color-light);
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            border: 2px solid transparent;
            flex: 1;
            min-width: 120px;
            max-width: 200px;
        }

        .radio-item:hover {
            border-color: var(--color-primary);
            background: rgba(29, 84, 108, 0.05);
        }

        .radio-item.selected {
            background: rgba(29, 84, 108, 0.1);
            border-color: var(--color-primary);
            color: var(--color-primary);
        }

        .radio-input {
            width: 18px;
            height: 18px;
            border: 2px solid var(--color-border);
            border-radius: 50%;
            position: relative;
            flex-shrink: 0;
            transition: all 0.3s ease;
        }

        .radio-item.selected .radio-input {
            border-color: var(--color-primary);
            background: var(--color-primary);
        }

        .radio-item.selected .radio-input::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 8px;
            height: 8px;
            background: white;
            border-radius: 50%;
        }

        .radio-toggle {
            display: none;
        }

        .radio-label {
            font-weight: 500;
            color: var(--color-medium);
            transition: color 0.3s ease;
        }

        .radio-item.selected .radio-label {
            color: var(--color-primary);
            font-weight: 600;
        }

        /* ===== SELECT STYLING ===== */
        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '⌄';
            position: absolute;
            right: 1.25rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--color-medium);
            pointer-events: none;
            font-size: 1.25rem;
        }

        select.form-control {
            appearance: none;
            cursor: pointer;
            padding-right: 2.5rem;
        }

        /* ===== CURRENT IMAGE STYLES ===== */
        .current-image-container {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1rem 0;
            border: 2px solid var(--color-border);
        }

        .current-image-title {
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .current-image-title svg {
            width: 20px;
            height: 20px;
        }

        .current-image-wrapper {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            flex-wrap: wrap;
        }

        .current-image {
            width: 160px;
            height: 120px;
            border-radius: 10px;
            overflow: hidden;
            border: 3px solid white;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .current-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .image-info {
            flex: 1;
            min-width: 200px;
        }

        .image-name {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.25rem;
            font-size: 1.05rem;
        }

        .image-size {
            color: var(--color-medium);
            font-size: 0.875rem;
            margin-bottom: 1rem;
        }

        /* ===== FILE UPLOAD ===== */
        .file-input-container {
            position: relative;
            margin-top: 0.5rem;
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
            background: var(--color-light);
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .file-label:hover {
            border-color: var(--color-primary);
            background: rgba(29, 84, 108, 0.05);
        }

        .file-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .file-icon svg {
            width: 28px;
            height: 28px;
            color: white;
        }

        .file-text {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        .file-subtext {
            font-size: 0.875rem;
            color: #718096;
            line-height: 1.5;
        }

        /* ===== IMAGE PREVIEW ===== */
        .preview-container {
            margin-top: 1rem;
        }

        .preview-title {
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 0.75rem;
        }

        .image-preview {
            width: 200px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        /* ===== BUTTONS ===== */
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
            min-width: 140px;
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(29, 84, 108, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.4);
        }

        .btn-cancel {
            background: white;
            color: var(--color-medium);
            border: 2px solid var(--color-border);
        }

        .btn-cancel:hover {
            background: var(--color-light);
            color: var(--color-dark);
            border-color: var(--color-medium);
        }

        .btn svg {
            width: 20px;
            height: 20px;
        }

        /* ===== RESPONSIVE DESIGN ===== */
        @media (max-width: 768px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .section-card {
                padding: 1.75rem;
            }

            .radio-group {
                flex-direction: column;
            }

            .radio-item {
                max-width: 100%;
            }

            .current-image-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .current-image {
                width: 100%;
                height: 200px;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }
        }
    </style>

    <div class="container">
        <!-- Form Card -->
        <div class="section-card">
            <div class="section-header">
                <h1 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    Edit Article
                </h1>
                <p class="section-subtitle">Update the article details below</p>
            </div>

            <!-- Success Alert -->
            @if (session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="alert alert-error">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <strong>Please fix the following errors:</strong>
                    <ul style="margin-top: 0.5rem; margin-left: 1rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data" id="newsForm">
                @csrf
                @method('PUT')

                <!-- Title Field -->
                <div class="form-group">
                    <label for="title" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        Article Title
                    </label>
                    <input type="text" id="title" name="title" class="form-control @error('title') error @enderror"
                        value="{{ old('title', $news->title) }}" placeholder="Enter a compelling headline..." required>
                    @error('title')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Category Field -->
                <div class="form-group">
                    <label for="category_id" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Category
                    </label>
                    <div class="select-wrapper">
                        <select id="category_id" name="category_id" class="form-control @error('category_id') error @enderror">
                            <option value="">Select Category (Optional)</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id', $news->category_id) == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Description Field -->
                <div class="form-group">
                    <label for="description" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        Article Content
                    </label>
                    <textarea id="description" name="description" class="form-control textarea @error('description') error @enderror"
                        placeholder="Write your article content here..." rows="8" required>{{ old('description', $news->description) }}</textarea>
                    @error('description')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Publish Date Field -->
                <div class="form-group">
                    <label for="publish_date" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Publish Date
                    </label>
                    <input type="date" id="publish_date" name="publish_date"
                        class="form-control @error('publish_date') error @enderror"
                        value="{{ old('publish_date', $news->publish_date->format('Y-m-d')) }}" required>
                    @error('publish_date')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Image Upload Field -->
                <div class="form-group">
                    <label class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Featured Image
                    </label>

                    <!-- Current Image -->
                    @if ($news->image_url)
                        <div class="current-image-container">
                            <div class="current-image-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Current Image
                            </div>
                            <div class="current-image-wrapper">
                                <div class="current-image">
                                    <img src="{{ Storage::url($news->image_url) }}" alt="{{ $news->title }}">
                                </div>
                                <div class="image-info">
                                    <div class="image-name">{{ $news->image_name ?? 'Current featured image' }}</div>
                                    <div class="image-size">
                                        {{ basename($news->image_url) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- New Image Upload -->
                    <div class="file-input-container">
                        <input type="file" id="image" name="image" class="file-input" accept="image/*"
                            onchange="previewImage(this)">
                        <label for="image" class="file-label" id="fileLabel">
                            <div class="file-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="file-text">
                                {{ $news->image_url ? 'Change Image' : 'Upload Featured Image' }}
                            </div>
                            <div class="file-subtext">Click to browse or drag & drop<br>Recommended: 1200×630px, JPG/PNG/WebP, Max 5MB</div>
                        </label>
                    </div>
                    @error('image')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    
                    <!-- Image Name Field -->
                    <div style="margin-top: 1rem;">
                        <label for="image_name" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Image Name (Optional)
                        </label>
                        <input type="text" id="image_name" name="image_name"
                            class="form-control @error('image_name') error @enderror"
                            value="{{ old('image_name', $news->image_name) }}"
                            placeholder="Enter custom name for the image...">
                        @error('image_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div id="imagePreview" class="preview-container" style="display: none;">
                        <p class="preview-title">New Image Preview:</p>
                        <img id="previewImage" class="image-preview" alt="Image preview">
                    </div>
                </div>

                <!-- Image Keywords Field -->
                <div class="form-group">
                    <label for="image_keywords" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Image Keywords (Optional)
                    </label>
                    <input type="text" id="image_keywords" name="image_keywords"
                        class="form-control @error('image_keywords') error @enderror"
                        value="{{ old('image_keywords', $news->image_keywords) }}"
                        placeholder="Comma-separated keywords for the image...">
                    @error('image_keywords')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Leave blank to auto-generate from title
                    </p>
                </div>

                <!-- News Keywords Field -->
                <div class="form-group">
                    <label for="news_keywords" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Article Keywords (Optional)
                    </label>
                    <input type="text" id="news_keywords" name="news_keywords"
                        class="form-control @error('news_keywords') error @enderror"
                        value="{{ old('news_keywords', $news->news_keywords) }}"
                        placeholder="Comma-separated keywords for SEO...">
                    @error('news_keywords')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Leave blank to auto-generate from title
                    </p>
                </div>

                <!-- Meta Description Field -->
                <div class="form-group">
                    <label for="meta_description" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Meta Description (Optional)
                    </label>
                    <textarea id="meta_description" name="meta_description" 
                        class="form-control textarea @error('meta_description') error @enderror"
                        placeholder="Brief description for search engines (max 160 characters)..."
                        rows="3" maxlength="160">{{ old('meta_description', $news->meta_description) }}</textarea>
                    @error('meta_description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Leave blank to auto-generate from content
                    </p>
                </div>

                <!-- Status Field -->
                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Status
                    </label>
                    <div class="radio-group">
                        @foreach (['draft' => 'Draft', 'published' => 'Published', 'archived' => 'Archived'] as $value => $label)
                            <label class="radio-item {{ old('status', $news->status) == $value ? 'selected' : '' }}">
                                <input type="radio" name="status" value="{{ $value }}" class="radio-toggle"
                                    {{ old('status', $news->status) == $value ? 'checked' : '' }}>
                                <div class="radio-input"></div>
                                <span class="radio-label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="btn-group">
                    <button type="button" class="btn btn-cancel"
                        onclick="window.location.href='{{ route('admin.news.index') }}'">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancel
                    </button>
                    <button type="submit" class="btn btn-submit" id="submitBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update Article
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Radio button selection
            document.querySelectorAll('.radio-item').forEach(item => {
                item.addEventListener('click', function() {
                    document.querySelectorAll('.radio-item').forEach(r => r.classList.remove('selected'));
                    this.classList.add('selected');
                    const radio = this.querySelector('.radio-toggle');
                    if (radio) radio.checked = true;
                });
            });

            // Character counter for meta description
            const metaInput = document.getElementById('meta_description');
            const metaCounter = document.createElement('div');
            metaCounter.className = 'form-text';
            metaCounter.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="14" height="14">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span id="metaCharCount">0</span>/160 characters
            `;
            metaInput.parentNode.insertBefore(metaCounter, metaInput.nextElementSibling);

            function updateMetaCharCount() {
                const charCount = metaInput.value.length;
                const charCountElement = document.getElementById('metaCharCount');
                charCountElement.textContent = charCount;
                
                if (charCount > 160) {
                    charCountElement.style.color = 'var(--color-danger)';
                } else if (charCount > 140) {
                    charCountElement.style.color = 'var(--color-warning)';
                } else {
                    charCountElement.style.color = 'inherit';
                }
            }

            updateMetaCharCount();
            metaInput.addEventListener('input', updateMetaCharCount);

            // Form validation
            const form = document.getElementById('newsForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function(e) {
                // Validate required fields
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('error');
                        isValid = false;

                        if (!field.nextElementSibling?.classList.contains('error-message')) {
                            const errorDiv = document.createElement('div');
                            errorDiv.className = 'error-message';
                            errorDiv.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                This field is required
                            `;
                            field.parentNode.insertBefore(errorDiv, field.nextSibling);
                        }
                    } else {
                        field.classList.remove('error');
                        const errorMsg = field.nextElementSibling;
                        if (errorMsg && errorMsg.classList.contains('error-message')) {
                            errorMsg.remove();
                        }
                    }
                });

                // Validate image file if uploaded
                const imageInput = document.getElementById('image');
                if (imageInput.files.length > 0) {
                    const file = imageInput.files[0];
                    const maxSize = 5 * 1024 * 1024; // 5MB
                    
                    if (file.size > maxSize) {
                        alert('Image size must be less than 5MB');
                        isValid = false;
                    }
                }

                // Validate meta description length
                if (metaInput.value.length > 160) {
                    alert('Meta description must be 160 characters or less');
                    metaInput.focus();
                    isValid = false;
                }

                if (!isValid) {
                    e.preventDefault();
                    const firstError = form.querySelector('.error');
                    if (firstError) {
                        firstError.scrollIntoView({
                            behavior: 'smooth',
                            block: 'center'
                        });
                    }
                } else {
                    submitBtn.classList.add('loading');
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = 'Updating...';
                }
            });

            // Real-time validation
            form.querySelectorAll('[required]').forEach(field => {
                field.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.classList.remove('error');
                        const errorMsg = this.nextElementSibling;
                        if (errorMsg && errorMsg.classList.contains('error-message')) {
                            errorMsg.remove();
                        }
                    }
                });
            });

            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('publish_date').min = today;
            
            // Validate publish date
            const publishDateInput = document.getElementById('publish_date');
            publishDateInput.addEventListener('change', function() {
                if (this.value < today) {
                    alert('Publish date cannot be in the past');
                    this.value = today;
                }
            });

            // Auto-fill image name from filename
            const imageInput = document.getElementById('image');
            const imageNameInput = document.getElementById('image_name');
            
            imageInput.addEventListener('change', function() {
                if (this.files.length > 0 && !imageNameInput.value.trim()) {
                    const fileName = this.files[0].name.replace(/\.[^/.]+$/, "");
                    imageNameInput.value = fileName;
                }
            });

            // Drag and drop for file upload
            const fileLabel = document.getElementById('fileLabel');

            ['dragenter', 'dragover'].forEach(event => {
                fileLabel.addEventListener(event, function(e) {
                    e.preventDefault();
                    this.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(event => {
                fileLabel.addEventListener(event, function(e) {
                    e.preventDefault();
                    this.classList.remove('dragover');
                });
            });

            fileLabel.addEventListener('drop', function(e) {
                e.preventDefault();
                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    imageInput.files = files;
                    previewImage(imageInput);
                }
            });

            // Warn user about unsaved changes
            let formChanged = false;
            const formInputs = form.querySelectorAll('input, textarea, select');
            
            formInputs.forEach(input => {
                const originalValue = input.value;
                
                input.addEventListener('input', () => {
                    if (input.value !== originalValue) {
                        formChanged = true;
                    }
                });
                
                input.addEventListener('change', () => {
                    if (input.value !== originalValue) {
                        formChanged = true;
                    }
                });
            });

            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                }
            });

            form.addEventListener('submit', function() {
                formChanged = false;
            });
        });

        // Image preview function
        function previewImage(input) {
            const preview = document.getElementById('previewImage');
            const previewContainer = document.getElementById('imagePreview');
            const fileLabel = document.getElementById('fileLabel');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                // Check file size
                if (file.size > 5 * 1024 * 1024) {
                    alert('File size must be less than 5MB');
                    input.value = '';
                    return;
                }
                
                // Check file type
                const validTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
                if (!validTypes.includes(file.type)) {
                    alert('Please upload a valid image file (JPG, PNG, GIF, WebP)');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';

                    fileLabel.querySelector('.file-text').textContent = 'Change Image';
                    fileLabel.querySelector('.file-subtext').innerHTML = 
                        `${file.name}<br>${(file.size / 1024 / 1024).toFixed(2)} MB`;
                        
                    const imageNameInput = document.getElementById('image_name');
                    if (!imageNameInput.value.trim()) {
                        const fileName = file.name.replace(/\.[^/.]+$/, "");
                        imageNameInput.value = fileName;
                    }
                }

                reader.readAsDataURL(file);
            }
        }
    </script>
@endsection