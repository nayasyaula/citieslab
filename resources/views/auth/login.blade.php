<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - CITIESLAB Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --color-primary: #1D546C;
            --color-secondary: #1A3D64;
            --color-accent: #2A9D8F;
        }

        body {
            background: linear-gradient(135deg, #1D546C 0%, #1A3D64 50%, #2A9D8F 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            padding: 1rem;
            position: relative;
            overflow-x: hidden;
        }

        .bg-shape {
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            z-index: 0;
            animation: float 6s ease-in-out infinite;
        }

        .bg-shape:nth-child(1) {
            width: 300px;
            height: 300px;
            top: -150px;
            right: -100px;
            animation-delay: 0s;
        }

        .bg-shape:nth-child(2) {
            width: 200px;
            height: 200px;
            bottom: -100px;
            left: -50px;
            animation-delay: 2s;
        }

        .bg-shape:nth-child(3) {
            width: 150px;
            height: 150px;
            bottom: 20%;
            right: 10%;
            animation-delay: 4s;
        }

        .login-container {
            width: 100%;
            max-width: 460px;
            position: relative;
            z-index: 10;
        }

        .login-card {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            padding: 3rem;
            width: 100%;
            box-shadow: 
                0 25px 50px -12px rgba(0, 0, 0, 0.25),
                0 0 0 1px rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .login-card:hover {
            transform: translateY(-5px);
            box-shadow: 
                0 35px 60px -12px rgba(0, 0, 0, 0.35),
                0 0 0 1px rgba(255, 255, 255, 0.2);
        }

        .logo-container {
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2.5rem;
        }

        .logo-text {
            font-size: 2.2rem;
            font-weight: 800;
            letter-spacing: -0.5px;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #374151;
            font-size: 0.95rem;
        }

        .form-input-wrapper {
            position: relative;
        }

        .form-input-icon {
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: #9CA3AF;
            transition: color 0.3s ease;
            z-index: 1;
        }

        .form-input {
            width: 100%;
            padding: 0.875rem 1rem 0.875rem 3rem;
            border: 2px solid #E5E7EB;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #F9FAFB;
            color: #111827;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--color-primary);
            background: white;
            box-shadow: 0 0 0 3px rgba(29, 84, 108, 0.1);
            padding-left: 3.2rem;
        }

        .form-input:focus + .form-input-icon {
            color: var(--color-primary);
        }

        .form-input.error {
            border-color: #EF4444;
        }

        .password-toggle {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #9CA3AF;
            cursor: pointer;
            transition: color 0.3s ease;
        }

        .password-toggle:hover {
            color: var(--color-primary);
        }

        .error-message {
            color: #EF4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            animation: slideIn 0.3s ease;
        }

        .login-btn {
            width: 100%;
            padding: 1rem;
            background: linear-gradient(135deg, var(--color-primary) 0%, var(--color-secondary) 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin: 0.5rem 0 1.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            position: relative;
            overflow: hidden;
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(29, 84, 108, 0.3);
        }

        .login-btn:active {
            transform: translateY(0);
        }

        .alert {
            padding: 1rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            animation: slideIn 0.5s ease;
        }

        .alert-success {
            background: rgba(34, 197, 94, 0.1);
            border: 1px solid #22C55E;
            color: #166534;
        }

        .alert-error {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #EF4444;
            color: #991B1B;
        }

        .default-credentials {
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px dashed #D1D5DB;
            text-align: center;
            color: #6B7280;
        }

        .credentials-box {
            background: linear-gradient(135deg, rgba(29, 84, 108, 0.05) 0%, rgba(42, 157, 143, 0.05) 100%);
            border-radius: 10px;
            padding: 1rem;
            margin: 1rem 0;
            border: 1px solid rgba(29, 84, 108, 0.1);
            transition: transform 0.3s ease;
        }

        .credentials-box:hover {
            transform: translateY(-2px);
        }

        .credentials-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .credentials-row:last-child {
            margin-bottom: 0;
        }

        .credential-label {
            font-weight: 600;
            color: var(--color-primary);
        }

        .credential-value {
            font-family: monospace;
            background: rgba(0, 0, 0, 0.05);
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            color: #111827;
        }

        .note {
            font-style: italic;
            color: #EF4444;
            margin-top: 0.75rem;
            font-weight: 500;
        }

        /* Animations */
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

        @keyframes float {
            0%, 100% {
                transform: translateY(0) rotate(0deg);
            }
            50% {
                transform: translateY(-15px) rotate(1deg);
            }
        }

        /* Loading state */
        .btn-loading .btn-text {
            opacity: 0;
        }

        .btn-loading::after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .login-card {
                padding: 2.5rem;
            }
            
            .logo-text {
                font-size: 1.9rem;
            }
        }

        @media (max-width: 480px) {
            .login-card {
                padding: 2rem 1.5rem;
            }
            
            .logo-text {
                font-size: 1.7rem;
            }
            
            .credentials-row {
                flex-direction: column;
                gap: 0.25rem;
                align-items: center;
            }
            
            .form-input {
                padding: 0.75rem 1rem 0.75rem 2.8rem;
            }
            
            .form-input:focus {
                padding-left: 3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Animated background shapes -->
    <div class="bg-shape"></div>
    <div class="bg-shape"></div>
    <div class="bg-shape"></div>

    <div class="login-container">
        <div class="login-card">
            <div class="logo-container">
                <div class="logo-text">CITIESLAB Admin</div>
            </div>

            @if(session('success'))
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <div>
                        <p class="font-semibold">Success!</p>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <div>
                        <p class="font-semibold">Error!</p>
                        <p class="text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="email">Email Address</label>
                    <div class="form-input-wrapper">
                        <div class="form-input-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               value="{{ old('email') }}" 
                               class="form-input @error('email') error @enderror" 
                               placeholder="admin@citieslab.com"
                               required 
                               autofocus>
                    </div>
                    
                    @error('email')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label" for="password">Password</label>
                    <div class="form-input-wrapper">
                        <div class="form-input-icon">
                            <i class="fas fa-lock"></i>
                        </div>
                        <input type="password" 
                               id="password" 
                               name="password" 
                               class="form-input @error('password') error @enderror" 
                               placeholder="••••••••"
                               required>
                        <button type="button" class="password-toggle" id="passwordToggle">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    
                    @error('password')
                        <div class="error-message">
                            <i class="fas fa-exclamation-circle"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <button type="submit" class="login-btn" id="loginButton">
                    <span class="btn-text">Sign In</span>
                    <i class="fas fa-sign-in-alt"></i>
                </button>
            </form>

            <div class="default-credentials">
                <p class="font-medium mb-2">Default credentials for testing:</p>
                <div class="credentials-box">
                    <div class="credentials-row">
                        <span class="credential-label">Email:</span>
                        <span class="credential-value">admin@citieslab.com</span>
                    </div>
                    <div class="credentials-row">
                        <span class="credential-label">Password:</span>
                        <span class="credential-value">admin123</span>
                    </div>
                </div>
                <p class="note">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    Change these credentials after first login!
                </p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // DOM elements
            const form = document.getElementById('loginForm');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const passwordToggle = document.getElementById('passwordToggle');
            const loginButton = document.getElementById('loginButton');
            
            // Password toggle functionality
            passwordToggle.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                
                // Toggle eye icon
                const icon = this.querySelector('i');
                icon.classList.toggle('fa-eye');
                icon.classList.toggle('fa-eye-slash');
            });
                    
            // Form validation
            form.addEventListener('submit', function(e) {
                let isValid = true;
                
                // Clear previous errors
                document.querySelectorAll('.form-input.error').forEach(input => {
                    input.classList.remove('error');
                });
                document.querySelectorAll('.error-message').forEach(error => {
                    if (error.parentNode === form || error.parentNode.parentNode === form) {
                        error.remove();
                    }
                });
                
                // Validate email
                if (!emailInput.value.trim()) {
                    showError(emailInput, 'Email is required');
                    isValid = false;
                } else if (!isValidEmail(emailInput.value)) {
                    showError(emailInput, 'Please enter a valid email address');
                    isValid = false;
                }
                
                // Validate password
                if (!passwordInput.value.trim()) {
                    showError(passwordInput, 'Password is required');
                    isValid = false;
                } else if (passwordInput.value.length < 6) {
                    showError(passwordInput, 'Password must be at least 6 characters');
                    isValid = false;
                }
                
                if (!isValid) {
                    e.preventDefault();
                    return;
                }
                
                // Show loading state
                loginButton.classList.add('btn-loading');
                loginButton.disabled = true;
                loginButton.querySelector('.btn-text').textContent = 'Signing In...';
            });
            
            function showError(input, message) {
                input.classList.add('error');
                
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.innerHTML = `
                    <i class="fas fa-exclamation-circle"></i>
                    ${message}
                `;
                
                input.parentNode.parentNode.appendChild(errorDiv);
                input.focus();
            }
            
            function isValidEmail(email) {
                const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                return re.test(email);
            }
            
            // Real-time validation with debounce
            let timeout;
            
            function validateField(input, validator) {
                clearTimeout(timeout);
                timeout = setTimeout(() => {
                    input.classList.remove('error');
                    const error = input.parentNode.parentNode.querySelector('.error-message');
                    if (error) error.remove();
                    
                    if (input.value && !validator(input.value)) {
                        if (input === emailInput) {
                            showError(input, 'Please enter a valid email address');
                        } else {
                            showError(input, 'Password must be at least 6 characters');
                        }
                    }
                }, 500);
            }
            
            emailInput.addEventListener('input', function() {
                validateField(this, isValidEmail);
            });
            
            passwordInput.addEventListener('input', function() {
                validateField(this, (val) => val.length >= 6);
            });
            
            // Auto-focus email on page load
            if (!emailInput.value) {
                emailInput.focus();
            }
        });
    </script>
</body>
</html>