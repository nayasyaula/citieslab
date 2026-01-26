{{-- resources/views/admin/settings/index.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Site Settings')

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

        .settings-container {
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

        .header-description {
            font-size: 1rem;
            color: var(--text-muted);
            margin-top: 0.5rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: 12px;
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            color: #065f46;
            border-color: rgba(56, 161, 105, 0.3);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            color: #991b1b;
            border-color: rgba(229, 62, 62, 0.3);
        }

        .alert svg {
            width: 1.5rem;
            height: 1.5rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        /* Section Cards */
        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2.5rem;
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
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            border-radius: 5px 0 0 5px;
        }

        .card-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid rgba(226, 232, 240, 0.8);
        }

        .section-title {
            font-size: 1.75rem;
            font-weight: 700;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 24px;
            height: 24px;
            color: var(--primary-color);
        }

        .section-description {
            font-size: 1rem;
            color: var(--text-muted);
            margin: 0.5rem 0 0;
        }

        /* Preview-Form Layout */
        .preview-form-rows {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        .preview-form-row {
            background: var(--hover-bg);
            border-radius: 14px;
            padding: 2rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
            border: 2px solid transparent;
            transition: all 0.3s ease;
        }

        .preview-form-row:hover {
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        .row-header {
            grid-column: 1 / -1;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .row-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--text-dark);
            margin: 0 0 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .row-title svg {
            width: 20px;
            height: 20px;
            color: var(--primary-color);
        }

        .row-description {
            font-size: 0.95rem;
            color: var(--text-muted);
            margin: 0;
        }

        /* Preview Column */
        .preview-col {
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .preview-col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .preview-col-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .preview-col-title svg {
            width: 20px;
            height: 20px;
            color: var(--primary-color);
        }

        .live-preview-badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Preview Content */
        .preview-content {
            text-align: center;
        }

        .current-file-info {
            margin-bottom: 1.5rem;
        }

        .file-path {
            font-size: 0.875rem;
            color: var(--text-muted);
            word-break: break-all;
            background: var(--hover-bg);
            padding: 0.75rem;
            border-radius: 8px;
            margin-bottom: 1rem;
        }

        .view-file-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            background: rgba(29, 84, 108, 0.1);
            transition: all 0.2s ease;
            margin-bottom: 1.5rem;
            font-size: 0.875rem;
        }

        .view-file-link:hover {
            background: rgba(29, 84, 108, 0.2);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .view-file-link svg {
            width: 16px;
            height: 16px;
        }

        .preview-image-container {
            position: relative;
            margin: 0 auto 1.5rem;
            max-width: 200px;
        }

        .preview-image {
            width: 100%;
            height: auto;
            border-radius: 12px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            border: 2px solid var(--border-color);
            transition: all 0.3s ease;
            background: white;
            padding: 0.5rem;
        }

        .preview-image:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            border-color: var(--primary-color);
        }

        .preview-label {
            font-size: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            text-align: center;
            margin: 0.5rem 0;
        }

        .preview-dimensions {
            font-size: 0.875rem;
            color: var(--text-muted);
            text-align: center;
        }

        /* Empty Preview State */
        .empty-preview {
            text-align: center;
            padding: 2rem 1rem;
            color: var(--text-muted);
        }

        .empty-preview svg {
            width: 2.5rem;
            height: 2.5rem;
            margin: 0 auto 1rem;
            color: var(--border-color);
        }

        .empty-preview p {
            font-size: 0.95rem;
            margin-bottom: 0.5rem;
            color: var(--text-muted);
        }

        .empty-preview .subtext {
            font-size: 0.85rem;
            color: var(--text-muted);
        }

        /* Form Column */
        .form-col {
            padding: 1.5rem;
            background: white;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .form-col-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .form-col-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--text-dark);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-col-title svg {
            width: 20px;
            height: 20px;
            color: var(--primary-color);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label svg {
            width: 18px;
            height: 18px;
            color: var(--primary-color);
        }

        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        /* File Upload */
        .file-upload-wrapper {
            position: relative;
        }

        .file-input {
            position: absolute;
            left: 0;
            top: 0;
            opacity: 0;
            width: 100%;
            height: 100%;
            cursor: pointer;
            z-index: 2;
        }

        .file-upload-box {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1.5rem 1rem;
            border: 2px dashed var(--border-color);
            border-radius: 12px;
            background: var(--hover-bg);
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            z-index: 1;
            min-height: 150px;
            cursor: pointer;
        }

        .file-upload-box:hover {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.05);
            transform: translateY(-2px);
        }

        .file-upload-box.dragover {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.1);
        }

        .file-upload-icon {
            width: 2rem;
            height: 2rem;
            color: var(--primary-color);
            margin-bottom: 0.5rem;
        }

        .file-upload-text {
            font-size: 0.9rem;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .file-upload-hint {
            font-size: 0.8rem;
            color: var(--text-muted);
            margin-bottom: 1rem;
        }

        .file-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.3s ease;
            border: none;
            cursor: pointer;
        }

        .file-upload-btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(29, 84, 108, 0.3);
        }

        /* Help Text */
        .help-text {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .help-text svg {
            width: 14px;
            height: 14px;
            flex-shrink: 0;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 2px solid var(--border-color);
        }

        .form-actions-left,
        .form-actions-right {
            display: flex;
            gap: 1rem;
        }

        /* Buttons */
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
            color: var(--text-dark);
            border: 2px solid #E2E8F0;
        }

        .btn-cancel:hover {
            background: #F7FAFC;
            border-color: var(--text-dark);
            transform: translateY(-2px);
        }

        .btn-submit {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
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

        /* Loading Spinner */
        .loading {
            display: inline-block;
            width: 1.25rem;
            height: 1.25rem;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 0.8s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .settings-container {
                margin: 1.5rem auto;
            }

            .preview-form-row {
                gap: 1.5rem;
                padding: 1.5rem;
            }
        }

        @media (max-width: 768px) {
            .section-card {
                padding: 1.75rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .preview-form-row {
                grid-template-columns: 1fr;
                gap: 1.5rem;
                padding: 1.5rem;
            }

            .preview-col,
            .form-col {
                padding: 1.25rem;
            }

            .form-actions {
                flex-direction: column;
                gap: 1rem;
            }

            .form-actions-left,
            .form-actions-right {
                width: 100%;
            }

            .btn {
                width: 100%;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .preview-form-row {
                padding: 1rem;
            }

            .preview-col,
            .form-col {
                padding: 1rem;
            }

            .file-upload-box {
                padding: 1rem;
                min-height: 120px;
            }

            .file-upload-btn {
                padding: 0.5rem 1rem;
            }
        }
    </style>

    <div class="settings-container">
        <!-- Header -->
        <div class="page-header">
            <div>
                <h1 class="page-title">Site Settings</h1>
                <div class="header-description">Manage your site's branding and visual identity</div>
            </div>
        </div>

        <!-- Alert Messages -->
        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-error">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <!-- Settings Content -->
        <form action="{{ route('settings.update') }}" method="POST" enctype="multipart/form-data" id="settings-form">
            @csrf
            @method('PUT')

            <div class="section-card">
                <div class="card-header">
                    <h2 class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        Site Branding & Icons
                    </h2>
                    <div class="section-description">Upload your logo and icons for different platforms</div>
                </div>

                <div class="preview-form-rows">
                    <!-- Row 1: Site Logo -->
                    <div class="preview-form-row">
                        <div class="row-header">
                            <h3 class="row-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                Site Logo
                            </h3>
                            <p class="row-description">Main logo displayed on your website header</p>
                        </div>

                        <!-- Preview Column -->
                        <div class="preview-col">
                            <div class="preview-col-header">
                                <div class="preview-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19l3 3m0 0l3-3m-3 3V10" />
                                    </svg>
                                    Current Logo
                                </div>
                                <span class="live-preview-badge">Live Preview</span>
                            </div>

                            <div class="preview-content">
                                @if ($logo = \App\Models\SiteSetting::getValue('site_logo'))
                                    <div class="current-file-info">
                                        <div class="file-path">{{ basename($logo) }}</div>
                                        <a href="{{ asset('storage/' . $logo) }}" target="_blank" class="view-file-link">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            View Full Size
                                        </a>
                                        <div class="preview-image-container" id="logo-preview">
                                            <img src="{{ asset('storage/' . $logo) }}" alt="Current Site Logo"
                                                class="preview-image">
                                        </div>
                                        <div class="preview-label">Site Logo</div>
                                        <div class="preview-dimensions">Recommended: 300×100px</div>
                                        <div class="help-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 01118 0z" />
                                            </svg>
                                            Supports PNG, JPG, SVG up to 2MB
                                        </div>
                                    </div>
                                @else
                                    <div class="empty-preview" id="logo-preview-empty">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19l3 3m0 0l3-3m-3 3V10" />
                                        </svg>
                                        <p>No logo uploaded</p>
                                        <p class="subtext">Upload a logo to see preview</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Form Column -->
                        <div class="form-col">
                            <div class="form-col-header">
                                <h4 class="form-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Upload Logo
                                </h4>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="site_logo">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Upload New Logo
                                </label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="site_logo" id="site_logo" class="file-input"
                                        accept=".png,.jpg,.jpeg,.svg" data-max-size="2048"
                                        data-preview-target="logo-preview">
                                    <div class="file-upload-box" id="logo-dropzone">
                                        <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <div class="file-upload-text">Click to upload site logo</div>
                                        <div class="file-upload-hint">PNG, JPG, SVG up to 2MB</div>
                                        <button type="button" class="file-upload-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Choose File
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 2: Favicon -->
                    <div class="preview-form-row">
                        <div class="row-header">
                            <h3 class="row-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                </svg>
                                Favicon
                            </h3>
                            <p class="row-description">Small icon displayed in browser tabs and bookmarks</p>
                        </div>

                        <!-- Preview Column -->
                        <div class="preview-col">
                            <div class="preview-col-header">
                                <div class="preview-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 10V3L4 14h7v7l9-11h-7z" />
                                    </svg>
                                    Current Favicon
                                </div>
                                <span class="live-preview-badge">Live Preview</span>
                            </div>

                            <div class="preview-content">
                                @if ($favicon = \App\Models\SiteSetting::getValue('favicon'))
                                    <div class="current-file-info">
                                        <div class="file-path">{{ basename($favicon) }}</div>
                                        <a href="{{ asset('storage/' . $favicon) }}" target="_blank"
                                            class="view-file-link">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            View Full Size
                                        </a>
                                        <div class="preview-image-container" id="favicon-preview">
                                            <img src="{{ asset('storage/' . $favicon) }}" alt="Current Favicon"
                                                class="preview-image">
                                        </div>
                                        <div class="preview-label">Browser Tab Icon</div>
                                        <div class="preview-dimensions">Recommended: 32×32px</div>
                                        <div class="help-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 01118 0z" />
                                            </svg>
                                            Supports PNG, ICO up to 1MB
                                        </div>
                                    </div>
                                @else
                                    <div class="empty-preview" id="favicon-preview-empty">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                        </svg>
                                        <p>No favicon uploaded</p>
                                        <p class="subtext">Upload a favicon to see preview</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Form Column -->
                        <div class="form-col">
                            <div class="form-col-header">
                                <h4 class="form-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Upload Favicon
                                </h4>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="favicon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z" />
                                    </svg>
                                    Upload New Favicon
                                </label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="favicon" id="favicon" class="file-input"
                                        accept=".png,.ico" data-max-size="1024" data-preview-target="favicon-preview">
                                    <div class="file-upload-box" id="favicon-dropzone">
                                        <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                        <div class="file-upload-text">Click to upload favicon</div>
                                        <div class="file-upload-hint">PNG, ICO up to 1MB</div>
                                        <button type="button" class="file-upload-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Choose File
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Row 3: Apple Touch Icon -->
                    <div class="preview-form-row">
                        <div class="row-header">
                            <h3 class="row-title">
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                                Apple Touch Icon
                            </h3>
                            <p class="row-description">Icon displayed on iOS home screens when website is saved</p>
                        </div>

                        <!-- Preview Column -->
                        <div class="preview-col">
                            <div class="preview-col-header">
                                <div class="preview-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M9 19l3 3m0 0l3-3m-3 3V10" />
                                    </svg>
                                    Current Apple Icon
                                </div>
                                <span class="live-preview-badge">Live Preview</span>
                            </div>

                            <div class="preview-content">
                                @if ($appleIcon = \App\Models\SiteSetting::getValue('apple_touch_icon'))
                                    <div class="current-file-info">
                                        <div class="file-path">{{ basename($appleIcon) }}</div>
                                        <a href="{{ asset('storage/' . $appleIcon) }}" target="_blank"
                                            class="view-file-link">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                            </svg>
                                            View Full Size
                                        </a>
                                        <div class="preview-image-container" id="apple-preview">
                                            <img src="{{ asset('storage/' . $appleIcon) }}"
                                                alt="Current Apple Touch Icon" class="preview-image">
                                        </div>
                                        <div class="preview-label">iOS Home Screen</div>
                                        <div class="preview-dimensions">Recommended: 180×180px</div>
                                        <div class="help-text">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 01118 0z" />
                                            </svg>
                                            PNG only, up to 2MB
                                        </div>
                                    </div>
                                @else
                                    <div class="empty-preview" id="apple-preview-empty">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                        </svg>
                                        <p>No Apple icon uploaded</p>
                                        <p class="subtext">Upload an Apple touch icon</p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Form Column -->
                        <div class="form-col">
                            <div class="form-col-header">
                                <h4 class="form-col-title">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                    </svg>
                                    Upload Apple Icon
                                </h4>
                            </div>

                            <div class="form-group">
                                <label class="form-label" for="apple_touch_icon">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                    </svg>
                                    Upload New Apple Icon
                                </label>
                                <div class="file-upload-wrapper">
                                    <input type="file" name="apple_touch_icon" id="apple_touch_icon"
                                        class="file-input" accept=".png" data-max-size="2048"
                                        data-preview-target="apple-preview">
                                    <div class="file-upload-box" id="apple-icon-dropzone">
                                        <svg class="file-upload-icon" xmlns="http://www.w3.org/2000/svg" fill="none"
                                            viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 19l3 3m0 0l3-3m-3 3V10" />
                                        </svg>
                                        <div class="file-upload-text">Click to upload Apple icon</div>
                                        <div class="file-upload-hint">PNG only, up to 2MB</div>
                                        <button type="button" class="file-upload-btn">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                            Choose File
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <div class="form-actions-left">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Cancel
                        </a>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn btn-submit" id="save-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M5 13l4 4L19 7" />
                            </svg>
                            Save All Changes
                        </button>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Initialize all file upload dropzones
            const dropzones = document.querySelectorAll('.file-upload-box');

            dropzones.forEach(dropzone => {
                const fileInput = dropzone.parentElement.querySelector('.file-input');
                const uploadBtn = dropzone.querySelector('.file-upload-btn');

                // Click on dropzone triggers file input
                dropzone.addEventListener('click', (e) => {
                    if (e.target !== uploadBtn && !uploadBtn.contains(e.target)) {
                        fileInput.click();
                    }
                });

                uploadBtn.addEventListener('click', (e) => {
                    e.stopPropagation();
                    fileInput.click();
                });

                // Drag and drop functionality
                ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
                    dropzone.addEventListener(eventName, preventDefaults, false);
                });

                function preventDefaults(e) {
                    e.preventDefault();
                    e.stopPropagation();
                }

                ['dragenter', 'dragover'].forEach(eventName => {
                    dropzone.addEventListener(eventName, highlight, false);
                });

                ['dragleave', 'drop'].forEach(eventName => {
                    dropzone.addEventListener(eventName, unhighlight, false);
                });

                function highlight() {
                    dropzone.classList.add('dragover');
                    dropzone.style.transform = 'translateY(-4px)';
                }

                function unhighlight() {
                    dropzone.classList.remove('dragover');
                    dropzone.style.transform = '';
                }

                // Handle file drop
                dropzone.addEventListener('drop', handleDrop, false);

                function handleDrop(e) {
                    const dt = e.dataTransfer;
                    const files = dt.files;

                    if (files.length > 0) {
                        fileInput.files = files;
                        updateFilePreview(fileInput);
                    }
                }

                // Handle file selection
                fileInput.addEventListener('change', function() {
                    updateFilePreview(this);
                });
            });

            // Update file preview
            function updateFilePreview(input) {
                const file = input.files[0];
                if (!file) return;

                const dropzone = input.parentElement.querySelector('.file-upload-box');
                const maxSize = input.dataset.maxSize * 1024; // Convert KB to bytes
                const previewTarget = input.dataset.previewTarget;

                // Check file size
                if (file.size > maxSize) {
                    alert(`File size exceeds ${input.dataset.maxSize}KB limit. Please choose a smaller file.`);
                    input.value = '';
                    return;
                }

                // Check file type
                const acceptedTypes = input.accept.split(',').map(type => type.trim());
                const fileExtension = '.' + file.name.split('.').pop().toLowerCase();

                if (!acceptedTypes.includes(fileExtension) && !acceptedTypes.includes(file.type)) {
                    alert(`Invalid file type. Accepted types: ${acceptedTypes.join(', ')}`);
                    input.value = '';
                    return;
                }

                // Update dropzone text
                const uploadText = dropzone.querySelector('.file-upload-text');
                const uploadHint = dropzone.querySelector('.file-upload-hint');

                uploadText.textContent = file.name;
                uploadHint.textContent = `${(file.size / 1024).toFixed(1)} KB`;
                uploadHint.style.color = 'var(--primary-color)';
                uploadHint.style.fontWeight = '600';

                // Update dropzone appearance
                dropzone.style.background = 'rgba(29, 84, 108, 0.05)';
                dropzone.style.borderColor = 'var(--primary-color)';
                dropzone.style.borderStyle = 'solid';

                // Create preview for images
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        // Hide empty state and show preview
                        const emptyContainer = document.getElementById(previewTarget + '-empty');
                        if (emptyContainer) {
                            emptyContainer.style.display = 'none';
                        }

                        // Update or create preview container
                        let previewContainer = document.getElementById(previewTarget);
                        if (!previewContainer) {
                            previewContainer = document.createElement('div');
                            previewContainer.id = previewTarget;
                            previewContainer.className = 'preview-image-container';
                            const previewContent = document.querySelector(`#${previewTarget}-empty`).parentNode;
                            previewContent.appendChild(previewContainer);
                        }

                        // Create or update image
                        let img = previewContainer.querySelector('img');
                        if (!img) {
                            img = document.createElement('img');
                            img.className = 'preview-image';
                            previewContainer.appendChild(img);

                            // Create label and dimensions
                            const currentFileInfo = previewContainer.parentNode;
                            const previewLabel = currentFileInfo.querySelector('.preview-label');
                            const previewDimensions = currentFileInfo.querySelector('.preview-dimensions');
                            const filePath = currentFileInfo.querySelector('.file-path');

                            if (previewLabel) previewLabel.textContent = 'New Upload (Pending Save)';
                            if (previewDimensions) previewDimensions.textContent = 'Click "Save" to apply';
                            if (filePath) filePath.textContent = file.name;
                        }

                        img.src = e.target.result;
                        img.alt = 'New Upload';
                        img.style.borderColor = 'var(--primary-color)';
                        img.style.boxShadow = '0 8px 25px rgba(29, 84, 108, 0.3)';
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Form submission handling
            const form = document.getElementById('settings-form');
            const saveBtn = document.getElementById('save-btn');

            form.addEventListener('submit', function(e) {
                // Show loading state
                saveBtn.disabled = true;
                const originalText = saveBtn.innerHTML;
                saveBtn.innerHTML = '<div class="loading"></div> Saving Changes...';
            });

            // Cancel button functionality
            document.querySelector('.btn-cancel').addEventListener('click', function(e) {
                if (form.querySelectorAll('input[type="file"]:not([value=""])').length > 0) {
                    if (!confirm('Are you sure? All unsaved changes will be lost.')) {
                        e.preventDefault();
                        return false;
                    }
                }
                return true;
            });

            // Add animation to sections on load
            const sections = document.querySelectorAll('.preview-form-row');
            sections.forEach((section, index) => {
                section.style.opacity = '0';
                section.style.transform = 'translateY(20px)';
                section.style.transition = 'opacity 0.5s ease, transform 0.5s ease';

                setTimeout(() => {
                    section.style.opacity = '1';
                    section.style.transform = 'translateY(0)';
                }, index * 100);
            });
        });
    </script>
@endsection