{{-- resources/views/admin/settings/index.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Site Settings')

@section('content')
    <style>
        :root {
            --primary-color: #1D546C;
            --primary-light: rgba(29, 84, 108, 0.1);
            --primary-lighter: rgba(29, 84, 108, 0.05);
            --secondary-color: #1A3D64;
            --success-color: #38A169;
            --danger-color: #E53E3E;
            --warning-color: #DD6B20;
            --text-dark: #2D3748;
            --text-medium: #4A5568;
            --text-light: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
            --card-bg: #FFFFFF;
            --section-bg: #F8FAFC;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --radius-2xl: 1.5rem;
            --transition: all 0.2s ease;
        }

        /* Base Container */
        .settings-container {
            max-width: 1400px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        /* Page Header */
        .page-header {
            margin-bottom: 3rem;
            text-align: center;
        }

        .page-title {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0 0 0.75rem;
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .header-description {
            font-size: 1.125rem;
            color: var(--text-light);
            max-width: 600px;
            margin: 0 auto;
        }

        /* Settings Card */
        .settings-card {
            background: var(--card-bg);
            border-radius: var(--radius-2xl);
            padding: 3rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid var(--border-color);
            transition: var(--transition);
        }

        .card-header {
            text-align: center;
            margin-bottom: 3rem;
            padding-bottom: 2rem;
            border-bottom: 2px solid var(--primary-light);
        }

        .section-title {
            font-size: 2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 2rem;
            height: 2rem;
            color: var(--primary-color);
        }

        .section-description {
            font-size: 1.125rem;
            color: var(--text-light);
            margin: 0;
        }

        /* Preview-Form Row Layout */
        .preview-form-rows {
            display: flex;
            flex-direction: column;
            gap: 3rem;
        }

        .preview-form-row {
            background: var(--section-bg);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: start;
            border: 1px solid var(--border-color);
            transition: var(--transition);
            position: relative;
        }

        .preview-form-row:hover {
            box-shadow: var(--shadow-md);
            border-color: var(--primary-color);
        }

        .row-header {
            grid-column: 1 / -1;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid var(--primary-light);
        }

        .row-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0 0 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .row-title svg {
            width: 1.5rem;
            height: 1.5rem;
            color: var(--primary-color);
        }

        .row-description {
            font-size: 1rem;
            color: var(--text-light);
            margin: 0;
        }

        /* Preview Column */
        .preview-col {
            padding: 2rem;
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
        }

        .preview-col-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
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
            width: 1.25rem;
            height: 1.25rem;
            color: var(--primary-color);
        }

        .live-preview-badge {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            font-size: 0.75rem;
            font-weight: 600;
            box-shadow: var(--shadow-sm);
        }

        /* Preview Content */
        .preview-content {
            text-align: center;
        }

        .current-file-info {
            margin-bottom: 2rem;
        }

        .file-path {
            font-size: 0.875rem;
            color: var(--text-medium);
            word-break: break-all;
            background: var(--hover-bg);
            padding: 0.75rem;
            border-radius: var(--radius-md);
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
            border-radius: var(--radius-md);
            background: var(--primary-lighter);
            transition: var(--transition);
            margin-bottom: 1.5rem;
        }

        .view-file-link:hover {
            background: var(--primary-light);
            text-decoration: none;
            transform: translateY(-1px);
        }

        .view-file-link svg {
            width: 1rem;
            height: 1rem;
        }

        .preview-image-container {
            position: relative;
            margin: 0 auto 1.5rem;
            max-width: 220px;
        }

        .preview-image {
            width: 100%;
            height: auto;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-md);
            border: 2px solid var(--border-color);
            transition: var(--transition);
            background: white;
            padding: 0.5rem;
        }

        .preview-image:hover {
            transform: scale(1.05);
            box-shadow: var(--shadow-lg);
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
            color: var(--text-light);
            text-align: center;
        }

        /* Empty Preview State */
        .empty-preview {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-light);
        }

        .empty-preview svg {
            width: 3rem;
            height: 3rem;
            margin: 0 auto 1rem;
            color: var(--border-color);
        }

        .empty-preview p {
            font-size: 1rem;
            margin-bottom: 0.5rem;
            color: var(--text-medium);
        }

        .empty-preview .subtext {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Form Column */
        .form-col {
            padding: 2rem;
            background: var(--card-bg);
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
        }

        .form-col-header {
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--border-color);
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
            width: 1.25rem;
            height: 1.25rem;
            color: var(--primary-color);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 2rem;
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
            width: 1.25rem;
            height: 1.25rem;
            color: var(--primary-color);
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
            padding: 2rem 1rem;
            border: 2px dashed var(--border-color);
            border-radius: var(--radius-lg);
            background: var(--section-bg);
            text-align: center;
            transition: var(--transition);
            position: relative;
            z-index: 1;
            min-height: 180px;
            cursor: pointer;
        }

        .file-upload-box:hover {
            border-color: var(--primary-color);
            background: var(--primary-lighter);
            transform: translateY(-2px);
        }

        .file-upload-box.dragover {
            border-color: var(--primary-color);
            background: var(--primary-light);
        }

        .file-upload-icon {
            width: 2.5rem;
            height: 2.5rem;
            color: var(--primary-color);
            margin-bottom: 0.75rem;
        }

        .file-upload-text {
            font-size: 0.95rem;
            font-weight: 500;
            color: var(--text-dark);
            margin-bottom: 0.25rem;
        }

        .file-upload-hint {
            font-size: 0.85rem;
            color: var(--text-light);
            margin-bottom: 1rem;
        }

        .file-upload-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.625rem 1.25rem;
            background: var(--primary-color);
            color: white;
            border-radius: var(--radius-md);
            font-weight: 600;
            font-size: 0.875rem;
            transition: var(--transition);
            border: none;
            cursor: pointer;
        }

        .file-upload-btn:hover {
            background: var(--secondary-color);
            transform: translateY(-1px);
            box-shadow: var(--shadow-sm);
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 3rem;
            padding-top: 2rem;
            border-top: 1px solid var(--border-color);
        }

        .form-actions-left,
        .form-actions-right {
            display: flex;
            gap: 1rem;
        }

        /* Buttons */
        .btn {
            padding: 1rem 2rem;
            border-radius: var(--radius-lg);
            font-weight: 600;
            cursor: pointer;
            border: none;
            min-width: 160px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            font-size: 1rem;
            transition: var(--transition);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: white;
            box-shadow: var(--shadow-md);
        }

        .btn-primary:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .btn-secondary {
            background: white;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--hover-bg);
            border-color: var(--text-medium);
        }

        /* Alert Messages */
        .alert {
            padding: 1.25rem 1.5rem;
            border-radius: var(--radius-lg);
            margin-bottom: 2rem;
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            border: 1px solid transparent;
            animation: slideIn 0.3s ease;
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

        .alert-success {
            background: rgba(56, 161, 105, 0.1);
            color: var(--success-color);
            border-color: rgba(56, 161, 105, 0.3);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            color: var(--danger-color);
            border-color: rgba(229, 62, 62, 0.3);
        }

        .alert-icon {
            width: 1.5rem;
            height: 1.5rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .alert-content {
            flex: 1;
            line-height: 1.5;
        }

        /* Loading */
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
            .preview-form-row {
                gap: 2rem;
                padding: 2rem;
            }
        }

        @media (max-width: 768px) {
            .settings-container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .settings-card {
                padding: 1.5rem;
            }

            .preview-form-row {
                grid-template-columns: 1fr;
                gap: 2rem;
                padding: 1.5rem;
            }

            .preview-col,
            .form-col {
                padding: 1.5rem;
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
                font-size: 2rem;
            }
        }

        @media (max-width: 480px) {
            .settings-card {
                padding: 1rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .preview-form-row {
                padding: 1rem;
            }

            .preview-col,
            .form-col {
                padding: 1rem;
            }
        }
    </style>
    <section>
        <div class="settings-container">
            <!-- Header -->
            <div class="page-header">
                <h1 class="page-title">Site Settings</h1>
                <div class="header-description">Manage your site's branding and visual identity</div>
            </div>

            <!-- Alert Messages -->
            @if (session('success'))
                <div class="alert alert-success">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    <div class="alert-content">{{ session('success') }}</div>
                </div>
            @endif

            @if (session('error'))
                <div class="alert alert-error">
                    <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="alert-content">{{ session('error') }}</div>
                </div>
            @endif

            <!-- Settings Content -->
            <div class="settings-card">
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
                                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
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
                                    </div>
                                @else
                                    <div class="empty-preview" id="logo-preview-empty">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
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
                        <button type="button" class="btn btn-secondary" id="cancel-btn">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M6 18L18 6M6 6l12 12" />
                            </svg>
                            Cancel
                        </button>
                    </div>
                    <div class="form-actions-right">
                        <button type="submit" class="btn btn-primary" id="save-btn">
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
        </div>
    </section>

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
                        // Update preview in grid
                        updateGridPreview(previewTarget, e.target.result, file.name, file.type);
                    };
                    reader.readAsDataURL(file);
                }
            }

            // Update grid preview
            function updateGridPreview(targetId, imageSrc, fileName, fileType) {
                const previewContainer = document.getElementById(targetId);
                const emptyContainer = document.getElementById(targetId + '-empty');

                if (emptyContainer) {
                    emptyContainer.style.display = 'none';
                }

                if (previewContainer) {
                    // Update existing preview
                    const img = previewContainer.querySelector('img');
                    if (img) {
                        img.src = imageSrc;
                        img.alt = 'New Upload';
                        img.style.borderColor = 'var(--primary-color)';
                        img.style.boxShadow = '0 8px 25px rgba(29, 84, 108, 0.3)';
                    }

                    // Update file path
                    const filePath = previewContainer.closest('.current-file').querySelector('.current-file-path');
                    if (filePath) {
                        filePath.textContent = fileName;
                        filePath.style.color = 'var(--primary-color)';
                        filePath.style.fontWeight = '600';
                        filePath.style.background = 'rgba(29, 84, 108, 0.1)';
                    }

                    // Update label
                    const label = previewContainer.closest('.current-file').querySelector('.preview-label');
                    if (label) {
                        label.textContent = 'New Upload (Pending Save)';
                        label.style.color = 'var(--primary-color)';
                    }

                    // Update dimensions
                    const dimensions = previewContainer.closest('.current-file').querySelector(
                        '.preview-dimensions');
                    if (dimensions) {
                        dimensions.textContent = 'Click "Save" to apply';
                        dimensions.style.color = 'var(--primary-color)';
                        dimensions.style.fontWeight = '500';
                    }

                    // Update preview card border
                    const previewCard = previewContainer.closest('.preview-card');
                    if (previewCard) {
                        previewCard.style.borderColor = 'var(--primary-color)';
                        previewCard.style.boxShadow = '0 10px 30px rgba(29, 84, 108, 0.2)';
                    }
                } else {
                    // Create new preview card content (should not happen in normal flow)
                    console.error('Preview container not found:', targetId);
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

                // Re-enable button if form submission fails
                setTimeout(() => {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }, 5000);
            });

            // Cancel button
            document.getElementById('cancel-btn').addEventListener('click', function() {
                if (confirm('Are you sure? All unsaved changes will be lost.')) {
                    form.reset();

                    // Reset all dropzones
                    document.querySelectorAll('.file-upload-box').forEach(dropzone => {
                        const uploadText = dropzone.querySelector('.file-upload-text');
                        const uploadHint = dropzone.querySelector('.file-upload-hint');

                        if (uploadText) {
                            const input = dropzone.parentElement.querySelector('.file-input');
                            const fieldName = input.name.replace('_', ' ').toLowerCase();
                            uploadText.textContent = `Click to upload ${fieldName}`;
                        }

                        if (uploadHint) {
                            const input = dropzone.parentElement.querySelector('.file-input');
                            const maxSize = input.dataset.maxSize;
                            const accept = input.accept;
                            const types = accept.split(',').map(t => t.replace('.', '')
                            .toUpperCase()).join(', ');
                            uploadHint.textContent = `${types} up to ${maxSize}KB`;
                            uploadHint.style.color = '';
                            uploadHint.style.fontWeight = '';
                        }

                        dropzone.style.background = '';
                        dropzone.style.borderColor = '';
                        dropzone.style.borderStyle = '';
                    });

                    // Reset all previews to original
                    document.querySelectorAll('.preview-image').forEach(img => {
                        const originalSrc = img.dataset.originalSrc;
                        if (originalSrc) {
                            img.src = originalSrc;
                            img.style.borderColor = '';
                            img.style.boxShadow = '';
                        }
                    });

                    // Reset file paths
                    document.querySelectorAll('.current-file-path').forEach(path => {
                        const originalText = path.dataset.originalText;
                        if (originalText) {
                            path.textContent = originalText;
                            path.style.color = '';
                            path.style.fontWeight = '';
                            path.style.background = '';
                        }
                    });

                    // Reset labels and dimensions
                    document.querySelectorAll('.preview-label').forEach(label => {
                        const originalText = label.dataset.originalText;
                        if (originalText) {
                            label.textContent = originalText;
                            label.style.color = '';
                        }
                    });

                    document.querySelectorAll('.preview-dimensions').forEach(dim => {
                        const originalText = dim.dataset.originalText;
                        if (originalText) {
                            dim.textContent = originalText;
                            dim.style.color = '';
                            dim.style.fontWeight = '';
                        }
                    });

                    // Reset preview cards
                    document.querySelectorAll('.preview-card').forEach(card => {
                        card.style.borderColor = '';
                        card.style.boxShadow = '';
                    });

                    // Show empty states again if they were hidden
                    document.querySelectorAll('.empty-preview').forEach(empty => {
                        if (empty.style.display === 'none') {
                            empty.style.display = 'block';
                        }
                    });
                }
            });

            // Store original data for cancel functionality
            function storeOriginalData() {
                // Store original image sources
                document.querySelectorAll('.preview-image').forEach(img => {
                    img.dataset.originalSrc = img.src;
                });

                // Store original text content
                document.querySelectorAll('.current-file-path').forEach(path => {
                    path.dataset.originalText = path.textContent;
                });

                document.querySelectorAll('.preview-label').forEach(label => {
                    label.dataset.originalText = label.textContent;
                });

                document.querySelectorAll('.preview-dimensions').forEach(dim => {
                    dim.dataset.originalText = dim.textContent;
                });
            }

            // Initialize on load
            storeOriginalData();
        });
    </script>
@endsection
