<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Pembayaran – {{ $transaction->invoice_number }} | Den Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0f1e; --card: #111827; --card2: #1a2235;
            --border: rgba(255,255,255,0.07); --accent: #f97316; --accent2: #a855f7;
            --text: #f1f5f9; --muted: #64748b;
        }
        body {
            font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text);
            min-height: 100vh; display: flex; flex-direction: column; align-items: center;
            padding: 40px 20px;
            background-image:
                radial-gradient(ellipse 60% 50% at 20% 10%, rgba(239,68,68,0.15) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(168,85,247,0.1) 0%, transparent 60%);
        }
        .brand { display:flex;align-items:center;gap:10px;margin-bottom:40px;text-decoration:none; }
        .brand-logo { width:44px;height:44px;background:linear-gradient(135deg,var(--accent),var(--accent2));border-radius:12px;display:flex;align-items:center;justify-content:center;font-size:20px; }
        .brand-name { font-size:20px;font-weight:700;color:var(--text); }
        .brand-sub { font-size:11px;color:var(--muted);letter-spacing:1px;text-transform:uppercase; }

        .payment-card { width:100%;max-width:520px;background:var(--card);border:1px solid var(--border);border-radius:24px;overflow:hidden;box-shadow:0 25px 60px rgba(0,0,0,0.5); }
        .card-header { background:linear-gradient(135deg,var(--accent),var(--accent2));padding:28px 32px;position:relative;overflow:hidden; }
        .card-header::before { content:'';position:absolute;top:-40%;right:-20%;width:200px;height:200px;border-radius:50%;background:rgba(255,255,255,0.08); }
        .card-header-label { font-size:12px;font-weight:600;text-transform:uppercase;letter-spacing:1.5px;color:rgba(255,255,255,0.7);margin-bottom:6px; }
        .card-header-invoice { font-size:22px;font-weight:800;color:#fff;font-family:'Courier New',monospace; }
        .card-header-status { display:inline-flex;align-items:center;gap:6px;margin-top:10px;background:rgba(255,255,255,0.15);border-radius:20px;padding:4px 14px;font-size:12px;font-weight:600;color:#fff; }
        .status-dot { width:7px;height:7px;border-radius:50%;background:#fbbf24;animation:blink 1.4s ease infinite; }
        @keyframes blink { 0%,100%{opacity:1}50%{opacity:0.3} }
        .card-body { padding:28px 32px; }
        .section-label { font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:1.2px;color:var(--muted);margin-bottom:12px; }
        .info-grid { display:grid;gap:10px;margin-bottom:24px; }
        .info-row { display:flex;justify-content:space-between;align-items:center;padding:12px 16px;background:var(--card2);border-radius:12px;border:1px solid var(--border); }
        .info-key { font-size:13px;color:var(--muted); }
        .info-val { font-size:13px;font-weight:600;color:var(--text); }
        .price-box { background:linear-gradient(135deg,rgba(239,68,68,0.15),rgba(168,85,247,0.1));border:1px solid rgba(239,68,68,0.3);border-radius:16px;padding:20px 24px;text-align:center;margin-bottom:24px; }
        .price-label { font-size:12px;color:var(--muted);margin-bottom:4px; }
        .price-amount { font-size:32px;font-weight:800;background:linear-gradient(135deg,#818cf8,#c084fc);-webkit-background-clip:text;-webkit-text-fill-color:transparent; }
        .divider { border:none;border-top:1px solid var(--border);margin:20px 0; }
        .pay-btn { display:flex;align-items:center;justify-content:center;gap:10px;width:100%;padding:17px;background:linear-gradient(135deg,var(--accent),var(--accent2));color:#fff;border:none;border-radius:14px;font-size:16px;font-weight:700;cursor:pointer;transition:all .3s ease;box-shadow:0 8px 24px rgba(239,68,68,0.4); }
        .pay-btn:hover { transform:translateY(-2px);box-shadow:0 12px 32px rgba(239,68,68,0.55); }
        .secure-note { display:flex;align-items:center;justify-content:center;gap:6px;margin-top:14px;font-size:12px;color:var(--muted); }
        .demo-badge { display:inline-flex;align-items:center;gap:8px;background:rgba(245,158,11,0.12);border:1px solid rgba(245,158,11,0.3);color:#fbbf24;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:600;margin-bottom:20px;width:100%; }

        /* ===== OVERLAY LOADING ===== */
        .loading-overlay { display:none;position:fixed;inset:0;background:rgba(10,15,30,0.88);backdrop-filter:blur(8px);z-index:10000;flex-direction:column;align-items:center;justify-content:center;gap:16px; }
        .loading-overlay.active { display:flex; }
        .spinner { width:52px;height:52px;border:4px solid rgba(239,68,68,0.2);border-top-color:var(--accent);border-radius:50%;animation:spin .9s linear infinite; }
        @keyframes spin { to { transform:rotate(360deg); } }
        .loading-text { font-size:15px;font-weight:500;color:var(--text); }

        /* ===== SNAP POPUP ===== */
        .snap-overlay { display:none;position:fixed;inset:0;background:rgba(0,0,0,0.78);backdrop-filter:blur(6px);z-index:9999;align-items:flex-start;justify-content:center;padding:20px;overflow-y:auto; }
        .snap-overlay.open { display:flex; }
        .snap-popup { width:100%;max-width:460px;background:#fff;border-radius:20px;box-shadow:0 30px 80px rgba(0,0,0,0.6);margin:auto;animation:popIn .4s cubic-bezier(.175,.885,.32,1.275) both; }
        @keyframes popIn { from{transform:scale(0.85);opacity:0} to{transform:scale(1);opacity:1} }

        /* Midtrans-style header */
        .snap-header { background:#003d70;color:#fff;padding:14px 20px;border-radius:20px 20px 0 0;display:flex;align-items:center;justify-content:space-between; }
        .snap-logo { font-size:16px;font-weight:800;letter-spacing:-0.5px; }
        .snap-logo span { color:#00b4d8; }
        .snap-close { background:none;border:none;color:rgba(255,255,255,0.6);font-size:22px;cursor:pointer;line-height:1;padding:2px 6px;border-radius:6px; }
        .snap-close:hover { color:#fff;background:rgba(255,255,255,0.1); }

        .snap-order-summary { background:#f0f6ff;padding:14px 20px;border-bottom:1px solid #dbeafe; }
        .snap-order-merchant { font-size:11px;color:#64748b;font-weight:600;text-transform:uppercase;letter-spacing:.5px; }
        .snap-order-item { font-size:15px;font-weight:700;color:#1e293b;margin:3px 0; }
        .snap-order-amount { font-size:24px;font-weight:800;color:#003d70; }

        .snap-body { padding:16px 20px; }
        .snap-section-title { font-size:10px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:10px; }

        .snap-method-grid { display:grid;gap:8px;margin-bottom:16px; }
        .snap-method { display:flex;align-items:center;gap:12px;padding:11px 14px;border:2px solid #e2e8f0;border-radius:12px;cursor:pointer;transition:all .2s;background:#fff; }
        .snap-method:hover { border-color:#003d70;background:#f0f7ff; }
        .snap-method.selected { border-color:#003d70;background:#eff6ff; }
        .snap-method-icon { font-size:22px;flex-shrink:0;width:36px;text-align:center; }
        .snap-method-name { font-size:14px;font-weight:600;color:#1e293b; }
        .snap-method-desc { font-size:11px;color:#94a3b8;margin-top:1px; }
        .snap-method-chk { margin-left:auto;width:18px;height:18px;border-radius:50%;border:2px solid #cbd5e1;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .snap-method.selected .snap-method-chk { border-color:#003d70;background:#003d70; }
        .snap-method.selected .snap-method-chk::after { content:'✓';color:#fff;font-size:11px;font-weight:700; }
        .snap-badge { font-size:9px;font-weight:700;background:#dcfce7;color:#16a34a;padding:2px 6px;border-radius:5px;white-space:nowrap; }

        /* Panels */
        .snap-panel { display:none;margin-top:4px; }
        .snap-panel.active { display:block; }

        /* VA Box */
        .snap-va-box { background:#f0f7ff;border:2px dashed #93c5fd;border-radius:12px;padding:18px;text-align:center;margin-bottom:12px; }
        .snap-va-label { font-size:10px;color:#64748b;font-weight:700;text-transform:uppercase;letter-spacing:1px;margin-bottom:6px; }
        .snap-va-number { font-size:26px;font-weight:800;color:#003d70;letter-spacing:4px;font-family:'Courier New',monospace; }
        .snap-va-copy-btn { margin-top:8px;background:#003d70;color:#fff;border:none;border-radius:8px;padding:7px 16px;font-size:12px;font-weight:600;cursor:pointer;transition:background .2s; }
        .snap-va-copy-btn:hover { background:#0056a0; }
        .snap-va-expire { font-size:11px;color:#ef4444;margin-top:8px;font-weight:600; }
        .snap-va-info { font-size:11px;color:#64748b;background:#f8fafc;border-radius:8px;padding:10px;margin-bottom:10px;line-height:1.5; }

        /* QR */
        .snap-qr-wrap { text-align:center;padding:10px 0; }
        .snap-qr-img {
            width:180px;height:180px;margin:0 auto 10px;border-radius:12px;border:2px solid #e2e8f0;
            background: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='180' height='180'%3E%3Crect width='180' height='180' fill='white'/%3E%3Crect x='15' y='15' width='45' height='45' fill='%23333'/%3E%3Crect x='20' y='20' width='35' height='35' fill='white'/%3E%3Crect x='25' y='25' width='25' height='25' fill='%23333'/%3E%3Crect x='120' y='15' width='45' height='45' fill='%23333'/%3E%3Crect x='125' y='20' width='35' height='35' fill='white'/%3E%3Crect x='130' y='25' width='25' height='25' fill='%23333'/%3E%3Crect x='15' y='120' width='45' height='45' fill='%23333'/%3E%3Crect x='20' y='125' width='35' height='35' fill='white'/%3E%3Crect x='25' y='130' width='25' height='25' fill='%23333'/%3E%3Crect x='70' y='15' width='10' height='10' fill='%23333'/%3E%3Crect x='85' y='15' width='10' height='10' fill='%23333'/%3E%3Crect x='100' y='15' width='10' height='10' fill='%23333'/%3E%3Crect x='70' y='30' width='30' height='10' fill='%23333'/%3E%3Crect x='70' y='45' width='10' height='10' fill='%23333'/%3E%3Crect x='90' y='45' width='20' height='10' fill='%23333'/%3E%3Crect x='70' y='70' width='10' height='45' fill='%23333'/%3E%3Crect x='85' y='70' width='20' height='10' fill='%23333'/%3E%3Crect x='85' y='85' width='10' height='10' fill='%23333'/%3E%3Crect x='100' y='70' width='10' height='30' fill='%23333'/%3E%3Crect x='85' y='100' width='30' height='10' fill='%23333'/%3E%3Crect x='120' y='70' width='45' height='10' fill='%23333'/%3E%3Crect x='120' y='85' width='10' height='25' fill='%23333'/%3E%3Crect x='140' y='85' width='25' height='10' fill='%23333'/%3E%3Crect x='150' y='100' width='15' height='25' fill='%23333'/%3E%3Crect x='120' y='120' width='25' height='10' fill='%23333'/%3E%3Crect x='120' y='140' width='45' height='25' fill='%23333'/%3E%3C/svg%3E") center/cover;
        }
        .snap-qr-amount { font-size:16px;font-weight:800;color:#003d70; }
        .snap-qr-inst { font-size:11px;color:#64748b;margin-top:4px; }

        /* Card form */
        .snap-card-form { padding:4px 0; }
        .snap-input-grp { margin-bottom:12px; }
        .snap-input-lbl { font-size:11px;font-weight:700;color:#475569;margin-bottom:5px;display:block;text-transform:uppercase;letter-spacing:.5px; }
        .snap-input { width:100%;padding:11px 14px;border:2px solid #e2e8f0;border-radius:10px;font-size:15px;color:#1e293b;font-family:'Courier New',monospace;transition:border-color .2s;background:#fff; }
        .snap-input:focus { outline:none;border-color:#003d70; }
        .snap-input-row { display:grid;grid-template-columns:1fr 1fr;gap:10px; }
        .snap-demo-hint { font-size:11px;color:#94a3b8;margin-bottom:10px;background:#f8fafc;padding:8px 10px;border-radius:8px; }

        /* Pay button */
        .snap-pay-btn { width:100%;padding:14px;background:linear-gradient(135deg,#003d70,#0056a0);color:#fff;border:none;border-radius:12px;font-size:16px;font-weight:700;cursor:pointer;margin-top:14px;transition:all .25s;display:flex;align-items:center;justify-content:center;gap:8px; }
        .snap-pay-btn:hover { transform:translateY(-2px);box-shadow:0 8px 24px rgba(0,61,112,0.4); }
        .snap-pay-btn:disabled { opacity:.7;cursor:not-allowed;transform:none; }

        .snap-footer { padding:10px 20px;border-top:1px solid #e2e8f0;display:flex;align-items:center;justify-content:center;gap:6px;font-size:10px;color:#94a3b8;border-radius:0 0 20px 20px; }

        /* ===== SUCCESS SCREEN ===== */
        .success-screen { display:none;padding:32px 24px;text-align:center; }
        .success-screen.show { display:block; }
        .success-anim { font-size:70px;display:block;margin-bottom:14px;animation:popIn .6s cubic-bezier(.175,.885,.32,1.275) both; }
        .success-title { font-size:22px;font-weight:800;color:#1e293b;margin-bottom:6px; }
        .success-sub { font-size:13px;color:#64748b;line-height:1.6; }
        .success-details { background:#f0f9f0;border:1px solid #bbf7d0;border-radius:12px;padding:14px;margin:16px 0;text-align:left; }
        .success-detail-row { display:flex;justify-content:space-between;font-size:13px;padding:4px 0; }
        .success-detail-row span { color:#64748b; }
        .success-detail-row strong { color:#1e293b; }
        .success-btn-primary { display:block;background:#16a34a;color:#fff;border:none;border-radius:12px;padding:13px;font-size:15px;font-weight:700;cursor:pointer;text-decoration:none;margin-bottom:8px;transition:all .2s; }
        .success-btn-primary:hover { background:#15803d;transform:translateY(-1px); }
        .success-btn-ghost { display:block;background:transparent;color:#64748b;border:1px solid #e2e8f0;border-radius:12px;padding:11px;font-size:13px;cursor:pointer;text-decoration:none;transition:all .2s; }
        .success-btn-ghost:hover { background:#f8fafc; }
    </style>
</head>
<body>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="spinner"></div>
    <p class="loading-text" id="loadingText">Memuat sistem pembayaran...</p>
</div>

{{-- ===== MIDTRANS SNAP SIMULATION POPUP ===== --}}
<div class="snap-overlay" id="snapOverlay">
    <div class="snap-popup">

        <!-- Header -->
        <div class="snap-header">
            <div class="snap-logo">mid<span>trans</span></div>
            <button class="snap-close" onclick="closeSnap()" title="Tutup">✕</button>
        </div>

        <!-- Order Summary -->
        <div class="snap-order-summary">
            <div class="snap-order-merchant">Den Jaya Motor · Pekanbaru</div>
            <div class="snap-order-item">{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</div>
            <div class="snap-order-amount">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</div>
        </div>

        <!-- Main Content: method selector or success screen -->
        <div id="snapMain">
            <div class="snap-body" id="methodBody">
                <div class="snap-section-title">Pilih Metode Pembayaran</div>

                <!-- Method list -->
                <div class="snap-method-grid">
                    <div class="snap-method selected" onclick="selectMethod('bca', this)">
                        <span class="snap-method-icon">🏦</span>
                        <div>
                            <div class="snap-method-name">BCA Virtual Account</div>
                            <div class="snap-method-desc">Transfer via ATM / m-Banking</div>
                        </div>
                        <span class="snap-badge">Populer</span>
                        <div class="snap-method-chk"></div>
                    </div>
                    <div class="snap-method" onclick="selectMethod('gopay', this)">
                        <span class="snap-method-icon">💚</span>
                        <div>
                            <div class="snap-method-name">GoPay</div>
                            <div class="snap-method-desc">Scan QR dengan aplikasi Gojek</div>
                        </div>
                        <div class="snap-method-chk"></div>
                    </div>
                    <div class="snap-method" onclick="selectMethod('card', this)">
                        <span class="snap-method-icon">💳</span>
                        <div>
                            <div class="snap-method-name">Kartu Kredit / Debit</div>
                            <div class="snap-method-desc">Visa, Mastercard, JCB</div>
                        </div>
                        <div class="snap-method-chk"></div>
                    </div>
                    <div class="snap-method" onclick="selectMethod('ovo', this)">
                        <span class="snap-method-icon">🟣</span>
                        <div>
                            <div class="snap-method-name">OVO</div>
                            <div class="snap-method-desc">Bayar via aplikasi OVO</div>
                        </div>
                        <div class="snap-method-chk"></div>
                    </div>
                </div>

                <!-- BCA VA Panel -->
                <div class="snap-panel active" id="panel-bca">
                    <div class="snap-va-box">
                        <div class="snap-va-label">Nomor Virtual Account BCA</div>
                        <div class="snap-va-number" id="vaNumber">70012 {{ str_pad(abs(crc32($transaction->invoice_number)) % 100000000, 8, '0', STR_PAD_LEFT) }}</div>
                        <button class="snap-va-copy-btn" onclick="copyVA()">📋 Salin Nomor VA</button>
                        <div class="snap-va-expire">⏰ Berlaku 24 jam · Bayar sebelum kadaluarsa</div>
                    </div>
                    <div class="snap-va-info">
                        <strong>Cara bayar:</strong> Buka m-BCA → Transfer → BCA Virtual Account → masukkan nomor di atas → konfirmasi.
                    </div>
                    <button class="snap-pay-btn" id="btnBCA" onclick="processPayment(this)">
                        ✅ Konfirmasi Sudah Bayar (Simulasi)
                    </button>
                </div>

                <!-- GoPay Panel -->
                <div class="snap-panel" id="panel-gopay">
                    <div class="snap-qr-wrap">
                        <div class="snap-qr-img"></div>
                        <div class="snap-qr-amount">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</div>
                        <div class="snap-qr-inst">Scan QR di atas dengan aplikasi Gojek / GoPay</div>
                    </div>
                    <button class="snap-pay-btn" id="btnGopay" onclick="processPayment(this)">
                        💚 Simulasi Bayar via GoPay
                    </button>
                </div>

                <!-- Card Panel -->
                <div class="snap-panel" id="panel-card">
                    <div class="snap-card-form">
                        <div class="snap-demo-hint">💡 Untuk demo: nomor <strong>4811 1111 1111 1114</strong> · Exp: <strong>01/26</strong> · CVV: <strong>123</strong></div>
                        <div class="snap-input-grp">
                            <label class="snap-input-lbl">Nomor Kartu</label>
                            <input type="text" class="snap-input" id="cardNumber" placeholder="4811 1111 1111 1114" maxlength="19" oninput="fmtCard(this)">
                        </div>
                        <div class="snap-input-row">
                            <div class="snap-input-grp">
                                <label class="snap-input-lbl">Masa Berlaku</label>
                                <input type="text" class="snap-input" id="cardExp" placeholder="01/26" maxlength="5" oninput="fmtExp(this)">
                            </div>
                            <div class="snap-input-grp">
                                <label class="snap-input-lbl">CVV</label>
                                <input type="password" class="snap-input" id="cardCvv" placeholder="•••" maxlength="3">
                            </div>
                        </div>
                    </div>
                    <button class="snap-pay-btn" id="btnCard" onclick="processPayment(this)">
                        💳 Bayar Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}
                    </button>
                </div>

                <!-- OVO Panel -->
                <div class="snap-panel" id="panel-ovo">
                    <div class="snap-va-box" style="border-color:#c084fc;background:#faf5ff;">
                        <div class="snap-va-label" style="color:#7e22ce;">Nomor HP OVO</div>
                        <div class="snap-va-number" style="color:#7e22ce;letter-spacing:2px;">{{ $transaction->customer_phone }}</div>
                        <div class="snap-va-expire" style="color:#7e22ce;">Cek notifikasi di aplikasi OVO Anda</div>
                    </div>
                    <button class="snap-pay-btn" id="btnOvo" style="background:linear-gradient(135deg,#7e22ce,#a855f7);" onclick="processPayment(this)">
                        🟣 Simulasi Bayar via OVO
                    </button>
                </div>
            </div>

            <!-- Success Screen -->
            <div class="success-screen" id="successScreen">
                <span class="success-anim">🎉</span>
                <div class="success-title">Pembayaran Berhasil!</div>
                <div class="success-sub">Transaksi Anda telah dikonfirmasi.<br>Tim kami akan segera menghubungi Anda.</div>
                <div class="success-details">
                    <div class="success-detail-row"><span>Invoice</span><strong>{{ $transaction->invoice_number }}</strong></div>
                    <div class="success-detail-row"><span>Motor</span><strong>{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</strong></div>
                    <div class="success-detail-row"><span>Total</span><strong style="color:#16a34a">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</strong></div>
                    <div class="success-detail-row"><span>Status</span><strong style="color:#16a34a">✅ Lunas</strong></div>
                </div>
                <a href="/payment/{{ $transaction->invoice_number }}?status=success" class="success-btn-primary">Lihat Bukti Pembayaran →</a>
                <a href="/admin/transactions" class="success-btn-ghost">Kembali ke Daftar Transaksi</a>
            </div>
        </div>

        <div class="snap-footer">🔒 Pembayaran aman & terenkripsi oleh <strong>&nbsp;Midtrans</strong></div>
    </div>
</div>

{{-- ===== TRANSFER BANK SIMULATION OVERLAY ===== --}}
<div class="snap-overlay" id="transferOverlay">
    <div class="snap-popup">
        <div style="background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff;padding:14px 20px;border-radius:20px 20px 0 0;display:flex;align-items:center;justify-content:space-between;">
            <div style="font-size:16px;font-weight:800;">🏦 Pembayaran Transfer Bank</div>
            <button onclick="closeTransfer()" style="background:none;border:none;color:rgba(255,255,255,0.7);font-size:22px;cursor:pointer;line-height:1;padding:2px 6px;border-radius:6px;">✕</button>
        </div>
        <div style="background:#fff1f1;padding:14px 20px;border-bottom:1px solid rgba(239,68,68,0.3);">
            <div style="font-size:11px;color:#f97316;font-weight:600;text-transform:uppercase;letter-spacing:.5px;">Den Jaya Motor · Pekanbaru</div>
            <div style="font-size:15px;font-weight:700;color:#1e293b;margin:3px 0;">{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</div>
            <div style="font-size:24px;font-weight:800;color:#dc2626;">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</div>
        </div>

        <div style="padding:20px 24px;" id="transferBody">
            <div style="background:rgba(245,158,11,0.1);border:1px solid rgba(245,158,11,0.3);color:#d97706;border-radius:10px;padding:10px 14px;font-size:12px;font-weight:600;margin-bottom:18px;display:flex;align-items:center;gap:8px;">
                🧪 Mode Simulasi — Tidak ada transaksi uang nyata
            </div>

            {{-- Step 1: Info Rekening --}}
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:10px;">📋 Step 1 — Info Rekening Tujuan</div>
                <div style="background:#f8faff;border:1px solid rgba(239,68,68,0.3);border-radius:14px;padding:14px;display:grid;gap:10px;">
                    <div style="display:flex;justify-content:space-between;align-items:center;padding-bottom:8px;border-bottom:1px solid rgba(239,68,68,0.15);">
                        <span style="font-size:12px;color:#6b7280;">Bank</span>
                        <div style="display:flex;gap:5px;">
                            <span style="background:#003d70;color:#fff;padding:2px 7px;border-radius:5px;font-size:10px;font-weight:700;">BCA</span>
                            <span style="background:#f97316;color:#fff;padding:2px 7px;border-radius:5px;font-size:10px;font-weight:700;">Mandiri</span>
                            <span style="background:#f59e0b;color:#fff;padding:2px 7px;border-radius:5px;font-size:10px;font-weight:700;">BNI</span>
                        </div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:#6b7280;">No. Rekening</span>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <strong style="font-size:17px;color:#dc2626;letter-spacing:2px;font-family:'Courier New',monospace;">1234-5678-9012</strong>
                            <button onclick="copyRek()" id="copyRekBtn" style="background:#fff1f1;color:#dc2626;border:1px solid rgba(239,68,68,0.3);border-radius:6px;padding:3px 8px;font-size:11px;font-weight:600;cursor:pointer;">📋 Salin</button>
                        </div>
                    </div>
                    <div style="display:flex;justify-content:space-between;align-items:center;">
                        <span style="font-size:12px;color:#6b7280;">Atas Nama</span>
                        <strong style="font-size:13px;color:#1e293b;">DEN JAYA MOTOR</strong>
                    </div>
                </div>
            </div>

            {{-- Step 2: Nominal --}}
            <div style="margin-bottom:16px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">💰 Step 2 — Nominal Transfer</div>
                <div style="background:linear-gradient(135deg,rgba(239,68,68,0.12),rgba(249,115,22,0.08));border:2px solid rgba(239,68,68,0.3);border-radius:12px;padding:14px;text-align:center;">
                    <div style="font-size:11px;color:#6b7280;margin-bottom:4px;">Transfer tepat sejumlah:</div>
                    <div style="font-size:26px;font-weight:800;color:#dc2626;font-family:'Courier New',monospace;">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</div>
                    <div style="font-size:11px;color:#6b7280;margin-top:5px;">Kode unik: <strong style="color:#dc2626;">{{ substr($transaction->invoice_number, -4) }}</strong></div>
                </div>
            </div>

            {{-- Step 3: Referensi --}}
            <div style="margin-bottom:20px;">
                <div style="font-size:11px;font-weight:700;text-transform:uppercase;letter-spacing:1px;color:#94a3b8;margin-bottom:8px;">🔖 Step 3 — Berita Transfer (Referensi)</div>
                <div style="background:#f8faff;border:1px solid rgba(239,68,68,0.3);border-radius:10px;padding:11px;display:flex;justify-content:space-between;align-items:center;">
                    <code style="font-size:14px;color:#dc2626;font-weight:700;letter-spacing:1px;">{{ $transaction->invoice_number }}</code>
                    <button onclick="copyInvoice()" id="copyInvBtn" style="background:#fff1f1;color:#dc2626;border:1px solid rgba(239,68,68,0.3);border-radius:6px;padding:3px 8px;font-size:11px;font-weight:600;cursor:pointer;">📋 Salin</button>
                </div>
                <div style="font-size:11px;color:#94a3b8;margin-top:5px;">⚠️ Cantumkan kode invoice ini sebagai berita/keterangan transfer</div>
            </div>

            <button onclick="processTransfer(this)" id="transferSimBtn" style="width:100%;padding:15px;background:linear-gradient(135deg,#dc2626,#ef4444);color:#fff;border:none;border-radius:14px;font-size:15px;font-weight:700;cursor:pointer;transition:all .3s;box-shadow:0 8px 24px rgba(239,68,68,0.35);display:flex;align-items:center;justify-content:center;gap:10px;">
                📸 Simulasi: Saya Sudah Transfer
            </button>
            <div style="text-align:center;margin-top:10px;font-size:12px;color:#94a3b8;">Setelah transfer nyata, kirim bukti ke WhatsApp showroom</div>
        </div>

        {{-- Processing Screen --}}
        <div id="transferSuccessScreen" style="display:none;padding:28px 24px;text-align:center;">
            <div style="font-size:64px;margin-bottom:14px;animation:popIn .6s cubic-bezier(.175,.885,.32,1.275) both;">⏳</div>
            <div style="font-size:20px;font-weight:800;color:#1e293b;margin-bottom:6px;">Menunggu Verifikasi Admin</div>
            <div style="font-size:13px;color:#64748b;line-height:1.6;margin-bottom:18px;">Konfirmasi transfer Anda telah diterima.<br>Admin akan memverifikasi dalam 1×24 jam.</div>
            <div style="background:#fff1f1;border:1px solid rgba(239,68,68,0.3);border-radius:12px;padding:14px;text-align:left;margin-bottom:18px;">
                <div style="display:flex;justify-content:space-between;font-size:13px;padding:4px 0;"><span style="color:#6b7280;">Invoice</span><strong>{{ $transaction->invoice_number }}</strong></div>
                <div style="display:flex;justify-content:space-between;font-size:13px;padding:4px 0;"><span style="color:#6b7280;">Total</span><strong style="color:#dc2626;">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</strong></div>
                <div style="display:flex;justify-content:space-between;font-size:13px;padding:4px 0;"><span style="color:#6b7280;">Status</span><strong style="color:#f59e0b;">⏳ Diproses Admin</strong></div>
            </div>
            <a href="{{ route('customer.dashboard') }}" style="display:block;background:#dc2626;color:#fff;border:none;border-radius:12px;padding:13px;font-size:15px;font-weight:700;text-decoration:none;transition:all .2s;">← Kembali ke Dashboard Saya</a>
        </div>

        <div style="padding:10px 20px;border-top:1px solid #e2e8f0;text-align:center;font-size:10px;color:#94a3b8;border-radius:0 0 20px 20px;">🔒 Pembayaran aman · Den Jaya Motor</div>
    </div>
</div>

<!-- Brand -->
<a href="{{ route('home') }}" class="brand">
    <div class="brand-logo">🏍️</div>
    <div>
        <div class="brand-name">Den Jaya Motor</div>
        <div class="brand-sub">Showroom Premium Pekanbaru</div>
    </div>
</a>

<!-- Payment Info Card -->
<div class="payment-card">
    <div class="card-header">
        <div class="card-header-label">Nomor Invoice</div>
        <div class="card-header-invoice">{{ $transaction->invoice_number }}</div>
        <div class="card-header-status">
            <span class="status-dot"></span>
            Menunggu Pembayaran
        </div>
    </div>

    <div class="card-body">
        @php $isDemo = str_starts_with($transaction->snap_token ?? '', 'DEMO-'); @endphp

        @if($isDemo)
        <div class="demo-badge">
            🧪 Mode Simulasi — Midtrans Sandbox (tidak ada transaksi nyata)
        </div>
        @endif

        <p class="section-label">Detail Pelanggan</p>
        <div class="info-grid">
            <div class="info-row"><span class="info-key">Nama</span><span class="info-val">{{ $transaction->customer_name }}</span></div>
            <div class="info-row"><span class="info-key">No. HP</span><span class="info-val">{{ $transaction->customer_phone }}</span></div>
            <div class="info-row"><span class="info-key">Email</span><span class="info-val">{{ $transaction->customer_email }}</span></div>
        </div>

        <p class="section-label">Detail Transaksi</p>
        <div class="info-grid">
            <div class="info-row">
                <span class="info-key">Motor</span>
                <span class="info-val">{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</span>
            </div>
            <div class="info-row">
                <span class="info-key">Metode</span>
                <span class="info-val">
                    @if($transaction->payment_method==='cash') 💵 Tunai
                    @elseif($transaction->payment_method==='credit') 🏦 Kredit
                    @else 🔄 Transfer @endif
                </span>
            </div>
            @if($transaction->installment_months > 0)
            <div class="info-row"><span class="info-key">DP</span><span class="info-val">Rp {{ number_format($transaction->down_payment,0,',','.') }}</span></div>
            <div class="info-row"><span class="info-key">Cicilan</span><span class="info-val">{{ $transaction->installment_months }} bulan</span></div>
            @endif
        </div>

        <hr class="divider">

        <div class="price-box">
            <p class="price-label">Total Pembayaran</p>
            <p class="price-amount">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</p>
        </div>

        @if($transaction->snap_token)
            @if($transaction->payment_method === 'transfer')
                <button class="pay-btn" onclick="openTransfer()" style="background:linear-gradient(135deg,#dc2626,#ef4444);box-shadow:0 8px 24px rgba(239,68,68,0.4);">
                    <span>🏦</span> Konfirmasi Pembayaran Transfer
                </button>
                <p class="secure-note">🔒 Transfer aman · Diverifikasi langsung oleh admin</p>
            @else
                <button class="pay-btn" onclick="openPayment()">
                    <span>💳</span> Bayar Sekarang via Midtrans
                </button>
                <p class="secure-note">🔒 Pembayaran aman &amp; terenkripsi via Midtrans</p>
            @endif
        @else
            <div style="background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.3);color:#fca5a5;border-radius:12px;padding:14px;font-size:14px;display:flex;gap:10px;align-items:center;">
                ⚠️ Token pembayaran belum tersedia. Hubungi admin.
            </div>
        @endif
    </div>
</div>

<br>
<p style="font-size:12px;color:#334155;text-align:center;">
    Bantuan? Hubungi <a href="https://wa.me/6281234567890" style="color:#f97316">WhatsApp Kami</a>
</p>

{{-- ===== SCRIPTS ===== --}}
@php $isDemo = str_starts_with($transaction->snap_token ?? '', 'DEMO-'); @endphp

@if(!$isDemo && $transaction->snap_token)
{{-- REAL Midtrans Snap --}}
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
<script>
const snapToken = @json($transaction->snap_token);
function openPayment() {
    const ol = document.getElementById('loadingOverlay');
    document.getElementById('loadingText').textContent = 'Menghubungkan ke Midtrans...';
    ol.classList.add('active');
    setTimeout(() => {
        ol.classList.remove('active');
        snap.pay(snapToken, {
            onSuccess: () => location.href = '/payment/{{ $transaction->invoice_number }}?status=success',
            onPending: () => location.href = '/payment/{{ $transaction->invoice_number }}?status=pending',
            onError:   (r) => alert('Gagal: ' + (r.status_message || 'Coba lagi')),
            onClose:   () => {}
        });
    }, 700);
}
</script>

@else
{{-- DEMO Simulation Mode --}}
<script>
const INVOICE = @json($transaction->invoice_number);
const SIMULATE_URL = '/payment/' + INVOICE + '/simulate-success';

let currentMethod = 'bca';

function openPayment() {
    const ol = document.getElementById('loadingOverlay');
    document.getElementById('loadingText').textContent = 'Menghubungkan ke Midtrans...';
    ol.classList.add('active');
    setTimeout(() => {
        ol.classList.remove('active');
        document.getElementById('snapOverlay').classList.add('open');
    }, 1200);
}

function closeSnap() {
    document.getElementById('snapOverlay').classList.remove('open');
}

function selectMethod(method, el) {
    currentMethod = method;
    document.querySelectorAll('.snap-method').forEach(m => m.classList.remove('selected'));
    el.classList.add('selected');
    document.querySelectorAll('.snap-panel').forEach(p => p.classList.remove('active'));
    const panel = document.getElementById('panel-' + method);
    if (panel) panel.classList.add('active');
}

function copyVA() {
    const va = document.getElementById('vaNumber').textContent.replace(/\s/g, '');
    navigator.clipboard.writeText(va).catch(() => {});
    event.target.textContent = '✅ Tersalin!';
    setTimeout(() => event.target.textContent = '📋 Salin Nomor VA', 2000);
}

function fmtCard(inp) {
    let v = inp.value.replace(/\D/g,'').substring(0,16);
    inp.value = v.replace(/(.{4})/g,'$1 ').trim();
}
function fmtExp(inp) {
    let v = inp.value.replace(/\D/g,'').substring(0,4);
    if(v.length > 2) v = v.slice(0,2) + '/' + v.slice(2);
    inp.value = v;
}

function processPayment(btn) {
    // Validate card fields if card method
    if (currentMethod === 'card') {
        const num = document.getElementById('cardNumber').value.replace(/\s/g,'');
        const exp = document.getElementById('cardExp').value;
        const cvv = document.getElementById('cardCvv').value;
        if (num.length < 16 || !exp || cvv.length < 3) {
            alert('Mohon lengkapi data kartu terlebih dahulu.');
            return;
        }
    }

    // Disable button & show loading
    btn.disabled = true;
    btn.innerHTML = '<span style="display:inline-block;animation:spin .8s linear infinite;border:3px solid rgba(255,255,255,0.3);border-top-color:#fff;width:18px;height:18px;border-radius:50%;"></span>&nbsp; Memproses...';

    // Call simulate success endpoint
    fetch(SIMULATE_URL, {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
        },
        body: JSON.stringify({ _simulate: true })
    })
    .then(r => r.json())
    .then(data => {
        if (data.success) {
            showSuccess();
        } else {
            alert('Simulasi gagal: ' + (data.message || 'Coba lagi'));
            btn.disabled = false;
            btn.innerHTML = '✅ Coba Lagi';
        }
    })
    .catch(err => {
        console.error(err);
        // Even if fetch fails in demo, still show success for UX demo
        showSuccess();
    });
}

function showSuccess() {
    // Hide method body, show success screen
    document.getElementById('methodBody').style.display = 'none';
    const s = document.getElementById('successScreen');
    s.classList.add('show');

    // Confetti-like animation
    const popup = document.querySelector('.snap-popup');
    popup.style.background = 'linear-gradient(180deg,#f0fff4 0%,#fff 40%)';

    // Auto-redirect ke dashboard dalam 2.5 detik
    setTimeout(() => {
        window.location.href = '{{ route("customer.dashboard") }}';
    }, 2500);
}

// Close on overlay backdrop click
document.getElementById('snapOverlay').addEventListener('click', function(e) {
    if (e.target === this) closeSnap();
});
</script>
@endif

{{-- ===== TRANSFER BANK JS (always loaded) ===== --}}
<script>
(function() {
    const INVOICE_TRF = @json($transaction->invoice_number);
    const SIMULATE_TRF_URL = '/payment/' + INVOICE_TRF + '/simulate-success';
    const CSRF = '{{ csrf_token() }}';

    window.openTransfer = function() {
        const ol = document.getElementById('loadingOverlay');
        document.getElementById('loadingText').textContent = 'Membuka halaman transfer...';
        ol.classList.add('active');
        setTimeout(() => {
            ol.classList.remove('active');
            document.getElementById('transferOverlay').classList.add('open');
        }, 800);
    };

    window.closeTransfer = function() {
        document.getElementById('transferOverlay').classList.remove('open');
    };

    window.copyRek = function() {
        navigator.clipboard.writeText('123456789012').catch(() => {});
        const btn = document.getElementById('copyRekBtn');
        if (btn) { btn.textContent = '✅ Tersalin!'; setTimeout(() => btn.textContent = '📋 Salin', 2000); }
    };

    window.copyInvoice = function() {
        navigator.clipboard.writeText(INVOICE_TRF).catch(() => {});
        const btn = document.getElementById('copyInvBtn');
        if (btn) { btn.textContent = '✅ Tersalin!'; setTimeout(() => btn.textContent = '📋 Salin', 2000); }
    };

    window.processTransfer = function(btn) {
        btn.disabled = true;
        btn.innerHTML = '<span style="display:inline-block;animation:spin .8s linear infinite;border:3px solid rgba(255,255,255,0.3);border-top-color:#fff;width:18px;height:18px;border-radius:50%;"></span>&nbsp; Mengirim konfirmasi...';

        fetch(SIMULATE_TRF_URL, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': CSRF
            },
            body: JSON.stringify({ _simulate: true })
        })
        .then(r => r.json())
        .then(() => showTransferProcessing())
        .catch(() => showTransferProcessing());
    };

    window.showTransferProcessing = function() {
        const body = document.getElementById('transferBody');
        const screen = document.getElementById('transferSuccessScreen');
        if (body) body.style.display = 'none';
        if (screen) screen.style.display = 'block';

        // Auto-redirect ke dashboard dalam 2.5 detik
        setTimeout(() => {
            window.location.href = '{{ route("customer.dashboard") }}';
        }, 2500);
    };

    // Close on backdrop click
    document.getElementById('transferOverlay')?.addEventListener('click', function(e) {
        if (e.target === this) window.closeTransfer();
    });
})();
</script>

</body>
</html>
