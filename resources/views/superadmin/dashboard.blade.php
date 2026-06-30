@extends('layouts.superadmin')

@section('title', 'Dashboard Monitoring')
@section('page-title', '👑 Dashboard Monitoring')

@section('content')
<div class="page-header">
    <div>
        <h1>Selamat Datang, {{ Auth::user()->name }}! 👑</h1>
        <p>Pantau kondisi dan performa showroom Den Jaya Motor secara real-time.</p>
    </div>
    <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">➕ Tambah Admin</a>
</div>

<!-- ===== STATS UTAMA ===== -->
<div class="sa-stats-grid">
    <div class="sa-stat-card gold">
        <div class="sa-stat-icon">💰</div>
        <div>
            <p class="sa-stat-label">TOTAL PENDAPATAN</p>
            <p class="sa-stat-value" style="font-size:18px">Rp {{ number_format($totalRevenue,0,',','.') }}</p>
            <p class="sa-stat-sub">dari {{ $completedTransactions }} transaksi selesai</p>
        </div>
    </div>
    <div class="sa-stat-card blue">
        <div class="sa-stat-icon">🏍️</div>
        <div>
            <p class="sa-stat-label">TOTAL MOTOR</p>
            <p class="sa-stat-value">{{ $totalMotorcycles }}</p>
            <p class="sa-stat-sub">{{ $featuredMotors }} ditampilkan di beranda</p>
        </div>
    </div>
    <div class="sa-stat-card green">
        <div class="sa-stat-icon">📋</div>
        <div>
            <p class="sa-stat-label">TOTAL PENGAJUAN</p>
            <p class="sa-stat-value">{{ $totalInquiries }}</p>
            <p class="sa-stat-sub">{{ $pendingInquiries }} menunggu tindak lanjut</p>
        </div>
    </div>
    <div class="sa-stat-card purple">
        <div class="sa-stat-icon">💳</div>
        <div>
            <p class="sa-stat-label">TOTAL TRANSAKSI</p>
            <p class="sa-stat-value">{{ $totalTransactions }}</p>
            <p class="sa-stat-sub">{{ $pendingTransactions }} masih proses</p>
        </div>
    </div>
    <div class="sa-stat-card gold">
        <div class="sa-stat-icon">👥</div>
        <div>
            <p class="sa-stat-label">TOTAL PENGGUNA</p>
            <p class="sa-stat-value">{{ $totalUsers }}</p>
            <p class="sa-stat-sub">{{ $totalAdmins }} admin · {{ $totalCustomers }} pelanggan</p>
        </div>
    </div>
    <div class="sa-stat-card green">
        <div class="sa-stat-icon">📊</div>
        <div>
            <p class="sa-stat-label">RATA-RATA TRANSAKSI</p>
            <p class="sa-stat-value" style="font-size:18px">Rp {{ number_format($avgTransaction,0,',','.') }}</p>
            <p class="sa-stat-sub">per transaksi selesai</p>
        </div>
    </div>
</div>

<!-- ===== 2 KOLOM: Revenue Chart + Admin List ===== -->
<div style="display:grid; grid-template-columns: 1fr 300px; gap:20px; margin-bottom:24px;">

    <!-- Revenue Chart -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>📈 Pendapatan 6 Bulan Terakhir</h3>
            <a href="{{ route('admin.reports') }}" class="btn btn-primary btn-sm" target="_blank">Laporan Detail</a>
        </div>
        <div class="admin-card-body">
            @if($monthlyRevenue->isEmpty())
                <div class="admin-empty">
                    <span>📉</span>
                    <h4>Belum Ada Data Revenue</h4>
                    <p>Data akan muncul setelah ada transaksi selesai.</p>
                </div>
            @else
                <div class="chart-container">
                    <canvas id="revenueChart"></canvas>
                </div>
            @endif
        </div>
    </div>

    <!-- Admin Aktif -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>🛡️ Admin Aktif</h3>
            <a href="{{ route('superadmin.users') }}" class="btn btn-primary btn-sm">Kelola</a>
        </div>
        <div class="admin-card-body" style="padding:0">
            @if($admins->isEmpty())
                <div class="admin-empty" style="padding:20px">
                    <span>👤</span>
                    <h4>Belum Ada Admin</h4>
                    <p>Tambahkan akun admin showroom.</p>
                </div>
            @else
                @foreach($admins as $admin)
                <div style="display:flex; align-items:center; gap:12px; padding:12px 16px; border-bottom:1px solid #2a1f00;">
                    <div style="width:38px;height:38px;background:rgba(99,102,241,0.15);border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;flex-shrink:0;">👤</div>
                    <div style="flex:1;min-width:0;">
                        <p style="color:#fef3c7;font-weight:600;font-size:13px;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $admin->name }}</p>
                        <p style="color:#78350f;font-size:11px;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;">{{ $admin->email }}</p>
                    </div>
                    <a href="{{ route('superadmin.users.edit', $admin->id) }}" style="color:#f5a623;font-size:14px;flex-shrink:0;">✏️</a>
                </div>
                @endforeach
            @endif
        </div>
    </div>
</div>

<!-- ===== 2 KOLOM: Top Motors + Revenue by Payment ===== -->
<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom:24px;">

    <!-- Top Motor Terlaris -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>🏆 Motor Terlaris</h3>
        </div>
        @if($topMotorcycles->isEmpty())
            <div class="admin-empty">
                <span>🏍️</span>
                <h4>Belum Ada Data</h4>
                <p>Data terlaris akan muncul setelah ada transaksi selesai.</p>
            </div>
        @else
            <div class="admin-table-wrap">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Motor</th>
                            <th>Terjual</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topMotorcycles as $i => $item)
                        <tr>
                            <td>
                                @if($i === 0) 🥇
                                @elseif($i === 1) 🥈
                                @elseif($i === 2) 🥉
                                @else {{ $i+1 }}
                                @endif
                            </td>
                            <td>
                                <strong style="color:#fef3c7">{{ $item->motorcycle->brand ?? '-' }}</strong><br>
                                <small>{{ $item->motorcycle->model ?? '-' }}</small>
                            </td>
                            <td style="color:#fbbf24; font-weight:700">{{ $item->sold_count }} unit</td>
                            <td style="color:#4ade80; font-size:12px;">Rp {{ number_format($item->total_revenue,0,',','.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Revenue by Payment Method -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>💳 Metode Pembayaran</h3>
        </div>
        @if($revenueByPayment->isEmpty())
            <div class="admin-empty">
                <span>💳</span>
                <h4>Belum Ada Data</h4>
                <p>Data akan muncul setelah ada transaksi selesai.</p>
            </div>
        @else
            <div class="admin-card-body" style="display:flex;flex-direction:column;gap:14px;">
                @php
                    $totalRev = $revenueByPayment->sum('total');
                    $methodIcons = ['cash' => '💵', 'credit' => '🏦', 'transfer' => '📲'];
                    $methodLabels = ['cash' => 'Tunai', 'credit' => 'Kredit', 'transfer' => 'Transfer'];
                @endphp
                @foreach($revenueByPayment as $method)
                <div>
                    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                        <span style="color:#fef3c7;font-size:13px;">
                            {{ $methodIcons[$method->payment_method] ?? '💳' }}
                            {{ $methodLabels[$method->payment_method] ?? ucfirst($method->payment_method) }}
                            <span style="color:#78350f;font-size:11px;">({{ $method->count }}x)</span>
                        </span>
                        <span style="color:#4ade80;font-size:12px;font-weight:600;">Rp {{ number_format($method->total,0,',','.') }}</span>
                    </div>
                    <div style="background:#221b00;border-radius:4px;height:8px;overflow:hidden;">
                        <div style="background:linear-gradient(90deg,#f5a623,#fbbf24);height:100%;width:{{ $totalRev > 0 ? round($method->total/$totalRev*100) : 0 }}%;border-radius:4px;transition:width 0.8s ease;"></div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</div>

<!-- ===== Transaksi Terbaru ===== -->
@if($recentTransactions->isNotEmpty())
<div class="admin-card">
    <div class="admin-card-header">
        <h3>💳 Transaksi Terbaru</h3>
        <a href="{{ route('admin.transactions') }}" class="btn btn-primary btn-sm" target="_blank">Lihat Semua</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Harga</th>
                    <th>Metode</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $trx)
                <tr>
                    <td><code style="color:#f5a623;font-size:12px">{{ $trx->invoice_number }}</code></td>
                    <td style="color:#fef3c7">{{ $trx->customer_name }}</td>
                    <td>{{ $trx->motorcycle->brand ?? '-' }} {{ $trx->motorcycle->model ?? '' }}</td>
                    <td style="color:#4ade80;font-weight:600">Rp {{ number_format($trx->selling_price,0,',','.') }}</td>
                    <td>
                        @if($trx->payment_method==='cash') <span class="type-pill type-cash">Tunai</span>
                        @elseif($trx->payment_method==='credit') <span class="type-pill type-credit">Kredit</span>
                        @else <span class="type-pill type-transfer">Transfer</span>
                        @endif
                    </td>
                    <td><span class="status-pill {{ $trx->status }}">
                        @if($trx->status==='pending') Menunggu
                        @elseif($trx->status==='processing') Proses
                        @elseif($trx->status==='completed') Selesai
                        @else Batal @endif
                    </span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endif

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
@if($monthlyRevenue->isNotEmpty())
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'line',
    data: {
        labels: {!! json_encode($monthlyRevenue->pluck('month')) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode($monthlyRevenue->pluck('total')) !!},
            backgroundColor: 'rgba(245,166,35,0.1)',
            borderColor: '#f5a623',
            borderWidth: 2.5,
            pointBackgroundColor: '#fbbf24',
            pointRadius: 5,
            fill: true,
            tension: 0.4,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#92400e' } },
            tooltip: {
                callbacks: {
                    label: (ctx) => 'Rp ' + ctx.parsed.y.toLocaleString('id-ID')
                }
            }
        },
        scales: {
            x: { ticks: { color: '#78350f' }, grid: { color: 'rgba(245,166,35,0.05)' } },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#78350f',
                    callback: (val) => 'Rp ' + (val/1000000).toFixed(0) + 'jt'
                },
                grid: { color: 'rgba(245,166,35,0.05)' }
            }
        }
    }
});
@endif
</script>
@endpush
