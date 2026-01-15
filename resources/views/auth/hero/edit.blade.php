{{-- resources/views/admin/hero/edit.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Edit ' . $pageConfig['name'] . ' Hero - CITIESLAB')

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
            --color-hover: rgba(29, 84, 108, 0.05);
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1.5rem;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid rgba(226, 232, 240, 0.8);
            position: relative;
            overflow: hidden;
        }

        .section-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 6px;
            height: 100%;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            border-radius: 6px 0 0 6px;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 2.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--color-light);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 0;
        }

        .section-title svg {
            width: 28px;
            height: 28px;
            color: var(--color-primary);
        }

        .section-badge {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            padding: 0.375rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.375rem;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 2rem;
        }

        .form-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 0.95rem;
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.75rem;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            color: var(--color-medium);
        }

        .form-label.required::after {
            content: '*';
            color: var(--color-danger);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--color-border);
            border-radius: 10px;
            font-size: 0.95rem;
            color: var(--color-dark);
            background: var(--color-light);
            transition: all 0.3s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
            background: white;
        }

        .textarea {
            min-height: 120px;
            resize: vertical;
            line-height: 1.5;
        }

        .form-text {
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
            font-size: 0.85rem;
            color: var(--color-medium);
            margin-top: 0.5rem;
            line-height: 1.4;
        }

        .form-text svg {
            width: 16px;
            height: 16px;
            color: var(--color-medium);
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .error-message {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--color-danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .error-message svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
        }

        /* Grid Layout */
        .grid-2 {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
        }

        /* Image Preview */
        .image-preview-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 2px solid var(--color-border);
            background: var(--color-light);
        }

        .image-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            display: block;
        }

        .image-overlay {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            background: linear-gradient(transparent, rgba(0, 0, 0, 0.7));
            padding: 1rem;
            color: white;
        }

        .image-text {
            font-size: 0.875rem;
            font-weight: 500;
        }

        .no-image {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 200px;
            border: 2px dashed var(--color-border);
            border-radius: 12px;
            background: var(--color-light);
            color: var(--color-medium);
            gap: 0.75rem;
        }

        .no-image svg {
            width: 48px;
            height: 48px;
            color: var(--color-medium);
            opacity: 0.6;
        }

        /* File Upload */
        .file-input-container {
            position: relative;
        }

        .file-input {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 2;
        }

        .file-label {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 2rem;
            border: 3px dashed var(--color-border);
            border-radius: 12px;
            background: var(--color-light);
            transition: all 0.3s ease;
            cursor: pointer;
            text-align: center;
            gap: 1rem;
        }

        .file-label:hover {
            border-color: var(--color-primary);
            background: var(--color-hover);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
        }

        .file-label.dragover {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.05);
        }

        .file-icon svg {
            width: 48px;
            height: 48px;
            color: var(--color-medium);
        }

        .file-text {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--color-dark);
        }

        .file-subtext {
            font-size: 0.875rem;
            color: var(--color-medium);
        }

        /* Alert */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
            border: 1px solid;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            color: var(--color-success);
            border-color: rgba(56, 161, 105, 0.2);
        }

        .alert-success svg {
            color: var(--color-success);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            color: var(--color-danger);
            border-color: rgba(229, 62, 62, 0.2);
        }

        .alert-error svg {
            color: var(--color-danger);
        }

        .alert-icon {
            width: 20px;
            height: 20px;
            flex-shrink: 0;
        }

        /* Buttons */
        .button-group {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--color-light);
        }

        .btn {
            padding: 0.875rem 2rem;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            transition: all 0.3s ease;
            cursor: pointer;
            border: 2px solid transparent;
            min-width: 140px;
        }

        .btn-secondary {
            background: white;
            color: var(--color-medium);
            border-color: var(--color-border);
        }

        .btn-secondary:hover {
            background: var(--color-light);
            border-color: var(--color-medium);
            transform: translateY(-2px);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.3);
        }

        /* Animations */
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

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .grid-2 {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .button-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .file-text {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .section-title {
                font-size: 1.5rem;
            }

            .file-label {
                padding: 1.5rem 1rem;
            }

            .file-icon svg {
                width: 36px;
                height: 36px;
            }
        }
    </style>

    <div class="container">
        <div class="section-card">
            <div class="section-header">
                <h1 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Edit {{ $pageConfig['name'] }} Hero
                </h1>
                <span class="section-badge">Main Banner</span>
            </div>

            @if (session('success'))
                <div class="alert alert-success">
                    <svg xmlns="http://www.w3.org/2000/svg" class="alert-icon" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            <form action="{{ route('admin.hero.update', $page) }}" method="POST" enctype="multipart/form-data" id="hero-form">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Title
                    </label>
                    <input type="text" name="title" id="title" 
                           value="{{ old('title', $hero->title) }}" 
                           class="form-control" 
                           placeholder="Enter hero title" 
                           required>
                    @error('title')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Subtitle
                    </label>
                    <textarea name="subtitle" id="subtitle" rows="3" 
                              class="form-control textarea" 
                              placeholder="Enter hero subtitle" 
                              required>{{ old('subtitle', $hero->subtitle) }}</textarea>
                    @error('subtitle')
                        <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Current Background Image
                        </label>
                        @if ($hero->hasImage())
                            <div class="image-preview-container">
                                <img src="{{ $hero->image_url }}" 
                                     alt="Current Hero Background" 
                                     class="image-preview"
                                     id="current-image-preview">
                                <div class="image-overlay">
                                    <span class="image-text">Current Background</span>
                                </div>
                            </div>
                            <div class="mt-2">
                                <label class="inline-flex items-center">
                                    <input type="checkbox" name="remove_image" value="1" class="rounded border-gray-300">
                                    <span class="ml-2 text-sm text-gray-600">Remove current image</span>
                                </label>
                            </div>
                        @else
                            <div class="no-image">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <span>No background image set</span>
                            </div>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                            </svg>
                            {{ $hero->hasImage() ? 'Change Background Image' : 'Upload Background Image' }}
                        </label>
                        <div class="file-input-container">
                            <input type="file" id="background-image" name="image" accept="image/*" class="file-input">
                            <label for="background-image" class="file-label" id="file-label">
                                <div class="file-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                </div>
                                <div class="file-text">Click to upload or drag and drop</div>
                                <div class="file-subtext">PNG, JPG, WEBP up to 5MB</div>
                            </label>
                        </div>
                        @error('image')
                            <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                        @enderror
                        <p class="form-text mt-2 text-sm text-gray-600">
                            Recommended size: 1920x600px for optimal display
                        </p>
                    </div>
                </div>

                <div class="button-group">
                    <a href="{{ route('admin.hero.index') }}" class="btn btn-secondary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Back to List
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="18" height="18">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Update {{ $pageConfig['name'] }} Hero
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File upload preview
            const fileInput = document.getElementById('background-image');
            const fileLabel = document.getElementById('file-label');
            
            if (fileInput) {
                fileInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const fileText = fileLabel.querySelector('.file-text');
                        const fileSubtext = fileLabel.querySelector('.file-subtext');
                        
                        fileText.textContent = file.name;
                        fileSubtext.textContent = `${(file.size / 1024 / 1024).toFixed(2)} MB`;
                        
                        // Preview image
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            // Show preview
                            const previewContainer = document.getElementById('preview-container');
                            if (previewContainer) previewContainer.remove();
                            
                            const newPreview = document.createElement('div');
                            newPreview.id = 'preview-container';
                            newPreview.className = 'mt-4';
                            newPreview.innerHTML = `
                                <p class="text-sm font-medium text-gray-700 mb-2">New Image Preview:</p>
                                <img src="${e.target.result}" 
                                     alt="Preview" 
                                     class="image-preview" 
                                     style="border: 2px solid #4ade80;">
                            `;
                            fileLabel.parentNode.insertBefore(newPreview, fileLabel.nextSibling);
                        };
                        reader.readAsDataURL(file);
                    }
                });
            }

            // Form submission loading state
            const form = document.getElementById('hero-form');
            if (form) {
                form.addEventListener('submit', function() {
                    const submitBtn = this.querySelector('.btn-primary');
                    const originalText = submitBtn.innerHTML;
                    
                    submitBtn.innerHTML = `
                        <svg class="animate-spin" width="18" height="18" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Updating...
                    `;
                    submitBtn.disabled = true;
                });
            }
        });
    </script>
@endsection