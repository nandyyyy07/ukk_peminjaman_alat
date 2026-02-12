<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- Optimasi performa: Gunakan CDN lokal untuk mengurangi latency -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Style inline untuk menghindari request CSS tambahan -->
    <style>
        :root {
            --primary-color: #5c6bc0;
            --primary-dark: #3f4b9b;
            --surface-color: #ffffff;
            --text-primary: #2d3748;
            --text-secondary: #4a5568;
            --error-color: #e53e3e;
        }
        
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            background-color: #f7fafc;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            margin: 0;
        }
        
        .login-container {
            background: var(--surface-color);
            border-radius: 0.75rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 
                        0 1px 3px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .login-header {
            padding: 2rem 2rem 1.5rem;
            text-align: center;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .login-title {
            color: var(--text-primary);
            font-weight: 600;
            font-size: 1.5rem;
            margin: 0;
            letter-spacing: -0.025em;
        }
        
        .login-subtitle {
            color: var(--text-secondary);
            font-size: 0.875rem;
            margin-top: 0.5rem;
            font-weight: 400;
        }
        
        .login-form {
            padding: 1.5rem 2rem 2rem;
        }
        
        .form-group {
            margin-bottom: 1.25rem;
        }
        
        .form-label {
            display: block;
            color: var(--text-secondary);
            font-size: 0.875rem;
            font-weight: 500;
            margin-bottom: 0.375rem;
        }
        
        .form-input {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 1px solid #cbd5e0;
            border-radius: 0.375rem;
            font-size: 0.9375rem;
            color: var(--text-primary);
            background-color: #ffffff;
            box-sizing: border-box;
        }
        
        .form-input:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(92, 107, 192, 0.1);
        }
        
        .error-message {
            background-color: #fed7d7;
            color: var(--error-color);
            padding: 0.75rem 1rem;
            border-radius: 0.375rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            border-left: 3px solid var(--error-color);
        }
        
        .login-button {
            width: 100%;
            padding: 0.75rem;
            background-color: var(--primary-color);
            color: white;
            border: none;
            border-radius: 0.375rem;
            font-size: 0.9375rem;
            font-weight: 500;
            cursor: pointer;
            margin-top: 0.5rem;
        }
        
        .login-button:hover {
            background-color: var(--primary-dark);
        }
        
        .password-container {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 0.75rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: var(--text-secondary);
            cursor: pointer;
            padding: 0.25rem;
            font-size: 0.875rem;
        }
        
        /* Responsive adjustments */
        @media (max-width: 640px) {
            .login-container {
                max-width: 100%;
            }
            
            .login-header {
                padding: 1.5rem 1.5rem 1rem;
            }
            
            .login-form {
                padding: 1.5rem 1.5rem 1.5rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-header">
            <h1 class="login-title">Admin Dashboard</h1>
            <p class="login-subtitle">Masukkan kredensial Anda</p>
        </div>
        
        <div class="login-form">
            <?php if (session()->getFlashdata('error')) : ?>
                <div class="error-message">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="/login/admin" method="post" id="loginForm">
                <?= csrf_field() ?>

                <div class="form-group">
                    <label for="username" class="form-label">
                        Username
                    </label>
                    <input type="text" 
                           id="username"
                           name="username" 
                           required
                           autocomplete="username"
                           placeholder="Masukkan username"
                           class="form-input">
                </div>

                <div class="form-group">
                    <label for="password" class="form-label">
                        Password
                    </label>
                    <div class="password-container">
                        <input type="password" 
                               id="password"
                               name="password" 
                               required
                               autocomplete="current-password"
                               placeholder="Masukkan password"
                               class="form-input">
                        <button type="button" 
                                class="toggle-password" 
                                id="togglePassword"
                                aria-label="Toggle password visibility">
                            👁
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="login-button">
                    Login
                </button>
            </form>
        </div>
    </div>

    <!-- Script inline untuk fungsionalitas dasar -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePasswordBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');
            
            // Toggle password visibility
            togglePasswordBtn.addEventListener('click', function() {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                this.textContent = type === 'password' ? '👁' : '🔒';
            });
        });
    </script>
</body>
</html>