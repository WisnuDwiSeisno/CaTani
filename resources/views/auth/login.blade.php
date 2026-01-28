    <style>
        :root {
            --farm-green: #4a7c59;
            --farm-light-green: #7fb069;
            --farm-cream: #fffbf0;
            --farm-brown: #8b6f47;
            --farm-light-brown: #d4a574;
            --farm-sky: #a8d5e2;
            --farm-earth: #b5651d;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            background: linear-gradient(135deg, var(--farm-cream) 0%, #f0f4e8 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        .login-card {
            background: white;
            border-radius: 24px;
            box-shadow: 0 12px 40px rgba(74, 124, 89, 0.15);
            overflow: hidden;
            max-width: 480px;
            width: 100%;
        }

        .login-header {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            padding: 2.5rem 2rem;
            text-align: center;
        }

        .login-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
            display: block;
            animation: bounce 2s ease-in-out infinite;
        }

        @keyframes bounce {

            0%,
            100% {
                transform: translateY(0);
            }

            50% {
                transform: translateY(-10px);
            }
        }

        .login-title {
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .login-subtitle {
            font-size: 1rem;
            opacity: 0.95;
        }

        .login-body {
            padding: 2.5rem 2rem;
        }

        /* Alert Status */
        .alert-status {
            background: linear-gradient(135deg, #d1f2dd, #e8f8ed);
            border: 2px solid var(--farm-light-green);
            border-left: 5px solid var(--farm-green);
            color: #2d5a3d;
            padding: 1rem 1.25rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .alert-status::before {
            content: '✅';
            font-size: 1.25rem;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            color: var(--farm-green);
            font-weight: 700;
            margin-bottom: 0.75rem;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .form-label::before {
            content: '•';
            color: var(--farm-light-green);
            font-size: 1.5rem;
        }

        .form-input {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fafafa;
        }

        .form-input:focus {
            outline: none;
            border-color: var(--farm-light-green);
            background: white;
            box-shadow: 0 0 0 4px rgba(127, 176, 105, 0.1);
        }

        .form-input:hover {
            border-color: var(--farm-light-green);
        }

        .form-input.error {
            border-color: #ef4444;
        }

        .input-error {
            color: #ef4444;
            font-size: 0.875rem;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .input-error::before {
            content: '⚠️';
        }

        /* Remember Me Checkbox */
        .remember-group {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .custom-checkbox {
            width: 20px;
            height: 20px;
            cursor: pointer;
            accent-color: var(--farm-green);
        }

        .remember-label {
            color: #6b7280;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
        }

        /* Forgot Password Link */
        .forgot-password {
            color: var(--farm-green);
            text-decoration: none;
            font-size: 0.95rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .forgot-password:hover {
            color: var(--farm-light-green);
            text-decoration: underline;
        }

        .forgot-password::after {
            content: '→';
        }

        /* Buttons */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-login {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            color: white;
            border: none;
            padding: 1rem 2.5rem;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1.125rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(74, 124, 89, 0.3);
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(74, 124, 89, 0.4);
        }

        .btn-login:active {
            transform: translateY(0);
        }

        .btn-login::before {
            content: '🔑';
            font-size: 1.25rem;
        }

        /* Register Link */
        .register-section {
            text-align: center;
            padding: 1.5rem 2rem;
            background: linear-gradient(135deg, #f9fafb, #f0f4e8);
            border-top: 2px solid #e5e7eb;
        }

        .register-text {
            color: #6b7280;
            font-size: 0.95rem;
            margin-bottom: 0.75rem;
        }

        .register-link {
            color: var(--farm-green);
            text-decoration: none;
            font-weight: 700;
            font-size: 1rem;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }

        .register-link:hover {
            color: var(--farm-light-green);
            transform: translateX(3px);
        }

        .register-link::after {
            content: '→';
        }

        /* Responsive */
        @media (max-width: 768px) {
            .login-card {
                border-radius: 16px;
            }

            .login-header {
                padding: 2rem 1.5rem;
            }

            .login-icon {
                font-size: 3rem;
            }

            .login-title {
                font-size: 1.5rem;
            }

            .login-body {
                padding: 2rem 1.5rem;
            }

            .form-actions {
                flex-direction: column;
                align-items: stretch;
            }

            .btn-login {
                width: 100%;
                justify-content: center;
            }

            .forgot-password {
                text-align: center;
                justify-content: center;
            }
        }
    </style>

    <div class="login-container">
        <div class="login-card">
            <!-- Header -->
            <div class="login-header">
                <span class="login-icon">🌾</span>
                <h1 class="login-title">Selamat Datang</h1>
                <p class="login-subtitle">Masuk ke Farm Management System</p>
            </div>

            <!-- Body -->
            <div class="login-body">
                <!-- Session Status -->
                @if (session('status'))
                    <div class="alert-status">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email Address -->
                    <div class="form-group">
                        <label for="email" class="form-label">Email</label>
                        <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email"
                            name="email" value="{{ old('email') }}" placeholder="nama@email.com" required autofocus
                            autocomplete="username" />
                        @if ($errors->get('email'))
                            <div class="input-error">
                                {{ $errors->first('email') }}
                            </div>
                        @endif
                    </div>

                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" class="form-input {{ $errors->get('password') ? 'error' : '' }}"
                            type="password" name="password" placeholder="Masukkan password Anda" required
                            autocomplete="current-password" />
                        @if ($errors->get('password'))
                            <div class="input-error">
                                {{ $errors->first('password') }}
                            </div>
                        @endif
                    </div>

                    <!-- Remember Me -->
                    <div class="remember-group">
                        <input id="remember_me" type="checkbox" class="custom-checkbox" name="remember" />
                        <label for="remember_me" class="remember-label">
                            Ingat saya
                        </label>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="forgot-password">
                                Lupa password?
                            </a>
                        @endif

                        <button type="submit" class="btn-login">
                            Masuk
                        </button>
                    </div>
                </form>
            </div>

            <!-- Register Section -->
            @if (Route::has('register'))
                <div class="register-section">
                    <p class="register-text">Belum punya akun?</p>
                    <a href="{{ route('register') }}" class="register-link">
                        Daftar Sekarang
                    </a>
                </div>
            @endif
        </div>
    </div>