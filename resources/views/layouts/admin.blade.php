<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') – Den Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">

    <!-- Admin Sidebar -->
    <aside class="admin-sidebar" id="adminSidebar">
        <div class="admin-sidebar-header">
            <a href="{{ route('home') }}" class="admin-logo">
                <span>🏍️</span>
                <div>
                    <strong>DEN JAYA</strong>
                    <small>MOTOR</small>
                </div>
            </a>
            <button class="sidebar-toggle-btn" id="sidebarToggle">☰</button>
        </div>

        <div class="admin-user-info">
            <div class="admin-avatar">👑</div>
            <div>
                <p class="admin-name">{{ Auth::user()->name }}</p>
                <span class="admin-role-badge">Administrator</span>
            </div>
        </div>

        <nav class="admin-nav">
            <p class="admin-nav-label">MENU UTAMA</p>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item {{ Route::is('admin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard
            </a>

            <p class="admin-nav-label">DATA MOTOR</p>
            <a href="{{ route('admin.motors') }}" class="admin-nav-item {{ Route::is('admin.motors*') ? 'active' : '' }}">
                <span class="nav-icon">🏍️</span> Kelola Motor
            </a>
            <a href="{{ route('admin.motors.create') }}" class="admin-nav-item {{ Route::is('admin.motors.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Tambah Motor
            </a>

            <p class="admin-nav-label">PELANGGAN</p>
            <a href="{{ route('admin.bookings') }}" class="admin-nav-item {{ Route::is('admin.bookings*') ? 'active' : '' }}">
                <span class="nav-icon">📋</span> Data Booking
                @php $pending = \App\Models\Inquiry::where('status','pending')->count(); @endphp
                @if($pending > 0)
                    <span class="nav-badge">{{ $pending }}</span>
                @endif
            </a>

            <p class="admin-nav-label">KEUANGAN</p>
            <a href="{{ route('admin.transactions') }}" class="admin-nav-item {{ Route::is('admin.transactions*') ? 'active' : '' }}">
                <span class="nav-icon">💳</span> Transaksi
            </a>
            <a href="{{ route('admin.reports') }}" class="admin-nav-item {{ Route::is('admin.reports') ? 'active' : '' }}">
                <span class="nav-icon">📈</span> Laporan Penjualan
            </a>

            <p class="admin-nav-label">AKUN</p>
            <a href="{{ route('admin.profile') }}" class="admin-nav-item {{ Route::is('admin.profile') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Profil Admin
            </a>
            <a href="{{ route('home') }}" class="admin-nav-item" target="_blank">
                <span class="nav-icon">🌐</span> Lihat Website
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="admin-nav-item admin-logout-btn">
                    <span class="nav-icon">🚪</span> Keluar
                </button>
            </form>
        </nav>
    </aside>

    <!-- Admin Main Content -->
    <div class="admin-main" id="adminMain">

        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="topbar-menu-btn" id="topbarMenuBtn">☰</button>
            <div class="topbar-title">@yield('page-title', 'Dashboard Admin')</div>
            <div class="topbar-right">
                @if(session('success'))
                    <div class="topbar-alert success" id="topbarAlert">
                        ✅ {{ session('success') }}
                        <button onclick="this.parentElement.remove()">✕</button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="topbar-alert error" id="topbarAlert">
                        ❌ {{ session('error') }}
                        <button onclick="this.parentElement.remove()">✕</button>
                    </div>
                @endif
                <div class="topbar-user">
                    <span>👤</span> {{ Auth::user()->name }}
                </div>
            </div>
        </header>

        <!-- Breadcrumb -->
        <div class="admin-breadcrumb">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            @yield('breadcrumb')
        </div>

        <!-- Page Content -->
        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script>
        // Sidebar toggle
        const sidebar = document.getElementById('adminSidebar');
        const adminMain = document.getElementById('adminMain');
        const topbarBtn = document.getElementById('topbarMenuBtn');
        const sidebarBtn = document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
            adminMain.classList.toggle('sidebar-collapsed');
        }

        if (topbarBtn) topbarBtn.addEventListener('click', toggleSidebar);
        if (sidebarBtn) sidebarBtn.addEventListener('click', toggleSidebar);

        // Auto-hide alert
        setTimeout(() => {
            const alert = document.getElementById('topbarAlert');
            if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert?.remove(), 400);
            }
        }, 6000);

        // Confirm delete
        function confirmDelete(formId) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
                document.getElementById(formId).submit();
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
