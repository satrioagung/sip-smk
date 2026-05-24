<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verifikasi Kwitansi #{{ $payment->payment_number }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin:0; padding:0; box-sizing:border-box; }
        body { font-family:'Inter',sans-serif; background:#f1f5f9; min-height:100vh; display:flex; align-items:center; justify-content:center; padding:20px; }
        .card { background:white; border-radius:20px; max-width:520px; width:100%; box-shadow:0 20px 60px rgba(0,0,0,0.1); overflow:hidden; }
        .badge-valid { background:#dcfce7; color:#16a34a; padding:4px 12px; border-radius:999px; font-size:12px; font-weight:600; }
        .header { padding:30px; background:linear-gradient(135deg,#1e40af,#3b82f6); color:white; text-align:center; }
        .header svg { margin: 0 auto 12px; }
        .header h1 { font-size:20px; font-weight:700; }
        .header p  { font-size:13px; opacity:0.8; margin-top:4px; font-family:monospace; }
        .body { padding:24px 30px; }
        .row { display:flex; justify-content:space-between; padding:10px 0; border-bottom:1px solid #f1f5f9; font-size:14px; }
        .row:last-child { border:none; }
        .row .label { color:#64748b; }
        .row .value { font-weight:600; color:#1e293b; text-align:right; max-width:60%; }
        .amount { font-size:22px; font-weight:800; color:#16a34a; }
        .footer-note { padding:16px 30px; background:#f8fafc; text-align:center; font-size:11px; color:#94a3b8; }
    </style>
</head>
<body>
    <div class="card">
        <div class="header">
            <svg width="56" height="56" fill="none" stroke="white" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <h1>Kwitansi Valid ✓</h1>
            <p>{{ $payment->payment_number }}</p>
        </div>

        <div class="body">
            <div class="row">
                <span class="label">Lembaga</span>
                <span class="value">{{ $payment->institution?->name }}</span>
            </div>
            <div class="row">
                <span class="label">Nama Siswa</span>
                <span class="value">{{ $payment->student?->name }}</span>
            </div>
            <div class="row">
                <span class="label">NIS</span>
                <span class="value">{{ $payment->student?->nis }}</span>
            </div>
            <div class="row">
                <span class="label">Kelas</span>
                <span class="value">{{ $payment->student?->class?->name ?? '—' }}</span>
            </div>
            <div class="row">
                <span class="label">Jenis Pembayaran</span>
                <span class="value">{{ $payment->bill?->paymentType?->name }}</span>
            </div>
            <div class="row">
                <span class="label">Tanggal Bayar</span>
                <span class="value">{{ $payment->payment_date?->format('d/m/Y H:i') }}</span>
            </div>
            <div class="row">
                <span class="label">Metode</span>
                <span class="value">{{ $payment->payment_method_label }}</span>
            </div>
            <div class="row" style="padding-top:16px;">
                <span class="label" style="font-size:14px; font-weight:600;">Jumlah Dibayar</span>
                <span class="amount">Rp {{ number_format($payment->amount_paid, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="footer-note">
            Kwitansi ini valid dan telah tercatat dalam sistem pembayaran {{ $payment->institution?->name }}.
            Diproses oleh: {{ $payment->processor?->name }}.
        </div>
    </div>
</body>
</html>
