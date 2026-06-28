@extends('layouts.app')

@section('title', 'Dashboard Saya - Den Jaya Motor')
@section('meta_description', 'Pantau status booking, test ride, dan pengajuan kredit motor Anda di Den Jaya Motor.')

@section('content')
<div class="cust-dash-wrap">

    {{-- NOTIFIKASI SUKSES PENGAJUAN --}}
    @if(session('booking_success'))
    <div id="bookingSuccessBanner" style="
        background: linear-gradient(135deg, rgba(74,222,128,0.15), rgba(34,197,94,0.08));
        border: 1px solid rgba(74,222,128,0.4);
        border-radius: 16px;
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: flex-start;
        gap: 14px;
        animation: slideDown 0.4s ease both;
    ">
        <span style="font-size: 28px; flex-shrink:0;">🎉</span>
        <div style="flex:1;">
            <strong style="color: #4ade80; font-size: 15px; display:block; margin-bottom:4px;">Pengajuan Berhasil Dikirim!</strong>
            <p style="color: #94a3b8; font-size: 13px; margin:0;">{{ session('booking_success') }}</p>
        </div>
        <button onclick="this.parentElement.remove()" style="background:none;border:none;color:#64748b;font-size:18px;cursor:pointer;flex-shrink:0;padding:0 4px;">✕</button>
    </div>
    <style>
    @keyframes slideDown { from { opacity:0; transform:translateY(-16px); } to { opacity:1; transform:translateY(0); } }
    </style>
    @endif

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
                    <p class="cust-hero-greet">Selamat datang kembali 👋</p>
                    <h1 class="cust-hero-name">{{ $user->name }}</h1>
                    <span class="cust-member-badge">🎖️ Pelanggan Den Jaya Motor</span>
                </div>
            </div>
            <div class="cust-hero-right">
                <a href="{{ route('catalog') }}" class="btn btn-primary btn-glow cust-explore-btn">
                    🏍️ Jelajahi Motor Baru
                </a>
                <a href="{{ route('customer.profile') }}" class="btn btn-secondary cust-profile-btn">
                    ⚙️ Pengaturan Profil
                </a>
            </div>
        </div>
    </div>

    {{-- STAT CARDS --}}
    <div class="cust-stats-row">
        <div class="cust-stat-card cust-stat-total">
            <div class="cust-stat-icon">📋</div>
            <div class="cust-stat-info">
                <span class="cust-stat-num">{{ $totalInquiries ?? 0 }}</span>
                <span class="cust-stat-label">Total Pengajuan</span>
            </div>
            <div class="cust-stat-bar"></div>
        </div>
        <div class="cust-stat-card cust-stat-pending">
            <div class="cust-stat-icon">⏳</div>
            <div class="cust-stat-info">
                <span class="cust-stat-num">{{ $pending ?? 0 }}</span>
                <span class="cust-stat-label">Menunggu Proses</span>
            </div>
            <div class="cust-stat-bar"></div>
        </div>
        <div class="cust-stat-card cust-stat-active">
            <div class="cust-stat-icon">📞</div>
            <div class="cust-stat-info">
                <span class="cust-stat-num">{{ $contacted ?? 0 }}</span>
                <span class="cust-stat-label">Sedang Diproses</span>
            </div>
            <div class="cust-stat-bar"></div>
        </div>
        <div class="cust-stat-card cust-stat-done">
            <div class="cust-stat-icon">✅</div>
            <div class="cust-stat-info">
                <span class="cust-stat-num">{{ $completed ?? 0 }}</span>
                <span class="cust-stat-label">Selesai</span>
            </div>
            <div class="cust-stat-bar"></div>
        </div>
    </div>

    {{-- TRANSACTIONS / TAGIHAN --}}
    @if(isset($transactions) && $transactions->isNotEmpty())
    <div class="cust-section-card" style="border: 2px solid rgba(239,68,68,0.5);">
        <div class="cust-section-header">
            <div class="cust-section-title-wrap">
                <span class="cust-section-icon">💳</span>
                <h2>Tagihan & Pembayaran</h2>
            </div>
        </div>
        <div class="cust-section-body">
            <div class="cust-table-wrap">
                <table class="cust-table">
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Motor</th>
                            <th>Total Tagihan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transactions as $trx)
                        <tr class="cust-table-row">
                            <td><strong style="color:#fca5a5">{{ $trx->invoice_number }}</strong></td>
                            <td>{{ $trx->motorcycle->brand }} {{ $trx->motorcycle->model }}</td>
                            <td style="color:#4ade80; font-weight:bold;">Rp {{ number_format($trx->selling_price, 0, ',', '.') }}</td>
                            <td>{{ $trx->created_at->format('d M Y') }}</td>
                            <td>
                                @if($trx->status === 'pending')
                                    <span class="cust-status-badge s-pending">Belum Dibayar</span>
                                @elseif($trx->status === 'processing')
                                    <span class="cust-status-badge s-contacted">Diproses</span>
                                @elseif($trx->status === 'completed')
                                    <span class="cust-status-badge s-completed">Lunas</span>
                                @elseif($trx->status === 'cancelled')
                                    <span class="cust-status-badge s-cancelled">Batal</span>
                                @endif
                            </td>
                            <td>
                                @if(in_array($trx->status, ['pending', 'processing']) && $trx->snap_token)
                                    <a href="{{ route('payment.show', $trx->invoice_number) }}" class="btn btn-primary btn-sm btn-glow" style="padding: 6px 12px; font-size:12px;">
                                        💳 Bayar Sekarang
                                    </a>
                                @elseif($trx->status === 'completed')
                                    <span style="color:#4ade80; font-size:12px;">✅ Selesai</span>
                                @else
                                    <span style="color:#94a3b8; font-size:12px;">-</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    {{-- BOOKING TIMELINE --}}
    <div class="cust-section-card">
        <div class="cust-section-header">
            <div class="cust-section-title-wrap">
                <span class="cust-section-icon">📑</span>
                <h2>Riwayat Booking & Pengajuan</h2>
            </div>
            <a href="{{ route('catalog') }}" class="btn btn-secondary btn-sm">+ Ajukan Baru</a>
        </div>

        <div class="cust-section-body">
            @if(isset($inquiries) && $inquiries->isEmpty())
                {{-- EMPTY STATE --}}
                <div class="cust-empty-state">
                    <div class="cust-empty-icon">🛵</div>
                    <h3>Belum Ada Pengajuan</h3>
                    <p>Anda belum pernah mengajukan Booking Test Ride, Beli Tunai, atau Kredit KPM.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary btn-glow" style="margin-top: 24px;">
                        🏍️ Lihat Katalog Motor Sekarang
                    </a>
                </div>
            @else
                {{-- TABLE --}}
                <div class="cust-table-wrap">
                    <table class="cust-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Motor</th>
                                <th>Jenis Layanan</th>
                                <th>Tanggal</th>
                                <th>Status</th>
                                <th>Info</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($inquiries as $i => $inquiry)
                            <tr class="cust-table-row">
                                <td class="cust-row-num">{{ $i + 1 }}</td>
                                <td>
                                    <div class="cust-motor-cell">
                                        @if($inquiry->motorcycle)
                                            <div class="cust-motor-thumb">🏍️</div>
                                            <div>
                                                <strong>{{ $inquiry->motorcycle->brand }} {{ $inquiry->motorcycle->model }}</strong>
                                                <span>⚙️ {{ $inquiry->motorcycle->engine_cc }}cc</span>
                                            </div>
                                        @else
                                            <span class="text-muted">Motor tidak tersedia</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($inquiry->type === 'test-ride')
                                        <span class="cust-type-badge type-testride">🏍️ Test Ride</span>
                                    @elseif($inquiry->type === 'purchase')
                                        <span class="cust-type-badge type-purchase">🛍️ Beli Tunai</span>
                                    @elseif($inquiry->type === 'transfer')
                                        <span class="cust-type-badge" style="background:rgba(239,68,68,0.15);color:#fca5a5;border:1px solid rgba(239,68,68,0.3);border-radius:20px;padding:4px 10px;font-size:11px;font-weight:600;">🔄 Transfer Bank</span>
                                    @elseif($inquiry->type === 'loan')
                                        <span class="cust-type-badge type-loan">🏦 Kredit KPM</span>
                                    @endif
                                </td>
                                <td>
                                    <span class="cust-date">{{ $inquiry->created_at->format('d M Y') }}</span>
                                    <small class="cust-time">{{ $inquiry->created_at->format('H:i') }} WIB</small>
                                </td>
                                <td>
                                    @if($inquiry->status === 'pending')
                                        <span class="cust-status-badge s-pending">
                                            <span class="s-dot"></span> Menunggu
                                        </span>
                                    @elseif($inquiry->status === 'contacted')
                                        <span class="cust-status-badge s-contacted">
                                            <span class="s-dot"></span> Diproses
                                        </span>
                                    @elseif($inquiry->status === 'completed')
                                        <span class="cust-status-badge s-completed">
                                            <span class="s-dot"></span> Selesai
                                        </span>
                                    @elseif($inquiry->status === 'cancelled')
                                        <span class="cust-status-badge s-cancelled">
                                            <span class="s-dot"></span> Dibatalkan
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    <div class="cust-info-box {{ $inquiry->status === 'contacted' ? 'info-active' : '' }}">
                                        @if($inquiry->status === 'pending')
                                            <span>🕐</span> Tim sales akan menghubungi Anda segera.
                                        @elseif($inquiry->status === 'contacted')
                                            <span>📱</span> <strong>Cek WhatsApp!</strong> Sales sedang memproses.
                                        @elseif($inquiry->status === 'completed')
                                            <span>🎉</span> Transaksi selesai. Terima kasih!
                                        @elseif($inquiry->status === 'cancelled')
                                            <span>❌</span> Dibatalkan. Hubungi CS kami.
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    {{-- QUICK ACTIONS --}}
    <div class="cust-quick-actions">
        <h3>🚀 Aksi Cepat</h3>
        <div class="cust-quick-grid">
            <a href="{{ route('catalog') }}" class="cust-quick-card">
                <span class="cq-icon">🏍️</span>
                <strong>Lihat Katalog</strong>
                <p>Browse motor pilihan terbaru</p>
            </a>
            <a href="{{ route('catalog') }}?type=sport" class="cust-quick-card">
                <span class="cq-icon">⚡</span>
                <strong>Motor Sport</strong>
                <p>Koleksi motor sport premium</p>
            </a>
            <a href="{{ route('catalog') }}?type=naked" class="cust-quick-card">
                <span class="cq-icon">🏙️</span>
                <strong>Motor Naked</strong>
                <p>Tampil gagah di jalan kota</p>
            </a>
            <a href="{{ route('customer.profile') }}" class="cust-quick-card">
                <span class="cq-icon">⚙️</span>
                <strong>Edit Profil</strong>
                <p>Update informasi akun Anda</p>
            </a>
        </div>
    </div>

</div>
@endsection
