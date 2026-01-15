@extends('auth.layouts.app')

@section('title', 'Edit Navigation & Footer')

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

        /* Navigation Items */
        .nav-item-card {
            background: var(--color-light);
            border-radius: 14px;
            padding: 2rem;
            margin-bottom: 1.5rem;
            border: 2px solid transparent;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .nav-item-card:hover {
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
        }

        .nav-item-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(226, 232, 240, 0.8);
        }

        .nav-item-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: var(--color-dark);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .nav-item-number {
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

        .nav-item-actions {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .status-badge {
            padding: 0.5rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .status-active {
            background: rgba(56, 161, 105, 0.15);
            color: var(--color-success);
        }

        .status-inactive {
            background: rgba(229, 62, 62, 0.15);
            color: var(--color-danger);
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .toggle-btn {
            background: rgba(29, 84, 108, 0.1);
            color: var(--color-primary);
            border: 1px solid rgba(29, 84, 108, 0.2);
        }

        .toggle-btn:hover {
            background: var(--color-primary);
            color: white;
        }

        .delete-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--color-danger);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }

        .delete-btn:hover {
            background: var(--color-danger);
            color: white;
        }

        /* Form Elements */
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

        .textarea-sm {
            min-height: 80px;
        }

        /* Checkbox Styling */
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
            height: 150px;
            object-fit: contain;
            background: var(--color-light);
            transition: transform 0.3s ease;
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
            height: 150px;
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

        /* Add New Item */
        .add-new-section {
            background: linear-gradient(135deg, rgba(29, 84, 108, 0.05) 0%, rgba(42, 157, 143, 0.05) 100%);
            border: 2px dashed rgba(29, 84, 108, 0.3);
            border-radius: 14px;
            padding: 2.5rem;
            text-align: center;
            transition: all 0.3s ease;
        }

        .add-new-section:hover {
            border-color: var(--color-primary);
            background: linear-gradient(135deg, rgba(29, 84, 108, 0.1) 0%, rgba(42, 157, 143, 0.1) 100%);
            transform: translateY(-2px);
        }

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

        /* Grid Layouts */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
        }

        .grid-3 {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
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

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            border: 2px solid var(--color-danger);
            color: var(--color-danger);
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

        /* Sortable Styles */
        .sortable-list {
            position: relative;
        }

        .drag-handle {
            cursor: move;
            padding: 0.5rem;
            color: #718096;
            transition: all 0.2s ease;
            position: absolute;
            top: 1rem;
            left: 1rem;
            z-index: 10;
        }

        .drag-handle:hover {
            color: var(--color-primary);
            transform: scale(1.1);
        }

        .sortable-ghost {
            opacity: 0.4;
            background: rgba(29, 84, 108, 0.1);
        }

        .sortable-drag {
            opacity: 0.8;
            transform: rotate(2deg);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            z-index: 9999 !important;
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
            width: 20px;
            height: 20px;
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

        /* Responsive */
        @media (max-width: 1024px) {
            .grid-3 {
                grid-template-columns: repeat(2, 1fr);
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

            .grid-2,
            .grid-3 {
                grid-template-columns: 1fr;
            }

            .nav-item-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .nav-item-actions {
                width: 100%;
                justify-content: space-between;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .drag-handle {
                position: relative;
                top: auto;
                left: auto;
                margin-bottom: 1rem;
            }

            .pl-8 {
                padding-left: 0 !important;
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

            .action-btn {
                padding: 0.4rem 0.75rem;
                font-size: 0.8rem;
            }
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            padding: 1rem;
            backdrop-filter: blur(4px);
        }

        .modal-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 500px;
            width: 100%;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #E2E8F0;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--color-danger);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-content {
            margin-bottom: 2rem;
        }

        .modal-message {
            color: var(--color-dark);
            line-height: 1.6;
            font-size: 1.1rem;
        }

        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 120px;
            justify-content: center;
        }

        .modal-btn-cancel {
            background: white;
            color: var(--color-dark);
            border: 2px solid #E2E8F0;
        }

        .modal-btn-cancel:hover {
            background: #F7FAFC;
            border-color: var(--color-dark);
        }

        .modal-btn-delete {
            background: linear-gradient(135deg, var(--color-danger) 0%, #C53030 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(229, 62, 62, 0.3);
        }

        .modal-btn-delete:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(229, 62, 62, 0.4);
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Navigation & Footer Management</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.navbar-footer.update') }}" method="POST" enctype="multipart/form-data"
            id="nav-footer-form">
            @csrf
            @method('PUT')

            <!-- Navigation Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        Navigation Menu
                    </div>
                    <span class="section-badge">{{ count($navbarItems ?? []) }} Items</span>
                </div>

                <div id="navbar-items-container" class="sortable-list space-y-4">
                    @foreach ($navbarItems as $item)
                        <div class="nav-item-card sortable-item" data-id="{{ $item->id }}">
                            <div class="drag-handle">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                                    stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 8h16M4 16h16" />
                                </svg>
                            </div>
                            <div class="pl-8">
                                <div class="nav-item-header">
                                    <div class="nav-item-title">
                                        <span class="nav-item-number">{{ $loop->iteration }}</span>
                                        <span>{{ $item->title ?: 'Menu Item ' . $loop->iteration }}</span>
                                    </div>
                                    <div class="nav-item-actions">
                                        <span
                                            class="status-badge {{ $item->is_active ? 'status-active' : 'status-inactive' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $item->is_active ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}" />
                                            </svg>
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="grid-2 gap-6">
                                    <div class="space-y-4">
                                        <div class="form-group">
                                            <label class="form-label required">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                    stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                                </svg>
                                                Title
                                            </label>
                                            <input type="text" name="navbar_items[{{ $item->id }}][title]"
                                                value="{{ old("navbar_items.{$item->id}.title", $item->title) }}"
                                                class="form-control" placeholder="e.g., About Us" required>

                                        </div>

                                        <div class="form-group">
                                            <input type="text" name="navbar_items[{{ $item->id }}][url]"
                                                value="{{ old("navbar_items.{$item->id}.url", $item->url) }}"
                                                class="form-control" placeholder="e.g., /about or https://example.com"
                                                required>
                                        </div>
                                    </div>

                                    <div class="space-y-4">
                                        <div class="form-group">
                                            <input type="hidden" name="navbar_items[{{ $item->id }}][order]"
                                                value="{{ old("navbar_items.{$item->id}.order", $item->order) }}"
                                                class="form-control order-input">
                                        </div>

                                        <div class="form-group">
                                            <label class="checkbox-container">
                                                <input type="checkbox" name="navbar_items[{{ $item->id }}][is_active]"
                                                    value="1" {{ $item->is_active ? 'checked' : '' }}
                                                    class="hidden checkbox-toggle">
                                                <div class="checkbox-input {{ $item->is_active ? 'checked' : '' }}">
                                                    @if ($item->is_active)
                                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    @endif
                                                </div>
                                                <span class="checkbox-label">Active Menu Item</span>
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Footer Section -->
            <div class="section-card">
                <div class="section-header">
                    <div class="section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                        Footer Content
                    </div>
                    <span class="section-badge">Website Footer</span>
                </div>

                <div class="space-y-8">
                    <!-- Logo and Basic Info -->
                    <div class="grid-2 gap-8">
                        <div class="space-y-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    Logo
                                </label>
                                @if ($footerData && $footerData->logo_path)
                                    <div class="image-preview-container mb-4">
                                        <img src="{{ asset('storage/' . $footerData->logo_path) }}" alt="Current Logo"
                                            class="image-preview">
                                        <div class="image-overlay">
                                            <span class="image-text">Current Logo</span>
                                        </div>
                                    </div>
                                @else
                                    <div class="no-image mb-4">
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>No logo uploaded</span>
                                    </div>
                                @endif
                                <div class="file-input-container">
                                    <input type="file" id="logo-upload" name="footer[logo]" accept="image/*"
                                        class="file-input">
                                    <label for="logo-upload" class="file-label">
                                        <div class="file-icon">
                                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                                            </svg>
                                        </div>
                                        <div class="file-text">Click to upload or drag and drop</div>
                                        <div class="file-subtext">PNG, JPG, SVG up to 2MB</div>
                                    </label>
                                </div>
                                <p class="form-text">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    Recommended: Transparent PNG or SVG, max height 60px
                                </p>
                            </div>
                        </div>

                        <div class="space-y-6">
                            <div class="form-group">
                                <label class="form-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 6h16M4 12h16M4 18h16" />
                                    </svg>
                                    Description
                                </label>
                                <textarea name="footer[description]" rows="4" class="form-control textarea-sm"
                                    placeholder="Brief description about your organization">{{ old('footer.description', $footerData->description ?? '') }}</textarea>

                            </div>

                            <div class="form-group">
                                <label class="form-label">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    Address
                                </label>
                                <textarea name="footer[address]" rows="3" class="form-control textarea-sm"
                                    placeholder="Your organization's address">{{ old('footer.address', $footerData->address ?? '') }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Information -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Contact Information
                        </h3>
                        <div class="grid-2 gap-6">
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        </svg>
                                        Phone Number
                                    </label>
                                    <input type="text" name="footer[phone]"
                                        value="{{ old('footer.phone', $footerData->phone ?? '') }}" class="form-control"
                                        placeholder="e.g., +62 123 456 7890">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        Primary Email
                                    </label>
                                    <input type="email" name="footer[email1]"
                                        value="{{ old('footer.email1', $footerData->email1 ?? '') }}"
                                        class="form-control" placeholder="e.g., info@citieslab.com">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                        </svg>
                                        Secondary Email
                                    </label>
                                    <input type="email" name="footer[email2]"
                                        value="{{ old('footer.email2', $footerData->email2 ?? '') }}"
                                        class="form-control" placeholder="e.g., contact@citieslab.com">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        Business Hours
                                    </label>
                                    <input type="text" name="footer[business_hours]"
                                        value="{{ old('footer.business_hours', $footerData->business_hours ?? '') }}"
                                        class="form-control" placeholder="e.g., Mon-Fri 9:00-17:00">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Social Media Links -->
                    <div class="bg-gray-50 rounded-xl p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-600" fill="none"
                                viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                            </svg>
                            Social Media Links
                        </h3>
                        <div class="grid-2 gap-6">
                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-600"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z" />
                                        </svg>
                                        Facebook URL
                                    </label>
                                    <input type="url" name="footer[facebook_url]"
                                        value="{{ old('footer.facebook_url', $footerData->facebook_url ?? '') }}"
                                        class="form-control" placeholder="https://facebook.com/username">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-pink-600"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                                        </svg>
                                        Instagram URL
                                    </label>
                                    <input type="url" name="footer[instagram_url]"
                                        value="{{ old('footer.instagram_url', $footerData->instagram_url ?? '') }}"
                                        class="form-control" placeholder="https://instagram.com/username">
                                </div>
                            </div>

                            <div class="space-y-4">
                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M23.953 4.57a10 10 0 01-2.825.775 4.958 4.958 0 002.163-2.723c-.951.555-2.005.959-3.127 1.184a4.92 4.92 0 00-8.384 4.482C7.69 8.095 4.067 6.13 1.64 3.162a4.822 4.822 0 00-.666 2.475c0 1.71.87 3.213 2.188 4.096a4.904 4.904 0 01-2.228-.616v.06a4.923 4.923 0 003.946 4.827 4.996 4.996 0 01-2.212.085 4.936 4.936 0 004.604 3.417 9.867 9.867 0 01-6.102 2.105c-.39 0-.779-.023-1.17-.067a13.995 13.995 0 007.557 2.213c9.053 0 13.998-7.496 13.998-13.985 0-.21 0-.42-.015-.63A9.935 9.935 0 0024 4.59z" />
                                        </svg>
                                        Twitter URL
                                    </label>
                                    <input type="url" name="footer[twitter_url]"
                                        value="{{ old('footer.twitter_url', $footerData->twitter_url ?? '') }}"
                                        class="form-control" placeholder="https://twitter.com/username">
                                </div>

                                <div class="form-group">
                                    <label class="form-label">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-700"
                                            fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z" />
                                        </svg>
                                        LinkedIn URL
                                    </label>
                                    <input type="url" name="footer[linkedin_url]"
                                        value="{{ old('footer.linkedin_url', $footerData->linkedin_url ?? '') }}"
                                        class="form-control" placeholder="https://linkedin.com/company/username">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">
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
                    Save All Changes
                </button>
            </div>
        </form>
    </div>



    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let deleteItemId = null;
            let deleteItemTitle = null;

            // Initialize file uploads
            initializeFileUploads();

            // Initialize checkbox toggles
            initializeCheckboxToggles();

            // Initialize Sortable for navbar items
            const navbarContainer = document.getElementById('navbar-items-container');
            if (navbarContainer) {
                new Sortable(navbarContainer, {
                    animation: 150,
                    ghostClass: 'sortable-ghost',
                    handle: '.drag-handle',
                    onStart: function(evt) {
                        evt.item.classList.add('sortable-drag');
                    },
                    onEnd: function(evt) {
                        evt.item.classList.remove('sortable-drag');

                        // Update order numbers
                        const items = navbarContainer.querySelectorAll('.sortable-item');
                        items.forEach((item, index) => {
                            const orderInput = item.querySelector('.order-input');
                            if (orderInput) {
                                orderInput.value = index + 1;
                            }
                        });

                        // Save order via AJAX
                        saveOrder('navbar_items');
                    }
                });
            }

            // Delete navbar item - SINGLE EVENT LISTENER
            document.addEventListener('click', function(e) {
                if (e.target.closest('.delete-item-btn')) {
                    e.preventDefault(); // Mencegah event default
                    e.stopPropagation(); // Mencegah event bubbling

                    const button = e.target.closest('.delete-item-btn');
                    deleteItemId = button.getAttribute('data-id');
                    deleteItemTitle = button.getAttribute('data-title');

                    if (deleteItemId && deleteItemTitle) {
                        document.getElementById('deleteMessage').textContent =
                            `Are you sure you want to delete "${deleteItemTitle}"? This action cannot be undone.`;
                        document.getElementById('deleteModal').classList.remove('hidden');
                    }
                }
            });

            // Form submission
            const form = document.getElementById('nav-footer-form');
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

            // Modal functions - PERBAIKAN
            window.closeDeleteModal = function() {
                deleteItemId = null;
                deleteItemTitle = null;
                document.getElementById('deleteModal').classList.add('hidden');
            };

            window.confirmDelete = function() {
                if (!deleteItemId) {
                    closeDeleteModal();
                    return;
                }

                const btn = document.getElementById('deleteConfirmBtn');
                const originalText = btn.innerHTML;

                btn.innerHTML = `
            <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Deleting...
        `;
                btn.disabled = true;

                fetch(`/admin/navigation/${deleteItemId}/delete`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                            'Content-Type': 'application/json',
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('Network response was not ok');
                        }
                        return response.json();
                    })
                    .then(data => {
                        if (data.success) {
                            // Success animation
                            btn.innerHTML =
                                '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg> Deleted!';
                            btn.classList.remove('modal-btn-delete');
                            btn.classList.add('bg-green-600', 'hover:bg-green-700');

                            // Remove item from DOM
                            const itemElement = document.querySelector(
                                `.nav-item-card[data-id="${deleteItemId}"]`);
                            if (itemElement) {
                                itemElement.style.opacity = '0.5';
                                itemElement.style.transform = 'scale(0.95)';
                                setTimeout(() => {
                                    itemElement.remove();

                                    // Update order numbers after deletion
                                    const items = navbarContainer.querySelectorAll(
                                        '.sortable-item');
                                    items.forEach((item, index) => {
                                        const orderInput = item.querySelector(
                                            '.order-input');
                                        if (orderInput) {
                                            orderInput.value = index + 1;
                                        }
                                    });
                                }, 500);
                            }

                            setTimeout(() => {
                                closeDeleteModal();
                                btn.innerHTML = originalText;
                                btn.disabled = false;
                                btn.classList.remove('bg-green-600', 'hover:bg-green-700');
                                btn.classList.add('modal-btn-delete');

                                // Show success notification
                                showNotification('Navigation item deleted successfully!',
                                    'success');
                            }, 1500);
                        } else {
                            throw new Error(data.message || 'Failed to delete');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        btn.innerHTML =
                            '<svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg> Error!';
                        btn.classList.add('bg-red-600', 'hover:bg-red-700');

                        setTimeout(() => {
                            closeDeleteModal();
                            btn.innerHTML = originalText;
                            btn.disabled = false;
                            btn.classList.remove('bg-red-600', 'hover:bg-red-700');
                            btn.classList.add('modal-btn-delete');

                            // Show error notification
                            showNotification('Failed to delete item. Please try again.', 'error');
                        }, 2000);
                    });
            };

            // Helper functions
            function initializeFileUploads() {
                document.querySelectorAll('.file-input-container').forEach(container => {
                    const fileInput = container.querySelector('.file-input');
                    const fileLabel = container.querySelector('.file-label');

                    if (!fileInput || !fileLabel) return;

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
                });
            }

            function initializeCheckboxToggles() {
                document.querySelectorAll('.checkbox-toggle').forEach(checkbox => {
                    const container = checkbox.closest('.checkbox-container');
                    const checkboxInput = container.querySelector('.checkbox-input');

                    container.addEventListener('click', function(e) {
                        e.preventDefault();
                        checkbox.checked = !checkbox.checked;
                        if (checkbox.checked) {
                            checkboxInput.classList.add('checked');
                            checkboxInput.innerHTML = `
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    `;
                        } else {
                            checkboxInput.classList.remove('checked');
                            checkboxInput.innerHTML = '';
                        }
                    });
                });
            }

            function saveOrder(section) {
                const items = [];
                const container = document.querySelector(`#${section.replace('_', '-')}-container`);

                if (container) {
                    container.querySelectorAll('.sortable-item').forEach((item, index) => {
                        const id = item.getAttribute('data-id');
                        if (id) {
                            items.push({
                                id: id,
                                order: index + 1
                            });
                        }
                    });

                    if (items.length > 0) {
                        fetch('{{ route('admin.navbar-footer.update-order') }}', {
                                method: 'POST',
                                headers: {
                                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                    'Content-Type': 'application/json',
                                },
                                body: JSON.stringify({
                                    items: items
                                })
                            }).then(response => response.json())
                            .then(data => {
                                if (!data.success) {
                                    console.error('Failed to update order:', data.message);
                                }
                            });
                    }
                }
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

        .pl-8 {
            padding-left: 2rem;
        }

        @media (max-width: 768px) {
            .pl-8 {
                padding-left: 0 !important;
            }
        }
    </style>
@endsection
