@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page-title', '👤 Profil Admin')

@section('breadcrumb')
    <span>/</span>
    <span style="color:var(--text-light)">Profil Admin</span>
@endsection

@section('content')
<div class="admin-card" style="max-width: 600px; margin: 0 auto;">
    <div class="admin-card-header">
        <h3>Edit Profil Administrator</h3>
    </div>
    
    <div class="admin-card-body">
        
        @if ($errors->any())
            <div class="alert alert-danger" style="background: rgba(239,68,68,0.1); border:1px solid var(--danger); padding:16px; border-radius:8px; margin-bottom:20px; color:#fca5a5;">
                <ul style="margin-left: 20px;">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.profile.update') }}" method="POST">
            @csrf
            
            <div class="form-group" style="margin-bottom: 20px;">
                <label for="name" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Nama Lengkap <span style="color:var(--danger)">*</span></label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="email" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Alamat Email <span style="color:var(--danger)">*</span></label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">
            </div>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="phone" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Nomor WhatsApp</label>
                <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone', $user->phone) }}" placeholder="Contoh: 081234567890" style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">
                <small style="color:#64748b; font-size:12px; margin-top:6px; display:block;">Opsional. Digunakan untuk notifikasi penting.</small>
            </div>

            <div class="form-group" style="margin-bottom: 24px;">
                <label for="address" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Alamat</label>
                <textarea id="address" name="address" class="form-control" rows="3" style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">{{ old('address', $user->address) }}</textarea>
            </div>

            <hr style="border:0; height:1px; background:var(--border-color); margin: 30px 0;">
            
            <h4 style="margin-bottom:16px; color:var(--text-light);">Ubah Password</h4>
            <p style="font-size:13px; color:#64748b; margin-bottom:20px;">Biarkan kosong jika tidak ingin mengubah password saat ini.</p>

            <div class="form-group" style="margin-bottom: 20px;">
                <label for="password" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Password Baru</label>
                <input type="password" id="password" name="password" class="form-control" style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">
            </div>

            <div class="form-group" style="margin-bottom: 30px;">
                <label for="password_confirmation" style="display:block; margin-bottom:8px; color:var(--text-muted); font-size:14px;">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" style="width:100%; padding:12px 16px; background:rgba(0,0,0,0.2); border:1px solid var(--border-color); border-radius:8px; color:var(--text-light); transition:0.3s;">
            </div>

            <div style="display:flex; justify-content:flex-end;">
                <button type="submit" class="btn btn-primary" style="padding:12px 24px;">💾 Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endsection
