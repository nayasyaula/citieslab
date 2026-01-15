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

        .edit-indicator {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            white-space: nowrap;
            box-shadow: 0 4px 12px rgba(29, 84, 108, 0.2);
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
            margin-top: 0;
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

        /* ===== VERSION INFO ===== */
        .version-info {
            background: var(--color-light);
            padding: 1.25rem;
            border-radius: 12px;
            margin: 1.5rem 0;
            border-left: 4px solid var(--color-primary);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .version-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
            padding: 0.25rem 0;
        }

        .version-item:last-child {
            margin-bottom: 0;
        }

        .version-label {
            color: var(--color-medium);
            font-weight: 500;
        }

        .version-value {
            color: var(--color-dark);
            font-weight: 600;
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

        .alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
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

        /* ===== FORM ELEMENTS ===== */
        .form-group {
            margin-bottom: 2rem;
            position: relative;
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
            flex-shrink: 0;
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
            color: var(--color-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
            background: var(--color-background);
        }

        .form-control::placeholder {
            color: #A0AEC0;
        }

        .form-control.error {
            border-color: var(--color-danger);
            background: rgba(229, 62, 62, 0.02);
        }

        .form-control.error:focus {
            box-shadow: 0 0 0 4px rgba(229, 62, 62, 0.1);
        }

        .form-text {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            line-height: 1.5;
        }

        .form-text svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        .textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
            padding: 1rem 1.25rem;
        }

        /* ===== ERROR MESSAGES ===== */
        .error-message {
            color: var(--color-danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: fadeIn 0.3s ease;
        }

        .error-message svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-5px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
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
            transform: translateY(-2px);
        }

        .radio-item.selected {
            background: linear-gradient(135deg, rgba(29, 84, 108, 0.1) 0%, rgba(42, 157, 143, 0.1) 100%);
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

        /* ===== EDITOR STYLES ===== */
        .editor-container {
            border: 2px solid var(--color-border);
            border-radius: 12px;
            overflow: hidden;
            background: var(--color-background);
            transition: border-color 0.3s ease;
        }

        .editor-container:focus-within {
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .editor-toolbar {
            display: flex;
            gap: 0.5rem;
            padding: 0.75rem 1rem;
            background: var(--color-light);
            border-bottom: 1px solid var(--color-border);
            flex-wrap: wrap;
        }

        .editor-button {
            padding: 0.5rem 0.75rem;
            border: 1px solid var(--color-border);
            background: var(--color-background);
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.2s ease;
            color: var(--color-medium);
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 32px;
            height: 32px;
        }

        .editor-button:hover {
            background: var(--color-primary);
            color: white;
            border-color: var(--color-primary);
            transform: translateY(-1px);
        }

        .editor-content {
            min-height: 300px;
            max-height: 500px;
            overflow-y: auto;
            padding: 1.25rem;
            font-size: 1rem;
            line-height: 1.6;
            color: var(--color-dark);
            outline: none;
        }

        .editor-content:empty:before {
            content: attr(placeholder);
            color: #A0AEC0;
            pointer-events: none;
        }

        /* ===== IMAGE UPLOAD ===== */
        .current-image-container {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1rem 0;
            border: 2px solid var(--color-border);
            transition: all 0.3s ease;
        }

        .current-image-container.removing {
            opacity: 0.5;
            pointer-events: none;
            background: rgba(229, 62, 62, 0.05);
        }

        .current-image-title {
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1rem;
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
            flex-shrink: 0;
        }

        .current-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .current-image:hover img {
            transform: scale(1.05);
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

        .remove-image-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--color-danger);
            border: 2px solid var(--color-danger);
            padding: 0.75rem 1.25rem;
            border-radius: 8px;
            font-size: 0.875rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .remove-image-btn:hover:not(:disabled) {
            background: var(--color-danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(229, 62, 62, 0.3);
        }

        .remove-image-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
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
            transform: translateY(-2px);
        }

        .file-label.dragover {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.1);
            border-style: solid;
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
            transition: transform 0.3s ease;
        }

        .file-label:hover .file-icon {
            transform: scale(1.05);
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
            animation: fadeIn 0.3s ease;
        }

        .preview-title {
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .preview-title svg {
            width: 18px;
            height: 18px;
        }

        .image-preview {
            width: 200px;
            height: 150px;
            border-radius: 10px;
            object-fit: cover;
            border: 3px solid white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .image-preview:hover {
            transform: scale(1.02);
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

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }

            to {
                transform: rotate(360deg);
            }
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

            .section-title-wrapper {
                flex-direction: column;
                align-items: flex-start;
            }

            .edit-indicator {
                margin-left: 0;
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

            .editor-content {
                min-height: 250px;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .form-label {
                font-size: 1rem;
            }

            .form-control {
                padding: 0.875rem 1rem;
            }

            .file-label {
                padding: 1.5rem;
            }

            .file-icon {
                width: 48px;
                height: 48px;
            }

            .image-preview {
                width: 100%;
                height: 200px;
            }
        }

        /* ===== UTILITY CLASSES ===== */
        .hidden {
            display: none !important;
        }

        .text-center {
            text-align: center;
        }

        .mt-1 {
            margin-top: 0.5rem;
        }

        .mt-2 {
            margin-top: 1rem;
        }

        .mt-3 {
            margin-top: 1.5rem;
        }

        .mt-4 {
            margin-top: 2rem;
        }

        .mb-1 {
            margin-bottom: 0.5rem;
        }

        .mb-2 {
            margin-bottom: 1rem;
        }

        .mb-3 {
            margin-bottom: 1.5rem;
        }

        .mb-4 {
            margin-bottom: 2rem;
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
                <div class="alert alert-success" style="margin-bottom: 2rem;">
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <!-- Form -->
            <form action="{{ route('admin.news.update', $news) }}" method="POST" enctype="multipart/form-data"
                id="newsForm">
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

                <!-- Description Field -->
                <div class="form-group">
                    <label for="description" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Short Description
                    </label>
                    <textarea id="description" name="description" class="form-control textarea @error('description') error @enderror"
                        placeholder="Provide a brief summary of the article..." rows="3" required>{{ old('description', $news->description) }}</textarea>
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
                    <label for="publish_date" class="form-label">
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

                    <!-- Current Image -->
                    @if ($news->image_url)
                        <div class="current-image-container" id="currentImageContainer">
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
                                    <div class="image-name">Current featured image</div>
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
                        <label for="image_url" class="file-label" id="fileLabel">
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
                            <div class="file-subtext">
                                Click to browse or drag & drop<br>
                                Recommended: 1200×630px, JPG/PNG/WebP
                            </div>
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
                        <p class="preview-title">New Image Preview:</p>
                        <img id="previewImage" class="image-preview" alt="Image preview">
                    </div>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ $news->image_url ? 'Upload a new image to replace the current one' : 'Optional: A featured image makes your article more engaging' }}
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
                        Update Article
                    </button>
                </div>
            </form>

        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize base functionality from create page
            const createScripts = {
                initRadioButtons: function() {
                    document.querySelectorAll('.radio-item').forEach(item => {
                        item.addEventListener('click', function() {
                            document.querySelectorAll('.radio-item').forEach(r => r
                                .classList.remove('selected'));
                            this.classList.add('selected');
                            const radio = this.querySelector('.radio-toggle');
                            if (radio) radio.checked = true;
                        });
                    });
                },

                initEditor: function() {
                    const editor = document.getElementById('content');
                    const contentInput = document.getElementById('contentInput');

                    // Initialize editor content
                    editor.innerHTML = contentInput.value;

                    editor.addEventListener('input', function() {
                        contentInput.value = this.innerHTML;
                    });

                    // Editor toolbar buttons
                    const editorButtons = document.querySelectorAll('.editor-button');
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
                            contentInput.value = editor.innerHTML;
                        });
                    });
                },

                initFileUpload: function() {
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
                            window.previewImage(fileInput);
                        }
                    });
                },

                initFormValidation: function() {
                    const form = document.getElementById('newsForm');
                    const submitBtn = document.getElementById('submitBtn');

                    form.addEventListener('submit', function(e) {
                        const contentInput = document.getElementById('contentInput');
                        const editor = document.getElementById('content');
                        contentInput.value = editor.innerHTML;

                        const requiredFields = form.querySelectorAll('[required]');
                        let isValid = true;

                        requiredFields.forEach(field => {
                            if (!field.value.trim()) {
                                field.classList.add('error');
                                isValid = false;

                                if (!field.nextElementSibling?.classList.contains(
                                        'error-message')) {
                                    const errorDiv = document.createElement('div');
                                    errorDiv.className = 'error-message';
                                    errorDiv.innerHTML = `
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    This field is required
                                `;
                                    field.parentNode.insertBefore(errorDiv, field
                                        .nextSibling);
                                }
                            } else {
                                field.classList.remove('error');
                                const errorMsg = field.nextElementSibling;
                                if (errorMsg && errorMsg.classList.contains(
                                        'error-message')) {
                                    errorMsg.remove();
                                }
                            }
                        });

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
                        }
                    });

                    form.querySelectorAll('[required]').forEach(field => {
                        field.addEventListener('input', function() {
                            if (this.value.trim()) {
                                this.classList.remove('error');
                                const errorMsg = this.nextElementSibling;
                                if (errorMsg && errorMsg.classList.contains(
                                        'error-message')) {
                                    errorMsg.remove();
                                }
                            }
                        });
                    });
                },
            };

            // Initialize create page scripts
            createScripts.initRadioButtons();
            createScripts.initEditor();
            createScripts.initFileUpload();
            createScripts.initFormValidation();

            // EDIT PAGE SPECIFIC FUNCTIONALITY

            // Remove Image Button
            const removeImageBtn = document.getElementById('removeImageBtn');
            const removeImageInput = document.getElementById('removeImage');
            const currentImageContainer = document.getElementById('currentImageContainer');

            if (removeImageBtn) {
                removeImageBtn.addEventListener('click', function() {
                    if (confirm('Are you sure you want to remove the current image?')) {
                        removeImageInput.value = '1';
                        currentImageContainer.style.opacity = '0.5';
                        currentImageContainer.style.pointerEvents = 'none';
                        this.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Image will be removed
                    `;
                        this.disabled = true;
                        this.style.cursor = 'not-allowed';
                    }
                });
            }
            const modalCancel = document.getElementById('modalCancel');
            const modalConfirm = document.getElementById('modalConfirm');


            if (modalCancel) {
                modalCancel.addEventListener('click', function() {
                    document.body.style.overflow = '';
                });
            }

            if (modalConfirm) {
                modalConfirm.addEventListener('click', function(e) {
                    this.innerHTML = 'Deleting...';
                    this.disabled = true;
                    // Form will submit normally
                });
            }

            // Warn user about unsaved changes
            let formChanged = false;
            const form = document.getElementById('newsForm');

            // Track form changes
            const formInputs = form.querySelectorAll('input, textarea, select, [contenteditable]');
            formInputs.forEach(input => {
                if (input.hasAttribute('contenteditable')) {
                    input.addEventListener('input', () => formChanged = true);
                } else {
                    input.addEventListener('input', () => formChanged = true);
                    input.addEventListener('change', () => formChanged = true);
                }
            });

            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                }
            });

            // Reset formChanged on submit
            form.addEventListener('submit', function() {
                formChanged = false;
            });
        });

        // Image preview function
        window.previewImage = function(input) {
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
        };

        // Set minimum date to today for publish date
        // document.getElementById('publish_date').min = new Date().toISOString().split('T')[0];
        document.getElementById('publish_date').addEventListener('change', function() {
            if (this.value) {
                const today = new Date().toISOString().split('T')[0];
                if (this.value < today) {
                    alert('Publish date cannot be in the past. Please select today or a future date.');
                    this.value = today;
                }
            }
        });
    </script>
@endsection
