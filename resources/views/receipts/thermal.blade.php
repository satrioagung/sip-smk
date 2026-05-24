<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Kwitansi {{ $receiptNumber }}</title>
    <style>
        @page { margin: 3mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', monospace;
            font-size: 9px;
            color: #000;
            line-height: 1.4;
            max-width: 100%;
        }

        .center   { text-align: center; }
        .right    { text-align: right; }
        .bold     { font-weight: bold; }
        .divider  { border-top: 1px dashed #000; margin: 5px 0; }
        .divider-solid { border-top: 1px solid #000; margin: 5px 0; }

        .header   { text-align: center; margin-bottom: 5px; }
        .header h1 { font-size: 12px; font-weight: bold; }
        .header p  { font-size: 8px; }

        .section-title { font-size: 8px; font-weight: bold; margin: 3px 0 1px; text-transform: uppercase; }

        .row { display: flex; justify-content: space-between; margin-bottom: 1px; }
        .row .label { color: #555; min-width: 50px; }
        .row .value { font-weight: 600; text-align: right; }

        .total-row { display: flex; justify-content: space-between; font-size: 11px; font-weight: bold; }

        .qr-area { text-align: center; margin: 5px 0; }
        .qr-area img { width: 55px; height: 55px; }

        .footer-text { text-align: center; font-size: 7px; color: #555; margin-top: 5px; }
    </style>
</head>
<body>

{{-- ======= HEADER ======= --}}
<div class="header">
    <h1>{{ $schoolName }}</h1>
    @if($institution?->address)
        <p>{{ Str::limit($institution->address, 50) }}</p>
    @endif
    @if($institution?->phone)
        <p>{{ $institution->phone }}</p>
    @endif
</div>

<div class="divider-solid"></div>

<p class="center bold" style="font-size:11px;">KWITANSI PEMBAYARAN</p>
<p class="center" style="font-size: 8px;">No: {{ $receiptNumber }}</p>
<p class="center" style="font-size: 8px;">{{ $paymentDate?->format('d/m/Y H:i') }}</p>

<div class="divider"></div>

{{-- Data Siswa --}}
<div class="section-title">DATA SISWA</div>
<div class="row"><span class="label">Nama</span><span class="value">{{ $studentName }}</span></div>
<div class="row"><span class="label">NIS</span><span class="value" style="font-family:monospace;">{{ $nis }}</span></div>
@if($kelas)
<div class="row"><span class="label">Kelas</span><span class="value">{{ $kelas }}</span></div>
@endif

<div class="divider"></div>

{{-- Detail Tagihan --}}
<div class="section-title">DETAIL PEMBAYARAN</div>
<div class="row"><span class="label">Jenis</span><span class="value">{{ $paymentType }}</span></div>
<div class="row"><span class="label">Periode</span><span class="value">{{ $periode }}</span></div>
<div class="row"><span class="label">Total</span><span class="value">Rp {{ number_format($totalBill, 0, ',', '.') }}</span></div>

<div class="divider"></div>

{{-- Nominal --}}
<div class="total-row">
    <span>DIBAYAR</span>
    <span>Rp {{ number_format($amountPaid, 0, ',', '.') }}</span>
</div>

@if($changeAmount > 0)
<div class="row" style="margin-top:3px;">
    <span class="label">Kembalian</span>
    <span class="value bold">Rp {{ number_format($changeAmount, 0, ',', '.') }}</span>
</div>
@endif

<div class="row" style="margin-top:2px;">
    <span class="label">Sisa</span>
    <span class="value bold">{{ $remaining > 0 ? 'Rp ' . number_format($remaining, 0, ',', '.') : 'LUNAS' }}</span>
</div>

<div class="divider"></div>

<div class="row"><span class="label">Metode</span><span class="value">{{ $method }}</span></div>
@if($notes)
<div class="row"><span class="label">Catatan</span><span class="value">{{ $notes }}</span></div>
@endif

<div class="divider"></div>

{{-- Kasir & QR --}}
<div style="text-align: center; margin: 5px 0;">
    <p style="font-size: 8px; color: #555;">Kasir: <strong>{{ $cashierName }}</strong></p>
</div>

@if($showQrcode)
<div class="qr-area">
    <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode($qrData) }}&size=55x55&margin=1" alt="QR">
    <p style="font-size: 7px; color: #777; margin-top: 2px;">Scan verifikasi</p>
</div>
@endif

<div class="divider"></div>

<p class="footer-text">
    @if($rendered['footer'] ?? false)
        {!! $rendered['footer'] !!}
    @else
        Terima kasih atas pembayaran Anda.<br>Simpan struk ini sebagai bukti pembayaran.
    @endif
</p>

</body>
</html>
