@extends('auth.layouts.app')

@section('title', 'Edit About Page')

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

        /* Form Elements */
        .form-group {
            margin-bottom: 2rem;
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

        .textarea-lg {
            min-height: 200px;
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

        /* Activity Items */
        .activity-item {
            background: var(--color-light);
            border-radius: 14px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .activity-item:hover {
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .activity-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .activity-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .activity-number {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.9rem;
        }

        .remove-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--color-danger);
            border: 1px solid rgba(229, 62, 62, 0.2);
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .remove-btn:hover {
            background: var(--color-danger);
            color: white;
            transform: scale(1.05);
        }

        /* Icon Selector */
        .icon-selector {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0.75rem;
            margin-top: 0.5rem;
        }

        .icon-option {
            padding: 1rem;
            border: 2px solid #E2E8F0;
            border-radius: 10px;
            text-align: center;
            cursor: pointer;
            transition: all 0.2s ease;
            background: white;
        }

        .icon-option:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .icon-option.selected {
            border-color: var(--color-accent);
            background: rgba(42, 157, 143, 0.1);
        }

        .icon-preview {
            width: 32px;
            height: 32px;
            margin: 0 auto 0.5rem;
            color: var(--color-primary);
        }

        .icon-name {
            font-size: 0.75rem;
            color: var(--color-dark);
            font-weight: 500;
            word-break: break-word;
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

        .add-btn:active {
            transform: translateY(-1px);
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

        /* Grid Layouts */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .grid-2 {
                grid-template-columns: 1fr;
            }

            .icon-selector {
                grid-template-columns: repeat(3, 1fr);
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

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .activity-item-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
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

            .icon-selector {
                grid-template-columns: repeat(2, 1fr);
            }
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
            width: 24px;
            height: 24px;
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
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">About Page Content</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.about.update') }}" method="POST" enctype="multipart/form-data" id="about-form">
            @csrf

            <!-- Introduction Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
                        </svg>
                        Introduction - Who We Are
                    </div>
                    <span class="section-badge">About Us</span>
                </div>

                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        Content
                    </label>
                    <textarea name="introduction[content]" rows="8" class="form-control textarea textarea-lg"
                        placeholder="Describe your organization's mission and vision..." required>{{ old(
                            'introduction.content',
                            $introduction->content ??
                                'Citieslab is a unique entity that evokes the critical thinking of urban planning to provide practical and creative solutions for the many urban challenges faced by today\'s cities.
                                                
                                                The practice provides practical solutions and inspiration that shall expose people to new and creative ideas and solutions to solve or mitigate urban problems.',
                        ) }}</textarea>

                </div>
            </div>

            <!-- Core Activities Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Core Activities
                    </div>
                    <div class="flex items-center gap-4">
                        <span class="section-badge">{{ count($activities ?? []) }} Activities</span>
                        <button type="button" id="add-activity" class="add-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Activity
                        </button>
                    </div>
                </div>

                <div id="activities-container" class="space-y-6">
                    @foreach ($activities as $activity)
                        <div class="activity-item" data-id="{{ $activity->id }}">
                            <div class="activity-item-header">
                                <div class="activity-title">
                                    <span class="activity-number">{{ $loop->iteration }}</span>
                                    <span>{{ $activity->title ?? 'Activity ' . $loop->iteration }}</span>
                                </div>
                                <form method="POST" action="{{ route('admin.about.activity.destroy', $activity->id) }}"
                                    class="delete-form" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="remove-btn" onclick="return confirm('Are you sure?')">
                                        Delete
                                    </button>
                                </form>
                            </div>

                            <input type="hidden" name="activities[{{ $activity->id }}][id]" value="{{ $activity->id }}">

                            <div class="grid-2 gap-6">
                                <div class="form-group">
                                    <label class="form-label required">Icon</label>
                                    <input type="hidden" name="activities[{{ $activity->id }}][icon]"
                                        value="{{ $activity->icon ?? 'shield-check' }}" class="selected-icon">
                                    <div class="icon-selector">
                                        @php
                                            $icons = [
                                                'shield-check' => 'Shield Check',
                                                'building' => 'Building',
                                                'book-open' => 'Book Open',
                                                'academic-cap' => 'Academic Cap',
                                                'users' => 'Users',
                                                'light-bulb' => 'Light Bulb',
                                            ];
                                        @endphp
                                        @foreach ($icons as $value => $label)
                                            <div class="icon-option {{ ($activity->icon ?? 'shield-check') == $value ? 'selected' : '' }}"
                                                data-value="{{ $value }}">
                                                <div class="icon-preview">
                                                    @switch($value)
                                                        @case('shield-check')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                            </svg>
                                                        @break

                                                        @case('building')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                            </svg>
                                                        @break

                                                        @case('book-open')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 6.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 17.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                            </svg>
                                                        @break

                                                        @case('academic-cap')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                                            </svg>
                                                        @break

                                                        @case('users')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13 0A5.995 5.995 0 0018 8a5.995 5.995 0 00-2.034-4.595M15 9a3 3 0 11-6 0 3 3 0 016 0z" />
                                                            </svg>
                                                        @break

                                                        @case('light-bulb')
                                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                                viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                                    stroke-width="2"
                                                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                            </svg>
                                                        @break
                                                    @endswitch
                                                </div>
                                                <div class="icon-name">{{ $label }}</div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="space-y-6">
                                    <div class="form-group">
                                        <label class="form-label required">Title</label>
                                        <input type="text" name="activities[{{ $activity->id }}][title]"
                                            value="{{ old("activities.{$activity->id}.title", $activity->title) }}"
                                            class="form-control" placeholder="Enter activity title" required>
                                    </div>

                                    <div class="form-group">
                                        <label class="form-label required">Description</label>
                                        <textarea name="activities[{{ $activity->id }}][description]" rows="4" class="form-control textarea"
                                            placeholder="Describe this activity..." required>{{ old("activities.{$activity->id}.description", $activity->content) }}</textarea>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Template for new activity -->
                <template id="new-activity-template">
                    <div class="activity-item new-activity">
                        <div class="activity-item-header">
                            <div class="activity-title">
                                <span class="activity-number new-activity-number"></span>
                                <span>New Activity</span>
                            </div>
                            <button type="button" class="remove-btn remove-new-activity-btn">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Remove
                            </button>
                        </div>

                        <div class="grid-2 gap-6">
                            <div class="form-group">
                                <label class="form-label required">Icon</label>
                                <input type="hidden" name="new_activities[{{ 'index' }}][icon]"
                                    value="shield-check" class="selected-icon">
                                <div class="icon-selector">
                                    @foreach ($icons ?? [] as $value => $label)
                                        <div class="icon-option" data-value="{{ $value }}">
                                            <div class="icon-preview">
                                                <!-- Same SVG icons as above -->
                                                @switch($value)
                                                    @case('shield-check')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                        </svg>
                                                    @break

                                                    @case('building')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                        </svg>
                                                    @break

                                                    @case('book-open')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 6.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 17.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        </svg>
                                                    @break

                                                    @case('academic-cap')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 14l9-5-9-5-9 5 9 5z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                                        </svg>
                                                    @break

                                                    @case('users')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13 0A5.995 5.995 0 0018 8a5.995 5.995 0 00-2.034-4.595M15 9a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        </svg>
                                                    @break

                                                    @case('light-bulb')
                                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                            viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                        </svg>
                                                    @break
                                                @endswitch
                                            </div>
                                            <div class="icon-name">{{ $label }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="space-y-6">
                                <div class="form-group">
                                    <label class="form-label required">Title</label>
                                    <input type="text" name="new_activities[{{ 'index' }}][title]"
                                        class="form-control" placeholder="Enter activity title" required>
                                </div>

                                <div class="form-group">
                                    <label class="form-label required">Description</label>
                                    <textarea name="new_activities[{{ 'index' }}][description]" rows="4" class="form-control textarea"
                                        placeholder="Describe this activity..." required></textarea>

                                </div>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Foundation Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Collaboration & Foundation
                    </div>
                    <span class="section-badge">Our Story</span>
                </div>

                <div class="form-group">
                    <label class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Content
                    </label>
                    <textarea name="foundation[content]" rows="8" class="form-control textarea textarea-lg"
                        placeholder="Share your organization's foundation story and collaborations..." required>{{ old(
                            'foundation.content',
                            $foundation->content ??
                                'Citieslab is a collaboration effort between leading Indonesian and International experts in the field of urban & regional planning, urban design and development. Our Advisors and Fellow are leading thought leaders in the field.
                                                
                                                Citieslab was established in 2017 by Principals and Founders of Nusantara Urban Advisory (NUA) Dr. Hendricus Andy Simarmata and Adriadi Dimastanto to increase the capacity of planners within NUA.
                                                
                                                In the past year CitiesLab expanded its services to the urban surveys and researches, public engagement, capacity building, workshops, education events, etc. The daily operation of Cities Lab is managed by Dayinta Pinasthika.',
                        ) }}</textarea>

                </div>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.about.edit') }}" class="btn btn-cancel">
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
                    Update About Page
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let newActivityIndex = 0;
            let activityCounter = {{ count($activities ?? []) }};

            // File upload drag and drop
            const fileInput = document.getElementById('background-image');
            const fileLabel = document.getElementById('file-label');

            if (fileInput && fileLabel) {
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
            }

            // Icon selector functionality
            document.querySelectorAll('.icon-selector').forEach(selector => {
                selector.addEventListener('click', function(e) {
                    if (e.target.closest('.icon-option')) {
                        const iconOption = e.target.closest('.icon-option');
                        const value = iconOption.getAttribute('data-value');
                        const parentItem = this.closest('.activity-item');
                        const hiddenInput = parentItem.querySelector('.selected-icon');

                        // Update selection
                        this.querySelectorAll('.icon-option').forEach(opt => {
                            opt.classList.remove('selected');
                        });
                        iconOption.classList.add('selected');

                        // Update hidden input value
                        hiddenInput.value = value;
                    }
                });
            });

            // Add new activity
            document.getElementById('add-activity').addEventListener('click', function() {
                const template = document.getElementById('new-activity-template');
                const container = document.getElementById('activities-container');

                if (!template || !container) return;

                activityCounter++;
                newActivityIndex++;

                const newActivity = template.content.cloneNode(true);
                const newActivityHTML = newActivity.querySelector('.new-activity').outerHTML;

                // Replace placeholders with actual index
                const updatedHTML = newActivityHTML
                    .replace(/{{ 'index' }}/g, newActivityIndex)
                    .replace(/{{ 'index' }}/g, newActivityIndex)
                    .replace(/{{ 'index' }}/g, newActivityIndex);

                container.insertAdjacentHTML('beforeend', updatedHTML);

                // Update the new activity element
                const newElement = container.lastElementChild;
                const activityNumber = newElement.querySelector('.new-activity-number');
                if (activityNumber) {
                    activityNumber.textContent = activityCounter;
                }

                // Add event listeners to the new activity
                initializeNewActivity(newElement, newActivityIndex);

                // Show success message
                showNotification('New activity added!', 'success');
            });

            // Remove existing activity
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-activity-btn')) {
                    const button = e.target.closest('.remove-activity-btn');
                    const activityId = button.getAttribute('data-id');

                    if (!confirm(
                            'Are you sure you want to remove this activity? This action cannot be undone.'
                        )) {
                        return;
                    }

                    button.classList.add('loading');

                    fetch(`/admin/about/activity/${activityId}`, {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')
                                    .content,
                                'Content-Type': 'application/json',
                            },
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                const activityItem = button.closest('.activity-item');
                                activityItem.style.opacity = '0.5';
                                setTimeout(() => {
                                    activityItem.remove();
                                    updateActivityNumbers();
                                    showNotification('Activity removed successfully!',
                                        'success');
                                }, 300);
                            } else {
                                throw new Error(data.message || 'Failed to remove activity');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showNotification('Failed to remove activity. Please try again.', 'error');
                        })
                        .finally(() => {
                            button.classList.remove('loading');
                        });
                }
            });

            // Remove new activity (before saving)
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-new-activity-btn')) {
                    const button = e.target.closest('.remove-new-activity-btn');
                    const activityItem = button.closest('.activity-item');

                    if (confirm('Are you sure you want to remove this new activity?')) {
                        activityItem.style.opacity = '0.5';
                        activityItem.style.transform = 'translateX(-20px)';

                        setTimeout(() => {
                            activityItem.remove();
                            updateActivityNumbers();
                            showNotification('Activity removed!', 'success');
                        }, 300);
                    }
                }
            });

            // Form submission
            const form = document.getElementById('about-form');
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

            function initializeNewActivity(element, index) {
                // Icon selector
                const iconSelector = element.querySelector('.icon-selector');
                if (iconSelector) {
                    iconSelector.addEventListener('click', function(e) {
                        if (e.target.closest('.icon-option')) {
                            const iconOption = e.target.closest('.icon-option');
                            const value = iconOption.getAttribute('data-value');
                            const hiddenInput = element.querySelector('.selected-icon');

                            // Update selection
                            this.querySelectorAll('.icon-option').forEach(opt => {
                                opt.classList.remove('selected');
                            });
                            iconOption.classList.add('selected');

                            // Update hidden input value
                            if (hiddenInput) {
                                hiddenInput.value = value;
                            }
                        }
                    });
                }
            }

            function updateActivityNumbers() {
                const activities = document.querySelectorAll('.activity-item');
                activityCounter = activities.length;

                activities.forEach((activity, index) => {
                    const numberElement = activity.querySelector('.activity-number');
                    if (numberElement) {
                        numberElement.textContent = index + 1;
                    }
                });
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
    </style>
@endsection
