@extends('auth.layouts.app')

@section('title', 'About Page Content Management')

@section('content')
    <style>
        :root {
            --primary-color: #1D546C;
            --primary-light: rgba(29, 84, 108, 0.1);
            --secondary-color: #1A3D64;
            --success-color: #38A169;
            --success-light: rgba(56, 161, 105, 0.15);
            --danger-color: #E53E3E;
            --danger-light: rgba(229, 62, 62, 0.15);
            --warning-color: #DD6B20;
            --info-color: #3182CE;
            --text-dark: #2D3748;
            --text-medium: #4A5568;
            --text-light: #718096;
            --border-color: #E2E8F0;
            --hover-bg: #F7FAFC;
            --card-bg: #FFFFFF;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            --radius-sm: 0.375rem;
            --radius-md: 0.5rem;
            --radius-lg: 0.75rem;
            --radius-xl: 1rem;
            --transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        }

        /* Base Container */
        .about-container {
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

        /* Cards */
        .section-card {
            background: var(--card-bg);
            border-radius: var(--radius-xl);
            padding: 2.5rem;
            margin-bottom: 2.5rem;
            box-shadow: var(--shadow-md);
            border: 1px solid var(--border-color);
            transition: var(--transition);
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

        /* Section Title Wrapper */
        .section-title-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 0.75rem;
            border-bottom: 2px solid var(--primary-light);
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--text-dark);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .section-title svg {
            width: 1.5rem;
            height: 1.5rem;
            color: var(--primary-color);
        }

        /* Add Button yang lebih kecil dan tepat */
        .add-btn {
            background: linear-gradient(135deg, var(--color-primary) 100%);
            color: white;
            border: none;
            padding: 0.6rem 1.2rem;
            border-radius: var(--radius-lg);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            box-shadow: var(--shadow-md);
            font-size: 0.9rem;
            height: fit-content;
        }

        .add-btn:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        .add-btn svg {
            width: 1rem;
            height: 1rem;
        }

        /* Atau alternatif button yang lebih minimalis */
        .add-btn.minimal {
            background: var(--primary-color);
            color: white;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.875rem;
        }

        .add-btn.minimal:hover {
            background: var(--secondary-color);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .section-title-wrapper {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            .add-btn {
                align-self: flex-start;
            }

            .section-title {
                font-size: 1.25rem;
            }
        }

        /* Form Elements */
        .form-group {
            margin-bottom: 1.75rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.25rem;
        }

        .required::after {
            content: '*';
            color: var(--danger-color);
            margin-left: 0.25rem;
        }

        .form-control {
            width: 100%;
            padding: 0.875rem 1rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            font-size: 1rem;
            transition: var(--transition);
            background: var(--card-bg);
            color: var(--text-dark);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
        }

        .form-control:hover:not(:focus) {
            border-color: #CBD5E0;
        }

        .textarea {
            min-height: 180px;
            resize: vertical;
            line-height: 1.6;
            padding: 1rem;
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
            border-radius: var(--radius-lg);
            border: 1px solid var(--border-color);
            background: var(--card-bg);
        }

        .activities-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
            min-width: 800px;
        }

        .activities-table th,
        .activities-table td {
            padding: 1rem 1.25rem;
            text-align: left;
            border-bottom: 1px solid var(--border-color);
        }

        .activities-table thead {
            background: var(--primary-light);
        }

        .table-header {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            white-space: nowrap;
        }

        .table-row {
            transition: var(--transition);
        }

        .table-row:hover {
            background: var(--hover-bg);
        }

        .table-cell {
            padding: 1rem 1.25rem;
            color: var(--text-medium);
            vertical-align: middle;
        }

        /* Icon Cell */
        .activity-icon-cell {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.5rem;
        }

        .activity-table-icon {
            width: 1.5rem;
            height: 1.5rem;
            color: var(--primary-color);
        }

        .icon-label {
            font-size: 0.75rem;
            color: var(--text-light);
            text-align: center;
        }

        /* Description Cell */
        .activity-description {
            max-width: 300px;
            line-height: 1.5;
        }

        /* Status Badge */
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 7px;
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            display: inline-block;
        }

        .status-active {
            background: rgba(56, 161, 105, 0.1);
            color: var(--success-color);
            border: 1px solid rgba(56, 161, 105, 0.2);
        }

        .status-inactive {
            background: rgba(229, 62, 62, 0.1);
            color: var(--danger-color);
            border: 1px solid rgba(229, 62, 62, 0.2);
        }

        /* Error Styles */
        .form-control.error {
            border-color: var(--danger-color);
            box-shadow: 0 0 0 3px rgba(229, 62, 62, 0.1);
        }

        .error-message {
            display: none;
            margin-top: 0.375rem;
            font-size: 0.875rem;
            color: var(--danger-color);
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            background: var(--danger-light);
            border-radius: var(--radius-md);
            border: 1px solid var(--danger-color);
        }

        /* Error state for icon selector */
        .icon-selector.error .icon-option {
            border-color: var(--danger-color);
        }

        /* Error state for radio buttons */
        .radio-group.error {
            border: 1px solid var(--danger-color);
            padding: 0.75rem;
            border-radius: var(--radius-md);
            background: var(--danger-light);
        }

        /* Hidden field styling */
        input[type="hidden"] {
            display: none;
        }

        /* Buttons */
        .btn {
            padding: 0.75rem 1.5rem;
            border-radius: var(--radius-lg);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            min-width: 120px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            font-size: 0.95rem;
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background: var(--secondary-color);
            transform: translateY(-1px);
        }

        .btn-secondary {
            background: white;
            color: var(--text-dark);
            border: 1px solid var(--border-color);
        }

        .btn-secondary:hover:not(:disabled) {
            background: var(--hover-bg);
            border-color: #CBD5E0;
        }

        .btn-danger {
            background: var(--danger-color);
            color: white;
        }

        .btn-danger:hover:not(:disabled) {
            background: #C53030;
            transform: translateY(-1px);
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.875rem;
            min-width: auto;
            border-radius: var(--radius-md);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--text-light);
        }

        .empty-state svg {
            width: 4rem;
            height: 4rem;
            margin: 0 auto 1.5rem;
            color: var(--border-color);
        }

        .empty-state p {
            font-size: 1.125rem;
            margin-bottom: 0.5rem;
            color: var(--text-medium);
        }

        .empty-state .subtext {
            font-size: 0.95rem;
            color: var(--text-light);
        }

        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.75);
            display: none;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            padding: 1rem;
            backdrop-filter: blur(4px);
        }

        .modal-overlay.active {
            display: flex;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        .modal-content {
            background: var(--card-bg);
            border-radius: var(--radius-xl);
            width: 100%;
            max-width: 500px;
            max-height: 90vh;
            overflow-y: auto;
            box-shadow: var(--shadow-xl);
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px) scale(0.95);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        .modal-header {
            padding: 1.75rem 2rem;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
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
            color: var(--text-light);
            cursor: pointer;
            padding: 0.5rem;
            border-radius: var(--radius-md);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: var(--danger-color);
            background: var(--danger-light);
        }

        .modal-close svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .modal-body {
            padding: 2rem;
        }

        .modal-footer {
            padding: 1.5rem 2rem;
            border-top: 1px solid var(--border-color);
            display: flex;
            justify-content: flex-end;
            gap: 0.75rem;
        }

        /* Alert Messages */
        .alert {
            padding: 1rem 1.25rem;
            border-radius: var(--radius-lg);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            border: 1px solid transparent;
        }

        .alert-success {
            background: var(--success-light);
            color: var(--success-color);
            border-color: var(--success-color);
        }

        .alert-error {
            background: var(--danger-light);
            color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .alert svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        /* Icon Selector */
        .icon-selector {
            margin-top: 0.5rem;
        }

        .icon-grid {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 0.5rem;
            margin-top: 0.75rem;
        }

        .icon-option {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 0.75rem 0.5rem;
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            cursor: pointer;
            transition: var(--transition);
            background: var(--card-bg);
        }

        .icon-option:hover {
            border-color: var(--primary-color);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .icon-option.selected {
            border-color: var(--primary-color);
            background: var(--primary-light);
            box-shadow: 0 0 0 2px rgba(29, 84, 108, 0.2);
        }

        .icon-option svg {
            width: 1.25rem;
            height: 1.25rem;
            margin-bottom: 0.375rem;
            color: var(--text-dark);
        }

        .icon-label {
            font-size: 0.7rem;
            color: var(--text-light);
            text-align: center;
            line-height: 1.2;
        }

        /* Radio Group */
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
            user-select: none;
            font-size: 0.95rem;
            color: var(--text-dark);
        }

        .radio-label input[type="radio"] {
            width: 1.125rem;
            height: 1.125rem;
            accent-color: var(--primary-color);
            cursor: pointer;
        }

        .radio-label:hover {
            color: var(--primary-color);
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

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid var(--border-color);
        }

        /* Grid Layout */
        .grid-2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        /* Notification */
        .notification {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            padding: 1rem 1.25rem;
            border-radius: var(--radius-lg);
            color: white;
            z-index: 99999;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            box-shadow: var(--shadow-lg);
            transform: translateX(120%);
            transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification-success {
            background: var(--success-color);
        }

        .notification-error {
            background: var(--danger-color);
        }

        .notification-info {
            background: var(--info-color);
        }

        .notification svg {
            width: 1.25rem;
            height: 1.25rem;
            flex-shrink: 0;
        }

        /* Description Modal Specific */
        .description-content {
            max-height: 300px;
            overflow-y: auto;
            line-height: 1.6;
            white-space: pre-wrap;
            word-wrap: break-word;
        }

        /* Empty State in Table Context */
        .activities-table-container .empty-state {
            padding: 3rem 2rem;
            border: 1px dashed var(--border-color);
            border-radius: var(--radius-lg);
            background: var(--card-bg);
            margin: 0;
        }

        /* Responsive */
        @media (max-width: 1024px) {
            .table-responsive {
                border-radius: var(--radius-md);
            }

            .activities-table th,
            .activities-table td {
                padding: 0.875rem 1rem;
                font-size: 0.875rem;
            }

            .activity-description {
                max-width: 200px;
            }
        }

        @media (max-width: 768px) {
            .about-container {
                margin: 1rem auto;
                padding: 0 0.75rem;
            }

            .page-header {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
                margin-bottom: 2rem;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.25rem;
            }

            .icon-grid {
                grid-template-columns: repeat(4, 1fr);
            }

            .modal-content {
                max-width: 95%;
            }

            .modal-body {
                padding: 1.5rem;
            }

            .grid-2 {
                grid-template-columns: 1fr;
                gap: 1rem;
            }

            .table-responsive {
                border: none;
                background: transparent;
            }

            .activities-table {
                min-width: 600px;
            }

            .table-header {
                font-size: 0.75rem;
            }

            .activity-description {
                max-width: 150px;
            }

            .modal-footer {
                flex-direction: column;
            }

            .modal-footer .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .section-card {
                padding: 1.25rem;
            }

            .icon-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .btn {
                min-width: auto;
                padding: 0.75rem 1.25rem;
            }

            .form-actions .btn {
                width: 100%;
            }
        }

        /* Action Buttons Base Style */
        .action-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            border-radius: 8px;
            font-size: 0.875rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s ease;
            border: 1px solid transparent;
            text-decoration: none;
            white-space: nowrap;
        }

        .action-btn svg {
            width: 1rem;
            height: 1rem;
            flex-shrink: 0;
        }

        /* Edit Button */
        .edit-btn {
            background: rgba(59, 130, 246, 0.1);
            color: #3b82f6;
            border-color: rgba(59, 130, 246, 0.2);
        }

        .edit-btn:hover {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(59, 130, 246, 0.3);
        }

        /* Delete Button */
        .delete-btn {
            background: rgba(239, 68, 68, 0.1);
            color: #ef4444;
            border-color: rgba(239, 68, 68, 0.2);
        }

        .delete-btn:hover {
            background: #ef4444;
            color: white;
            border-color: #ef4444;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(239, 68, 68, 0.3);
        }

        /* View Button (optional) */
        .view-btn {
            background: rgba(34, 197, 94, 0.1);
            color: #22c55e;
            border-color: rgba(34, 197, 94, 0.2);
        }

        .view-btn:hover {
            background: #22c55e;
            color: white;
            border-color: #22c55e;
            transform: translateY(-1px);
            box-shadow: 0 2px 8px rgba(34, 197, 94, 0.3);
        }

        /* Button Groups */
        .action-buttons {
            display: flex;
            gap: 0.5rem;
            justify-content: center;
        }

        /* Untuk button tanpa text (icon only) */
        .action-btn.icon-only {
            padding: 0.5rem;
            border-radius: 6px;
        }

        .action-btn.icon-only svg {
            margin: 0;
        }

        /* Button sizes */
        .action-btn.sm {
            padding: 0.375rem 0.75rem;
            font-size: 0.75rem;
        }

        .action-btn.lg {
            padding: 0.75rem 1.5rem;
            font-size: 1rem;
        }

        /* Disabled state */
        .action-btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
            transform: none !important;
            box-shadow: none !important;
        }

        .action-btn:disabled:hover {
            background: inherit;
            color: inherit;
            border-color: inherit;
        }

        /* Table cell specific */
        .table-cell .action-buttons {
            justify-content: flex-start;
        }

        .actions-cell .action-buttons {
            justify-content: center;
        }

        /* Mobile responsiveness */
        @media (max-width: 640px) {
            .action-btn {
                padding: 0.375rem 0.75rem;
                font-size: 0.75rem;
            }

            .action-btn svg {
                width: 0.875rem;
                height: 0.875rem;
            }

            .action-btn.icon-only {
                padding: 0.375rem;
            }

            .action-buttons {
                gap: 0.25rem;
            }
        }
    </style>
    <div class="about-container">
        <!-- Header -->
        <div class="page-header">
            <h1 class="page-title">Edit About Page</h1>
        </div>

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

        <!-- Introduction Section -->
        <div class="section-card">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                </svg>
                Introduction
            </h2>
            <form id="introduction-form" method="POST" action="{{ route('admin.about.update-introduction') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label required" for="introduction-title">
                        Section Title
                    </label>
                    <input type="text" id="introduction-title" name="title" class="form-control" required
                        placeholder="Enter section title..."
                        value="{{ old('title', $introduction->title ?? 'Who We Are') }}">
                </div>
                <div class="form-group">
                    <label class="form-label required" for="introduction-content">
                        Content
                    </label>
                    <textarea id="introduction-content" name="content" class="form-control textarea" rows="6" required
                        placeholder="Describe your organization's mission and values...">{{ old('content', $introduction->content ?? '') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" onclick="saveIntroduction()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Save Introduction
                    </button>
                </div>
            </form>
        </div>

        <!-- Core Activities Section -->
        <div class="section-card">
            <div class="section-title-wrapper">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    Core Activities
                    <span class="text-sm font-normal text-gray-600 ml-2">({{ $activities->count() }})</span>
                </h2>
                <button type="button" id="add-activity-btn" class="add-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Add Activity
                </button>
            </div>

            <!-- Activities Table -->
            <div class="activities-table-container" id="activities-table-container">
                @if ($activities->count() > 0)
                    <div class="table-responsive">
                        <table class="activities-table">
                            <thead>
                                <tr>
                                    <th class="table-header">No</th>
                                    <th class="table-header">Icon</th>
                                    <th class="table-header">Title</th>
                                    <th class="table-header">Description</th>
                                    <th class="table-header">Status</th>
                                    <th class="table-header text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($activities as $index => $activity)
                                    <tr class="table-row" data-id="{{ $activity->id }}">
                                        <td class="table-cell">{{ $index + 1 }}</td>
                                        <td class="table-cell">
                                            <div class="activity-icon-cell">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="activity-table-icon"
                                                    fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    @switch($activity->icon)
                                                        @case('building')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                                        @break

                                                        @case('book-open')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                                        @break

                                                        @case('academic-cap')
                                                            <path d="M12 14l9-5-9-5-9 5 9 5z" />
                                                            <path
                                                                d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222" />
                                                        @break

                                                        @case('users')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 2.5l-2.5 2.5-2.5-2.5" />
                                                        @break

                                                        @case('light-bulb')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z" />
                                                        @break

                                                        @case('shield-check')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                        @break

                                                        @case('chart-bar')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                                        @break

                                                        @case('globe')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9" />
                                                        @break

                                                        @case('wrench')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                        @break

                                                        @case('heart')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                                                        @break

                                                        @default
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                                d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                                    @endswitch
                                                </svg>
                                                <span
                                                    class="icon-label">{{ ucfirst(str_replace('-', ' ', $activity->icon)) }}</span>
                                            </div>
                                        </td>
                                        <td class="table-cell font-semibold">{{ $activity->title }}</td>
                                        <td class="table-cell">
                                            <div class="activity-description">
                                                {{ Str::limit($activity->content, 100) }}
                                            </div>
                                        </td>
                                        <td class="table-cell">
                                            <span
                                                class="status-badge {{ $activity->is_active ? 'status-active' : 'status-inactive' }}">
                                                {{ $activity->is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                        <td class="table-cell">
                                            <div class="flex justify-center space-x-2">
                                                <button type="button" class="action-btn edit-btn edit-activity-btn"
                                                    data-id="{{ $activity->id }}" title="Edit">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                    </svg>
                                                    Edit
                                                </button>
                                                <button type="button" class="action-btn delete-btn delete-activity-btn"
                                                    data-id="{{ $activity->id }}" title="Delete">
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                    Delete
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        <p>No activities yet</p>
                        <p class="subtext">Add your first activity to get started</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Foundation Section -->
        <div class="section-card">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
                Foundation
            </h2>
            <form id="foundation-form" method="POST" action="{{ route('admin.about.update-foundation') }}">
                @csrf
                <div class="form-group">
                    <label class="form-label required" for="foundation-title">
                        Section Title
                    </label>
                    <input type="text" id="foundation-title" name="title" class="form-control" required
                        placeholder="Enter section title..."
                        value="{{ old('title', $foundation->title ?? 'Collaboration & Foundation') }}">
                </div>
                <div class="form-group">
                    <label class="form-label required" for="foundation-content">
                        Content
                    </label>
                    <textarea id="foundation-content" name="content" class="form-control textarea" rows="6" required
                        placeholder="Describe your organization's foundation and collaborations...">{{ old('content', $foundation->content ?? '') }}</textarea>
                </div>
                <div class="form-actions">
                    <button type="button" class="btn btn-primary" onclick="saveFoundation()">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                        </svg>
                        Save Foundation
                    </button>
                </div>
            </form>
        </div>

        <!-- Add/Edit Activity Modal -->
        <div id="activity-modal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                        <span id="modal-title">Edit Navigation Item</span>
                    </h3>
                    <button type="button" class="modal-close close-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <form id="activity-form">
                    @csrf
                    <input type="hidden" id="activity-id" name="id">
                    <input type="hidden" id="activity-order" name="order" value="{{ $nextOrder ?? 1 }}">

                    <div class="modal-body">
                        <div class="form-group">
                            <label class="form-label required" for="activity-title">Activity Title</label>
                            <input type="text" id="activity-title" name="title" class="form-control" required
                                placeholder="Enter activity title...">
                            <div class="error-message" id="title-error"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label required" for="activity-content">Description</label>
                            <textarea id="activity-content" name="content" class="form-control textarea" rows="4" required
                                placeholder="Describe the activity..."></textarea>
                            <div class="error-message" id="content-error"></div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Icon</label>
                            <div class="icon-selector">
                                <div class="icon-grid" id="icon-grid">
                                    <!-- Icons will be populated by JavaScript -->
                                </div>
                                <input type="hidden" id="activity-icon" name="icon" value="shield-check">
                                <div class="error-message" id="icon-error"></div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Status</label>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="is_active" value="1" id="is_active_1">
                                    <span>Active</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="is_active" value="0" id="is_active_0">
                                    <span>Inactive</span>
                                </label>
                            </div>
                            <div class="error-message" id="is_active-error"></div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary close-modal">Cancel</button>
                        <button type="submit" class="btn btn-primary" id="save-activity-btn">
                            Save Activity
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <!-- Description Modal -->
        <div id="description-modal" class="modal-overlay">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title">Activity Description</h3>
                    <button type="button" class="modal-close close-description-modal">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-label">Full Description</label>
                        <div class="description-content p-3 bg-gray-50 rounded-lg border border-gray-200"
                            id="full-description-content">
                            <!-- Description will be loaded here -->
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary close-description-modal">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Get CSRF token
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            // Modal elements
            const modal = document.getElementById('activity-modal');
            const modalTitle = document.getElementById('modal-title');
            const activityForm = document.getElementById('activity-form');
            const activityIdInput = document.getElementById('activity-id');
            const activityTitleInput = document.getElementById('activity-title');
            const activityContentInput = document.getElementById('activity-content');
            const activityIconInput = document.getElementById('activity-icon');
            const activityOrderInput = document.getElementById('activity-order');

            // Description modal elements
            const descModal = document.getElementById('description-modal');

            // Available icons
            const icons = [{
                    value: 'building',
                    label: 'Building',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>'
                },
                {
                    value: 'book-open',
                    label: 'Book',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>'
                },
                {
                    value: 'academic-cap',
                    label: 'Education',
                    icon: '<path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"/>'
                },
                {
                    value: 'users',
                    label: 'Users',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5 2.5l-2.5 2.5-2.5-2.5"/>'
                },
                {
                    value: 'light-bulb',
                    label: 'Idea',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>'
                },
                {
                    value: 'shield-check',
                    label: 'Security',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>'
                },
                {
                    value: 'chart-bar',
                    label: 'Analytics',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>'
                },
                {
                    value: 'globe',
                    label: 'Global',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>'
                },
                {
                    value: 'wrench',
                    label: 'Tools',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>'
                },
                {
                    value: 'heart',
                    label: 'Community',
                    icon: '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>'
                }
            ];

            // Initialize icon grid
            function initIconGrid() {
                const iconGrid = document.getElementById('icon-grid');
                iconGrid.innerHTML = '';

                icons.forEach(icon => {
                    const iconElement = document.createElement('div');
                    iconElement.className = 'icon-option';
                    iconElement.dataset.value = icon.value;
                    iconElement.innerHTML = `
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        ${icon.icon}
                    </svg>
                    <span class="icon-label">${icon.label}</span>
                `;

                    iconElement.addEventListener('click', () => {
                        // Remove selected class from all icons
                        document.querySelectorAll('.icon-option').forEach(el => {
                            el.classList.remove('selected');
                        });

                        // Add selected class to clicked icon
                        iconElement.classList.add('selected');
                        activityIconInput.value = icon.value;
                    });

                    iconGrid.appendChild(iconElement);
                });
            }

            // Open modal for ADD
            function openAddModal() {
                // Reset form
                activityForm.reset();
                activityIdInput.value = '';
                activityOrderInput.value = {{ $activities->count() + 1 }};

                // Set default values
                document.getElementById('is_active_1').checked = true;
                activityIconInput.value = 'shield-check';

                // Set modal title
                modalTitle.textContent = 'Add New Activity';

                // Initialize icon grid dan select default
                initIconGrid();
                setTimeout(() => {
                    const defaultIcon = document.querySelector('.icon-option[data-value="shield-check"]');
                    if (defaultIcon) {
                        defaultIcon.classList.add('selected');
                    }
                }, 50);

                // Show modal
                modal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Load activity data for editing
            async function loadActivityData(activityId) {
                try {
                    showNotification('Loading activity...', 'info');

                    // Gunakan endpoint yang benar (sesuaikan dengan route Anda)
                    const response = await fetch(`/activities/${activityId}/edit`, {
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    if (!response.ok) {
                        throw new Error(`HTTP ${response.status}: Failed to load activity`);
                    }

                    const data = await response.json();

                    if (data.success && data.activity) {
                        const activity = data.activity;

                        console.log('Activity data loaded:', activity);

                        // Set form values
                        activityIdInput.value = activity.id;
                        activityTitleInput.value = activity.title || '';
                        activityContentInput.value = activity.content || '';
                        activityIconInput.value = activity.icon || 'shield-check';

                        // Set radio buttons
                        if (activity.is_active == 1) {
                            document.getElementById('is_active_1').checked = true;
                            document.getElementById('is_active_0').checked = false;
                        } else {
                            document.getElementById('is_active_1').checked = false;
                            document.getElementById('is_active_0').checked = true;
                        }

                        // Set modal title
                        modalTitle.textContent = 'Edit Activity';

                        // Initialize icon grid dan select correct icon
                        initIconGrid();
                        setTimeout(() => {
                            const iconValue = activity.icon || 'shield-check';
                            const iconOption = document.querySelector(
                                `.icon-option[data-value="${iconValue}"]`);
                            if (iconOption) {
                                iconOption.classList.add('selected');
                            }
                        }, 50);

                        // Show modal
                        modal.classList.add('active');
                        document.body.style.overflow = 'hidden';

                    } else {
                        throw new Error(data.message || 'Failed to load activity');
                    }
                } catch (error) {
                    console.error('Error loading activity:', error);
                    showNotification('Failed to load activity: ' + error.message, 'error');
                }
            }

            // Close modal
            function closeModal() {
                modal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            // Save/Update activity
            activityForm.addEventListener('submit', async function(e) {
                e.preventDefault();

                const formData = new FormData(this);
                const saveBtn = document.getElementById('save-activity-btn');
                const originalText = saveBtn.innerHTML;
                const isEdit = !!activityIdInput.value;

                // Clear previous errors
                clearErrors();

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<div class="loading"></div> Saving...';

                try {
                    const url = isEdit ?
                        `/activities/${activityIdInput.value}/update` :
                        '/activities';

                    const response = await fetch(url, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        closeModal();
                        showNotification(data.message || 'Activity saved successfully!', 'success');

                        // Reload page to show updated data
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);

                    } else {
                        // Display validation errors
                        if (data.errors) {
                            displayErrors(data.errors);
                        }
                        throw new Error(data.message || 'Failed to save activity');
                    }

                } catch (error) {
                    console.error('Error saving activity:', error);

                    // Jika error bukan dari validation, show notification
                    if (!error.errors) {
                        showNotification('Failed to save activity: ' + error.message, 'error');
                    }

                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }
            });

            // Clear error messages
            function clearErrors() {
                document.querySelectorAll('.error-message').forEach(el => {
                    el.textContent = '';
                    el.style.display = 'none';
                });
            }

            // Display validation errors
            function displayErrors(errors) {
                for (const field in errors) {
                    const errorElement = document.getElementById(`${field}-error`);
                    if (errorElement) {
                        errorElement.textContent = errors[field][0];
                        errorElement.style.display = 'block';

                        // Highlight the input field
                        const inputElement = document.querySelector(`[name="${field}"]`);
                        if (inputElement) {
                            inputElement.classList.add('error');
                        }
                    }
                }
            }

            // Remove error class on input
            document.addEventListener('input', function(e) {
                if (e.target.matches('.form-control')) {
                    e.target.classList.remove('error');
                    const errorElement = document.getElementById(`${e.target.name}-error`);
                    if (errorElement) {
                        errorElement.style.display = 'none';
                    }
                }
            });

            // Save Introduction - AJAX version
            window.saveIntroduction = async function() {
                const form = document.getElementById('introduction-form');
                const formData = new FormData(form);
                const saveBtn = form.querySelector('button[type="button"]');
                const originalText = saveBtn.innerHTML;

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<div class="loading"></div> Saving...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        showNotification(data.message || 'Introduction saved successfully!', 'success');
                        // Refresh page setelah 1.5 detik untuk update data
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        throw new Error(data.message || 'Failed to save introduction');
                    }
                } catch (error) {
                    console.error('Error saving introduction:', error);
                    showNotification('Failed to save introduction: ' + error.message, 'error');
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }
            };

            // Save Foundation - AJAX version
            window.saveFoundation = async function() {
                const form = document.getElementById('foundation-form');
                const formData = new FormData(form);
                const saveBtn = form.querySelector('button[type="button"]');
                const originalText = saveBtn.innerHTML;

                saveBtn.disabled = true;
                saveBtn.innerHTML = '<div class="loading"></div> Saving...';

                try {
                    const response = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        },
                        body: formData
                    });

                    const data = await response.json();

                    if (data.success) {
                        showNotification(data.message || 'Foundation saved successfully!', 'success');
                        // Refresh page setelah 1.5 detik untuk update data
                        setTimeout(() => {
                            window.location.reload();
                        }, 1500);
                    } else {
                        throw new Error(data.message || 'Failed to save foundation');
                    }
                } catch (error) {
                    console.error('Error saving foundation:', error);
                    showNotification('Failed to save foundation: ' + error.message, 'error');
                } finally {
                    saveBtn.disabled = false;
                    saveBtn.innerHTML = originalText;
                }
            };

            // Delete activity
            async function deleteActivity(activityId) {
                if (!confirm('Are you sure you want to delete this activity? This action cannot be undone.')) {
                    return;
                }

                try {
                    const response = await fetch(`/activities/${activityId}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            'Accept': 'application/json'
                        }
                    });

                    const data = await response.json();

                    if (!response.ok || !data.success) {
                        throw new Error(data.message || 'Failed to delete activity');
                    }

                    showNotification(data.message || 'Activity deleted successfully!', 'success');

                    // Remove activity from list
                    const activityItem = document.querySelector(`.table-row[data-id="${activityId}"]`);
                    if (activityItem) {
                        activityItem.style.opacity = '0.5';
                        activityItem.style.transform = 'translateX(-20px)';

                        setTimeout(() => {
                            activityItem.remove();
                            // Update numbering
                            const tableRows = document.querySelectorAll('.table-row');
                            tableRows.forEach((row, index) => {
                                row.querySelector('td:first-child').textContent = index + 1;
                            });

                            if (document.querySelectorAll('.table-row').length === 0) {
                                document.getElementById('activities-table-container').innerHTML = `
                                <div class="empty-state">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    <p>No activities yet</p>
                                    <p class="subtext">Add your first activity to get started</p>
                                </div>
                            `;
                            }
                        }, 300);
                    }

                } catch (error) {
                    console.error('Error deleting activity:', error);
                    showNotification('Failed to delete activity: ' + error.message, 'error');
                }
            }

            // Function to view full description
            function viewFullDescription(activityId, description) {
                const descriptionContent = document.getElementById('full-description-content');

                descriptionContent.textContent = description;
                descModal.classList.add('active');
                document.body.style.overflow = 'hidden';
            }

            // Close description modal
            function closeDescriptionModal() {
                descModal.classList.remove('active');
                document.body.style.overflow = 'auto';
            }

            // Event Listeners
            document.getElementById('add-activity-btn')?.addEventListener('click', openAddModal);

            document.querySelectorAll('.close-modal').forEach(btn => {
                btn.addEventListener('click', closeModal);
            });

            document.querySelectorAll('.close-description-modal').forEach(btn => {
                btn.addEventListener('click', closeDescriptionModal);
            });

            modal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeModal();
                }
            });

            descModal.addEventListener('click', function(e) {
                if (e.target === this) {
                    closeDescriptionModal();
                }
            });

            // Edit activity button
            document.addEventListener('click', function(e) {
                if (e.target.closest('.edit-activity-btn')) {
                    const activityId = e.target.closest('.edit-activity-btn').getAttribute('data-id');
                    loadActivityData(activityId);
                }

                if (e.target.closest('.delete-activity-btn')) {
                    const activityId = e.target.closest('.delete-activity-btn').getAttribute('data-id');
                    deleteActivity(activityId);
                }
            });

            // Keyboard support
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && modal.classList.contains('active')) {
                    closeModal();
                }
                if (e.key === 'Escape' && descModal.classList.contains('active')) {
                    closeDescriptionModal();
                }
            });

            // Notification function
            function showNotification(message, type = 'success') {
                // Remove existing notifications
                const existingNotifications = document.querySelectorAll('.notification');
                existingNotifications.forEach(n => n.remove());

                // Create notification
                const notification = document.createElement('div');
                notification.className = `notification notification-${type}`;
                notification.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="${
                        type === 'success' ? 'M5 13l4 4L19 7' : 
                        type === 'error' ? 'M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z' :
                        'M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z'
                    }" />
                </svg>
                <span>${message}</span>
            `;

                document.body.appendChild(notification);

                // Trigger animation
                setTimeout(() => {
                    notification.classList.add('show');
                }, 10);

                // Remove after 3 seconds
                setTimeout(() => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        notification.remove();
                    }, 300);
                }, 3000);
            }

            // Initialize
            initIconGrid();
        });
    </script>
@endsection
