@extends('layouts.admin')

@section('title', 'Data Booking Pelanggan')
@section('page-title', '📋 Data Booking Pelanggan')
@section('breadcrumb')
<span class="sep">›</span> <span>Booking</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Data Booking & Pengajuan</h1>
        <p>Kelola seluruh pengajuan dari pelanggan showroom.</p>
    </div>
</div>

<!-- Stats -->
<div class="admin-stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom:20px;">
    <div class="admin-stat-card warning">
        <div class="stat-icon-box">⏳</div>
        <div class="stat-detail"><h4>Menunggu</h4><p>{{ $pending }}</p></div>
    </div>
    <div class="admin-stat-card primary">
        <div class="stat-icon-box">📞</div>
        <div class="stat-detail"><h4>Dihubungi</h4><p>{{ $contacted }}</p></div>
    </div>
    <div class="admin-stat-card success">
        <div class="stat-icon-box">✅</div>
        <div class="stat-detail"><h4>Selesai</h4><p>{{ $completed }}</p></div>
    </div>
    <div class="admin-stat-card">
        <div class="stat-icon-box">📊</div>
        <div class="stat-detail"><h4>Total</h4><p>{{ $totalBookings }}</p></div>
    </div>
</div>

<div class="admin-card">
    <!-- Filter Bar -->
    <form method="GET" class="filter-bar">
        <input type="text" name="search" class="filter-input" placeholder="🔍 Cari nama / email / telp..."
            value="{{ request('search') }}">
        <select name="status" class="filter-input" style="min-width:130px;">
            <option value="">Semua Status</option>
            <option value="pending"   {{ request('status')==='pending'   ? 'selected':'' }}>Menunggu</option>
            <option value="contacted" {{ request('status')==='contacted' ? 'selected':'' }}>Dihubungi</option>
            <option value="completed" {{ request('status')==='completed' ? 'selected':'' }}>Selesai</option>
            <option value="cancelled" {{ request('status')==='cancelled' ? 'selected':'' }}>Dibatalkan</option>
        </select>
        <select name="type" class="filter-input" style="min-width:130px;">
            <option value="">Semua Tipe</option>
            <option value="purchase"  {{ request('type')==='purchase'  ? 'selected':'' }}>Pembelian</option>
            <option value="test-ride" {{ request('type')==='test-ride' ? 'selected':'' }}>Test Ride</option>
            <option value="loan"      {{ request('type')==='loan'      ? 'selected':'' }}>Kredit</option>
            <option value="transfer"  {{ request('type')==='transfer'  ? 'selected':'' }}>Transfer Bank</option>
        </select>
        <button type="submit" class="filter-btn">Filter</button>
        <a href="{{ route('admin.bookings') }}" class="filter-btn-reset">Reset</a>
        <span style="margin-left:auto; font-size:13px; color:#64748b;">{{ $inquiries->count() }} hasil</span>
    </form>

    @if($inquiries->isEmpty())
        <div class="admin-empty">
            <span>📭</span>
            <h4>Tidak Ditemukan</h4>
            <p>Tidak ada pengajuan yang sesuai dengan filter Anda.</p>
        </div>
    @else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Pelanggan</th>
                    <th>Motor Pilihan</th>
                    <th>Tipe Pengajuan</th>
                    <th>Detail</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Ubah Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($inquiries as $i => $inq)
                <tr>
                    <td style="color:#475569">{{ $i+1 }}</td>
                    <td>
                        <strong style="color:#f1f5f9">{{ $inq->name }}</strong><br>
                        <small style="color:#64748b">📞 {{ $inq->phone }}</small><br>
                        <small style="color:#64748b">✉️ {{ $inq->email }}</small>
                    </td>
                    <td>
                        <strong>{{ $inq->motorcycle->brand }} {{ $inq->motorcycle->model }}</strong><br>
                        <small style="color:#4ade80">Rp {{ number_format($inq->motorcycle->price,0,',','.') }}</small>
                    </td>
                    <td>
                        @if($inq->type==='purchase')
                            <span class="type-pill type-purchase">🛍️ Pembelian</span>
                        @elseif($inq->type==='test-ride')
                            <span class="type-pill type-test-ride">🏍️ Test Ride</span>
                        @elseif($inq->type==='transfer')
                            <span class="type-pill" style="background:rgba(239,68,68,0.15); color:#fca5a5; border:1px solid rgba(239,68,68,0.3);">🔄 Transfer Bank</span>
                        @else
                            <span class="type-pill type-loan">🏦 Kredit</span>
                        @endif
                    </td>
                    <td style="max-width:200px">
                        @if($inq->type==='test-ride' && $inq->preferred_date)
                            <div style="font-size:12px; color:#fca5a5">
                                📅 {{ $inq->preferred_date->format('d M Y') }}
                            </div>
                        @endif
                        @if($inq->message)
                            <div style="font-size:12px; color:#64748b; font-style:italic; margin-top:4px;"
                                title="{{ $inq->message }}">
                                💬 "{{ Str::limit($inq->message, 50) }}"
                            </div>
                        @endif
                    </td>
                    <td style="white-space:nowrap; color:#64748b; font-size:12px">
                        {{ $inq->created_at->format('d M Y') }}<br>
                        {{ $inq->created_at->format('H:i') }}
                    </td>
                    <td>
                        <span class="status-pill {{ $inq->status }}">
                            @if($inq->status==='pending') ⏳ Baru
                            @elseif($inq->status==='contacted') 📞 Dihubungi
                            @elseif($inq->status==='completed') ✅ Selesai
                            @else ❌ Dibatalkan @endif
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('admin.bookings.status', $inq->id) }}" method="POST">
                            @csrf
                            <select name="status" class="status-select" onchange="this.form.submit()">
                                <option value="pending"   {{ $inq->status==='pending'   ? 'selected':'' }}>⏳ Baru</option>
                                <option value="contacted" {{ $inq->status==='contacted' ? 'selected':'' }}>📞 Dihubungi</option>
                                <option value="completed" {{ $inq->status==='completed' ? 'selected':'' }}>✅ Selesai</option>
                                <option value="cancelled" {{ $inq->status==='cancelled' ? 'selected':'' }}>❌ Batal</option>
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
@endsection
