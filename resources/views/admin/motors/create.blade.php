@extends('layouts.admin')

@section('title', 'Tambah Motor Baru')
@section('page-title', '➕ Tambah Motor Baru')
@section('breadcrumb')
<span class="sep">›</span> <a href="{{ route('admin.motors') }}">Motor</a>
<span class="sep">›</span> <span>Tambah</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Tambah Motor Baru</h1>
        <p>Isi data motor yang akan ditampilkan di katalog.</p>
    </div>
    <a href="{{ route('admin.motors') }}" class="btn btn-warning">← Kembali</a>
</div>

<form action="{{ route('admin.motors.store') }}" method="POST">
    @csrf
    <div class="admin-card">
        <div class="admin-card-header"><h3>📋 Informasi Dasar Motor</h3></div>
        <div class="admin-card-body">
            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label>Brand / Merk <span style="color:#ef4444">*</span></label>
                    <input type="text" name="brand" class="admin-input" value="{{ old('brand') }}"
                        placeholder="Contoh: Honda, Yamaha, Kawasaki" required>
                    @error('brand') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Model <span style="color:#ef4444">*</span></label>
                    <input type="text" name="model" class="admin-input" value="{{ old('model') }}"
                        placeholder="Contoh: Nmax, PCX160, Vario 125" required>
                    @error('model') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Kategori <span style="color:#ef4444">*</span></label>
                    <select name="category" class="admin-select" required>
                        <option value="">Pilih Kategori</option>
                        @foreach(['Skutik', 'Sport', 'Naked', 'Adventure', 'Classic', 'Trail', 'Bebek'] as $cat)
                            <option value="{{ $cat }}" {{ old('category')===$cat ? 'selected':'' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Harga (Rp) <span style="color:#ef4444">*</span></label>
                    <input type="number" name="price" class="admin-input" value="{{ old('price') }}"
                        placeholder="Contoh: 25000000" min="0" required>
                    @error('price') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Kapasitas Mesin (cc) <span style="color:#ef4444">*</span></label>
                    <input type="number" name="engine_cc" class="admin-input" value="{{ old('engine_cc') }}"
                        placeholder="Contoh: 125, 155, 250" min="0" required>
                    @error('engine_cc') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Transmisi <span style="color:#ef4444">*</span></label>
                    <select name="transmission" class="admin-select" required>
                        <option value="">Pilih Transmisi</option>
                        @foreach(['Otomatis (CVT)', 'Manual 5 Percepatan', 'Manual 6 Percepatan', 'Manual 4 Percepatan', 'Semi-Otomatis'] as $t)
                            <option value="{{ $t }}" {{ old('transmission')===$t ? 'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('transmission') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Tenaga Mesin <span style="color:#ef4444">*</span></label>
                    <input type="text" name="power" class="admin-input" value="{{ old('power') }}"
                        placeholder="Contoh: 11.4 kW @ 8.500 rpm" required>
                    @error('power') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>URL Gambar</label>
                    <input type="text" name="image" class="admin-input" value="{{ old('image') }}"
                        placeholder="Masukkan URL gambar motor (https://...)">
                    @error('image') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group full-width">
                    <label>Deskripsi Motor</label>
                    <textarea name="description" class="admin-textarea" placeholder="Deskripsi singkat tentang motor ini...">{{ old('description') }}</textarea>
                    @error('description') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group full-width">
                    <label class="form-check-label">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                            {{ old('is_featured') ? 'checked' : '' }}>
                        ⭐ Tampilkan sebagai motor unggulan di halaman utama
                    </label>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-top:8px;">
        <button type="submit" class="btn btn-primary">💾 Simpan Motor</button>
        <a href="{{ route('admin.motors') }}" class="btn btn-warning">Batal</a>
    </div>
</form>
@endsection
