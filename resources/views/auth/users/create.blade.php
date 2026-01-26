@extends('auth.layouts.app')

@section('title', 'Create New User')

@section('content')
<div class="container">
    <!-- Form Card -->
    <div class="section-card">
        <div class="section-header">
            <h1 class="section-title">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                          d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                </svg>
                Create New User
            </h1>
            <p class="section-subtitle">Fill in the user details below</p>
        </div>

        <!-- Alert Messages -->
        @if($errors->any())
        <div class="alert alert-error" style="margin-bottom: 2rem;">
            <svg class="alert-icon" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z" />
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

        <form action="{{ route('users.store') }}" method="POST" id="userForm">
            @csrf
            
            <div class="form-grid">
                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                        </svg>
                        Basic Information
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
                               value="{{ old('name') }}" 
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
                                      d="M3 8l7.89 4.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Email Address
                        </label>
                        <input type="email" id="email" name="email" 
                               class="form-control @error('email') error @enderror" 
                               value="{{ old('email') }}" 
                               placeholder="Enter user's email address" 
                               required>
                        @error('email')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Security Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        Security
                    </h3>
                    
                    <div class="form-group">
                        <label for="password" class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                            </svg>
                            Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="password" name="password" 
                                   class="form-control @error('password') error @enderror" 
                                   placeholder="Enter password" 
                                   required>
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
                        <div class="form-hint">Minimum 8 characters with letters and numbers</div>
                        @error('password')
                        <div class="error-message">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation" class="form-label required">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                      d="M5 13l4 4L19 7" />
                            </svg>
                            Confirm Password
                        </label>
                        <div class="password-input">
                            <input type="password" id="password_confirmation" name="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Confirm password" 
                                   required>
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
                </div>

                <!-- Role and Status Section -->
                <div class="form-section">
                    <h3 class="form-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" 
                                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Role & Status
                    </h3>
                    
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
                                @foreach($roles as $key => $label)
                                <option value="{{ $key }}" {{ old('role') == $key ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="role-hint">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z" />
                            </svg>
                            <span>Select appropriate role based on user responsibilities</span>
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
                        <div class="status-toggle">
                            <div class="toggle-switch">
                                <input type="checkbox" id="is_active" name="is_active" 
                                       class="toggle-input" 
                                       value="1" 
                                       {{ old('is_active', true) ? 'checked' : '' }}>
                                <label for="is_active" class="toggle-label">
                                    <span class="toggle-handle"></span>
                                    <span class="toggle-text">
                                        <span class="toggle-on">Active</span>
                                        <span class="toggle-off">Inactive</span>
                                    </span>
                                </label>
                            </div>
                        </div>
                        <div class="form-hint">Inactive users cannot log in to the system</div>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="btn-group">
                <button type="button" class="btn btn-cancel"
                        onclick="window.location.href='{{ route('users.index') }}'">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Cancel
                </button>
                <button type="submit" class="btn btn-submit" id="submitBtn">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                    Create User
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Additional CSS -->
<style>
    /* Reuse styles from event form */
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

    /* Role Hint */
    .role-hint {
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        margin-top: 0.75rem;
        padding: 0.75rem 1rem;
        background: rgba(29, 84, 108, 0.05);
        border-radius: 8px;
        border-left: 3px solid var(--color-primary);
    }

    .role-hint svg {
        width: 18px;
        height: 18px;
        color: var(--color-primary);
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .role-hint span {
        font-size: 0.875rem;
        color: var(--color-medium);
        line-height: 1.5;
    }

    /* Toggle Switch */
    .status-toggle {
        margin-top: 0.5rem;
    }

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

    /* Alert */
    .alert {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 1.5rem;
        border-radius: 12px;
        margin-bottom: 1.5rem;
    }

    .alert-error {
        background: rgba(229, 62, 62, 0.1);
        border: 1px solid rgba(229, 62, 62, 0.2);
        border-left: 4px solid var(--color-danger);
    }

    .alert-icon {
        width: 24px;
        height: 24px;
        color: var(--color-danger);
        flex-shrink: 0;
        margin-top: 0.125rem;
    }

    .alert-content {
        flex: 1;
    }

    .alert-title {
        font-weight: 600;
        color: var(--color-dark);
        margin-bottom: 0.25rem;
    }

    .alert-message ul {
        margin: 0;
        padding-left: 1.25rem;
    }

    .alert-message li {
        color: var(--color-medium);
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

        .form-section {
            padding: 1.25rem;
        }

        .form-section-title {
            font-size: 1.125rem;
        }
    }
</style>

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
            
            if (password && confirmPassword) {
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
                submitBtn.innerHTML = 'Creating User...';
            }
        });
    }

    // Role-specific hints
    const roleSelect = document.getElementById('role');
    const roleHints = {
        'super_admin': 'Full system access, can manage all users and settings',
        'admin': 'Can manage content and moderate users',
        'editor': 'Can create, edit, and publish content',
        'author': 'Can create and edit own content',
        'subscriber': 'Read-only access to content'
    };
    
    if (roleSelect) {
        roleSelect.addEventListener('change', function() {
            const hint = roleHints[this.value];
            const hintElement = document.querySelector('.role-hint span');
            if (hint && hintElement) {
                hintElement.textContent = hint;
            }
        });
    }
});
</script>
@endsection