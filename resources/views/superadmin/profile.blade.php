@extends('layouts.superadmin')

@section('title', 'Profil Saya')
@section('page-title', '👤 Profil Saya')

@section('breadcrumb')
    <span> / </span> Profil
@endsection

@section('content')
<div style="max-width:680px;margin:0 auto;">

    <!-- Profile Card -->
    <div class="admin-card" style="margin-bottom:20px;">
        <div style="padding:30px;display:flex;gap:20px;align-items:center;border-bottom:1px solid #2a1f00;">
            <div style="width:72px;height:72px;background:linear-gradient(135deg,#f5a623,#fbbf24);border-radius:18px;display:flex;align-items:center;justify-content:center;font-size:34px;box-shadow:0 4px 20px rgba(245,166,35,0.4);flex-shrink:0;">👑</div>
            <div>
                <h2 style="color:#fef3c7;margin:0;font-family:'Outfit',sans-serif;">{{ $user->name }}</h2>
                <span class="role-badge super-admin" style="margin-top:6px;display:inline-flex;">👑 Pemilik Showroom</span>
                <p style="color:#78350f;font-size:12px;margin-top:8px;">Bergabung sejak {{ $user->created_at->format('d F Y') }}</p>
            </div>
        </div>
        <div class="admin-card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                <div style="background:#120e01;border-radius:10px;padding:14px;">
                    <p style="color:#78350f;font-size:11px;font-weight:600;margin-bottom:4px;">EMAIL</p>
                    <p style="color:#fef3c7;font-size:14px;margin:0;">{{ $user->email }}</p>
                </div>
                <div style="background:#120e01;border-radius:10px;padding:14px;">
                    <p style="color:#78350f;font-size:11px;font-weight:600;margin-bottom:4px;">TELEPON</p>
                    <p style="color:#fef3c7;font-size:14px;margin:0;">{{ $user->phone ?? 'Belum diisi' }}</p>
                </div>
                <div style="background:#120e01;border-radius:10px;padding:14px;grid-column:span 2;">
                    <p style="color:#78350f;font-size:11px;font-weight:600;margin-bottom:4px;">ALAMAT</p>
                    <p style="color:#fef3c7;font-size:14px;margin:0;">{{ $user->address ?? 'Belum diisi' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit Profile Form -->
    <div class="admin-card">
        <div class="admin-card-header">
            <h3>✏️ Edit Profil</h3>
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

            <form method="POST" action="{{ route('superadmin.profile.update') }}" style="display:flex;flex-direction:column;gap:18px;">
                @csrf

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NAMA LENGKAP *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">EMAIL *</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NOMOR TELEPON</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        placeholder="08xxxxxxxxxx"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ALAMAT</label>
                    <textarea name="address" rows="3"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;resize:vertical;">{{ old('address', $user->address) }}</textarea>
                </div>

                <div style="border-top:1px solid #2a1f00;padding-top:18px;">
                    <p style="color:#92400e;font-size:12px;font-weight:600;margin-bottom:12px;">GANTI PASSWORD <span style="color:#78350f;font-weight:400;">(kosongkan jika tidak ingin mengubah)</span></p>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                        <div>
                            <label style="color:#92400e;font-size:12px;font-weight:500;display:block;margin-bottom:6px;">Password Baru</label>
                            <input type="password" name="password" minlength="8"
                                placeholder="Min. 8 karakter"
                                style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                        </div>
                        <div>
                            <label style="color:#92400e;font-size:12px;font-weight:500;display:block;margin-bottom:6px;">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                placeholder="Ulangi password baru"
                                style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                        </div>
                    </div>
                </div>

                <div style="display:flex;justify-content:flex-end;padding-top:8px;">
                    <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

</div>
@endsection
