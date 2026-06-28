@extends('layouts.app')

@section('title', 'Profil Saya - Den Jaya Motor')
@section('meta_description', 'Kelola informasi profil dan keamanan akun Den Jaya Motor Anda.')

@section('content')
<div class="cust-dash-wrap">

    {{-- HERO HEADER --}}
    <div class="cust-hero-header">
        <div class="cust-hero-bg">
            <div class="cust-hero-particle ch1"></div>
            <div class="cust-hero-particle ch2"></div>
        </div>
        <div class="cust-hero-inner">
            <div class="cust-hero-left">
                <div class="cust-avatar">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <div class="cust-hero-text">
                    <p class="cust-hero-greet">Pengaturan Akun ⚙️</p>
                    <h1 class="cust-hero-name">{{ $user->name }}</h1>
                    <span class="cust-member-badge">✉️ {{ $user->email }}</span>
                </div>
            </div>
            <div class="cust-hero-right">
                <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary cust-profile-btn">
                    ← Kembali ke Dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- ALERT MESSAGES --}}
    @if(session('success'))
        <div class="cust-alert cust-alert-success">
            <span>✅</span>
            <div>
                <strong>Berhasil!</strong>
                <p>{{ session('success') }}</p>
            </div>
        </div>
    @endif
    @if($errors->any())
        <div class="cust-alert cust-alert-danger">
            <span>⚠️</span>
            <div>
                <strong>Terdapat Kesalahan:</strong>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif

    {{-- PROFILE GRID --}}
    <div class="cust-profile-grid">

        {{-- LEFT: Account Info + Profile Form --}}
        <div class="cust-profile-left">

            {{-- Account Summary Card --}}
            <div class="cust-section-card cust-account-summary">
                <div class="cust-account-avatar-big">
                    {{ strtoupper(substr($user->name, 0, 1)) }}
                </div>
                <h3>{{ $user->name }}</h3>
                <p class="cust-acc-email">{{ $user->email }}</p>
                @if($user->phone)
                    <p class="cust-acc-phone">📱 {{ $user->phone }}</p>
                @endif
                <span class="cust-acc-role">👤 Pelanggan</span>
                <div class="cust-acc-joined">
                    <span>📅 Bergabung:</span>
                    <strong>{{ $user->created_at->format('d M Y') }}</strong>
                </div>
            </div>

            {{-- Update Profile Form --}}
            <div class="cust-section-card">
                <div class="cust-section-header">
                    <div class="cust-section-title-wrap">
                        <span class="cust-section-icon">👤</span>
                        <h2>Informasi Pribadi</h2>
                    </div>
                </div>
                <div class="cust-section-body">
                    <form action="{{ route('customer.profile.update') }}" method="POST" class="cust-profile-form">
                        @csrf

                        <div class="cust-form-field">
                            <label for="name">Nama Lengkap <span class="required">*</span></label>
                            <input type="text" id="name" name="name"
                                value="{{ old('name', $user->name) }}"
                                required class="cust-input"
                                placeholder="Nama lengkap Anda">
                        </div>

                        <div class="cust-form-field">
                            <label for="email">Alamat Email</label>
                            <input type="email" id="email" name="email"
                                value="{{ $user->email }}"
                                disabled class="cust-input cust-input-disabled">
                            <small class="cust-field-hint">📌 Email tidak dapat diubah setelah terdaftar.</small>
                        </div>

                        <div class="cust-form-field">
                            <label for="phone">Nomor Telepon / WhatsApp <span class="required">*</span></label>
                            <input type="text" id="phone" name="phone"
                                value="{{ old('phone', $user->phone) }}"
                                placeholder="081234567890" class="cust-input">
                            <small class="cust-field-hint">📱 Nomor ini digunakan sales untuk menghubungi Anda.</small>
                        </div>

                        <div class="cust-form-field">
                            <label for="address">Alamat Lengkap</label>
                            <textarea id="address" name="address" rows="4"
                                placeholder="Masukkan alamat lengkap Anda..."
                                class="cust-input cust-textarea">{{ old('address', $user->address) }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-full" style="margin-top: 8px;">
                            💾 Simpan Perubahan Profil
                        </button>
                    </form>
                </div>
            </div>
        </div>

        {{-- RIGHT: Password + Tips --}}
        <div class="cust-profile-right">

            {{-- Change Password --}}
            <div class="cust-section-card">
                <div class="cust-section-header">
                    <div class="cust-section-title-wrap">
                        <span class="cust-section-icon">🔐</span>
                        <h2>Keamanan Akun</h2>
                    </div>
                </div>
                <div class="cust-section-body">
                    <p class="cust-section-desc">Ubah password secara berkala untuk menjaga keamanan akun Anda.</p>

                    <form action="{{ route('customer.profile.password') }}" method="POST" class="cust-profile-form">
                        @csrf

                        <div class="cust-form-field">
                            <label for="current_password">Password Saat Ini <span class="required">*</span></label>
                            <div class="cust-input-wrap">
                                <input type="password" id="current_password" name="current_password"
                                    required class="cust-input" placeholder="••••••••">
                                <button type="button" class="cust-pass-toggle"
                                    onclick="togglePass('current_password', this)">👁️</button>
                            </div>
                        </div>

                        <div class="cust-form-field">
                            <label for="new_password">Password Baru <span class="required">*</span></label>
                            <div class="cust-input-wrap">
                                <input type="password" id="new_password" name="password"
                                    required class="cust-input" placeholder="Minimal 8 karakter">
                                <button type="button" class="cust-pass-toggle"
                                    onclick="togglePass('new_password', this)">👁️</button>
                            </div>
                            <div class="cust-strength-bar">
                                <div class="cust-strength-fill" id="passStrengthFill"></div>
                            </div>
                            <p class="cust-strength-text" id="passStrengthText"></p>
                        </div>

                        <div class="cust-form-field">
                            <label for="password_confirmation">Konfirmasi Password <span class="required">*</span></label>
                            <div class="cust-input-wrap">
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    required class="cust-input" placeholder="••••••••">
                                <button type="button" class="cust-pass-toggle"
                                    onclick="togglePass('password_confirmation', this)">👁️</button>
                            </div>
                        </div>

                        <button type="submit" class="btn w-full" style="margin-top: 8px; background: rgba(239,68,68,0.1); border: 1px solid rgba(239,68,68,0.3); color: #f87171;">
                            🔒 Perbarui Password
                        </button>
                    </form>
                </div>
            </div>

            {{-- Tips Card --}}
            <div class="cust-tips-card">
                <h4>💡 Tips Keamanan Akun</h4>
                <ul class="cust-tips-list">
                    <li>🔑 Gunakan password minimal 8 karakter</li>
                    <li>🔠 Kombinasikan huruf besar, angka & simbol</li>
                    <li>🚫 Jangan bagikan password ke siapapun</li>
                    <li>📱 Pastikan nomor WA selalu aktif</li>
                    <li>🔄 Ganti password setiap 3 bulan sekali</li>
                </ul>
            </div>

            {{-- Contact Support --}}
            <div class="cust-support-card">
                <span class="cust-support-icon">🎧</span>
                <div>
                    <h4>Butuh Bantuan?</h4>
                    <p>Hubungi customer service kami</p>
                    <a href="https://wa.me/6281234567890" target="_blank" class="btn btn-primary btn-sm" style="margin-top: 12px;">
                        💬 Chat WhatsApp
                    </a>
                </div>
            </div>

        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function togglePass(fieldId, btn) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        btn.textContent = '🙈';
    } else {
        field.type = 'password';
        btn.textContent = '👁️';
    }
}

document.getElementById('new_password')?.addEventListener('input', function() {
    const pass = this.value;
    const fill = document.getElementById('passStrengthFill');
    const text = document.getElementById('passStrengthText');
    let strength = 0;
    if (pass.length >= 8) strength++;
    if (/[A-Z]/.test(pass)) strength++;
    if (/[0-9]/.test(pass)) strength++;
    if (/[^A-Za-z0-9]/.test(pass)) strength++;
    const levels = ['', 'Lemah', 'Sedang', 'Kuat', 'Sangat Kuat'];
    const colors = ['', '#ef4444', '#f59e0b', '#10b981', '#6366f1'];
    fill.style.width = `${strength * 25}%`;
    fill.style.background = colors[strength];
    text.textContent = strength > 0 ? `Kekuatan: ${levels[strength]}` : '';
    text.style.color = colors[strength];
});
</script>
@endpush
