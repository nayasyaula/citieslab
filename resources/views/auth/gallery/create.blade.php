@extends('auth.layouts.app')

@section('title', 'Create Gallery Item')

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
        }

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

        .image-preview {
            width: 100%;
            height: 200px;
            object-fit: cover;
            border-radius: 12px;
            background: var(--color-light);
            margin-bottom: 1rem;
            border: 2px solid #E2E8F0;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .checkbox-input {
            width: 20px;
            height: 20px;
            border: 2px solid #E2E8F0;
            border-radius: 6px;
            background: white;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .checkbox-input.checked {
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .checkbox-input.checked svg {
            color: white;
        }

        .checkbox-label {
            font-size: 0.95rem;
            color: var(--color-dark);
            font-weight: 500;
            user-select: none;
        }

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

        .btn svg {
            width: 20px;
            height: 20px;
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

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .error-container {
            margin-bottom: 1.5rem;
            padding: 1rem 1.25rem;
            background: #FEF2F2;
            border: 1px solid #FECACA;
            border-radius: 12px;
        }

        .error-title {
            font-weight: 600;
            color: #DC2626;
            margin-bottom: 0.5rem;
        }

        .error-list {
            list-style-type: disc;
            margin-left: 1.25rem;
            color: #B91C1C;
        }

        .text-sm {
            font-size: 0.875rem;
        }

        .text-gray-500 {
            color: #718096;
        }

        .mb-4 {
            margin-bottom: 1rem;
        }

        .mt-4 {
            margin-top: 1rem;
        }

        .hidden {
            display: none;
        }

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
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .section-card {
                padding: 1.75rem;
            }

            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                min-width: unset;
            }
        }
    </style>

<div class="container">
    <div class="section-card">
        <div class="section-header">
            <h1 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                New Gallery Item
            </h1>
            <p class="section-subtitle">Create a new gallery item below</p>
        </div>

        @if ($errors->any())
            <div class="error-container">
                <h3 class="error-title">Please fix the following errors:</h3>
                <ul class="error-list">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.gallery.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid-2">
                <!-- Left Column - Image Upload & SEO -->
                <div>
                    <div class="form-group">
                        <label class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Gallery Image
                        </label>

                        <div class="file-input-container">
                            <input type="file" name="image" id="image" accept="image/*" class="file-input" required>
                            <label class="file-label" for="image">
                                <div class="file-icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                </div>
                                <div class="file-text">Click to upload or drag and drop</div>
                                <div class="file-subtext">PNG, JPG up to 5MB (Recommended: 800x600px)</div>
                            </label>
                        </div>
                        <div id="image-preview" class="mt-4 hidden">
                            <img src="" alt="Image preview" class="image-preview">
                            <p class="text-sm text-gray-500">Image preview</p>
                        </div>
                    </div>

                    <!-- SEO Section -->
                    <div class="seo-section">
                        <h3 class="seo-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            SEO & Image Optimization
                        </h3>
                        
                        <div class="form-group">
                            <label class="form-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                                </svg>
                                Custom Image Name
                            </label>
                            <input type="text" 
                                   name="image_name" 
                                   value="{{ old('image_name') }}" 
                                   class="form-control" 
                                   placeholder="e.g., my-custom-image-name"
                                   id="image_name">
                            <small class="form-text">
                                Will be saved as: <span id="filename-preview" class="text-blue-600">image-name.jpg</span>
                            </small>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                                </svg>
                                Image Keywords
                            </label>
                            <input type="text" 
                                   name="image_keywords" 
                                   value="{{ old('image_keywords') }}" 
                                   class="form-control" 
                                   placeholder="e.g., landscape, nature, mountain, sunset"
                                   id="image_keywords">
                            <small class="form-text">Separate with commas. Helps with SEO and search.</small>
                            <button type="button" class="btn-generate" id="generate-keywords">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M13 10V3L4 14h7v7l9-11h-7z" />
                                </svg>
                                Auto-generate from Title
                            </button>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z" />
                                </svg>
                                Description
                            </label>
                            <textarea name="description" 
                                      class="form-control" 
                                      rows="3"
                                      placeholder="Describe this image for better SEO">{{ old('description') }}</textarea>
                        </div>

                        <div class="form-group">
                            <label class="form-label">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                Alt Text
                            </label>
                            <input type="text" 
                                   name="alt_text" 
                                   value="{{ old('alt_text') }}" 
                                   class="form-control" 
                                   placeholder="Alternative text for screen readers"
                                   id="alt_text">
                            <small class="form-text">Will auto-generate from title if empty.</small>
                        </div>
                    </div>
                </div>

                <!-- Right Column - Form Fields -->
                <div>
                    <div class="form-group">
                        <label class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                            </svg>
                            Title
                        </label>
                        <input type="text" 
                               name="title" 
                               value="{{ old('title') }}" 
                               class="form-control" 
                               placeholder="e.g., PENINEL" 
                               required
                               id="title">
                    </div>

                    <div class="form-group">
                        <label class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                            </svg>
                            Subtitle
                        </label>
                        <input type="text" 
                               name="subtitle" 
                               value="{{ old('subtitle') }}" 
                               class="form-control" 
                               placeholder="e.g., Professional Planning" 
                               required
                               id="subtitle">
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            Category
                        </label>
                        <select name="category_id" class="form-control">
                            <option value="">No Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 5l7 7-7 7" />
                            </svg>
                            Display Order
                        </label>
                        <input type="number" 
                               name="order" 
                               value="{{ old('order', $nextOrder ?? 1) }}" 
                               class="form-control" 
                               min="1">
                    </div>

                    <div class="checkbox-container">
                        <input type="checkbox" 
                               name="is_active" 
                               value="1" 
                               {{ old('is_active', true) ? 'checked' : '' }} 
                               class="hidden" 
                               id="is_active">
                        <div class="checkbox-input {{ old('is_active', true) ? 'checked' : '' }}" id="checkbox-visual">
                            @if (old('is_active', true))
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            @endif
                        </div>
                        <label for="is_active" class="checkbox-label">Active Gallery Item</label>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.gallery.index') }}" class="btn btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn btn-submit" id="submit-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Create Gallery Item
                </button>
            </div>
        </form>
    </div>
</div>

<style>
    .seo-section {
        background: #f8fafc;
        border: 2px solid #e2e8f0;
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 2rem;
    }

    .seo-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-dark);
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-bottom: 1.5rem;
        padding-bottom: 0.75rem;
        border-bottom: 2px solid #e2e8f0;
    }

    .seo-title svg {
        width: 24px;
        height: 24px;
        color: var(--color-primary);
    }

    .btn-generate {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        background: #3b82f6;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-size: 0.875rem;
        font-weight: 500;
        border: none;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 0.5rem;
    }

    .btn-generate:hover {
        background: #2563eb;
        transform: translateY(-1px);
    }

    .btn-generate svg {
        width: 16px;
        height: 16px;
    }

    .form-text {
        font-size: 0.875rem;
        color: #64748b;
        margin-top: 0.5rem;
        display: block;
    }

    #filename-preview {
        font-weight: 600;
        font-family: monospace;
        background: #f1f5f9;
        padding: 0.25rem 0.5rem;
        border-radius: 4px;
        font-size: 0.875rem;
    }

    .grid-2 {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
    }

    @media (max-width: 768px) {
        .grid-2 {
            grid-template-columns: 1fr;
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Image preview
        const imageInput = document.getElementById('image');
        const imagePreview = document.getElementById('image-preview');
        const previewImg = imagePreview.querySelector('img');

        imageInput.addEventListener('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    previewImg.src = e.target.result;
                    imagePreview.classList.remove('hidden');
                    
                    // Auto-fill image name from filename
                    const fileName = this.files[0].name.replace(/\.[^/.]+$/, "");
                    if (!document.getElementById('image_name').value) {
                        document.getElementById('image_name').value = fileName;
                        updateFilenamePreview();
                    }
                }.bind(this);
                reader.readAsDataURL(this.files[0]);
            }
        });

        // File upload drag & drop
        const fileLabel = document.querySelector('.file-label');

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
            if (e.dataTransfer.files.length) {
                imageInput.files = e.dataTransfer.files;
                const event = new Event('change', { bubbles: true });
                imageInput.dispatchEvent(event);
            }
        });

        // Auto-generate filename preview
        const titleInput = document.getElementById('title');
        const imageNameInput = document.getElementById('image_name');
        const filenamePreview = document.getElementById('filename-preview');
        
        function updateFilenamePreview() {
            const name = imageNameInput.value || titleInput.value || 'image-name';
            const cleanName = name.toLowerCase()
                .replace(/[^a-z0-9]/g, '-')
                .replace(/-+/g, '-')
                .replace(/^-|-$/g, '');
            filenamePreview.textContent = cleanName + '.jpg';
        }
        
        titleInput.addEventListener('input', updateFilenamePreview);
        imageNameInput.addEventListener('input', updateFilenamePreview);
        updateFilenamePreview();
        
        // Auto-generate keywords
        document.getElementById('generate-keywords').addEventListener('click', function() {
            const title = document.getElementById('title').value;
            const subtitle = document.getElementById('subtitle').value;
            
            if (!title) {
                alert('Please enter a title first');
                return;
            }
            
            // Extract keywords from title and subtitle
            let keywords = [];
            
            // Common words to exclude
            const excludeWords = ['the', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for', 'of', 'with', 'by'];
            
            // Get words from title
            const titleWords = title.toLowerCase().split(/[\s,]+/);
            keywords = keywords.concat(titleWords.filter(word => 
                word.length > 2 && !excludeWords.includes(word)
            ));
            
            // Get words from subtitle if exists
            if (subtitle) {
                const subtitleWords = subtitle.toLowerCase().split(/[\s,]+/);
                keywords = keywords.concat(subtitleWords.filter(word => 
                    word.length > 2 && !excludeWords.includes(word)
                ));
            }
            
            // Remove duplicates and limit to 8 keywords
            keywords = [...new Set(keywords)].slice(0, 8);
            
            if (keywords.length > 0) {
                document.getElementById('image_keywords').value = keywords.join(', ');
            } else {
                document.getElementById('image_keywords').value = title.toLowerCase();
            }
            
            // Auto-fill alt text if empty
            if (!document.getElementById('alt_text').value) {
                const altText = title + (subtitle ? ' - ' + subtitle : '');
                document.getElementById('alt_text').value = altText;
            }
        });
        
        // Auto-fill alt text when typing title or subtitle
        const altTextInput = document.getElementById('alt_text');
        const subtitleInput = document.getElementById('subtitle');
        
        function updateAltText() {
            if (!altTextInput.value) {
                const title = titleInput.value;
                const subtitle = subtitleInput.value;
                if (title) {
                    altTextInput.value = title + (subtitle ? ' - ' + subtitle : '');
                }
            }
        }
        
        titleInput.addEventListener('input', updateAltText);
        subtitleInput.addEventListener('input', updateAltText);

        // Checkbox toggle
        const checkbox = document.getElementById('is_active');
        const checkboxVisual = document.getElementById('checkbox-visual');

        checkboxVisual.addEventListener('click', function() {
            checkbox.checked = !checkbox.checked;
            if (checkbox.checked) {
                checkboxVisual.classList.add('checked');
                checkboxVisual.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                `;
            } else {
                checkboxVisual.classList.remove('checked');
                checkboxVisual.innerHTML = '';
            }
        });

        // Form submission
        const form = document.querySelector('form');
        const submitBtn = document.getElementById('submit-btn');

        form.addEventListener('submit', function(e) {
            if (!form.checkValidity()) {
                e.preventDefault();
                return;
            }
            
            submitBtn.disabled = true;
            submitBtn.innerHTML = `
                <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>
                Creating...
            `;
        });
    });
</script>
@endsection