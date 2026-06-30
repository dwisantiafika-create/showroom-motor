<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Owner Panel') – Den Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Outfit:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        /* ====== SUPER ADMIN RED/ORANGE THEME (Matches Web Home Theme) ====== */
        :root {
            --sa-gold:        #ef4444; /* Racing Red */
            --sa-gold-light:  #f97316; /* Orange Aksen */
            --sa-gold-dim:    #991b1b; /* Dark Red */
            --sa-bg:          #0a0c10; /* Dark BG */
            --sa-sidebar-bg:  #11141d;
            --sa-sidebar-border: rgba(255, 255, 255, 0.08);
            --sa-text:        #f3f4f6;
            --sa-text-muted:  #9ca3af;
            --sa-surface:     #161b26;
            --sa-surface2:    #1f2937;
            --sa-accent:      #ef4444;
        }

        body.superadmin-body {
            background: var(--sa-bg);
            font-family: 'Inter', sans-serif;
        }

        /* Sidebar */
        body.superadmin-body .admin-sidebar {
            background: linear-gradient(180deg, #11141d 0%, #0a0c10 100%);
            border-right: 1px solid rgba(255, 255, 255, 0.08);
        }

        body.superadmin-body .admin-logo strong {
            background: linear-gradient(135deg, #ef4444, #f97316);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        body.superadmin-body .admin-logo small {
            color: #9ca3af;
        }

        body.superadmin-body .admin-user-info {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            background: rgba(239, 68, 68, 0.05);
        }

        body.superadmin-body .admin-avatar {
            background: linear-gradient(135deg, #ef4444 0%, #f97316 100%);
            color: #ffffff;
            font-size: 20px;
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.35);
        }

        body.superadmin-body .admin-name {
            color: #ffffff;
            font-weight: 600;
        }

        body.superadmin-body .admin-role-badge {
            background: linear-gradient(135deg, #ef4444, #f97316);
            color: #ffffff;
            font-size: 10px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 20px;
            letter-spacing: 0.5px;
        }

        body.superadmin-body .admin-nav-label {
            color: #9ca3af;
            font-size: 10px;
            font-weight: 700;
            letter-spacing: 1.2px;
            padding: 14px 20px 6px;
            opacity: 0.8;
        }

        body.superadmin-body .admin-nav-item {
            color: #9ca3af;
            transition: all 0.2s;
        }

        body.superadmin-body .admin-nav-item:hover,
        body.superadmin-body .admin-nav-item.active {
            background: rgba(239, 68, 68, 0.08);
            color: #ffffff;
            border-left: 3px solid #ef4444;
        }

        body.superadmin-body .nav-badge {
            background: #ef4444;
            color: #ffffff;
        }

        /* Topbar */
        body.superadmin-body .admin-topbar {
            background: #11141d;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        body.superadmin-body .topbar-title {
            color: #ffffff;
        }

        body.superadmin-body .topbar-user {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: #ef4444;
            padding: 6px 14px;
            border-radius: 8px;
        }

        /* Content area */
        body.superadmin-body .admin-content {
            background: var(--sa-bg);
        }

        body.superadmin-body .admin-breadcrumb {
            background: #11141d;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            color: #9ca3af;
        }

        body.superadmin-body .admin-breadcrumb a {
            color: #ef4444;
        }

        /* Cards */
        body.superadmin-body .admin-card {
            background: #161b26;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        body.superadmin-body .admin-card-header {
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        body.superadmin-body .admin-card-header h3 {
            color: #ffffff;
        }

        /* Stat cards */
        .sa-stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
            gap: 16px;
            margin-bottom: 24px;
        }

        .sa-stat-card {
            background: #161b26;
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 20px;
            display: flex;
            gap: 14px;
            align-items: center;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
            overflow: hidden;
        }

        .sa-stat-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, #ef4444, #f97316);
            border-radius: 16px 16px 0 0;
        }

        .sa-stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 30px rgba(239, 68, 68, 0.15);
        }

        .sa-stat-card.gold::before  { background: linear-gradient(90deg, #ef4444, #f97316); }
        .sa-stat-card.blue::before  { background: linear-gradient(90deg, #3b82f6, #60a5fa); }
        .sa-stat-card.green::before { background: linear-gradient(90deg, #22c55e, #4ade80); }
        .sa-stat-card.red::before   { background: linear-gradient(90deg, #ef4444, #f87171); }
        .sa-stat-card.purple::before{ background: linear-gradient(90deg, #8b5cf6, #a78bfa); }

        .sa-stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .sa-stat-card.gold   .sa-stat-icon { background: rgba(239, 68, 68, 0.15); }
        .sa-stat-card.blue   .sa-stat-icon { background: rgba(59,130,246,0.15); }
        .sa-stat-card.green  .sa-stat-icon { background: rgba(34,197,94,0.15); }
        .sa-stat-card.red    .sa-stat-icon { background: rgba(239,68,68,0.15); }
        .sa-stat-card.purple .sa-stat-icon { background: rgba(139,92,246,0.15); }

        .sa-stat-label {
            font-size: 12px;
            color: #9ca3af;
            font-weight: 500;
            margin-bottom: 4px;
        }

        .sa-stat-value {
            font-size: 24px;
            font-weight: 700;
            color: #ffffff;
            font-family: 'Outfit', sans-serif;
        }

        .sa-stat-sub {
            font-size: 11px;
            color: #9ca3af;
            margin-top: 2px;
            opacity: 0.85;
        }

        /* Tables */
        body.superadmin-body .admin-table th {
            color: #9ca3af;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }

        body.superadmin-body .admin-table td {
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
            color: #f3f4f6;
        }

        body.superadmin-body .admin-table tr:hover td {
            background: rgba(239, 68, 68, 0.04);
        }

        /* Role badges */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
        }

        .role-badge.super-admin {
            background: linear-gradient(135deg, rgba(239,68,68,0.2), rgba(249,115,22,0.1));
            color: #ef4444;
            border: 1px solid rgba(239,68,68,0.3);
        }

        .role-badge.admin {
            background: rgba(99,102,241,0.15);
            color: #a5b4fc;
            border: 1px solid rgba(99,102,241,0.25);
        }

        .role-badge.customer {
            background: rgba(34,197,94,0.1);
            color: #4ade80;
            border: 1px solid rgba(34,197,94,0.2);
        }

        /* Page header */
        body.superadmin-body .page-header h1 {
            color: #ffffff;
        }

        body.superadmin-body .page-header p {
            color: #9ca3af;
        }

        /* Buttons override */
        body.superadmin-body .btn-primary {
            background: linear-gradient(135deg, #ef4444, #f97316);
            color: #ffffff;
            border: none;
            font-weight: 600;
        }

        body.superadmin-body .btn-primary:hover {
            background: linear-gradient(135deg, #f97316, #fca5a5);
            box-shadow: 0 4px 15px rgba(239,68,68,0.35);
        }

        /* Sidebar toggle button */
        body.superadmin-body .sidebar-toggle-btn,
        body.superadmin-body .topbar-menu-btn {
            color: #ef4444;
        }

        /* Empty state */
        body.superadmin-body .admin-empty span {
            font-size: 48px;
        }

        body.superadmin-body .admin-empty h4 {
            color: #ffffff;
        }

        body.superadmin-body .admin-empty p {
            color: #9ca3af;
        }

        /* Owner watermark glow on sidebar */
        body.superadmin-body .admin-sidebar::after {
            content: '👑 OWNER PANEL';
            position: absolute;
            bottom: 20px;
            left: 0; right: 0;
            text-align: center;
            font-size: 10px;
            font-weight: 700;
            color: rgba(239, 68, 68, 0.25);
            letter-spacing: 2px;
        }
    </style>
</head>
<body class="superadmin-body admin-body">

    <!-- Super Admin Sidebar -->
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
                <span class="admin-role-badge">👑 Pemilik Showroom</span>
            </div>
        </div>

        <nav class="admin-nav">
            <p class="admin-nav-label">MONITORING</p>
            <a href="{{ route('superadmin.dashboard') }}" class="admin-nav-item {{ Route::is('superadmin.dashboard') ? 'active' : '' }}">
                <span class="nav-icon">📊</span> Dashboard Monitoring
            </a>

            <p class="admin-nav-label">MANAJEMEN</p>
            <a href="{{ route('superadmin.users') }}" class="admin-nav-item {{ Route::is('superadmin.users*') ? 'active' : '' }}">
                <span class="nav-icon">👥</span> Kelola Pengguna
                @php $adminCount = \App\Models\User::where('role','admin')->count(); @endphp
                @if($adminCount > 0)
                    <span class="nav-badge">{{ $adminCount }}</span>
                @endif
            </a>
            <a href="{{ route('superadmin.users.create') }}" class="admin-nav-item {{ Route::is('superadmin.users.create') ? 'active' : '' }}">
                <span class="nav-icon">➕</span> Tambah Admin
            </a>

            <p class="admin-nav-label">LIHAT DATA</p>
            <a href="{{ route('admin.dashboard') }}" class="admin-nav-item" target="_blank">
                <span class="nav-icon">🏪</span> Panel Admin
            </a>
            <a href="{{ route('admin.reports') }}" class="admin-nav-item {{ Route::is('admin.reports') ? 'active' : '' }}" target="_blank">
                <span class="nav-icon">📈</span> Laporan Penjualan
            </a>

            <p class="admin-nav-label">AKUN</p>
            <a href="{{ route('superadmin.profile') }}" class="admin-nav-item {{ Route::is('superadmin.profile') ? 'active' : '' }}">
                <span class="nav-icon">👤</span> Profil Saya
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

    <!-- Main Content -->
    <div class="admin-main" id="adminMain">

        <!-- Top Bar -->
        <header class="admin-topbar">
            <button class="topbar-menu-btn" id="topbarMenuBtn">☰</button>
            <div class="topbar-title">@yield('page-title', '👑 Owner Dashboard')</div>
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
                    <span>👑</span> {{ Auth::user()->name }}
                </div>
            </div>
        </header>

        <!-- Breadcrumb -->
        <div class="admin-breadcrumb">
            <a href="{{ route('superadmin.dashboard') }}">Owner Panel</a>
            @yield('breadcrumb')
        </div>

        <!-- Page Content -->
        <main class="admin-content">
            @yield('content')
        </main>
    </div>

    <script>
        const sidebar   = document.getElementById('adminSidebar');
        const adminMain = document.getElementById('adminMain');
        const topbarBtn = document.getElementById('topbarMenuBtn');
        const sidebarBtn= document.getElementById('sidebarToggle');

        function toggleSidebar() {
            sidebar.classList.toggle('collapsed');
            adminMain.classList.toggle('sidebar-collapsed');
        }

        if (topbarBtn)  topbarBtn.addEventListener('click', toggleSidebar);
        if (sidebarBtn) sidebarBtn.addEventListener('click', toggleSidebar);

        // Auto-hide alert
        setTimeout(() => {
            const alert = document.getElementById('topbarAlert');
            if (alert) {
                alert.style.opacity = '0';
                setTimeout(() => alert?.remove(), 400);
            }
        }, 6000);

        function confirmDelete(formId) {
            if (confirm('Apakah Anda yakin ingin menghapus data ini? Tindakan ini tidak dapat dibatalkan.')) {
                document.getElementById(formId).submit();
            }
        }
    </script>
    @stack('scripts')
</body>
</html>
