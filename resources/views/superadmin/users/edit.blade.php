@extends('layouts.superadmin')

@section('title', 'Edit Pengguna')
@section('page-title', '✏️ Edit Pengguna')

@section('breadcrumb')
    <span> / </span> <a href="{{ route('superadmin.users') }}">Pengguna</a>
    <span> / </span> Edit: {{ $user->name }}
@endsection

@section('content')
<div style="max-width:680px;margin:0 auto;">

    <div class="admin-card">
        <div class="admin-card-header">
            <h3>
                @if($user->role === 'super_admin') 👑
                @elseif($user->role === 'admin') 🛡️
                @else 🙋
                @endif
                Edit Akun: <span style="color:#fbbf24">{{ $user->name }}</span>
            </h3>
            @if($user->role === 'super_admin')
                <span class="role-badge super-admin">👑 Super Admin</span>
            @elseif($user->role === 'admin')
                <span class="role-badge admin">🛡️ Admin</span>
            @else
                <span class="role-badge customer">🙋 Pelanggan</span>
            @endif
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

            <form method="POST" action="{{ route('superadmin.users.update', $user->id) }}" style="display:flex;flex-direction:column;gap:18px;">
                @csrf @method('PUT')

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NAMA LENGKAP *</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                    </div>
                    <div>
                        <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ROLE *</label>
                        <select name="role" required
                            @if($user->id === auth()->id()) disabled @endif
                            style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;opacity:{{ $user->id === auth()->id() ? '0.6' : '1' }};">
                            <option value="super_admin" {{ old('role', $user->role)==='super_admin' ? 'selected' : '' }}>👑 Super Admin</option>
                            <option value="admin" {{ old('role', $user->role)==='admin' ? 'selected' : '' }}>🛡️ Admin</option>
                            <option value="customer" {{ old('role', $user->role)==='customer' ? 'selected' : '' }}>🙋 Pelanggan</option>
                        </select>
                        @if($user->id === auth()->id())
                            <input type="hidden" name="role" value="{{ $user->role }}">
                            <p style="color:#78350f;font-size:11px;margin-top:4px;">⚠️ Role Anda tidak dapat diubah.</p>
                        @endif
                    </div>
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">EMAIL *</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" required
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">NOMOR TELEPON</label>
                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}"
                        placeholder="08xxxxxxxxxx"
                        style="width:100%;background:#120e01;border:1px solid #2a1f00;color:#fef3c7;padding:10px 14px;border-radius:8px;font-size:14px;outline:none;box-sizing:border-box;">
                </div>

                <div>
                    <label style="color:#92400e;font-size:12px;font-weight:600;display:block;margin-bottom:6px;">ALAMAT</label>
                    <textarea name="address" rows="2"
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

                <div style="display:flex;gap:12px;justify-content:space-between;padding-top:8px;align-items:center;">
                    <div>
                        @if($user->id !== auth()->id() && $user->role !== 'super_admin')
                        <form id="del-user" action="{{ route('superadmin.users.delete', $user->id) }}" method="POST" style="display:inline;">
                            @csrf @method('DELETE')
                            <button type="button" onclick="confirmDelete('del-user')"
                                style="background:rgba(239,68,68,0.1);color:#f87171;border:1px solid rgba(239,68,68,0.2);padding:8px 16px;border-radius:8px;font-size:13px;cursor:pointer;">
                                🗑️ Hapus Akun
                            </button>
                        </form>
                        @endif
                    </div>
                    <div style="display:flex;gap:12px;">
                        <a href="{{ route('superadmin.users') }}" class="btn" style="background:#221b00;color:#d97706;border:1px solid #2a1f00;">← Batal</a>
                        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Info Card -->
    <div class="admin-card" style="margin-top:16px;">
        <div class="admin-card-body">
            <div style="display:flex;gap:14px;">
                <span style="font-size:24px">📋</span>
                <div>
                    <p style="color:#fef3c7;font-weight:600;margin-bottom:4px;">Informasi Akun</p>
                    <p style="color:#92400e;font-size:13px;margin:0;">Bergabung: {{ $user->created_at->format('d F Y, H:i') }} WIB</p>
                    <p style="color:#92400e;font-size:13px;margin:0;">Terakhir diperbarui: {{ $user->updated_at->format('d F Y, H:i') }} WIB</p>
                    <p style="color:#92400e;font-size:13px;margin:0;">ID: #{{ $user->id }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
