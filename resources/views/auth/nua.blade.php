{{-- resources/views/admin/nua/edit.blade.php --}}
@extends('auth.layouts.app')

@section('title', 'Edit NUA URL - CITIESLAB')

@section('content')
<style>
    :root {
        --color-primary: #1D546C;
        --color-secondary: #1A3D64;
        --color-dark: #0C2B4E;
        --color-light: #F4F4F4;
        --color-success: #38A169;
        --color-danger: #E53E3E;
    }

    /* Page Header */
    .page-header {
        margin-bottom: 2.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 2px solid var(--color-light);
    }

    .page-title {
        font-size: 2.5rem;
        font-weight: 800;
        color: var(--color-dark);
        margin-bottom: 0.5rem;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .page-subtitle {
        color: #718096;
        font-size: 1.1rem;
    }

    /* Main Card */
    .main-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 2.5rem;
        box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(226, 232, 240, 0.8);
        position: relative;
        overflow: hidden;
    }

    .main-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        border-radius: 5px 0 0 5px;
    }

    .card-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 2rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid rgba(226, 232, 240, 0.8);
    }

    .card-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-icon svg {
        width: 30px;
        height: 30px;
        color: white;
    }

    .card-title {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-dark);
    }

    .card-subtitle {
        color: #718096;
        font-size: 1rem;
        margin-top: 0.25rem;
    }

    /* Form Styles */
    .form-group {
        margin-bottom: 2rem;
    }

    .form-label {
        display: block;
        margin-bottom: 0.75rem;
        font-weight: 600;
        color: var(--color-dark);
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .form-label svg {
        width: 20px;
        height: 20px;
        color: var(--color-primary);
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

    .help-text {
        font-size: 0.9rem;
        color: #718096;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .help-text svg {
        width: 16px;
        height: 16px;
        flex-shrink: 0;
    }

    /* URL Preview */
    .url-preview {
        background: var(--color-light);
        border-radius: 12px;
        padding: 1.5rem;
        margin-top: 1.5rem;
        border: 1px solid #E2E8F0;
    }

    .url-preview-title {
        font-weight: 600;
        color: var(--color-dark);
        margin-bottom: 0.75rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .url-preview-title svg {
        width: 18px;
        height: 18px;
        color: var(--color-primary);
    }

    .preview-link {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-primary);
        text-decoration: none;
        font-weight: 500;
        padding: 0.5rem 1rem;
        background: white;
        border-radius: 8px;
        border: 1px solid #E2E8F0;
        transition: all 0.3s ease;
    }

    .preview-link:hover {
        background: var(--color-primary);
        color: white;
        border-color: var(--color-primary);
    }

    .preview-link svg {
        width: 16px;
        height: 16px;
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

    /* Success Message */
    .alert-success {
        background: rgba(56, 161, 105, 0.1);
        border: 1px solid rgba(56, 161, 105, 0.2);
        color: var(--color-success);
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 2rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .alert-success svg {
        width: 20px;
        height: 20px;
        flex-shrink: 0;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .main-card {
            padding: 1.75rem;
        }
        
        .page-title {
            font-size: 2rem;
        }
        
        .card-header {
            flex-direction: column;
            text-align: center;
            gap: 1rem;
        }
        
        .btn-group {
            flex-direction: column;
        }
        
        .btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .main-card {
            padding: 1.5rem;
        }
        
        .page-title {
            font-size: 1.75rem;
        }
        
        .card-title {
            font-size: 1.5rem;
        }
    }
</style>

<div class="container mx-auto px-4 py-8">
    <!-- Header -->
    <div class="page-header">
        <h1 class="page-title">Edit NUA URL</h1>
        <p class="page-subtitle">Update the NUA website URL for your application</p>
    </div>

    @if(session('success'))
        <div class="alert-success">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
            </svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Main Form -->
    <div class="main-card">
        <div class="card-header">
            <div class="card-icon">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                </svg>
            </div>
            <div>
                <h2 class="card-title">NUA Website URL</h2>
                <p class="card-subtitle">Update the URL that will be used throughout the application</p>
            </div>
        </div>

        <form action="{{ route('admin.nua.update') }}" method="POST" id="nua-form">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1" />
                    </svg>
                    NUA Website URL
                </label>
                <input type="url" 
                       name="nua_url" 
                       value="{{ old('nua_url', $nua->nua_url) }}"
                       class="form-control" 
                       placeholder="https://nu-advisory.com"
                       required>
                <div class="help-text">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Enter the full URL including https://
                </div>
            </div>

            <!-- URL Preview -->
            <div class="url-preview">
                <div class="url-preview-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    URL Preview
                </div>
                <a href="{{ $nua->nua_url }}" 
                   target="_blank" 
                   class="preview-link"
                   id="preview-link">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                    </svg>
                    {{ $nua->nua_url }}
                </a>
            </div>

            <!-- Action Buttons -->
            <div class="btn-group">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn btn-submit" id="submit-btn">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update URL
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    // Update preview link in real-time
    document.querySelector('input[name="nua_url"]').addEventListener('input', function(e) {
        const previewLink = document.getElementById('preview-link');
        const url = e.target.value.trim();
        
        if (url) {
            previewLink.href = url;
            previewLink.textContent = url;
            previewLink.style.display = 'inline-flex';
        } else {
            previewLink.style.display = 'none';
        }
    });

    // Form submission handling
    document.getElementById('nua-form').addEventListener('submit', function(e) {
        const submitBtn = document.getElementById('submit-btn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = `
            <svg class="animate-spin h-5 w-5 mr-2" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
            </svg>
            Updating...
        `;
    });

    // Auto-fix URL if missing protocol
    document.querySelector('input[name="nua_url"]').addEventListener('blur', function(e) {
        let url = e.target.value.trim();
        
        if (url && !url.startsWith('http://') && !url.startsWith('https://')) {
            e.target.value = 'https://' + url;
            
            // Update preview
            const previewLink = document.getElementById('preview-link');
            previewLink.href = e.target.value;
            previewLink.textContent = e.target.value;
        }
    });
</script>
@endsection