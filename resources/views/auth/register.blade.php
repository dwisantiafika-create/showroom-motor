@extends('layouts.app')

@section('title', 'Daftar Akun - Den Jaya Motor')
@section('meta_description', 'Buat akun gratis di Den Jaya Motor Pekanbaru untuk booking test ride dan pemesanan motor impian Anda.')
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
            <div class="auth-brand-logo">🚀</div>
            <h2 class="auth-brand-title">DEN JAYA <span>MOTOR</span></h2>
            <p class="auth-brand-tagline">Bergabung & Wujudkan Motor Impian Anda</p>

            <div class="auth-brand-features">
                <div class="auth-feature-item">
                    <span class="af-icon">📋</span>
                    <div>
                        <strong>Lacak Pengajuan</strong>
                        <p>Pantau status booking & pemesanan secara real-time</p>
                    </div>
                </div>
                <div class="auth-feature-item">
                    <span class="af-icon">🔔</span>
                    <div>
                        <strong>Notifikasi Langsung</strong>
                        <p>Dapatkan update status langsung via WhatsApp</p>
                    </div>
                </div>
                <div class="auth-feature-item">
                    <span class="af-icon">⚡</span>
                    <div>
                        <strong>Proses Cepat</strong>
                        <p>Booking test ride hanya 3 langkah mudah</p>
                    </div>
                </div>
            </div>

            <div class="auth-brand-stats">
                <div class="auth-stat">
                    <strong>Gratis</strong>
                    <span>Daftar Akun</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <strong>Instan</strong>
                    <span>Booking Online</span>
                </div>
                <div class="auth-stat-divider"></div>
                <div class="auth-stat">
                    <strong>24/7</strong>
                    <span>Akses Dashboard</span>
                </div>
            </div>
        </div>
    </div>

    {{-- RIGHT PANEL - FORM --}}
    <div class="auth-form-panel">
        <div class="auth-form-wrapper">
            <div class="auth-form-header">
                <h1>Buat Akun Baru ✨</h1>
                <p>Daftar gratis dan mulai perjalanan motor impian Anda.</p>
            </div>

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

            <form action="/register" method="POST" class="auth-form" id="registerForm">
                @csrf

                <div class="auth-field">
                    <label for="name">
                        <span class="field-icon">👤</span> Nama Lengkap <span class="required">*</span>
                    </label>
                    <input type="text" name="name" id="name"
                        class="auth-input {{ $errors->has('name') ? 'has-error' : '' }}"
                        value="{{ old('name') }}" required autofocus
                        placeholder="Contoh: Budi Santoso">
                </div>

                <div class="auth-field">
                    <label for="email">
                        <span class="field-icon">✉️</span> Alamat Email <span class="required">*</span>
                    </label>
                    <input type="email" name="email" id="email"
                        class="auth-input {{ $errors->has('email') ? 'has-error' : '' }}"
                        value="{{ old('email') }}" required
                        placeholder="budi@email.com">
                </div>

                <div class="auth-field">
                    <label for="phone">
                        <span class="field-icon">📱</span> Nomor Telepon/WhatsApp <span class="required">*</span>
                    </label>
                    <input type="text" name="phone" id="phone"
                        class="auth-input {{ $errors->has('phone') ? 'has-error' : '' }}"
                        value="{{ old('phone') }}" required
                        placeholder="081234567890">
                </div>

                <div class="auth-form-row">
                    <div class="auth-field">
                        <label for="password">
                            <span class="field-icon">🔑</span> Password <span class="required">*</span>
                        </label>
                        <div class="auth-input-wrap">
                            <input type="password" name="password" id="password"
                                class="auth-input" required placeholder="Min. 8 karakter">
                            <button type="button" class="toggle-pass" onclick="togglePassword('password', this)" title="Tampilkan">👁️</button>
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password_confirmation">
                            <span class="field-icon">🔐</span> Konfirmasi Password <span class="required">*</span>
                        </label>
                        <div class="auth-input-wrap">
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                class="auth-input" required placeholder="Ulangi password">
                            <button type="button" class="toggle-pass" onclick="togglePassword('password_confirmation', this)" title="Tampilkan">👁️</button>
                        </div>
                    </div>
                </div>

                <div class="auth-strength-bar" id="strengthBar">
                    <div class="strength-fill" id="strengthFill"></div>
                </div>
                <p class="strength-text" id="strengthText"></p>

                <button type="submit" class="auth-submit-btn" id="registerBtn">
                    <span class="btn-text">🎉 Daftar Sekarang - GRATIS</span>
                    <span class="btn-loading" style="display:none;">⏳ Membuat Akun...</span>
                </button>
            </form>

            <div class="auth-divider">
                <span>Sudah punya akun?</span>
            </div>

            <a href="{{ route('login') }}" class="auth-secondary-btn">
                Masuk ke Akun Anda →
            </a>

            <p class="auth-terms">
                Dengan mendaftar, Anda menyetujui <a href="#">Syarat & Ketentuan</a> dan <a href="#">Kebijakan Privasi</a> kami.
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

// Password strength
document.getElementById('password')?.addEventListener('input', function() {
    const pass = this.value;
    const fill = document.getElementById('strengthFill');
    const text = document.getElementById('strengthText');
    let strength = 0;
    if (pass.length >= 8) strength++;
    if (/[A-Z]/.test(pass)) strength++;
    if (/[0-9]/.test(pass)) strength++;
    if (/[^A-Za-z0-9]/.test(pass)) strength++;

    const levels = ['', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
    const colors = ['', '#ef4444', '#f59e0b', '#10b981', '#6366f1'];
    const widths = ['0%', '25%', '50%', '75%', '100%'];

    fill.style.width = widths[strength];
    fill.style.background = colors[strength];
    text.textContent = strength > 0 ? `Kekuatan: ${levels[strength]}` : '';
    text.style.color = colors[strength];
});

document.getElementById('registerForm')?.addEventListener('submit', function() {
    const btn = document.getElementById('registerBtn');
    btn.querySelector('.btn-text').style.display = 'none';
    btn.querySelector('.btn-loading').style.display = 'inline';
    btn.disabled = true;
});
</script>
@endpush
