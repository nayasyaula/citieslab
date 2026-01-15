@extends('auth.layouts.app')

@section('title', 'Create News - CITIESLAB')

@section('content')
    <style>
        /* ===== VARIABLES & BASE STYLES ===== */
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
        }

        .container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* ===== CARD STYLES ===== */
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

        /* ===== FORM ELEMENTS ===== */
        .form-group {
            margin-bottom: 1.75rem;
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
            border: 2px solid var(--color-border);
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

        /* ===== RADIO BUTTON STYLING ===== */
        .radio-group {
            display: flex;
            gap: 1.5rem;
            flex-wrap: wrap;
            margin-top: 0.5rem;
        }

        .radio-item {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.75rem 1rem;
            border-radius: 10px;
            border: 2px solid var(--color-border);
            background: white;
            transition: all 0.3s ease;
            min-width: 120px;
        }

        .radio-item:hover {
            border-color: var(--color-primary);
            background: var(--color-light);
        }

        .radio-item.selected {
            border-color: var(--color-primary);
            background: rgba(29, 84, 108, 0.1);
        }

        .radio-input {
            width: 20px;
            height: 20px;
            border: 2px solid var(--color-border);
            border-radius: 50%;
            position: relative;
            transition: all 0.3s ease;
            flex-shrink: 0;
        }

        .radio-item.selected .radio-input {
            border-color: var(--color-primary);
        }

        .radio-item.selected .radio-input::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 10px;
            height: 10px;
            background: var(--color-primary);
            border-radius: 50%;
        }

        .radio-label {
            font-weight: 500;
            color: var(--color-dark);
            user-select: none;
        }

        .radio-toggle {
            display: none;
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

        /* ===== FILE UPLOAD STYLING ===== */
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
            transform: translateY(-2px);
        }

        .file-label.dragover {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.1);
            transform: scale(1.02);
        }

        .file-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 1.25rem;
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
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 0.5rem;
        }

        .image-preview {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid var(--color-border);
            object-fit: contain;
            background: var(--color-light);
            padding: 0.5rem;
        }

        /* ===== ERROR MESSAGES ===== */
        .error-message {
            color: var(--color-danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.75rem;
            background: rgba(229, 62, 62, 0.1);
            border-radius: 6px;
            border-left: 3px solid var(--color-danger);
        }

        .error-message svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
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

        .btn-submit:active {
            transform: translateY(0);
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

        /* ===== LOADING STATE ===== */
        .btn.loading {
            position: relative;
            color: transparent;
        }

        .btn.loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        .btn-cancel.loading::after {
            border: 2px solid rgba(113, 128, 150, 0.3);
            border-top-color: var(--color-medium);
        }

        /* ===== RICH TEXT EDITOR ===== */
        .editor-container {
            border: 2px solid var(--color-border);
            border-radius: 12px;
            overflow: hidden;
            background: white;
        }

        .editor-toolbar {
            background: var(--color-light);
            padding: 1rem;
            border-bottom: 1px solid var(--color-border);
            display: flex;
            flex-wrap: wrap;
            gap: 0.5rem;
        }

        .editor-button {
            width: 36px;
            height: 36px;
            border: 1px solid var(--color-border);
            border-radius: 8px;
            background: white;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .editor-button:hover {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
        }

        .editor-content {
            min-height: 250px;
            padding: 1.5rem;
            font-family: inherit;
            font-size: 1rem;
            line-height: 1.6;
        }

        .editor-content:focus {
            outline: none;
        }

        .editor-content[contenteditable="true"]:empty:before {
            content: attr(placeholder);
            color: #A0AEC0;
            pointer-events: none;
        }

        /* ===== FORM VALIDATION STYLES ===== */
        .form-control.error {
            border-color: var(--color-danger);
            background: rgba(229, 62, 62, 0.05);
        }

        .form-control.success {
            border-color: var(--color-success);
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

            .section-title {
                font-size: 1.5rem;
            }

            .section-title svg {
                width: 24px;
                height: 24px;
            }

            .radio-group {
                flex-direction: column;
                gap: 0.75rem;
            }

            .radio-item {
                min-width: 100%;
            }

            .btn-group {
                flex-direction: column-reverse;
            }

            .btn {
                width: 100%;
                min-width: auto;
                padding: 0.875rem 1.5rem;
            }

            .editor-toolbar {
                justify-content: center;
            }

            .file-label {
                padding: 1.5rem;
            }

            .file-icon {
                width: 48px;
                height: 48px;
            }

            .file-icon svg {
                width: 24px;
                height: 24px;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.25rem;
            }

            .section-title {
                font-size: 1.25rem;
            }

            .form-control {
                padding: 0.875rem 1rem;
            }

            .editor-content {
                padding: 1rem;
                min-height: 200px;
            }

            .file-label {
                padding: 1rem;
            }

            .file-text {
                font-size: 1rem;
            }
        }

        /* ===== ANIMATIONS ===== */
        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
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

        @keyframes slideIn {
            from {
                transform: translateX(-20px);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .section-card {
            animation: fadeIn 0.5s ease;
        }

        .form-group {
            animation: slideIn 0.3s ease;
            animation-fill-mode: both;
        }

        .form-group:nth-child(1) {
            animation-delay: 0.1s;
        }

        .form-group:nth-child(2) {
            animation-delay: 0.2s;
        }

        .form-group:nth-child(3) {
            animation-delay: 0.3s;
        }

        .form-group:nth-child(4) {
            animation-delay: 0.4s;
        }

        .form-group:nth-child(5) {
            animation-delay: 0.5s;
        }

        .form-group:nth-child(6) {
            animation-delay: 0.6s;
        }

        .form-group:nth-child(7) {
            animation-delay: 0.7s;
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
                    Create New Article
                </h1>
                <p class="section-subtitle">Fill in the details below to publish a new news article</p>
            </div>

            <!-- Form -->
            <form action="{{ route('admin.news.store') }}" method="POST" enctype="multipart/form-data" id="newsForm">
                @csrf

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
                        value="{{ old('title') }}" placeholder="Enter a compelling headline..." required>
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

                <!-- Description Field -->
                <div class="form-group">
                    <label for="description" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Description
                    </label>
                    <textarea id="description" name="description" class="form-control textarea @error('description') error @enderror"
                        placeholder="Provide a brief summary of the article..." rows="3" required>{{ old('description') }}</textarea>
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
                            <label class="radio-item {{ old('status', 'draft') == $value ? 'selected' : '' }}">
                                <input type="radio" name="status" value="{{ $value }}" class="radio-toggle"
                                    {{ old('status', 'draft') == $value ? 'checked' : '' }}>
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
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Draft: Save for later | Published: Live on site | Archived: Hide from public view
                    </p>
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
                        value="{{ old('publish_date', date('Y-m-d')) }}" required>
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
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Choose when this article should be published (if status is "Published")
                    </p>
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
                    <div class="file-input-container">
                        <input type="file" id="image" name="image" class="file-input" accept="image/*"
                            onchange="previewImage(this)">
                        <label for="image_url" class="file-label" id="fileLabel">
                            <div class="file-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="file-text">Upload Featured Image</div>
                            <div class="file-subtext">Click to browse or drag & drop<br>Recommended: 1200×630px,
                                JPG/PNG/WebP</div>
                        </label>
                    </div>
                    @error('image_url')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    <div id="imagePreview" class="preview-container" style="display: none;">
                        <p class="preview-title">Image Preview:</p>
                        <img id="previewImage" class="image-preview" alt="Image preview">
                    </div>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Optional: A featured image makes your article more engaging
                    </p>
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
                        Create Article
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
                            document.querySelectorAll('.radio-item').forEach(r => r.classList.remove(
                                'selected'));
                            this.classList.add('selected');
                            const radio = this.querySelector('.radio-toggle');
                            if (radio) radio.checked = true;
                        });
                    });

                    // Editor functionality
                    const editor = document.getElementById('content');
                    const contentInput = document.getElementById('contentInput');
                    const editorButtons = document.querySelectorAll('.editor-button');

                    // Update hidden input on editor change
                    editor.addEventListener('input', function() {
                        contentInput.value = this.innerHTML;
                    });

                    // Set initial value
                    if (editor.innerHTML.trim()) {
                        contentInput.value = editor.innerHTML;
                    }

                    // Editor toolbar buttons
                    editorButtons.forEach(button => {
                        button.addEventListener('click', function(e) {
                            e.preventDefault();
                            const command = this.dataset.command;

                            if (command === 'createLink') {
                                const url = prompt('Enter the URL:');
                                if (url) {
                                    document.execCommand(command, false, url);
                                }
                            } else {
                                document.execCommand(command, false, null);
                            }
                            editor.focus();
                        });
                    });

                    // Drag and drop for file upload
                    const fileLabel = document.getElementById('fileLabel');
                    const fileInput = document.getElementById('image_url');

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
                            fileInput.files = files;
                            previewImage(fileInput);
                        }
                    });

                    // Form validation
                    const form = document.getElementById('newsForm');
                    const submitBtn = document.getElementById('submitBtn');

                    form.addEventListener('submit', function(e) {
                        // Update content input before submission
                        contentInput.value = editor.innerHTML;

                        // Validate required fields
                        const requiredFields = form.querySelectorAll('[required]');
                        let isValid = true;

                        requiredFields.forEach(field => {
                            if (!field.value.trim()) {
                                field.classList.add('error');
                                isValid = false;

                                // Add error message if not exists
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

                        if (!isValid) {
                            e.preventDefault();
                            // Scroll to first error
                            const firstError = form.querySelector('.error');
                            if (firstError) {
                                firstError.scrollIntoView({
                                    behavior: 'smooth',
                                    block: 'center'
                                });
                            }
                        } else {
                            // Show loading state
                            submitBtn.classList.add('loading');
                            submitBtn.disabled = true;
                            // Form will submit normally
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

                    // Image preview function
                    function previewImage(input) {
                        const preview = document.getElementById('previewImage');
                        const previewContainer = document.getElementById('imagePreview');
                        const fileLabel = document.getElementById('fileLabel');

                        if (input.files && input.files[0]) {
                            const reader = new FileReader();

                            reader.onload = function(e) {
                                preview.src = e.target.result;
                                previewContainer.style.display = 'block';

                                // Update file label
                                fileLabel.querySelector('.file-text').textContent = 'Change Image';
                                fileLabel.querySelector('.file-subtext').textContent = input.files[0].name;
                                fileLabel.querySelector('.file-icon').innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                `;
                            }

                            reader.readAsDataURL(input.files[0]);
                        }
                    }

                    // Set minimum date to today
                    document.getElementById('publish_date').min = new Date().toISOString().split('T')[0];
    </script>
@endsection
