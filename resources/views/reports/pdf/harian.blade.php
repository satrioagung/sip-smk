<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Harian — {{ $summary['date_label'] }}</title>
</head>
<body>

@php
    $docTitle  = 'LAPORAN HARIAN';
    $docPeriode = $summary['date_label'];
@endphp

@include('reports.pdf._kop')

{{-- RINGKASAN STAT --}}
<div class="summary-box">
    <div class="summary-item">
        <p class="label">Total Pemasukan</p>
        <p class="value">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['total_count'] }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">Tunai</p>
        <p class="value">Rp {{ number_format($summary['tunai'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['by_method']['tunai']['count'] ?? 0 }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">Transfer</p>
        <p class="value">Rp {{ number_format($summary['transfer'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['by_method']['transfer']['count'] ?? 0 }} transaksi</p>
    </div>
    <div class="summary-item">
        <p class="label">QRIS</p>
        <p class="value">Rp {{ number_format($summary['qris'], 0, ',', '.') }}</p>
        <p class="sub">{{ $summary['by_method']['qris']['count'] ?? 0 }} transaksi</p>
    </div>
</div>

{{-- TABEL TRANSAKSI --}}
<table>
    <thead>
        <tr>
            <th style="width:30px">#</th>
            <th style="width:100px">No. Kwitansi</th>
            <th>Nama Siswa</th>
            <th style="width:55px">Kelas</th>
            <th>Jenis Pembayaran</th>
            <th style="width:55px">Metode</th>
            <th class="right" style="width:80px">Jumlah</th>
            <th style="width:40px" class="center">Jam</th>
            <th>Petugas</th>
        </tr>
    </thead>
    <tbody>
        @forelse($summary['payments'] as $i => $bayar)
            <tr>
                <td class="center">{{ $i + 1 }}</td>
                <td style="font-family:monospace; font-size:8.5px;">{{ $bayar->payment_number }}</td>
                <td>{{ $bayar->student?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->student?->class?->name ?? '-' }}</td>
                <td>{{ $bayar->bill?->paymentType?->name ?? '-' }}</td>
                <td class="center">{{ $bayar->payment_method_label }}</td>
                <td class="right" style="font-weight:bold; color:#059669;">Rp {{ number_format($bayar->amount_paid, 0, ',', '.') }}</td>
                <td class="center">{{ $bayar->payment_date?->format('H:i') }}</td>
                <td>{{ $bayar->processor?->name ?? '-' }}</td>
            </tr>
        @empty
            <tr><td colspan="9" class="center" style="padding:20px; color:#94a3b8;">Tidak ada transaksi pada tanggal ini</td></tr>
        @endforelse
    </tbody>
    <tfoot>
        <tr>
            <td colspan="6" class="right">TOTAL</td>
            <td class="right" style="color:#059669;">Rp {{ number_format($summary['total_amount'], 0, ',', '.') }}</td>
            <td colspan="2"></td>
        </tr>
    </tfoot>
</table>

{{-- TANDA TANGAN --}}
<div style="margin-top:30px; display:flex; justify-content:flex-end; font-size:9.5px; text-align:center;">
    <div style="width:150px;">
        <p style="color:#64748b;">Dibuat oleh,</p>
        <div style="height:45px;"></div>
        <p style="border-top:1px solid #94a3b8; padding-top:3px; font-weight:bold;">Bendahara / Admin</p>
    </div>
</div>

</body>
</html>
