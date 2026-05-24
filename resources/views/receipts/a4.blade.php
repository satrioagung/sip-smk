<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kwitansi {{ $receiptNumber }}</title>
    <style>
        @page { margin: 15mm; }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #1e293b;
            line-height: 1.5;
        }

        /* ---- Header ---- */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            padding-bottom: 12px;
            margin-bottom: 16px;
            border-bottom: 2.5px solid {{ $primaryColor }};
        }
        .school-info h1 { font-size: 16px; font-weight: bold; color: {{ $primaryColor }}; }
        .school-info p  { font-size: 9px; color: #64748b; margin-top: 2px; }
        .receipt-info   { text-align: right; }
        .receipt-info .label { font-size: 8px; letter-spacing: 1px; text-transform: uppercase; color: #94a3b8; }
        .receipt-info .number{ font-size: 13px; font-weight: bold; color: {{ $primaryColor }}; font-family: monospace; }
        .receipt-info .date  { font-size: 9px; color: #64748b; margin-top: 2px; }

        /* ---- Info boxes ---- */
        .info-grid { display: flex; gap: 10px; margin-bottom: 16px; }
        .info-box {
            flex: 1;
            background: #f8fafc;
            border-radius: 6px;
            padding: 10px 12px;
        }
        .info-box .title { font-size: 8px; font-weight: bold; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-bottom: 6px; }
        .info-row { display: flex; margin-bottom: 3px; }
        .info-label { color: #64748b; width: 70px; flex-shrink: 0; font-size: 10px; }
        .info-value { color: #1e293b; font-weight: 600; font-size: 10px; }

        /* ---- Tabel ---- */
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead tr { background: {{ $primaryColor }}; color: white; }
        thead th { padding: 8px 12px; text-align: left; font-size: 10px; }
        thead th:last-child { text-align: right; }
        tbody tr { border-bottom: 1px solid #f1f5f9; }
        tbody td { padding: 8px 12px; font-size: 10px; color: #475569; }
        tbody td.amount { text-align: right; font-weight: bold; color: {{ $primaryColor }}; }
        tfoot td { padding: 6px 12px; font-size: 10px; }
        tfoot .total-label { text-align: right; color: #64748b; }
        tfoot .total-value { text-align: right; font-weight: bold; font-size: 12px; }

        /* ---- Footer section ---- */
        .footer-section {
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            margin-top: 12px;
            padding-top: 12px;
            border-top: 1px solid #e2e8f0;
        }
        .method-box p.small { font-size: 8px; color: #94a3b8; }
        .method-box p.value { font-weight: bold; font-size: 11px; color: #1e293b; margin-top: 2px; }
        .method-box p.ref   { font-size: 9px; color: #94a3b8; font-family: monospace; }

        .ttd-box { text-align: center; }
        .ttd-line { width: 110px; border-bottom: 1px solid #94a3b8; margin-bottom: 4px; height: 50px; }
        .ttd-box p.label { font-size: 9px; color: #94a3b8; }
        .ttd-box p.name  { font-weight: bold; font-size: 10px; color: #1e293b; margin-top: 2px; }

        /* ---- QR Code area ---- */
        .qr-area {
            text-align: center;
            margin-top: 4px;
        }
        .qr-area img  { width: 70px; height: 70px; }
        .qr-area p    { font-size: 8px; color: #94a3b8; margin-top: 3px; }

        /* ---- Footer note ---- */
        .footer-note {
            margin-top: 14px;
            padding-top: 10px;
            border-top: 1px dashed #e2e8f0;
            text-align: center;
            font-size: 8px;
            color: #94a3b8;
        }

        /* ---- LUNAS Watermark ---- */
        @if($remaining <= 0 && ($template?->show_watermark ?? false))
        .watermark {
            position: fixed;
            top: 40%;
            left: 20%;
            font-size: 80px;
            font-weight: bold;
            color: rgba(16,185,129,0.08);
            transform: rotate(-35deg);
            z-index: -1;
            letter-spacing: 10px;
        }
        @endif
    </style>
</head>
<body>

@if($remaining <= 0 && ($template?->show_watermark ?? false))
    <div class="watermark">LUNAS</div>
@endif

{{-- ======= HEADER ======= --}}
<div class="header">
    <div class="school-info">
        <h1>{{ $schoolName }}</h1>
        @if($institution?->address)
            <p>{{ $institution->address }}</p>
        @endif
        @if($institution?->phone)
            <p>Telp: {{ $institution->phone }}</p>
        @endif
    </div>
    <div class="receipt-info">
        <p class="label">Kwitansi</p>
        <p class="number">{{ $receiptNumber }}</p>
        <p class="date">{{ $paymentDate?->format('d/m/Y H:i') }}</p>
    </div>
</div>

{{-- ======= INFO GRID ======= --}}
<div class="info-grid">
    <div class="info-box">
        <p class="title">Data Siswa</p>
        <div class="info-row"><span class="info-label">Nama</span><span class="info-value">{{ $studentName }}</span></div>
        <div class="info-row"><span class="info-label">NIS</span><span class="info-value">{{ $nis }}</span></div>
        <div class="info-row"><span class="info-label">Kelas</span><span class="info-value">{{ $kelas ?? '—' }}</span></div>
    </div>
    <div class="info-box">
        <p class="title">Detail Tagihan</p>
        <div class="info-row"><span class="info-label">Jenis</span><span class="info-value">{{ $paymentType }}</span></div>
        <div class="info-row"><span class="info-label">Periode</span><span class="info-value">{{ $periode }}</span></div>
        <div class="info-row"><span class="info-label">Total</span><span class="info-value">Rp {{ number_format($totalBill, 0, ',', '.') }}</span></div>
    </div>
</div>

{{-- ======= TABEL TRANSAKSI ======= --}}
<table>
    <thead>
        <tr>
            <th>Keterangan</th>
            <th style="text-align:right">Total Tagihan</th>
            <th style="text-align:right">Jumlah Dibayar</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>{{ $paymentType }}{{ $periode ? ' — ' . $periode : '' }}</td>
            <td style="text-align:right; color:#475569;">Rp {{ number_format($totalBill, 0, ',', '.') }}</td>
            <td class="amount">Rp {{ number_format($amountPaid, 0, ',', '.') }}</td>
        </tr>
    </tbody>
    <tfoot>
        @if($changeAmount > 0)
        <tr>
            <td colspan="2" class="total-label">Kembalian</td>
            <td class="total-value" style="color: #10b981;">Rp {{ number_format($changeAmount, 0, ',', '.') }}</td>
        </tr>
        @endif
        <tr>
            <td colspan="2" class="total-label">Sisa Tagihan</td>
            <td class="total-value" style="color: {{ $remaining > 0 ? '#f59e0b' : '#10b981' }};">
                {{ $remaining > 0 ? 'Rp ' . number_format($remaining, 0, ',', '.') : 'LUNAS' }}
            </td>
        </tr>
    </tfoot>
</table>

{{-- ======= FOOTER ======= --}}
<div class="footer-section">
    <div class="method-box">
        <p class="small">Metode Pembayaran</p>
        <p class="value">{{ $method }}</p>
        @if($notes)
            <p class="ref">{{ $notes }}</p>
        @endif
    </div>

    @if($showQrcode)
    <div class="qr-area">
        {{-- QR Code menggunakan Google Charts API atau Simple QR --}}
        <img src="https://api.qrserver.com/v1/create-qr-code/?data={{ urlencode($qrData) }}&size=70x70&margin=2" alt="QR Verifikasi">
        <p>Scan untuk verifikasi</p>
    </div>
    @endif

    <div class="ttd-box">
        <div class="ttd-line"></div>
        <p class="label">Kasir / Bendahara</p>
        <p class="name">{{ $cashierName }}</p>
    </div>
</div>

{{-- ======= FOOTER NOTE ======= --}}
<div class="footer-note">
    @if($rendered['footer'] ?? false)
        {!! $rendered['footer'] !!}
    @else
        Kwitansi ini merupakan bukti pembayaran yang sah. Harap disimpan dengan baik. &bull; Dicetak otomatis oleh Sistem SPP.
    @endif
</div>

</body>
</html>
