@extends('auth.layouts.app')

@section('title', 'Create Publication - CITIESLAB')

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
            --color-primary: #1D546C;
            --color-accent: #2A9D8F;
            --color-light: #F7FAFC;
            --color-border: #E2E8F0;
            --color-dark: #2D3748;
            --color-medium: #4A5568;
            --color-danger: #E53E3E;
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
            min-height: 120px;
            resize: vertical;
            line-height: 1.6;
        }

        .checkbox-container {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
            padding: 0.75rem;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .checkbox-container:hover {
            background: var(--color-light);
        }

        .checkbox-input {
            width: 22px;
            height: 22px;
            border: 2px solid var(--color-border);
            border-radius: 6px;
            background: white;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .checkbox-input.checked {
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .checkbox-input.checked svg {
            color: white;
        }

        .checkbox-label {
            font-size: 1rem;
            color: var(--color-dark);
            font-weight: 500;
            user-select: none;
        }

        .checkbox-toggle {
            display: none;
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
            border: 2px solid var(--color-border);
        }

        .btn-cancel:hover {
            background: var(--color-light);
            border-color: var(--color-dark);
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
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

        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 1.5rem;
        }

        .visually-hidden {
            position: absolute;
            width: 1px;
            height: 1px;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            border: 0;
        }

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

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                min-width: auto;
            }

            .file-label {
                padding: 1.5rem;
            }

            .file-icon {
                width: 48px;
                height: 48px;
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

            .btn {
                padding: 0.875rem 1.5rem;
            }
        }

        /* Animation for notifications */
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes spin {
            from {
                transform: rotate(0deg);
            }
            to {
                transform: rotate(360deg);
            }
        }

        .animate-spin {
            animation: spin 1s linear infinite;
        }

        .notification {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            z-index: 9999;
            min-width: 300px;
            animation: slideIn 0.3s ease-out;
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
                    Create New Publication
                </h1>
                <p class="section-subtitle">Add a new publication to your portfolio</p>
            </div>

            <form action="{{ route('admin.publications.store') }}" method="POST" enctype="multipart/form-data"
                id="create-publication-form">
                @csrf

                <!-- Publication Details -->
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="title" id="title-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2v11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Title
                        </label>
                        <input type="text" class="form-control" id="title" name="title" value="{{ old('title') }}"
                            required placeholder="e.g., Sustainable Urban Development Report"
                            aria-required="true" aria-describedby="title-help">
                        <div id="title-help" class="visually-hidden">Enter the publication title</div>
                        @error('title')
                            <div class="error-message" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="badge_text">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Badge Text
                        </label>
                        <input type="text" class="form-control" id="badge_text" name="badge_text"
                            value="{{ old('badge_text') }}" placeholder="e.g., Featured, New, Research"
                            maxlength="50">
                        <p class="form-text">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Optional. Will appear as a colored badge on the publication (max 50 characters)
                        </p>
                        @error('badge_text')
                            <div class="error-message" role="alert">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                </div>

                <!-- Description -->
                <div class="form-group">
                    <label class="form-label required" for="description">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Description
                    </label>
                    <textarea class="form-control textarea" id="description" name="description" required
                        placeholder="Brief description of the publication...">{{ old('description') }}</textarea>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Provide a concise overview of the publication content
                    </p>
                    @error('description')
                        <div class="error-message" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Additional Publication Details -->
                <div class="grid-3">
                    <div class="form-group">
                        <label class="form-label" for="author">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Author(s)
                        </label>
                        <input type="text" class="form-control" id="author" name="author"
                            value="{{ old('author') }}" placeholder="e.g., John Doe, Jane Smith">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="publisher">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z" />
                            </svg>
                            Publisher
                        </label>
                        <input type="text" class="form-control" id="publisher" name="publisher"
                            value="{{ old('publisher') }}" placeholder="e.g., Springer, Elsevier">
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="publication_date">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Publication Date
                        </label>
                        <input type="date" class="form-control" id="publication_date" name="publication_date"
                            value="{{ old('publication_date') }}">
                    </div>
                </div>

                <!-- Category and Status -->
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="category_id">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                            </svg>
                            Category
                        </label>
                        <select class="form-control" id="category_id" name="category_id">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="form-group">
                        <label class="form-label required" for="status">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Status
                        </label>
                        <select class="form-control" id="status" name="status" required>
                            <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>Published</option>
                            <option value="archived" {{ old('status') == 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                </div>

                <!-- Publication Type -->
                <div class="form-group">
                    <label class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Publication Type
                    </label>

                    <div class="checkbox-container" role="checkbox" aria-checked="{{ old('is_external') ? 'true' : 'false' }}"
                         tabindex="0" aria-label="External Publication checkbox">
                        <input type="checkbox" id="is_external" name="is_external" value="1"
                            {{ old('is_external') ? 'checked' : '' }} class="checkbox-toggle">
                        <div class="checkbox-input {{ old('is_external') ? 'checked' : '' }}" id="checkbox-visual">
                            @if (old('is_external'))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            @endif
                        </div>
                        <span class="checkbox-label">External Publication (Link Only)</span>
                    </div>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Check if this publication is hosted externally (e.g., journal website, research gate)
                    </p>
                </div>

                <!-- External URL (Conditional) -->
                <div class="form-group" id="external_url_group"
                    style="display: {{ old('is_external') ? 'block' : 'none' }};">
                    <label class="form-label {{ old('is_external') ? 'required' : '' }}" for="external_url">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                        External URL
                    </label>
                    <input type="url" class="form-control" id="external_url" name="external_url"
                        value="{{ old('external_url') }}" placeholder="https://example.com/publication"
                        {{ old('is_external') ? 'required' : '' }}
                        pattern="https?://.+">
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Full URL to the external publication (must start with http:// or https://)
                    </p>
                    @error('external_url')
                        <div class="error-message" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- PDF Upload Section (Conditional) -->
                <div id="pdf_upload_section" style="display: {{ !old('is_external') ? 'block' : 'none' }};">
                    <div class="grid-2">
                        <div class="form-group">
                            <label class="form-label" for="pdf_name">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                PDF Display Name
                            </label>
                            <input type="text" class="form-control" id="pdf_name" name="pdf_name"
                                value="{{ old('pdf_name') }}" placeholder="e.g., Report Title v1.0">
                            <p class="form-text">
                                Optional. Custom name for the PDF file when downloaded
                            </p>
                        </div>

                        <div class="form-group">
                            <label class="form-label {{ !old('is_external') ? 'required' : '' }}" for="pdf_file">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                PDF File
                            </label>
                            <div class="file-input-container">
                                <input type="file" class="file-input" id="pdf_file" name="pdf_file" accept=".pdf"
                                    {{ !old('is_external') ? 'required' : '' }}>
                                <label for="pdf_file" class="file-label">
                                    <div class="file-icon">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                        </svg>
                                    </div>
                                    <div class="file-text">Click to upload PDF or drag and drop</div>
                                    <div class="file-subtext">PDF files only (Maximum size: 10MB)</div>
                                </label>
                            </div>
                            @error('pdf_file')
                                <div class="error-message" role="alert">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                    </svg>
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Image Upload -->
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="image_name">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Image Name
                        </label>
                        <input type="text" class="form-control" id="image_name" name="image_name"
                            value="{{ old('image_name') }}" placeholder="e.g., publication-cover">
                        <p class="form-text">
                            Optional. Custom name for the image file
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="image">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        Cover Image
                    </label>
                    <div class="file-input-container">
                        <input type="file" class="file-input" id="image" name="image" accept="image/*">
                        <label for="image" class="file-label">
                            <div class="file-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="file-text">Click to upload image or drag and drop</div>
                            <div class="file-subtext">JPG, PNG, GIF, WEBP (Maximum size: 5MB)</div>
                        </label>
                    </div>
                    <div id="image-preview-container" class="preview-container"></div>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Optional. Recommended size: 800x600px
                    </p>
                    @error('image')
                        <div class="error-message" role="alert">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- SEO Fields -->
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label" for="news_keywords">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 20l4-16m2 16l4-16M6 9h14M4 15h14" />
                            </svg>
                            News Keywords
                        </label>
                        <textarea class="form-control textarea" id="news_keywords" name="news_keywords"
                            placeholder="e.g., urban development, sustainability, research"
                            rows="3">{{ old('news_keywords') }}</textarea>
                        <p class="form-text">
                            Comma-separated keywords for SEO (will be auto-generated if empty)
                        </p>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="meta_description">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Meta Description
                        </label>
                        <textarea class="form-control textarea" id="meta_description" name="meta_description"
                            placeholder="Brief description for search engines..."
                            rows="3" maxlength="160">{{ old('meta_description') }}</textarea>
                        <p class="form-text">
                            Optional. Brief description for SEO (max 160 characters)
                        </p>
                    </div>
                </div>

                <!-- Image Keywords -->
                <div class="form-group">
                    <label class="form-label" for="image_keywords">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                        </svg>
                        Image Keywords
                    </label>
                    <input type="text" class="form-control" id="image_keywords" name="image_keywords"
                        value="{{ old('image_keywords') }}"
                        placeholder="e.g., publication cover, urban, research">
                    <p class="form-text">
                        Comma-separated keywords for the cover image (will be auto-generated if empty)
                    </p>
                </div>

                <!-- Action Buttons -->
                <div class="btn-group">
                    <a href="{{ route('admin.publications.index') }}" class="btn btn-cancel">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-submit" id="submit-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Create Publication
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle between external URL and PDF upload
            const isExternalCheckbox = document.getElementById('is_external');
            const checkboxVisual = document.getElementById('checkbox-visual');
            const externalUrlGroup = document.getElementById('external_url_group');
            const pdfUploadSection = document.getElementById('pdf_upload_section');
            const externalUrlInput = document.getElementById('external_url');
            const pdfFileInput = document.getElementById('pdf_file');
            const pdfNameInput = document.getElementById('pdf_name');
            const externalUrlLabel = externalUrlGroup?.querySelector('.form-label');
            const pdfFileLabel = pdfUploadSection?.querySelector('label[for="pdf_file"]');

            // Handle checkbox visual state
            if (checkboxVisual && isExternalCheckbox) {
                // Keyboard support for checkbox
                checkboxVisual.addEventListener('keydown', function(e) {
                    if (e.key === ' ' || e.key === 'Enter') {
                        e.preventDefault();
                        isExternalCheckbox.checked = !isExternalCheckbox.checked;
                        updateCheckboxVisual();
                        toggleFields();
                    }
                });

                checkboxVisual.addEventListener('click', function(e) {
                    e.preventDefault();
                    isExternalCheckbox.checked = !isExternalCheckbox.checked;
                    updateCheckboxVisual();
                    toggleFields();
                });

                isExternalCheckbox.addEventListener('change', function() {
                    updateCheckboxVisual();
                    toggleFields();
                });

                function updateCheckboxVisual() {
                    checkboxVisual.setAttribute('aria-checked', isExternalCheckbox.checked);
                    if (isExternalCheckbox.checked) {
                        checkboxVisual.classList.add('checked');
                        checkboxVisual.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    `;
                    } else {
                        checkboxVisual.classList.remove('checked');
                        checkboxVisual.innerHTML = '';
                    }
                }
            }

            // Toggle fields function
            function toggleFields() {
                if (isExternalCheckbox.checked) {
                    externalUrlGroup.style.display = 'block';
                    pdfUploadSection.style.display = 'none';

                    if (externalUrlInput) {
                        externalUrlInput.required = true;
                        externalUrlInput.setAttribute('aria-required', 'true');
                    }
                    if (externalUrlLabel) externalUrlLabel.classList.add('required');

                    if (pdfFileInput) {
                        pdfFileInput.required = false;
                        pdfFileInput.removeAttribute('aria-required');
                        pdfFileInput.value = '';
                    }
                    if (pdfNameInput) pdfNameInput.value = '';
                    if (pdfFileLabel) pdfFileLabel.classList.remove('required');
                } else {
                    externalUrlGroup.style.display = 'none';
                    pdfUploadSection.style.display = 'block';

                    if (externalUrlInput) {
                        externalUrlInput.required = false;
                        externalUrlInput.removeAttribute('aria-required');
                        externalUrlInput.value = '';
                    }
                    if (externalUrlLabel) externalUrlLabel.classList.remove('required');

                    if (pdfFileInput) {
                        pdfFileInput.required = true;
                        pdfFileInput.setAttribute('aria-required', 'true');
                    }
                    if (pdfFileLabel) pdfFileLabel.classList.add('required');
                }
            }

            // Initialize
            if (isExternalCheckbox) {
                toggleFields();
                updateCheckboxVisual();
            }

            // File upload drag and drop
            const fileLabels = document.querySelectorAll('.file-label');
            fileLabels.forEach(label => {
                const fileInput = label.parentElement.querySelector('.file-input');

                ['dragover', 'dragleave', 'drop'].forEach(eventName => {
                    label.addEventListener(eventName, function(e) {
                        e.preventDefault();
                        e.stopPropagation();

                        if (eventName === 'dragover') {
                            this.classList.add('dragover');
                        } else if (eventName === 'dragleave' || eventName === 'drop') {
                            this.classList.remove('dragover');
                        }
                    });
                });

                // Handle file selection
                if (fileInput) {
                    fileInput.addEventListener('change', function() {
                        if (this.files.length > 0) {
                            const fileName = this.files[0].name;
                            const fileText = label.querySelector('.file-text');
                            if (fileText) {
                                fileText.textContent = `Selected: ${fileName}`;
                            }
                            
                            // Image preview
                            if (this.id === 'image' && this.files[0].type.startsWith('image/')) {
                                previewImage(this.files[0]);
                            }
                        }
                    });
                }
            });

            // Image preview function
            function previewImage(file) {
                const previewContainer = document.getElementById('image-preview-container');
                const reader = new FileReader();
                
                reader.onload = function(e) {
                    previewContainer.innerHTML = `
                        <div class="preview-title">Image Preview:</div>
                        <img src="${e.target.result}" 
                             class="image-preview" 
                             alt="Preview of ${file.name}"
                             onerror="this.style.display='none'">
                    `;
                };
                
                reader.readAsDataURL(file);
            }

            // Form validation
            function validateForm() {
                let isValid = true;
                const errors = [];
                
                // Check if external publication has URL
                if (isExternalCheckbox.checked) {
                    if (!externalUrlInput.value.trim()) {
                        errors.push('External URL is required for external publications');
                        isValid = false;
                        externalUrlInput.style.borderColor = 'var(--color-danger)';
                    } else if (!externalUrlInput.validity.valid) {
                        errors.push('Please enter a valid URL starting with http:// or https://');
                        isValid = false;
                        externalUrlInput.style.borderColor = 'var(--color-danger)';
                    }
                } else {
                    // Check if internal publication has PDF
                    if (!pdfFileInput.files.length) {
                        errors.push('PDF file is required for internal publications');
                        isValid = false;
                        pdfFileInput.closest('.file-input-container').style.borderColor = 'var(--color-danger)';
                    }
                }
                
                // Check required fields
                const requiredFields = form.querySelectorAll('[required]');
                requiredFields.forEach(field => {
                    if (!field.value.trim() && field.id !== 'external_url') {
                        isValid = false;
                        field.style.borderColor = 'var(--color-danger)';
                        
                        // Find error message
                        const errorDiv = field.closest('.form-group').querySelector('.error-message');
                        if (!errorDiv) {
                            const errorMessage = document.createElement('div');
                            errorMessage.className = 'error-message';
                            errorMessage.innerHTML = `
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                                </svg>
                                This field is required
                            `;
                            field.closest('.form-group').appendChild(errorMessage);
                        }
                    }
                });
                
                return { isValid, errors };
            }

            // Form submission
            const form = document.getElementById('create-publication-form');
            const submitBtn = document.getElementById('submit-btn');

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Clear previous error styles
                    form.querySelectorAll('.form-control').forEach(field => {
                        field.style.borderColor = '';
                    });
                    
                    // Clear custom error messages
                    form.querySelectorAll('.error-message').forEach(error => {
                        if (!error.hasAttribute('data-server-error')) {
                            error.remove();
                        }
                    });

                    // Validate form
                    const validation = validateForm();
                    
                    if (!validation.isValid) {
                        e.preventDefault();
                        
                        // Show first error
                        if (validation.errors.length > 0) {
                            showNotification(validation.errors[0], 'error');
                        } else {
                            showNotification('Please fill in all required fields.', 'error');
                        }
                        
                        // Scroll to first error
                        const firstError = form.querySelector('[style*="border-color: var(--color-danger)"]');
                        if (firstError) {
                            firstError.scrollIntoView({
                                behavior: 'smooth',
                                block: 'center'
                            });
                            firstError.focus();
                        }
                        return;
                    }

                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Creating...
                `;
                });
            }

            // Real-time validation
            form.addEventListener('input', function(e) {
                const field = e.target;
                if (field.hasAttribute('required') && field.value.trim()) {
                    field.style.borderColor = '';
                    const errorDiv = field.closest('.form-group').querySelector('.error-message:not([data-server-error])');
                    if (errorDiv) errorDiv.remove();
                }
            });

            // Notification function
            function showNotification(message, type = 'success') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(notif => notif.remove());

                const notification = document.createElement('div');
                notification.className = `notification px-6 py-4 rounded-lg shadow-lg ${
                    type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
                }`;
                notification.setAttribute('role', 'alert');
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

                // Auto-remove after 5 seconds
                setTimeout(() => {
                    notification.style.opacity = '0';
                    notification.style.transform = 'translateX(100%)';
                    setTimeout(() => notification.remove(), 300);
                }, 5000);
            }

            // Mark server-side error messages
            document.querySelectorAll('.error-message').forEach(error => {
                error.setAttribute('data-server-error', 'true');
            });
        });
    </script>
@endsection