@extends('auth.layouts.app')

@section('title', 'Create Category Item')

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
            background: linear-gradient(135deg, var(--color-secondary) 100%);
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

        .form-select:disabled {
            background-color: var(--color-light);
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* ===== PREVIEW CARD ===== */
        .preview-card {
            background: var(--color-light);
            border: 2px solid var(--color-border);
            border-radius: 12px;
            padding: 1.5rem;
            margin-top: 1rem;
            transition: all 0.3s ease;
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

        .btn-submit {
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
        }

        .btn-submit:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(29, 84, 108, 0.4);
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

        .alert-warning {
            background: rgba(245, 158, 11, 0.15);
            border: 2px solid #F59E0B;
            color: var(--color-warning);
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

        /* ===== LOADING STATES ===== */
        .loading-spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        .loading-placeholder {
            display: inline-block;
            width: 100%;
            height: 20px;
            background: linear-gradient(90deg,
                    var(--color-light) 25%,
                    var(--color-border) 50%,
                    var(--color-light) 75%);
            background-size: 200% 100%;
            animation: loading 1.5s infinite;
            border-radius: 4px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes loading {
            0% {
                background-position: 200% 0;
            }

            100% {
                background-position: -200% 0;
            }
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
    </style>

    <div class="container">

        <!-- Form Section -->
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                    New Category
                </h2>
                <p class="section-subtitle">Create a new category item below</p>

            </div>

            <form action="{{ route('categories.store') }}" method="POST" id="category-form">
                @csrf

                <!-- Category Name -->
                <div class="form-group">
                    <label for="name" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z" />
                        </svg>
                        Category Name
                    </label>
                    <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                        name="name" value="{{ old('name') }}"
                        placeholder="Enter category name (e.g., Technology, Sports, News)" required>
                    @error('name')
                        <div class="invalid-feedback">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Category Type -->
                <div class="form-group">
                    <label for="type" class="form-label required">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                        </svg>
                        Content Type
                    </label>
                    <select class="form-select @error('type') is-invalid @enderror" id="type" name="type" required>
                        <option value="">Select Content Type</option>
                        <option value="news" {{ old('type') == 'news' ? 'selected' : '' }}>News</option>
                        <option value="publication" {{ old('type') == 'publication' ? 'selected' : '' }}>Publication
                        </option>
                        <option value="event" {{ old('type') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="video" {{ old('type') == 'video' ? 'selected' : '' }}>Video</option>
                        <option value="gallery" {{ old('type') == 'gallery' ? 'selected' : '' }}>Gallery</option>
                    </select>
                    @error('type')
                        <div class="invalid-feedback">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <!-- Parent Category -->
                <div class="form-group">
                    <label for="parent_id" class="form-label">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Parent Category
                    </label>
                    <select class="form-select @error('parent_id') is-invalid @enderror" id="parent_id" name="parent_id"
                        disabled>
                        <option value="">Select Parent Category (Optional)</option>
                        @if (old('type'))
                            @php
                                $selectedType = old('type');
                                $filteredParents = $parentCategories->where('type', $selectedType);
                            @endphp
                            @foreach ($filteredParents as $parent)
                                <option value="{{ $parent->id }}"
                                    {{ old('parent_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }} ({{ $parent->type }})
                                </option>
                            @endforeach
                        @endif
                    </select>
                    <div id="parentLoading" class="d-none">
                        <div class="loading-placeholder mt-2"></div>
                    </div>
                    @error('parent_id')
                        <div class="invalid-feedback">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                    <div class="form-text">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span id="parentHelpText">Please select a content type first to see available parent
                            categories</span>
                    </div>
                </div>

                <input type="hidden" id="order" name="order" value="{{ old('order', $defaultOrder) }}">

                <!-- Preview Section -->
                <div id="previewSection" class="preview-card" style="display: none;">
                    <div class="preview-title">Preview</div>
                    <div class="preview-content">
                        <div class="preview-name" id="previewName">Category Name</div>
                        <div class="preview-type">
                            <span>Type:</span>
                            <span class="type-badge" id="previewType">news</span>
                            <span id="previewParent" style="margin-left: auto; font-size: 0.75rem;"></span>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="btn-group">
                    <a href="{{ route('categories.index') }}" class="btn btn-back">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-submit" id="submitBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Create Category
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        // Data parent categories yang sudah difilter berdasarkan type
        const parentCategoriesByType = @json($parentCategoriesByType);

        // Fungsi untuk update parent select berdasarkan type yang dipilih
        function updateParentCategories() {
            const typeSelect = document.getElementById('type');
            const parentSelect = document.getElementById('parent_id');
            const parentHelpText = document.getElementById('parentHelpText');
            const parentLoading = document.getElementById('parentLoading');

            const selectedType = typeSelect.value;

            // Reset dan disable parent select
            parentSelect.innerHTML = '<option value="">Select Parent Category (Optional)</option>';
            parentSelect.disabled = true;

            // Show loading
            parentLoading.classList.remove('d-none');
            parentLoading.classList.add('d-block');

            // Simulate loading delay for better UX
            setTimeout(() => {
                if (selectedType && parentCategoriesByType[selectedType]) {
                    const categories = parentCategoriesByType[selectedType];

                    if (categories.length > 0) {
                        categories.forEach(category => {
                            const option = document.createElement('option');
                            option.value = category.id;
                            option.textContent = `${category.name}`;
                            // Check if this option was previously selected
                            if ("{{ old('parent_id') }}" == category.id) {
                                option.selected = true;
                            }
                            parentSelect.appendChild(option);
                        });

                        parentSelect.disabled = false;
                        parentHelpText.textContent =
                            `Showing ${categories.length} parent categories for ${selectedType}`;
                    } else {
                        parentHelpText.textContent = `No parent categories available for ${selectedType}`;
                    }
                } else {
                    parentHelpText.textContent =
                        'Please select a content type first to see available parent categories';
                }

                // Hide loading
                parentLoading.classList.remove('d-block');
                parentLoading.classList.add('d-none');

                // Update order and preview
                updateOrder();
                updatePreview();
            }, 300);
        }

        // Fungsi untuk update order secara otomatis
        function updateOrder() {
            const typeSelect = document.getElementById('type');
            const parentSelect = document.getElementById('parent_id');
            const orderInput = document.getElementById('order');
            const selectedType = typeSelect.value;
            const parentId = parentSelect.value;

            if (!selectedType) {
                return;
            }

            let calculatedOrder = {{ $defaultOrder }};

            if (parentId) {
                // Untuk sub-category, cari order terakhir untuk parent ini
                if (parentCategoriesByType[selectedType]) {
                    const parentCategory = parentCategoriesByType[selectedType].find(cat => cat.id == parentId);
                    if (parentCategory && parentCategory.children_count > 0) {
                        calculatedOrder = parentCategory.children_count + 1;
                    } else {
                        calculatedOrder = 1;
                    }
                }
            } else {
                // Untuk main category, cari order terakhir untuk type ini
                calculatedOrder = {{ $defaultOrder }};
            }

            orderInput.value = calculatedOrder;
        }

        // Fungsi untuk update preview
        function updatePreview() {
            const nameInput = document.getElementById('name');
            const typeSelect = document.getElementById('type');
            const parentSelect = document.getElementById('parent_id');
            const previewSection = document.getElementById('previewSection');
            const previewName = document.getElementById('previewName');
            const previewType = document.getElementById('previewType');
            const previewParent = document.getElementById('previewParent');

            if (typeSelect.value) {
                previewSection.style.display = 'block';

                if (nameInput.value) {
                    previewName.textContent = nameInput.value;
                }

                if (typeSelect.value) {
                    previewType.textContent = typeSelect.value;
                }

                if (parentSelect.value && parentSelect.options[parentSelect.selectedIndex]) {
                    previewParent.innerHTML =
                        `Parent: <strong>${parentSelect.options[parentSelect.selectedIndex].text}</strong>`;
                } else {
                    previewParent.innerHTML = '';
                }
            } else {
                previewSection.style.display = 'none';
            }
        }

        // Event listeners
        document.addEventListener('DOMContentLoaded', function() {
            const typeSelect = document.getElementById('type');
            const nameInput = document.getElementById('name');
            const parentSelect = document.getElementById('parent_id');
            const form = document.getElementById('category-form');
            const submitBtn = document.getElementById('submitBtn');

            // Jika sudah ada type yang dipilih (misal dari error validation), update parent
            if (typeSelect.value) {
                updateParentCategories();
                updatePreview();
            }

            // Auto-focus on name input
            nameInput.focus();

            // Event listener untuk type change
            typeSelect.addEventListener('change', function() {
                updateParentCategories();
                updatePreview();
            });

            // Event listener untuk name input
            nameInput.addEventListener('input', updatePreview);

            // Event listener untuk parent select change
            parentSelect.addEventListener('change', function() {
                updateOrder();
                updatePreview();
            });

            // Form submission handling
            form.addEventListener('submit', function(e) {
                // Validasi sebelum submit
                const name = nameInput.value.trim();
                const type = typeSelect.value;

                if (!name || !type) {
                    e.preventDefault();
                    alert('Please fill in all required fields.');
                    return false;
                }

                // Show loading state
                const originalText = submitBtn.innerHTML;
                submitBtn.innerHTML = '<span class="loading-spinner"></span> Creating...';
                submitBtn.disabled = true;

                // Reset button after 5 seconds (fallback)
                setTimeout(() => {
                    submitBtn.innerHTML = originalText;
                    submitBtn.disabled = false;
                }, 5000);

                return true;
            });

            // Handle page unload warning
            let formChanged = false;
            const originalValues = {
                name: nameInput.value,
                type: typeSelect.value,
                parent_id: parentSelect.value
            };

            form.addEventListener('change', function() {
                formChanged = true;
            });

            form.addEventListener('input', function() {
                formChanged = true;
            });

            window.addEventListener('beforeunload', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                    return 'You have unsaved changes. Are you sure you want to leave?';
                }
            });

            // Reset formChanged saat form di-submit
            form.addEventListener('submit', function() {
                formChanged = false;
            });
        });
    </script>
@endsection
