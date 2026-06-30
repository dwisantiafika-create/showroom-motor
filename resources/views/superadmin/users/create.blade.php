@extends('layouts.superadmin')

@section('title', 'Tambah Admin Baru')
@section('page-title', '➕ Tambah Admin Baru')

@section('breadcrumb')
    <span> / </span> <a href="{{ route('superadmin.users') }}">Pengguna</a>
    <span> / </span> Tambah Admin
@endsection

@section('content')
<div style="max-width:680px;margin:0 auto;">

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>👤 Informasi Akun Admin Baru</h3>
        </div>
        <div class="admin-card-body">

            @if($errors->any())
            <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.2);border-radius:10px;padding:14px 18px;margin-bottom:20px;">
                <p style="color:#f87171;font-weight:600;margin-bottom:8px;">⚠️ Mohon perbaiki kesalahan berikut:</p>
                <ul style="margin:0;padding-left:18px;">
                    @foreach($errors->all() as $error)
                        <li style="color:#fca5a5;font-size:13px;">{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form method="POST" action="{{ route('superadmin.users.store') }}" style="display:flex;flex-direction:column;gap:18px;">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NAMA LENGKAP *</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                            placeholder="Nama lengkap admin"
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ROLE *</label>
                        <select name="role" required
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                            <option value="admin" {{ old('role','admin')==='admin' ? 'selected' : '' }}>🛡️ Admin</option>
                            <option value="super_admin" {{ old('role')==='super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">EMAIL *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        placeholder="email@showroom.com"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NOMOR TELEPON</label>
                    <input type="text" name="phone" value="{{ old('phone') }}"
                        placeholder="08xxxxxxxxxx"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ALAMAT</label>
                    <textarea name="address" rows="2"
                        placeholder="Alamat lengkap (opsional)"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;resize:vertical;">{{ old('address') }}</textarea>
                </div>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">PASSWORD *</label>
                        <input type="password" name="password" required minlength="8"
                            placeholder="Minimal 8 karakter"
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">KONFIRMASI PASSWORD *</label>
                        <input type="password" name="password_confirmation" required
                            placeholder="Ulangi password"
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                </div>

                <div style="background:rgba(245,166,35,0.05);border:1px solid rgba(245,166,35,0.15);border-radius:10px;padding:12px 16px;">
                    <p style="color:#f5a623;font-size:12px;margin:0;">💡 <strong>Catatan:</strong> Akun admin yang dibuat akan langsung bisa login ke panel admin showroom menggunakan email dan password yang telah ditentukan.</p>
                </div>

                <div style="display:flex;gap:12px;justify-content:flex-end;padding-top:8px;">
                    <a href="{{ route('superadmin.users') }}" class="btn" style="background:#221b00;color:#d97706;border:1px solid #2a1f00;">← Batal</a>
                    <button type="submit" class="btn btn-primary">✅ Buat Akun Admin</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
