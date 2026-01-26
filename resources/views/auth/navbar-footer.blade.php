@extends('auth.layouts.app')

@section('title', 'Navigation & Footer Content Management')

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
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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

        /* Table Styles */
        .table-container {
            overflow-x: auto;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            background: white;
        }

        .navigation-table {
            width: 100%;
            border-collapse: collapse;
        }

        .navigation-table thead {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
        }

        .navigation-table th {
            padding: 1.25rem 1.5rem;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-right: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navigation-table th:last-child {
            border-right: none;
        }

        .navigation-table tbody tr {
            border-bottom: 1px solid var(--border-color);
            transition: all 0.2s ease;
        }

        .navigation-table tbody tr:hover {
            background: var(--hover-bg);
        }

        .navigation-table tbody tr:last-child {
            border-bottom: none;
        }

        .navigation-table td {
            padding: 1.25rem 1.5rem;
            color: var(--text-dark);
            vertical-align: middle;
        }

        /* Table Cell Styles */
        .order-cell {
            width: 80px;
            font-weight: 600;
            color: var(--primary-color);
            text-align: center;
        }

        .title-cell {
            font-weight: 500;
            min-width: 200px;
        }

        .url-cell {
            color: var(--text-muted);
            font-family: 'Monaco', 'Consolas', monospace;
            font-size: 0.9rem;
            word-break: break-all;
        }

        .url-cell a {
            color: var(--primary-color);
            text-decoration: none;
        }

        .url-cell a:hover {
            text-decoration: underline;
        }

        .status-cell {
            width: 120px;
        }

        .actions-cell {
            width: 150px;
            text-align: right;
        }

        /* Status Badge */
        .status-badge {
            padding: 0.4rem 0.8rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .status-active {
            background: rgba(56, 161, 105, 0.15);
            color: var(--success-color);
            border: 1px solid rgba(56, 161, 105, 0.3);
        }

        .status-inactive {
            background: rgba(229, 62, 62, 0.15);
            color: var(--danger-color);
            border: 1px solid rgba(229, 62, 62, 0.3);
        }

        /* Action Buttons */
        .action-btn {
            padding: 0.4rem 0.8rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
        }


        /* Add New Button */
        .add-new-btn {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            border: none;
            padding: 0.875rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 4px 15px rgba(29, 84, 108, 0.3);
        }

        .add-new-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.4);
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
            opacity: 0;
            animation: fadeIn 0.3s ease forwards;
        }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .modal-container {
            background: white;
            border-radius: 16px;
            padding: 2rem;
            max-width: 600px;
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
            border-bottom: 1px solid var(--border-color);
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .modal-close {
            background: none;
            border: none;
            cursor: pointer;
            padding: 0.5rem;
            border-radius: 6px;
            color: var(--text-muted);
            transition: all 0.2s ease;
        }

        .modal-close:hover {
            background: var(--hover-bg);
            color: var(--text-dark);
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label svg {
            width: 16px;
            height: 16px;
            color: var(--primary-color);
        }

        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .form-control::placeholder {
            color: #A0AEC0;
        }

        /* Radio Button Styles */
        .radio-group {
            display: flex;
            gap: 1.5rem;
            margin-top: 0.5rem;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
            font-size: 0.95rem;
            color: var(--text-dark);
            font-weight: 500;
            user-select: none;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            border: 2px solid transparent;
        }

        .radio-label:hover {
            background: rgba(29, 84, 108, 0.05);
            border-color: rgba(29, 84, 108, 0.1);
        }

        .radio-label input[type="radio"] {
            display: none;
            /* Sembunyikan radio default */
        }

        .radio-label span {
            position: relative;
            padding-left: 28px;
        }

        .radio-label span::before {
            content: '';
            position: absolute;
            left: 0;
            top: 50%;
            transform: translateY(-50%);
            width: 18px;
            height: 18px;
            border: 2px solid var(--border-color);
            border-radius: 50%;
            background: white;
            transition: all 0.2s ease;
        }

        .radio-label span::after {
            content: '';
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%) scale(0);
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary-color);
            transition: all 0.2s ease;
        }

        .radio-label input[type="radio"]:checked+span::before {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.1);
        }

        .radio-label input[type="radio"]:checked+span::after {
            transform: translateY(-50%) scale(1);
        }

        /* Atau alternatif styling yang lebih sederhana */
        .radio-label.simple {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            cursor: pointer;
        }

        .radio-label.simple input[type="radio"] {
            width: 18px;
            height: 18px;
            margin: 0;
            cursor: pointer;
            accent-color: var(--primary-color);
            /* Gunakan browser default dengan warna custom */
        }

        .radio-label.simple span {
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        /* Modal Actions */
        .modal-actions {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        .modal-btn {
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            cursor: pointer;
            transition: all 0.3s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            min-width: 100px;
            justify-content: center;
        }

        .modal-btn-cancel {
            background: white;
            color: var(--text-dark);
            border: 2px solid var(--border-color);
        }

        .modal-btn-cancel:hover {
            background: var(--hover-bg);
            border-color: var(--text-dark);
        }

        .modal-btn-save {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(29, 84, 108, 0.3);
        }

        .modal-btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.4);
        }

        .modal-btn-save:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: var(--text-muted);
        }

        .empty-state svg {
            width: 64px;
            height: 64px;
            margin-bottom: 1rem;
            color: var(--border-color);
        }

        /* Drag Handle */
        .drag-handle {
            cursor: move;
            color: var(--text-muted);
            transition: all 0.2s ease;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 24px;
            height: 24px;
            border-radius: 4px;
        }

        .drag-handle:hover {
            color: var(--primary-color);
            background: var(--hover-bg);
        }

        /* Success Alert */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            animation: slideIn 0.3s ease;
        }

        .alert-success {
            background: rgba(56, 161, 105, 0.15);
            border: 2px solid var(--success-color);
            color: var(--success-color);
        }

        .alert-error {
            background: rgba(229, 62, 62, 0.1);
            border: 2px solid var(--danger-color);
            color: var(--danger-color);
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

        /* Loading State */
        .loading {
            position: relative;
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
            border-top: 2px solid var(--primary-color);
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
        @media (max-width: 768px) {
            .section-card {
                padding: 1.5rem;
            }

            .page-title {
                font-size: 1.75rem;
            }

            .section-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }

            .navigation-table th,
            .navigation-table td {
                padding: 1rem 0.75rem;
                font-size: 0.85rem;
            }

            .actions-cell {
                width: 100px;
            }

            .action-btn {
                padding: 0.3rem 0.6rem;
                font-size: 0.8rem;
            }

            .modal-container {
                padding: 1.5rem;
                margin: 1rem;
            }
        }

        @media (max-width: 480px) {
            .container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .page-title {
                font-size: 1.5rem;
            }

            .modal-title {
                font-size: 1.25rem;
            }

            .modal-actions {
                flex-direction: column;
            }

            .modal-btn {
                width: 100%;
            }
        }

        /* Additional Styles */
        .custom-notification {
            transform: translateX(100%);
        }

        .grid {
            display: grid;
        }

        .grid-cols-1 {
            grid-template-columns: 1fr;
        }

        @media (min-width: 768px) {
            .md\:grid-cols-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        .hidden {
            display: none !important;
        }

        /* Action Buttons Styles */
        .action-btn {
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .edit-btn {
            background: rgba(49, 130, 206, 0.1);
            color: var(--edit-color);
            border: 1px solid rgba(49, 130, 206, 0.2);
        }

        .edit-btn:hover {
            background: var(--edit-color);
            color: white;
        }

        .delete-btn {
            background: rgba(229, 62, 62, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }

        .delete-btn:hover {
            background: var(--danger-color);
            color: white;
        }

        /* Section Badge Styles */
        .section-badge {
            background: linear-gradient(135deg, var(--color-secondary) 100%);
            color: white;
            padding: 0.25rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        /* File Upload Styles */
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
            background: #F7FAFC;
            transition: all 0.3s ease;
            cursor: pointer;
            position: relative;
        }

        .file-label:hover {
            border-color: var(--primary-color);
            background: rgba(29, 84, 108, 0.05);
        }

        .file-icon {
            width: 48px;
            height: 48px;
            margin: 0 auto 1rem;
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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
            color: var(--text-dark);
            margin-bottom: 0.5rem;
        }

        .file-subtext {
            font-size: 0.875rem;
            color: #718096;
        }

        /* Image Preview Styles */
        .image-preview-container {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 1rem;
        }

        .image-preview {
            width: 100%;
            height: 150px;
            object-fit: contain;
            background: #F7FAFC;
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
            margin-bottom: 1rem;
        }

        .no-image svg {
            width: 48px;
            height: 48px;
            margin-bottom: 1rem;
            color: #A0AEC0;
        }

        /* Transition Utility */
        .transition {
            transition: all 0.3s ease;
        }

        /* Hover Background Utility */
        .hover\:bg-gray-50:hover {
            background-color: #F9FAFB;
        }

        /* Primary and Secondary Colors */
        .bg-primary-color {
            background-color: var(--primary-color);
        }

        .bg-secondary-color {
            background-color: var(--secondary-color);
        }

        .hover\:bg-secondary-color:hover {
            background-color: var(--secondary-color);
        }

        /* Modal Button Colors */
        .bg-green-600 {
            background-color: #059669;
        }

        .hover\:bg-green-700:hover {
            background-color: #047857;
        }

        .bg-red-600 {
            background-color: #DC2626;
        }

        .hover\:bg-red-700:hover {
            background-color: #B91C1C;
        }
    </style>

    <div class="container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Navigation & Footer Management</h1>
        </div>

        @if (session('success'))
            <div class="alert alert-success">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                </svg>
                {{ session('success') }}
            </div>
        @endif

        <!-- Navigation Section -->
        <div class="section-card">
            <div class="section-header">
                <div class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    Navigation Menu
                </div>
            </div>

            <div class="table-container">
                @if (count($navbarItems) > 0)
                    <table class="navigation-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>URL</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody id="navbar-items-body">
                            @foreach ($navbarItems as $item)
                                <tr class="sortable-item" data-id="{{ $item->id }}">
                                    <td class="order-cell">
                                        <div class="flex items-center justify-center gap-2">
                                            <span class="drag-handle">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M4 8h16M4 16h16" />
                                                </svg>
                                            </span>
                                            {{ $item->order }}
                                        </div>
                                        <input type="hidden" name="navbar_items[{{ $item->id }}][order]"
                                            value="{{ $item->order }}" class="order-input">
                                    </td>
                                    <td class="title-cell">{{ $item->title }}</td>
                                    <td class="url-cell">
                                        <a href="{{ $item->url }}" target="_blank" class="truncate max-w-xs block">
                                            {{ $item->url }}
                                        </a>
                                    </td>
                                    <td class="status-cell">
                                        <span
                                            class="status-badge {{ $item->is_active ? 'status-active' : 'status-inactive' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none"
                                                viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="{{ $item->is_active ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12' }}" />
                                            </svg>
                                            {{ $item->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </td>
                                    <td class="actions-cell">
                                        <div class="flex items-center justify-end gap-2">
                                            <button type="button" onclick="openEditModal({{ json_encode($item) }})"
                                                class="action-btn edit-btn">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                                                    viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                                Edit
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <p>No navigation items found</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Footer Section -->
        <div class="section-card">
            <div class="section-header">
                <div class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Footer Content
                </div>
            </div>

            <form action="{{ route('admin.footer.update') }}" method="POST" enctype="multipart/form-data"
                id="footer-form">
                @csrf
                @method('PUT')

                <div class="space-y-8">
                    <!-- Logo and Basic Info -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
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
                                <textarea name="footer[description]" rows="4" class="form-control"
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
                                <textarea name="footer[address]" rows="3" class="form-control" placeholder="Your organization's address">{{ old('footer.address', $footerData->address ?? '') }}</textarea>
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
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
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

                <!-- Footer Form Actions -->
                <div class="flex justify-end gap-3 mt-8 pt-6 border-t border-gray-200">
                    <a href="{{ route('admin.dashboard') }}"
                        class="px-6 py-3 border border-gray-300 rounded-lg font-medium text-gray-700 hover:bg-gray-50 transition">
                        Cancel
                    </a>
                    <button type="submit"
                        class="px-6 py-3 bg-secondary-color text-white rounded-lg font-medium transition">
                        Save Footer Changes
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal for Edit Navigation Item -->
    <div id="navModal" class="modal-overlay hidden">
        <div class="modal-container">
            <div class="modal-header">
                <h3 id="modalTitle" class="modal-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                    <span id="modalTitleText">Edit Navigation Item</span>
                </h3>
                <button type="button" onclick="closeModal()" class="modal-close">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="space-y-4">
                <div class="form-group">
                    <label for="modal-title" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        Title
                    </label>
                    <input type="text" id="modal-title" class="form-control" placeholder="e.g., About Us" required>
                </div>

                <div class="form-group">
                    <label for="modal-url" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                        </svg>
                        URL
                    </label>
                    <input type="text" id="modal-url" class="form-control"
                        placeholder="e.g., /about or https://example.com" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Status</label>
                    <div class="radio-group">
                        <label class="radio-label">
                            <input type="radio" name="modal-is_active" value="1" id="modal-is_active-1">
                            <span>Active</span>
                        </label>
                        <label class="radio-label">
                            <input type="radio" name="modal-is_active" value="0" id="modal-is_active-0">
                            <span>Inactive</span>
                        </label>
                    </div>
                    <div class="error-message" id="is_active-error"></div>
                </div>
            </div>

            <div class="modal-actions">
                <button type="button" onclick="closeModal()" class="modal-btn modal-btn-cancel">
                    Cancel
                </button>
                <button type="button" id="modalSaveBtn" onclick="saveNavigationItem()"
                    class="modal-btn modal-btn-save">
                    <span id="saveBtnText">Save Changes</span>
                </button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.0/Sortable.min.js"></script>
    <script>
        // ========== FUNGSI UNTUK SET RADIO BUTTON STATE ==========
        function setRadioState(isActive) {
            const activeRadio = document.getElementById('modal-is_active-1');
            const inactiveRadio = document.getElementById('modal-is_active-0');

            if (activeRadio && inactiveRadio) {
                if (isActive) {
                    activeRadio.checked = true;
                    inactiveRadio.checked = false;
                } else {
                    activeRadio.checked = false;
                    inactiveRadio.checked = true;
                }
            }
        }

        // ========== DOMContentLoaded ==========
        document.addEventListener('DOMContentLoaded', function() {
            console.log('Navigation page loaded');

            // Initialize Sortable for navigation items
            const navBody = document.getElementById('navbar-items-body');
            if (navBody) {
                try {
                    new Sortable(navBody, {
                        animation: 150,
                        ghostClass: 'sortable-ghost',
                        handle: '.drag-handle',
                        onEnd: function(evt) {
                            console.log('Drag ended, updating order...');
                            updateOrder();
                        }
                    });
                    console.log('Sortable initialized');
                } catch (error) {
                    console.error('Failed to initialize Sortable:', error);
                }
            } else {
                console.warn('navBody element not found for Sortable');
            }

            // Debug: Check if all elements exist
            console.log('Elements check:', {
                modal: document.getElementById('navModal'),
                modalTitle: document.getElementById('modal-title'),
                modalUrl: document.getElementById('modal-url'),
                modalCheckbox: document.getElementById('modal-is_active'),
                modalCheckboxInput: document.getElementById('modal-checkboxInput'),
                modalSaveBtn: document.getElementById('modalSaveBtn'),
                navBody: document.getElementById('navbar-items-body')
            });
        });

        function openEditModal(item) {
            console.log('Opening edit modal for item:', item);
            console.log('Item ID:', item.id);
            console.log('Item data:', JSON.stringify(item));

            // Set modal title
            document.getElementById('modalTitleText').textContent = 'Edit Navigation Item';
            document.getElementById('saveBtnText').textContent = 'Save Changes';

            // Set form values
            document.getElementById('modal-title').value = item.title || '';
            document.getElementById('modal-url').value = item.url || '';

            // Set radio button state
            const isActive = item.is_active === true || item.is_active === 1;
            setRadioState(isActive);

            // Store item id for later use - IMPORTANT!
            window.currentItemId = item.id;
            console.log('Set currentItemId to:', window.currentItemId);

            // Show modal
            const modal = document.getElementById('navModal');
            if (modal) {
                modal.classList.remove('hidden');
                console.log('Modal shown');
            } else {
                console.error('Modal element not found!');
            }
        }

        function closeModal() {
            document.getElementById('navModal').classList.add('hidden');
        }

        // Save Navigation Item (AJAX)
        function saveNavigationItem() {
            const saveBtn = document.getElementById('modalSaveBtn');
            const saveBtnText = document.getElementById('saveBtnText');
            const originalText = saveBtnText.textContent;

            // Show loading state
            saveBtn.disabled = true;
            saveBtnText.textContent = 'Saving...';

            // Get values from modal inputs
            const itemId = window.currentItemId;
            const title = document.getElementById('modal-title').value;
            const url = document.getElementById('modal-url').value;

            // Get radio button value
            const activeRadio = document.getElementById('modal-is_active-1');
            const isActive = activeRadio ? (activeRadio.checked ? 1 : 0) : 1;

            // Validate inputs
            if (!title.trim() || !url.trim()) {
                showNotification('Title and URL are required!', 'error');
                saveBtn.disabled = false;
                saveBtnText.textContent = originalText;
                return;
            }

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            console.log('CSRF Token found:', !!csrfToken);
            console.log('Item ID:', itemId);

            // Gunakan route sesuai dengan yang ada di web.php
            // Route: POST /navigation/update/{navigation}
            const urlEndpoint = `/navigation/update/${itemId}`;
            console.log('Endpoint URL:', urlEndpoint);
            console.log('Data to send:', {
                title,
                url,
                is_active: isActive
            });

            // Gunakan FormData
            const formData = new FormData();
            formData.append('_token', csrfToken);
            formData.append('title', title);
            formData.append('url', url);
            formData.append('is_active', isActive);

            // Debug: Show FormData contents
            console.log('FormData contents:');
            for (let [key, value] of formData.entries()) {
                console.log(`${key}: ${value}`);
            }

            // Send request
            fetch(urlEndpoint, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                        // JANGAN set Content-Type untuk FormData
                    },
                    body: formData
                })
                .then(response => {
                    console.log('Response received - Status:', response.status, response.statusText);
                    console.log('Response OK?:', response.ok);

                    // Handle specific errors
                    if (response.status === 404) {
                        throw new Error(`Route not found. Please check if the item with ID ${itemId} exists.`);
                    }

                    if (response.status === 419) {
                        throw new Error('CSRF token mismatch. Please refresh the page and try again.');
                    }

                    if (response.status === 422) {
                        return response.json().then(data => {
                            const errors = Object.values(data.errors || {}).flat().join(', ');
                            throw new Error(`Validation failed: ${errors}`);
                        });
                    }

                    if (!response.ok) {
                        return response.text().then(text => {
                            console.error('Raw error response:', text);
                            throw new Error(`Server error (${response.status}): ${text.substring(0, 100)}...`);
                        });
                    }

                    return response.json();
                })
                .then(data => {
                    console.log('Success response:', data);

                    if (data && data.success) {
                        // Show success message
                        saveBtnText.innerHTML = '✓ Saved!';
                        saveBtn.classList.remove('modal-btn-save');
                        saveBtn.classList.add('bg-green-600');

                        // Update the table row with new data
                        updateTableRow(itemId, title, url, isActive);

                        // Close modal after success
                        setTimeout(() => {
                            closeModal();
                            saveBtn.disabled = false;
                            saveBtnText.textContent = 'Save Changes';
                            saveBtn.classList.remove('bg-green-600');
                            saveBtn.classList.add('modal-btn-save');

                            showNotification(data.message || 'Navigation item updated successfully!',
                                'success');
                        }, 1500);
                    } else {
                        throw new Error(data?.message || 'Invalid response format from server');
                    }
                })
                .catch(error => {
                    console.error('Fetch error:', error);
                    console.error('Error stack:', error.stack);

                    saveBtnText.innerHTML = '✗ Error!';
                    saveBtn.classList.add('bg-red-600');

                    setTimeout(() => {
                        saveBtn.disabled = false;
                        saveBtnText.textContent = originalText;
                        saveBtn.classList.remove('bg-red-600');
                        saveBtn.classList.add('modal-btn-save');

                        showNotification(error.message || 'Failed to save. Please check console for details.',
                            'error');
                    }, 2000);
                });
        }

        // Update table row after successful edit
        function updateTableRow(itemId, title, url, isActive) {
            const row = document.querySelector(`tr[data-id="${itemId}"]`);
            if (row) {
                // Update title
                const titleCell = row.querySelector('.title-cell');
                if (titleCell) titleCell.textContent = title;

                // Update URL
                const urlCell = row.querySelector('.url-cell');
                const urlLink = urlCell ? urlCell.querySelector('a') : null;
                if (urlLink) {
                    urlLink.textContent = url;
                    urlLink.href = url;
                    urlLink.title = url;
                } else if (urlCell) {
                    // If no link element, update the cell directly
                    urlCell.innerHTML = `<a href="${url}" target="_blank" class="truncate max-w-xs block">${url}</a>`;
                }

                // Update status
                const statusBadge = row.querySelector('.status-badge');
                if (statusBadge) {
                    statusBadge.className = `status-badge ${isActive ? 'status-active' : 'status-inactive'}`;
                    statusBadge.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="${isActive ? 'M5 13l4 4L19 7' : 'M6 18L18 6M6 6l12 12'}" />
                </svg>
                ${isActive ? 'Active' : 'Inactive'}
            `;
                }
            } else {
                console.warn(`Row with data-id="${itemId}" not found`);
            }
        }

        // Update order after drag & drop
        function updateOrder() {
            const items = document.querySelectorAll('tr.sortable-item');
            const orderData = [];

            items.forEach((item, index) => {
                const id = item.getAttribute('data-id');
                const orderInput = item.querySelector('.order-input');
                const orderCell = item.querySelector('.order-cell span:not(.drag-handle)');

                if (orderInput) {
                    orderInput.value = index + 1;
                }
                if (orderCell) {
                    orderCell.textContent = index + 1;
                }

                if (id) {
                    orderData.push({
                        id: parseInt(id),
                        order: index + 1
                    });
                }
            });

            console.log('Order data to send:', orderData);

            // Save order via AJAX
            if (orderData.length > 0) {
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
                const url = '/navigation/update-order';

                console.log('Sending order update to:', url);

                fetch(url, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        },
                        body: JSON.stringify({
                            items: orderData,
                            _token: csrfToken
                        })
                    })
                    .then(response => {
                        console.log('Update order response status:', response.status);
                        return response.json();
                    })
                    .then(data => {
                        console.log('Update order response data:', data);
                        if (data.success) {
                            showNotification('Order updated successfully!', 'success');
                        } else {
                            showNotification('Failed to update order: ' + (data.message || 'Unknown error'), 'error');
                        }
                    })
                    .catch(error => {
                        console.error('Error updating order:', error);
                        showNotification('Error updating order. Please try again.', 'error');
                    });
            }
        }

        function showNotification(message, type = 'success') {
            // Remove existing notifications
            const existing = document.querySelectorAll('.custom-notification');
            existing.forEach(n => n.remove());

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

        // Test function untuk route baru
        window.testRouteNew = function() {
            console.log('=== Testing Navigation Update with New Route ===');

            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            console.log('CSRF Token:', csrfToken);

            const testData = {
                title: 'HOME Updated',
                url: '/home-updated',
                is_active: 1,
                _token: csrfToken
            };

            console.log('Test data:', testData);

            // Route baru: POST /navigation/update/{navigation}
            const url = `/navigation/update/1`;
            console.log('Testing URL:', url);

            // Dengan FormData
            const formData = new FormData();
            for (const key in testData) {
                formData.append(key, testData[key]);
            }

            fetch(url, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    body: formData
                })
                .then(response => {
                    console.log('Response Status:', response.status, response.statusText);
                    console.log('Response Headers:', Object.fromEntries([...response.headers]));
                    return response.json().catch(() => response.text());
                })
                .then(data => {
                    console.log('Response Data:', data);
                })
                .catch(error => {
                    console.error('Fetch Error:', error);
                });
        };
    </script>
@endsection
