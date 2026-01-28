<nav x-data="{ open: false }" class="farm-navbar">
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

        .farm-navbar {
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            border-bottom: 4px solid var(--farm-brown);
            box-shadow: 0 4px 16px rgba(74, 124, 89, 0.2);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .navbar-container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .navbar-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            min-height: 70px;
        }

        .navbar-left {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        /* Logo */
        .navbar-logo {
            display: flex;
            align-items: center;
            text-decoration: none;
            transition: transform 0.3s ease;
        }

        .navbar-logo:hover {
            transform: scale(1.05);
        }

        .logo-icon {
            width: 48px;
            height: 48px;
            background: white;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .logo-text {
            margin-left: 0.75rem;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            display: none;
        }

        @media (min-width: 640px) {
            .logo-text {
                display: block;
            }
        }

        /* Navigation Links */
        .nav-links {
            display: none;
            gap: 0.5rem;
        }

        @media (min-width: 640px) {
            .nav-links {
                display: flex;
            }
        }

        .nav-link {
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.1);
            transform: translateX(-100%);
            transition: transform 0.3s ease;
        }

        .nav-link:hover::before {
            transform: translateX(0);
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .nav-link.active {
            background: white;
            color: var(--farm-green);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }

        .nav-link.active::before {
            display: none;
        }

        /* Dropdown */
        .navbar-right {
            display: none;
            align-items: center;
        }

        @media (min-width: 640px) {
            .navbar-right {
                display: flex;
            }
        }

        .user-dropdown {
            position: relative;
        }

        .dropdown-trigger {
            display: inline-flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.75rem 1.25rem;
            background: white;
            color: var(--farm-green);
            border: 2px solid transparent;
            border-radius: 12px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .dropdown-trigger:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.15);
        }

        .dropdown-trigger:focus {
            outline: none;
            border-color: var(--farm-light-green);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--farm-green), var(--farm-light-green));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 0.875rem;
        }

        .dropdown-arrow {
            width: 16px;
            height: 16px;
            transition: transform 0.3s ease;
        }

        .dropdown-trigger:hover .dropdown-arrow {
            transform: translateY(2px);
        }

        .dropdown-menu {
            position: absolute;
            right: 0;
            top: calc(100% + 0.75rem);
            width: 240px;
            background: white;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .dropdown-menu.show {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .dropdown-item {
            display: block;
            padding: 1rem 1.5rem;
            color: #374151;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.2s ease;
            border-bottom: 1px solid #f3f4f6;
        }

        .dropdown-item:last-child {
            border-bottom: none;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, rgba(127, 176, 105, 0.1), rgba(168, 213, 226, 0.1));
            color: var(--farm-green);
            padding-left: 2rem;
        }

        .dropdown-item::before {
            content: '→';
            margin-right: 0.5rem;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .dropdown-item:hover::before {
            opacity: 1;
        }

        /* Mobile Menu Button */
        .mobile-menu-button {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 0.5rem;
            background: white;
            color: var(--farm-green);
            border: none;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        @media (min-width: 640px) {
            .mobile-menu-button {
                display: none;
            }
        }

        .mobile-menu-button:hover {
            background: rgba(255, 255, 255, 0.95);
            transform: scale(1.05);
        }

        .mobile-menu-button svg {
            width: 24px;
            height: 24px;
        }

        /* Mobile Menu */
        .mobile-menu {
            display: none;
            background: white;
            border-top: 2px solid var(--farm-light-green);
        }

        .mobile-menu.show {
            display: block;
        }

        @media (min-width: 640px) {
            .mobile-menu {
                display: none !important;
            }
        }

        .mobile-nav-links {
            padding: 1rem 0;
        }

        .mobile-nav-link {
            display: block;
            padding: 1rem 1.5rem;
            color: #374151;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
            border-left: 4px solid transparent;
        }

        .mobile-nav-link:hover {
            background: linear-gradient(135deg, rgba(127, 176, 105, 0.1), rgba(168, 213, 226, 0.1));
            border-left-color: var(--farm-green);
            padding-left: 2rem;
        }

        .mobile-nav-link.active {
            background: linear-gradient(135deg, rgba(127, 176, 105, 0.2), rgba(168, 213, 226, 0.2));
            border-left-color: var(--farm-green);
            color: var(--farm-green);
        }

        .mobile-user-info {
            padding: 1.5rem;
            border-top: 1px solid #e5e7eb;
            border-bottom: 1px solid #e5e7eb;
            background: linear-gradient(135deg, #f9fafb, #f0f4e8);
        }

        .mobile-user-name {
            font-weight: 700;
            color: var(--farm-green);
            font-size: 1.125rem;
            margin-bottom: 0.25rem;
        }

        .mobile-user-email {
            color: #6b7280;
            font-size: 0.875rem;
        }

        .mobile-dropdown-links {
            padding: 0.5rem 0;
        }
    </style>

    <!-- Primary Navigation Menu -->
    <div class="navbar-container">
        <div class="navbar-content">
            <div class="navbar-left">
                <!-- Logo -->
                <a href="{{ route('dashboard') }}" class="navbar-logo">
                    <div class="logo-icon">🌾</div>
                    <span class="logo-text">CaTani</span>
                </a>

                <!-- Navigation Links -->
                <div class="nav-links">
                    <a href="{{ route('dashboard') }}"
                        class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <span>📊</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('products.index') }}"
                        class="nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                        <span>🌱</span>
                        <span>Produk</span>
                    </a>
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="navbar-right">
                <div class="user-dropdown" x-data="{ open: false }">
                    <button @click="open = !open" @click.away="open = false" class="dropdown-trigger">
                        <div class="user-avatar">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                        <span>{{ Auth::user()->name }}</span>
                        <svg class="dropdown-arrow" :class="{ 'rotate-180': open }" xmlns="http://www.w3.org/2000/svg"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>

                    <div class="dropdown-menu" :class="{ 'show': open }">
                        <a href="{{ route('profile.edit') }}" class="dropdown-item">
                            Profile
                        </a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item" style="width: 100%; text-align: left;">
                                Log Out
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Hamburger -->
            <button @click="open = !open" class="mobile-menu-button">
                <svg stroke="currentColor" fill="none" viewBox="0 0 24 24">
                    <path :class="{'hidden': open, 'inline-flex': !open }" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    <path :class="{'hidden': !open, 'inline-flex': open }" stroke-linecap="round"
                        stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div class="mobile-menu" :class="{ 'show': open }">
        <div class="mobile-nav-links">
            <a href="{{ route('dashboard') }}"
                class="mobile-nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                📊 Dashboard
            </a>
            <a href="{{ route('products.index') }}"
                class="mobile-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}">
                🌱 Produk
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="mobile-user-info">
            <div class="mobile-user-name">{{ Auth::user()->name }}</div>
            <div class="mobile-user-email">{{ Auth::user()->email }}</div>
        </div>

        <div class="mobile-dropdown-links">
            <a href="{{ route('profile.edit') }}" class="mobile-nav-link">
                👤 Profile
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="mobile-nav-link"
                    style="width: 100%; text-align: left; border: none; background: none; cursor: pointer;">
                    🚪 Log Out
                </button>
            </form>
        </div>
    </div>
</nav>