@extends('layouts.admin')

@section('title', 'Kelola Transaksi')
@section('page-title', '💳 Kelola Transaksi')
@section('breadcrumb')
<span class="sep">›</span> <span>Transaksi</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Data Transaksi Penjualan</h1>
        <p>Total revenue: <strong style="color:#4ade80">Rp {{ number_format($totalRevenue,0,',','.') }}</strong></p>
    </div>
    <a href="{{ route('admin.transactions.create') }}" class="btn btn-primary">➕ Buat Transaksi</a>
</div>

<!-- Stats -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(3, 1fr); margin-bottom:20px;">
    <div class="admin-stat-card warning">
        <div class="stat-icon-box">⏳</div>
        <div class="stat-detail"><h4>Menunggu</h4><p>{{ $totalPending }}</p><small>transaksi</small></div>
    </div>
    <div class="admin-stat-card success">
        <div class="stat-icon-box">✅</div>
        <div class="stat-detail"><h4>Selesai</h4><p>{{ $totalCompleted }}</p><small>transaksi</small></div>
    </div>
    <div class="admin-stat-card success">
        <div class="stat-icon-box">💰</div>
        <div class="stat-detail">
            <h4>Total Revenue</h4>
            <p style="font-size:16px">Rp {{ number_format($totalRevenue,0,',','.') }}</p>
            <small>dari transaksi selesai</small>
        </div>
    </div>
</div>

<div class="admin-card">
    <!-- Filter Bar -->
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="filter-input" placeholder="🔍 Cari nama / invoice..."
            value="{{ request('search') }}">
        <select name="status" class="filter-input" style="min-width:130px;">
            <option value="">Semua Status</option>
            <option value="pending"    {{ request('status')==='pending'    ? 'selected':'' }}>Menunggu</option>
            <option value="processing" {{ request('status')==='processing' ? 'selected':'' }}>Diproses</option>
            <option value="completed"  {{ request('status')==='completed'  ? 'selected':'' }}>Selesai</option>
            <option value="cancelled"  {{ request('status')==='cancelled'  ? 'selected':'' }}>Dibatalkan</option>
        </select>
        <select name="payment_method" class="filter-input" style="min-width:130px;">
            <option value="">Semua Pembayaran</option>
            <option value="cash"     {{ request('payment_method')==='cash'     ? 'selected':'' }}>Tunai</option>
            <option value="credit"   {{ request('payment_method')==='credit'   ? 'selected':'' }}>Kredit</option>
            <option value="transfer" {{ request('payment_method')==='transfer' ? 'selected':'' }}>Transfer</option>
        </select>
        <button type="submit" class="filter-btn">Filter</button>
        <a href="{{ route('admin.transactions') }}" class="filter-btn-reset">Reset</a>
        <span style="margin-left:auto; font-size:13px; color:#64748b;">{{ $transactions->count() }} hasil</span>
    </form>

    @if($transactions->isEmpty())
        <div class="admin-empty">
            <span>💳</span>
            <h4>Belum Ada Transaksi</h4>
            <p>Klik "Buat Transaksi" untuk mencatat penjualan pertama.</p>
        </div>
    @else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Invoice</th>
                    <th>Pelanggan</th>
                    <th>Motor</th>
                    <th>Harga Jual</th>
                    <th>Cara Bayar</th>
                    <th>Cicilan</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                    <th>Pembayaran</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $i => $trx)
                <tr>
                    <td style="color:#475569">{{ $i+1 }}</td>
                    <td>
                        <code style="color:#a5b4fc; font-size:12px; background:rgba(99,102,241,0.1);
                            padding:2px 8px; border-radius:6px;">
                            {{ $trx->invoice_number }}
                        </code>
                    </td>
                    <td>
                        <strong style="color:#f1f5f9">{{ $trx->customer_name }}</strong><br>
                        <small style="color:#64748b">{{ $trx->customer_phone }}</small>
                    </td>
                    <td>
                        <strong>{{ $trx->motorcycle->brand }} {{ $trx->motorcycle->model }}</strong>
                    </td>
                    <td style="color:#4ade80; font-weight:700; white-space:nowrap">
                        Rp {{ number_format($trx->selling_price,0,',','.') }}
                    </td>
                    <td>
                        @if($trx->payment_method==='cash')
                            <span class="type-pill type-cash">💵 Tunai</span>
                        @elseif($trx->payment_method==='credit')
                            <span class="type-pill type-credit">🏦 Kredit</span>
                        @else
                            <span class="type-pill type-transfer">🔄 Transfer</span>
                        @endif
                    </td>
                    <td style="font-size:12px; color:#94a3b8">
                        @if($trx->installment_months > 0)
                            DP: Rp {{ number_format($trx->down_payment,0,',','.') }}<br>
                            {{ $trx->installment_months }} bulan
                        @else
                            <span style="color:#4ade80">Lunas</span>
                        @endif
                    </td>
                    <td style="white-space:nowrap; color:#64748b; font-size:12px">
                        {{ $trx->created_at->format('d M Y') }}<br>
                        {{ $trx->created_at->format('H:i') }}
                    </td>
                    <td>
                        <span class="status-pill {{ $trx->status }}">
                            @if($trx->status==='pending') ⏳ Menunggu
                            @elseif($trx->status==='processing') 🔄 Diproses
                            @elseif($trx->status==='completed') ✅ Selesai
                            @else ❌ Batal @endif
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.transactions.status', $trx->id) }}" method="POST">
                            @csrf
                            <select name="status" class="status-select" onchange="this.form.submit()">
                                <option value="pending"    {{ $trx->status==='pending'    ? 'selected':'' }}>⏳ Menunggu</option>
                                <option value="processing" {{ $trx->status==='processing' ? 'selected':'' }}>🔄 Diproses</option>
                                <option value="completed"  {{ $trx->status==='completed'  ? 'selected':'' }}>✅ Selesai</option>
                                <option value="cancelled"  {{ $trx->status==='cancelled'  ? 'selected':'' }}>❌ Batal</option>
                            </select>
                        </form>
                    </td>
                    <td style="white-space:nowrap;">
                        @if($trx->snap_token && in_array($trx->status, ['pending','processing']))
                            <a href="{{ route('payment.show', $trx->invoice_number) }}"
                               target="_blank"
                               style="display:inline-flex; align-items:center; gap:5px;
                                      padding:6px 12px; border-radius:8px; font-size:12px; font-weight:600;
                                      background:linear-gradient(135deg,#6366f1,#a855f7); color:#fff;
                                      text-decoration:none; white-space:nowrap;
                                      box-shadow:0 3px 10px rgba(99,102,241,0.35);"
                               title="Buka Halaman Pembayaran Midtrans">
                                💳 Bayar
                            </a>
                        @elseif($trx->status === 'completed')
                            <span style="font-size:12px; color:#4ade80; font-weight:600;">✅ Lunas</span>
                        @elseif($trx->status === 'cancelled')
                            <span style="font-size:12px; color:#f87171;">❌ Batal</span>
                        @else
                            <span style="font-size:11px; color:#64748b;">— Tidak ada token</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
