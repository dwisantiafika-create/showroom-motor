@extends('layouts.admin')

@section('title', 'Laporan Penjualan')
@section('page-title', '📈 Laporan Penjualan')
@section('breadcrumb')
<span class="sep">›</span> <span>Laporan</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Laporan Penjualan</h1>
        <p>Analisis penjualan & pendapatan showroom Den Jaya Motor.</p>
    </div>
</div>

<!-- KPI Summary -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:24px;">
    <div class="admin-stat-card success">
        <div class="stat-icon-box">💰</div>
        <div class="stat-detail">
            <h4>Total Revenue</h4>
            <p style="font-size:16px">Rp {{ number_format($totalRevenue,0,',','.') }}</p>
            <small>dari {{ $totalSales }} transaksi selesai</small>
        </div>
    </div>
    <div class="admin-stat-card primary">
        <div class="stat-icon-box">🏍️</div>
        <div class="stat-detail">
            <h4>Unit Terjual</h4>
            <p>{{ $totalSales }}</p>
            <small>motor</small>
        </div>
    </div>
    <div class="admin-stat-card warning">
        <div class="stat-icon-box">📊</div>
        <div class="stat-detail">
            <h4>Rata-rata Transaksi</h4>
            <p style="font-size:16px">Rp {{ number_format($avgTransaction,0,',','.') }}</p>
            <small>per transaksi</small>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div style="display:grid; grid-template-columns: 2fr 1fr; gap:20px; margin-bottom:24px;">

    <!-- Monthly Revenue Chart -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>📈 Pendapatan Bulanan (12 bulan)</h3>
        </div>
        <div class="admin-card-body">
            @if($monthlyRevenue->isEmpty())
                <div class="admin-empty">
                    <span>📉</span>
                    <h4>Belum Ada Data</h4>
                    <p>Selesaikan transaksi untuk melihat grafik.</p>
                </div>
            @else
                <div class="chart-container" style="max-height:280px;">
                    <canvas id="monthlyChart"></canvas>
                </div>
            @endif
        </div>
    </div>

    <!-- Payment Method Chart -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>💳 Cara Pembayaran</h3>
        </div>
        <div class="admin-card-body">
            @if($revenueByPayment->isEmpty())
                <div class="admin-empty" style="padding:30px 20px;">
                    <span>💳</span>
                    <h4>Belum Ada Data</h4>
                </div>
            @else
                <div class="chart-container" style="max-height:280px;">
                    <canvas id="paymentChart"></canvas>
                </div>
                <div style="margin-top:16px; display:flex; flex-direction:column; gap:8px;">
                    @foreach($revenueByPayment as $p)
                    <div style="display:flex; justify-content:space-between; align-items:center; font-size:13px;">
                        <span style="color:#94a3b8">
                            @if($p->payment_method==='cash') 💵 Tunai
                            @elseif($p->payment_method==='credit') 🏦 Kredit
                            @else 🔄 Transfer @endif
                            ({{ $p->count }} unit)
                        </span>
                        <strong style="color:#4ade80">Rp {{ number_format($p->total,0,',','.') }}</strong>
                    </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Bottom Row -->
<div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px; margin-bottom:24px;">

    <!-- Top Selling Motors -->
    <div class="admin-card">
        <div class="admin-card-header"><h3>🏆 Motor Terlaris</h3></div>
        @if($topMotorcycles->isEmpty())
            <div class="admin-empty" style="padding:40px 20px;">
                <span>🏆</span>
                <h4>Belum Ada Data</h4>
            </div>
        @else
        <div class="admin-table-wrap">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Rank</th>
                        <th>Motor</th>
                        <th>Unit Terjual</th>
                        <th>Revenue</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($topMotorcycles as $i => $t)
                    <tr>
                        <td>
                            @if($i===0) <span style="font-size:18px">🥇</span>
                            @elseif($i===1) <span style="font-size:18px">🥈</span>
                            @elseif($i===2) <span style="font-size:18px">🥉</span>
                            @else <span style="color:#475569">#{{ $i+1 }}</span>
                            @endif
                        </td>
                        <td>
                            <strong>{{ $t->motorcycle->brand ?? '—' }} {{ $t->motorcycle->model ?? '' }}</strong>
                        </td>
                        <td>
                            <span style="background:rgba(99,102,241,0.12); color:#a5b4fc;
                                padding:3px 10px; border-radius:8px; font-size:12px;">
                                {{ $t->sold_count }} unit
                            </span>
                        </td>
                        <td style="color:#4ade80; font-weight:600; white-space:nowrap">
                            Rp {{ number_format($t->total_revenue,0,',','.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>

    <!-- Revenue by Brand -->
    <div class="admin-card">
        <div class="admin-card-header"><h3>🏭 Revenue per Brand</h3></div>
        @if($revenueByBrand->isEmpty())
            <div class="admin-empty" style="padding:40px 20px;">
                <span>🏭</span>
                <h4>Belum Ada Data</h4>
            </div>
        @else
        <div class="admin-card-body">
            @foreach($revenueByBrand as $b)
            @php $pct = $totalRevenue > 0 ? round($b->total / $totalRevenue * 100) : 0; @endphp
            <div style="margin-bottom:16px;">
                <div style="display:flex; justify-content:space-between; font-size:13px; margin-bottom:6px;">
                    <span style="color:#f1f5f9; font-weight:600">{{ $b->brand }}</span>
                    <span style="color:#4ade80">Rp {{ number_format($b->total,0,',','.') }} ({{ $pct }}%)</span>
                </div>
                <div style="background:#1e2131; border-radius:6px; height:8px; overflow:hidden;">
                    <div style="background:linear-gradient(90deg,#6366f1,#8b5cf6); height:100%; width:{{ $pct }}%;
                        border-radius:6px; transition:width 0.6s ease;"></div>
                </div>
                <small style="color:#475569">{{ $b->count }} unit terjual</small>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- Transaction History Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3>📜 Riwayat Transaksi Selesai</h3>
        <span style="font-size:13px; color:#64748b;">{{ $completedTransactions->count() }} transaksi</span>
    </div>
    @if($completedTransactions->isEmpty())
        <div class="admin-empty">
            <span>📜</span>
            <h4>Belum Ada Transaksi Selesai</h4>
        </div>
    @else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Harga Jual</th>
                    <th>Cara Bayar</th>
                    <th>Tanggal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($completedTransactions as $trx)
                <tr>
                    <td><code style="color:#a5b4fc; font-size:12px; background:rgba(99,102,241,0.1);
                        padding:2px 8px; border-radius:6px;">{{ $trx->invoice_number }}</code></td>
                    <td>
                        <strong>{{ $trx->customer_name }}</strong><br>
                        <small style="color:#64748b">{{ $trx->customer_phone }}</small>
                    </td>
                    <td>{{ $trx->motorcycle->brand }} {{ $trx->motorcycle->model }}</td>
                    <td style="color:#4ade80; font-weight:700">Rp {{ number_format($trx->selling_price,0,',','.') }}</td>
                    <td>
                        @if($trx->payment_method==='cash') <span class="type-pill type-cash">Tunai</span>
                        @elseif($trx->payment_method==='credit') <span class="type-pill type-credit">Kredit</span>
                        @else <span class="type-pill type-transfer">Transfer</span>
                        @endif
                    </td>
                    <td style="color:#64748b; font-size:12px">{{ $trx->created_at->format('d M Y') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
Chart.defaults.color = '#64748b';
Chart.defaults.borderColor = 'rgba(255,255,255,0.05)';

@if($monthlyRevenue->isNotEmpty())
// Monthly Revenue Bar Chart
new Chart(document.getElementById('monthlyChart'), {
    type: 'bar',
    data: {
        labels: {!! $monthlyRevenue->pluck('month')->toJson() !!},
        datasets: [{
            label: 'Revenue (Rp)',
            data: {!! $monthlyRevenue->pluck('total')->toJson() !!},
            backgroundColor: 'rgba(99,102,241,0.6)',
            borderColor: '#6366f1',
            borderWidth: 2,
            borderRadius: 8,
        }, {
            label: 'Unit Terjual',
            data: {!! $monthlyRevenue->pluck('count')->toJson() !!},
            type: 'line',
            borderColor: '#4ade80',
            backgroundColor: 'rgba(74,222,128,0.1)',
            borderWidth: 2,
            pointBackgroundColor: '#4ade80',
            tension: 0.4,
            yAxisID: 'y2',
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { labels: { color: '#94a3b8', font: { size: 12 } } } },
        scales: {
            x: { ticks: { color: '#64748b' }, grid: { color: 'rgba(255,255,255,0.04)' } },
            y: {
                beginAtZero: true,
                ticks: { color: '#64748b', callback: v => 'Rp '+Math.round(v/1e6)+'jt' },
                grid: { color: 'rgba(255,255,255,0.04)' }
            },
            y2: { position: 'right', beginAtZero: true, ticks: { color: '#64748b', stepSize: 1 }, grid: { display: false } }
        }
    }
});
@endif

@if($revenueByPayment->isNotEmpty())
// Payment Method Doughnut
new Chart(document.getElementById('paymentChart'), {
    type: 'doughnut',
    data: {
        labels: {!! $revenueByPayment->map(fn($p) => match($p->payment_method) { 'cash'=>'Tunai', 'credit'=>'Kredit', default=>'Transfer' })->toJson() !!},
        datasets: [{
            data: {!! $revenueByPayment->pluck('total')->toJson() !!},
            backgroundColor: ['rgba(74,222,128,0.8)', 'rgba(168,85,247,0.8)', 'rgba(59,130,246,0.8)'],
            borderColor: ['#4ade80', '#c084fc', '#60a5fa'],
            borderWidth: 2,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        cutout: '65%',
        plugins: {
            legend: { position: 'bottom', labels: { color: '#94a3b8', padding: 16, font: { size: 12 } } },
            tooltip: { callbacks: { label: ctx => 'Rp ' + ctx.parsed.toLocaleString('id-ID') } }
        }
    }
});
@endif
</script>
@endpush
