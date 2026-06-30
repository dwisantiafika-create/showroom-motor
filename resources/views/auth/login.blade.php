@extends('layouts.app')

@section('title', 'Masuk - Den Jaya Motor')
@section('meta_description', 'Masuk ke akun Den Jaya Motor Anda untuk melacak booking dan pengajuan motor.')
@section('page-class', 'page-auth')

@section('content')
<div class="auth-split-container">

    {{-- LEFT PANEL - BRAND --}}
    <div class="auth-brand-panel">
        <div class="auth-brand-particles">
            <div class="auth-particle ap1"></div>
            <div class="auth-particle ap2"></div>
            <div class="auth-particle ap3"></div>
        </div>
        <div class="auth-brand-content">
            <a href="{{ route('home') }}" class="auth-back-home">
                ← Kembali ke Beranda
            </a>
            <div class="auth-brand-logo">🏍️</div>
            <h2 class="auth-brand-title">DEN JAYA <span>MOTOR</span></h2>
            <p class="auth-brand-tagline">Showroom Motor Premium #1 di Pekanbaru</p>

            <div class="auth-brand-features">
                <div class="auth-feature-item">
                    <span class="af-icon">🏍️</span>
                    <div>
                        <strong>Test Ride Gratis</strong>
                        <p>Coba motor pilihan Anda sebelum membeli</p>
                    </div>
                </div>
                <div class="auth-feature-item">
                    <span class="af-icon">💳</span>
                    <div>
                        <strong>Cicilan Fleksibel</strong>
                        <p>Kredit mulai 0% bunga dengan proses cepat</p>
                    </div>
                </div>
                <div class="auth-feature-item">
                    <span class="af-icon">🛡️</span>
                    <div>
                        <strong>Garansi Resmi 3 Tahun</strong>
                        <p>Semua unit bergaransi pabrik resmi</p>
                    </div>
                </div>
            </div>

            <div class="auth-brand-stats">
                <div class="auth-stat">
                    <strong>50+</strong>
                    <span>Unit Motor</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <strong>5+</strong>
                    <span>Brand Premium</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <strong>500+</strong>
                    <span>Pelanggan Puas</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL - FORM --}}
    <div class="auth-form-panel">
        <div class="auth-form-wrapper">
            <div class="auth-form-header">
                <h1>Selamat Datang Kembali 👋</h1>
                <p>Masuk untuk melacak booking dan pengajuan Anda.</p>
            </div>

            @if(session('error'))
                <div class="auth-alert auth-alert-danger">
                    <span>⚠️</span> {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="auth-alert auth-alert-danger">
                    <span>⚠️</span>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/login" method="POST" class="auth-form">
                @csrf

                <div class="auth-field">
                    <label for="email">
                        <span class="field-icon">✉️</span> Alamat Email
                    </label>
                    <input type="email" name="email" id="email"
                        class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}"
                        value="{{ old('email') }}" required autofocus
                        placeholder="nama@email.com">
                </div>

                <div class="auth-field">
                    <label for="password">
                        <span class="field-icon">🔑</span> Password
                    </label>
                    <div class="auth-input-wrap">
                        <input type="password" name="password" id="password"
                            class="auth-input" required placeholder="••••••••">
                        <button type="button" class="toggle-pass" onclick="togglePassword('password', this)" title="Tampilkan password">👁️</button>
                    </div>
                </div>

                <div class="auth-remember">
                    <label class="auth-checkbox-label">
                        <input type="checkbox" name="remember" id="remember">
                        <span class="auth-checkmark"></span>
                        Ingat Saya
                    </label>
                </div>

                <button type="submit" class="auth-submit-btn" id="loginBtn">
                    <span class="btn-text">🚀 Masuk ke Dashboard</span>
                    <span class="btn-loading" style="display:none;">⏳ Memuat...</span>
                </button>
            </form>

            {{-- ===== INTEGRATED DIRECT LOGIN PANEL ===== --}}
            <div class="demo-login-panel" style="margin-top:24px;">
                <div class="demo-panel-header">
                    <span class="demo-panel-dot"></span>
                    <span class="demo-panel-dot"></span>
                    <span class="demo-panel-dot"></span>
                    <p>⚡ Login Cepat Akses Sistem</p>
                </div>
                <div class="demo-role-cards">

                    {{-- Super Admin --}}
                    <button type="button" class="demo-role-card demo-superadmin"
                        onclick="fillDemo('superadmin@showroom.com', 'superadmin123')"
                        title="Login sebagai Pemilik Showroom">
                        <span class="demo-role-icon">👑</span>
                        <div class="demo-role-info">
                            <strong>Super Admin</strong>
                            <span>Pemilik Showroom (Kondisi Web)</span>
                            <code>superadmin@showroom.com</code>
                        </div>
                        <span class="demo-role-arrow">→</span>
                    </button>

                    {{-- Admin --}}
                    <button type="button" class="demo-role-card demo-admin"
                        onclick="fillDemo('admin@showroom.com', 'password123')"
                        title="Login sebagai Admin Showroom">
                        <span class="demo-role-icon">🛡️</span>
                        <div class="demo-role-info">
                            <strong>Admin</strong>
                            <span>Pengelola Showroom (Data Harian)</span>
                            <code>admin@showroom.com</code>
                        </div>
                        <span class="demo-role-arrow">→</span>
                    </button>

                    {{-- Customer --}}
                    <button type="button" class="demo-role-card demo-customer"
                        onclick="fillDemo('customer@demo.com', 'password123')"
                        title="Login sebagai Pelanggan">
                        <span class="demo-role-icon">🙋</span>
                        <div class="demo-role-info">
                            <strong>Pelanggan</strong>
                            <span>Pengguna Biasa</span>
                            <code>customer@demo.com</code>
                        </div>
                        <span class="demo-role-arrow">→</span>
                    </button>
                </div>
            </div>

            <style>
            .demo-login-panel {
                background: rgba(255,255,255,0.03);
                border: 1px solid rgba(255,255,255,0.08);
                border-radius: 16px;
                overflow: hidden;
            }
            .demo-panel-header {
                display: flex;
                align-items: center;
                gap: 8px;
                padding: 10px 16px;
                background: rgba(255,255,255,0.04);
                border-bottom: 1px solid rgba(255,255,255,0.06);
            }
            .demo-panel-dot {
                width: 9px; height: 9px;
                border-radius: 50%;
                background: rgba(255,255,255,0.15);
            }
            .demo-panel-header p {
                margin: 0;
                font-size: 12px;
                font-weight: 600;
                color: rgba(255,255,255,0.5);
                letter-spacing: 0.3px;
            }
            .demo-role-cards {
                padding: 12px;
                display: flex;
                flex-direction: column;
                gap: 8px;
            }
            .demo-role-card {
                display: flex;
                align-items: center;
                gap: 12px;
                width: 100%;
                padding: 12px 14px;
                border-radius: 12px;
                border: 1px solid transparent;
                cursor: pointer;
                text-align: left;
                transition: all 0.2s ease;
                background: rgba(255,255,255,0.04);
            }
            .demo-role-card:hover { transform: translateX(3px); }
            .demo-role-card:active { transform: scale(0.98); }
            .demo-role-card.demo-superadmin {
                border-color: rgba(239,68,68,0.2);
                background: rgba(239,68,68,0.06);
            }
            .demo-role-card.demo-superadmin:hover {
                border-color: rgba(239,68,68,0.5);
                background: rgba(239,68,68,0.12);
                box-shadow: 0 4px 16px rgba(239,68,68,0.15);
            }
            .demo-role-card.demo-admin {
                border-color: rgba(99,102,241,0.2);
                background: rgba(99,102,241,0.06);
            }
            .demo-role-card.demo-admin:hover {
                border-color: rgba(99,102,241,0.5);
                background: rgba(99,102,241,0.12);
                box-shadow: 0 4px 16px rgba(99,102,241,0.15);
            }
            .demo-role-card.demo-customer {
                border-color: rgba(34,197,94,0.2);
                background: rgba(34,197,94,0.06);
            }
            .demo-role-card.demo-customer:hover {
                border-color: rgba(34,197,94,0.5);
                background: rgba(34,197,94,0.12);
                box-shadow: 0 4px 16px rgba(34,197,94,0.15);
            }
            .demo-role-icon {
                font-size: 24px;
                flex-shrink: 0;
                width: 40px; height: 40px;
                display: flex; align-items: center; justify-content: center;
                border-radius: 10px;
                background: rgba(255,255,255,0.06);
            }
            .demo-superadmin .demo-role-icon { background: rgba(239,68,68,0.12); }
            .demo-admin .demo-role-icon     { background: rgba(99,102,241,0.12); }
            .demo-customer .demo-role-icon  { background: rgba(34,197,94,0.10); }
            .demo-role-info {
                flex: 1;
                display: flex;
                flex-direction: column;
                gap: 1px;
            }
            .demo-role-info strong {
                font-size: 13px;
                font-weight: 700;
                color: #f1f5f9;
            }
            .demo-superadmin .demo-role-info strong { color: #ef4444; }
            .demo-admin .demo-role-info strong      { color: #a5b4fc; }
            .demo-customer .demo-role-info strong   { color: #4ade80; }
            .demo-role-info span {
                font-size: 11px;
                color: #9ca3af;
            }
            .demo-role-info code {
                font-size: 10px;
                color: #64748b;
                font-family: 'Courier New', monospace;
                margin-top: 2px;
            }
            .demo-role-arrow {
                font-size: 16px;
                color: #334155;
                flex-shrink: 0;
                transition: transform 0.2s;
            }
            .demo-role-card:hover .demo-role-arrow { transform: translateX(3px); color: #94a3b8; }
            </style>

            <div class="auth-divider">
                <span>Belum punya akun?</span>
            </div>

            <a href="{{ route('register') }}" class="auth-secondary-btn">
                Daftar Gratis Sekarang →
            </a>

            <p class="auth-terms">
                Dengan masuk, Anda menyetujui <a href="#">Syarat &amp; Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> kami.
            </p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function togglePassword(fieldId, btn) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        btn.textContent = '🙈';
    } else {
        field.type = 'password';
        btn.textContent = '👁️';
    }
}

document.querySelector('.auth-form')?.addEventListener('submit', function() {
    const btn = document.getElementById('loginBtn');
    btn.querySelector('.btn-text').style.display = 'none';
    btn.querySelector('.btn-loading').style.display = 'inline';
    btn.disabled = true;
});

// Demo auto-fill function
function fillDemo(email, password) {
    const emailField    = document.getElementById('email');
    const passwordField = document.getElementById('password');
    const loginBtn      = document.getElementById('loginBtn');

    // Animate fill
    emailField.style.transition    = 'all 0.3s';
    passwordField.style.transition = 'all 0.3s';
    emailField.style.borderColor    = '#f5a623';
    passwordField.style.borderColor = '#f5a623';

    emailField.value    = email;
    passwordField.value = password;

    // Brief flash effect
    setTimeout(() => {
        emailField.style.borderColor    = '';
        passwordField.style.borderColor = '';
    }, 800);

    // Scroll to submit button and focus it
    loginBtn.scrollIntoView({ behavior: 'smooth', block: 'center' });
    loginBtn.style.transform = 'scale(1.03)';
    setTimeout(() => { loginBtn.style.transform = ''; }, 300);

    // Auto-submit after short delay
    setTimeout(() => {
        loginBtn.querySelector('.btn-text').style.display = 'none';
        loginBtn.querySelector('.btn-loading').style.display = 'inline';
        loginBtn.disabled = true;
        document.querySelector('.auth-form').submit();
    }, 600);
}
</script>
@endpush
