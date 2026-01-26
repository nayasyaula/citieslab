@extends('auth.layouts.app')

@section('title', 'Create New Event')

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
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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
        }

        .textarea {
            min-height: 150px;
            resize: vertical;
            line-height: 1.6;
        }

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

        .file-icon {
            width: 56px;
            height: 56px;
            margin: 0 auto 1.25rem;
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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

        .image-preview {
            max-width: 200px;
            max-height: 150px;
            border-radius: 8px;
            border: 2px solid var(--color-border);
            object-fit: contain;
            background: var(--color-light);
            padding: 0.5rem;
            margin-top: 1rem;
        }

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
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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

        /* Responsive */
        @media (max-width: 768px) {
            .container {
                padding: 0 0.75rem;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .radio-group {
                flex-direction: column;
            }

            .btn-group {
                flex-direction: column-reverse;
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
                    New Event
                </h1>
                <p class="section-subtitle">Create a new event below</p>
            </div>

            <form action="{{ route('admin.events.store') }}" method="POST" enctype="multipart/form-data" id="eventForm">
                @csrf

                <!-- Title -->
                <div class="form-group">
                    <label for="title" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        Event Title
                    </label>
                    <input type="text" id="title" name="title" class="form-control @error('title') error @enderror"
                        value="{{ old('title') }}" placeholder="Enter event title..." required>
                    @error('title')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Subtitle -->
                <div class="form-group">
                    <label for="subtitle" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Event Subtitle
                    </label>
                    <input type="text" id="subtitle" name="subtitle"
                        class="form-control @error('subtitle') error @enderror" value="{{ old('subtitle') }}"
                        placeholder="Enter event subtitle (optional)...">
                    @error('subtitle')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label for="description" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                        </svg>
                        Event Description
                    </label>
                    <textarea id="description" name="description" class="form-control textarea @error('description') error @enderror"
                        placeholder="Describe the event..." rows="6" required>{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Category -->
                <div class="form-group">
                    <label for="category_id" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Category
                    </label>
                    <div class="select-wrapper">
                        <select id="category_id" name="category_id"
                            class="form-control @error('category_id') error @enderror">
                            <option value="">Select Category (Optional)</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}"
                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('category_id')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Start Date -->
                <div class="form-group">
                    <label for="start_date" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Start Date (Optional)
                    </label>
                    <input type="datetime-local" id="start_date" name="start_date"
                        class="form-control @error('start_date') error @enderror" value="{{ old('start_date') }}">
                    @error('start_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- End Date -->
                <div class="form-group">
                    <label for="end_date" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        End Date (Optional)
                    </label>
                    <input type="datetime-local" id="end_date" name="end_date"
                        class="form-control @error('end_date') error @enderror" value="{{ old('end_date') }}">
                    @error('end_date')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Registration Link -->
                <div class="form-group">
                    <label for="register_url" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                        </svg>
                        Registration Link
                    </label>
                    <input type="url" id="register_url" name="register_url"
                        class="form-control @error('register_url') error @enderror" value="{{ old('register_url') }}"
                        placeholder="https://example.com/register">
                    @error('register_url')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Image Upload -->
                <div class="form-group">
                    <label class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Event Image
                    </label>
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
                            <div class="file-text">Upload Event Image</div>
                            <div class="file-subtext">Click to browse or drag & drop<br>Recommended: 1200×630px,
                                JPG/PNG/WebP, Max 5MB</div>
                        </label>
                    </div>
                    @error('image')
                        <div class="error-message">{{ $message }}</div>
                    @enderror

                    <!-- Image Name -->
                    <div class="form-group" style="margin-top: 1rem;">
                        <label for="image_name" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Image Name (Optional)
                        </label>
                        <input type="text" id="image_name" name="image_name"
                            class="form-control @error('image_name') error @enderror" value="{{ old('image_name') }}"
                            placeholder="Enter custom name for the image...">
                        @error('image_name')
                            <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="imagePreview" style="display: none;">
                        <img id="previewImage" class="image-preview" alt="Image preview">
                    </div>
                </div>

                <!-- Image Keywords -->
                <div class="form-group">
                    <label for="image_keywords" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Image Keywords (Optional)
                    </label>
                    <input type="text" id="image_keywords" name="image_keywords"
                        class="form-control @error('image_keywords') error @enderror" value="{{ old('image_keywords') }}"
                        placeholder="Comma-separated keywords for the image...">
                    <small class="text-muted">Leave blank to auto-generate from title</small>
                    @error('image_keywords')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Event Keywords -->
                <div class="form-group">
                    <label for="event_keywords" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Event Keywords (Optional)
                    </label>
                    <input type="text" id="event_keywords" name="event_keywords"
                        class="form-control @error('event_keywords') error @enderror" value="{{ old('event_keywords') }}"
                        placeholder="Comma-separated keywords for SEO...">
                    <small class="text-muted">Leave blank to auto-generate from title</small>
                    @error('event_keywords')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Meta Description -->
                <div class="form-group">
                    <label for="meta_description" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Meta Description (Optional)
                    </label>
                    <textarea id="meta_description" name="meta_description"
                        class="form-control textarea @error('meta_description') error @enderror"
                        placeholder="Brief description for search engines (max 160 characters)..." rows="3" maxlength="160">{{ old('meta_description') }}</textarea>
                    <small class="text-muted">Leave blank to auto-generate from description</small>
                    @error('meta_description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Status -->
                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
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
                                <span class="radio-label">{{ $label }}</span>
                            </label>
                        @endforeach
                    </div>
                    @error('status')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Buttons -->
                <div class="btn-group">
                    <button type="button" class="btn btn-cancel"
                        onclick="window.location.href='{{ route('admin.events.index') }}'">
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
                        Create Event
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

            // Check start date for auto-publish warning
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const statusRadios = document.querySelectorAll('input[name="status"]');

            function getSelectedStatus() {
                const selectedRadio = document.querySelector('input[name="status"]:checked');
                return selectedRadio ? selectedRadio.value : 'draft';
            }

            function checkStartDateForAutoPublish() {
                if (startDateInput.value) {
                    const startDate = new Date(startDateInput.value);
                    const now = new Date();

                    if (startDate <= now) {
                        const selectedStatus = getSelectedStatus();
                        if (selectedStatus === 'draft') {
                            // Tampilkan warning jika start_date sudah lewat dan status masih draft
                            const warningDiv = document.getElementById('autoPublishWarning');
                            if (!warningDiv) {
                                const warning = document.createElement('div');
                                warning.id = 'autoPublishWarning';
                                warning.className = 'error-message';
                                warning.style.backgroundColor = 'rgba(214, 158, 46, 0.1)';
                                warning.style.borderLeftColor = 'var(--color-warning)';
                                warning.style.color = 'var(--color-warning)';
                                warning.innerHTML =
                                    '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg> Start date has passed. Event will be auto-published to "Published" status.';
                                startDateInput.parentNode.appendChild(warning);
                            }
                        } else {
                            // Hapus warning jika ada
                            const warningDiv = document.getElementById('autoPublishWarning');
                            if (warningDiv) warningDiv.remove();
                        }
                    } else {
                        // Hapus warning jika start_date belum lewat
                        const warningDiv = document.getElementById('autoPublishWarning');
                        if (warningDiv) warningDiv.remove();
                    }
                } else {
                    // Hapus warning jika start_date kosong
                    const warningDiv = document.getElementById('autoPublishWarning');
                    if (warningDiv) warningDiv.remove();
                }
            }

            // Check saat start_date berubah
            if (startDateInput) {
                startDateInput.addEventListener('change', function() {
                    checkStartDateForAutoPublish();

                    // Update end date min
                    // Set min date for end_date based on start_date
                    if (endDateInput) {
                        startDateInput.addEventListener('change', function() {
                            if (this.value) {
                                // Set min untuk end_date sama dengan start_date (boleh tanggal sama)
                                endDateInput.min = this.value;

                                // Auto-set end_date jika kosong
                                if (!endDateInput.value) {
                                    // Default: end_date = start_date + 2 jam
                                    const startDate = new Date(this.value);
                                    const endDate = new Date(startDate.getTime() + 2 * 60 * 60 *
                                        1000); // +2 jam
                                    endDateInput.value = endDate.toISOString().slice(0, 16);
                                }
                            }
                        });

                        // Validasi tambahan: pastikan end_date tidak sebelum start_date
                        endDateInput.addEventListener('change', function() {
                            if (startDateInput.value && this.value) {
                                const startDate = new Date(startDateInput.value);
                                const endDate = new Date(this.value);

                                if (endDate < startDate) {
                                    // Jika end_date sebelum start_date, reset ke start_date + 2 jam
                                    const newEndDate = new Date(startDate.getTime() + 2 * 60 * 60 *
                                        1000);
                                    this.value = newEndDate.toISOString().slice(0, 16);

                                    // Tampilkan warning
                                    const warningDiv = document.getElementById('endDateWarning');
                                    if (!warningDiv) {
                                        const warning = document.createElement('div');
                                        warning.id = 'endDateWarning';
                                        warning.className = 'error-message';
                                        warning.style.backgroundColor = 'rgba(214, 158, 46, 0.1)';
                                        warning.style.borderLeftColor = 'var(--color-warning)';
                                        warning.style.color = 'var(--color-warning)';
                                        warning.innerHTML =
                                            '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" /></svg> End date was adjusted to be after start date.';
                                        this.parentNode.appendChild(warning);

                                        // Hapus warning setelah 3 detik
                                        setTimeout(() => {
                                            if (warning.parentNode) {
                                                warning.remove();
                                            }
                                        }, 3000);
                                    }
                                } else {
                                    // Hapus warning jika ada
                                    const warningDiv = document.getElementById('endDateWarning');
                                    if (warningDiv) warningDiv.remove();
                                }
                            }
                        });
                    }
                });
            }

            // Check saat status berubah
            statusRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    checkStartDateForAutoPublish();
                });
            });

            // Initial check
            checkStartDateForAutoPublish();

            // Form validation
            const form = document.getElementById('eventForm');
            const submitBtn = document.getElementById('submitBtn');

            form.addEventListener('submit', function(e) {
                // Check for auto-publish confirmation
                const selectedStatus = getSelectedStatus();
                if (selectedStatus === 'draft' && startDateInput.value) {
                    const startDate = new Date(startDateInput.value);
                    const now = new Date();

                    if (startDate <= now) {
                        if (!confirm(
                                'Start date has passed. Event will be auto-published to "Published" status. Continue?'
                            )) {
                            e.preventDefault();
                            return;
                        }
                    }
                }

                // Validate required fields
                const requiredFields = form.querySelectorAll('[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('error');
                        isValid = false;
                    } else {
                        field.classList.remove('error');
                    }
                });

                // Validate dates
                if (startDateInput.value && endDateInput.value) {
                    const startDate = new Date(startDateInput.value);
                    const endDate = new Date(endDateInput.value);

                    if (endDate < startDate) {
                        alert('End date must be after start date');
                        endDateInput.classList.add('error');
                        isValid = false;
                        e.preventDefault();
                    }
                }

                if (!isValid) {
                    e.preventDefault();
                    alert('Please fill in all required fields correctly.');
                } else {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.classList.add('loading');

                    // Update button text based on auto-publish status
                    if (selectedStatus === 'draft' && startDateInput.value) {
                        const startDate = new Date(startDateInput.value);
                        const now = new Date();
                        if (startDate <= now) {
                            submitBtn.innerHTML = 'Creating & Publishing...';
                        }
                    }
                }
            });

            // Set min date to today for publish_date
            const today = new Date().toISOString().split('T')[0];
            const publishDateInput = document.getElementById('publish_date');
            if (publishDateInput) {
                publishDateInput.min = today;
            }

            // Set min date for start_date to today
            if (startDateInput) {
                startDateInput.min = today;
            }

            // Set min date for end_date based on start_date
            if (endDateInput) {
                startDateInput.addEventListener('change', function() {
                    endDateInput.min = this.value;
                });
            }

            // Character counter for meta_description
            const metaDescription = document.getElementById('meta_description');
            if (metaDescription) {
                const counter = document.createElement('small');
                counter.className = 'text-muted';
                counter.style.display = 'block';
                counter.style.marginTop = '0.5rem';
                counter.style.fontSize = '0.875rem';
                counter.style.textAlign = 'right';
                counter.textContent = `${metaDescription.value.length}/160`;

                metaDescription.parentNode.appendChild(counter);

                metaDescription.addEventListener('input', function() {
                    counter.textContent = `${this.value.length}/160`;

                    // Add warning color when approaching limit
                    if (this.value.length > 150) {
                        counter.style.color = 'var(--color-warning)';
                    } else if (this.value.length > 160) {
                        counter.style.color = 'var(--color-danger)';
                    } else {
                        counter.style.color = '';
                    }
                });
            }

            // Auto-generate meta description from description if empty
            const descriptionInput = document.getElementById('description');
            if (metaDescription && descriptionInput) {
                descriptionInput.addEventListener('blur', function() {
                    if (!metaDescription.value.trim() && this.value.trim()) {
                        const truncated = this.value.substring(0, 160).trim();
                        metaDescription.value = truncated;
                        if (metaDescription.nextElementSibling && metaDescription.nextElementSibling
                            .className.includes('text-muted')) {
                            metaDescription.nextElementSibling.textContent = `${truncated.length}/160`;
                        }
                    }
                });
            }

            // Auto-generate keywords from title if empty
            const titleInput = document.getElementById('title');
            const eventKeywordsInput = document.getElementById('event_keywords');

            if (titleInput && eventKeywordsInput) {
                titleInput.addEventListener('blur', function() {
                    if (!eventKeywordsInput.value.trim() && this.value.trim()) {
                        // Generate keywords from title (remove common words, split by spaces)
                        const title = this.value.toLowerCase();
                        const commonWords = ['and', 'or', 'the', 'a', 'an', 'in', 'on', 'at', 'to', 'for',
                            'of', 'with', 'by'
                        ];
                        const words = title.split(/[\s,\-]+/).filter(word =>
                            word.length > 2 && !commonWords.includes(word)
                        );
                        eventKeywordsInput.value = words.slice(0, 5).join(', ');
                    }
                });
            }
        });

        function previewImage(input) {
            const preview = document.getElementById('previewImage');
            const previewContainer = document.getElementById('imagePreview');
            const fileLabel = document.getElementById('fileLabel');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    previewContainer.style.display = 'block';
                    preview.style.display = 'block';

                    // Update file label text
                    const fileName = input.files[0].name;
                    const fileText = fileLabel.querySelector('.file-text');
                    if (fileText) {
                        fileText.textContent = fileName;
                        fileText.style.color = 'var(--color-success)';
                    }

                    // Update file subtext to show size
                    const fileSubtext = fileLabel.querySelector('.file-subtext');
                    if (fileSubtext) {
                        const fileSize = (input.files[0].size / 1024 / 1024).toFixed(2);
                        fileSubtext.textContent = `${fileName} (${fileSize} MB) - Click to change`;
                    }
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                previewContainer.style.display = 'none';
                preview.style.display = 'none';

                // Reset file label
                const fileText = fileLabel.querySelector('.file-text');
                if (fileText) {
                    fileText.textContent = 'Upload Event Image';
                    fileText.style.color = '';
                }

                const fileSubtext = fileLabel.querySelector('.file-subtext');
                if (fileSubtext) {
                    fileSubtext.textContent =
                        'Click to browse or drag & drop\nRecommended: 1200×630px, JPG/PNG/WebP, Max 5MB';
                }
            }
        }

        // Drag and drop functionality
        document.addEventListener('DOMContentLoaded', function() {
            const fileInput = document.getElementById('image');
            const fileLabel = document.getElementById('fileLabel');

            if (fileLabel) {
                // Prevent default drag behaviors
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    fileLabel.addEventListener(eventName, preventDefaults, false);
                    document.body.addEventListener(eventName, preventDefaults, false);
                });

                // Highlight drop area when item is dragged over it
                ['dragenter', 'dragover'].forEach(eventName => {
                    fileLabel.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    fileLabel.addEventListener(eventName, unhighlight, false);
                });

                // Handle dropped files
                fileLabel.addEventListener('drop', handleDrop, false);
            }

            function preventDefaults(e) {
                e.preventDefault();
                e.stopPropagation();
            }

            function highlight(e) {
                fileLabel.classList.add('highlight');
                fileLabel.style.borderColor = 'var(--color-primary)';
                fileLabel.style.backgroundColor = 'rgba(29, 84, 108, 0.05)';
            }

            function unhighlight(e) {
                fileLabel.classList.remove('highlight');
                fileLabel.style.borderColor = '';
                fileLabel.style.backgroundColor = '';
            }

            function handleDrop(e) {
                const dt = e.dataTransfer;
                const files = dt.files;

                if (files.length) {
                    fileInput.files = files;
                    previewImage(fileInput);

                    // Trigger change event for validation
                    const event = new Event('change', {
                        bubbles: true
                    });
                    fileInput.dispatchEvent(event);
                }

                unhighlight(e);
            }
        });

        // Image size validation
        document.getElementById('image').addEventListener('change', function(e) {
            const file = e.target.files[0];
            const maxSize = 5 * 1024 * 1024; // 5MB in bytes

            if (file && file.size > maxSize) {
                alert('File size must be less than 5MB.');
                this.value = '';
                document.getElementById('imagePreview').style.display = 'none';

                // Reset file label
                const fileLabel = document.getElementById('fileLabel');
                const fileText = fileLabel.querySelector('.file-text');
                const fileSubtext = fileLabel.querySelector('.file-subtext');

                if (fileText) {
                    fileText.textContent = 'Upload Event Image';
                    fileText.style.color = '';
                }

                if (fileSubtext) {
                    fileSubtext.textContent =
                        'Click to browse or drag & drop\nRecommended: 1200×630px, JPG/PNG/WebP, Max 5MB';
                }
            }
        });

        // Real-time validation for URL fields
        const urlInput = document.getElementById('register_url');
        if (urlInput) {
            urlInput.addEventListener('blur', function() {
                if (this.value && !isValidUrl(this.value)) {
                    this.classList.add('error');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'error-message';
                    errorDiv.textContent = 'Please enter a valid URL (including http:// or https://)';

                    // Remove existing error message if any
                    const existingError = this.nextElementSibling;
                    if (existingError && existingError.className === 'error-message') {
                        existingError.remove();
                    }

                    this.parentNode.appendChild(errorDiv);
                } else {
                    this.classList.remove('error');
                    const existingError = this.nextElementSibling;
                    if (existingError && existingError.className === 'error-message') {
                        existingError.remove();
                    }
                }
            });
        }

        function isValidUrl(string) {
            try {
                new URL(string);
                return true;
            } catch (_) {
                return false;
            }
        }

        // Auto-save draft functionality (optional)
        let autoSaveTimer;
        const form = document.getElementById('eventForm');

        if (form) {
            const formInputs = form.querySelectorAll('input, textarea, select');

            formInputs.forEach(input => {
                input.addEventListener('input', function() {
                    clearTimeout(autoSaveTimer);
                    autoSaveTimer = setTimeout(() => {
                        // You can implement auto-save to localStorage here
                        // For example:
                        // const formData = new FormData(form);
                        // localStorage.setItem('eventDraft', JSON.stringify(Object.fromEntries(formData)));
                    }, 2000);
                });
            });

            // Load draft from localStorage on page load (optional)
            window.addEventListener('load', function() {
                const draft = localStorage.getItem('eventDraft');
                if (draft && confirm('You have a saved draft. Load it?')) {
                    // Implement draft loading logic here
                }
            });

            // Clear draft on successful submit
            form.addEventListener('submit', function() {
                localStorage.removeItem('eventDraft');
            });
        }
    </script>
@endsection
