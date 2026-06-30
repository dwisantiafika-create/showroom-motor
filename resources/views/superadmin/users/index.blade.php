@extends('layouts.superadmin')

@section('title', 'Kelola Pengguna')
@section('page-title', '👥 Kelola Pengguna')

@section('breadcrumb')
    <span> / </span> Pengguna
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Kelola Pengguna</h1>
        <p>Pantau dan kelola semua akun pengguna sistem showroom.</p>
    </div>
    <a href="{{ route('superadmin.users.create') }}" class="btn btn-primary">➕ Tambah Admin Baru</a>
</div>

<!-- Stats Row -->
<div class="sa-stats-grid" style="grid-template-columns: repeat(4, 1fr); margin-bottom:20px;">
    <div class="sa-stat-card gold">
        <div class="sa-stat-icon">👥</div>
        <div>
            <p class="sa-stat-label">TOTAL PENGGUNA</p>
            <p class="sa-stat-value">{{ $totalUsers }}</p>
        </div>
    </div>
    <div class="sa-stat-card gold">
        <div class="sa-stat-icon">👑</div>
        <div>
            <p class="sa-stat-label">SUPER ADMIN</p>
            <p class="sa-stat-value">{{ $totalSuperAdmins }}</p>
        </div>
    </div>
    <div class="sa-stat-card blue">
        <div class="sa-stat-icon">🛡️</div>
        <div>
            <p class="sa-stat-label">ADMIN</p>
            <p class="sa-stat-value">{{ $totalAdmins }}</p>
        </div>
    </div>
    <div class="sa-stat-card green">
        <div class="sa-stat-icon">🙋</div>
        <div>
            <p class="sa-stat-label">PELANGGAN</p>
            <p class="sa-stat-value">{{ $totalCustomers }}</p>
        </div>
    </div>
</div>

<!-- Filter -->
<div class="admin-card" style="margin-bottom:20px;">
    <div class="admin-card-body">
        <form method="GET" action="{{ route('superadmin.users') }}" style="display:flex;gap:12px;flex-wrap:wrap;align-items:flex-end;">
            <div style="flex:1;min-width:200px;">
                <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">CARI</label>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama, email, atau telepon..."
                    style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:8px 14px;border-radius:8px;font-size:14px;outline:none;">
            </div>
            <div style="min-width:160px;">
                <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ROLE</label>
                <select name="role" style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:8px 14px;border-radius:8px;font-size:14px;outline:none;">
                    <option value="">Semua Role</option>
                    <option value="super_admin" {{ request('role')==='super_admin' ? 'selected' : '' }}>Super Admin</option>
                    <option value="admin" {{ request('role')==='admin' ? 'selected' : '' }}>Admin</option>
                    <option value="customer" {{ request('role')==='customer' ? 'selected' : '' }}>Pelanggan</option>
                </select>
            </div>
            <div style="display:flex;gap:8px;">
                <button type="submit" class="btn btn-primary">🔍 Filter</button>
                <a href="{{ route('superadmin.users') }}" class="btn" style="background:#221b00;color:#d97706;border:1px solid #2a1f00;">Reset</a>
            </div>
        </form>
    </div>
</div>

<!-- Users Table -->
<div class="admin-card">
    <div class="admin-card-header">
        <h3>Daftar Pengguna ({{ $users->total() }} total)</h3>
    </div>
    @if($users->isEmpty())
        <div class="admin-empty">
            <span>👥</span>
            <h4>Tidak Ada Pengguna Ditemukan</h4>
            <p>Coba ubah filter pencarian Anda.</p>
        </div>
    @else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Telepon</th>
                    <th>Role</th>
                    <th>Bergabung</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $i => $u)
                <tr>
                    <td style="color:#78350f">{{ $users->firstItem() + $i }}</td>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px;">
                            <div style="width:34px;height:34px;border-radius:8px;background:{{ $u->role==='super_admin' ? 'rgba(245,166,35,0.15)' : ($u->role==='admin' ? 'rgba(99,102,241,0.15)' : 'rgba(34,197,94,0.1)') }};display:flex;align-items:center;justify-content:center;font-size:16px;flex-shrink:0;">
                                {{ $u->role==='super_admin' ? '👑' : ($u->role==='admin' ? '🛡️' : '🙋') }}
                            </div>
                            <span style="color:#fef3c7;font-weight:600;">{{ $u->name }}</span>
                        </div>
                    </td>
                    <td style="font-size:13px;">{{ $u->email }}</td>
                    <td style="font-size:13px;">{{ $u->phone ?? '-' }}</td>
                    <td>
                        @if($u->role === 'super_admin')
                            <span class="role-badge super-admin">👑 Super Admin</span>
                        @elseif($u->role === 'admin')
                            <span class="role-badge admin">🛡️ Admin</span>
                        @else
                            <span class="role-badge customer">🙋 Pelanggan</span>
                        @endif
                    </td>
                    <td style="color:#78350f;font-size:12px;">{{ $u->created_at->format('d M Y') }}</td>
                    <td>
                        <div style="display:flex;gap:6px;align-items:center;">
                            @if($u->id !== auth()->id() && $u->role !== 'super_admin' || $u->id === auth()->id())
                                <a href="{{ route('superadmin.users.edit', $u->id) }}"
                                   style="background:rgba(245,166,35,0.12);color:#fbbf24;border:1px solid rgba(245,166,35,0.2);padding:4px 10px;border-radius:6px;font-size:12px;text-decoration:none;">
                                    ✏️ Edit
                                </a>
                            @endif
                            @if($u->id !== auth()->id() && $u->role !== 'super_admin')
                                <form id="del-{{ $u->id }}" action="{{ route('superadmin.users.delete', $u->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="button"
                                        onclick="confirmDelete('del-{{ $u->id }}')"
                                        style="background:rgba(239,68,68,0.1);color:#f87171;border:1px solid rgba(239,68,68,0.2);padding:4px 10px;border-radius:6px;font-size:12px;cursor:pointer;">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            @elseif($u->id === auth()->id())
                                <span style="color:#78350f;font-size:11px;">Anda</span>
                            @elseif($u->role === 'super_admin')
                                <span style="color:#78350f;font-size:11px;">Terlindungi</span>
                            @endif
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if($users->hasPages())
    <div style="padding:16px 20px;border-top:1px solid #2a1f00;">
        {{ $users->withQueryString()->links('vendor.pagination.default') }}
    </div>
    @endif
    @endif
</div>
@endsection
