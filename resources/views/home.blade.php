@extends('layouts.app')

@section('title', 'Den Jaya Motor - Showroom Motor Premium Pekanbaru')

@section('content')

{{-- ===================== HERO SECTION ===================== --}}
<section class="hero-section">
    {{-- Background Elements --}}
    <div class="hero-bg">
        <div class="hero-orb hero-orb-1"></div>
        <div class="hero-orb hero-orb-2"></div>
        <div class="hero-orb hero-orb-3"></div>
        <div class="hero-grid-overlay"></div>
    </div>

    <div class="hero-inner container">
        {{-- Left: Text Content --}}
        <div class="hero-text">
            <span class="hero-pill">🔥 #1 Showroom Motor Premium di Pekanbaru</span>
            <h1 class="hero-title">
                Wujudkan<br>
                Motor <span class="hero-title-accent">Impian</span><br>
                Anda Hari Ini
            </h1>
            <p class="hero-desc">Den Jaya Motor menghadirkan koleksi motor eksklusif — dari Ducati Superbike, Kawasaki Ninja, Honda CB hingga Yamaha R-Series. Booking test ride atau pemesanan langsung dari website!</p>
            <div class="hero-feat-row">
                <span class="hero-feat-pill">✅ Test Ride Gratis</span>
                <span class="hero-feat-pill">💳 Cicilan Ringan</span>
                <span class="hero-feat-pill">🛡️ Garansi Resmi 3 Tahun</span>
            </div>
            <div class="hero-cta-row">
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-glow">🏍️ Lihat Katalog Motor</a>
                <a href="#cara-booking" class="btn btn-outline-hero">Cara Booking →</a>
            </div>
        </div>

        {{-- Right: Stats + Showcase --}}
        <div class="hero-right">
            {{-- Stats Row --}}
            <div class="hero-stats-row">
                <div class="hero-stat-box">
                    <span class="hero-stat-n">{{ $totalMotors ?? '10+' }}</span>
                    <span class="hero-stat-l">Motor Tersedia</span>
                </div>
                <div class="hero-stat-sep"></div>
                <div class="hero-stat-box">
                    <span class="hero-stat-n">5+</span>
                    <span class="hero-stat-l">Brand Premium</span>
                </div>
                <div class="hero-stat-sep"></div>
                <div class="hero-stat-box">
                    <span class="hero-stat-n">100%</span>
                    <span class="hero-stat-l">Garansi Resmi</span>
                </div>
            </div>

            {{-- Featured Motor Showcase --}}
            <div class="hero-showcase">
                <span class="showcase-label">🔥 PALING DIMINATI</span>
                <div class="showcase-motor-img">
                    <img src="/images/panigale.jpg" alt="Ducati Panigale V4" onerror="this.style.display='none'">
                    <div class="showcase-img-glow"></div>
                </div>
                @if(isset($featuredHero))
                <div class="showcase-info">
                    <h3>{{ $featuredHero->brand }} {{ $featuredHero->model }}</h3>
                    <p class="showcase-price">Rp {{ number_format($featuredHero->price, 0, ',', '.') }}</p>
                    <div class="showcase-specs-row">
                        <span class="showcase-spec">⚡ {{ $featuredHero->engine_cc }} CC</span>
                        <span class="showcase-spec">⚙️ {{ $featuredHero->transmission }}</span>
                    </div>
                    <a href="{{ route('detail', $featuredHero->id) }}" class="btn btn-primary btn-sm">Lihat Detail & Booking →</a>
                </div>
                @else
                <div class="showcase-info">
                    <h3>Ducati Panigale V4</h3>
                    <p class="showcase-price">Rp 850.000.000</p>
                    <div class="showcase-specs-row">
                        <span class="showcase-spec">⚡ 1103 CC</span>
                        <span class="showcase-spec">🔥 215 HP</span>
                    </div>
                    <a href="{{ route('catalog') }}" class="btn btn-primary btn-sm">Lihat Detail & Booking →</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- ===================== STATS BAR ===================== --}}
<div class="stats-bar-section">
    <div class="container">
        <div class="stats-bar">
            <div class="stats-bar-item">
                <span class="stats-bar-icon">🏆</span>
                <div>
                    <strong>10+ Tahun</strong>
                    <span>Pengalaman di Industri</span>
                </div>
            </div>
            <div class="stats-bar-divider"></div>
            <div class="stats-bar-item">
                <span class="stats-bar-icon">🏍️</span>
                <div>
                    <strong>500+ Unit</strong>
                    <span>Terjual ke Pelanggan</span>
                </div>
            </div>
            <div class="stats-bar-divider"></div>
            <div class="stats-bar-item">
                <span class="stats-bar-icon">⭐</span>
                <div>
                    <strong>4.8/5 Rating</strong>
                    <span>Kepuasan Pelanggan</span>
                </div>
            </div>
            <div class="stats-bar-divider"></div>
            <div class="stats-bar-item">
                <span class="stats-bar-icon">🛡️</span>
                <div>
                    <strong>3 Tahun</strong>
                    <span>Garansi Resmi Pabrikan</span>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== FEATURED MOTORCYCLES ===================== --}}
<section class="section featured-section" id="featured">
    <div class="container">
        <div class="section-header-row">
            <div>
                <span class="section-eyebrow">⭐ Koleksi Pilihan</span>
                <h2 class="section-title">Motor Unggulan</h2>
                <p class="section-subtitle" style="margin:0">Koleksi motor performa terbaik pilihan kurator kami.</p>
            </div>
            <a href="{{ route('catalog') }}" class="btn-link">Lihat Semua Motor →</a>
        </div>
        <div class="motor-grid">
            @foreach($featured as $motor)
            <div class="motor-card anim-card">
                <div class="motor-card-image">
                    <img src="{{ $motor->image }}" alt="{{ $motor->brand }} {{ $motor->model }}"
                         onerror="this.src='https://placehold.co/600x400/161b26/f97316?text={{ urlencode($motor->model) }}'">
                    <span class="motor-card-badge">{{ $motor->category }}</span>
                    <span class="motor-featured-star">⭐ Unggulan</span>
                    <div class="motor-card-overlay">
                        <a href="{{ route('detail', $motor->id) }}" class="btn btn-primary btn-sm">Lihat Detail →</a>
                    </div>
                </div>
                <div class="motor-card-info">
                    <span class="motor-card-brand">{{ $motor->brand }}</span>
                    <h3 class="motor-card-title">{{ $motor->model }}</h3>
                    <div class="motor-card-specs">
                        <span>⚙️ {{ $motor->engine_cc }} CC</span>
                        <span>⚡ {{ $motor->transmission }}</span>
                        <span>💪 {{ $motor->power }}</span>
                    </div>
                    <div class="motor-card-footer">
                        <span class="motor-card-price">Rp {{ number_format($motor->price, 0, ',', '.') }}</span>
                        <a href="{{ route('detail', $motor->id) }}" class="btn btn-sm btn-primary">Detail</a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== CARA BOOKING ===================== --}}
<section class="section bg-dark-tint" id="cara-booking">
    <div class="container">
        <div class="text-center" style="margin-bottom:60px;">
            <span class="section-eyebrow">🗺️ Panduan</span>
            <h2 class="section-title">Cara Booking Mudah & Cepat</h2>
            <p class="section-subtitle" style="margin:0 auto">Hanya 4 langkah untuk mendapatkan motor impian Anda dari Den Jaya Motor.</p>
        </div>
        <div class="booking-steps">
            <div class="booking-step anim-card">
                <div class="booking-step-num">01</div>
                <div class="booking-step-icon">🔍</div>
                <h3>Pilih Motor</h3>
                <p>Jelajahi katalog motor premium kami. Filter berdasarkan brand, kategori, atau range harga yang sesuai anggaran Anda.</p>
                <a href="{{ route('catalog') }}" class="step-link">Buka Katalog →</a>
            </div>
            <div class="booking-step-arrow">→</div>
            <div class="booking-step anim-card">
                <div class="booking-step-num">02</div>
                <div class="booking-step-icon">👤</div>
                <h3>Buat Akun / Login</h3>
                <p>Daftar gratis atau login untuk mengakses fitur booking, melacak status pengajuan, dan menyimpan riwayat Anda.</p>
                <a href="{{ route('register') }}" class="step-link">Daftar Sekarang →</a>
            </div>
            <div class="booking-step-arrow">→</div>
            <div class="booking-step anim-card">
                <div class="booking-step-num">03</div>
                <div class="booking-step-icon">📋</div>
                <h3>Isi Form Pengajuan</h3>
                <p>Pilih jenis layanan: Test Ride Gratis, Pembelian Tunai, atau Pengajuan Kredit. Isi data dan kirim formulir.</p>
            </div>
            <div class="booking-step-arrow">→</div>
            <div class="booking-step anim-card">
                <div class="booking-step-num">04</div>
                <div class="booking-step-icon">✅</div>
                <h3>Konfirmasi Tim Sales</h3>
                <p>Tim sales kami akan menghubungi Anda via WhatsApp/Telepon untuk konfirmasi jadwal dan detail transaksi.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===================== BRAND SECTION ===================== --}}
<section class="section brand-section">
    <div class="container">
        <div class="text-center" style="margin-bottom:50px;">
            <span class="section-eyebrow">🏷️ Koleksi Pabrikan</span>
            <h2 class="section-title">Brand Premium Kami</h2>
            <p class="section-subtitle" style="margin:0 auto">Temukan motor berdasarkan pabrikan favorit Anda.</p>
        </div>
        <div class="brand-grid">
            @foreach($brands as $b)
            <a href="{{ route('catalog', ['brand' => $b->brand]) }}" class="brand-card anim-card">
                <div class="brand-card-icon">
                    @if(strtolower($b->brand) === 'ducati') 🔴
                    @elseif(strtolower($b->brand) === 'kawasaki') 🟢
                    @elseif(strtolower($b->brand) === 'honda') 🔵
                    @elseif(strtolower($b->brand) === 'yamaha') 🔷
                    @elseif(strtolower($b->brand) === 'vespa') 🟡
                    @else 🏍️
                    @endif
                </div>
                <span class="brand-logo-text">{{ strtoupper($b->brand) }}</span>
                <p class="brand-count">{{ $b->count }} Koleksi</p>
                <span class="brand-card-arrow">→</span>
            </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ===================== WHY CHOOSE US ===================== --}}
<section class="section features-section bg-dark-tint">
    <div class="container">
        <div class="text-center" style="margin-bottom:60px;">
            <span class="section-eyebrow">💎 Keunggulan Kami</span>
            <h2 class="section-title">Mengapa Den Jaya Motor?</h2>
            <p class="section-subtitle" style="margin:0 auto">Kami tidak hanya menjual motor, kami menghadirkan pengalaman berkendara kelas satu.</p>
        </div>
        <div class="features-grid">
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">🛡️</div>
                <h3>Garansi Resmi 3 Tahun</h3>
                <p>Setiap pembelian motor baru dilengkapi garansi mesin dan kelistrikan resmi dari pabrikan selama 3 tahun penuh.</p>
            </div>
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">🏍️</div>
                <h3>Test Ride Gratis</h3>
                <p>Rasakan langsung performa motor incaran Anda sebelum memutuskan membeli. Booking test ride langsung dari website!</p>
            </div>
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">💸</div>
                <h3>Cicilan Ringan Mulai 0%</h3>
                <p>Bekerja sama dengan leasing terkemuka. DP ringan, bunga rendah, tenor fleksibel hingga 60 bulan.</p>
            </div>
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">📱</div>
                <h3>Booking Online 24 Jam</h3>
                <p>Ajukan pemesanan atau test ride kapan saja, di mana saja. Tim sales kami siap merespons dalam waktu cepat.</p>
            </div>
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">🚚</div>
                <h3>Pengiriman Aman ke Rumah</h3>
                <p>Unit motor dikirim dengan towing khusus dan perlindungan penuh, langsung ke alamat Anda di Pekanbaru dan sekitarnya.</p>
            </div>
            <div class="feature-card anim-card">
                <div class="feature-icon-wrap">📞</div>
                <h3>After-Sales Support</h3>
                <p>Tim servis dan customer support siap membantu Anda purna beli. Hubungi kami via WhatsApp atau kunjungi showroom.</p>
            </div>
        </div>
    </div>
</section>

{{-- ===================== CTA BANNER ===================== --}}
<section class="cta-banner-section">
    <div class="container">
        <div class="cta-banner">
            <div class="cta-banner-bg-orb"></div>
            <div class="cta-banner-content">
                <span class="section-eyebrow" style="margin-bottom:16px;display:inline-block;">🚀 Mulai Sekarang</span>
                <h2>Siap Memiliki Motor Impian Anda?</h2>
                <p>Daftar sekarang dan nikmati kemudahan booking test ride atau pemesanan motor secara online!</p>
            </div>
            <div class="cta-banner-actions">
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-glow">🏍️ Jelajahi Motor</a>
                @guest
                <a href="{{ route('register') }}" class="btn btn-white">Daftar Gratis</a>
                @endguest
                @auth
                <a href="{{ route('customer.dashboard') }}" class="btn btn-white">Dashboard Saya</a>
                @endauth
            </div>
        </div>
    </div>
</section>

{{-- ===================== LOCATION SECTION ===================== --}}
<section class="section location-section" id="lokasi">
    <div class="container">
        <div class="text-center" style="margin-bottom:50px;">
            <span class="section-eyebrow">📍 Kunjungi Kami</span>
            <h2 class="section-title">Lokasi Showroom</h2>
            <p class="section-subtitle" style="margin:0 auto">Kunjungi showroom kami dan temukan motor impian Anda secara langsung</p>
        </div>
        <div class="location-layout">
            <div class="map-container">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3989.672!2d101.485!3d0.483!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x31d5aea0fef0e7b1%3A0xdenjayamotor!2sDen+Jaya+Motor!5e0!3m2!1sid!2sid!4v1690000000000!5m2!1sid!2sid"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade">
                </iframe>
            </div>
            <div class="location-info-card">
                <h3>🏍️ Den Jaya Motor</h3>
                <p class="location-tagline">Dealer motor terpercaya di Pekanbaru dengan berbagai pilihan motor premium, pelayanan profesional, dan fasilitas nyaman.</p>
                <div class="location-details">
                    <div class="location-detail-item">
                        <span class="detail-icon">📍</span>
                        <div>
                            <strong>Alamat</strong>
                            <p>FGF7+HQV, Kulim, Kec. Tenayan Raya, Kota Pekanbaru, Riau 28289</p>
                        </div>
                    </div>
                    <div class="location-detail-item">
                        <span class="detail-icon">🕐</span>
                        <div>
                            <strong>Jam Operasional</strong>
                            <p>Senin – Sabtu: 08.00 – 17.00 WIB</p>
                        </div>
                    </div>
                    <div class="location-detail-item">
                        <span class="detail-icon">📞</span>
                        <div>
                            <strong>Telepon / WhatsApp</strong>
                            <p>0812-3456-7890</p>
                        </div>
                    </div>
                    <div class="location-detail-item">
                        <span class="detail-icon">⭐</span>
                        <div>
                            <strong>Rating Google</strong>
                            <p>3.8 ⭐ (9 ulasan)</p>
                        </div>
                    </div>
                </div>
                <a href="https://maps.google.com/?q=Den+Jaya+Motor+Kulim+Tenayan+Raya+Pekanbaru" target="_blank" class="btn btn-primary btn-glow w-full" style="justify-content:center;margin-top:20px;">
                    📍 Buka di Google Maps
                </a>
            </div>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
// Animate on scroll with IntersectionObserver
const animObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry, i) => {
        if(entry.isIntersecting) {
            setTimeout(() => {
                entry.target.classList.add('anim-visible');
            }, (entry.target.dataset.delay || 0) * 1);
            animObserver.unobserve(entry.target);
        }
    });
}, { threshold: 0.1, rootMargin: '0px 0px -50px 0px' });

document.querySelectorAll('.anim-card').forEach((el, i) => {
    el.dataset.delay = (i % 4) * 100;
    animObserver.observe(el);
});
</script>
@endpush
