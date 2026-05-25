<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Bulanan — {{ $summary['month_label'] }}</title>
</head>
<body>

@php
    $docTitle  = 'LAPORAN PEMBAYARAN BULANAN';
    $docPeriode = $summary['month_label'];
@endphp
@include('reports.pdf._kop')

{{-- RINGKASAN --}}
<div class="summary-box">
    <div class="summary-item">
        <p class="label">Total Pemasukan</p>
        <p class="value" style="color:#059669;">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['total_transaksi'] }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">Tunai</p>
        <p class="value">Rp {{ number_format($summary['by_method']['tunai']?->total ?? 0, 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['by_method']['tunai']?->count ?? 0 }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">Transfer</p>
        <p class="value">Rp {{ number_format($summary['by_method']['transfer']?->total ?? 0, 0, ',', '.') }}</p>
    </div>
    <div class="summary-item">
        <p class="label">QRIS</p>
        <p class="value">Rp {{ number_format($summary['by_method']['qris']?->total ?? 0, 0, ',', '.') }}</p>
    </div>
</div>

{{-- TABEL TRANSAKSI --}}
<table>
    <thead>
        <tr>
            <th style="width:25px">#</th>
            <th style="width:70px">Tanggal</th>
            <th style="width:100px">No. Kwitansi</th>
            <th>Nama Siswa</th>
            <th style="width:55px">Kelas</th>
            <th>Jenis Pembayaran</th>
            <th style="width:55px" class="center">Metode</th>
            <th class="right" style="width:85px">Jumlah</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($payments as $i => $bayar)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td class="center">{{ $bayar->payment_date?->format('d/m/Y') }}</td>
                <td style="font-family:monospace; font-size:8.5px;">{{ $bayar->payment_number }}</td>
                <td>{{ $bayar->student?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->student?->class?->name ?? '-' }}</td>
                <td>{{ $bayar->bill?->paymentType?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->payment_method_label }}</td>
                <td class="right" style="font-weight:bold; color:#059669;">Rp {{ number_format($bayar->amount_paid, 0, ',', '.') }}</td>
                <td>{{ $bayar->processor?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="center" style="padding:15px; color:#94a3b8;">Tidak ada transaksi</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="7" class="right">TOTAL PEMASUKAN {{ strtoupper($summary['month_label']) }}</td>
            <td class="right" style="color:#059669;">Rp {{ number_format($summary['total_pemasukan'], 0, ',', '.') }}</td>
            <td></td>
        </tr>
    </tfoot>
</table>

<div style="margin-top:25px; display:flex; justify-content:space-between; font-size:9.5px; text-align:center;">
    <div style="width:150px;">
        <p style="color:#64748b;">Mengetahui,</p><div style="height:40px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Kepala Sekolah</p>
    </div>
    <div style="width:150px;">
        <p style="color:#64748b;">Dibuat oleh,</p><div style="height:40px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Bendahara</p>
    </div>
</div>
</body>
</html>
