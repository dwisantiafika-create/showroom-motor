@extends('layouts.app')

@section('title', $motorcycle->brand . ' ' . $motorcycle->model . ' - Detail & Booking | Den Jaya Motor')

@section('content')
<section class="section detail-section">
    <div class="container">

        {{-- Breadcrumb --}}
        <nav class="detail-breadcrumb">
            <a href="{{ route('home') }}">Beranda</a>
            <span>›</span>
            <a href="{{ route('catalog') }}">Katalog</a>
            <span>›</span>
            <span>{{ $motorcycle->brand }} {{ $motorcycle->model }}</span>
        </nav>

        <div class="detail-layout">

            {{-- =================== LEFT: VISUAL + SPECS =================== --}}
            <div class="detail-visuals">

                {{-- Motor Image --}}
                <div class="detail-image-card">
                    @if($motorcycle->is_featured)
                    <div class="detail-featured-ribbon">⭐ Motor Unggulan</div>
                    @endif
                    <img src="{{ $motorcycle->image }}"
                         alt="{{ $motorcycle->brand }} {{ $motorcycle->model }}"
                         onerror="this.src='https://placehold.co/700x500/161b26/f97316?text={{ urlencode($motorcycle->model) }}'">
                    <div class="detail-image-overlay">
                        <span class="detail-category-badge">{{ $motorcycle->category }}</span>
                    </div>
                </div>

                {{-- Spec Table --}}
                <div class="specs-table-container">
                    <h3>🔧 Spesifikasi Teknis</h3>
                    <table class="specs-table">
                        <tr>
                            <th>Brand / Pabrikan</th>
                            <td>{{ $motorcycle->brand }}</td>
                        </tr>
                        <tr>
                            <th>Model Motor</th>
                            <td>{{ $motorcycle->model }}</td>
                        </tr>
                        <tr>
                            <th>Kategori</th>
                            <td><span class="spec-badge">{{ $motorcycle->category }}</span></td>
                        </tr>
                        <tr>
                            <th>Kapasitas Mesin</th>
                            <td><strong style="color:var(--primary)">{{ $motorcycle->engine_cc }} CC</strong></td>
                        </tr>
                        <tr>
                            <th>Transmisi</th>
                            <td>{{ $motorcycle->transmission }}</td>
                        </tr>
                        <tr>
                            <th>Tenaga Maksimal</th>
                            <td>{{ $motorcycle->power }}</td>
                        </tr>
                    </table>
                </div>

                {{-- Quick Info Boxes --}}
                <div class="detail-quick-info">
                    <div class="quick-info-box">
                        <span>🛡️</span>
                        <div>
                            <strong>Garansi Resmi</strong>
                            <p>3 Tahun dari Pabrikan</p>
                        </div>
                    </div>
                    <div class="quick-info-box">
                        <span>🚚</span>
                        <div>
                            <strong>Pengiriman</strong>
                            <p>Ke seluruh Pekanbaru</p>
                        </div>
                    </div>
                    <div class="quick-info-box">
                        <span>💳</span>
                        <div>
                            <strong>Kredit Tersedia</strong>
                            <p>Tenor hingga 60 bulan</p>
                        </div>
                    </div>
                </div>

                <a href="{{ route('catalog') }}" class="btn-back" style="margin-top:8px;">← Kembali ke Katalog</a>
            </div>

            {{-- =================== RIGHT: DETAIL + BOOKING FORM =================== --}}
            <div class="detail-info">

                {{-- Header Card --}}
                <div class="detail-header-card">
                    <div class="detail-header-top">
                        <span class="detail-category">{{ $motorcycle->category }}</span>
                        @if($motorcycle->is_featured)
                        <span class="featured-label">⭐ Unggulan</span>
                        @endif
                    </div>
                    <h1 class="detail-title">{{ $motorcycle->brand }} {{ $motorcycle->model }}</h1>
                    <div class="detail-price-block">
                        <span class="detail-price-label">Harga OTR Pekanbaru</span>
                        <div class="detail-price">Rp {{ number_format($motorcycle->price, 0, ',', '.') }}</div>
                        <span class="detail-price-sub">*Harga dapat berubah sewaktu-waktu. Hubungi sales kami untuk info terkini.</span>
                    </div>
                    {{-- Cicilan estimasi --}}
                    <div class="detail-cicilan-est">
                        <span class="cicilan-label">Estimasi Cicilan Kredit:</span>
                        <div class="cicilan-options">
                            <div class="cicilan-opt">
                                <span>12 bln</span>
                                <strong>Rp {{ number_format(round($motorcycle->price * 1.1 / 12), 0, ',', '.') }}/bln</strong>
                            </div>
                            <div class="cicilan-opt">
                                <span>24 bln</span>
                                <strong>Rp {{ number_format(round($motorcycle->price * 1.2 / 24), 0, ',', '.') }}/bln</strong>
                            </div>
                            <div class="cicilan-opt">
                                <span>36 bln</span>
                                <strong>Rp {{ number_format(round($motorcycle->price * 1.3 / 36), 0, ',', '.') }}/bln</strong>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Description --}}
                @if($motorcycle->description)
                <div class="detail-description">
                    <h3>📝 Deskripsi</h3>
                    <p>{{ $motorcycle->description }}</p>
                </div>
                @endif

                {{-- =================== BOOKING FORM =================== --}}
                <div class="booking-card" id="booking-form">
                    <div class="booking-card-header">
                        <h3>📋 Formulir Pengajuan</h3>
                        <p class="booking-intro">Tertarik? Ajukan test ride gratis, pemesanan, atau konsultasi kredit sekarang!</p>
                    </div>

                    {{-- Flash Success --}}
                    @if(session('booking_success'))
                    <div class="booking-success-banner">
                        <span>🎉</span>
                        <div>
                            <strong>Pengajuan Berhasil!</strong>
                            <p>Tim sales kami akan segera menghubungi Anda via WhatsApp/Telepon.</p>
                        </div>
                    </div>
                    @endif

                    {{-- Validation Errors --}}
                    @if ($errors->any())
                    <div class="alert alert-danger">
                        <strong>⚠️ Mohon periksa kembali:</strong>
                        <ul style="margin-top:8px;padding-left:20px;">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    @endif

                    {{-- Guest prompt to login --}}
                    @guest
                    <div class="booking-login-prompt">
                        <span>🔐</span>
                        <div>
                            <strong>Punya akun? Login untuk tracking booking lebih mudah!</strong>
                            <p>
                                <a href="{{ route('login') }}" class="text-primary">Masuk sekarang</a> atau
                                <a href="{{ route('register') }}" class="text-primary">Daftar gratis</a> untuk melacak status pengajuan Anda.
                            </p>
                        </div>
                    </div>
                    @endguest

                    <form action="{{ route('inquiry.store') }}" method="POST" class="booking-form" id="inquiryForm">
                        @csrf
                        <input type="hidden" name="motorcycle_id" value="{{ $motorcycle->id }}">

                        {{-- Type Selector --}}
                        <div class="form-group">
                            <label>Pilih Jenis Layanan</label>
                            <div class="type-selector-grid">
                                <label class="type-radio-label" id="lbl-purchase">
                                    <input type="radio" name="type" value="purchase" {{ old('type','purchase')==='purchase'?'checked':'' }} onchange="switchType('purchase')">
                                    <span class="type-custom-box">
                                        <span class="type-icon">🛍️</span>
                                        <span class="type-name">Beli Tunai</span>
                                        <span class="type-desc">Bayar langsung di showroom</span>
                                    </span>
                                </label>
                                <label class="type-radio-label" id="lbl-test-ride">
                                    <input type="radio" name="type" value="test-ride" {{ old('type')==='test-ride'?'checked':'' }} onchange="switchType('test-ride')">
                                    <span class="type-custom-box">
                                        <span class="type-icon">🏍️</span>
                                        <span class="type-name">Test Ride</span>
                                        <span class="type-desc">Coba dulu, gratis!</span>
                                    </span>
                                </label>
                                <label class="type-radio-label" id="lbl-loan">
                                    <input type="radio" name="type" value="loan" {{ old('type')==='loan'?'checked':'' }} onchange="switchType('loan')">
                                    <span class="type-custom-box">
                                        <span class="type-icon">🏦</span>
                                        <span class="type-name">Kredit / KPM</span>
                                        <span class="type-desc">Cicilan ringan fleksibel</span>
                                    </span>
                                </label>
                                <label class="type-radio-label" id="lbl-transfer">
                                    <input type="radio" name="type" value="transfer" {{ old('type')==='transfer'?'checked':'' }} onchange="switchType('transfer')">
                                    <span class="type-custom-box">
                                        <span class="type-icon">🔄</span>
                                        <span class="type-name">Transfer Bank</span>
                                        <span class="type-desc">Bayar via rekening kami</span>
                                    </span>
                                </label>
                            </div>

                        </div>

                        {{-- Personal Info --}}
                        <div class="booking-form-grid">
                            <div class="form-group">
                                <label for="name">Nama Lengkap <span class="required">*</span></label>
                                <input type="text" name="name" id="name" required
                                       placeholder="Contoh: Budi Santoso"
                                       class="form-control"
                                       value="{{ old('name', Auth::check() ? Auth::user()->name : '') }}">
                            </div>
                            <div class="form-group">
                                <label for="phone">Nomor WhatsApp <span class="required">*</span></label>
                                <input type="text" name="phone" id="phone" required
                                       placeholder="Contoh: 08123456789"
                                       class="form-control"
                                       value="{{ old('phone', Auth::check() ? Auth::user()->phone : '') }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Alamat Email <span class="required">*</span></label>
                            <input type="email" name="email" id="email" required
                                   placeholder="Contoh: budi@email.com"
                                   class="form-control"
                                   value="{{ old('email', Auth::check() ? Auth::user()->email : '') }}">
                        </div>

                        {{-- Test Ride Date --}}
                        <div class="form-group" id="dateGroup" style="display:none">
                            <label for="preferred_date">📅 Tanggal Rencana Test Ride <span class="required">*</span></label>
                            <input type="date" name="preferred_date" id="preferred_date"
                                   class="form-control"
                                   min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                   value="{{ old('preferred_date') }}">
                            <small style="color:var(--text-muted);font-size:12px;margin-top:4px;display:block;">
                                📍 Showroom buka Senin–Sabtu, 08.00–17.00 WIB
                            </small>
                        </div>

                        {{-- KPM fields (shown for loan) --}}
                        <div id="loanFields" style="display:none">
                            <div class="loan-info-box">
                                <span>💡</span>
                                <p>Konsultan kredit kami akan menjelaskan detail simulasi cicilan, DP, dan tenor yang tersedia saat dihubungi.</p>
                            </div>
                        </div>

                        {{-- Transfer fields (shown for transfer) --}}
                        <div id="transferFields" style="display:none">
                            <div class="loan-info-box" style="border-color: rgba(239,68,68,0.4); background: rgba(239,68,68,0.08);">
                                <span>🏦</span>
                                <div>
                                    <p style="font-weight:600; margin-bottom:8px;">Info Rekening Den Jaya Motor:</p>
                                    <div style="display:grid; gap:6px; font-size:13px;">
                                        <div style="display:flex; gap:8px;">
                                            <span style="color:var(--text-muted); min-width:80px;">Bank</span>
                                            <strong>BCA / Mandiri / BNI</strong>
                                        </div>
                                        <div style="display:flex; gap:8px;">
                                            <span style="color:var(--text-muted); min-width:80px;">No. Rek</span>
                                            <strong style="color:#fca5a5; letter-spacing:1px;">1234-5678-9012</strong>
                                        </div>
                                        <div style="display:flex; gap:8px;">
                                            <span style="color:var(--text-muted); min-width:80px;">Atas Nama</span>
                                            <strong>Den Jaya Motor</strong>
                                        </div>
                                    </div>
                                    <p style="margin-top:10px; font-size:12px; color:var(--text-muted);">Setelah transfer, kirim bukti pembayaran via WhatsApp. Tim kami akan konfirmasi dalam 1×24 jam.</p>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="message">Pesan / Pertanyaan (Opsional)</label>
                            <textarea name="message" id="message" rows="3"
                                      placeholder="Contoh: Apakah tersedia warna merah? Ada promo DP ringan?"
                                      class="form-control">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit" class="btn btn-primary w-full btn-glow booking-submit-btn" id="submitBtn">
                            <span id="submitIcon">📨</span>
                            <span id="submitText">Kirim Pengajuan Sekarang</span>
                        </button>

                        {{-- WhatsApp Alternative --}}
                        <div style="text-align:center; margin-top:12px;">
                            <span style="font-size:12px; color:var(--text-muted);">atau langsung chat</span>
                        </div>
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan ' . $motorcycle->brand . ' ' . $motorcycle->model . ' (Rp ' . number_format($motorcycle->price, 0, ',', '.') . '). Bisa minta info lebih lanjut?') }}"
                           target="_blank"
                           class="btn w-full"
                           style="background:#25D366; color:#fff; display:flex; align-items:center; justify-content:center; gap:8px;
                                  border-radius:12px; padding:14px; font-weight:600; font-size:14px;
                                  text-decoration:none; transition:all 0.25s ease; box-shadow:0 4px 16px rgba(37,211,102,0.35);"
                           onmouseover="this.style.transform='translateY(-2px)'; this.style.boxShadow='0 8px 24px rgba(37,211,102,0.5)'"
                           onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 16px rgba(37,211,102,0.35)'">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
                            </svg>
                            Chat WhatsApp Sekarang
                        </a>

                        <p class="booking-privacy">
                            🔒 Data Anda aman. Kami tidak akan membagikan informasi Anda kepada pihak lain.
                        </p>
                    </form>
                </div>
            </div>
        </div>

        {{-- =================== RELATED MOTOR =================== --}}
        @if(!$related->isEmpty())
        <div class="related-section">
            <h2 class="section-title">Motor Lainnya yang Serupa</h2>
            <div class="motor-grid">
                @foreach($related as $m)
                <div class="motor-card">
                    <div class="motor-card-image">
                        <img src="{{ $m->image }}" alt="{{ $m->brand }} {{ $m->model }}"
                             loading="lazy"
                             onerror="this.src='https://placehold.co/600x400/161b26/f97316?text={{ urlencode($m->model) }}'">
                        <span class="motor-card-badge">{{ $m->category }}</span>
                    </div>
                    <div class="motor-card-info">
                        <span class="motor-card-brand">{{ $m->brand }}</span>
                        <h3 class="motor-card-title">{{ $m->model }}</h3>
                        <div class="motor-card-specs">
                            <span>⚙️ {{ $m->engine_cc }} CC</span>
                            <span>⚡ {{ $m->transmission }}</span>
                        </div>
                        <div class="motor-card-footer">
                            <span class="motor-card-price">Rp {{ number_format($m->price, 0, ',', '.') }}</span>
                            <a href="{{ route('detail', $m->id) }}" class="btn btn-sm btn-primary">Detail →</a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

    </div>
</section>

{{-- Floating WhatsApp Button --}}
<a href="https://wa.me/6281234567890?text={{ urlencode('Halo, saya tertarik dengan ' . $motorcycle->brand . ' ' . $motorcycle->model . '. Bisa minta info lebih lanjut?') }}"
   target="_blank"
   title="Chat WhatsApp"
   style="position:fixed; bottom:28px; right:28px; z-index:9999;
          width:58px; height:58px; border-radius:50%;
          background:#25D366; color:#fff;
          display:flex; align-items:center; justify-content:center;
          box-shadow:0 4px 20px rgba(37,211,102,0.5);
          transition:all 0.3s ease; text-decoration:none;"
   onmouseover="this.style.transform='scale(1.1)'; this.style.boxShadow='0 8px 30px rgba(37,211,102,0.7)'"
   onmouseout="this.style.transform=''; this.style.boxShadow='0 4px 20px rgba(37,211,102,0.5)'">
    <svg width="28" height="28" viewBox="0 0 24 24" fill="white">
        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/>
    </svg>
</a>


@push('scripts')
<script>
function switchType(type) {
    const dateGroup = document.getElementById('dateGroup');
    const loanFields = document.getElementById('loanFields');
    const transferFields = document.getElementById('transferFields');
    const dateInput = document.getElementById('preferred_date');
    const submitText = document.getElementById('submitText');
    const submitIcon = document.getElementById('submitIcon');

    // Reset semua
    dateGroup.style.display = 'none';
    loanFields.style.display = 'none';
    transferFields.style.display = 'none';
    dateInput.removeAttribute('required');
    dateInput.value = '';

    if(type === 'test-ride') {
        dateGroup.style.display = 'block';
        dateInput.setAttribute('required', 'required');
        submitText.textContent = 'Booking Test Ride Sekarang';
        submitIcon.textContent = '🏍️';
    } else if(type === 'loan') {
        loanFields.style.display = 'block';
        submitText.textContent = 'Ajukan Kredit Sekarang';
        submitIcon.textContent = '🏦';
    } else if(type === 'transfer') {
        transferFields.style.display = 'block';
        submitText.textContent = 'Pesan via Transfer Bank';
        submitIcon.textContent = '🔄';
    } else {
        submitText.textContent = 'Pesan Motor Sekarang';
        submitIcon.textContent = '🛍️';
    }
}

// Restore state on page load (for validation errors)
document.addEventListener('DOMContentLoaded', () => {
    const checkedType = document.querySelector('input[name="type"]:checked');
    if(checkedType) switchType(checkedType.value);

    // Submit button loading state
    document.getElementById('inquiryForm').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.disabled = true;
        btn.innerHTML = '⏳ Mengirim...';
    });
});
</script>
@endpush
