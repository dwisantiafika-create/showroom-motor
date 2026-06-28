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

            <div class="auth-divider">
                <span>Belum punya akun?</span>
            </div>

            <a href="{{ route('register') }}" class="auth-secondary-btn">
                Daftar Gratis Sekarang →
            </a>

            <p class="auth-terms">
                Dengan masuk, Anda menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> kami.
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
</script>
@endpush
