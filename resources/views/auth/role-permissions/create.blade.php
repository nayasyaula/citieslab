@extends('auth.layouts.app')

@section('title', 'Create Role - CITIESLAB')

@section('content')
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
            --color-danger: #E53E3E;
            --color-success: #38A169;
            --color-warning: #D69E2E;
            --color-light: #F7FAFC;
            --color-dark: #2D3748;
            --color-border: #E2E8F0;
        }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .section-card {
            background: white;
            border-radius: 16px;
            padding: 2.5rem;
            margin-bottom: 2rem;
            box-shadow: 0 6px 25px rgba(0, 0, 0, 0.08);
            border: 1px solid var(--color-border);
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

        .form-group {
            margin-bottom: 1.75rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.75rem;
            font-weight: 600;
            color: var(--color-dark);
            font-size: 1rem;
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
        }

        .form-control:focus {
            outline: none;
            border-color: var(--color-primary);
            box-shadow: 0 0 0 4px rgba(29, 84, 108, 0.1);
        }

        .form-text {
            font-size: 0.875rem;
            color: #718096;
            margin-top: 0.5rem;
        }

        .textarea {
            min-height: 100px;
            resize: vertical;
        }

        .error-message {
            color: var(--color-danger);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .permissions-section {
            background: var(--color-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .permission-group {
            margin-bottom: 2rem;
        }

        .permission-group:last-child {
            margin-bottom: 0;
        }

        .permission-group-title {
            font-size: 1.125rem;
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--color-border);
        }

        .permissions-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 1rem;
        }

        .permission-item {
            background: white;
            border: 2px solid var(--color-border);
            border-radius: 10px;
            padding: 1rem;
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .permission-item:hover {
            border-color: var(--color-primary);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .permission-item.selected {
            border-color: var(--color-primary);
            background: rgba(29, 84, 108, 0.05);
        }

        .permission-checkbox {
            display: none;
        }

        .permission-content {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
        }

        .permission-check {
            width: 20px;
            height: 20px;
            border: 2px solid var(--color-border);
            border-radius: 6px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
            margin-top: 0.125rem;
        }

        .permission-item.selected .permission-check {
            background: var(--color-primary);
            border-color: var(--color-primary);
        }

        .permission-item.selected .permission-check svg {
            color: white;
        }

        .permission-info {
            flex: 1;
        }

        .permission-name {
            font-weight: 600;
            color: var(--color-dark);
            margin-bottom: 0.25rem;
        }

        .permission-description {
            font-size: 0.875rem;
            color: #718096;
            line-height: 1.5;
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

        @media (max-width: 768px) {
            .container {
                padding: 0 1rem;
                margin: 1rem auto;
            }

            .section-card {
                padding: 1.5rem;
            }

            .section-title {
                font-size: 1.5rem;
            }

            .permissions-grid {
                grid-template-columns: 1fr;
            }

            .btn-group {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                min-width: auto;
            }
        }
    </style>

    <div class="container">
        <div class="section-card">
            <div class="section-header">
                <h2 class="section-title">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                    Create New Role
                </h2>
            </div>

            <form action="{{ route('admin.roles.store') }}" method="POST" id="createRoleForm">
                @csrf

                <!-- Role Information -->
                <div class="form-group">
                    <label class="form-label required" for="name">Role Name</label>
                    <input type="text" class="form-control" id="name" name="name" 
                           value="{{ old('name') }}" 
                           placeholder="e.g., content_manager" 
                           required>
                    <p class="form-text">Lowercase letters and underscores only. Example: content_manager, site_admin</p>
                    @error('name')
                        <div class="error-message">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.5 16.5c-.77.833.192 2.5 1.732 2.5z" />
                            </svg>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label required" for="display_name">Display Name</label>
                    <input type="text" class="form-control" id="display_name" name="display_name" 
                           value="{{ old('display_name') }}" 
                           placeholder="e.g., Content Manager" 
                           required>
                    <p class="form-text">Human-readable name for the role</p>
                    @error('display_name')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="description">Description</label>
                    <textarea class="form-control textarea" id="description" name="description" 
                              placeholder="Describe the purpose of this role...">{{ old('description') }}</textarea>
                    @error('description')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Permissions Section -->
                <div class="permissions-section">
                    <h3 class="permission-group-title">Assign Permissions</h3>
                    <p class="form-text mb-4">Select the permissions you want to assign to this role.</p>

                    @php
                        $permissionGroups = [
                            'users' => 'User Management',
                            'roles' => 'Role Management',
                            'publications' => 'Publication Management',
                            'news' => 'News Management',
                            'events' => 'Event Management',
                            'videos' => 'Video Management',
                            'gallery' => 'Gallery Management',
                            'categories' => 'Category Management',
                            'heroes' => 'Hero Section Management',
                            'settings' => 'System Settings',
                            'dashboard' => 'Dashboard Access',
                        ];
                    @endphp

                    @foreach($permissionGroups as $group => $groupName)
                        <div class="permission-group">
                            <h4 class="text-lg font-semibold mb-3 text-gray-800">{{ $groupName }}</h4>
                            <div class="permissions-grid">
                                @php
                                    $groupPermissions = $permissions->where('group', $group);
                                @endphp
                                
                                @if($groupPermissions->count() > 0)
                                    @foreach($groupPermissions as $permission)
                                        <label class="permission-item {{ in_array($permission->id, old('permissions', [])) ? 'selected' : '' }}">
                                            <input type="checkbox" 
                                                   class="permission-checkbox" 
                                                   name="permissions[]" 
                                                   value="{{ $permission->id }}"
                                                   {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                                            <div class="permission-content">
                                                <div class="permission-check">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                                    </svg>
                                                </div>
                                                <div class="permission-info">
                                                    <div class="permission-name">{{ $permission->display_name }}</div>
                                                    <div class="permission-description">{{ $permission->description ?? 'No description provided' }}</div>
                                                    <div class="text-xs text-gray-500 mt-1">{{ $permission->name }}</div>
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                @else
                                    <div class="col-span-full text-gray-500 text-sm py-2">
                                        No permissions available for this group.
                                    </div>
                                @endif
                            </div>
                        </div>
                    @endforeach

                    @error('permissions')
                        <div class="error-message">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Action Buttons -->
                <div class="btn-group">
                    <a href="{{ route('admin.roles.index') }}" class="btn btn-cancel">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        Cancel
                    </a>
                    <button type="submit" class="btn btn-submit" id="submitBtn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Create Role
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Permission selection
            const permissionItems = document.querySelectorAll('.permission-item');
            permissionItems.forEach(item => {
                item.addEventListener('click', function(e) {
                    if (!e.target.classList.contains('permission-checkbox')) {
                        const checkbox = this.querySelector('.permission-checkbox');
                        checkbox.checked = !checkbox.checked;
                        this.classList.toggle('selected', checkbox.checked);
                    }
                });
            });

            // Select all permissions in a group
            window.selectAllPermissions = function(group) {
                const checkboxes = document.querySelectorAll(`[data-group="${group}"] .permission-checkbox`);
                checkboxes.forEach(checkbox => {
                    checkbox.checked = true;
                    checkbox.closest('.permission-item').classList.add('selected');
                });
            };

            // Deselect all permissions in a group
            window.deselectAllPermissions = function(group) {
                const checkboxes = document.querySelectorAll(`[data-group="${group}"] .permission-checkbox`);
                checkboxes.forEach(checkbox => {
                    checkbox.checked = false;
                    checkbox.closest('.permission-item').classList.remove('selected');
                });
            };

            // Form validation
            const form = document.getElementById('createRoleForm');
            const submitBtn = document.getElementById('submitBtn');

            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Show loading state
                    submitBtn.disabled = true;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin" width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Creating...
                    `;
                });
            }
        });

        // Add spinning animation style
        const style = document.createElement('style');
        style.textContent = `
            @keyframes spin {
                from { transform: rotate(0deg); }
                to { transform: rotate(360deg); }
            }
            .animate-spin {
                animation: spin 1s linear infinite;
            }
        `;
        document.head.appendChild(style);
    </script>
@endsection