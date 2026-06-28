@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('page-title', '📊 Dashboard Admin')

@section('content')
<div class="page-header">
    <div>
        <h1>Selamat Datang, {{ Auth::user()->name }}! 👑</h1>
        <p>Ringkasan aktivitas showroom Den Jaya Motor hari ini.</p>
    </div>
    <a href="{{ route('admin.motors.create') }}" class="btn btn-primary">➕ Tambah Motor</a>
</div>

<!-- Stats Grid -->
<div class="admin-stats-grid">
    <div class="admin-stat-card primary">
        <div class="stat-icon-box">🏍️</div>
        <div class="stat-detail">
            <h4>Total Motor</h4>
            <p>{{ $totalMotorcycles }}</p>
            <small>di katalog</small>
        </div>
    </div>
    <div class="admin-stat-card warning">
        <div class="stat-icon-box">📋</div>
        <div class="stat-detail">
            <h4>Total Pengajuan</h4>
            <p>{{ $totalInquiries }}</p>
            <small>{{ $pendingBookings }} menunggu</small>
        </div>
    </div>
    <div class="admin-stat-card primary">
        <div class="stat-icon-box">🛣️</div>
        <div class="stat-detail">
            <h4>Test Ride</h4>
            <p>{{ $testRides }}</p>
            <small>pengajuan</small>
        </div>
    </div>
    <div class="admin-stat-card success">
        <div class="stat-icon-box">🛍️</div>
        <div class="stat-detail">
            <h4>Pembelian</h4>
            <p>{{ $purchases }}</p>
            <small>pengajuan</small>
        </div>
    </div>
    <div class="admin-stat-card warning">
        <div class="stat-icon-box">🏦</div>
        <div class="stat-detail">
            <h4>Kredit</h4>
            <p>{{ $loans }}</p>
            <small>pengajuan</small>
        </div>
    </div>
    <div class="admin-stat-card success">
        <div class="stat-icon-box">💰</div>
        <div class="stat-detail">
            <h4>Total Revenue</h4>
            <p style="font-size:16px">Rp {{ number_format($totalRevenue,0,',','.') }}</p>
            <small>transaksi selesai</small>
        </div>
    </div>
</div>

<!-- 2 Columns Row: Recent Bookings + Quick Stats -->
<div style="display:grid; grid-template-columns: 1fr 340px; gap: 20px; margin-bottom:24px;">

    <!-- Recent Bookings -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>📋 Pengajuan Terbaru</h3>
            <a href="{{ route('admin.bookings') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
        </div>
        @if($recentBookings->isEmpty())
            <div class="admin-empty">
                <span>📭</span>
                <h4>Belum Ada Pengajuan</h4>
                <p>Formulir dari pelanggan akan muncul di sini.</p>
            </div>
        @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Pelanggan</th>
                        <th>Motor</th>
                        <th>Tipe</th>
                        <th>Status</th>
                        <th>Ubah</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($recentBookings as $inq)
                    <tr>
                        <td>
                            <strong>{{ $inq->name }}</strong><br>
                            <small style="color:#64748b">{{ $inq->phone }}</small>
                        </td>
                        <td style="white-space:nowrap">{{ $inq->motorcycle->brand }} {{ $inq->motorcycle->model }}</td>
                        <td>
                            @if($inq->type==='purchase')
                                <span class="type-pill type-purchase">🛍️ Beli</span>
                            @elseif($inq->type==='test-ride')
                                <span class="type-pill type-test-ride">🏍️ Test</span>
                            @else
                                <span class="type-pill type-loan">🏦 Kredit</span>
                            @endif
                        </td>
                        <td><span class="status-pill {{ $inq->status }}">
                            @if($inq->status==='pending') Baru
                            @elseif($inq->status==='contacted') Dihubungi
                            @elseif($inq->status==='completed') Selesai
                            @else Batal @endif
                        </span></td>
                        <td>
                            <form action="{{ route('admin.bookings.status', $inq->id) }}" method="POST">
                                @csrf
                                <select name="status" class="status-select" onchange="this.form.submit()">
                                    <option value="pending"   {{ $inq->status==='pending'   ? 'selected':'' }}>Baru</option>
                                    <option value="contacted" {{ $inq->status==='contacted' ? 'selected':'' }}>Dihubungi</option>
                                    <option value="completed" {{ $inq->status==='completed' ? 'selected':'' }}>Selesai</option>
                                    <option value="cancelled" {{ $inq->status==='cancelled' ? 'selected':'' }}>Batal</option>
                                </select>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Booking Status Summary -->
    <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="admin-card" style="flex:1">
            <div class="admin-card-header"><h3>📊 Status Booking</h3></div>
            <div class="admin-card-body">
                <div style="display:flex; flex-direction:column; gap:12px;">
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:#fbbf24; font-size:13px;">⏳ Menunggu</span>
                        <strong style="color:#f1f5f9">{{ $pendingBookings }}</strong>
                    </div>
                    <div style="background:#1e2131; border-radius:4px; height:6px; overflow:hidden;">
                        <div style="background:#fbbf24; height:100%; width:{{ $totalInquiries>0 ? round($pendingBookings/$totalInquiries*100) : 0 }}%;"></div>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:#60a5fa; font-size:13px;">📞 Dihubungi</span>
                        <strong style="color:#f1f5f9">{{ $contactedBookings }}</strong>
                    </div>
                    <div style="background:#1e2131; border-radius:4px; height:6px; overflow:hidden;">
                        <div style="background:#60a5fa; height:100%; width:{{ $totalInquiries>0 ? round($contactedBookings/$totalInquiries*100) : 0 }}%;"></div>
                    </div>
                    <div style="display:flex; justify-content:space-between; align-items:center;">
                        <span style="color:#4ade80; font-size:13px;">✅ Selesai</span>
                        <strong style="color:#f1f5f9">{{ $completedBookings }}</strong>
                    </div>
                    <div style="background:#1e2131; border-radius:4px; height:6px; overflow:hidden;">
                        <div style="background:#4ade80; height:100%; width:{{ $totalInquiries>0 ? round($completedBookings/$totalInquiries*100) : 0 }}%;"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="admin-card" style="flex:1">
            <div class="admin-card-header"><h3>🔗 Aksi Cepat</h3></div>
            <div class="admin-card-body" style="display:flex; flex-direction:column; gap:10px;">
                <a href="{{ route('admin.motors.create') }}" class="btn btn-primary" style="justify-content:center">➕ Tambah Motor</a>
                <a href="{{ route('admin.transactions.create') }}" class="btn btn-success" style="justify-content:center">💳 Buat Transaksi</a>
                <a href="{{ route('admin.reports') }}" class="btn btn-warning" style="justify-content:center">📈 Laporan</a>
            </div>
        </div>
    </div>
</div>

<!-- Revenue Chart -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3>📈 Pendapatan 6 Bulan Terakhir</h3>
        <a href="{{ route('admin.reports') }}" class="btn btn-primary btn-sm">Laporan Lengkap</a>
    </div>
    <div class="admin-card-body">
        @if(empty($monthlyRevenue))
            <div class="admin-empty">
                <span>📉</span>
                <h4>Belum Ada Data Revenue</h4>
                <p>Data akan muncul setelah ada transaksi yang selesai.</p>
            </div>
        @else
            <div class="chart-container">
                <canvas id="revenueChart"></canvas>
            </div>
        @endif
    </div>
</div>

<!-- Recent Transactions -->
@if($recentTransactions->isNotEmpty())
<div class="admin-card">
    <div class="admin-card-header">
        <h3>💳 Transaksi Terbaru</h3>
        <a href="{{ route('admin.transactions') }}" class="btn btn-primary btn-sm">Lihat Semua</a>
    </div>
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Harga</th>
                    <th>Bayar</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($recentTransactions as $trx)
                <tr>
                    <td><code style="color:#a5b4fc; font-size:12px">{{ $trx->invoice_number }}</code></td>
                    <td>{{ $trx->customer_name }}</td>
                    <td>{{ $trx->motorcycle->brand }} {{ $trx->motorcycle->model }}</td>
                    <td style="color:#4ade80; font-weight:600">Rp {{ number_format($trx->selling_price,0,',','.') }}</td>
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
@if(!empty($monthlyRevenue))
const ctx = document.getElementById('revenueChart').getContext('2d');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode(array_keys($monthlyRevenue)) !!},
        datasets: [{
            label: 'Pendapatan (Rp)',
            data: {!! json_encode(array_values($monthlyRevenue)) !!},
            backgroundColor: 'rgba(99,102,241,0.5)',
            borderColor: 'rgba(99,102,241,1)',
            borderWidth: 2,
            borderRadius: 8,
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { labels: { color: '#94a3b8' } },
            tooltip: {
                callbacks: {
                    label: function(ctx) {
                        return 'Rp ' + ctx.parsed.y.toLocaleString('id-ID');
                    }
                }
            }
        },
        scales: {
            x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: {
                beginAtZero: true,
                ticks: {
                    color: '#64748b',
                    callback: function(val) { return 'Rp ' + (val/1000000).toFixed(0) + 'jt'; }
                },
                grid: { color: 'rgba(255,255,255,0.04)' }
            }
        }
    }
});
@endif
</script>
@endpush
