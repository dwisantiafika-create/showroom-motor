<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Status Pembayaran – {{ $transaction->invoice_number }} | Den Jaya Motor</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg: #0a0f1e;
            --card: #111827;
            --card2: #1a2235;
            --border: rgba(255,255,255,0.07);
            --accent: #6366f1;
            --accent2: #a855f7;
            --green: #22c55e;
            --yellow: #f59e0b;
            --red: #ef4444;
            --text: #f1f5f9;
            --muted: #64748b;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
            background-image:
                radial-gradient(ellipse 60% 50% at 20% 10%, rgba(99,102,241,0.12) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 80% 80%, rgba(168,85,247,0.08) 0%, transparent 60%);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
            text-decoration: none;
        }
        .brand-logo {
            width: 44px; height: 44px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }
        .brand-name { font-size: 20px; font-weight: 700; color: var(--text); }

        .status-card {
            width: 100%;
            max-width: 460px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 25px 60px rgba(0,0,0,0.5);
            text-align: center;
        }

        /* Status-specific header */
        .status-header {
            padding: 40px 32px 32px;
        }
        .status-header.completed { background: linear-gradient(135deg, #065f46, #14532d); }
        .status-header.pending   { background: linear-gradient(135deg, #78350f, #451a03); }
        .status-header.cancelled { background: linear-gradient(135deg, #7f1d1d, #450a0a); }

        .status-icon {
            font-size: 64px;
            margin-bottom: 14px;
            display: block;
            animation: popIn 0.6s cubic-bezier(0.175, 0.885, 0.32, 1.275) both;
        }
        @keyframes popIn {
            from { transform: scale(0); opacity: 0; }
            to   { transform: scale(1); opacity: 1; }
        }
        .status-title {
            font-size: 24px; font-weight: 800; color: #fff;
            margin-bottom: 6px;
        }
        .status-desc { font-size: 14px; color: rgba(255,255,255,0.65); }

        .status-body { padding: 28px 32px; }

        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 12px 0;
            border-bottom: 1px solid var(--border);
        }
        .info-row:last-child { border-bottom: none; }
        .info-key { font-size: 13px; color: var(--muted); }
        .info-val { font-size: 13px; font-weight: 600; }

        .action-btns {
            display: flex; flex-direction: column; gap: 10px;
            margin-top: 24px;
        }
        .btn {
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            padding: 14px;
            border-radius: 12px;
            font-size: 14px; font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .btn-primary {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            color: #fff;
            box-shadow: 0 6px 18px rgba(99,102,241,0.35);
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 24px rgba(99,102,241,0.5); }
        .btn-secondary {
            background: var(--card2);
            color: var(--text);
            border: 1px solid var(--border);
        }
        .btn-secondary:hover { background: #22304a; }
    </style>
</head>
<body>

<a href="{{ route('home') }}" class="brand">
    <div class="brand-logo">🏍️</div>
    <div>
        <div class="brand-name">Den Jaya Motor</div>
    </div>
</a>

@php
    $statusParam = request('status', $transaction->status);
    $isCompleted = $transaction->status === 'completed' || $statusParam === 'success';
    $isCancelled = $transaction->status === 'cancelled';
    $isPending   = !$isCompleted && !$isCancelled;
@endphp

<div class="status-card">
    <!-- Header -->
    <div class="status-header {{ $isCompleted ? 'completed' : ($isCancelled ? 'cancelled' : 'pending') }}">
        @if($isCompleted)
            <span class="status-icon">✅</span>
            <h1 class="status-title">Pembayaran Berhasil!</h1>
            <p class="status-desc">Transaksi Anda telah dikonfirmasi. Terima kasih!</p>
        @elseif($isCancelled)
            <span class="status-icon">❌</span>
            <h1 class="status-title">Pembayaran Dibatalkan</h1>
            <p class="status-desc">Transaksi ini telah dibatalkan atau ditolak.</p>
        @else
            <span class="status-icon">⏳</span>
            <h1 class="status-title">Menunggu Pembayaran</h1>
            <p class="status-desc">Pembayaran Anda sedang dalam proses verifikasi.</p>
        @endif
    </div>

    <!-- Body -->
    <div class="status-body">
        <div class="info-row">
            <span class="info-key">No. Invoice</span>
            <span class="info-val" style="color:#a5b4fc; font-family:monospace">{{ $transaction->invoice_number }}</span>
        </div>
        <div class="info-row">
            <span class="info-key">Motor</span>
            <span class="info-val">{{ $transaction->motorcycle->brand }} {{ $transaction->motorcycle->model }}</span>
        </div>
        <div class="info-row">
            <span class="info-key">Pelanggan</span>
            <span class="info-val">{{ $transaction->customer_name }}</span>
        </div>
        <div class="info-row">
            <span class="info-key">Total Bayar</span>
            <span class="info-val" style="color:#4ade80">Rp {{ number_format($transaction->selling_price, 0, ',', '.') }}</span>
        </div>
        <div class="info-row">
            <span class="info-key">Status</span>
            <span class="info-val">
                @if($isCompleted)
                    <span style="color:#4ade80">✅ Lunas</span>
                @elseif($isCancelled)
                    <span style="color:#f87171">❌ Dibatalkan</span>
                @else
                    <span style="color:#fbbf24">⏳ Menunggu</span>
                @endif
            </span>
        </div>

        <div class="action-btns">
            @if($isPending && $transaction->snap_token)
            <a href="{{ route('payment.show', $transaction->invoice_number) }}" class="btn btn-primary">
                💳 Bayar Sekarang
            </a>
            @endif
            <a href="{{ route('home') }}" class="btn btn-secondary">
                🏠 Kembali ke Beranda
            </a>
        </div>
    </div>
</div>

</body>
</html>
