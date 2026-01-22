@extends('auth.layouts.app')

@section('title', 'Add New Category')

@section('content')
<style>
    :root {
        --color-primary: #1D546C;
        --color-secondary: #1A3D64;
        --color-accent: #2A9D8F;
        --color-success: #22543D;
        --color-danger: #742A2A;
        --color-warning: #7C2D12;
        --color-info: #2A4365;
        --color-dark: #2D3748;
        --color-medium: #4A5568;
        --color-light: #F7FAFC;
        --color-border: #E2E8F0;
        --color-card-shadow: rgba(0, 0, 0, 0.08);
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
        border-bottom: 2px solid var(--color-primary);
    }

    .page-title {
        font-size: 2rem;
        font-weight: 700;
        color: var(--color-primary);
    }

    /* Breadcrumb */
    .breadcrumb-nav {
        background: none;
        padding: 0;
        margin: 1rem 0;
    }

    .breadcrumb-item a {
        color: var(--color-primary);
        text-decoration: none;
        transition: color 0.3s ease;
    }

    .breadcrumb-item a:hover {
        color: var(--color-accent);
        text-decoration: underline;
    }

    .breadcrumb-item.active {
        color: var(--color-medium);
    }

    /* ===== CARD STYLES ===== */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 6px 25px var(--color-card-shadow);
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

    /* ===== FORM STYLES ===== */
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

    /* ===== SELECT STYLES ===== */
    .form-select {
        width: 100%;
        padding: 1rem 1.25rem;
        border: 2px solid var(--color-border);
        border-radius: 12px;
        font-size: 1rem;
        transition: all 0.3s ease;
        background: white url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%23343a40' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M2 5l6 6 6-6'/%3e%3c/svg%3e") no-repeat right 1.25rem center/16px 12px;
        -webkit-appearance: none;
        -moz-appearance: none;
        appearance: none;
        cursor: pointer;
    }

    .form-select:focus {
        outline: none;
        border-color: var(--color-primary);
        box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
    }

    /* ===== PREVIEW CARD ===== */
    .preview-card {
        background: var(--color-light);
        border: 2px solid var(--color-border);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1rem;
    }

    .preview-title {
        font-size: 0.875rem;
        color: var(--color-medium);
        margin-bottom: 0.5rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .preview-content {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
    }

    .preview-name {
        font-size: 1.25rem;
        font-weight: 700;
        color: var(--color-dark);
    }

    .preview-type {
        font-size: 0.875rem;
        color: var(--color-medium);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .type-badge {
        display: inline-block;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        background: rgba(66, 153, 225, 0.15);
        color: var(--color-info);
        border: 1px solid rgba(66, 153, 225, 0.3);
        text-transform: capitalize;
    }

    /* ===== BUTTONS ===== */
    .btn {
        padding: 0.875rem 2rem;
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
        text-decoration: none;
    }

    .btn-back {
        background: white;
        color: var(--color-dark);
        border: 2px solid var(--color-border);
    }

    .btn-back:hover {
        background: var(--color-light);
        border-color: var(--color-dark);
        transform: translateY(-2px);
        color: var(--color-dark);
        text-decoration: none;
    }

    .btn-reset {
        background: white;
        color: var(--color-warning);
        border: 2px solid #F59E0B;
    }

    .btn-reset:hover {
        background: #FEF3C7;
        color: #D97706;
        transform: translateY(-2px);
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-accent) 100%);
        color: white;
        box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 30px rgba(29, 84, 108, 0.4);
        color: white;
        text-decoration: none;
    }

    .btn-group {
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        margin-top: 2rem;
        padding-top: 1.5rem;
        border-top: 2px solid var(--color-light);
    }

    /* ===== ALERTS ===== */
    .alert {
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        animation: slideIn 0.3s ease;
    }

    .alert-info {
        background: rgba(66, 153, 225, 0.15);
        border: 2px solid #4299E1;
        color: var(--color-info);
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

    /* ===== VALIDATION STYLES ===== */
    .is-invalid {
        border-color: var(--color-danger) !important;
    }

    .is-invalid:focus {
        box-shadow: 0 0 0 4px rgba(245, 101, 101, 0.1) !important;
    }

    .invalid-feedback {
        display: block;
        margin-top: 0.5rem;
        font-size: 0.875rem;
        color: var(--color-danger);
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .invalid-feedback svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* ===== RESPONSIVE ===== */
    @media (max-width: 768px) {
        .container {
            margin: 1rem auto;
            padding: 0 0.75rem;
        }

        .section-card {
            padding: 1.5rem;
        }

        .page-title {
            font-size: 1.75rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .btn-group {
            flex-direction: column;
        }

        .btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .section-card {
            padding: 1.25rem;
        }

        .page-title {
            font-size: 1.5rem;
        }

        .section-title {
            font-size: 1.25rem;
        }

        .form-control,
        .form-select {
            padding: 0.875rem 1rem;
        }
    }

    /* ===== TYPE ICONS ===== */
    .type-icon {
        width: 24px;
        height: 24px;
        color: var(--color-primary);
    }

    .preview-badge {
        display: inline-flex;
        align-items: center;
        padding: 0.25rem 0.75rem;
        border-radius: 20px;
        font-size: 0.75rem;
        font-weight: 600;
        gap: 0.375rem;
    }

    .preview-badge-main {
        background: rgba(29, 84, 108, 0.15);
        color: var(--color-primary);
        border: 1px solid rgba(29, 84, 108, 0.3);
    }

    .preview-badge-sub {
        background: rgba(42, 157, 143, 0.15);
        color: var(--color-accent);
        border: 1px solid rgba(42, 157, 143, 0.3);
    }
</style>

<div class="container">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Add New Category</h1>
    </div>

    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="breadcrumb-nav">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="{{ route('categories.index') }}">All Categories</a>
            </li>
            <li class="breadcrumb-item active">Add New</li>
        </ol>
    </nav>

    <!-- Form Section -->
    <div class="section-card">
        <div class="section-header">
            <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                </svg>
                Category Details
            </h2>
        </div>

        <form action="{{ route('categories.store') }}" method="POST">
            @csrf
            
            <!-- Category Name -->
            <div class="form-group">
                <label for="name" class="form-label required">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                    </svg>
                    Category Name
                </label>
                <input type="text" 
                       class="form-control @error('name') is-invalid @enderror" 
                       id="name" 
                       name="name" 
                       value="{{ old('name') }}"
                       placeholder="Enter category name (e.g., Technology, Sports, News)"
                       required>
                @error('name')
                    <div class="invalid-feedback">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Category Type -->
            <div class="form-group">
                <label for="type" class="form-label required">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    Content Type
                </label>
                <select class="form-select @error('type') is-invalid @enderror" 
                        id="type" 
                        name="type"
                        required>
                    <option value="">Select Content Type</option>
                    <option value="news" {{ old('type') == 'news' ? 'selected' : '' }}>News</option>
                    <option value="publication" {{ old('type') == 'publication' ? 'selected' : '' }}>Publication</option>
                    <option value="event" {{ old('type') == 'event' ? 'selected' : '' }}>Event</option>
                    <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video</option>
                    <option value="gallery" {{ old('type') == 'gallery' ? 'selected' : '' }}>Gallery</option>
                </select>
                @error('type')
                    <div class="invalid-feedback">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Parent Category -->
            <div class="form-group">
                <label for="parent_id" class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                    </svg>
                    Parent Category
                </label>
                <select class="form-select @error('parent_id') is-invalid @enderror" 
                        id="parent_id" 
                        name="parent_id">
                    <option value="">Select Parent Category (Optional)</option>
                    @foreach($parentCategories as $parent)
                        <option value="{{ $parent->id }}" {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                            {{ $parent->name }} ({{ $parent->type }})
                        </option>
                    @endforeach
                </select>
                @error('parent_id')
                    <div class="invalid-feedback">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror
            </div>

            <!-- Display Order -->
            <div class="form-group">
                <label for="order" class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                    </svg>
                    Display Order
                </label>
                <input type="number" 
                       class="form-control @error('order') is-invalid @enderror" 
                       id="order" 
                       name="order" 
                       value="{{ old('order', 0) }}"
                       min="0"
                       placeholder="0">
                @error('order')
                    <div class="invalid-feedback">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                        </svg>
                        {{ $message }}
                    </div>
                @enderror>
            </div>

            <!-- Form Actions -->
            <div class="btn-group">
                <a href="{{ route('categories.index') }}" class="btn btn-back">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Back to List
                </a>
                <button type="reset" class="btn btn-reset">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Reset Form
                </button>
                <button type="submit" class="btn btn-submit">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4" />
                    </svg>
                    Create Category
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Live preview functionality
    document.addEventListener('DOMContentLoaded', function() {
        const nameInput = document.getElementById('name');
        const typeSelect = document.getElementById('type');
        const parentSelect = document.getElementById('parent_id');
        
        // Auto-focus on name input
        nameInput.focus();
    });
</script>
@endsection