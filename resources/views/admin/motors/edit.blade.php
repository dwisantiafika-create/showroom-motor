@extends('layouts.admin')

@section('title', 'Edit Motor')
@section('page-title', '✏️ Edit Motor')
@section('breadcrumb')
<span class="sep">›</span> <a href="{{ route('admin.motors') }}">Motor</a>
<span class="sep">›</span> <span>Edit {{ $motorcycle->brand }} {{ $motorcycle->model }}</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Edit: {{ $motorcycle->brand }} {{ $motorcycle->model }}</h1>
        <p>Perbarui informasi motor di katalog.</p>
    </div>
    <a href="{{ route('admin.motors') }}" class="btn btn-warning">← Kembali</a>
</div>

<form action="{{ route('admin.motors.update', $motorcycle->id) }}" method="POST">
    @csrf @method('PUT')
    <div class="admin-card">
        <div class="admin-card-header"><h3>📋 Informasi Dasar Motor</h3></div>
        <div class="admin-card-body">
            <div class="admin-form-grid">
                <div class="admin-form-group">
                    <label>Brand / Merk <span style="color:#ef4444">*</span></label>
                    <input type="text" name="brand" class="admin-input"
                        value="{{ old('brand', $motorcycle->brand) }}" required>
                    @error('brand') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Model <span style="color:#ef4444">*</span></label>
                    <input type="text" name="model" class="admin-input"
                        value="{{ old('model', $motorcycle->model) }}" required>
                    @error('model') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Kategori <span style="color:#ef4444">*</span></label>
                    <select name="category" class="admin-select" required>
                        @foreach(['Skutik', 'Sport', 'Naked', 'Adventure', 'Classic', 'Trail', 'Bebek'] as $cat)
                            <option value="{{ $cat }}"
                                {{ old('category', $motorcycle->category)===$cat ? 'selected':'' }}>{{ $cat }}</option>
                        @endforeach
                    </select>
                    @error('category') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Harga (Rp) <span style="color:#ef4444">*</span></label>
                    <input type="number" name="price" class="admin-input"
                        value="{{ old('price', $motorcycle->price) }}" min="0" required>
                    @error('price') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Kapasitas Mesin (cc) <span style="color:#ef4444">*</span></label>
                    <input type="number" name="engine_cc" class="admin-input"
                        value="{{ old('engine_cc', $motorcycle->engine_cc) }}" min="0" required>
                    @error('engine_cc') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Transmisi <span style="color:#ef4444">*</span></label>
                    <select name="transmission" class="admin-select" required>
                        @foreach(['Otomatis (CVT)', 'Manual 5 Percepatan', 'Manual 6 Percepatan', 'Manual 4 Percepatan', 'Semi-Otomatis'] as $t)
                            <option value="{{ $t }}"
                                {{ old('transmission', $motorcycle->transmission)===$t ? 'selected':'' }}>{{ $t }}</option>
                        @endforeach
                    </select>
                    @error('transmission') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>Tenaga Mesin <span style="color:#ef4444">*</span></label>
                    <input type="text" name="power" class="admin-input"
                        value="{{ old('power', $motorcycle->power) }}" required>
                    @error('power') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group">
                    <label>URL Gambar</label>
                    <input type="text" name="image" class="admin-input"
                        value="{{ old('image', $motorcycle->image) }}"
                        placeholder="https://...">
                    @if($motorcycle->image)
                        <img src="{{ $motorcycle->image }}" alt="preview"
                            style="margin-top:8px; height:60px; border-radius:8px; object-fit:cover;"
                            onerror="this.style.display='none'">
                    @endif
                    @error('image') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group full-width">
                    <label>Deskripsi Motor</label>
                    <textarea name="description" class="admin-textarea">{{ old('description', $motorcycle->description) }}</textarea>
                    @error('description') <span class="validation-error">{{ $message }}</span> @enderror
                </div>
                <div class="admin-form-group full-width">
                    <label class="form-check-label">
                        <input type="checkbox" name="is_featured" value="1" class="form-check-input"
                            {{ old('is_featured', $motorcycle->is_featured) ? 'checked' : '' }}>
                        ⭐ Tampilkan sebagai motor unggulan di halaman utama
                    </label>
                </div>
            </div>
        </div>
    </div>
    <div style="display:flex; gap:12px; margin-top:8px;">
        <button type="submit" class="btn btn-primary">💾 Simpan Perubahan</button>
        <a href="{{ route('admin.motors') }}" class="btn btn-warning">Batal</a>
        <form id="del-motor" action="{{ route('admin.motors.destroy', $motorcycle->id) }}" method="POST" style="margin-left:auto;">
            @csrf @method('DELETE')
            <button type="button" onclick="confirmDelete('del-motor')" class="btn btn-danger">🗑️ Hapus Motor</button>
        </form>
    </div>
</form>
@endsection
