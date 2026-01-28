<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Laravel') }} - Farm Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />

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
                font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
                background: linear-gradient(135deg, var(--farm-cream) 0%, #f0f4e8 100%);
                min-height: 100vh;
                display: flex;
                flex-direction: column;
            }

            /* Header Navigation */
            .header-nav {
                padding: 1.5rem 2rem;
                display: flex;
                justify-content: flex-end;
                gap: 1rem;
                position: relative;
                z-index: 10;
            }

            .nav-link {
                padding: 0.75rem 1.5rem;
                background: white;
                color: var(--farm-green);
                border: 2px solid var(--farm-green);
                border-radius: 12px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
                box-shadow: 0 4px 12px rgba(74, 124, 89, 0.1);
            }

            .nav-link:hover {
                background: var(--farm-green);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(74, 124, 89, 0.2);
            }

            .nav-link.primary {
                background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
                color: white;
                border: 2px solid transparent;
            }

            .nav-link.primary:hover {
                background: linear-gradient(135deg, var(--farm-light-green), var(--farm-green));
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(74, 124, 89, 0.3);
            }

            /* Main Content */
            .main-content {
                flex: 1;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 2rem;
            }

            .content-wrapper {
                max-width: 1200px;
                width: 100%;
                display: grid;
                grid-template-columns: 1fr 1fr;
                gap: 3rem;
                align-items: center;
            }

            /* Left Section */
            .hero-section {
                padding: 2rem;
            }

            .hero-title {
                font-size: 3.5rem;
                font-weight: 700;
                color: var(--farm-green);
                margin-bottom: 1.5rem;
                line-height: 1.1;
            }

            .hero-subtitle {
                font-size: 1.25rem;
                color: #6b7280;
                margin-bottom: 2rem;
                line-height: 1.6;
            }

            .feature-list {
                list-style: none;
                margin-bottom: 2.5rem;
            }

            .feature-item {
                display: flex;
                align-items: center;
                gap: 1rem;
                padding: 1rem 0;
                border-bottom: 1px solid #e5e7eb;
            }

            .feature-item:last-child {
                border-bottom: none;
            }

            .feature-icon {
                width: 48px;
                height: 48px;
                background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
                border-radius: 12px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 24px;
                flex-shrink: 0;
                box-shadow: 0 4px 12px rgba(74, 124, 89, 0.2);
            }

            .feature-text {
                flex: 1;
            }

            .feature-title {
                font-weight: 700;
                color: var(--farm-green);
                margin-bottom: 0.25rem;
            }

            .feature-description {
                color: #6b7280;
                font-size: 0.875rem;
            }

            .cta-buttons {
                display: flex;
                gap: 1rem;
            }

            .btn {
                padding: 1rem 2rem;
                border-radius: 12px;
                font-weight: 700;
                font-size: 1.125rem;
                text-decoration: none;
                transition: all 0.3s ease;
                display: inline-flex;
                align-items: center;
                gap: 0.75rem;
                border: none;
                cursor: pointer;
            }

            .btn-primary {
                background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
                color: white;
                box-shadow: 0 4px 12px rgba(74, 124, 89, 0.3);
            }

            .btn-primary:hover {
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(74, 124, 89, 0.4);
            }

            .btn-secondary {
                background: white;
                color: var(--farm-green);
                border: 2px solid var(--farm-green);
                box-shadow: 0 4px 12px rgba(74, 124, 89, 0.1);
            }

            .btn-secondary:hover {
                background: var(--farm-green);
                color: white;
                transform: translateY(-2px);
                box-shadow: 0 6px 16px rgba(74, 124, 89, 0.2);
            }

            /* Right Section - Illustration Card */
            .illustration-card {
                background: white;
                border-radius: 24px;
                padding: 3rem;
                box-shadow: 0 12px 40px rgba(74, 124, 89, 0.15);
                position: relative;
                overflow: hidden;
            }

            .illustration-card::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                height: 6px;
                background: linear-gradient(90deg, var(--farm-green), var(--farm-light-green));
            }

            .stats-grid {
                display: grid;
                grid-template-columns: repeat(2, 1fr);
                gap: 1.5rem;
                margin-bottom: 2rem;
            }

            .stat-box {
                background: linear-gradient(135deg, #f9fafb, #f0f4e8);
                padding: 1.5rem;
                border-radius: 16px;
                border-left: 4px solid var(--farm-green);
                transition: all 0.3s ease;
            }

            .stat-box:hover {
                transform: translateY(-4px);
                box-shadow: 0 8px 16px rgba(74, 124, 89, 0.1);
            }

            .stat-icon {
                font-size: 2rem;
                margin-bottom: 0.75rem;
            }

            .stat-value {
                font-size: 2rem;
                font-weight: 700;
                color: var(--farm-green);
                margin-bottom: 0.25rem;
            }

            .stat-label {
                color: #6b7280;
                font-size: 0.875rem;
                font-weight: 600;
            }

            .illustration {
                text-align: center;
                padding: 2rem;
                background: linear-gradient(135deg, rgba(127, 176, 105, 0.1), rgba(168, 213, 226, 0.1));
                border-radius: 16px;
            }

            .illustration-emoji {
                font-size: 8rem;
                line-height: 1;
                animation: float 3s ease-in-out infinite;
            }

            @keyframes float {
                0%, 100% {
                    transform: translateY(0);
                }
                50% {
                    transform: translateY(-20px);
                }
            }

            /* Responsive */
            @media (max-width: 1024px) {
                .content-wrapper {
                    grid-template-columns: 1fr;
                    gap: 2rem;
                }

                .hero-title {
                    font-size: 2.5rem;
                }

                .illustration-card {
                    padding: 2rem;
                }
            }

            @media (max-width: 768px) {
                .header-nav {
                    padding: 1rem;
                }

                .hero-title {
                    font-size: 2rem;
                }

                .hero-subtitle {
                    font-size: 1rem;
                }

                .cta-buttons {
                    flex-direction: column;
                }

                .btn {
                    width: 100%;
                    justify-content: center;
                }

                .stats-grid {
                    grid-template-columns: 1fr;
                }

                .illustration-emoji {
                    font-size: 5rem;
                }
            }
        </style>
    </head>
    <body>
        <!-- Header Navigation -->
        @if (Route::has('login'))
            <header class="header-nav">
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-link primary">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="nav-link">
                        Log in
                    </a>

                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="nav-link primary">
                            Register
                        </a>
                    @endif
                @endauth
            </header>
        @endif

        <!-- Main Content -->
        <main class="main-content">
            <div class="content-wrapper">
                <!-- Left Section: Hero -->
                <div class="hero-section">
                    <h1 class="hero-title">
                        🌾 Sistem Manajemen Pertanian Modern
                    </h1>
                    <p class="hero-subtitle">
                        Kelola inventori, produk, dan transaksi pertanian Anda dengan mudah dan efisien. 
                        Pantau stok, catat penjualan, dan tingkatkan produktivitas pertanian Anda.
                    </p>

                    <ul class="feature-list">
                        <li class="feature-item">
                            <div class="feature-icon">📊</div>
                            <div class="feature-text">
                                <div class="feature-title">Dashboard Interaktif</div>
                                <div class="feature-description">Pantau performa bisnis dengan visualisasi data yang jelas</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">🌱</div>
                            <div class="feature-text">
                                <div class="feature-title">Manajemen Produk</div>
                                <div class="feature-description">Kelola semua produk pertanian Anda dalam satu tempat</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">📦</div>
                            <div class="feature-text">
                                <div class="feature-title">Tracking Stok Real-time</div>
                                <div class="feature-description">Lacak pergerakan stok masuk dan keluar secara akurat</div>
                            </div>
                        </li>
                        <li class="feature-item">
                            <div class="feature-icon">💰</div>
                            <div class="feature-text">
                                <div class="feature-title">Laporan Keuangan</div>
                                <div class="feature-description">Analisis pembelian dan penjualan dengan mudah</div>
                            </div>
                        </li>
                    </ul>

                    <div class="cta-buttons">
                        @auth
                            <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                                <span>🚀</span>
                                <span>Mulai Sekarang</span>
                            </a>
                        @else
                            <a href="{{ route('register') }}" class="btn btn-primary">
                                <span>🚀</span>
                                <span>Mulai Gratis</span>
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-secondary">
                                <span>👤</span>
                                <span>Masuk</span>
                            </a>
                        @endauth
                    </div>
                </div>

                <!-- Right Section: Illustration & Stats -->
                <div class="illustration-card">
                    <div class="stats-grid">
                        <div class="stat-box">
                            <div class="stat-icon">🌾</div>
                            <div class="stat-value">100+</div>
                            <div class="stat-label">Produk Pertanian</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">👨‍🌾</div>
                            <div class="stat-value">50+</div>
                            <div class="stat-label">Petani Aktif</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">📈</div>
                            <div class="stat-value">95%</div>
                            <div class="stat-label">Efisiensi Meningkat</div>
                        </div>
                        <div class="stat-box">
                            <div class="stat-icon">⭐</div>
                            <div class="stat-value">4.9</div>
                            <div class="stat-label">Rating Pengguna</div>
                        </div>
                    </div>

                    <div class="illustration">
                        <div class="illustration-emoji">🚜</div>
                    </div>
                </div>
            </div>
        </main>
    </body>
</html>