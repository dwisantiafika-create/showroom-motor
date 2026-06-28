@extends('layouts.admin')

@section('title', 'Kelola Motor')
@section('page-title', '🏍️ Kelola Data Motor')
@section('breadcrumb')
<span class="sep">›</span> <span>Motor</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Katalog Motor</h1>
        <p>{{ $motorcycles->count() }} motor terdaftar di showroom.</p>
    </div>
    <a href="{{ route('admin.motors.create') }}" class="btn btn-primary">➕ Tambah Motor Baru</a>
</div>

<div class="admin-card">
    @if($motorcycles->isEmpty())
        <div class="admin-empty">
            <span>🏍️</span>
            <h4>Belum Ada Motor</h4>
            <p>Klik tombol "Tambah Motor Baru" untuk mulai mengisi katalog.</p>
        </div>
    @else
    <div class="admin-table-wrap">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Motor</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th>Mesin</th>
                    <th>Transmisi</th>
                    <th>Unggulan</th>
                    <th>Pengajuan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($motorcycles as $i => $m)
                <tr>
                    <td style="color:#475569">{{ $i+1 }}</td>
                    <td>
                        @if($m->image)
                            <img src="{{ $m->image }}" alt="{{ $m->model }}"
                                style="width:48px; height:40px; object-fit:cover; border-radius:8px; margin-right:10px; vertical-align:middle;"
                                onerror="this.style.display='none'">
                        @endif
                        <strong>{{ $m->brand }}</strong><br>
                        <small style="color:#64748b">{{ $m->model }}</small>
                    </td>
                    <td>
                        <span style="background:rgba(99,102,241,0.12); color:#a5b4fc; padding:3px 10px; border-radius:8px; font-size:11px;">
                            {{ $m->category }}
                        </span>
                    </td>
                    <td style="color:#4ade80; font-weight:600; white-space:nowrap">
                        Rp {{ number_format($m->price,0,',','.') }}
                    </td>
                    <td>{{ $m->engine_cc }} cc</td>
                    <td>{{ $m->transmission }}</td>
                    <td>
                        @if($m->is_featured)
                            <span class="featured-badge">⭐ Unggulan</span>
                        @else
                            <span style="color:#475569; font-size:12px">—</span>
                        @endif
                    </td>
                    <td>
                        <span style="background:rgba(59,130,246,0.12); color:#60a5fa; padding:3px 10px; border-radius:8px; font-size:12px;">
                            {{ $m->inquiries_count ?? $m->inquiries()->count() }} pengajuan
                        </span>
                    </td>
                    <td>
                        <div style="display:flex; gap:6px;">
                            <a href="{{ route('admin.motors.edit', $m->id) }}" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <form id="del-{{ $m->id }}" action="{{ route('admin.motors.destroy', $m->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="button" onclick="confirmDelete('del-{{ $m->id }}')"
                                    class="btn btn-danger btn-sm">🗑️</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif
</div>
@endsection
