@extends('layouts.admin')

@section('title', 'Buat Transaksi Baru')
@section('page-title', '💳 Buat Transaksi Baru')
@section('breadcrumb')
<span class="sep">›</span> <a href="{{ route('admin.transactions') }}">Transaksi</a>
<span class="sep">›</span> <span>Buat Baru</span>
@endsection

@section('content')
<div class="page-header">
    <div>
        <h1>Buat Transaksi Baru</h1>
        <p>Catat penjualan motor dari showroom Den Jaya Motor.</p>
    </div>
    <a href="{{ route('admin.transactions') }}" class="btn btn-warning">← Kembali</a>
</div>

<form action="{{ route('admin.transactions.store') }}" method="POST" id="transactionForm">
    @csrf

    <div style="display:grid; grid-template-columns: 1fr 1fr; gap:20px;">

        <!-- Left Column -->
        <div style="display:flex; flex-direction:column; gap:20px;">
            <!-- Motor & Booking -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>🏍️ Pilih Motor & Booking</h3></div>
                <div class="admin-card-body">
                    <div class="admin-form-group" style="margin-bottom:16px;">
                        <label>Motor <span style="color:#ef4444">*</span></label>
                        <select name="motorcycle_id" id="motorSelect" class="admin-select" required onchange="updatePrice()">
                            <option value="">-- Pilih Motor --</option>
                            @foreach($motorcycles as $m)
                                <option value="{{ $m->id }}" data-price="{{ $m->price }}"
                                    {{ old('motorcycle_id')==$m->id ? 'selected':'' }}>
                                    {{ $m->brand }} {{ $m->model }} – Rp {{ number_format($m->price,0,',','.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('motorcycle_id') <span class="validation-error">{{ $message }}</span> @enderror
                    </div>
                    <div class="admin-form-group">
                        <label>Referensi Booking (opsional)</label>
                        <select name="inquiry_id" id="inquirySelect" class="admin-select" onchange="fillFromBooking()">
                            <option value="">-- Pilih Booking Pelanggan --</option>
                            @foreach($completedBookings as $bk)
                                <option value="{{ $bk->id }}"
                                    data-name="{{ $bk->name }}"
                                    data-email="{{ $bk->email }}"
                                    data-phone="{{ $bk->phone }}"
                                    data-motor="{{ $bk->motorcycle_id }}"
                                    {{ old('inquiry_id')==$bk->id ? 'selected':'' }}>
                                    {{ $bk->name }} – {{ $bk->motorcycle->brand }} {{ $bk->motorcycle->model }}
                                    ({{ $bk->created_at->format('d M Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Data Pelanggan -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>👤 Data Pelanggan</h3></div>
                <div class="admin-card-body">
                    <div class="admin-form-grid" style="grid-template-columns:1fr;">
                        <div class="admin-form-group">
                            <label>Nama Lengkap <span style="color:#ef4444">*</span></label>
                            <input type="text" name="customer_name" id="custName" class="admin-input"
                                value="{{ old('customer_name') }}" placeholder="Nama pelanggan" required>
                            @error('customer_name') <span class="validation-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="admin-form-group">
                            <label>Email <span style="color:#ef4444">*</span></label>
                            <input type="email" name="customer_email" id="custEmail" class="admin-input"
                                value="{{ old('customer_email') }}" placeholder="email@contoh.com" required>
                            @error('customer_email') <span class="validation-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="admin-form-group">
                            <label>Nomor Telepon <span style="color:#ef4444">*</span></label>
                            <input type="text" name="customer_phone" id="custPhone" class="admin-input"
                                value="{{ old('customer_phone') }}" placeholder="08xxxxxxxxxx" required>
                            @error('customer_phone') <span class="validation-error">{{ $message }}</span> @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div style="display:flex; flex-direction:column; gap:20px;">
            <!-- Pembayaran -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>💰 Detail Pembayaran</h3></div>
                <div class="admin-card-body">
                    <div class="admin-form-grid" style="grid-template-columns:1fr;">
                        <div class="admin-form-group">
                            <label>Cara Pembayaran <span style="color:#ef4444">*</span></label>
                            <select name="payment_method" id="paymentMethod" class="admin-select" required onchange="toggleInstallment()">
                                <option value="">-- Pilih Cara Bayar --</option>
                                <option value="cash"     {{ old('payment_method')==='cash'     ? 'selected':'' }}>💵 Tunai / Cash</option>
                                <option value="credit"   {{ old('payment_method')==='credit'   ? 'selected':'' }}>🏦 Kredit / Angsuran</option>
                                <option value="transfer" {{ old('payment_method')==='transfer' ? 'selected':'' }}>🔄 Transfer Bank</option>
                            </select>
                            @error('payment_method') <span class="validation-error">{{ $message }}</span> @enderror
                        </div>
                        <div class="admin-form-group">
                            <label>Harga Jual (Rp) <span style="color:#ef4444">*</span></label>
                            <input type="number" name="selling_price" id="sellingPrice" class="admin-input"
                                value="{{ old('selling_price') }}" placeholder="0" min="0" required>
                            @error('selling_price') <span class="validation-error">{{ $message }}</span> @enderror
                        </div>

                        <!-- Kredit fields (muncul jika kredit dipilih) -->
                        <div id="creditFields" style="{{ old('payment_method')==='credit' ? '' : 'display:none' }}">
                            <div class="admin-form-group" style="margin-bottom:12px">
                                <label>Uang Muka / DP (Rp)</label>
                                <input type="number" name="down_payment" id="downPayment" class="admin-input"
                                    value="{{ old('down_payment', 0) }}" min="0" placeholder="0">
                                @error('down_payment') <span class="validation-error">{{ $message }}</span> @enderror
                            </div>
                            <div class="admin-form-group">
                                <label>Lama Cicilan (bulan)</label>
                                <select name="installment_months" class="admin-select">
                                    <option value="0">Pilih tenor</option>
                                    @foreach([12, 18, 24, 30, 36, 48, 60] as $t)
                                        <option value="{{ $t }}" {{ old('installment_months')==$t ? 'selected':'' }}>
                                            {{ $t }} bulan
                                        </option>
                                    @endforeach
                                </select>
                                @error('installment_months') <span class="validation-error">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Estimasi Cicilan -->
            <div class="admin-card" id="estimasiCard" style="{{ old('payment_method')==='credit' ? '' : 'display:none' }}">
                <div class="admin-card-header"><h3>📊 Estimasi Cicilan</h3></div>
                <div class="admin-card-body" id="estimasiContent" style="color:#94a3b8; font-size:13px;">
                    Isi data di atas untuk melihat estimasi.
                </div>
            </div>

            <!-- Catatan -->
            <div class="admin-card">
                <div class="admin-card-header"><h3>📝 Catatan</h3></div>
                <div class="admin-card-body">
                    <div class="admin-form-group">
                        <label>Catatan Tambahan (opsional)</label>
                        <textarea name="notes" class="admin-textarea" placeholder="Catatan internal untuk transaksi ini...">{{ old('notes') }}</textarea>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div style="display:flex; gap:12px; margin-top:8px;">
        <button type="submit" class="btn btn-primary">💾 Simpan Transaksi</button>
        <a href="{{ route('admin.transactions') }}" class="btn btn-warning">Batal</a>
    </div>
</form>
@endsection

@push('scripts')
<script>
function fillFromBooking() {
    const sel = document.getElementById('inquirySelect');
    const opt = sel.options[sel.selectedIndex];
    if (opt.value) {
        document.getElementById('custName').value = opt.dataset.name || '';
        document.getElementById('custEmail').value = opt.dataset.email || '';
        document.getElementById('custPhone').value = opt.dataset.phone || '';
        // Set motor
        const motorSel = document.getElementById('motorSelect');
        for (let o of motorSel.options) {
            if (o.value == opt.dataset.motor) { o.selected = true; break; }
        }
        updatePrice();
    }
}

function updatePrice() {
    const motorSel = document.getElementById('motorSelect');
    const opt = motorSel.options[motorSel.selectedIndex];
    if (opt.dataset.price) {
        document.getElementById('sellingPrice').value = opt.dataset.price;
        updateEstimasi();
    }
}

function toggleInstallment() {
    const method = document.getElementById('paymentMethod').value;
    const fields = document.getElementById('creditFields');
    const card = document.getElementById('estimasiCard');
    if (method === 'credit') {
        fields.style.display = '';
        card.style.display = '';
    } else {
        fields.style.display = 'none';
        card.style.display = 'none';
    }
}

function updateEstimasi() {
    const price = parseInt(document.getElementById('sellingPrice').value) || 0;
    const dp = parseInt(document.getElementById('downPayment')?.value) || 0;
    const months = parseInt(document.querySelector('[name="installment_months"]')?.value) || 0;
    const content = document.getElementById('estimasiContent');
    if (content && months > 0) {
        const sisa = price - dp;
        const per = Math.round(sisa / months);
        content.innerHTML = `
            <div style="display:grid; gap:8px;">
                <div style="display:flex; justify-content:space-between;">
                    <span>Harga Motor</span>
                    <strong style="color:#f1f5f9">Rp ${price.toLocaleString('id-ID')}</strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span>Uang Muka (DP)</span>
                    <strong style="color:#fbbf24">– Rp ${dp.toLocaleString('id-ID')}</strong>
                </div>
                <div style="border-top: 1px solid rgba(255,255,255,0.06); padding-top:8px; display:flex; justify-content:space-between;">
                    <span>Sisa Cicilan</span>
                    <strong style="color:#f1f5f9">Rp ${sisa.toLocaleString('id-ID')}</strong>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span>Cicilan / Bulan (${months} bln)</span>
                    <strong style="color:#4ade80; font-size:16px">Rp ${per.toLocaleString('id-ID')}</strong>
                </div>
            </div>`;
    }
}

// Listen to changes
document.querySelector('[name="installment_months"]')?.addEventListener('change', updateEstimasi);
document.getElementById('downPayment')?.addEventListener('input', updateEstimasi);
document.getElementById('sellingPrice')?.addEventListener('input', updateEstimasi);
</script>
@endpush
