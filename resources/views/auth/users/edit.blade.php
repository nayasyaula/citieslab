@extends('auth.layouts.app')

@section('title', 'Edit User')

@section('content')
<style>
    :root {
        --color-primary: #1D546C;
        --color-secondary: #1A3D64;
        --color-accent: #2A9D8F;
        --color-success: #38a169;
        --color-danger: #e53e3e;
        --color-warning: #d69e2e;
        --color-dark: #2d3748;
        --color-medium: #4a5568;
        --color-light: #f7fafc;
        --color-border: #e2e8f0;
    }

    .container {
        max-width: 1200px;
        margin: 2rem auto;
        padding: 0 1rem;
    }

    /* Section Card */
    .section-card {
        background: white;
        border-radius: 16px;
        padding: 2.5rem;
        margin-bottom: 2rem;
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

    /* User Profile Header */
    .profile-header {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        border: 1px solid var(--color-border);
        display: flex;
        align-items: center;
        gap: 2rem;
        position: relative;
        overflow: hidden;
    }

    .profile-header::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 5px;
        height: 100%;
        background: linear-gradient(135deg, var(--color-secondary) 100%);
        border-radius: 5px 0 0 5px;
    }

    .avatar-container {
        position: relative;
    }

    .user-avatar {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--color-secondary) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        font-weight: 700;
        color: white;
        box-shadow: 0 8px 25px rgba(29, 84, 108, 0.3);
    }

    .user-info h2 {
        font-size: 1.75rem;
        font-weight: 700;
        color: var(--color-dark);
        margin-bottom: 0.5rem;
    }

    .user-meta {
        display: flex;
        gap: 1.5rem;
        flex-wrap: wrap;
        margin-top: 0.75rem;
    }

    .meta-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: var(--color-medium);
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
        background: var(--color-light);
        border-radius: 20px;
        border: 1px solid var(--color-border);
    }

    .meta-item svg {
        width: 16px;
        height: 16px;
        color: var(--color-primary);
    }

    /* Form Styles */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
        gap: 2rem;
        margin-bottom: 1rem;
    }

    .form-section {
        background: var(--color-light);
        border-radius: 12px;
        padding: 1.75rem;
        border: 1px solid var(--color-border);
    }

    .form-section-title {
        font-size: 1.25rem;
        font-weight: 600;
        color: var(--color-dark);
        margin: 0 0 1.5rem 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .form-section-title svg {
        width: 20px;
        height: 20px;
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
    }

    .form-control.error {
        border-color: var(--color-danger);
    }

    .error-message {
        color: var(--color-danger);
        font-size: 0.875rem;
        margin-top: 0.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 0.75rem;
        background: rgba(229, 62, 62, 0.1);
        border-radius: 6px;
        border-left: 3px solid var(--color-danger);
    }

    .form-hint {
        font-size: 0.875rem;
        color: var(--color-medium);
        margin-top: 0.5rem;
        line-height: 1.5;
    }

    /* Select Wrapper */
    .select-wrapper {
        position: relative;
    }

    .select-wrapper::after {
        content: '⌄';
        position: absolute;
        right: 1.25rem;
        top: 50%;
        transform: translateY(-50%);
        color: var(--color-medium);
        pointer-events: none;
        font-size: 1.25rem;
    }

    select.form-control {
        appearance: none;
        cursor: pointer;
        padding-right: 2.5rem;
    }

    /* Password Input */
    .password-input {
        position: relative;
    }

    .password-toggle {
        position: absolute;
        right: 1rem;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        color: var(--color-medium);
        cursor: pointer;
        padding: 0.5rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.3s ease;
    }

    .password-toggle:hover {
        background: rgba(29, 84, 108, 0.1);
        color: var(--color-primary);
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
    }

    /* Toggle Switch */
    .toggle-switch {
        display: inline-flex;
        align-items: center;
        gap: 1rem;
    }

    .toggle-input {
        display: none;
    }

    .toggle-label {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        cursor: pointer;
        user-select: none;
    }

    .toggle-handle {
        position: relative;
        width: 52px;
        height: 26px;
        background: #cbd5e1;
        border-radius: 13px;
        transition: all 0.3s ease;
    }

    .toggle-handle::after {
        content: '';
        position: absolute;
        top: 3px;
        left: 3px;
        width: 20px;
        height: 20px;
        background: white;
        border-radius: 50%;
        transition: all 0.3s ease;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .toggle-input:checked + .toggle-label .toggle-handle {
        background: var(--color-success);
    }

    .toggle-input:checked + .toggle-label .toggle-handle::after {
        transform: translateX(26px);
    }

    .toggle-text {
        font-size: 0.9375rem;
        font-weight: 500;
        color: var(--color-dark);
        display: flex;
        flex-direction: column;
    }

    .toggle-on,
    .toggle-off {
        transition: all 0.3s ease;
    }

    .toggle-off {
        opacity: 0.6;
    }

    .toggle-input:checked + .toggle-label .toggle-on {
        opacity: 1;
    }

    .toggle-input:checked + .toggle-label .toggle-off {
        opacity: 0.6;
    }

    /* Alert Messages */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
        border: 1px solid transparent;
    }

    .alert-success {
        background: rgba(56, 161, 105, 0.1);
        border-color: rgba(56, 161, 105, 0.2);
        border-left: 4px solid var(--color-success);
        color: var(--color-success);
    }

    .alert-error {
        background: rgba(229, 62, 62, 0.1);
        border-color: rgba(229, 62, 62, 0.2);
        border-left: 4px solid var(--color-danger);
        color: var(--color-danger);
    }

    .alert-icon {
        width: 24px;
        height: 24px;
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-weight: 600;
        margin-bottom: 0.25rem;
    }

    .alert-message ul {
        margin: 0;
        padding-left: 1.25rem;
    }

    .alert-message li {
        font-size: 0.9375rem;
        line-height: 1.5;
        margin-bottom: 0.25rem;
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
        min-width: 140px;
        text-decoration: none;
    }

    .btn-submit {
        background: linear-gradient(135deg, var(--color-secondary) 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(29, 84, 108, 0.3);
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(29, 84, 108, 0.4);
    }

    .btn-submit:active {
        transform: translateY(0);
    }

    .btn-cancel {
        background: white;
        color: var(--color-medium);
        border: 2px solid var(--color-border);
    }

    .btn-cancel:hover {
        background: var(--color-light);
        color: var(--color-dark);
        border-color: var(--color-medium);
    }

    .btn svg {
        width: 20px;
        height: 20px;
    }

    /* Loading State */
    .btn.loading {
        position: relative;
        color: transparent;
    }

    .btn.loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        border: 2px solid rgba(255, 255, 255, 0.3);
        border-radius: 50%;
        border-top-color: white;
        animation: spin 0.8s linear infinite;
    }

    .btn-cancel.loading::after {
        border: 2px solid rgba(113, 128, 150, 0.3);
        border-top-color: var(--color-medium);
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    /* Responsive */
    @media (max-width: 768px) {
        .container {
            padding: 0 0.75rem;
        }

        .section-card {
            padding: 1.5rem;
        }

        .profile-header {
            flex-direction: column;
            text-align: center;
            gap: 1.5rem;
            padding: 1.5rem;
        }

        .user-meta {
            justify-content: center;
        }

        .form-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        .form-section {
            padding: 1.5rem;
        }

        .section-title {
            font-size: 1.5rem;
        }

        .btn-group {
            flex-direction: column-reverse;
        }

        .btn {
            width: 100%;
        }
    }

    @media (max-width: 480px) {
        .section-card {
            padding: 1.25rem;
        }

        .profile-header {
            padding: 1.25rem;
        }

        .user-avatar {
            width: 80px;
            height: 80px;
            font-size: 2rem;
        }

        .user-info h2 {
            font-size: 1.5rem;
        }

        .form-section {
            padding: 1.25rem;
        }

        .form-section-title {
            font-size: 1.125rem;
        }

        .meta-item {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }
    }
</style>

<div class="container">
    <!-- Profile Header -->
    <div class="profile-header">
        <div class="avatar-container">
            <div class="user-avatar">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
        </div>
        <div class="user-info">
            <h2>{{ $user->name }}</h2>
            <div class="user-meta">
                <div class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    {{ $user->email }}
                </div>
                <div class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                    </svg>
                    {{ $user->formatted_role }}
                </div>
                <div class="meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    Joined {{ $user->created_at->format('M d, Y') }}
                </div>
            </div>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="alert-content">
                <div class="alert-title">Success!</div>
                <div class="alert-message">{{ session('success') }}</div>
            </div>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-error">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.998-.833-2.732 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z" />
            </svg>
            <div class="alert-content">
                <div class="alert-title">Please fix the following errors:</div>
                <div class="alert-message">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    @endif

    <!-- Form Card -->
    <div class="section-card">
        <div class="section-header">
            <h1 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit User
            </h1>
            <p class="section-subtitle">Update user information below</p>
        </div>

        <form action="{{ route('users.update', $user) }}" method="POST" id="userForm">
            @csrf
            @method('PUT')

            <div class="form-grid">
                <!-- Personal Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Personal Information
                    </h3>
                    
                    <div class="form-group">
                        <label for="name" class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            Full Name
                        </label>
                        <input type="text" id="name" name="name" 
                               class="form-control @error('name') error @enderror" 
                               value="{{ old('name', $user->name) }}" 
                               placeholder="Enter user's full name" 
                               required>
                        @error('name')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" 
                               class="form-control @error('email') error @enderror" 
                               value="{{ old('email', $user->email) }}" 
                               placeholder="Enter user's email address" 
                               required>
                        @error('email')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Account Settings Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Account Settings
                    </h3>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            New Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" 
                                   class="form-control @error('password') error @enderror" 
                                   placeholder="Leave blank to keep current password">
                            <button type="button" class="password-toggle" data-target="password">
                                <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="eye-slash-icon" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                        <div class="form-hint">Minimum 8 characters. Leave empty to keep current password</div>
                        @error('password')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M5 13l4 4L19 7" />
                            </svg>
                            Confirm Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Confirm new password">
                            <button type="button" class="password-toggle" data-target="password_confirmation">
                                <svg class="eye-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <svg class="eye-slash-icon" style="display: none;" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="role" class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                            </svg>
                            User Role
                        </label>
                        <div class="select-wrapper">
                            <select id="role" name="role" 
                                    class="form-control @error('role') error @enderror" 
                                    required>
                                <option value="">Select a role</option>
                                @foreach(App\Models\User::getRoles() as $key => $label)
                                    <option value="{{ $key }}" {{ old('role', $user->role) == $key ? 'selected' : '' }}>
                                        {{ $label }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('role')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            Account Status
                        </label>
                        <div class="toggle-switch">
                            <input type="checkbox" id="is_active" name="is_active" 
                                   class="toggle-input" 
                                   value="1" 
                                   {{ old('is_active', $user->is_active) ? 'checked' : '' }}>
                            <label for="is_active" class="toggle-label">
                                <span class="toggle-handle"></span>
                                <span class="toggle-text">
                                    <span class="toggle-on">Active</span>
                                    <span class="toggle-off">Inactive</span>
                                </span>
                            </label>
                        </div>
                        <div class="form-hint">Inactive users cannot log in to the system</div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="btn-group">
                <a href="{{ route('users.index') }}" class="btn btn-cancel">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </a>
                <button type="submit" class="btn btn-submit" id="submitBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- JavaScript -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Password toggle functionality
    document.querySelectorAll('.password-toggle').forEach(button => {
        button.addEventListener('click', function() {
            const targetId = this.dataset.target;
            const input = document.getElementById(targetId);
            const eyeIcon = this.querySelector('.eye-icon');
            const eyeSlashIcon = this.querySelector('.eye-slash-icon');
            
            if (input.type === 'password') {
                input.type = 'text';
                eyeIcon.style.display = 'none';
                eyeSlashIcon.style.display = 'block';
            } else {
                input.type = 'password';
                eyeIcon.style.display = 'block';
                eyeSlashIcon.style.display = 'none';
            }
        });
    });

    // Form validation
    const form = document.getElementById('userForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            // Validate required fields
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;
            
            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.classList.add('error');
                    isValid = false;
                } else {
                    field.classList.remove('error');
                }
            });
            
            // Password confirmation check
            const password = document.getElementById('password');
            const confirmPassword = document.getElementById('password_confirmation');
            
            if (password && confirmPassword && password.value) {
                if (password.value !== confirmPassword.value) {
                    e.preventDefault();
                    alert('Password and confirmation do not match!');
                    password.classList.add('error');
                    confirmPassword.classList.add('error');
                    password.focus();
                    return;
                }
                
                // Password strength check (optional)
                if (password.value.length < 8) {
                    e.preventDefault();
                    alert('Password must be at least 8 characters long.');
                    password.classList.add('error');
                    password.focus();
                    return;
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                alert('Please fill in all required fields correctly.');
            } else {
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = 'Updating...';
            }
        });
    }

    // Password strength indicator
    const passwordInput = document.getElementById('password');
    if (passwordInput) {
        passwordInput.addEventListener('input', function(e) {
            const password = e.target.value;
            if (!password) return;
            
            let strengthText = document.getElementById('password-strength');
            
            if (!strengthText) {
                const div = document.createElement('div');
                div.id = 'password-strength';
                div.className = 'form-hint';
                div.style.marginTop = '0.5rem';
                this.parentNode.parentNode.appendChild(div);
            }
            
            const strength = calculatePasswordStrength(password);
            const text = getStrengthText(strength);
            const color = getStrengthColor(strength);
            
            document.getElementById('password-strength').innerHTML = text;
            document.getElementById('password-strength').style.color = color;
        });
    }

    function calculatePasswordStrength(password) {
        let strength = 0;
        
        if (password.length >= 8) strength++;
        if (/[A-Z]/.test(password)) strength++;
        if (/[a-z]/.test(password)) strength++;
        if (/[0-9]/.test(password)) strength++;
        if (/[^A-Za-z0-9]/.test(password)) strength++;
        
        return strength;
    }

    function getStrengthText(strength) {
        const texts = [
            'Very Weak',
            'Weak',
            'Fair',
            'Good',
            'Strong',
            'Very Strong'
        ];
        return `Password strength: ${texts[strength] || ''}`;
    }

    function getStrengthColor(strength) {
        const colors = [
            '#dc2626',
            '#ef4444',
            '#f59e0b',
            '#10b981',
            '#059669',
            '#047857'
        ];
        return colors[strength] || '#6b7280';
    }

    // Role change confirmation for certain roles
    const roleSelect = document.getElementById('role');
    if (roleSelect) {
        const originalRole = '{{ $user->role }}';
        
        roleSelect.addEventListener('change', function() {
            if (this.value === 'super_admin' && originalRole !== 'super_admin') {
                if (!confirm('Are you sure you want to assign Super Admin role? This gives full system access.')) {
                    this.value = originalRole;
                }
            }
        });
    }
});
</script>
@endsection