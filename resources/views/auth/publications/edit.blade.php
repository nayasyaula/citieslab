@extends('auth.layouts.app')

@section('title', 'Edit Publication - CITIESLAB')

@section('content')
    @php
        use Illuminate\Support\Facades\Storage;
    @endphp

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

        .optional::after {
            content: '(Optional)';
            color: var(--color-medium);
            font-weight: normal;
            font-size: 0.875rem;
            margin-left: 0.5rem;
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

        .form-control::placeholder {
            color: #A0AEC0;
        }

        .form-text {
            font-size: 0.875rem;
            color: var(--color-medium);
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

        .current-file-section {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            border: 2px solid var(--color-border);
        }

        .current-file-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .current-file-title svg {
            width: 16px;
            height: 16px;
        }

        .current-file-content {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .current-file-preview {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            overflow: hidden;
            border: 2px solid var(--color-border);
            background: white;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .current-file-preview img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .current-file-info {
            flex: 1;
        }

        .current-file-name {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.25rem;
        }

        .current-file-size {
            font-size: 0.875rem;
            color: var(--color-medium);
        }

        .current-file-preview.pdf {
            background: linear-gradient(135deg, #f56565 0%, #e53e3e 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .current-file-preview.pdf svg {
            width: 40px;
            height: 40px;
        }

        .error-container {
            background: rgba(229, 62, 62, 0.1);
            border: 1px solid rgba(229, 62, 62, 0.2);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .error-title {
            color: var(--color-danger);
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .error-title svg {
            width: 20px;
            height: 20px;
        }

        .error-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .error-item {
            color: var(--color-danger);
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(229, 62, 62, 0.1);
            display: flex;
            align-items: flex-start;
            gap: 0.5rem;
        }

        .error-item:last-child {
            border-bottom: none;
        }

        .error-item svg {
            width: 16px;
            height: 16px;
            flex-shrink: 0;
            margin-top: 0.2rem;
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

        .btn svg {
            width: 20px;
            height: 20px;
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

        .image-preview {
            width: 100px;
            height: 100px;
            border-radius: 8px;
            object-fit: cover;
            border: 2px solid var(--color-border);
        }

        .preview-container {
            margin-bottom: 1.5rem;
        }

        .preview-title {
            font-size: 0.875rem;
            font-weight: 600;
            color: var(--color-medium);
            margin-bottom: 0.5rem;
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

            .grid-2 {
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

            .current-file-content {
                flex-direction: column;
                align-items: flex-start;
            }

            .current-file-preview {
                width: 100%;
                height: 150px;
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

            .current-file-section {
                padding: 1rem;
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
                    Edit Publication
                </h1>
                <p class="section-subtitle">Update publication details and files</p>
            </div>

            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-container">
                    <h3 class="error-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        Please fix the following errors:
                    </h3>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li class="error-item">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                {{ $error }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('admin.publications.update', $publication) }}" method="POST"
                enctype="multipart/form-data" id="edit-publication-form">
                @csrf
                @method('PUT')

                <!-- Publication Details -->
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label required" for="title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                            </svg>
                            Title
                        </label>
                        <input type="text" class="form-control" id="title" name="title"
                            value="{{ old('title', $publication->title) }}"
                            placeholder="e.g., Sustainable Urban Development Report" required>
                        @error('title')
                            <div class="error-message">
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
                        <label class="form-label optional" for="badge_text">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            Badge Text
                        </label>
                        <input type="text" class="form-control" id="badge_text" name="badge_text"
                            value="{{ old('badge_text', $publication->badge_text) }}"
                            placeholder="e.g., Featured, New, Research">
                        <p class="form-text">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Optional. Leave empty to remove badge
                        </p>
                        @error('badge_text')
                            <div class="error-message">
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
                    <label class="form-label optional" for="description">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h7" />
                        </svg>
                        Description
                    </label>
                    <textarea class="form-control textarea" id="description" name="description"
                        placeholder="Brief description of the publication...">{{ old('description', $publication->description) }}</textarea>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Provide a concise overview of the publication content
                    </p>
                    @error('description')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Current Image -->
                @if ($publication->image_url)
                    <div class="current-file-section">
                        <div class="current-file-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                            Current Cover Image
                        </div>
                        <div class="current-file-content">
                            @php
                                // Clean up the URL - remove domain and 'storage/'
                                $imagePath = $publication->image_url;
                                $imageUrl = null;

                                // Jika mengandung URL lengkap, ekstrak path-nya
                                if (str_contains($imagePath, 'http://') || str_contains($imagePath, 'https://')) {
                                    // Hapus domain dan 'storage/'
                                    $imagePath = str_replace(url('/storage/'), '', $imagePath);
                                    $imagePath = str_replace('storage/', '', $imagePath);

                                    // Cek apakah file ada di storage
                                    $fileExists = Storage::disk('public')->exists($imagePath);

                                    if ($fileExists) {
                                        $imageUrl = Storage::url($imagePath);
                                    } else {
                                        // Coba ekstrak hanya filename jika path kompleks
                                        $filename = basename($imagePath);
                                        $newPath = 'publications/images/' . $filename;
                                        $fileExists = Storage::disk('public')->exists($newPath);
                                        $imageUrl = $fileExists ? Storage::url($newPath) : $publication->image_url;
                                    }
                                } else {
                                    // Jika sudah path relatif
                                    $fileExists = Storage::disk('public')->exists($imagePath);
                                    $imageUrl = $fileExists ? Storage::url($imagePath) : null;
                                }

                                // Debug: Tampilkan informasi image
                                // echo "<!-- Debug: image_url = {$publication->image_url} -->";
                                // echo "<!-- Debug: processed_url = {$imageUrl} -->";
                                // echo "<!-- Debug: file_exists = " . ($fileExists ? 'true' : 'false') . " -->";

                            @endphp

                            <div class="current-file-preview">
                                @if ($imageUrl)
                                    <img src="{{ $imageUrl }}" alt="Current cover image" loading="lazy"
                                        onerror="this.onerror=null; this.src='data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTAwIiBoZWlnaHQ9IjEwMCIgdmlld0JveD0iMCAwIDEwMCAxMDAiIGZpbGw9Im5vbmUiIHhtbG5zPSJodHRwOi8vd3d3LnczLm9yZy8yMDAwL3N2ZyI+PHJlY3Qgd2lkdGg9IjEwMCIgaGVpZ2h0PSIxMDAiIGZpbGw9IiNmMmYyZjIiLz48dGV4dCB4PSI1MCUiIHk9IjUwJSIgZm9udC1mYW1pbHk9IkFyaWFsIiBmb250LXNpemU9IjEyIiBmaWxsPSIjNjY2IiB0ZXh0LWFuY2hvcj0ibWlkZGxlIiBkeT0iLjNlbSI+SW1hZ2UgRXJyb3I8L3RleHQ+PC9zdmc+';">
                                @else
                                    <div
                                        style="display:flex; align-items:center; justify-content:center; width:100%; height:100%; background:#f2f2f2; border-radius:8px; color:#666; font-size:12px;">
                                        Image Not Found
                                    </div>
                                @endif
                            </div>

                            <div class="current-file-info">
                                <div class="current-file-name">Cover Image</div>
                                <div class="current-file-size">
                                    Uploaded: {{ $publication->updated_at->format('M d, Y') }}
                                </div>
                                <div class="checkbox-container mt-2">
                                    <input type="checkbox" id="remove_image" name="remove_image" value="1"
                                        class="checkbox-toggle">
                                    <div class="checkbox-input" id="remove-image-checkbox">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif
                <!-- Image Upload -->
                <div class="form-group">
                    <label class="form-label {{ !$publication->image_url ? 'required' : 'optional' }}" for="image">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                        {{ $publication->image_url ? 'New Cover Image' : 'Cover Image' }}
                    </label>

                    <div class="file-input-container">
                        <input type="file" class="file-input" id="image" name="image" accept="image/*"
                            {{ !$publication->image_url ? 'required' : '' }}>
                        <label for="image" class="file-label">
                            <div class="file-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="file-text">
                                {{ $publication->image_url ? 'Replace Image' : 'Click to upload image or drag and drop' }}
                            </div>
                            <div class="file-subtext">JPG, PNG, GIF, SVG (Maximum size: 5MB)</div>
                        </label>
                    </div>
                    @error('image')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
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

                    <div class="checkbox-container">
                        <input type="checkbox" id="is_external" name="is_external" value="1"
                            {{ old('is_external', $publication->is_external) ? 'checked' : '' }} class="checkbox-toggle">
                        <div class="checkbox-input {{ old('is_external', $publication->is_external) ? 'checked' : '' }}"
                            id="checkbox-visual">
                            @if (old('is_external', $publication->is_external))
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

                <!-- External Link (Conditional) -->
                <div class="form-group" id="external_url_group"
                    style="display: {{ old('is_external', $publication->is_external) ? 'block' : 'none' }};">
                    <label class="form-label {{ $publication->is_external ? 'required' : '' }}" for="external_url">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                        External URL
                    </label>
                    <input type="url" class="form-control" id="external_url" name="external_url"
                        value="{{ old('external_url', $publication->external_url) }}"
                        placeholder="https://example.com/publication" {{ $publication->is_external ? 'required' : '' }}>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Full URL to the external publication
                    </p>
                    @error('external_url')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Current PDF -->
                @if ($publication->pdf_file && !$publication->is_external)
                    <div class="current-file-section">
                        <div class="current-file-title">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            Current PDF File
                        </div>
                        <div class="current-file-content">
                            <div class="current-file-preview pdf">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="current-file-info">
                                <div class="current-file-name">PDF Document</div>
                                <div class="current-file-size">
                                    <a href="{{ Storage::url($publication->pdf_file) }}" target="_blank"
                                        class="text-blue-600 hover:underline">
                                        View Current PDF
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- PDF Upload (Conditional) -->
                <div class="form-group" id="pdf_file_group"
                    style="display: {{ !$publication->is_external ? 'block' : 'none' }};">
                    <label
                        class="form-label {{ !$publication->is_external && !$publication->pdf_file ? 'required' : 'optional' }}"
                        for="pdf_file">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                        </svg>
                        {{ $publication->pdf_file && !$publication->is_external ? 'New PDF File' : 'PDF File' }}
                    </label>

                    <div class="file-input-container">
                        <input type="file" class="file-input" id="pdf_file" name="pdf_file" accept=".pdf"
                            {{ !$publication->is_external && !$publication->pdf_file ? 'required' : '' }}>
                        <label for="pdf_file" class="file-label">
                            <div class="file-icon">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                </svg>
                            </div>
                            <div class="file-text">
                                {{ $publication->pdf_file && !$publication->is_external ? 'Replace PDF File' : 'Click to upload PDF or drag and drop' }}
                            </div>
                            <div class="file-subtext">PDF files only (Maximum size: 20MB)</div>
                        </label>
                    </div>
                    @error('pdf_file')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Publication Status -->
                <div class="form-group">
                    <label class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                        </svg>
                        Publication Status
                    </label>

                    <div class="checkbox-container">
                        <input type="checkbox" id="is_published" name="is_published" value="1"
                            {{ old('is_published', $publication->is_published) ? 'checked' : '' }}
                            class="checkbox-toggle">
                        <div class="checkbox-input {{ old('is_published', $publication->is_published) ? 'checked' : '' }}"
                            id="checkbox-published">
                            @if (old('is_published', $publication->is_published))
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7" />
                                </svg>
                            @endif
                        </div>
                        <span class="checkbox-label">Published (visible to public)</span>
                    </div>
                    <p class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Uncheck to save as draft (hidden from public)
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
                        Update Publication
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
            const isPublishedCheckbox = document.getElementById('is_published');
            const checkboxPublished = document.getElementById('checkbox-published');
            const pdfFileGroup = document.getElementById('pdf_file_group');
            const pdfFileInput = document.getElementById('pdf_file');
            const externalUrlGroup = document.getElementById('external_url_group');
            const externalUrlInput = document.getElementById('external_url');
            const removeImageCheckbox = document.getElementById('remove_image');
            const removeImageVisual = document.getElementById('remove-image-checkbox');

            // Handle checkbox visual state for external type
            if (checkboxVisual && isExternalCheckbox) {
                checkboxVisual.addEventListener('click', function(e) {
                    e.preventDefault();
                    isExternalCheckbox.checked = !isExternalCheckbox.checked;
                    updateCheckboxVisual(checkboxVisual, isExternalCheckbox);
                    toggleFields();
                });

                isExternalCheckbox.addEventListener('change', function() {
                    updateCheckboxVisual(checkboxVisual, isExternalCheckbox);
                    toggleFields();
                });
            }

            // Handle checkbox visual state for published status
            if (checkboxPublished && isPublishedCheckbox) {
                checkboxPublished.addEventListener('click', function(e) {
                    e.preventDefault();
                    isPublishedCheckbox.checked = !isPublishedCheckbox.checked;
                    updateCheckboxVisual(checkboxPublished, isPublishedCheckbox);
                });

                isPublishedCheckbox.addEventListener('change', function() {
                    updateCheckboxVisual(checkboxPublished, isPublishedCheckbox);
                });
            }

            // Handle remove image checkbox
            if (removeImageCheckbox && removeImageVisual) {
                removeImageVisual.addEventListener('click', function(e) {
                    e.preventDefault();
                    removeImageCheckbox.checked = !removeImageCheckbox.checked;
                    updateCheckboxVisual(removeImageVisual, removeImageCheckbox);
                });

                removeImageCheckbox.addEventListener('change', function() {
                    updateCheckboxVisual(removeImageVisual, removeImageCheckbox);
                });
            }

            // Generic checkbox update function
            function updateCheckboxVisual(visualElement, checkboxElement) {
                if (checkboxElement.checked) {
                    visualElement.classList.add('checked');
                    visualElement.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                `;
                } else {
                    visualElement.classList.remove('checked');
                    visualElement.innerHTML = '';
                }
            }

            // Toggle fields function
            function toggleFields() {
                if (isExternalCheckbox.checked) {
                    externalUrlGroup.style.display = 'block';
                    pdfFileGroup.style.display = 'none';

                    // Make external URL required
                    if (externalUrlInput) {
                        externalUrlInput.required = true;
                    }

                    // Remove required from PDF input
                    if (pdfFileInput) {
                        pdfFileInput.required = false;
                        pdfFileInput.value = '';
                    }
                } else {
                    externalUrlGroup.style.display = 'none';
                    pdfFileGroup.style.display = 'block';

                    // Remove required from external URL
                    if (externalUrlInput) {
                        externalUrlInput.required = false;
                        externalUrlInput.value = '';
                    }

                    // Make PDF required only if no existing PDF
                    const hasExistingPDF =
                        {{ $publication->pdf_file && !$publication->is_external ? 'true' : 'false' }};
                    if (pdfFileInput) {
                        pdfFileInput.required = !hasExistingPDF;
                    }
                }
            }

            // Initialize checkboxes and fields
            if (isExternalCheckbox) {
                updateCheckboxVisual(checkboxVisual, isExternalCheckbox);
                updateCheckboxVisual(checkboxPublished, isPublishedCheckbox);
                if (removeImageVisual && removeImageCheckbox) {
                    updateCheckboxVisual(removeImageVisual, removeImageCheckbox);
                }
                toggleFields();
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
                        }
                    });
                }
            });

            // Form submission loading state
            const form = document.getElementById('edit-publication-form');
            const submitBtn = document.getElementById('submit-btn');

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                    <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Updating...
                `;
                });
            }
        });
    </script>

    <style>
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
    </style>
@endsection
