<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Den Jaya Motor - Showroom Motor Premium di Pekanbaru. Temukan motor impian Anda dengan layanan e-commerce terbaik dan pengajuan test ride instan.">
    <title>@yield('title', 'Den Jaya Motor - Showroom Motor Premium Pekanbaru')</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <!-- Navigation -->
    <header class="navbar-container">
        <div class="navbar-wrapper">
            <a href="{{ route('home') }}" class="nav-logo">
                <span class="logo-icon">🏍️</span> DEN JAYA <span class="logo-accent">MOTOR</span>
            </a>
            <button class="nav-toggle" id="navToggle" aria-label="Toggle navigation">
                <span></span>
                <span></span>
                <span></span>
            </button>
            <nav class="nav-menu" id="navMenu">
                <a href="{{ route('home') }}" class="nav-link {{ Route::is('home') ? 'active' : '' }}">Beranda</a>
                <a href="{{ route('catalog') }}" class="nav-link {{ Route::is('catalog') ? 'active' : '' }}">Katalog Motor</a>
                
                @auth
                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }} admin-badge">Dashboard Admin</a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="nav-link {{ Route::is('customer.dashboard') ? 'active' : '' }} customer-badge">Dashboard Saya</a>
                        <a href="{{ route('customer.profile') }}" class="nav-link {{ Route::is('customer.profile') ? 'active' : '' }}">Profil</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="logout-form" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="nav-link {{ Route::is('login') ? 'active' : '' }} login-badge">Masuk</a>
                    <a href="{{ route('register') }}" class="nav-btn {{ Route::is('register') ? 'active' : '' }}">Daftar</a>
                @endauth
            </nav>
        </div>
    </header>

    <!-- Success Message Notification -->
    @if(session('success'))
        <div class="notification-container success" id="notification">
            <div class="notification-content">
                <span class="notification-icon">🎉</span>
                <p>{{ session('success') }}</p>
                <button class="notification-close" onclick="closeNotification()">&times;</button>
            </div>
        </div>
    @endif

    <!-- Main Content -->
    <main class="main-content @yield('page-class')">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="footer-container">
        <div class="footer-wrapper">
            <div class="footer-info">
                <h3>🏍️ DEN JAYA <span class="logo-accent">MOTOR</span></h3>
                <p>Dealer motor terpercaya di Pekanbaru dengan berbagai pilihan motor terbaik, pelayanan profesional, dan fasilitas nyaman.</p>
                <div class="footer-address">
                    <p>📍 FGF7+HQV, Kulim, Kec. Tenayan Raya, Kota Pekanbaru, Riau 28289, Indonesia</p>
                    <p>🕐 Senin - Sabtu : 08.00 - 17.00</p>
                    <p>📞 0812-3456-7890</p>
                    <p>✉️ info@denjayamotor.com</p>
                </div>
            </div>
            <div class="footer-links">
                <h4>Navigasi</h4>
                <ul>
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('catalog') }}">Katalog Motor</a></li>
                    @auth
                        @if(Auth::user()->role === 'admin')
                            <li><a href="{{ route('admin.dashboard') }}">Dashboard Admin</a></li>
                        @else
                            <li><a href="{{ route('customer.dashboard') }}">Dashboard Saya</a></li>
                            <li><a href="{{ route('customer.profile') }}">Profil Saya</a></li>
                        @endif
                    @else
                        <li><a href="{{ route('login') }}">Masuk</a></li>
                        <li><a href="{{ route('register') }}">Daftar</a></li>
                    @endauth
                </ul>
            </div>
            <div class="footer-brands">
                <h4>Brand Kami</h4>
                <div class="footer-brand-tags">
                    <span>Kawasaki</span>
                    <span>Ducati</span>
                    <span>Vespa</span>
                    <span>Honda</span>
                    <span>Yamaha</span>
                </div>
            </div>
        </div>
        <div class="footer-bottom">
            <p>&copy; {{ date('Y') }} Den Jaya Motor. All rights reserved.</p>
        </div>
    </footer>

    <!-- Global JS -->
    <script>
        // Navbar Toggle for Mobile
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');
        if (navToggle) {
            navToggle.addEventListener('click', () => {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
            });
        }

        // Auto Close Notification
        function closeNotification() {
            const notif = document.getElementById('notification');
            if (notif) {
                notif.style.opacity = '0';
                setTimeout(() => notif.remove(), 400);
            }
        }
        
        setTimeout(() => {
            closeNotification();
        }, 8000);
    </script>
    @stack('scripts')
</body>
</html>
