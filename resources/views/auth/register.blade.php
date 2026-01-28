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

    .register-container {
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .register-card {
        background: white;
        border-radius: 24px;
        box-shadow: 0 12px 40px rgba(74, 124, 89, 0.15);
        overflow: hidden;
        max-width: 520px;
        width: 100%;
    }

    .register-header {
        background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
        color: white;
        padding: 2.5rem 2rem;
        text-align: center;
    }

    .register-icon {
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

    .register-title {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.5rem;
    }

    .register-subtitle {
        font-size: 1rem;
        opacity: 0.95;
    }

    .register-body {
        padding: 2.5rem 2rem;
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

    /* Password Strength Indicator */
    .password-hint {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        margin-top: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
    }

    .password-hint::before {
        content: 'ℹ️';
    }

    /* Form Grid for 2 columns */
    .form-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1.5rem;
    }

    /* Buttons */
    .form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 1rem;
        margin-top: 2rem;
    }

    .btn-register {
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

    .btn-register:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(74, 124, 89, 0.4);
    }

    .btn-register:active {
        transform: translateY(0);
    }

    .btn-register::before {
        content: '✨';
        font-size: 1.25rem;
    }

    /* Login Link */
    .login-link {
        color: var(--farm-green);
        text-decoration: none;
        font-size: 0.95rem;
        font-weight: 600;
        transition: all 0.3s ease;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .login-link:hover {
        color: var(--farm-light-green);
        text-decoration: underline;
    }

    .login-link::before {
        content: '←';
    }

    /* Benefits Section */
    .benefits-section {
        background: linear-gradient(135deg, #f9fafb, #f0f4e8);
        padding: 1.5rem 2rem;
        border-top: 2px solid #e5e7eb;
    }

    .benefits-title {
        color: var(--farm-green);
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 1rem;
        text-align: center;
    }

    .benefits-list {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 0.75rem;
    }

    .benefit-item {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        color: #6b7280;
        font-size: 0.875rem;
    }

    .benefit-item::before {
        content: '✓';
        color: var(--farm-green);
        font-weight: 700;
        font-size: 1rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .register-card {
            border-radius: 16px;
        }

        .register-header {
            padding: 2rem 1.5rem;
        }

        .register-icon {
            font-size: 3rem;
        }

        .register-title {
            font-size: 1.5rem;
        }

        .register-body {
            padding: 2rem 1.5rem;
        }

        .form-grid {
            grid-template-columns: 1fr;
        }

        .form-actions {
            flex-direction: column-reverse;
            align-items: stretch;
        }

        .btn-register {
            width: 100%;
            justify-content: center;
        }

        .login-link {
            text-align: center;
            justify-content: center;
        }

        .benefits-list {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="register-container">
    <div class="register-card">
        <!-- Header -->
        <div class="register-header">
            <span class="register-icon">🌱</span>
            <h1 class="register-title">Daftar Akun Baru</h1>
            <p class="register-subtitle">Bergabung dengan Farm Management System</p>
        </div>

        <!-- Body -->
        <div class="register-body">
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name -->
                <div class="form-group">
                    <label for="name" class="form-label">Nama Lengkap</label>
                    <input id="name" class="form-input {{ $errors->get('name') ? 'error' : '' }}" type="text"
                        name="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap Anda" required
                        autofocus autocomplete="name" />
                    @if ($errors->get('name'))
                        <div class="input-error">
                            {{ $errors->first('name') }}
                        </div>
                    @endif
                </div>

                <!-- Email Address -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-input {{ $errors->get('email') ? 'error' : '' }}" type="email"
                        name="email" value="{{ old('email') }}" placeholder="nama@email.com" required
                        autocomplete="username" />
                    @if ($errors->get('email'))
                        <div class="input-error">
                            {{ $errors->first('email') }}
                        </div>
                    @endif
                </div>

                <!-- Password Fields Grid -->
                <div class="form-grid">
                    <!-- Password -->
                    <div class="form-group">
                        <label for="password" class="form-label">Password</label>
                        <input id="password" class="form-input {{ $errors->get('password') ? 'error' : '' }}"
                            type="password" name="password" placeholder="Min. 8 karakter" required
                            autocomplete="new-password" />
                        @if ($errors->get('password'))
                            <div class="input-error">
                                {{ $errors->first('password') }}
                            </div>
                        @else
                            <div class="password-hint">
                                Minimal 8 karakter
                            </div>
                        @endif
                    </div>

                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                        <input id="password_confirmation"
                            class="form-input {{ $errors->get('password_confirmation') ? 'error' : '' }}"
                            type="password" name="password_confirmation" placeholder="Ulangi password" required
                            autocomplete="new-password" />
                        @if ($errors->get('password_confirmation'))
                            <div class="input-error">
                                {{ $errors->first('password_confirmation') }}
                            </div>
                        @else
                            <div class="password-hint">
                                Harus sama
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('login') }}" class="login-link">
                        Sudah punya akun?
                    </a>

                    <button type="submit" class="btn-register">
                        Daftar Sekarang
                    </button>
                </div>
            </form>
        </div>

        <!-- Benefits Section -->
        <div class="benefits-section">
            <h3 class="benefits-title">Keuntungan Bergabung</h3>
            <div class="benefits-list">
                <div class="benefit-item">Gratis selamanya</div>
                <div class="benefit-item">Dashboard interaktif</div>
                <div class="benefit-item">Manajemen stok</div>
                <div class="benefit-item">Laporan lengkap</div>
            </div>
        </div>
    </div>
</div>