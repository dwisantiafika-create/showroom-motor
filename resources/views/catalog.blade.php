@extends('layouts.app')

@section('title', 'Katalog Motor Premium - Den Jaya Motor Pekanbaru')
@section('meta_description', 'Temukan ratusan pilihan motor premium di Den Jaya Motor Pekanbaru. Filter berdasarkan brand, kategori, dan harga. Booking test ride langsung online!')

@section('content')

{{-- ===================== CATALOG HEADER ===================== --}}
<section class="catalog-hero">
    <div class="container">
        <div class="catalog-hero-inner">
            <div>
                <span class="hero-badge">🏍️ {{ $motorcycles->total() }} Motor Tersedia</span>
                <h1 class="page-title" style="margin:12px 0 8px">Katalog Motor Premium</h1>
                <p style="color:var(--text-muted);font-size:1rem;">Temukan motor dengan performa dan gaya terbaik sesuai karakter Anda.</p>
            </div>
            @auth
            <a href="{{ route('customer.dashboard') }}" class="btn btn-secondary">
                📋 Lihat Status Booking Saya
            </a>
            @else
            <a href="{{ route('register') }}" class="btn btn-primary">
                👤 Daftar untuk Booking
            </a>
            @endauth
        </div>
    </div>
</section>

{{-- ===================== CATALOG CONTENT ===================== --}}
<section class="catalog-section">
    <div class="container">
        <div class="catalog-layout">

            {{-- ---- SIDEBAR FILTER ---- --}}
            <aside class="catalog-sidebar">
                <form action="{{ route('catalog') }}" method="GET" class="filter-form" id="filterForm">
                    <div class="filter-header">
                        <h3 class="filter-title">🔍 Filter Pencarian</h3>
                        @if(request()->hasAny(['search','brand','category','min_price','max_price','sort']))
                        <a href="{{ route('catalog') }}" class="filter-reset-link">Reset Semua</a>
                        @endif
                    </div>

                    {{-- Active filter badges --}}
                    @if(request()->hasAny(['search','brand','category']))
                    <div class="active-filters">
                        @if(request('search'))<span class="active-filter-badge">🔍 {{ request('search') }}</span>@endif
                        @if(request('brand'))<span class="active-filter-badge">🏷️ {{ request('brand') }}</span>@endif
                        @if(request('category'))<span class="active-filter-badge">📁 {{ request('category') }}</span>@endif
                    </div>
                    @endif

                    <div class="filter-group">
                        <label for="search">Cari Motor</label>
                        <input type="text" name="search" id="search" placeholder="Contoh: Ninja, Scoopy..." value="{{ request('search') }}" class="form-control">
                    </div>

                    <div class="filter-group">
                        <label for="brand">Brand / Pabrikan</label>
                        <select name="brand" id="brand" class="form-control">
                            <option value="">Semua Brand</option>
                            @foreach($brands as $brand)
                            <option value="{{ $brand }}" {{ request('brand') === $brand ? 'selected' : '' }}>{{ $brand }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label for="category">Kategori Motor</label>
                        <select name="category" id="category" class="form-control">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $cat)
                            <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Range Harga (Rp)</label>
                        <div class="price-range-inputs">
                            <input type="number" name="min_price" placeholder="Min" value="{{ request('min_price') }}" class="form-control" step="1000000">
                            <input type="number" name="max_price" placeholder="Max" value="{{ request('max_price') }}" class="form-control" step="1000000">
                        </div>
                    </div>

                    <div class="filter-group">
                        <label for="sort">Urutkan</label>
                        <select name="sort" id="sort" class="form-control">
                            <option value="latest"    {{ request('sort','latest') === 'latest'     ? 'selected' : '' }}>🕐 Terbaru</option>
                            <option value="price_asc" {{ request('sort') === 'price_asc'  ? 'selected' : '' }}>💰 Harga: Terendah</option>
                            <option value="price_desc"{{ request('sort') === 'price_desc' ? 'selected' : '' }}>💎 Harga: Tertinggi</option>
                            <option value="cc_desc"   {{ request('sort') === 'cc_desc'    ? 'selected' : '' }}>⚡ CC: Terbesar</option>
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn btn-primary w-full">Terapkan Filter</button>
                        <a href="{{ route('catalog') }}" class="btn btn-secondary w-full text-center">Reset</a>
                    </div>
                </form>

                {{-- Quick Category Shortcuts --}}
                <div class="quick-cats" style="margin-top:24px;border-top:1px solid var(--border-color);padding-top:20px;">
                    <p style="font-size:12px;color:var(--text-muted);font-weight:600;text-transform:uppercase;letter-spacing:1px;margin-bottom:12px;">Kategori Populer</p>
                    @foreach($categories as $cat)
                    <a href="{{ route('catalog', ['category' => $cat]) }}" class="quick-cat-btn {{ request('category') === $cat ? 'active' : '' }}">
                        {{ $cat }}
                    </a>
                    @endforeach
                </div>
            </aside>

            {{-- ---- PRODUCT GRID ---- --}}
            <div class="catalog-content">

                {{-- Results Bar --}}
                <div class="catalog-results-bar">
                    <p class="results-count">
                        Menampilkan <strong>{{ $motorcycles->count() }}</strong> dari <strong>{{ $motorcycles->total() }}</strong> motor
                        @if(request('brand') || request('category') || request('search'))
                        <span style="color:var(--primary)"> · Filter aktif</span>
                        @endif
                    </p>
                    <div class="view-toggle">
                        <button class="view-btn active" id="gridView" title="Grid View">⊞</button>
                        <button class="view-btn" id="listView" title="List View">☰</button>
                    </div>
                </div>

                @if($motorcycles->isEmpty())
                <div class="empty-state">
                    <span class="empty-icon">🔍</span>
                    <h3>Motor Tidak Ditemukan</h3>
                    <p>Tidak ada motor yang cocok dengan filter Anda. Coba ubah kriteria pencarian atau reset filter.</p>
                    <a href="{{ route('catalog') }}" class="btn btn-primary" style="margin-top:20px;">Lihat Semua Motor</a>
                </div>
                @else
                <div class="motor-grid" id="motorGrid">
                    @foreach($motorcycles as $motor)
                    <div class="motor-card">
                        <div class="motor-card-image">
                            <img src="{{ $motor->image }}" alt="{{ $motor->brand }} {{ $motor->model }}"
                                 loading="lazy"
                                 onerror="this.src='https://placehold.co/600x400/161b26/f97316?text={{ urlencode($motor->model) }}'">
                            <span class="motor-card-badge">{{ $motor->category }}</span>
                            @if($motor->is_featured)
                            <span class="motor-featured-star">⭐ Unggulan</span>
                            @endif
                        </div>
                        <div class="motor-card-info">
                            <span class="motor-card-brand">{{ $motor->brand }}</span>
                            <h3 class="motor-card-title">{{ $motor->model }}</h3>
                            <div class="motor-card-specs">
                                <span>⚙️ {{ $motor->engine_cc }} CC</span>
                                <span>⚡ {{ $motor->transmission }}</span>
                            </div>
                            <div class="motor-card-footer">
                                <span class="motor-card-price">Rp {{ number_format($motor->price, 0, ',', '.') }}</span>
                                <a href="{{ route('detail', $motor->id) }}" class="btn btn-sm btn-primary">Detail →</a>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="pagination-wrapper">
                    {{ $motorcycles->appends(request()->query())->links() }}
                </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
// Grid / List view toggle
const gridBtn = document.getElementById('gridView');
const listBtn = document.getElementById('listView');
const motorGrid = document.getElementById('motorGrid');

if(gridBtn && listBtn && motorGrid) {
    gridBtn.addEventListener('click', () => {
        motorGrid.classList.remove('motor-list');
        gridBtn.classList.add('active');
        listBtn.classList.remove('active');
    });
    listBtn.addEventListener('click', () => {
        motorGrid.classList.add('motor-list');
        listBtn.classList.add('active');
        gridBtn.classList.remove('active');
    });
}

// Auto-submit filter on change
['brand','category','sort'].forEach(id => {
    const el = document.getElementById(id);
    if(el) el.addEventListener('change', () => document.getElementById('filterForm').submit());
});
</script>
@endpush
